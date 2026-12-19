# STAGE 3-04.6.0 — READ-ONLY аудит готовности к интеграции городской страницы

**Режим:** только чтение (файлы темы, `php -l`, read-only `wp-load.php` в CLI, HTTP GET текущей страницы). Дата: 19.12.2026.
**Объект:** 11 секций городской страницы, `inc/sections.php`, цепочка шаблонов, CSS, зависимости, документация.

---

## 1. Краткое резюме

**Вердикт: `NOT READY`.**

Что уже готово:
- **10 из 11 partials** реализованы, проходят `php -l`, соответствуют контракту D-3 (`$args['post']`, `WP_Post`, `yc_city`, `ABSPATH`), без SQL/прямого ACF, с корректным экранированием;
- **секционный реестр** корректен: 11 записей, порядок 1–11, toggle/`has_data` соответствуют итоговым решениям (D-1: `final_cta` с `has_data = null`), вызов передаёт `array( 'post' => $post )`;
- FAQ реализован: 7 общих пар + Q8 (Москва) — `has_faq` = `true` у всех 20 городов; якоря `#calc`, `#steps`, `#conditions` присутствуют и уникальны, ссылки на них закрыты проверками доступности (D-2);
- текущая страница (legacy) отвечает HTTP 200; реестр в рабочем шаблоне **не подключён** (подтверждено runtime: все `yk_city_section_*` = `no`).

Что **блокирует интеграцию и запуск** (P0):
1. `template-parts/city/final-cta.php` — **заглушка 222 Б** → 11-я секция не реализована; после перехода на реестр финальный CTA исчезнет.
2. **CSS практически отсутствует**: из 68 `yk-*`-классов, используемых в partials, в `main.css`/`conversion.css`/`style.css` определены только **3** (`.yk-section`, `.yk-container`, `.yk-container--wide`). Новая страница будет без оформления.

Дополнительно (P1): нет шаблона-обёртки для реестра (`get_header`/`get_footer`, `<main>`/`<article>`), нет хлебных крошек и блока перелинковки в новых partials; активна legacy-разметка FAQ с повреждёнными текстами; в `functions.php` всё ещё выводится JobPosting JSON-LD, что противоречит `ARCHITECTURE_SPEC.md:352`.

---

## 2. Фактическое состояние проекта

**Легенда проверок:** `[К]` — подтверждено исходным кодом; `[WP]` — подтверждено реальным WordPress (CLI `wp-load.php`); `[HTTP]` — подтверждено HTTP-запросом; `[T]` — проверено изолированным тестом (из отчётов предыдущих этапов) / расчётно; `[Н]` — не проверено.

### 2.1. Файлы темы `kadence-child`

| Файл | Размер, Б | `php -l` |
|---|---|---|
| `template-parts/city/hero.php` | 5 449 | OK |
| `template-parts/city/calculator.php` | 8 389 | OK |
| `template-parts/city/formats.php` | 7 537 | OK |
| `template-parts/city/how-work.php` | 4 422 | OK |
| `template-parts/city/conditions.php` | 14 279 | OK |
| `template-parts/city/steps.php` | 10 657 | OK |
| `template-parts/city/content-zone.php` | 7 501 | OK |
| `template-parts/city/audience.php` | 6 291 | OK |
| `template-parts/city/local.php` | 4 501 | OK |
| `template-parts/city/faq.php` | 4 458 | OK |
| `template-parts/city/final-cta.php` | **222 (заглушка)** | OK |
| `inc/sections.php` | 11 810 | OK |

`[К]` `functions.php` — подключения: `inc/post-types.php` (32), `inc/assets.php` (33), `inc/acf-schema.php` (34), `inc/affiliate.php` (35), `inc/template-tags.php` (36), `includes/content-pages.php` (290). **`inc/sections.php` не подключён.**

### 2.2. Runtime-проверка (`[WP]`, CLI `wp-load.php`, Local `php.ini`, без записи)

```
theme=kadence-child
yk_city_common_faq=yes  yk_city_local_faq=yes  yk_city_has_faq=yes  yk_city_has_content=yes
yk_city_has_local_data=yes  yk_city_get_h1=yes  yk_get_affiliate_url=yes  yk_is_affiliate_ready=yes
yk_city_section_is_enabled=no  yk_city_get_sections=no  yk_render_city_sections=no
short_yandex_calc=yes  yk_cta_button=yes  yk_city_calculator=yes
workle_url_len=0  affiliate_ready=no
== moskva (id 13, post_type=yc_city) ==
  section_calculator=1 section_formats=1 section_how_work=1 section_conditions=1 section_steps=1
  section_audience=1 section_local=1 section_faq=1 section_final_cta=1
  content_len=0 has_content=0 has_local_data=1 local_faq=0 has_faq=1 common_faq=7
  h1=Работа курьером в Яндекс Еде — Москва
== kazan (id 19, post_type=yc_city) ==
  (все toggle = 1 — по умолчанию)
  content_len=0 has_content=0 has_local_data=0 local_faq=0 has_faq=1 common_faq=7
  h1=Работа курьером в Яндекс Еде — Казань
post_type_slug=rabota-kurerom has_archive=1
```

### 2.3. HTTP-проверка текущей страницы (`[HTTP]`)

`GET http://ya-kurier.local/rabota-kurerom/moskva/` → **200**, 150 298 Б. Маркеры выдачи:
- присутствуют: `entry-title`, `yc-hero`, `yc-faq`, `lc-spoiler`, `yc-final-cta`, `yc-related`, `yk-breadcrumbs`;
- отсутствуют: `yk-faq-section`, `yk-hero`, `yk-section-head`, `id="calc"`, `id="steps"`, `id="conditions"`;
- `id="calc-yandex-eda"` — 1 экземпляр.

→ фактически работает **legacy-шаблон**, реестр не подключён. (`https://` из CLI отдал ошибку соединения; проверка выполнена по `http://`.)

## 3. Проверка 11 секций

### 3.1. Сводная таблица

