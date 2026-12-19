# STAGE3_04_4_1_ARCHITECTURE_VERIFICATION.md — архитектурная проверка реестра секций (read-only)

**Этап:** 3-04.4.1 — дополнительная архитектурная проверка реестра секций.
**Дата:** 18.12.2026.
**Режим:** строго read-only. PHP, CSS, JS, ACF, БД, настройки WordPress, шаблоны и существующие документы **не изменялись**; partial-файлы не создавались; создан только этот отчёт.

Окружение (проверено): WordPress **7.2**, PHP 8.5.12, ACF Free 6.8.13.1, тема `kadence-child`.

---

## 1. Изученные документы и файлы

| Объект | Факт |
|---|---|
| `ARCHITECTURE_SPEC.md` (ред. 2.1) | §5 (стр. 140–177), §6.1 (стр. 182–195), §6.2 (стр. 197–210), §6.3 (стр. 212–223), §7 (стр. 226–287), §9 (стр. 304–318) |
| `STAGE3_04_2_ARCHITECTURE_DECISIONS.md` | §6.4–6.5 (стр. 155–168), §12 (план) |
| `STAGE3_04_4_SECTIONS_REGISTRY_REPORT.md` | отчёт реализации реестра (17 184 Б, 166 строк) |
| `inc/sections.php` | 11 837 Б; реестр (44–73), `yk_city_get_section` (82), `yk_city_section_toggle_is_on` (105), `yk_city_section_has_data` (151), `yk_city_section_is_enabled` (181), `yk_city_section_has_calculator` (207), `yk_city_section_has_final_cta` (221), `yk_render_city_sections` (242) |
| `inc/template-tags.php` | 14 133 Б; `yk_city_get_h1` (36), `yk_city_post_id` (88), `yk_city_field` (113), `yk_city_field_bool` (158), `yk_city_field_html` (206), `yk_city_lines` (252), `yk_city_common_faq` (293), `yk_city_local_faq` (309), `yk_city_has_content` (345), `yk_city_has_local_data` (362), `yk_city_has_faq` (391) |
| `inc/affiliate.php` | `yk_get_affiliate_url` (173), `yk_is_affiliate_ready` (197), `yk_cta_button_shortcode` (210), активная ссылка `rel="nofollow sponsored noopener"` (233), неактивный `<span class="yk-cta-btn … yk-cta-btn--disabled" aria-disabled="true">` (240), `add_shortcode('yk_cta_button')` (251) |
| `inc/acf-schema.php` | `group_yk_city_sections` (119–243): 9 `true_false`, `default_value = 1`; `group_yk_city_main` (50–114) |
| Ядро WP | `wp-includes/version.php`: `$wp_version = '7.2'`; `wp-includes/general-template.php:167` — `function get_template_part( $slug, $name = null, $args = array() )`; `wp-includes/template.php:848` — `function load_template( $_template_file, $load_once = true, $args = array() )` |
| `single-yc_city.php` | 252 Б: `require get_stylesheet_directory() . '/page-templates/page-city.php';` |
| `page-templates/page-city.php` | 16 711 Б, 252 строки — фактический legacy-рендер города |
| `template-parts/city/` | 10 заглушек (216–240 Б: `hero`, `calculator`, `formats`, `how-work`, `conditions`, `steps`, `audience`, `local`, `faq`, `final-cta`) с PHPDoc + `ABSPATH`-guard; `content-zone.php` **отсутствует** |
| Плагин калькулятора | `kurier-calculator.php`: class `KurierCalculator` (15), `add_shortcode('yandex_calc', …)` (47), `get_cities()` (57), `render_shortcode()` (669), JS-фоллбэк на «Москва» (1064) |
| `MOSCOW_PAGE_DRAFT.md` (ред. 1.2) | CTA/якоря: стр. 113–114, 116, 162, 202, 332, 566; блок 6b (340–406) |

Отсутствующих документов нет.

---

## 2. Проверка №1 — контракт передачи объекта города

### 2.1. Факты (ядро WordPress 7.2)

