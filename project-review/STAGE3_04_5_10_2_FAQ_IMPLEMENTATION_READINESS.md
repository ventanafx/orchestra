# STAGE 3-04.5.10.2 — READ-ONLY технический аудит готовности FAQ к реализации

**Режим:** только чтение (файлы темы, `wp-load.php` в CLI без записи, проверка runtime-функций). Дата: 19.12.2026.
**Основание:** задание 3-04.5.10.2; утверждённая редакция `STAGE3_04_5_10_1_FAQ_EDITORIAL_FINALIZATION.md` (с правками P1/P2); `STAGE3_04_5_10_0_FAQ_IMPLEMENTATION_READINESS.md`; `STAGE3_04_5_10_1_P1_FAQ_EDITORIAL_CORRECTIONS.md`.

---

## 1. Краткий итог и вердикт

**Вердикт: `READY WITH DECISIONS`.**

Технический контракт FAQ определён и не требует изменений реестра или ACF:

- helpers чтения (`yk_city_common_faq()`, `yk_city_local_faq()`, `yk_city_has_faq()`, `yk_city_field*`) **загружены в runtime** — `inc/template-tags.php` подключён в `functions.php:36`;
- строка реестра `faq` уже есть (`inc/sections.php:60`: `order 10`, `toggle = section_faq`, `has_data = yk_city_has_faq`);
- ACF-поля существуют: `section_faq` (`inc/acf-schema.php:218–220`) и 3 пары `local_faq_question_N`/`local_faq_answer_N` (`:320–373`).

Что **блокирует видимый результат** (не контракт, а состояние):

1. `yk_city_common_faq()` возвращает `[]` (`inc/template-tags.php:293–295`) → `yk_city_has_faq()` = `false` у всех 20 городов (проверено в runtime).
2. `inc/sections.php` **не подключён** в `functions.php` (там только `post-types`, `assets`, `acf-schema`, `affiliate`, `template-tags` — строки 32–36, и `includes/content-pages.php` — 290) → `yk_city_section_is_enabled()`, `yk_city_section_toggle_is_on()`, `yk_city_section_has_data()`, `yk_city_get_sections()`, `yk_render_city_sections()` в runtime **отсутствуют** (проверено).
3. `template-parts/city/faq.php` — заглушка 216 Б.
4. CSS `.yk-faq*` и `.yk-section-head` в `assets/css/main.css` отсутствуют (есть только TOKENS/BASE/LAYOUT).
5. SVG-спрайта `#yk-i-plus` в теме нет (он только в `design-preview`).

### Решения, требующие согласования