| # | Секция | Файл | `ABSPATH` | `$args['post']` + `WP_Post` + `yc_city` | Внешний тег | H1/H2/H3 | `id` | Особенности |
|---|---|---|---|---|---|---|---|---|
| 1 | hero | `hero.php` | да | да | `<section class="yk-hero yk-hero--city">` (без `.yk-section` — по DS §7.2) | 1 / 0 / 0 | — | H1 через `yk_city_get_h1( $city )` (стр. 36, 89); `.yk-container` внутри (стр. 83); ссылки `#calc`/`#steps` закрыты `$calc_enabled`/`$steps_enabled` (69–70, 102–111) |
| 2 | calculator | `calculator.php` | да | да | `<section class="yk-section yk-calc-section" id="calc">` | 0 / 1 / 5 | `calc` | `[yandex_calc city="…"]` через `do_shortcode` (36–43), CTA `[yk_cta_button]` (48–53); H2 через `yk_city_field('city_name_prepositional')` |
| 3 | formats | `formats.php` | да | да | `<section class="yk-section yk-formats">` | 0 / 1 / 1 | — | ссылка `#calc` под `$calc_enabled` (96, 131–134); **московские отсылки к local без проверки `local` (82–87)** |
| 4 | how_work | `how-work.php` | да | да | `<section class="yk-section yk-how-work">` | 0 / 1 / 1 | — | ссылка на conditions под `$conditions_enabled` (37) |
| 5 | conditions | `conditions.php` | да | да | `<section class="yk-section yk-conditions" id="conditions">` | 0 / 1 / 1 | `conditions` | московские пункты под `$is_moscow`; зависимости от `steps`/`content_zone`/`local` через `yk_city_section_is_enabled` (55–57); гейт local есть (115) |
| 6 | steps | `steps.php` | да | да | `<section class="yk-section yk-steps-section" id="steps">` | 0 / 1 / 1 | `steps` | московский шаг КИС (D-5); ссылка `#conditions` под `$conditions_available` (53, 99–102); CTA `[yk_cta_button]` (127–133) |
| 7 | content_zone | `content-zone.php` | да | да | `<section class="yk-section yk-content-zone">` | 0 / 0 / 0 | — | `the_content()` (115) с сохранением/восстановлением `$GLOBALS['post']` и 9 globals (79–96, 160–171), без `wp_reset_postdata()`; ранний `return`, если `post_content` пуст |
| 8 | audience | `audience.php` | да | да | `<section class="yk-section yk-audience">` | 0 / 1 / 2 | — | статический контент; без ссылок/CTA (Q5/Q6 аудита) |
| 9 | local | `local.php` | да | да | `<section class="yk-section yk-local">` | 0 / 1 / 1+ | — | 8A HTML через `yk_city_field_html`; 8B — 4 списка в фиксированном порядке; сценарий B — собственный H2; `local_faq_*` не выводит (Q4) |
| 10 | faq | `faq.php` | да | да | `<section class="yk-section yk-faq-section">` | 0 / 1 / 0 | — | Q1–Q7 из `yk_city_common_faq()`, Q8 только `post_name==='moskva'` (69–74), локальные пары из `yk_city_local_faq( $city )` (76–90); без дедупликации (RD-3); `section_faq` не проверяет (RD-5) |
| 11 | final_cta | `final-cta.php` | да (заглушка) | **нет** | — (нет разметки) | — | — | **заглушка 222 Б** (`if ( ! defined( 'ABSPATH' ) ) exit;` + комментарий) — секция не реализована |

### 3.2. Проверки по всем секциям (сводно)

| Проверка | Результат |
|---|---|
| `$args['post']`, `WP_Post`, `yc_city` | `[К]` есть во всех 10 реализованных; в `hero/calculator/how-work/formats` guard выполнен в виде тернарного присваивания `$city = …`, в остальных — `if ( isset( $args ) … )`; в `final-cta.php` отсутствует (заглушка) |
| Использование helper'ов | `[К]``yk_city_field`, `yk_city_field_html`, `yk_city_lines`, `yk_city_get_h1`, `yk_city_common_faq`, `yk_city_local_faq`, `yk_city_section_is_enabled` (с `function_exists`) — только существующие функции из `inc/template-tags.php` и `inc/sections.php` |
| Прямой ACF (`get_field`) | `[К]` 0 вхождений в partials — ACF читается только через helper'ы (D-3 п.5) |
| SQL / `WP_Query` / `get_posts` | `[К]` 0 в коде (совпадения в `content-zone.php` — только комментарии) |
| Глобальный `$post` | `[К]` в коде не используется как источник города; `content-zone.php` — только сохранение/установка/восстановление `$GLOBALS['post']` для `the_content()` (D-3 п.7) |
| `id` | `[К]` ровно три: `calc` (`calculator.php:100`), `conditions` (`conditions.php:148`), `steps` (`steps.php:134`); уникальны; ссылки на них закрыты проверками (D-2) |
| H1 | `[К]` только в `hero.php:89`; в остальных 0 |
| SVG | `[К]` 0 в partials (иконок нет; RD-2) |
| Экранирование | `[К]` `esc_html()`, `esc_attr()`, `esc_url()`; `nl2br( esc_html() )` для FAQ-ответов и `city_intro`; вывод шорткодов — через `do_shortcode()` с проверкой наличия |
| Пустые поля | `[К]`/`[WP]` local: Казань `has_local_data=0` → секция не выводится; content-zone: `post_content` пуст у Москвы и Казани → не выводится; FAQ: общие 7 → выводится |
| Зависимости от отсутствующих функций | `[К]` нет (везде `function_exists`/проверка shortcode) |

## 4. Проверка секционного реестра

### 4.1. Фактическое содержимое `inc/sections.php` (11 записей, строки 50–62)