- `get_template_part( $slug, $name = null, $args = array() )` (`wp-includes/general-template.php:167`): докблок — «The `$args` parameter was added» (с 5.5.0); вызов идёт через `locate_template( $templates, true, false, $args )` — третий аргумент это **массив**, передаваемый подключаемому файлу.
- `load_template( $_template_file, $load_once = true, $args = array() )` (`wp-includes/template.php:848`): `$args` — параметр функции; файл подключается через `require`, поэтому внутри partial **доступна локальная переменная `$args`** ровно с переданным значением. Также объявляется `global $post` и выполняется `extract( $query_vars, EXTR_SKIP )`.
- Хук `get_template_part` получает `$slug, $name, $templates, $args`.
- При `$name = null` (`(string) null === ''`) подключается только `{slug}.php`.

### 2.2. Факты (фактический код реестра)

`inc/sections.php:242–287`:
```php
$resolved = get_post( $post );
if ( ! $resolved ) return;
if ( isset( $resolved->post_type ) && 'yc_city' !== $resolved->post_type ) return;
$post = $resolved;
...
get_template_part(
    'template-parts/city/' . $partial,
    null,
    array( 'post' => $post )
);
```
- В `$args` передаётся **ровно один ключ `post`** со значением `WP_Post` (после `get_post()`).
- Проверено хуком `get_template_part`: `slug=template-parts/city/hero`, `name=''`, `args_keys=post`, `post id=13`, `post_type_field=yc_city`.

### 2.3. Матрица входов `yk_render_city_sections()` (факт, подсчёт вызовов partials)

| Вход | Результат |
|---|---|
| `null` без глобального `$post` (CLI) | 0 вызовов (`get_post(null)` → null → return) |
| `null`, но `global $post` = город 13 | 8 вызовов |
| `13` (int) | 8 вызовов |
| `'13'` (string) | 8 вызовов (`get_post` приводит numeric-строку) |
| `WP_Post` города 19 (Казань) | 7 вызовов (без `local`) |
| `WP_Post` страницы ID 8 (`post_type=page`) | 0 вызовов (guard `post_type`) |
| `999999` | 0 вызовов |
| `stdClass {ID:13}` | 0 вызовов |
| `array(13)` | 0 вызовов |

### 2.4. Неоднозначность `global $post` vs `$args['post']`

Потенциально существует: `load_template()` объявляет `global $post`; в обычном запросе `single-yc_city.php` он совпадает с городом, но при вызове рендера вне основного цикла (шорткод, тест, будущие сценарии) глобальный `$post` может быть другим или отсутствовать. Partial, использующий `global $post` / `the_title()` / `the_ID()` / `the_content()` без явной подготовки, может получить чужой объект.

### 2.5. Вывод

- Контракт работает и однозначен: **`$args['post']` — `WP_Post` города (`post_type = yc_city`)**; ID/строка/null приводятся к `WP_Post` до вызова; чужой/невалидный объект отсекается guard'ом.
- `$args` доступен в partial (WP 7.2, `load_template`), подтверждено исходниками и фактическим вызовом.

### 2.6. Рекомендуемый контракт для 11 partial-файлов (без изменения кода)

1. Начало каждого partial:
   ```php
   if ( ! defined( 'ABSPATH' ) ) { exit; }
   $city = isset( $args['post'] ) && ( $args['post'] instanceof WP_Post ) ? $args['post'] : null;
   if ( ! $city ) { return; }
   ```
2. **Единственный источник данных о городе — `$args['post']`**; `global $post`, `get_the_ID()`, `the_title()`, `the_content()` без явной подготовки не использовать.
3. ACF — только через `yk_city_field*($name, $city->ID)`; название — `$city->post_title`; H1 — `yk_city_get_h1( $city )`.
4. Если partial вызывает `the_content()`/`setup_postdata()` (`content-zone.php`), он обязан сам установить контекст: `$GLOBALS['post'] = $city; setup_postdata( $city ); … the_content(); wp_reset_postdata();`.
5. Partial не переопределяет `$args['post']` и не полагается на другие ключи `$args` (сейчас только `post`).
6. `hero.php` — единственный `<h1>`; `calculator.php` — единственный `id="calc"`; `steps.php` — единственный `id="steps"`.

