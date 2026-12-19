# STAGE3_04_5_7_1_GLOBAL_POST_RESTORATION_ANALYSIS.md — исследование восстановления глобального состояния WordPress при выводе `the_content()` для городской записи

- **Этап:** 3-04.5.7.1 (READ-ONLY).
- **Дата/время:** 18.12.2026, 22:35 (локальное).
- **Цель:** окончательное техническое решение для будущего `template-parts/city/content-zone.php` (код не пишется).
- **Режим:** только чтение кода/БД и эмпирические прогоны в памяти (без записи). Создан только этот отчёт; PHP/CSS/JS, ACF, БД, реестр, настройки — не изменялись.
- **Фактическое состояние:** `template-parts/city/content-zone.php` **отсутствует** (в каталоге 10 файлов: audience, calculator, conditions, faq, final-cta, formats, hero, how-work, local, steps). Реализация не начиналась.

---

## 1. Версия WordPress и изученные исходники

**Версия WordPress:** **7.2** — `app/public/wp-includes/version.php:19`: `$wp_version = '7.2';` (подтверждено эмпирически: `get_bloginfo('version')` → `7.2`).

### Изученные исходники ядра (фактическая установленная версия)
| Файл | Участок | Что смотрели |
|---|---|---|
| `wp-includes/query.php` | 127–133 | `wp_reset_postdata()` |
| `wp-includes/query.php` | 1948–1956 | `setup_postdata()` (обёртка) |
| `wp-includes/query.php` | 1968–1976 | `generate_postdata()` (обёртка) |
| `wp-includes/class-wp-query.php` | 4901–4939 | `WP_Query::setup_postdata()` |
| `wp-includes/class-wp-query.php` | 4949–5042 | `WP_Query::generate_postdata()` |
| `wp-includes/class-wp-query.php` | 5155–5160 | `WP_Query::reset_postdata()` |
| `wp-includes/post-template.php` | 253–266 | `the_content()` |
| `wp-includes/post-template.php` | 286–303 | `get_the_content()` (начало; выбор ветки globals / generate_postdata) |
| `wp-includes/post.php` | 1146–1150 | `get_post()` — fallback на `$GLOBALS['post']` |
| `wp-includes/class-wp.php` | 661–682 | `WP::register_globals()` — `$GLOBALS['post'] = $wp_query->post ?? null` (671) |

### Изученные файлы проекта (только чтение)
`STAGE3_04_2_ARCHITECTURE_DECISIONS.md` (правила 9, 13, 14; R-10), `STAGE3_04_4_2_ARCHITECTURE_DECISIONS_FINAL.md` (D-3, п.7), `STAGE3_04_5_7_0_CONTENT_ZONE_IMPLEMENTATION_READINESS.md`, `inc/sections.php`, `inc/template-tags.php`, `single-yc_city.php`, `page-templates/page-city.php` (241), `template-parts/city/conditions.php`, `template-parts/city/steps.php`, `functions.php` (32–36).

### Эмпирические прогоны (в памяти, без записи; `wp-load.php` + PHP CLI)
| Кейс | Условие | Результат |
|---|---|---|
| A | `$GLOBALS['post']` отсутствует | после `setup_postdata($city)` — 9 глобальных установлены (`id=13`, `authordata=WP_User`, `pages=arr(1)`, …), **`post` остаётся UNSET**; `wp_reset_postdata()` — **ничего не меняет** (т.к. `$wp_query->post` пуст); `setup_postdata` вернул `true`, `the_post` — +1 |
| B | `$GLOBALS['post'] = #19` (с его postdata), затем город #13 | после `setup_postdata(#13)` — `id=13`, `post=#13`; `wp_reset_postdata()` — **осталось `#13`** (не вернуло `#19`); явное `$GLOBALS['post']=#19; setup_postdata(#19)` — вернуло `id=19`, `post=#19` |
| C | `$GLOBALS['post'] = #13` (уже город) | `setup_postdata(#13)` идемпотентен — состояние не меняется |
| D | `$wp_query->post = #19` (имитация «основного запроса») | после `wp_reset_postdata()` — `post=#19`, `id=19` (восстанавливает к `$wp_query->post`, а не к «предыдущему» `$GLOBALS['post']`) |