| # | Ключ | order | partial | toggle | has_data | Файл partial |
|---|---|---|---|---|---|---|
| 1 | `hero` | 1 | `hero` | `null` | `null` | `hero.php` — OK |
| 2 | `calculator` | 2 | `calculator` | `section_calculator` | `yk_city_section_has_calculator` | `calculator.php` — OK |
| 3 | `formats` | 3 | `formats` | `section_formats` | `null` | `formats.php` — OK |
| 4 | `how_work` | 4 | `how-work` | `section_how_work` | `null` | `how-work.php` — OK |
| 5 | `conditions` | 5 | `conditions` | `section_conditions` | `null` | `conditions.php` — OK |
| 6 | `steps` | 6 | `steps` | `section_steps` | `null` | `steps.php` — OK |
| 7 | `content_zone` | 7 | `content-zone` | `null` | `yk_city_has_content` | `content-zone.php` — OK |
| 8 | `audience` | 8 | `audience` | `section_audience` | `null` | `audience.php` — OK |
| 9 | `local` | 9 | `local` | `section_local` | `yk_city_has_local_data` | `local.php` — OK |
| 10 | `faq` | 10 | `faq` | `section_faq` | `yk_city_has_faq` | `faq.php` — OK |
| 11 | `final_cta` | 11 | `final-cta` | `section_final_cta` | `null` | `final-cta.php` — **заглушка** |

`[К]` Порядок 1–11 совпадает с утверждённой последовательностью (`ARCHITECTURE_SPEC.md` §6.1: hero → calculator → formats → how_work → conditions → steps → content_zone → audience → local → faq → final_cta); имена partial соответствуют файлам; сортировка по `order` (64–69).

### 4.2. Соответствие решениям D-1…D-5 (`STAGE3_04_4_2_ARCHITECTURE_DECISIONS_FINAL.md`)

> Примечание: решения D-1…D-5 находятся в `STAGE3_04_4_2_..._FINAL.md` (стр. 21–79), а не в `STAGE3_04_2_ARCHITECTURE_DECISIONS.md` (в задании указан другой файл). В `STAGE3_04_2` зафиксированы более ранние формулировки API; по D-4 имена `yk_city_sections_registry`/`yk_city_section_enabled`/`yk_city_render_section` считать устаревшими.

| Решение | Требование | Факт |
|---|---|---|
| D-1 | `final_cta`: `has_data = null` (доступность только по toggle); `yk_city_section_has_final_cta()` сохранена, не используется | `[К]` строка 61 — `has_data => null`; функция есть (212–228), в реестре не указана — соответствует решению |
| D-2 | Ссылки `#calc`/`#steps`/`#conditions` — только при доступности целевой секции; ровно один `id` | `[К]` hero: `$calc_enabled`/`$steps_enabled` (69–70, 102–111); formats: `#calc` под `$calc_enabled` (131–134); steps: `#conditions` под `$conditions_available` (99–102); how-work: `$conditions_enabled` (37); условия: `content_zone/steps/local` (55–57). `id` — по одному |
| D-3 | Контракт partial: `$args['post']`, `WP_Post`+`yc_city`, `ABSPATH`, без глобального `$post`, ACF с явным ID, H1 только в hero, content-zone восстанавливает `$post` | `[К]` см. §3.2 — выполнено в 10 реализованных; `final-cta.php` — заглушка |
| D-4 | Имена API: `yk_city_get_sections`, `yk_city_get_section`, `yk_city_section_toggle_is_on`, `yk_city_section_has_data`, `yk_city_section_is_enabled`, `yk_render_city_sections` | `[К]` совпадает (44, 82, 105, 151, 181, 242). `[WP]` в runtime функции отсутствуют (модуль не подключён) |
| D-5 | Московский шаг КИС — только Москва | `[К]` `steps.php`; `conditions.php:83–87` — КИС только при `$is_moscow` |

### 4.3. Поведение реестра при рендере

`[К]` `yk_city_section_is_enabled($key,$post)` = toggle (`yk_city_section_toggle_is_on` → `yk_city_field_bool(..., true)`) **И** `yk_city_section_has_data()`; `yk_render_city_sections()`: `get_post($post)` → проверка `post_type === 'yc_city'` (248–250) → цикл по реестру → `locate_template()`-проверка существования partial (271–277) → `get_template_part( 'template-parts/city/' . $partial, null, array( 'post' => $post ) )` (279–285).

`[К]`/`[WP]` **реестр не подключён**: `functions.php` не содержит `require_once … inc/sections.php`; в runtime `function_exists('yk_city_section_is_enabled')` = `no`. Текущая страница использует legacy-шаблон (§5).

---

## 5. Текущая цепочка вывода городской страницы

`[К]` Фактическая последовательность:

1. **URL** `/rabota-kurerom/moskva/` → CPT `yc_city` (rewrite slug `rabota-kurerom`; `has_archive=1` — `[WP]`).
2. **Template hierarchy WP**: `single-yc_city.php` (существует в корне дочерней темы) — специальных фильтров шаблона в `functions.php` нет (`template_include`/`single_template` не добавляются — `[К]`).
3. **`single-yc_city.php`** (11 строк): `require get_stylesheet_directory() . '/page-templates/page-city.php';` (строка 11) — заголовок «Delegates rendering to the city page template».
4. **`page-templates/page-city.php`** — legacy-шаблон: `get_header()` (9) → `yk_city_breadcrumbs()` (15–16) → `<main class="site-main" id="primary">` + `<article class="post-N yc-city-page …">` (11–12) → `entry-header` c `h1.entry-title` через `yk_city_get_h1()` (20–28) → `entry-content` (30) → legacy-секции (31–238) → `the_content()` (241) + `wp_link_pages` (242–245) → `get_footer()` (252).
5. **Реестр не вызывается**: `yk_render_city_sections()` нигде не вызывается (`[К]`: в теме нет вызовов, кроме определения; `[WP]`: функция не существует в runtime).

`[HTTP]` подтверждение: выдача содержит legacy-маркеры (`entry-title`, `yc-hero`, `yc-faq`, `lc-spoiler`, `yc-related`, `yc-final-cta`, `yk-breadcrumbs`) и не содержит новых (`yk-hero`, `yk-section-head`, `yk-faq-section`, `id="calc"`).