---

## 3. Проверка №2 — CTA и партнёрская ссылка

### 3.1. Факты

- `inc/affiliate.php`: единственный источник URL — `yk_get_affiliate_url()` (стр. 173) из опции `yk_workle_url` (пустая по умолчанию). `[yk_cta_button]` (210): при валидном URL — `<a … target="_blank" rel="nofollow sponsored noopener">` (233); при пустом/невалидном — `<span class="yk-cta-btn … yk-cta-btn--disabled" aria-disabled="true">` (240), **без `<a>` и без `href`**; `href="#"` и placeholder'ов нет.
- `ARCHITECTURE_SPEC.md`:
  - §6.2 п. 5 (стр. 202–206): `calculator.php` → `[yandex_calc city="…"]`; CTA калькулятора → `yk_get_affiliate_url()`; «если URL пуст — CTA калькулятора неактивен (без `#`)»;
  - **§6.2 п. 9 (стр. 210)**: `final-cta.php`: `yk_get_affiliate_url()`; **«пусто → неактивная кнопка»**; при наличии — `rel="nofollow sponsored noopener"`, `target="_blank"`;
  - §9 (стр. 310–312): CTA внутри `post_content` — только блок «Shortcode» с `[yk_cta_button]`; H1 в блоках не использовать;
  - §6.3 (стр. 212–223): `inc/affiliate.php` — единый источник партнёрской ссылки.
- Черновик `MOSCOW_PAGE_DRAFT.md` (ред. 1.2):
  - блок 1 (стр. 113–116): кнопки hero — **только якоря** `#calc` / `#steps`; «Регистрационной CTA в hero нет»;
  - блок 2 (стр. 162): CTA внутри калькулятора + мобильный дубль `[yk_cta_button text="Оставить заявку"]`; «при пустом `yk_workle_url` обе кнопки неактивны»;
  - блок 6 (стр. 332): основная CTA `[yk_cta_button text="Оставить заявку" size="large"]` — «при пустом `yk_workle_url` кнопка неактивна»;
  - блок 6b (стр. 344): CTA в контент-зоне — при необходимости 1 мягкая через `[yk_cta_button]`;
  - блок 10 (стр. 566): кнопка финального CTA — «при пустом `yk_workle_url` кнопка неактивна».
- Фактический реестр (`inc/sections.php`): `steps` — `has_data = null` (не гейтится по URL); `final_cta` — `has_data = 'yk_city_section_has_final_cta'` (стр. 61, 221–227) → при пустом `yk_workle_url` секция **не выводится** (подтверждено тестом этапа 3-04.4: `final_cta enabled=false`).


### 3.2. Ответы на вопросы

| Вопрос | Ответ |
|---|---|
| 1. Где архитектурно разрешены партнёрские CTA | `calculator` (CTA плагина + мобильный дубль), `steps` (основная CTA), `final_cta` (CTA + дисклеймер), `content_zone` (опционально 1 мягкая CTA в блоке Shortcode). **В hero партнёрских CTA нет** |
| 2. Должна ли кнопка внутри `steps` существовать | Да — по черновику блок 6 (стр. 332) это основная CTA секции |
| 3. Поведение при пустом `yk_workle_url` | По архитектуре/черновику — **неактивный `<span>`** (`aria-disabled="true"`, без `<a>`/`href`); реализовано в `inc/affiliate.php:240` |
| 4. Появится ли неработающая ссылка или `#` | Нет: `[yk_cta_button]` при пустом URL не выводит `<a>`/`href`; `#` не используется |
| 5. Дублирует ли `steps` финальный CTA | Нет: разные блоки структуры (шаг 6 «как начать», шаг 10 — точка решения) |
| 6. Отдельные правила доступности CTA в hero и калькуляторе | **Hero:** партнёрского CTA нет (только якоря, §4). **Калькулятор:** отдельное правило не требуется — состояние кнопки плагина определяется через `yk_get_affiliate_url()`; секция гейтится только по наличию шорткода; мобильный дубль — тот же `[yk_cta_button]` |

### 3.3. Обнаруженное противоречие C-CTA (требует решения владельца)