В CLI-прогоне `$wp_query instanceof WP_Query` — да, `$wp_query->post` — `null` (главный цикл не выполнялся); `did_action('the_post')` до вызовов — `0`.

---

## 2. Поведение исследованных функций (по исходникам WP 7.2)

### 2.1 `setup_postdata( $post )` — `wp-includes/query.php:1948–1956`
```php
function setup_postdata( $post ) {
    global $wp_query;
    if ( ! empty( $wp_query ) && $wp_query instanceof WP_Query ) {
        return $wp_query->setup_postdata( $post );
    }
    return false;
}
```
- Делегирует в `WP_Query::setup_postdata()`; без `$wp_query` (не `WP_Query`) возвращает `false`. Сохранения предыдущих значений нет.

### 2.2 `WP_Query::setup_postdata( $post )` — `class-wp-query.php:4901–4939`
- Список глобальных (строка 4902): `global $id, $authordata, $currentday, $currentmonth, $page, $pages, $multipage, $more, $numpages;`
- Принимает `WP_Post` или ID (переводит через `get_post()`), при неудаче — `false`.
- Вызывает `generate_postdata( $post )`; присваивает **9 глобальных** (4917–4925).
- `do_action_ref_array( 'the_post', array( &$post, &$this ) )` (4936) — **побочный эффект**: повторно срабатывает хук `the_post`.
- **`$GLOBALS['post']` не устанавливает** — в теле функции нет ни `global $post`, ни присваивания `$GLOBALS['post']`.

### 2.3 `WP_Query::generate_postdata( $post )` — `class-wp-query.php:4949–5042`
- `$id = (int) $post->ID` (4959); `$authordata = get_userdata( $post->post_author )` (4961; может быть `false`); `$currentday` / `$currentmonth` — из `post_date` (4966–4974).
- `$page = $this->get( 'page' ) ?: 1` (4978–4981).
- `$more` (4987–4993): `1`, если `get_queried_object_id() === $post->ID` и `$this->is_page() || is_single()`; `1` для фидов; иначе `0` — опирается на **основной запрос** (`$this` = `$wp_query`).
- Разбивает контент по `<!--nextpage-->` → `$pages` (массив), применяет фильтр `content_pagination` (5026), выставляет `$numpages`, `$multipage` (5028–5037).

### 2.4 `wp_reset_postdata()` — `wp-includes/query.php:127–133`
```php
function wp_reset_postdata() {
    global $wp_query;
    if ( isset( $wp_query ) ) {
        $wp_query->reset_postdata();
    }
}
```

### 2.5 `WP_Query::reset_postdata()` — `class-wp-query.php:5155–5160`
```php
public function reset_postdata() {
    if ( ! empty( $this->post ) ) {
        $GLOBALS['post'] = $this->post;
        $this->setup_postdata( $this->post );
    }
}
```
- Восстанавливает `$GLOBALS['post']` и postdata **к текущему посту этого WP_Query** (`$wp_query->post`), а не к произвольному предыдущему `$GLOBALS['post']`.
- Если `$wp_query->post` пуст — **ничего не делает** (глобальные остаются как были).

### 2.6 `the_content()` — `wp-includes/post-template.php:253–266`
```php
function the_content( $more_link_text = null, $strip_teaser = false ) {
    $content = get_the_content( $more_link_text, $strip_teaser );
    $content = apply_filters( 'the_content', $content );
    $content = str_replace( ']]>', ']]&gt;', $content );
    echo $content;
}
```
- Собственного сохранения/восстановления контекста нет; `echo` — сразу.
- `get_the_content()` (286–303): `global $page, $more, $preview, $pages, $multipage;` · `$_post = get_post( $post );` (при `$post = null` → `$GLOBALS['post']`, `post.php:1147–1149`) · **если `null === $post && did_action( 'the_post' )` — использует глобальные `$page/$more/$preview/$pages/$multipage`** (299–300), иначе вычисляет их из `$_post` (`generate_postdata`, 302).
- Следствие: на обычной странице (`the_post` уже срабатывал в цикле) `the_content()` берёт разбиение контента из глобальных → перед вызовом обязательно должен быть выполнен `setup_postdata( $city )` и установлен `$GLOBALS['post'] = $city`.
- Переменная `$preview` в `get_the_content()` упомянута в `global`, но `setup_postdata()` её не устанавливает (и в ядре WP 7.2 глобальный `$preview` в этом контексте не выставляется).