**Что нужно для перехода:** новая точка входа (обновлённый `single-yc_city.php` или новый шаблон) должна сама обеспечить то, что сейчас делает `page-city.php` помимо секций: `get_header()`, обёртки `<main>`/`<article>` (классы Kadence `site-main`/`post-…`), `yk_city_breadcrumbs()`, при необходимости `wp_link_pages`, `get_footer()`, затем вызвать `yk_render_city_sections()`. Ни один из partials не выводит `get_header`/`get_footer`/`<main>`/крошки (проверено `[К]`: 0 вхождений `get_header`, `get_footer`, `breadcrumb`, `wp_link_pages` в `template-parts/city/*.php`).

## 6. Старые блоки и риски дублирования

| Элемент | Старый источник (`page-city.php`, строки) | Новый источник | Риск дублирования | Что потребуется сделать |
|---|---|---|---|---|
| Обёртка `<main id="primary">` / `<article class="post-N yc-city-page">` | 11–12 | — (partials выводят только `<section>`) | Без обёртки потеряются классы Kadence; дубля нет | Новая точка входа должна добавить `<main>`/`<article>` (как в legacy) |
| `get_header()` / `get_footer()` | 9 / 252 | — | Нет (partials их не вызывают) | Вызывать в новой точке входа |
| Хлебные крошки `yk_city_breadcrumbs()` | 15–16 | — (0 в новых partials) | Нет; **потеря функции** | Добавить вызов в новой точке входа (или решить, что крошки не нужны) |
| H1 `entry-header > h1.entry-title` + подзаголовок (`yk_city_subtitle`) | 20–28 | `hero.php:89` `h1.yk-hero__title` через `yk_city_get_h1()` | **Да, если оба выведены одновременно**: 2 H1 | Переключение атомарное (одна точка входа); legacy-H1 удаляется вместе с шаблоном |
| Hero (`.yc-hero`, CTA, триггеры, `the_post_thumbnail`) | 31–64 | `hero.php` (`.yk-hero`, `city_hero_image`, чипсы, кнопки) | Да при параллельном выводе | Атомарная замена |
| Калькулятор `[yandex_calc]` | 67–72 | `calculator.php` (100–114) | **Да**: два виджета → два `id="calc-yandex-eda"` (сейчас 1) + два `#calc` | Атомарная замена; проверить ровно 1 экземпляр после перехода |
| Тарифы (`.yc-tariffs`) | 75–99 | `formats.php` (ставки) + `conditions.php` (выплаты) | Тематическое пересечение контента (не структурный дубль) | Ничего; контент разведён решениями секций |
| Требования (`.yc-requirements`) | 102–144 | `conditions.php` (панели) + `formats.php` | То же (тематическое) | — |
| Шаги (`.yc-steps`, CTA) | 147–171 | `steps.php` + `[yk_cta_button]` | Дубль CTA при параллельном выводе | Атомарная замена |
| FAQ (`.yc-faq`, `.lc-spoiler`, 5 пунктов, повреждённый текст) | 172–211 | `faq.php` (`.yk-faq*`, 7+1+local) | **Да** при параллельном выводе; сейчас на странице виден legacy-текст с ошибками | Атомарная замена (RD-6) |
| Перелинковка «Курьеры также ищут» (`.yc-related`) | 214–226 | — (среди 11 секций аналога нет; DS §7.11 `.yk-related`) | Нет; **потеря блока** | Решение владельца: добавить в новую обёртку/отдельную секцию или отказаться |
| Финальный CTA (`.yc-final-cta`) | 228–238 | `final-cta.php` — **заглушка** | Нет (нового вывода нет); после перехода **пропадёт** | Реализовать `final-cta.php` (P0-1) |
| `the_content()` | 241 | `content-zone.php:115` (гейт `yk_city_has_content`) | **Да** при параллельном выводе (и дубли ID из Gutenberg-контента) | Атомарная замена; `post_content` пуст у 20 городов → сейчас блок скрыт |
| `wp_link_pages` | 242–245 | — | Нет; потеря (актуально только для многостраничного контента) | Решить: добавить в обёртку или не нужно |
| Шапка/футер Kadence, меню | Kadence (вне шаблона) | не меняются | Нет | — |
| `id="primary"` (main) | 11 | — | Нет | Перенести в новую обёртку для совместимости с темой |
| Якоря `#calc/#steps/#conditions` | — (в legacy нет) | calculator/conditions/steps | Нет | Проверить после перехода |
| `id="calc-yandex-eda"` (плагин) | 1 экз. `[HTTP]` | 1 экз. (в `calculator.php`) | Да при параллельном выводе | Проверить 1 экз. после перехода |

**Вывод:** дублирование возможно только при одновременном выводе legacy-шаблона и реестра; переход должен быть атомарным. Потери при переходе без доработки: хлебные крошки, `wp_link_pages`, перелинковка «Курьеры также ищут», финальный CTA (заглушка) и обёртки `<main>/<article>` с классами темы.

## 7. Проверка CSS и визуальной готовности

`[К]` Подключение: `inc/assets.php` — `conversion.css` (`yk-conversion-css`, 9 379 Б), `main.css` (`yk-main-css`, зависит от conversion), `calculator.js`, `main.js`.

### 7.1. Покрытие классов

- В 11 partials используются **68 уникальных `yk-*`-классов**.
- В `main.css` + `conversion.css` + `style.css` определены **только 3**: `.yk-section`, `.yk-container`, `.yk-container--wide`.
- **Отсутствуют 65 классов**, в т. ч.:
  - секции: `yk-hero`, `yk-hero--city`, `yk-calc-section`, `yk-formats`, `yk-how-work`, `yk-conditions`, `yk-steps-section`, `yk-content-zone`, `yk-audience`, `yk-local`, `yk-faq-section`;
  - заголовки/обёртки: `yk-section-head`, `yk-section-head__title`, `yk-section-head__lead`, `yk-hero__grid/__body/__eyebrow/__title/__lead/__actions/__chips/__media`, `yk-calc-shell`, `yk-calc-note`, `yk-content`;
  - компоненты: `yk-btn` (+`--primary/--outline/--link/--lg`), `yk-cta`, `yk-faq`, `yk-faq__item`, `yk-faq__q`, `yk-faq__a`, `yk-list`, `yk-list--bullets`, `yk-list__item`, `yk-callout`, `yk-callout--warn`, `yk-callout__title`, `yk-callout__text`, `yk-chip`, `yk-media`, `yk-media__img`, `yk-media--hero`;
  - карточки/панели: `yk-format-card` (+ динамический модификатор), `yk-format-card__title`, `yk-format-card__list`, `yk-formats__grid`, `yk-cond-panel`, `yk-cond-panel__title`, `yk-cond-panel__list`, `yk-conditions__grid`, `yk-audience__grid`, `yk-aud-tile`, `yk-aud-tile__title`, `yk-aud-tile__text`, `yk-step`, `yk-step__num`, `yk-step__title`, `yk-step__text`, `yk-steps`;
  - прочее: `yk-calc-mobile-cta`.