**Факт:** реестр скрывает `final_cta` целиком при пустом `yk_workle_url` (`inc/sections.php:61`, `221–227`; подтверждено: `final_cta has_data=false, enabled=false`). При этом:
- `ARCHITECTURE_SPEC.md` §6.2 п. 9 (стр. 210) предписывает для `final-cta.php` при пустом URL **неактивную кнопку** (секция присутствует);
- черновик, блок 10 (стр. 566): «при пустом `yk_workle_url` кнопка неактивна» — также предполагает присутствие блока;
- внутренняя несогласованность: `steps` (та же основная CTA `[yk_cta_button]`) выводится с неактивной кнопкой, а `final_cta` — скрыт.

**Причина:** требование задания 3-04.4 («Final CTA — проверь наличие реального CTA URL; неактивную ссылку нельзя считать полноценным CTA») реализовано как гейт в реестре; это расходится с архитектурной спецификацией и черновиком.

**Варианты (решение — за владельцем):**

| Вариант | Что делаем | Плюсы | Минусы | Нужна правка кода |
|---|---|---|---|---|
| **A (по спецификации §6.2)** | Убрать `has_data` у `final_cta`: секция выводится по переключателю, partial показывает неактивную кнопку при пустом URL | Соответствие ARCHITECTURE §6.2 и черновику; единое поведение CTA (`steps`/`final_cta`); дисклеймер остаётся на странице | До заполнения URL видна неактивная кнопка | **Да** — `inc/sections.php` (строка 61) |
| **B (как в 3-04.4)** | Оставить гейт: `final_cta` появляется только при настроенном URL | На странице нет неактивной финальной кнопки | Расхождение со спецификацией §6.2; `steps` и `final_cta` ведут себя по-разному | Нет |

В любом случае partial `final-cta.php` должен корректно обрабатывать пустой URL (никаких `<a href="#">`).


---

## 4. Проверка №3 — якоря Hero

### 4.1. Факты

- Черновик (стр. 113–114): primary «Рассчитать доход» → `#calc`; secondary «Как стать курьером» → `#steps`.
- Источник якорей — решения 3-04.2 (§5, строка 1 hero; §2.5): `id="calc"` — в `calculator.php`, `id="steps"` — в `steps.php`. Сейчас partials — заглушки; в legacy `page-city.php` этих id нет (`id="calc"` — 0, `id="steps"` — 0 в HTML, проверено ранее).
- Якорь `#calc` упоминается и в блоке 3 (стр. 202: ссылка «Посчитать доход в калькуляторе → `#calc`»), т. е. ссылки на `#calc` есть не только в hero.
- Доступность целевых секций:
  - `calculator` — `section_calculator` + `has_data = yk_city_section_has_calculator` (шорткод `yandex_calc`); может быть выключена тумблером или отсутствием плагина;
  - `steps` — `section_steps`, `has_data = null`; может быть выключена тумблером.
- Если целевая секция не выведена, якорь ведёт «в никуда»; fallback в реестре/архитектуре не предусмотрен.

### 4.2. Предлагаемое правило (без изменения кода и ACF)

1. В `hero.php` (и в любых других partials со ссылками `#calc`/`#steps`, включая `formats.php` для `#calc`) перед выводом якорной ссылки проверять доступность целевой секции:
   ```php
   $calc_on  = function_exists( 'yk_city_section_is_enabled' ) && yk_city_section_is_enabled( 'calculator', $city );
   $steps_on = function_exists( 'yk_city_section_is_enabled' ) && yk_city_section_is_enabled( 'steps', $city );
   ```
2. Если цель недоступна — элемент **не выводится** (не заменять на выдуманную ссылку/другой якорь). Если недоступны обе — hero выводится без якорных кнопок.
3. Целевые partials обязаны гарантировать id: `calculator.php` — корневой `id="calc"` (строго один раз), `steps.php` — `id="steps"` (строго один раз); дублирование id запрещено.
4. Правило распространяется на все внутренние якорные ссылки страницы.
5. Реализуется на этапе partials; правка `inc/sections.php` **не требуется** — `yk_city_section_is_enabled()` уже есть.

---