| ID | Что решить | Варианты | Влияние |
|---|---|---|---|
| **RD-1** | Где хранить Q8 (московский вопрос) | (A) массив внутри `faq.php` под условием `$city->post_name === 'moskva'` — как московские ветки в `conditions.php:51,66–68`; (B) расширить `yk_city_common_faq( $post = null )` — правка helper'а и его контракта | От (A) — меняется только `faq.php`; от (B) — ещё и `inc/template-tags.php` (и надо учесть, что `yk_city_has_faq()` вызывает helper без аргументов) |
| **RD-2** | Маркер «+/−» у аккордеона | (A) CSS-псевдоэлемент (так написано в `DESIGN_SYSTEM_SPEC.md:435`); (B) SVG-иконки `yk-faq__icon--plus/--minus` из preview (`design-system-preview.html`) — потребует добавить SVG-спрайт в тему | От (B) — в `<summary>` появятся `<svg>` и новая зависимость (спрайт); от (A) — только текст в `<summary>` |
| **RD-3** | Дедупликация «общий ↔ локальный» | (A) нормализованное сравнение вопросов (trim + `mb_strtolower`) в partial; (B) только редакторский контроль | Код partial (без изменения helper'ов) |
| **RD-4** | Обёртка текста вопроса в `<summary>` | (A) `<summary class="yk-faq__q"><span>…</span></summary>` (как в preview); (B) без `<span>` (как в примере спеки §7.9) | Разметка partial; на CSS-селектор `.yk-faq__q` не влияет |
| **RD-5** | Проверять ли `section_faq` внутри partial | (A) не проверять (проверяет реестр — как в `conditions.php`/`audience.php`/`local.php`); (B) дублировать проверку в partial | Код partial |
| **RD-6** | Вывод FAQ на сайт: подключение `inc/sections.php` в `functions.php` и перевод `single-yc_city.php` с legacy-шаблона на реестр | отдельный этап (D-12 прошлых решений) | Без этого секция не появится на страницах, даже если partial готов |

**Рекомендации аудита (требуют подтверждения):** RD-1(A), RD-2(A), RD-3(A), RD-4(A), RD-5(A), RD-6 — отдельным этапом.

## 2. Фактическое состояние файлов и функций

Проверено непосредственно (чтение файлов + runtime-запрос через `wp-load.php` в CLI с runtime `php.ini` Local; временный скрипт удалён).

| Объект | Состояние (факт) |
|---|---|
| `functions.php` | `require_once`: `inc/post-types.php` (32), `inc/assets.php` (33), `inc/acf-schema.php` (34), `inc/affiliate.php` (35), `inc/template-tags.php` (36), `includes/content-pages.php` (290). **`inc/sections.php` отсутствует** |
| `inc/template-tags.php` | 395 строк. Есть `yk_city_post_id()` (88), `yk_city_field()` (113), `yk_city_field_bool()` (158), `yk_city_field_html()` (206), `yk_city_lines()` (252), `yk_city_common_faq()` (293), `yk_city_local_faq()` (309), `yk_city_has_faq()` (391) |
| `inc/sections.php` | 289 строк. Строка реестра `faq` — 60; `yk_city_section_toggle_is_on()` — 105; `yk_city_section_has_data()` — 151; `yk_city_section_is_enabled()` — 181; `yk_render_city_sections()` — 242. **Файл не подключён** |
| `template-parts/city/faq.php` | 216 Б — заглушка (`ABSPATH`-guard + комментарий), нигде не подключается |
| `template-parts/city/local.php` | 4501 Б — эталон контракта partial: `defined( 'ABSPATH' ) || exit;` (39), `$args['post']` → `WP_Post` (41–44), проверка `post_type === 'yc_city'` (45–47) |
| Соседние partials | `audience.php` (6291), `conditions.php` (14279), `content-zone.php` (7501), `steps.php` (10657), `calculator.php` (8389), `formats.php` (7537), `hero.php` (5449), `how-work.php` (4422) — один и тот же guard по `$args['post']` (audience/local: 32–47; conditions: 41–47; steps: 41–47; content-zone: 49–58). `final-cta.php` (222 Б) — заглушка |
| `inc/acf-schema.php` | `section_faq` — `true_false`, UI=1, default 1 (218–220); `local_faq_question_1..3` (`text`) / `local_faq_answer_1..3` (`textarea`) — 320–373 |
| `assets/css/main.css` | Только TOKENS/BASE/LAYOUT: `.yk-scope` (170), `.yk-visually-hidden` (213), `.yk-container` (230), `.yk-container--wide` (237), `.yk-section` (241), `.yk-grid` (247), `.yk-stack` (254). **`.yk-faq*`, `.yk-section-head`, `.yk-list*` — 0 вхождений** |
| `single-yc_city.php` | Делегирует: `require … /page-templates/page-city.php` (строка 11). Реестр не используется |
| `page-templates/page-city.php` | Legacy-FAQ: `<!-- FAQ -->` (172), `<section class="yc-faq">` (173), `h2` с повреждённым текстом (175), `.lc-spoiler` (176), 5 пунктов `.lc-spoiler-item` |
| `design-preview/design-system-preview.html` | Стили `.yk-faq` (303–313), разметка `<details class="yk-faq__item">` с `<span>` и двумя `<svg>` (`yk-faq__icon--plus/--minus`, `<use href="#yk-i-plus">`); `#yk-i-plus` есть (1), всего 13 `<symbol>` |
| Тема: `#yk-i-plus` / `yk-icon` / `yk-faq` в PHP и CSS | **0 вхождений** |
| WordPress-данные (read-only) | 20 городов (ID 13–32); `yk_city_common_faq()` → 0; `yk_city_local_faq()` → 0 у всех; `yk_city_has_faq()` → `false` у всех 20; `section_faq` у Москвы = 1; главная (ID 8) содержит legacy-блок `yc-home-faq` |

**Runtime-проверка (`function_exists`) — фактический вывод:**
```
yk_city_common_faq=yes     yk_city_local_faq=yes     yk_city_has_faq=yes
yk_city_field=yes          yk_city_field_bool=yes    yk_city_lines=yes     yk_city_post_id=yes
yk_city_section_is_enabled=no   yk_city_section_toggle_is_on=no   yk_city_section_has_data=no
yk_city_get_sections=no         yk_render_city_sections=no
common_count=0   cities=20   with_local=0   has_faq_false=20   toggle_mos=1   home_has_homefaq=1
```

## 3. Helper-функции и их runtime-доступность

| Функция | Файл:строки | Вход | Возврат | Зависимости | Runtime | Изменения для утверждённого FAQ |
|---|---|---|---|---|---|---|
| `yk_city_common_faq()` | `inc/template-tags.php:278–296` (тело 293–295) | нет | `array<int, array{q,a}>`; **сейчас `[]`** | нет | **yes** | **Заменить тело** на 7 пар Q1–Q7 (дословно §9 редакционного документа); обновить докблок «EMPTY on purpose» |
| `yk_city_local_faq( $post = null )` | `:298–332` | `int\|WP_Post\|null` | массив пар; пара включается, только если **и вопрос, и ответ** — непустые строки (322); иначе `[]` | `yk_city_post_id()` (310), `yk_city_field()` (319–320), `get_field` (311) | **yes** | не требует |
| `yk_city_has_faq( $post = null )` | `:383–394` | `int\|WP_Post\|null` | `bool`: `! empty( yk_city_common_faq() ) \|\| ! empty( yk_city_local_faq( $post ) )` (392) | оба helper'а | **yes** | не требует |
| `yk_city_field( $name, $post = null, $default = '' )` | `:94–140` | имя поля, пост, дефолт | значение / `$default` | `yk_city_post_id()`, `get_field()` (119) | **yes** | не требует |
| `yk_city_field_bool( $name, $post = null, $default = true )` | `:142–186` | имя поля, пост, дефолт | `bool`; отсутствие меты/ACF → `$default` = true; строки «0/false/no/off» → false (176–178) | `get_field()` | **yes** | не требует |
| `yk_city_section_toggle_is_on( $toggle, $post = null )` | `inc/sections.php:91–137` | toggle, пост | `bool`; toggle пуст → true; нет `yk_city_field_bool` → fallback к `get_field` (114–133); иначе true | `yk_city_field_bool()` (110–112) | **no** (`sections.php` не подключён) | не требует |
| `yk_city_section_is_enabled( $key, $post = null )` | `:170–194` | ключ, пост | `bool`: сначала toggle (188–190), затем `has_data` (192) | `yk_city_get_section()`, `yk_city_section_toggle_is_on()`, `yk_city_section_has_data()` | **no** | не требует |
| `yk_city_section_has_data( $key, $post = null )` | `:139–168` | ключ, пост | `bool`: `has_data = null` → true; callback отсутствует → false (162–164); иначе `(bool) call_user_func( $callback, $post )` (166) | для `faq` — `yk_city_has_faq()` | **no** | не требует |
| `yk_city_get_sections()` / `yk_render_city_sections()` | `:26–73` / `:230–288` | — / пост | реестр (сортирован по `order`); рендер: `get_template_part( 'template-parts/city/' . $partial, null, array( 'post' => $post ) )` (279–285) | `get_template_part`, `locate_template` | **no** | не требует |

**Проверка утверждения «7 общих → `yk_city_has_faq()` = true для всех 20 городов»:** да.
- В строке 392 условие `! empty( yk_city_common_faq() )` не зависит от `$post` (общий набор один для всех городов); при непустом массиве короткое замыкание `||` сразу даёт `true` для любого `$post`, включая `null`.
- Значит, после замены тела `yk_city_common_faq()` на 7 пар `yk_city_has_faq()` вернёт `true` для всех 20 городов независимо от локальных пар (которые сейчас пусты).
- Обратное следствие: при пустом общем массиве и пустых локальных парах `has_faq` = `false` (фактическое состояние сейчас: `has_faq_false=20`).

---

## 4. Контракт данных FAQ

**Источники (порядок вывода фиксирован — общие → Q8 → локальные):**

1. **Q1–Q7** — `yk_city_common_faq()` (7 пар, после изменения helper'а) — для всех 186 городов.
2. **Q8** — только при `$city->post_name === 'moskva'`, вставляется после Q1–Q7 и до локальных пар (решение о месте хранения — RD-1; рекомендация: массив в `faq.php`, без изменения helper'а). Поле `$city->post_title`, `ID` не используются для определения Москвы.
3. **Локальные пары** — `yk_city_local_faq( $city )`: до 3 пар (`local_faq_question_1..3`/`local_faq_answer_1..3`); пара показывается, только если оба поля непустые (строка 322); порядок 1→2→3.

**Сопоставление с утверждённым документом (P2):**
- 7 общих Q1–Q7 — соответствие редакции §9 (порядок: официальный сайт → смартфон → вес → отчёты → бонус → страхование → заработок);
- Q8 «С какого возраста можно стать курьером в Москве?» — только Москва;
- локальные FAQ — отдельный источник, добавляется после общих (и после Q8 в Москве), сейчас пусты и в этом этапе не заполняются.

**Правила и краевые случаи:**

| Ситуация | Поведение по факту/контракту |
|---|---|
| Локальная пара заполнена частично (вопрос есть, ответ пуст — или наоборот) | Пара пропускается: `yk_city_local_faq()` требует оба непустых строковых значения (322) |
| Пустой вопрос/ответ **в общем массиве** | `yk_city_common_faq()` вернёт массив как есть (валидации в helper нет); `has_faq` станет `true`, и partial может вывести пустой `<details>` — **нужен фильтр в partial** (не пустые `q` и `a`) |
| Все источники пусты | `yk_city_has_faq()` = false → реестр не включит секцию; в partial — ранний `return` до разметки (обёртки нет) |
| `section_faq` выключена | `yk_city_section_is_enabled()` (реестр) = false (toggle проверяется первым, 188–190) → секция не выводится; partial toggle не проверяет (как `conditions.php`/`audience.php`/`local.php`) |
| Дубли вопросов | Механизма дедупликации нет ни в helpers, ни в partial сейчас; Q8 уникален; возможен дубль «общий ↔ локальный» → RD-3 |
| Число элементов | без заполненных локальных: 7 (не Москва) / 8 (Москва); с локальными — до 10 (Москва) / до 9 (другие города) |

## 5. Контракт `faq.php`

Основание: практика соседних partials (единый guard — `local.php:39–47`, `conditions.php:41–47`, `audience.php:32–47`, `steps.php:41–47`, `content-zone.php:49–58`) и архитектурные правила (`STAGE3_04_2` стр. 274–295).

**Обязательные элементы:**

```php
defined( 'ABSPATH' ) || exit;

$city = null;
if ( isset( $args ) && is_array( $args ) && isset( $args['post'] ) && $args['post'] instanceof WP_Post ) {
    $city = $args['post'];
}
if ( ! $city || ! isset( $city->post_type ) || 'yc_city' !== $city->post_type ) {
    return;
}
```

| Пункт контракта | Требование |
|---|---|
| Источник города | только `$args['post']`; глобальный `$post` не используется |
| Проверка типа | `WP_Post` и `post_type === 'yc_city'`; иначе — `return` без вывода |
| Helpers | `function_exists( 'yk_city_common_faq' )`, `function_exists( 'yk_city_local_faq' )`; отсутствие helper'а = пустой источник |
| Общие | `$common = yk_city_common_faq();` (без аргументов; 7 пар после изменения helper'а) |
| Q8 | добавляется **только** при `'moskva' === $city->post_name`; после общих, до локальных; текст — дословно «С какого возраста можно стать курьером в Москве?» / «По официальной странице сервиса — с 18 лет.» (хранение — RD-1) |
| Локальные | `$local = yk_city_local_faq( $city );` (передаётся объект города) |
| Сборка списка | `array_merge`: общие → (Q8) → локальные; фильтр элементов: `q` и `a` — строки, `trim() !== ''`; дедупликация — по решению RD-3 |
| Пустые данные | если список пуст — ранний `return` (без `<section>`, H2, контейнеров) |
| Экранирование | вопрос — `esc_html()`; ответ — `nl2br( esc_html( … ) )`; HTML из источников не выводится |
| Запрещено | прямые SQL/`WP_Query`, прямые вызовы ACF (только через helper'ы), новые функции/хуки/фильтры, `id`/якоря, ссылки, CTA, иконки (если RD-2 не решит обратное), изменение глобального `$post` |
| `section_faq` | проверяется реестром до `get_template_part()`; внутри partial не дублируется (RD-5) |
| Вызов | `yk_render_city_sections()` → `get_template_part( 'template-parts/city/faq', null, array( 'post' => $post ) )` (`inc/sections.php:279–285`) — после подключения реестра (RD-6) |

**Важное следствие для `yk_city_section_has_data()`:** callback `yk_city_has_faq` вызывается с тем же `$post`, что передан в реестр; при валидном `WP_Post` и заполненном общем массиве — `true`; при `post_type !== 'yc_city'` реестр вообще не доходит до рендера (`yk_render_city_sections()` проверяет тип — `sections.php:248–250`).

---

## 6. HTML и CSS

**Утверждённая разметка (редакционный документ §10; согласуется с `DESIGN_SYSTEM_SPEC.md` §7.9, стр. 426–435):**

```html
<section class="yk-section yk-faq-section">
    <div class="yk-container">
        <div class="yk-section-head">
            <h2 class="yk-section-head__title">Частые вопросы</h2>
        </div>
        <div class="yk-faq">
            <details class="yk-faq__item">
                <summary class="yk-faq__q"><span>Текст вопроса</span></summary>
                <div class="yk-faq__a"><p>Текст ответа</p></div>
            </details>
            …
        </div>
    </div>
</section>
```

| Элемент | Спека | Факт |
|---|---|---|
| `.yk-section.yk-faq-section` | `DESIGN_SYSTEM_SPEC.md:331` (список секций) + `.yk-section` | `.yk-section` есть (`main.css:241`: `padding-block`); `.yk-faq-section` — **стилей нет** |
| `.yk-container` | §6.1 | есть (`main.css:230–235`) |
| `.yk-section-head` / `__title` | §6.1 (компонент) | **стилей нет в `main.css`**; используется в 24 местах других partials |
| `div.yk-faq` | §7.9 + preview (303: `display:flex; gap:10px; max-width: var(--yk-measure)`) | в `main.css` — **нет**; в preview — есть |
| `details.yk-faq__item`, `summary.yk-faq__q`, `.yk-faq__a` | §7.9 (429–431) | в `main.css` — **нет**; в preview (304–313) — есть |
| Маркер «+/−» | §7.9 (435): «маркер „+ / −“ псевдоэлементом» | preview использует **SVG**: `<svg class="yk-icon yk-icon--lg yk-faq__icon yk-faq__icon--plus"><use href="#yk-i-plus">` + `--minus` → **расхождение (RD-2)**; спрайта `#yk-i-plus` в теме нет (0 вхождений; 13 `<symbol>` только в preview) |
| `<span>` в `<summary>` | §7.9 пример — без span; preview — с `<span>` | расхождение мелкое, влияет только на разметку (RD-4) |
| Фон/рамка/`[open]` | §7.9 (435): `--yk-surface`, `[open]` → `--yk-accent` | только preview (304–313) |
| JS | не требуется (`DESIGN_SYSTEM_SPEC.md:348–349`; нативный `<details>`) | `assets/js/main.js` — каркас без поведения |

**Доступность:**
- нативный `<details>/<summary>` — клавиатура (Enter/Space на `summary`) и скринридеры работают без JS;
- `<summary>` должен быть **первым** дочерним элементом `<details>`; внутри — только phrasing-контент (текст/`<span>`/`<svg aria-hidden="true">`);
- базовые правила `:focus-visible` в `main.css:206–207` привязаны к `.yk-scope`; partials `.yk-scope` не используют (0 вхождений в `template-parts/city/*.php`) → до CSS-этапа сохраняется браузерный focus-outline (не убирать);
- скрытие штатного маркера (`::-webkit-details-marker`) в preview без видимой замены недопустимо — при RD-2(A) маркер рисуется псевдоэлементом.

**Вывод по CSS:** сейчас при подключении partial вёрстка будет неоформленной (браузерный дефолт `<details>`). Перенос `.yk-faq*` и `.yk-section-head` — отдельные CSS-этапы (3-06/3-07 по `STAGE3_PREPARATION_DECISIONS.md:151, 313`), в этот аудит не входят.

## 7. Сценарии и ожидаемое поведение

| Сценарий | Общие FAQ | Q8 Москва | Локальные FAQ | Секция |
|---|---:|---:|---:|---|
| Москва, секция включена | 7 | 1 | 0–3 | выводится (7 + 1 + локальные) |
| Другой город, секция включена | 7 | 0 | 0–3 | выводится (7 + локальные) |
| Москва, секция выключена | 7 | 1 | 0–3 | не выводится |
| Другой город, секция выключена | 7 | 0 | 0–3 | не выводится |
| Все источники вопросов пусты | 0 | 0 | 0 | не выводится |

**Соответствие текущей архитектуры:**

| Сценарий | Что делает архитектура сейчас | Что нужно |
|---|---|---|
| Москва / другой город, включена, общие заполнены | `yk_city_section_is_enabled('faq',$post)` = toggle(true) И `yk_city_has_faq()` → после наполнения common будет `true` → `yk_render_city_sections()` вызовет partial | наполнить `yk_city_common_faq()`; реализовать `faq.php`; подключить `inc/sections.php` (RD-6) |
| Секция выключена | `yk_city_section_toggle_is_on('section_faq',$post)` → `yk_city_field_bool(..., true)` → при meta `0` вернёт false → секция не рендерится | ничего (реестр уже так устроен); проверить на данных после подключения |
| Все источники пусты (сейчас) | `yk_city_has_faq()` = false у всех 20 → `has_data=false` → секция не выводится | ничего; в partial — ранний `return` как дубль-защита |
| Любой сценарий сейчас | `inc/sections.php` не подключён → реестр не работает → секция не выводится вообще (на страницах legacy-шаблон) | RD-6 |

**Дополнительные краевые случаи:**

| Случай | Ожидаемое поведение |
|---|---|
| Локальная пара 1: вопрос есть, ответ пуст | Пара не выводится (helper, строка 322); остальные пары выводятся |
| Локальные пары 1 и 3 заполнены, 2 — пуста | Выводятся 1 и 3 в порядке 1→3 |
| Москва, `post_name === 'moskva'`, локальные пусты | 7 общих + 1 Q8 = 8 `<details>` |
| Город `kazan` | Q8 не выводится: 7 `<details>` |
| `$args` отсутствует / не массив | `return`, пустой вывод (guard) |
| `$args['post']` не `WP_Post` | `return`, пустой вывод |
| `WP_Post` с `post_type !== 'yc_city'` | `return`, пустой вывод |
| Вызов partial напрямую при `section_faq = 0` | partial выведет FAQ (toggle не проверяет — как у других partials); реестр до вызова не дойдёт (RD-5 — подтвердить) |
| Отсутствует `yk_city_common_faq()` или `yk_city_local_faq()` (частичная загрузка темы) | соответствующий источник = `[]`; при пустом итоговом списке — пустой вывод, без PHP-ошибок |

---

## 8. Выявленные проблемы и риски

| № | Проблема / риск | Факт | Митигация |
|---|---|---|---|
| R-1 | Общий FAQ пуст → `has_faq=false` у всех 20 городов | `yk_city_common_faq()` возвращает `[]` (`template-tags.php:293–295`); runtime: `common_count=0`, `has_faq_false=20` | Заменить тело helper'а на 7 пар (§9) — контентный шаг реализации |
| R-2 | Реестр не подключён → FAQ не появится на сайте | `functions.php` без `inc/sections.php`; runtime: все `yk_city_section_*` = no | RD-6: подключение `inc/sections.php` + перевод `single-yc_city.php` на реестр — отдельный этап |
| R-3 | Q8 в общем массиве попадёт во все города | Если положить Q8 в `yk_city_common_faq()`, он по определению не зависит от `$post` | Хранить Q8 вне общего массива (RD-1) и добавлять только для `moskva` |
| R-4 | Пустые `q`/`a` в общем массиве | `yk_city_common_faq()` не фильтрует; `has_faq` станет true; partial может вывести пустой `<details>` | Фильтр в partial: строки с `trim(q) === ''` или `trim(a) === ''` пропускать |
| R-5 | Дубли «общий ↔ локальный» | Механизма дедупликации нет нигде; локальные пары появятся позже | RD-3: нормализованное сравнение в partial (trim + `mb_strtolower`) или редакторский контроль |
| R-6 | CSS `.yk-faq*` / `.yk-section-head` отсутствует | В `main.css` только TOKENS/BASE/LAYOUT; стили `.yk-faq*` — только в preview (303–313) | Отдельный CSS-этап; до него секция будет без оформления (не сломана) |
| R-7 | SVG-спрайта нет в теме | `#yk-i-plus` — 0 вхождений в теме; 13 `<symbol>` только в `design-preview` | RD-2: (A) псевдоэлемент (без спрайта) или (B) добавить спрайт отдельно |
| R-8 | Расхождение спеки и preview по маркеру | `DESIGN_SYSTEM_SPEC.md:435` — псевдоэлемент; preview — SVG-иконки | RD-2 |
| R-9 | Legacy-FAQ на 20 городских страницах с повреждёнными текстами | `page-city.php:172–…` (`.lc-spoiler`, 5 пунктов; «асто задаваемые вопросы» и т. п.) | Исправляется при переводе города на реестр (RD-6) — отдельный контент/шаблонный этап; не смешивать с `faq.php` |
| R-10 | Focus-стили для `<summary>` | `:focus-visible` в `main.css:206–207` только под `.yk-scope`; partials `.yk-scope` не используют | На CSS-этапе предусмотреть focus-visible для `.yk-faq__q`; не убирать outline |
| R-11 | `yk_city_has_faq()` = true при невалидном `$post` | Из-за короткого замыкания `! empty( common )` (392) — не зависит от `$post` | Безопасно: реестр вызывает только с валидным `WP_Post`; partial сам проверяет контракт |
| R-12 | FAQ на главной (ID 8) | `post_content` содержит legacy `yc-home-faq` (`.lc-spoiler`) | Вне области `faq.php`; не трогать в этом этапе |

## 9. Точный перечень будущих изменений

| Файл | Что менять | Зачем |
|---|---|---|
| `inc/template-tags.php` | **`yk_city_common_faq()` (строки 293–295, тело)** — вернуть массив из 7 пар Q1–Q7 дословно по §9 редакционного документа; обновить докблок (278–292) — убрать «EMPTY on purpose», указать, что состав утверждён (3-04.5.10.1/P1/P2). Сигнатура `function yk_city_common_faq()` **не меняется** | Сделать общий FAQ непустым → `yk_city_has_faq()` = true |
| `template-parts/city/faq.php` | Заглушка 216 Б → реализация partial по контракту §5: guard; сборка `common` → Q8 (`moskva` только) → `local`; фильтр пустых; (RD-3) дедупликация; ранний `return`; разметка §6; `esc_html()` / `nl2br( esc_html() )` | Секция FAQ |

**Файлы, которые НЕ нужно менять для FAQ:**

- `inc/sections.php` — строка `faq` уже есть (60), `has_data` = `yk_city_has_faq` (60), `render` уже передаёт `$args['post']` (279–285) → изменений не требует;
- `inc/acf-schema.php` — поля `section_faq` и `local_faq_*` существуют → не требует;
- `assets/css/main.css` — в рамках FAQ-реализации не меняется (отдельный CSS-этап); `assets/js/main.js` — не меняется (`<details>` без JS);
- ACF-значения и БД — не заполняются (локальные FAQ пусты, это не блокирует: при пустом local и заполненном common FAQ выводится).

**Изменения вне FAQ (отдельные решения/этапы, не входят в реализацию partial):**

- RD-6: `functions.php` — добавить `require_once … /inc/sections.php`; `single-yc_city.php` — заменить `require page-city.php` на рендер через `yk_render_city_sections()` (после стабилизации всех 11 partials);
- `page-templates/page-city.php` — legacy-FAQ (`.lc-spoiler`) останется до перевода города на реестр; отдельной правки в этом этапе не требуется;
- CSS: перенос `.yk-faq*`, `.yk-section-head`, `.yk-faq-section` (этапы 3-06/3-07);
- Главная (ID 8, `yc-home-faq`) — вне области.

---

## 10. Рекомендуемая последовательность реализации

1. **`inc/template-tags.php`** — заменить тело `yk_city_common_faq()` на 7 пар (дословно §9 ред. документа) + докблок. Проверка: `php -l`; `wp-load.php`-скрипт: `count(yk_city_common_faq()) === 7`, `yk_city_has_faq(13) === true`, `yk_city_has_faq(19) === true`.
2. **`template-parts/city/faq.php`** — реализовать partial по §5–§6 (после решений RD-1…RD-5).
3. Проверки: `php -l`; изолированные stub-тесты; реальный рендер через `wp-load.php` (Москва — 8 `<details>`; Казань — 7); отсутствие изменений в других файлах.
4. Отдельно (RD-6/CSS): подключение реестра, перевод шаблона, CSS-компоненты `yk-faq`/`yk-section-head`, замена legacy-разметки.

---

## 11. Проверки, которые потребуется выполнить после реализации

**PHP/контракт**
- `php -l` для `inc/template-tags.php` и `template-parts/city/faq.php` — без ошибок;
- guard: `$args` нет / не массив; `post` не `WP_Post`; `post_type !== 'yc_city'` → пустой вывод.

**Данные и сценарии (stub-тесты)**
- общие пустые, Q8 нет, локальные пусты → пустой вывод (без `<section>`);
- 7 общих, не Москва → 7 `<details>`;
- 7 общих, Москва → 8 `<details>` (Q8 последним перед локальными);
- локальные пары: частично заполненная — не выводится; 1 и 3 — выводятся по порядку;
- общие + Q8 + локальные → порядок строгий: Q1…Q7 → Q8 → локальные;
- пустые `q`/`a` в общем массиве → пропускаются (нет пустых `<details>`);
- (при RD-3=вкл) дубль общего и локального вопроса → выводится один раз;
- отсутствие helper'ов → пустой вывод, без PHP-ошибок.

**Разметка и экранирование**
- ровно один `<section class="yk-section yk-faq-section">`, один `.yk-container`, один H2 «Частые вопросы», один `div.yk-faq`;
- у каждого `<details class="yk-faq__item">` — `<summary class="yk-faq__q">` первым потомком и `<div class="yk-faq__a"><p>…</p></div>`;
- нет `<h1>`, нет `<h3>` у вопросов, нет ссылок/CTA, нет `id`;
- вопрос — `esc_html()`; ответ — `nl2br( esc_html() )`; сырой HTML не выводится;
- (RD-2=SVG) `<svg aria-hidden="true">` только в summary и при наличии спрайта.

**Реальный рендер (read-only, `wp-load.php`)**
- Москва (ID 13): `substr_count($out,'<details') === 8` (пока локальные пусты), H2 = 1, `<h1>` = 0;
- Казань (ID 19): `substr_count($out,'<details') === 7`, Q8 отсутствует;
- после подключения реестра (RD-6): HTTP 200 для `/rabota-kurerom/moskva/` и `/rabota-kurerom/kazan/`; при `section_faq = 0` — секции нет; смена `section_faq` проверяется на тестовом посте без изменения контента страниц.

**Отсутствие регрессий**
- другие partials, `.yk-faq` не затрагивает `#calc-yandex-eda`, калькулятор и его 3 патча;
- `inc/sections.php`, `inc/acf-schema.php`, CSS/JS, БД, настройки WP — без изменений (в рамках FAQ-этапа).

---

## Итог

**Вердикт: `READY WITH DECISIONS`.** Контракт `faq.php` готов к реализации; требуется подтвердить RD-1…RD-5 (плюс RD-6 — отдельный этап подключения реестра). Блокирующих архитектурных проблем не выявлено: достаточно заменить тело `yk_city_common_faq()` (7 пар) и реализовать `faq.php` по контракту §5–§6.

---

## Изменённые/созданные файлы (этот этап)

| Файл | Действие |
|---|---|
| `Референс/STAGE3_04_5_10_2_FAQ_IMPLEMENTATION_READINESS.md` | создан (этот отчёт) |

**Подтверждение:** код, ACF-схема и значения, БД, настройки WordPress, CSS, JS, partials — **не изменялись**; `inc/sections.php` не подключался; локальные FAQ не заполнялись; временные скрипты `wp-load.php` в `%TEMP%` удалены (0 осталось).

Работа остановлена. PHP-реализация не начата; следующий этап — только после отдельного согласования.