### 7.2. Превью и спека

`[К]` `design-preview/design-system-preview.html` содержит компоненты (`.yk-btn`, `.yk-list`, `.yk-callout`, `.yk-faq*`, `.yk-section-head*`, `.yk-chip` и др.), но **не содержит секционных классов** (`.yk-hero`, `.yk-formats` и т. п. — 0 вхождений). В `main.css` перенесены только TOKENS/BASE/LAYOUT (`.yk-scope`, `.yk-visually-hidden`, `.yk-container*`, `.yk-section`, `.yk-grid`, `.yk-stack`).

`[К]` По `DESIGN_SYSTEM_SPEC.md` §6.1 предусмотрены два CSS-этапа: компоненты (`.yk-btn`, `.yk-cta`, `.yk-badge`, `.yk-chip`, `.yk-callout`, `.yk-card`, `.yk-list`, `.yk-faq`, `.yk-section-head`, `.yk-icon`) и секционные стили (`.yk-hero`, `.yk-calc-section`, `.yk-formats`, `.yk-how-work`, `.yk-conditions`, `.yk-steps-section`, `.yk-audience`, `.yk-local`, `.yk-faq-section`, `.yk-final`, `.yk-related`). Ни один из них не выполнен (`STAGE3_PREPARATION_DECISIONS.md:151, 313`).

### 7.3. Замечания по визуальной готовности

| Пункт | Факт |
|---|---|
| Отсутствующие стили | 65 из 68 используемых классов (см. 7.1) — новая страница будет без оформления |
| Несовпадения имён | `local.php` использует простые `h3` + `.yk-list` вместо DS §7.8 (`.yk-local__grid`, `.yk-local__block`, `.yk-local__fact`, `.yk-local__faq`) — зафиксировано ранее (Q3/Q5 аудита 3-04.5.9.0); DS не обновлён |
| Только в превью | `.yk-faq*`, `.yk-list*`, `.yk-btn*`, `.yk-callout*`, `.yk-section-head*`; токены `:root` уже в `main.css` |
| Адаптивность | `[Н]` — CSS секций отсутствует; адаптивность проверить нечем; breakpoints описаны в спеке, реализация — отдельный этап |
| `:focus-visible` | В `main.css:206–207` — только `.yk-scope…`; partials не добавляют `.yk-scope` (0 вхождений) → фокус-стили для `.yk-faq__q`, кнопок появятся только с CSS-этапом |
| SVG-спрайт | В теме нет (0 вхождений `#yk-i-plus`/`yk-icon`); по RD-2 для FAQ не нужен; иных иконок в partials нет (0 `<svg>`) |
| Конфликты с Kadence | `[К]` `main.css` — только `.yk-*` и `:root`-переменные; глобальных селекторов `body/h1…` нет; визуально не проверялось `[Н]` |
| `.yk-hero` без `.yk-section` | Соответствует DS §7.2 (`.yk-hero > .yk-container > .yk-hero__grid`); hero оформляется отдельно |

## 8. Проверка зависимостей и особых условий

| Условие | Факт | Проверка |
|---|---|---|
| Shortcode `[yandex_calc]` | `[WP]` `shortcode_exists('yandex_calc')=yes`; `calculator.php` вызывает через `do_shortcode` с проверкой наличия (36–43), при отсутствии — `return` без вывода | `[К]`/`[WP]` |
| Shortcode `[yk_cta_button]` | `[WP]` `yes`; используется в `calculator.php:49`, `steps.php:128` (с проверкой `shortcode_exists`) | `[К]`/`[WP]` |
| Legacy shortcode `[yk_city_calculator]` | `[WP]` `yes` (зарегистрирован в `functions.php:110`); в новых partials не используется; конфликта нет | `[К]`/`[WP]` |
| Контейнер калькулятора | Текущая страница: `id="calc-yandex-eda"` — 1 экз. `[HTTP]`; новый `calculator.php` добавляет `id="calc"` (100). При параллельном выводе будет 2 плагинных контейнера | `[К]`/`[HTTP]` |
| Якоря `#calc`, `#steps`, `#conditions` | `[К]` ровно по одному: `calculator.php:100`, `steps.php:134`, `conditions.php:148`; ссылки на них только при доступности целевых секций (D-2) | `[К]` |
| Московские блоки | `[К]`/`[WP]`: `conditions.php` — возраст/КИС/«Стабильный доход» под `$is_moscow`; `steps.php` — шаг КИС; `local.php` — 8A для Москвы; `faq.php` — Q8; `formats.php` — московские отсылки (82–87) | `[К]` |
| Toggle-поля | `[WP]` Москва: все 9 `section_*` = 1 (мета есть у Москвы); Казань: все 1 (по умолчанию, меты нет). `[К]` выключенный toggle исключает секцию (`sections.php:188–190`) | `[К]`/`[WP]` |
| Пустые ACF | `[WP]` Казань: `has_local_data=0` → `local` скрыт; `content` = 0 у Москвы и Казани → `content_zone` скрыт; `local_faq=0` у обоих; FAQ из 7 общих выводится у обоих | `[К]`/`[WP]` |
| `content-zone` и `$post` | `[К]` снимок/восстановление `$GLOBALS['post']` и 9 globals (`content-zone.php:79–96, 160–171`); `setup_postdata()` вызывается; `wp_reset_postdata()` не вызывается; try/finally | `[К]` (в т. ч. отчёты 3-04.5.7.2/P1) |
| `final_cta` при пустом URL | `[WP]` `yk_workle_url` пуст (`workle_url_len=0`, `affiliate_ready=no`); `[К]` D-1: секция выводится при toggle on; неактивная кнопка — обязанность partial. Сейчас `final-cta.php` — заглушка → вывода нет | `[К]`/`[WP]` |
| FAQ (Q1–Q7, Q8, local) | `[WP]` `common_faq=7`; `has_faq=1` у обоих; по отчёту 3-04.5.10.3: Москва 8 `<details>`, Казань 7, локальные пары — по helper'у | `[WP]`/`[T]` |
| `formats.php` → ссылки на local при `section_local=0` | `[К]` **проблема сохраняется**: `formats.php:82–87` добавляет московские отсылки «в разделе „Особенности работы в Москве“» без проверки `yk_city_section_is_enabled('local', $city)` (в `conditions.php:57,115` проверка есть). При `section_local=0` у Москвы останутся «висячие» текстовые отсылки | `[К]` — не исправлялось (Q8 аудита 3-04.5.9.0) |
| `calculator.php` без `yk_city_get_h1` и т. п. | `[К]` используется `yk_city_field('city_name_prepositional', $city->ID)` c `function_exists` — безопасно | `[К]` |