## 5. Проверка №4 — окончательные имена функций

| Назначение | Имя в архитектуре | Фактическое имя (`inc/sections.php`, 3-04.4) | Рекомендованное окончательное имя |
|---|---|---|---|
| Реестр секций | `yk_city_sections_registry()` (`STAGE3_04_2` §6.5) | `yk_city_get_sections()` (стр. 44) | **`yk_city_get_sections()`** |
| Одна запись реестра | не определено | `yk_city_get_section( $key )` (82) | **`yk_city_get_section()`** |
| Проверка переключателя ACF | отдельно не выделено | `yk_city_section_toggle_is_on( $toggle, $post )` (105) | **`yk_city_section_toggle_is_on()`** |
| Проверка наличия данных | отдельно не выделено | `yk_city_section_has_data( $key, $post )` (151) | **`yk_city_section_has_data()`** |
| Доступность секции (toggle + data) | `yk_city_section_enabled()` (`STAGE3_04_2` §6.5) | `yk_city_section_is_enabled( $key, $post )` (181) | **`yk_city_section_is_enabled()`** |
| Точка входа рендера | **`yk_render_city_sections( $post )`** (`ARCHITECTURE_SPEC` §6.2 стр. 199) | `yk_render_city_sections( $post = null )` (242) | **`yk_render_city_sections()`** — совпадает со спецификацией ✔ |
| Рендер одной секции | `yk_city_render_section()` (`STAGE3_04_2` §6.5) | нет (цикл внутри `yk_render_city_sections()`, 259–286) | не требуется (при необходимости — отдельным решением) |
| Data-callback калькулятора | не определено | `yk_city_section_has_calculator()` (207) | **`yk_city_section_has_calculator()`** |
| Data-callback final CTA | не определено | `yk_city_section_has_final_cta()` (221) | **`yk_city_section_has_final_cta()`** (с учётом решения C-CTA) |

**Вывод:** единый API следующих этапов — **фактические имена**; точка входа совпадает с `ARCHITECTURE_SPEC` §6.2. Имена из §6.4–6.5 решений 3-04.2 (`yk_city_sections_registry`, `yk_city_section_enabled`, `yk_city_render_section`) — устаревшая формулировка; алиасы и переименования не выполняются.


---

## 6. Проверка №5 — статические секции и источники данных

| Секция | Статические данные (PHP-partial, черновик 1.2) | Из ACF | Из калькулятора | Требуют подтверждения (статусы) | Достаточно `has_data = null`? |
|---|---|---|---|---|---|
| `formats` | H2/интро, 3 карточки (описание, «что нужно», ограничения), скидки до 40 %, ссылка `#calc` — блок 3 | только переключатель `section_formats` | ставки форматов числами **не выводятся** (N-13); текст отсылает к калькулятору | тексты — редакционные [Р]; скидки (E02 [П]) — проверить актуальность акций; требования к вело/СИМ/авто — отсылка к 8A | **Да** — тексты всегда есть |
| `how_work` | H2/интро, 4 шага (слот → заказ → доставка → вознаграждение), подпись, определение слота — блок 4 | только переключатель | нет | слот — C01 [П]; шаги 2–3 — редакционные [Р] | **Да** — полностью общий текст |
| `conditions` | 5 H3-панелей (Кто может / Документы / График и совмещение / Выплаты / Экипировка) + callout «Перед стартом» — блок 5 | только переключатель | нет | часть [П], часть [ПР] (медкнижка A06, опыт A07, налоги D06/D07, корректировки C13); **дату проверки не выводить** (N-19, C5) | **Да** — тексты есть; оговорки сохраняет partial |
| `steps` | H2/интро, 4 шага (в т. ч. «Шаг 3. Москва: КИС „АРТ“»), callout «не гарантия трудоустройства», основная CTA — блок 6 | только переключатель | нет | M-факты [ПО]; сроки/дата обязательности КИС не публикуются (M10, M18); **шаг 3 специфичен для Москвы** (см. прим.) | **Да** — контент есть; CTA-состояние — вне реестра |
| `audience` | H2/интро, 2 H3-блока, 5 сценариев-вопросов, «Скорее не подойдёт, если…» — блок 7 | только переключатель | нет | «Нет опыта» — A07 [ПР]; «без опыта» запрещено (X04); без медицинских формулировок | **Да** — полностью общий текст |
| `hero` | eyebrow «Партнёрский проект · {Город}», H1-fallback, лид по умолчанию, 4 чипа, 2 кнопки-якоря, медиа-заглушка | `h1_title`, `city_name_prepositional`, `city_intro`, `city_hero_image` (array); `city_data_verified` — **не выводить** (N-19) | нет | чипы: 18+ (A01 [П]), «Расчёт — за 4 недели», «Ставки — данные партнёрской программы» (D14 [ПР]) | **Да** — при пустых ACF работают fallback'и |