### 2.7 `get_post( null )` — `wp-includes/post.php:1146–1150`
```php
if ( empty( $post ) && isset( $GLOBALS['post'] ) ) {
    $post = $GLOBALS['post'];
}
```
- `the_content()` → `get_the_content()` → `get_post( null )` → **берёт `$GLOBALS['post']`**; без него `$_post = null` → `get_the_content()` вернёт `''` (291–293).

---

## 3. Перечень изменяемых глобальных переменных

### 3.1 Что меняет `WP_Query::setup_postdata( $post )` (WP 7.2, `class-wp-query.php:4902, 4917–4925`)
| Глобальная | Тип | Значение после вызова | Примечание |
|---|---|---|---|
| `$id` | int | `$post->ID` | ID записи |
| `$authordata` | `WP_User\|false` | `get_userdata( $post->post_author )` | может быть `false` (пример: запись #19 в эмпирическом тесте) |
| `$currentday` | string\|false | `'DD.MM.YY'` из `post_date` | `false`, если дата пустая/нулевая |
| `$currentmonth` | string\|false | `'MM'` | `false`, если дата пустая/нулевая |
| `$page` | int | `$this->get('page') ?: 1` | из query var основного запроса, иначе 1 |
| `$pages` | array | массив частей контента (по `<!--nextpage-->`) | фильтр `content_pagination` |
| `$multipage` | int (0/1) | `1`, если частей > 1 | |
| `$more` | int (0/1) | 1 — если это текущая страница основного запроса (single/page) или фид; иначе 0 | зависит от `$wp_query` (основной запрос) |
| `$numpages` | int | число частей контента | |

Плюс побочные эффекты:
- `do_action_ref_array( 'the_post', ... )` (4936) — любые хуки на `the_post` выполняются повторно;
- `apply_filters( 'content_pagination', ... )` (5026);
- чтение пользователя `get_userdata()` (кеш/БД-чтение, без записи).

### 3.2 Что НЕ меняет `setup_postdata()`
- **`$GLOBALS['post']`** — не устанавливается (ни в `setup_postdata()` обёртке, ни в `WP_Query::setup_postdata()`).
- `$wp_query` / `$wp_query->post` — не меняются.
- `$preview` — не устанавливается (хотя упомянута в `global` в `get_the_content()`).

### 3.3 Что меняют `wp_reset_postdata()` / `WP_Query::reset_postdata()`
- Только при непустом `$wp_query->post`: `$GLOBALS['post'] = $wp_query->post;` и `$wp_query->setup_postdata( $wp_query->post )` (то есть снова 9 глобальных + `the_post`-экшен).
- При пустом `$wp_query->post` — **ничего**.

### 3.4 Сводно: состояние, подлежащее сохранению/восстановлению для `content-zone.php`
- `$GLOBALS['post']` — **с учётом факта существования ключа** (может отсутствовать: `! array_key_exists('post', $GLOBALS)`).
- 9 глобальных: `id`, `authordata`, `currentday`, `currentmonth`, `page`, `pages`, `multipage`, `more`, `numpages` — **каждая с учётом факта существования** (`array_key_exists`), т.к. до вызова они могут быть не определены (эмпирический кейс A: все UNSET).

---

## 4. Сравнение вариантов A / B / C

### Вариант A — «как в D-3.7»: сохранить `$post`, установить город, `setup_postdata()`, вывод, `wp_reset_postdata()`, вернуть прежний `$post` (+ при необходимости `setup_postdata($prev)`)
**Плюсы:** коротко; буквально совпадает с формулировкой D-3.7 (`STAGE3_04_4_2:54`); привычный для WP паттерн.

**Недостатки / риски:**
1. `wp_reset_postdata()` восстанавливает к `$wp_query->post`, **не к предыдущему `$GLOBALS['post']`** (эмпирика B: осталось `#13`; D: вернуло `#19` из `$wp_query->post`, а не прежний `$GLOBALS['post']`). В сценариях, где `$wp_query->post` пуст (CLI / не-главный контекст) — **no-op**.
2. Если прежний `$post` отсутствовал, `wp_reset_postdata()` при пустом `$wp_query->post` оставит 9 глобальных от города; а при непустом — выставит `$GLOBALS['post'] = $wp_query->post`, т.е. «отсутствие» не восстановится (нужен отдельный `unset`).
3. Двойное срабатывание `the_post`: `setup_postdata($city)` (вход) + `setup_postdata($wp_query->post)` внутри `wp_reset_postdata()` (+ возможный третий — `setup_postdata($prev)`).
4. Если восстановить только `$GLOBALS['post']`, но не 9 глобальных — останется несогласованное состояние (`$id`, `$pages` и др. от города при чужом `$post`).

### Вариант B — снимок/восстановление без `wp_reset_postdata()`: сохранить `$GLOBALS['post']` и 9 глобальных (значение + факт существования), установить город, `setup_postdata($city)`, вывод в буфер, восстановить все значения (или `unset`)
**Плюсы:**
1. Точное восстановление **любого** исходного состояния: `$post` отсутствует / указывает на другой пост / указывает на город.
2. Не зависит от `$wp_query->post` и от `wp_reset_postdata()` (не полагается на него — требование раздела 4 задания и D-3.7).
3. Одно срабатывание `setup_postdata()` → одно `the_post` (минимум побочных эффектов); нет лишних `setup_postdata($prev)` / `setup_postdata($wp_query->post)`.
4. Детерминировано и просто проверяется в stub-тестах (снимок «до» == снимок «после»).
5. Не требует новых функций/хуков; ~15–20 строк в partial.

**Недостатки / риски:**
1. Больше строк, чем A; список 9 глобальных дублирует список из `WP_Query::setup_postdata()` — при будущих версиях WP список может измениться (митигация: комментарий со ссылкой на `WP_Query::setup_postdata()` и проверка при обновлении WP).
2. Не вызывается `wp_reset_postdata()` — может потребоваться пояснение в код-ревью (почему не используется: он восстанавливает к `$wp_query->post`, а не к прежнему состоянию; цель — вернуть состояние вызывающего шаблона).
3. При фатальном исключении внутри `the_content()` восстановление может не выполниться (как и в A). При желании — `try/finally` (PHP 7+), но это усложнение; в штатном режиме `the_content` исключений не бросает.

### Вариант C — альтернативы
| C-вариант | Суть | Оценка |
|---|---|---|
| C1 | `apply_filters( 'the_content', $city->post_content )` без изменения глобальных | **Запрещено архитектурой** (`STAGE3_04_2` стр. 286, правило 9; R-10 стр. 375: «без ручного `apply_filters`»). Кроме того, фильтры/блоки внутри могут опираться на глобальный контекст (`get_the_ID()` и т.п.) — рендер может быть неконсистентным |
| C2 | Только `$GLOBALS['post'] = $city` + `the_content()` без `setup_postdata()` | **Небезопасно**: при `did_action('the_post')` (обычная страница) `get_the_content()` берёт `$pages/$more/$multipage` из глобальных (post-template.php:299–300) — возможна разметка от другой записи; `$id`/`$authordata` остаются чужими для фильтров |
| C3 | B + дополнительный `wp_reset_postdata()` | Избыточно: добавляет второй `setup_postdata()`/`the_post` и может перезаписать восстановленные значения; не рекомендуется |
| C4 | Отдельный `WP_Query` по `p=ID` с `the_post()` | Лишний DB-запрос (нарушает «никаких запросов к БД» в partial), тяжелее; отклоняется |

**Вывод:** **рекомендуется вариант B.** Он технически надёжнее A (точное восстановление, независимость от `$wp_query->post`, один `the_post`), не нарушает архитектурных запретов (в отличие от C1), безопаснее C2 и проще C4.

> Примечание: вариант B не противоречит D-3.7 — D-3.7 требует «корректно восстановить исходный глобальный контекст и состояние WordPress… не считать без проверки, что одного `wp_reset_postdata()` достаточно». B выполняет это требование строже (явный снимок/восстановление). Если владелец пожелает буквально сохранить упоминание `wp_reset_postdata()` в D-3.7 — можно зафиксировать это отдельным решением; на техническую надёжность это не влияет.

---

## 5. Разбор всех шести сценариев из раздела 2 задания

### Сценарий 1. Какие глобальные переменные меняет `setup_postdata()`
9 глобальных: `$id`, `$authordata`, `$currentday`, `$currentmonth`, `$page`, `$pages`, `$multipage`, `$more`, `$numpages` (`class-wp-query.php:4902`, 4917–4925; эмпирически подтверждено: после вызова `id=13`, `authordata=WP_User`, `currentday='16.12.26'`, `currentmonth='12'`, `page=1`, `pages=arr(1)`, `multipage=0`, `more=0`, `numpages=1`). Плюс побочные эффекты: `the_post` action (4936), фильтр `content_pagination` (5026), `get_userdata()`.

### Сценарий 2. Устанавливает ли он `$GLOBALS['post']`
**Нет.** В исходниках `WP_Query::setup_postdata()` нет присваивания `$GLOBALS['post']` и нет `global $post` (4901–4939). Эмпирика A: после вызова при `$GLOBALS['post']` UNSET — `post=UNSET`. Следовательно, `$GLOBALS['post'] = $city` нужно выставлять явно до вызова `the_content()`.

### Сценарий 3. Что именно восстанавливает `wp_reset_postdata()`
`wp_reset_postdata()` → `$wp_query->reset_postdata()` (query.php 127–133) → **только если `$wp_query->post` не пуст**: `$GLOBALS['post'] = $wp_query->post;` и `$wp_query->setup_postdata( $wp_query->post )` (class-wp-query.php 5155–5160). Если `$wp_query->post` пуст — **ничего**. Восстанавливается к посту **основного запроса**, а не к произвольному предыдущему `$GLOBALS['post']` (эмпирика B/D).

### Сценарий 4. Если до входа глобальный `$post` отсутствует
- `setup_postdata($city)` выставит 9 глобальных, `$GLOBALS['post']` останется отсутствующим (эмпирика A).
- `wp_reset_postdata()` при пустом `$wp_query->post` — no-op → **9 глобальных останутся от города** (несогласованное состояние); при непустом `$wp_query->post` — поставит `$GLOBALS['post']` в пост основного запроса, т.е. «отсутствие» не восстановится.
- Вывод: сценарий 4 **невозможно корректно обработать только через `wp_reset_postdata()`** — нужно явное восстановление с `unset` отсутствовавших ключей.

### Сценарий 5. Если `$post` до входа указывает на другую запись
- После `setup_postdata($city)` глобальные указывают на город; `wp_reset_postdata()` вернёт **не** прежнюю запись, а `$wp_query->post` (или no-op) — эмпирика B: осталось `#13` вместо `#19`.
- Корректно только явное восстановление: вернуть сохранённый `$GLOBALS['post']` (`#19`) и его 9 глобальных (эмпирика: `$GLOBALS['post']=#19; setup_postdata(#19)` → `id=19`, `post=#19`; при варианте B — присваивание сохранённых значений без повторного `setup_postdata`).

### Сценарий 6. Если `$post` уже указывает на текущую городскую запись
- `setup_postdata($city)` идемпотентен: состояние не меняется (эмпирика C: `id=13`, `post=#13` до/после).
- При снимке/восстановлении (B) возвращается то же состояние; лишних изменений нет. При варианте A — два `setup_postdata` (вход и reset) и лишние `the_post`.

### Сценарий 7 (доп.). Может ли остаться несогласованное состояние
**Да**, источники:
1. 9 глобальных установлены, а `$GLOBALS['post']` отсутствует/чужой (сценарий 4; частичное восстановление только `$post`).
2. `$GLOBALS['post']` остался городом, если `$wp_query->post` пуст и не было явного восстановления.
3. Частичное восстановление: `$GLOBALS['post']` вернули, 9 глобальных — нет (или наоборот) → `get_the_content()` при `did_action('the_post')` берёт `$pages/$more` от города, фильтры получают чужой `$id`.
4. Дополнительные срабатывания `the_post` (побочные эффекты хуков) при A.
Митигация: вариант B (снимок/восстановление всех сохраняемых ключей, включая `unset` для отсутствовавших) — после выхода состояние совпадает со входным.

---

## 6. Рекомендуемый алгоритм с обоснованием

**Рекомендация: вариант B** — «снимок → установка → `the_content()` → точное восстановление», **без `wp_reset_postdata()`**.

Обоснование:
- не полагается на `wp_reset_postdata()` (который восстанавливает к `$wp_query->post`, а не к прежнему состоянию; в CLI/не-главном контексте — no-op);
- восстанавливает `$GLOBALS['post']` и все 9 глобальных **в точности** (включая случай их отсутствия — через `unset`);
- одно `setup_postdata()` → одно `the_post`; нет лишних побочных эффектов;
- не нарушает контракт D-3 (город — из `$args['post']`; `$post` — только контекст вывода; ACF не нужен; БД-запросов нет);
- не требует новых функций/хуков/фильтров;
- легко проверяется в stub-тестах: «снимок до == снимок после», при любом из 6 сценариев.

Дополнительные условия:
- до `the_content()` обязательно `$GLOBALS['post'] = $city; setup_postdata( $city );` — иначе `get_the_content()` может взять `$pages/$more` от другой записи (post-template.php:299–300) или вернуть `''` (291–293);
- `setup_postdata()` требует `$wp_query instanceof WP_Query` (`query.php:1951`); в штатном рендере страницы он есть; при его отсутствии `setup_postdata()` вернёт `false`, а `the_content()` всё равно отрендерит из `$GLOBALS['post']` (ветка `generate_postdata`);
- `wp_reset_postdata()` **не вызывается** (см. §4-C3); отказ от него фиксируется комментарием в коде;
- восстановление выполняется после `ob_get_clean()` и **до** вывода разметки секции.

---

## 7. Псевдокод (не PHP-реализация)

```
ENTER partial:
  guard: defined( ABSPATH ) or exit
  guard: $args is array, $args['post'] isset and instanceof WP_Post
  city = $args['post']
  guard: city->post_type === 'yc_city' else return
  guard: trim( string( city->post_content ) ) === '' → return   // has_data уже проверен реестром

  POSTDATA_KEYS = [ id, authordata, currentday, currentmonth, page, pages, multipage, more, numpages ]

  // 1. снимок состояния
  post_existed = array_key_exists( 'post', GLOBALS )
  prev_post    = post_existed ? GLOBALS['post'] : null
  for each k in POSTDATA_KEYS:
      saved[k].existed = array_key_exists( k, GLOBALS )
      saved[k].value   = saved[k].existed ? GLOBALS[ k ] : null

  // 2. контекст города
  GLOBALS['post'] = city
  setup_postdata( city )

  // 3. вывод в буфер
  ob_start()
  the_content()
  html = ob_get_clean()

  // 4. точное восстановление (до вывода html)
  for each k in POSTDATA_KEYS:
      if saved[k].existed: GLOBALS[ k ] = saved[k].value
      else:                unset( GLOBALS[ k ] )
  if post_existed: GLOBALS['post'] = prev_post
  else:            unset( GLOBALS['post'] )

  // 5. пустой результат — пустых обёрток не выводить
  if trim( html ) == '' → return

  // 6. вывод разметки
  render: section.yk-section.yk-content-zone → .yk-container → .yk-content → echo html
```

Примечания к псевдокоду:
- `wp_reset_postdata()` **не вызывается** намеренно (см. §4-C3, §6);
- список `POSTDATA_KEYS` — из `WP_Query::setup_postdata()` (WP 7.2, `class-wp-query.php:4902`); при обновлении WordPress — перепроверять;
- никаких новых функций/хуков/фильтров; `the_content()` — единственный разрешённый способ вывода (`STAGE3_04_2` правило 9 / R-10);
- вывод `html` — отфильтрованный `the_content()` (без повторного `esc_html`), с `phpcs:ignore`;
- имена классов секции (`yk-content-zone` и т.п.) — по решению Q1 аудита 3-04.5.7.0; на алгоритм восстановления не влияют;
- проверка `trim( html ) == ''` — предложение из аудита 3-04.5.7.0 (не утверждено; не влияет на восстановление — она выполняется после него).

---

## 8. Проверки, которые понадобятся после реализации

### 8.1 Изолированные stub-тесты (без WordPress)
Заглушки: `WP_Post`, `setup_postdata()` (эмуляция установки 9 глобальных), `the_content()` (эмуляция вывода из `$GLOBALS['post']->post_content`), `esc_html()`.

| № | Сценарий | Ожидание |
|---|---|---|
| 1 | `$GLOBALS['post']` отсутствует, `post_content` не пуст | после рендера: `array_key_exists('post',$GLOBALS) === false`; все 9 ключей отсутствуют (как до входа); вывод содержит контент |
| 2 | `$GLOBALS['post'] = другой пост` (#19) + его postdata | после рендера: `$GLOBALS['post']` === #19, 9 глобальных — значения #19 (снимок «до» == «после») |
| 3 | `$GLOBALS['post']` уже город | снимок «до» == «после» |
| 4 | `post_content` пуст | пустой вывод; состояние не меняется (ранний `return` до снимка/установки) |
| 5 | некорректный `$args` (нет `post` / пустой массив / `stdClass` / `WP_Post` type `page`) | пустой вывод; состояние не меняется |
| 6 | порядок операций | `$GLOBALS['post']=city` → `setup_postdata(city)` → `the_content()` → восстановление → вывод |
| 7 | `the_content()` вернул пустую строку | пустых обёрток нет; состояние восстановлено |

### 8.2 Проверки на реальном WordPress (после подключения реестра и наполнения контента)
1. Страница Москвы с непустым `post_content`: секция `content_zone` на позиции №7 (между `steps` и `audience`); внутри — разметка блоков; один `<h1>` (hero), H2 — из контента.
2. Снимок глобальных до/после рендера (как в эмпирическом прогоне §1): `post`, `id`, `authordata`, `currentday`, `currentmonth`, `page`, `pages`, `multipage`, `more`, `numpages` совпадают.
3. `did_action('the_post')` увеличивается ровно на 1 за рендер partial (один `setup_postdata`).
4. 19 городов с пустым `post_content`: partial не вызывается реестром (или ранний `return`) — секции нет; глобальные не затрагиваются.
5. `conditions` R1 (`content_zone`-отсылка) появляется при непустом контенте Москвы и скрыта при пустом.
6. В PHP error.log новых ошибок/предупреждений нет (включая `authordata = false`-кейсы).
7. После обновления WordPress — перепроверить список 9 глобальных по `WP_Query::setup_postdata()` (актуальность `POSTDATA_KEYS`).

---

## 9. Подтверждение ограничений и изученные файлы

**Изученные файлы ядра (WP 7.2):** `wp-includes/version.php`, `wp-includes/query.php` (127–133, 1948–1976), `wp-includes/class-wp-query.php` (4901–5042, 5155–5160), `wp-includes/post-template.php` (253–303), `wp-includes/post.php` (1146–1150), `wp-includes/class-wp.php` (661–682).
**Файлы проекта (только чтение):** `STAGE3_04_2_ARCHITECTURE_DECISIONS.md`, `STAGE3_04_4_2_ARCHITECTURE_DECISIONS_FINAL.md`, `STAGE3_04_5_7_0_CONTENT_ZONE_IMPLEMENTATION_READINESS.md`, `inc/sections.php`, `inc/template-tags.php`, `single-yc_city.php`, `page-templates/page-city.php`, `template-parts/city/conditions.php`, `template-parts/city/steps.php`, `functions.php`; проверено отсутствие `template-parts/city/content-zone.php`.

**Ограничения:** изменений в PHP/CSS/JS, ACF, БД, реестр, настройки WordPress не вносилось; тестовые записи не создавались; эмпирические прогоны выполнялись только на чтение (записи в БД отсутствуют). Создан только этот отчёт: `Референс\STAGE3_04_5_7_1_GLOBAL_POST_RESTORATION_ANALYSIS.md`. Временные файлы прогонов (`%TEMP%\yk3571_*`) — вне проекта, удалены.

**Итог:** рекомендуемый алгоритм для `content-zone.php` — **вариант B** (снимок/восстановление `$GLOBALS['post']` и 9 глобальных `setup_postdata()`, без `wp_reset_postdata()`); он удовлетворяет требованию D-3.7 и всем шести сценариям задания, включая отсутствие глобального `$post` до входа. Реализация не выполнялась — жду согласования/задания на 3-04.5.7.2.