---

## 9. Противоречия документации и кода

| # | Документ | Код | Суть |
|---|---|---|---|
| 1 | `ARCHITECTURE_SPEC.md:352` — «JobPosting **не выводим**; возврат только после отдельной проверки соответствия Google» | `functions.php:116–169` (хук `wp_head`, 20) — **JobPosting JSON-LD выводится** на `is_singular('yc_city')`; в `potentialAction.target` — `YK_AFFILIATE_LINK` (`'YOUR_AFFILIATE_LINK'`), `baseSalary.value = 0`, `date()`/`+30 days` | Сохранена устаревшая разметка; placeholder-URL в схеме (P1/P2) |
| 2 | `DESIGN_SYSTEM_SPEC.md` §7.8 — `.yk-local__grid`, `.yk-local__block`, `.yk-local__fact`, `.yk-local__faq` | `local.php` — `.yk-local` + `.yk-container` + простые `h3` + `.yk-list`, без колонки фактов | Зафиксировано в 3-04.5.9.0 (Q3/Q5), реализовано по-другому; DS не обновлён |
| 3 | `DESIGN_SYSTEM_SPEC.md` §7.11 — `.yk-related`, `.yk-chips` | Среди 11 секций нет; в legacy `page-city.php:214–226` (`.yc-related`, повреждённые тексты) | Компонент описан, в новом наборе отсутствует — решение о перелинковке не зафиксировано |
| 4 | Задание ссылается на «D-1…D-5 из `STAGE3_04_2_ARCHITECTURE_DECISIONS.md`» | Решения D-1…D-5 — в `STAGE3_04_4_2_ARCHITECTURE_DECISIONS_FINAL.md:21–79` | Уточнение ссылки (не противоречие кода) |
| 5 | `ARCHITECTURE_SPEC.md` §6.1 / описание реестра: `single-yc_city.php → yk_render_city_sections()` | `single-yc_city.php:11` → `require page-city.php` (legacy) | Ожидаемо: интеграция не выполнялась (RD-6) |
| 6 | `STAGE3_04_4_2` (D-1) — `yk_city_section_has_final_cta()` сохранена и не используется | `sections.php:212–228` — функция есть, в реестре не указана | Соответствует решению; отметить в документации, чтобы не выглядело как ошибка |
| 7 | `STAGE3_04_2` §? — старые имена API (`yk_city_sections_registry` и др.) | `sections.php` использует окончательные (D-4) | Помечены устаревшими в 3-04.4.2; в старом документе не исправлено |
| 8 | — | `functions.php:172` — комментарий содержит слово «タイトル» (японские символы) | Косметика (P3) |

## 10. Непроверенные области и ограничения

| Область | Статус | Причина |
|---|---|---|
| Новая городская страница через реестр (HTTP) | `[Н]` | `inc/sections.php` не подключён; переключение не выполнялось (READ-ONLY) |
| Визуальное отображение и адаптивность новых секций | `[Н]` | CSS секций/компонентов отсутствует (§7) |
| Секция `content_zone` с реальным контентом | `[Н]` (код `[К]`/отчёт `[T]`) | `post_content` пуст у всех 20 городов (`[WP]`) → секция не выводится |
| Локальные FAQ на реальных данных | `[Н]` (stub `[T]`) | `local_faq=0` у всех городов (`[WP]`) |
| `final_cta` | `[Н]` | partial — заглушка |
| Поведение при выключенных toggle | `[К]` (код реестра), runtime `[Н]` | функция реестра в runtime не загружена |
| HTTPS из CLI | ограничение среды | `https://ya-kurier.local` из PowerShell — ошибка соединения; страница проверена по `http://` |
| Simply Static / Netlify | `[Н]` | вне этапа |
| Gutenberg/Kadence Blocks в `post_content` | `[Н]` | контента нет |
| Визуальная совместимость с Kadence (шапка/футер) | `[Н]` | нет CSS новой страницы |

---

## 11. Перечень проблем по приоритету

### P0 — блокеры запуска