**Вывод:** для `formats`, `how_work`, `conditions`, `steps`, `audience` отдельный `has_data` не нужен: содержимое — тексты шаблона (ARCHITECTURE §6.3), нет зависимости от ACF-данных города и нет выдуманных ставок/сроков. Риск «пустой секции» отсутствует; контентный риск закрывается текстами черновика.

**Примечания для этапа partials (правка реестра не требуется):**
1. `steps.php`: шаг 3 про КИС «АРТ» — московский (M-факты); для остальных городов его нужно скрывать/переформулировать (на этапе partials или ЭТАП 8).
2. `hero`: `city_hero_image` возвращается массивом — проверять `isset($img['url'])`, экранировать `url`/`alt`.
3. `hero`: кнопки-якоря — правило §4.2.
4. Числовые ставки/доходы/сроки/районы в этих секциях не выводятся (N-13, N-04, M10, M18).


---

## 7. Проверка №6 — калькулятор

### 7.1. Факты

- Шорткод зарегистрирован: `add_shortcode('yandex_calc', [$this, 'render_shortcode'])` (`kurier-calculator.php:47`); фактически `shortcode_exists('yandex_calc')` → **true**; класс `KurierCalculator` существует; публичные методы: `get_cities()` (57), `get_cta_link()` (85), `render_shortcode($atts)` (669).
- Данные городов: `get_cities()` (57) — опция `kc_cities_data`; при пустой/некорректной опции используется `default_cities()` (фоллбэк). Фактически — **186 городов**.
- `render_shortcode()` (669): `shortcode_atts(['city' => 'Москва'])`, пустой `city` → «Москва»; всегда печатает контейнер `#calc-yandex-eda` (собственные inline CSS/JS); JS: `if (!initialCity || !setCity(initialCity)) { setCity('Москва'); }` (1064) — неизвестный город молча заменяется на Москву.
- Сопоставление названий: **все 20 названий городов (`post_title`) найдены в списке 186 городов плагина** (проверено: расхождений 0).
- CTA плагина: `get_cta_link()` → `yk_get_affiliate_url()`; при пустом URL — неактивный `<span class="calc-btn calc-btn--disabled">` (патч этапа 5), без `#`.

### 7.2. Разделение ответственности

| Уровень | Что проверяется | Вывод |
|---|---|---|
| **Реестр** (`yk_city_section_has_calculator`) | `shortcode_exists('yandex_calc')` | Достаточно для допуска: шорткод зарегистрирован → плагин активен → виджет отрендерится (при пустой опции — за счёт `default_cities()`) |
| **Partial** (`calculator.php`) | передать `[yandex_calc city="{название города}"]` из `$city->post_title` (непустое); предупреждение о реферальной надбавке **до** виджета; `id="calc"` | проверка корректности города/разметки — на этапе partial |
| **Гарантируется интеграцией** | рендер контейнера, расчёт, JS-фоллбэк города, состояние CTA плагина | плагин не меняется |

### 7.3. Возможен ли пустой/ошибочный калькулятор при зарегистрированном шорткоде