| ID | Файл, место | Фактическое поведение | Почему проблема | Последствия при интеграции | Предлагаемое решение | Нужно решение владельца |
|---|---|---|---|---|---|---|
| **P0-1** | `template-parts/city/final-cta.php` (222 Б; строка 11-я реестра, `has_data = null`) | Заглушка: только `ABSPATH`-guard и комментарий | 11-я секция не реализована; после перехода на реестр финальный CTA исчезнет (в legacy он есть — `page-city.php:228–238`) | Потеря конверсионного блока и дисклеймера | Реализовать `final-cta.php` по `DESIGN_SYSTEM_SPEC.md` §7.10 и D-1: `<section class="yk-section yk-final">` → `.yk-final__panel` → `h2`, lead, `[yk_cta_button]` (при пустом `yk_workle_url` — неактивная кнопка), дисклеймер. Отдельный этап (3-04.5.11.x) | Да — этап/сроки реализации |
| **P0-2** | `assets/css/main.css` (+ `conversion.css`, `style.css`) | Определены только `.yk-section`, `.yk-container`, `.yk-container--wide`; **65 из 68** `yk-*`-классов partials без стилей | Новая страница будет неоформленной (hero, карточки, панели, аккордеон, кнопки) | Визуально «сломанный» запуск; невозможно приёмку дизайна | CSS-этапы 3-06 (компоненты: `yk-btn`, `yk-cta`, `yk-list`, `yk-callout`, `yk-chip`, `yk-faq`, `yk-section-head`, `yk-media`, `yk-icon`) и 3-07 (секции: `yk-hero`, `yk-calc-section`, …, `yk-faq-section`, `yk-final`, `yk-related`) по DS §6.1; псевдоэлемент-маркер FAQ (RD-2); `:focus-visible` для `.yk-faq__q` и др. | Да — объём CSS-этапов (полный / минимальный MVP) |

### P1 — высокой важности

| ID | Файл, место | Факт | Почему проблема | Последствия | Решение | Нужно решение владельца |
|---|---|---|---|---|---|---|
| **P1-1** | `single-yc_city.php` (11 строк) + `page-templates/page-city.php` | Нет точки входа для реестра: `single-yc_city.php` подключает legacy; partials не выводят `get_header/get_footer`, `<main>`, `<article>` | Интеграция невозможна без нового шаблона-обёртки | Без обёртки — потеря шапки/футера Kadence и классов `site-main`/`post-…` | Создать новую точку входа (обновить `single-yc_city.php` или отдельный шаблон): `get_header()` → крошки → `<main class="site-main" id="primary"><article …>` → `yk_render_city_sections()` → `get_footer()`; legacy сохранить как fallback до приёмки | Да — структура обёртки |
| **P1-2** | `functions.php:191–203` (`yk_city_breadcrumbs`), `page-city.php:15–16` | Крошки вызываются только из legacy; в `template-parts/city/*.php` — 0 вхождений | При переходе навигация исчезнет | Потеря UX/SEO-элемента | Вызвать `yk_city_breadcrumbs()` в новой обёртке (до секций) или решить, что крошки не нужны | Да |
| **P1-3** | `functions.php` (32–36, 290) | `inc/sections.php` не подключён; `[WP]` все `yk_city_section_*` = `no` | Реестр не работает в runtime | Без подключения переключение шаблона даст пустую страницу | На интеграционном этапе добавить `require_once … /inc/sections.php` (одной строкой) после готовности P0/P1-1 | Да — момент подключения |
| **P1-4** | `functions.php:116–169` (`yk_output_job_posting_schema`, `wp_head`, 20) | Выводится **JobPosting** JSON-LD; `potentialAction.target` = `YK_AFFILIATE_LINK` (`'YOUR_AFFILIATE_LINK'`), `baseSalary.value=0`, `date()` динамический | Противоречит `ARCHITECTURE_SPEC.md:352` («JobPosting не выводим»); placeholder-URL в схеме | Некорректная/нежелательная разметка, риск санкций поисковиков; конфликт с принятым SEO-решением | Отключить хук (или удалить функцию) — правка `functions.php`; при желании вернуть — по решению Google-соответствия. Отдельный этап | Да — подтвердить отключение |
| **P1-5** | `page-templates/page-city.php:172–211` | Legacy-FAQ (`.lc-spoiler`, 5 пунктов, повреждённые тексты) виден на страницах `[HTTP]` | До перехода пользователь видит некорректный текст | Продолжает вредить до интеграции | Устраняется при переходе (P1-1 + подключение реестра) | Нет (следствие интеграции) |

### P2 — средней важности

| ID | Файл, место | Факт | Почему проблема | Последствия | Решение | Нужно решение владельца |
|---|---|---|---|---|---|---|
| **P2-1** | `page-city.php:214–226` (`.yc-related`) | Перелинковка «Курьеры также ищут» есть только в legacy; среди 11 секций аналога нет (DS §7.11 — `.yk-related`) | При переходе блок исчезнет | Потеря внутренней перелинковки (SEO/UX) | Решить: добавить блок в новую обёртку (после секций) / отдельную секцию / отказаться. Контент и ссылки в legacy повреждены («абота пешим…») — при переносе исправить | Да |
| **P2-2** | `template-parts/city/formats.php:82–87` | Московские отсылки «в разделе „Особенности работы в Москве“» добавляются без проверки `yk_city_section_is_enabled('local', $city)`; в `conditions.php:57,115` такая проверка есть | При `section_local = 0` у Москвы останутся «висячие» отсылки к отсутствующему разделу | Некорректный текст для пользователя | Добавить проверку (как в `conditions.php`), скрывать пункты при недоступном `local` (Q8 аудита 3-04.5.9.0) | Да — исправлять ли (не входит в текущий этап) |
| **P2-3** | `page-city.php:242–245` (`wp_link_pages`) | В новых partials нет `wp_link_pages` | При многостраничном контенте ссылки на страницы пропадут | Низкая вероятность (контент — одна страница), но потеря | Добавить `wp_link_pages` в новую обёртку (после `content_zone`) или признать ненужным | Да (формально) |
| **P2-4** | `DESIGN_SYSTEM_SPEC.md` §7.8 vs `local.php` | Спека: `.yk-local__grid`, `.yk-local__block`, `.yk-local__fact`, `.yk-local__faq`; факт: `.yk-local` + `h3` + `.yk-list` | Расхождение спеки и реализации (зафиксировано в 3-04.5.9.0 как Q3/Q5) | CSS-этап должен следовать фактической вёрстке; иначе — лишние стили | Обновить DS §7.8 под реализацию (или зафиксировать отказ от колонки фактов/`__grid`) — документационный шаг | Да |
| **P2-5** | `content-zone.php` (секция 7) | `[WP]` `post_content` пуст у всех 20 городов | Секция не появится даже после интеграции | Контент-зона остаётся незаполненной (контент-этап, не блокер кода) | Наполнение `post_content` — отдельный контентный этап | Да (когда) |
| **P2-6** | `inc/sections.php:212–228` (`yk_city_section_has_final_cta`) | Функция определена, но не используется (по D-1) | Может восприниматься как «забытая» | Нет функционального влияния | Оставить как есть (соответствует D-1) — отразить в документации | Нет |

### P3 — низкой важности

| ID | Файл, место | Факт | Решение |
|---|---|---|---|
| **P3-1** | `functions.php:172` | В комментарии — японское «タイトル» («Динамическийタイトル…») | Косметическая правка при следующем редактировании `functions.php` |
| **P3-2** | Ссылка в задании на «D-1…D-5 из `STAGE3_04_2...`» | Фактически решения — в `STAGE3_04_4_2_..._FINAL.md:21–79` | Уточнить ссылку в документации |
| **P3-3** | `functions.php:46–110` — `[yk_city_calculator]` | Легаси-шорткод остаётся зарегистрированным; в новых partials не используется | Оставить для совместимости или удалить на этапе чистки |
| **P3-4** | `functions.php:42` — `YK_AFFILIATE_LINK = 'YOUR_AFFILIATE_LINK'` | Используется только в JobPosting-схеме (P1-4); CTA темы работают через `yk_workle_url` | После отключения JobPosting константа станет неиспользуемой — удалить на этапе чистки |
| **P3-5** | `page-city.php` (legacy) | Классы `.yc-*`, `.lc-spoiler*`, `.yk-breadcrumbs` (стилей нет) | Уйдут при переходе/чистке |

## 12. Рекомендуемая последовательность следующих этапов

1. **Этап A — `final-cta.php` (P0-1).** Реализовать секцию по DS §7.10 + D-1 (неактивная кнопка при пустом URL); проверить `php -l`, stub- и real-рендер (Москва/Казань). После — 11/11 секций.
2. **Этап B — CSS (P0-2).** 3-06: компоненты (`yk-btn`, `yk-cta`, `yk-list`, `yk-callout`, `yk-chip`, `yk-faq*`, `yk-section-head*`, `yk-media`, `yk-icon` при необходимости; псевдоэлемент-маркер FAQ по RD-2). 3-07: секционные стили (`.yk-hero`, `.yk-calc-section`, `.yk-formats`, `.yk-how-work`, `.yk-conditions`, `.yk-steps-section`, `.yk-content-zone`/`.yk-content`, `.yk-audience`, `.yk-local`, `.yk-faq-section`, `.yk-final`, при необходимости `.yk-related`) + `:focus-visible`. Проверка локально/в превью.
3. **Этап C — решения по обёртке (P1-1, P1-2, P2-1, P2-3).** Зафиксировать: новая точка входа, состав обёртки (header/footer/`<main>`/`<article>`/крошки), судьбу «Курьеры также ищут» и `wp_link_pages`.
4. **Этап D — интеграционная обёртка.** Создать шаблон-обёртку, вызывающий `yk_render_city_sections()`, сохранив legacy `page-city.php` как fallback (без удаления).
5. **Этап E — подключение реестра (P1-3).** `require_once … inc/sections.php` в `functions.php`; переключение шаблона — атомарно (без параллельного вывода legacy и реестра).
6. **Этап F — приёмка.** HTTP 200 на 20 городах; проверка: 1 H1, 1 `#calc-yandex-eda`, ровно по 1 `id="calc|steps|conditions"`, 8/7 `<details>` FAQ, отсутствие legacy-маркеров (`yc-hero`, `lc-spoiler`), toggles (вкл/выкл), крошки, отсутствие PHP-ошибок.
7. **Этап G — сопутствующие работы (отдельными решениями):** P1-4 (JobPosting), P2-2 (`formats.php` local-guard), P2-4 (DS §7.8), P3-чистка, наполнение `post_content`, наполнение `local_faq_*`.

---

## 13. Итоговый вердикт

**`NOT READY`** — интеграция городской страницы через реестр на текущем состоянии невозможна без блокирующих доработок:

- **P0-1:** `final-cta.php` — заглушка (11-я секция отсутствует; при переходе пропадёт финальный CTA).
- **P0-2:** CSS для 65 из 68 используемых классов отсутствует (страница будет без оформления).
- **P1-1/P1-2/P1-3:** нет шаблона-обёртки и подключения реестра; крошки/`<main>`/`<article>`/footer не выводятся новыми partials.

Условия перехода к `READY WITH DECISIONS` / `READY`:
1. `final-cta.php` реализован и проверен.
2. CSS-компоненты и секционные стили реализованы (минимум — для приёмки дизайна).
3. Создана обёртка (single template) с `get_header/get_footer`, `<main>/<article>`, крошками; решены вопросы P2-1/P2-3.
4. `inc/sections.php` подключается одновременно с переключением шаблона; legacy остаётся fallback.

Проблемы P2/P3 не блокируют интеграцию и могут выполняться отдельными этапами.

---

## Приложение. Проверенные файлы

`functions.php`, `single-yc_city.php`, `page-templates/page-city.php`, `inc/sections.php`, `inc/template-tags.php`, `inc/assets.php`, `inc/acf-schema.php` (grep), все 11 файлов `template-parts/city/*.php`, `assets/css/main.css`, `assets/css/conversion.css`, `style.css`, `design-preview/design-system-preview.html`, документация: `ARCHITECTURE_SPEC.md`, `DESIGN_SYSTEM_SPEC.md`, `STAGE3_04_2_ARCHITECTURE_DECISIONS.md`, `STAGE3_04_4_2_ARCHITECTURE_DECISIONS_FINAL.md`, `STAGE3_04_4_1_ARCHITECTURE_VERIFICATION.md`, `STAGE3_PREPARATION_DECISIONS.md`, отчёты 3-04.5.9.0 / 3-04.5.10.0 / 3-04.5.10.2 / 3-04.5.10.2.1 / 3-04.5.10.3.

**Итог:** аудит выполнен в режиме READ-ONLY; файлы проекта не изменялись; временный скрипт `wp-load` в `%TEMP%` удалён; создан только этот отчёт.