- Пустой вывод: нет — `render_shortcode()` всегда печатает разметку; пустой список городов заменяется `default_cities()`.
- Ошибочный город: возможен только при несовпадении названия города с данными плагина — тогда виджет молча покажет Москву (стр. 1064). Для текущих 20 городов совпадение 100 %; **риск актуален для будущего импорта 186 городов** (ЭТАП 8): `post_title` должны совпадать с ключами `city` в данных плагина (или partial должен проверять наличие города).
- Проверять наличие данных конкретного города **в реестре не нужно** (реестр не знает про плагин и его данные; это задача partial/импорта). Дополнительная проверка `class_exists('KurierCalculator')` в `yk_city_section_has_calculator()` не требуется: `shortcode_exists` уже подразумевает загрузку класса.

**Вывод:** `shortcode_exists('yandex_calc')` — достаточный критерий допуска секции на уровне реестра; уточнения — внутри partial. Плагин не изменяется.

---

## 8. Итоговое решение

### 8.1. Категория: **C — требуется согласованная точечная корректировка `inc/sections.php` (или явное решение владельца оставить текущее поведение)**

Причина: единственное **кодовое** расхождение с утверждённой архитектурой — гейт секции `final_cta` по наличию партнёрского URL (`inc/sections.php:61`, `221–227`), тогда как `ARCHITECTURE_SPEC.md` §6.2 п. 9 (стр. 210) и черновик (блок 10, стр. 566) предусматривают вывод секции с **неактивной кнопкой** при пустом URL; к тому же `steps` (та же CTA) выводится с неактивной кнопкой — поведение несогласовано.

### 8.2. Что требуется решить до создания partials

| № | Решение | Почему нужно | Влияет ли на PHP |
|---|---|---|---|
| **D-1** | **CTA финального блока:** вариант A (по §6.2 — убрать гейт `has_data` у `final_cta`, partial показывает неактивную кнопку) или вариант B (оставить гейт, как в 3-04.4) | Прямое противоречие реестра и архитектуры; от выбора зависит, нужен ли `final-cta.php` вывод при пустом URL и правка строки 61 `sections.php` | При A — **да** (1 строка); при B — нет |
| **D-2** | **Правило якорей:** hero (и `formats`) выводит ссылку `#calc`/`#steps` только если целевая секция `is_enabled()`; целевые partials гарантируют `id="calc"`/`id="steps"` | Иначе при выключенном переключателе/отсутствии шорткода — «мёртвый» якорь | Нет (реализуется в partials) |
| **D-3** | **Контракт partials:** `$args['post']` (`WP_Post`, `yc_city`) — единственный источник; guard в начале; `content-zone.php` сам делает `setup_postdata`/`wp_reset_postdata` | Исключает зависимость от глобального `$post` и чужой объект | Нет |
| **D-4** | **Единый API имён:** закрепить фактические имена (`yk_city_get_sections`, `yk_city_get_section`, `yk_city_section_toggle_is_on`, `yk_city_section_has_data`, `yk_city_section_is_enabled`, `yk_render_city_sections`); имена из решений 3-04.2 — устаревшие | Иначе partials/подключение будут ссылаться на несуществующие имена | Нет |
| **D-5** | **Контент `steps`:** показывать ли шаг 3 (КИС «АРТ») только для Москвы | Московский шаг в общем шаблоне 186 городов | Нет (тексты partial) |

### 8.3. Что НЕ требует изменений (проверено)

- Контракт передачи `$args['post']` и guard'ы `yk_render_city_sections()` — работают (WP 7.2).
- `shortcode_exists('yandex_calc')` как критерий допуска калькулятора — достаточно; все 20 городов есть в данных плагина.
- `has_data = null` для `formats`, `how_work`, `conditions`, `steps`, `audience`, `hero` — корректно.
- CTA-механизм `[yk_cta_button]` — при пустом URL неактивный `<span>`, без `#`/placeholder; `steps`-CTA существует по структуре и не дублирует финальный CTA.
- Якоря и правило их вывода — решаются в partials (D-2), без правки реестра.

### 8.4. Если владелец выберет вариант B по D-1

Тогда категория понижается до **B**: к созданию partials можно переходить после фиксации правил D-2…D-5 (без изменения PHP).

---

**Статус:** проверка выполнена в режиме read-only. Изменений в PHP, CSS/JS, ACF, БД, настройки WordPress и существующие документы не вносилось; partials не создавались; создан только этот отчёт.

