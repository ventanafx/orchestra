# STAGE 3-04.6.4.0 — PHP INTEGRATION READINESS AUDIT (READ-ONLY)

**Дата:** 19.12.2026. **Режим:** строго READ-ONLY — PHP/CSS/JS/ACF/БД/настройки не изменялись; `inc/sections.php` не подключался; шаблон не переключался; `.yk-scope` не добавлялся; фон и SEO не менялись; legacy-код не удалялся. Создан только этот отчёт.

---

## 1. Источники и проверенные файлы

**Документы — все найдены:** `ARCHITECTURE_SPEC.md` (67 245 Б), `DESIGN_SYSTEM_SPEC.md` ред. 1.1 (91 703 Б), `STAGE3_04_6_0_CITY_PAGE_INTEGRATION_READINESS.md` (53 136 Б), `STAGE3_04_6_1_1_DESIGN_SYSTEM_SYNC_REPORT.md` (20 960 Б), `STAGE3_04_6_2_CSS_IMPLEMENTATION_READINESS.md` (56 495 Б), `STAGE3_04_6_3_6_0_FINAL_CSS_AUDIT.md` (41 056 Б); **11 отчётов реализации секций** `STAGE3_04_5_1…5_11_1` (9 511–38 107 Б); отчёты секционного CSS 3-04.6.3.5.1–3.5.5 (все на месте).

**Файлы (размер / SHA-256, первые 16):**

| Файл | Размер | SHA-256 (16) |
|---|---|---|
| `single-yc_city.php` | 252 Б | `3D4AD868D94ABBC3` |
| `page-templates/page-city.php` | 16 711 Б | `6397EAD8F8D4F14A` |
| `functions.php` | 13 068 Б | `6D0C71A730CDC511` |
| `inc/sections.php` | 11 810 Б | `861894711ED07D8B` |
| `inc/template-tags.php` | 18 596 Б | `095F36609F94971C` |
| `inc/assets.php` | 1 359 Б | `9EFB3FD95E96CC58` |
| `inc/affiliate.php` | 8 270 Б | `8A54ADDD385F3AF2` |
| `inc/acf-schema.php` | 23 389 Б | `5CA7DCA2E922C929` |
| `assets/css/main.css` | 49 548 Б | `6AA5380654914E64` |
| 11 partials `template-parts/city/*` | 4 222–14 279 Б | хэши без изменений (см. CSS-аудит 3.6.0) |

Проверка runtime-данных (read-only): HTTP GET города Москвы; `SELECT` через локальный `mysql.exe` (порт 10053); `php -l` не требовался (файлы не менялись).

---

## 2. Текущая архитектура WordPress

**Фактическая цепочка вывода:** `URL /rabota-kurerom/{city}/` → иерархия шаблонов WP → **`single-yc_city.php`** (строка 11: `require get_stylesheet_directory() . '/page-templates/page-city.php';`) → **`page-city.php`** → `get_header()` → разметка → `get_footer()`. Хуков `template_include`/`template_redirect`/`single_template` в теме нет (проверено — 0).

**Структура `page-city.php` (строки):** `get_header()` (9) → `<main class="site-main" id="primary">` (11) → `<article class="post-… yc-city-page" post_class()>` (12) → `yk_city_breadcrumbs()` (15–17) → `<header class="entry-header">` с **H1** `yk_city_get_h1()` (20–21) + `yk_city_subtitle` (23–27) → `<div class="entry-content">` (30) → **legacy-секции**: `.yc-hero` (31–64: H2, CTA-шорткод, триггеры, `the_post_thumbnail`) → `.yc-calc-section` (67–72: `[yandex_calc city=…]`) → `.yc-tariffs` (75–99: 2 карточки, CTA `medium/secondary`) → `.yc-requirements` (102–144) → `.yc-steps` (147–171) → `.yc-faq` (173–211, `.lc-spoiler` с повреждённым текстом «асто задаваемые…») → `.yc-related` (214–226, повреждённые тексты «абота пешим…») → `.yc-final-cta` (229–238, повреждённый) → **`the_content()`** (241) → `wp_link_pages()` (242–245) → закрытие (247–249) → `get_footer()` (252).

**Живой DOM Москвы (HTTP 200, 154 267 Б):** `<title>` = «Работа курьером в Яндекс Еде — Москва — заработок от 445 ₽/час: зарплата, устройство, требования» (легаси-фильтр `yk_city_wp_title` перекрывает Rank Math); **H1 = 1**; `canonical` корректный; JobPosting присутствует (см. §6); `.yk-breadcrumbs` присутствует; `.yc-hero` присутствует; `.yk-scope` отсутствует; `href="#"` — 0; `page-links` — нет.

**Обёртки Kadence (факт):** внешний `<main id="inner-wrap" class="wrap kt-clear" role="main">` + legacy `<main class="site-main" id="primary">` → **два вложенных `<main>`** (существующий дефект разметки); присутствуют `.content-area`; header `id="masthead"`, footer `id="colophon"`; skip-link Kadence ведёт на `#main`, но `id="main"` в DOM **отсутствует** (существующая особенность темы).

**Сохранить при переходе:** `get_header()/get_footer()`, хлебные крошки, контейнер `id="primary"`/`.site-main` (но как `<div>`, см. §5), единственный H1, текущие URL/CTБ-настройки (title-фильтр, canonical, Rank Math sitemap), архив `/rabota-kurerom/` (не затрагивается).
**Будет заменено новой архитектурой:** `.entry-header` с H1 (→ H1 в hero), `.entry-content` и все `.yc-*`-секции, `.lc-spoiler`, `.yc-related`, `.yc-final-cta`, `the_content()` (→ секция 7 content_zone) и `wp_link_pages()`.

---

## 3. Реестр секций (`inc/sections.php`)

**Подключение:** `inc/sections.php` **НЕ подключён** в `functions.php` (0 вхождений). В `functions.php:32–36` уже подключены `post-types.php`, `assets.php`, `acf-schema.php`, `affiliate.php`, `template-tags.php`. Файл `sections.php` содержит только объявления функций (`function_exists`-guard) — **побочных эффектов/хуков нет**, поэтому безопасное место подключения — `functions.php`, **после строки 36** (`require_once …/inc/template-tags.php;`), до секции SHORTCODES: `require_once get_stylesheet_directory() . '/inc/sections.php';`. К этому моменту доступны все зависимости реестра: `yk_city_field_bool`, `yk_city_has_content`, `yk_city_has_local_data`, `yk_city_has_faq`, `yk_get_affiliate_url` (affiliate.php). Если подключить раньше (до `template-tags.php`), guard `function_exists('yk_city_field_bool')` в toggle-проверке сработает как fallback (осторожно: может дать другой результат при отсутствии ACF-хелпера) — поэтому строго после 36.

| # | key | order | partial | toggle (default ON) | has_data | Рендер при пустых данных / special |
|---|---|---|---|---|---|---|
| 1 | `hero` | 1 | `hero` | — (всегда) | — | всегда (H1 через `yk_city_get_h1`) |
| 2 | `calculator` | 2 | `calculator` | `section_calculator` | `yk_city_section_has_calculator` (`shortcode_exists('yandex_calc')`) | скрыт, если плагин калькулятора неактивен |
| 3 | `formats` | 3 | `formats` | `section_formats` | — | всегда (статичный массив) |
| 4 | `how_work` | 4 | `how-work` | `section_how_work` | — | всегда |
| 5 | `conditions` | 5 | `conditions` | `section_conditions` | — | всегда |
| 6 | `steps` | 6 | `steps` | `section_steps` | — | всегда |
| 7 | `content_zone` | 7 | `content-zone` | — (без toggle) | `yk_city_has_content` (trim `post_content` ≠ '') | **скрыт сейчас у всех 20 городов** (контент пуст) |
| 8 | `audience` | 8 | `audience` | `section_audience` | — | всегда |
| 9 | `local` | 9 | `local` | `section_local` | `yk_city_has_local_data` (8A или любое 8B) | рендерится только у Москвы (8A заполнен) |
| 10 | `faq` | 10 | `faq` | `section_faq` | `yk_city_has_faq` (7 общих + локальные пары) | всегда (7 общих есть) |
| 11 | `final_cta` | 11 | `final-cta` | `section_final_cta` | **null (D-1)** | всегда при toggle даже при пустом Workle-URL (disabled CTA) |

**Проверки кода реестра:**
- Все 11 секций присутствуют; порядок 1–11 совпадает с архитектурой (hero → calculator → formats → how_work → conditions → steps → content_zone → audience → local → faq → final_cta); `uasort` по `order` ✓.
- Ключ пути в дескрипторе — **`partial`** (не `template`): `'partial' => 'how-work'` → `template-parts/city/how-work.php` ✓ (имена файлов совпадают: `how-work.php`, `content-zone.php`, `final-cta.php`).
- `final_cta`: `has_data = null` (решение D-1), функция `yk_city_section_has_final_cta()` определена (стр. 212–228), но реестром не используется — не ошибка (INFO).
- Калькулятор: `yk_city_section_has_calculator()` → `shortcode_exists('yandex_calc')` ✓.
- `$args['post']`: `yk_render_city_sections()` резолвит `get_post($post)`, проверяет `post_type === 'yc_city'`, передаёт `array('post' => $post)` третьим аргументом `get_template_part()` (WP 5.5+, у нас WP 7.2) ✓; `locate_template()` — отсутствующий partial пропускается без ошибки ✓.
- Повторный вывод: каждый включённый partial вызывается один раз; хуков/иных вызовов `yk_render_city_sections()` в теме нет (0) ✓.
- ACF-значения читаются с явным ID города (partials вызывают `yk_city_field(..., $city->ID)`; хелперы используют `yk_city_post_id($post)`); глобальный `$post` не используется как источник, кроме documentированного snapshot/restore в `content-zone.php`.
- Отсутствие ACF: `yk_city_field` → default, `yk_city_field_bool` → `default = true` (строки 158–185: `null` → default; строки '0','false','no','off' → false) → секции по умолчанию включены; `yk_city_field_html` → '' ✓.

---

## 4. Проверка PHP-разметки секций

### 4.1. Hero (`hero.php`)
- `$args['post']` → `WP_Post` + `post_type === 'yc_city'`, иначе `return` (27–30) ✓.
- **H1:** `$hero_title = yk_city_get_h1($city)`; выводится один раз `<h1 class="yk-hero__title">` (88–90), только при непустом значении. Fallback helper (template-tags:36–68): `h1_title` → `city_name_prepositional` → `«Работа курьером в Яндекс Еде — {title}»`. У Москвы `h1_title`/`city_name_prepositional` пусты → H1 = **«Работа курьером в Яндекс Еде — Москва»** (совпадает с текущим legacy H1 ✓). Дублирования H1 в новых partials нет.
- **Якоря:** `#calc` (стр. 105) — только при `$calc_enabled` (`yk_city_section_is_enabled('calculator', $city)`, включает проверку наличия шорткода); `#steps` (108) — только при `$steps_enabled`; оба target-а существуют (`id="calc"`, `id="steps"`) ✓.
- Уникальные ID: hero своих `id` не задаёт ✓. CTA-шорткода в hero нет (только `.yk-btn`-якоря) ✓.

### 4.2. Calculator (`calculator.php:100–156`)
- **Один экземпляр** `[yandex_calc city="{post_title}"]` (стр. 114), внутри секции `id="calc"` (100); внутренний ID плагина — `calc-yandex-eda`, не пересекается с `calc` ✓ (дублирования ID нет).
- `$calc_html` — результат `do_shortcode`; пустого/невалидного вывода не проверяет явно (секция скрывается сверху реестром по `shortcode_exists`), но при «тихом» пустом выводе плагина — просто пустой контейнер (не риск).
- Мобильный CTA: `<div class="yk-cta yk-calc-mobile-cta">` только при `'' !== $cta_html` (116–120) ✓; CSS 4.12 показывает его ≤820px — зеркало скрытия `.calc-btn` плагина ✓.
- Внутренности плагина не изменялись (файл 100 177 Б, SHA `14E05C45…`) ✓.

### 4.3. Formats — **известное замечание `$local_available`** (`formats.php:82–88`)
- **Факт:** переменной `$local_available` в `formats.php` **нет**. Московские дополнения (5 фраз: стр. 83–87) добавляются по `if ( $is_moscow )` (стр. 82) **безусловно** и текстово ссылаются на «раздел «Особенности работы в Москве»». Якоря `#local` нет (grep `#local` по всем partials — 0), т.е. «битых ссылок» нет — риск **текстовый**.
- Для сравнения: `conditions.php` определяет `$local_available` (стр. 57) и гейтит им 2 московских пункта (115–118); `$content_zone_available` (55, 73), `$steps_available` (56, 84).
- **Когда проявляется:** если у Москвы очистить 8A/8B или выключить `section_local` — карточки форматов продолжат ссылаться на несуществующий раздел. Сейчас 8A Москвы заполнен (6,6 тыс. символов), `section_local = 1` → ссылки валидны.
- **Минимальный PHP-diff (НЕ применён):**
```php
// formats.php, после строки 37 ($is_moscow = ...):
$local_available = function_exists( 'yk_city_section_is_enabled' )
    && yk_city_section_is_enabled( 'local', $city );

// formats.php, строка 82:
// if ( $is_moscow ) {
if ( $is_moscow && $local_available ) {
```
Последствие: московские дополнения выводятся только при доступной секции Local (как в `conditions.php`). Требует утверждения; не блокирует переключение.

### 4.4. Steps и How-work
- `.yk-step__num` — `<span>` с номером (steps.php:147, how-work.php:85); **`aria-hidden` отсутствует** (0 вхождений в обоих файлах) — решение Q13 не выполнено (PHP-правка).
- Семантика `<ol class="yk-steps">` при CSS `list-style: none` (main.css:520): в Safari/VoiceOver список может терять роль `list`; для полноты рекомендуется `role="list"` на `<ol>` (и `aria-hidden="true"` на визуальном номере) — PHP-правка в этапе интеграции.
- Ссылки: `steps.php:102` — `<a href="#conditions">` только в московском шаге и только при `$conditions_available` (стр. 99–107) ✓; у остальных городов — текст без ссылки. `how-work.php` — без CTA и ссылок ✓; `ol`-числа нумеруются в шаблоне (`$step_num++`), `aria-hidden` не мешает `<ol>`.

### 4.5. Conditions (`conditions.php:148–178`)
- `ul.yk-cond-panel__list` (163–167) с CSS `list-style: none` + `::before \"\\2713\"` (main.css:1213, 1230–1238): визуальная галочка — псевдоэлемент, в DOM/доступном имени не дублируется; семантика списка — как в 4.4 (при желании `role="list"`).
- Списки не имеют классов у `li` — ок; пустые панели пропускаются (`empty($panel['items'])` → continue, 158–160) ✓.
- Московские пункты гейтятся `$local_available` (115) и `$content_zone_available`/`$steps_available` (73, 84) ✓; после сетки — `.yk-callout` (172–175).

### 4.6. Content-zone (`content-zone.php`)
- **Сохранение/восстановление глобального состояния:** snapshot `$GLOBALS['post']` + 9 переменных `setup_postdata` в `try/finally` (65–173), восстановление в `finally` (и при исключении) ✓; **`wp_reset_postdata()` не используется** — корректно для контекста (opts восстановлены точно).
- Пустой контент: guard `trim((string)$post_content) === ''` → `return` (61); дополнительно регистр `has_data = yk_city_has_content` — секция не выводится, если контент пуст ✓; у всех 20 городов `post_content` пуст (0/20, SELECT).
- `the_content()` вызывается один раз (115) в собственном `ob`-буфере с маркером; при сбое буфера partial ничего не выводит (117–141) ✓.
- **Важно при переключении:** legacy `page-city.php` тоже вызывает `the_content()` (стр. 241) → в новом шаблоне этот вызов должен исчезнуть вместе с legacy-разметкой, иначе контент выведется дважды.
- Gutenberg/Kadence: `the_content()` не переопределяет стили блоков; конфликтов нет ✓.

### 4.7. Local (`local.php`)
- Приоритет: 8A `yk_city_field_html('city_local_requirements')` (WYSIWYG, `wp_kses_post`) — если непусто, выводится как есть; собственный `<h2>` при этом не печатается (89–93). Если 8A пусто — fallback 8B: `<h2>` + `h3` (метка поля) + `ul.yk-list` (95–102) ✓.
- 8B: поля `city_features`, `popular_areas`, `transport_features`, `local_examples` (фиксированный порядок), `yk_city_lines()` построчно, `esc_html` каждого пункта ✓.
- Проверка наличия данных: `yk_city_has_local_data()` (8A или любое 8B) ✓ и ранний `return` при пустом (78–80).
- **Факт (БД):** 8A непусто **только у Москвы** (ID 13, теги: `h2`×1, `h3`×6, `p`×1, `ul`×6, `li`×18 — допустимые элементы, ссылок/таблиц/цитат нет); 8B пусто у всех городов; у остальных 19 городов секция Local скрыта ✓.
- Примечание: при 8A код всё равно выводит `$blocks` (8B), если они заполнены — сейчас 8B пусто, дубля нет; при заполнении обоих источников будут выведены оба (допустимо по DS §7.8, учитывать в контенте).

### 4.8. FAQ (`faq.php`)
- Нативные `<details class="yk-faq__item"><summary class="yk-faq__q"><span>…</span></summary><div class="yk-faq__a"><p>…</p></div></details>` (107–110) ✓; **ID не используются** → дубли ID невозможны; JS — 0 ✓; клавиатура — нативная.
- Источники: `yk_city_common_faq()` (7 общих) + Q8 только Москва + `yk_city_local_faq()` (пары ACF) — через `yk_city_has_faq()` в реестре; при пустом списке — ранний `return` (92–94) ✓; дедупликация не выполняется (RD-3) ✓.
- Тексты: `esc_html` вопроса; ответ `nl2br(esc_html(...))` (только `<br>`) ✓.

### 4.9. Final CTA (`final-cta.php`)
- Секция выводится при включённом `section_final_cta` (`has_data = null`, D-1) ✓.
- `[yk_cta_button text="Оставить заявку" size="large"]` вызывается **один раз** (58), только если `shortcode_exists('yk_cta_button')`; `.yk-cta`-обёртка печатается только при непустом `$cta_html` (71–75) ✓.
- Пустой `yk_workle_url`: шорткод выводит `span.yk-cta-btn.yk-cta-btn--disabled[aria-disabled="true"]` без `<a>`/`href` (`affiliate.php:239–244`) ✓; `href="#"` и placeholder не появляются; `rel="nofollow sponsored noopener"` и `target="_blank"` — на активной ссылке из PHP (`affiliate.php:230–234`) ✓; дублирования CTA нет (один шорткод).
- Тексты h2/lead/disclaimer — статические, `esc_html` ✓.

---

## 5. Обёртка `.yk-scope` и структура новой страницы

**Предлагаемая структура нового тонкого шаблона (не создан):**
```php
get_header();
?>
<div id="primary" class="site-main">
    <?php if ( function_exists( 'yk_city_breadcrumbs' ) ) { yk_city_breadcrumbs(); } ?>
    <div class="yk-scope">
        <?php if ( function_exists( 'yk_render_city_sections' ) ) {
            yk_render_city_sections( get_post() );
        } ?>
    </div>
</div>
<?php
get_footer();
```
Обоснование:
- **`.yk-scope` оборачивает только вывод секций** (после хлебных крошек); header/footer Kadence не входят; все scoped-правила CSS применяются к новым секциям.
- **Хлебные крошки — вне `.yk-scope`**: `yk_city_breadcrumbs()` (functions.php:191–203) печатает legacy `.yk-breadcrumbs` (стили `conversion.css:455–460`); вне scope сохраняются как есть. (Рестайл по DS §7.12 — отдельное решение, P2.)
- **`<div id="primary" class="site-main">` вместо `<main>`**: в текущем DOM уже есть внешний `<main id="inner-wrap" class="wrap kt-clear" role="main">` от Kadence → второй `<main>` создал бы вложенный main; `div` сохраняет id/класс для контекстных селекторов без нарушения семантики. `id="primary"` ничем в теме не адресуется (skip-link Kadence ведёт на `#main`, которого нет и сейчас), но оставлен для совместимости.
- **Один H1**: новый шаблон не печатает `.entry-title`; H1 остаётся только в `hero` (helper даёт непустой заголовок: у Москвы — «Работа курьером в Яндекс Еде — Москва», совпадает с текущим).
- **Не выводить `the_content()` и `wp_link_pages()`** в новом шаблоне (контент-зона — только секция 7; у городов `post_content` пуст; `<!--nextpage-->` отсутствует) → нет дубля контента.
- **Не использовать `.entry-content`**: избегает наложения prose-стилей Kadence на `.yk-scope`; типографику дают BASE/LAYOUT/компоненты.
- **Безопасность:** вызов `yk_render_city_sections` в `function_exists` — если шаблон переключат до подключения `inc/sections.php`, страница не упадёт (пустой контент вместо fatal). Альтернатива — fallback на legacy-шаблон при отсутствии функции (решение владельца).
- **Kadence-обёртки:** `#inner-wrap`, `.content-area` остаются; ширину/поля даёт `.yk-container`; возможное двойное боковое поле (`.content-area` + `.yk-container`) проверить визуально (P2).

**`--yk-bg` (кремовый фон):** токен определён (`main.css:70`), но не использован (`var(--yk-bg)` — 0). **Рекомендация:** назначить фон на **`.yk-scope`** (`background: var(--yk-bg);` в BASE-блоке, стр. ~174–181) — кремовым станет только новый контент города, шапка/подвал Kadence останутся в его палитре (согласование с ними — принять как «контентную канву» или отдельно настроить палитру Customizer — D1 из DS). Внешний контейнер (`#primary`/`.content-area`) для фона не подходит — он общий для других страниц и legacy. На интеграцию не влияет; закрывать отдельным согласованным мини-шагом CSS (правка ≈ +35 Б при запасе 452 Б). Не выполнялось.

---

## 6. Известные задачи вне непосредственной интеграции

**6.1. JobPosting JSON-LD (`functions.php:116–169`) — ПОДТВЕРЖДЕНО, дефект актуален.** Функция выводится на `wp_head` (приоритет 20) для всех `yc_city`. Содержимое: `potentialAction.target = YK_AFFILIATE_LINK` = **`YOUR_AFFILIATE_LINK`** (стр. 120, 42); `baseSalary.value = 0` (157); `datePosted = date('c')` и `validThrough = date('c', strtotime('+30 days'))` — **динамические даты на каждый запрос** (132–133); `hiringOrganization.name = «Яндекс Еда (партнёр)»`, `sameAs eda.yandex.ru`. Живая проверка Москвы: `JobPosting` есть, `YOUR_AFFILIATE_LINK` есть, `"value":0` есть. Архитектурное решение (DS §8 / ROADMAP): не публиковать JobPosting без отдельной проверки соответствия требованиям Google. **Класс:** P1 (до публичного запуска; рекомендуется отключить до/в предварительном этапе — это существующий дефект, не связанный с переключением). Минимальное решение: снять `add_action('wp_head', 'yk_output_job_posting_schema', 20)` (или обернуть вывод фильтром), не удаляя саму функцию.

**6.2. Старый блок `.yc-related` (`page-city.php:213–226`).** 6 внутренних ссылок (3× `/transport/`, 2× `/kak-ustroit-sya/`, 1× `/zarplata/`) с повреждёнными текстами (потеряны первые буквы: «абота пешим…», «арплата курьера…»). В реестре 11 секций related-секции **нет**; CSS `.yk-related`/`.yk-chips` не реализованы (DS §7.11 — задел). После переключения ссылки исчезнут. Варианты: (а) новый partial `template-parts/city/related.php` (рендер после `yk_render_city_sections()` в тонком шаблоне, вне реестра) + мини-этап CSS `.yk-related` (чипы `.yk-chip` уже есть) с исправленными текстами — рекомендуется; (б) включить ссылки в контент-зону; (в) в финальную панель. **Класс:** P1 (внутренняя перелинковка — до публичного запуска; не блокирует переключение).

**6.3. `wp_link_pages()` (`page-city.php:242–245`).** Сейчас не нужен: `post_content` пуст у всех 20 городов (0/20), `page-links` в HTML отсутствует, `<!--nextpage-->` нет. В новом шаблоне не выводить; вернуться, если появится многостраничный контент. **Класс:** P2/INFO.

**6.4. `inc/assets.php`.** `yk-main-css` версия **`0.1.0`** (depends `yk-conversion-css` 1.0.0). При интеграции поднять версию (напр. `1.0.0`) — PHP-правка одной строки. **Класс:** P1 (кэш).

**6.5. `post_content` всех 20 городов — ПУСТ (0/20, SELECT).** Следствие: `content_zone` скрыт везде (`yk_city_has_content` false) — ожидаемо; после наполнения (Москва — блок 6b) секция появится автоматически. **Класс:** INFO (контентный этап).

**6.6. `city_local_requirements` / локальные поля (SELECT).** 8A заполнен **только у Москвы** (ID 13; 8B-поля пусты у всех); hero-изображения — 0 у всех (`city_hero_image`); переключатели `section_*` сохранены только у Москвы (9 строк, все = 1), у остальных городов — отсутствуют → действует default ON; у Москвы пусты `h1_title`, `city_name_prepositional`, `city_intro` (H1-фолбэк работает, лид hero не выводится — только H1+чипы+кнопки). **Класс:** INFO; не менять ACF.

---

## 7. Проверка SEO и ссылок

- **H1:** сейчас — 1 H1 (legacy `.entry-title`, «Работа курьером в Яндекс Еде — Москва»). В новой архитектуре H1 = `h1.yk-hero__title` (тот же helper/текст); других H1 в partials нет → **останется ровно один** при удалении legacy-разметки ✓.
- **`<title>`:** сейчас легаси-фильтр `yk_city_wp_title` (`pre_get_document_title`, приоритет 20) возвращает «Работа курьером в Яндекс Еде — {город} — заработок от {yk_city_salary} ₽/час: зарплата, устройство, требования» и **перекрывает** шаблон Rank Math (в HTML — именно этот формат). Дублирования title нет. При переключении шаблона на это не влияет; но решить, оставлять фильтр или отдать title Rank Math (мета-настройки не трогались). **Класс:** P1-решение (SEO-консистентность до публичного запуска).
- **Canonical:** корректный (`https://ya-kurier.local/rabota-kurerom/moskva/`) — остаётся.
- **Breadcrumbs:** на месте (`.yk-breadcrumbs`), сохраняются в новом шаблоне вне `.yk-scope`.
- **Внутренние якоря:** только `#calc` (hero:105, formats:133 — при `$calc_enabled`), `#steps` (hero:108 — при `$steps_enabled`), `#conditions` (steps:102 — Москва + `$conditions_available`); цели существуют: `id="calc"` (calculator:100), `id="steps"` (steps:134), `id="conditions"` (conditions:148) ✓. Ссылок на `#local`, `#faq`, `#audience`, `#formats` нет (0). Ссылок на отключённые секции не возникает (условия проверяют `section_is_enabled` + has_data).
- **Workle CTA:** один шорткод на секцию; при пустом `yk_workle_url` — disabled `span` без href (проверено: `href="#"` в HTML — 0); active `<a>` — `target="_blank" rel="nofollow sponsored noopener"` ✓.
- **URL городов:** не меняются (CPT rewrite `rabota-kurerom` с этапа 1; интеграция шаблон не затрагивает).
- **Архив `/rabota-kurerom/`:** обслуживается `archive-yc_city.php`, не зависит от `single-yc_city.php`/`page-city.php` → переключение шаблона его не затрагивает ✓. Главная и общие страницы — не затрагиваются.

---

## 8. План интеграции

Последовательность независимых небольших этапов (каждый — со своим объёмом и приёмкой; этапы не объединять).

### Этап I-0 — Решения владельца (без изменений кода)
- Утвердить список решений §10 (D-1…D-9). Цель: снять неопределённости до правок. Файлы: —. Приёмка: письменные решения. Зависимостей нет.

### Этап I-1a — JobPosting: отключить публикацию
- **Цель:** прекратить вывод невалидной JSON-LD-разметки.
- **Файлы:** `functions.php` (стр. 169 — `add_action('wp_head', 'yk_output_job_posting_schema', 20);`; функцию не удалять — например, закомментировать/снять хук, при желании — под фильтр `apply_filters('yk_output_job_posting', false)`).
- **Объём:** только снятие/обёртка хука; тексты схемы не переписывать.
- **Приёмка:** `php -l`; на `/rabota-kurerom/moskva/` в HTML нет `JobPosting`/`YOUR_AFFILIATE_LINK`; остальные SEO-теги (title/canonical) без изменений; HTTP 200.
- **Зависимости:** решение D-2 (подтвердить отключение, а не переписывание).

### Этап I-1b — Доступность шагов/списков (Q13)
- **Цель:** `aria-hidden="true"` на визуальном номере; при необходимости `role="list"`.
- **Файлы:** `template-parts/city/steps.php:147` и `how-work.php:85` — `<span class="yk-step__num" aria-hidden="true">`; опционально `ol.yk-steps` → `role="list"` (steps.php:142, how-work.php:82) и `ul.yk-cond-panel__list` → `role="list"` (conditions.php:163).
- **Объём:** только перечисленные атрибуты.
- **Приёмка:** `php -l`; HTML города содержит `aria-hidden="true"` у номеров (4/3 шт.), `role="list"` там, где решено; визуально/аудитивно ничего не ломается (DOM-классы не меняются).
- **Зависимости:** решение D-6 (нужен ли `role="list"`).

### Этап I-1c — Formats: `$local_available` (опционально)
- **Цель:** согласовать московские тексты formats с доступностью секции local (как в conditions.php).
- **Файлы:** `formats.php` — добавить `$local_available` после стр. 37; стр. 82 `if ( $is_moscow )` → `if ( $is_moscow && $local_available )`.
- **Объём:** 2 строки; остальные тексты/условия не трогать.
- **Приёмка:** `php -l`; у Москвы при включённом `section_local` вывод идентичен текущему (регресс-diff HTML); при `section_local=0`/пустом 8A московские дополнения отсутствуют; у других городов — без изменений.
- **Зависимости:** решение D-7.

### Этап I-2 — Подключить `inc/sections.php`
- **Цель:** функции реестра доступны в runtime.
- **Файлы:** `functions.php` — после стр. 36 (`require_once …/inc/template-tags.php;`) добавить `require_once get_stylesheet_directory() . '/inc/sections.php';`.
- **Объём:** одна строка `require_once`; `sections.php` не изменять (только функции, без хуков).
- **Приёмка:** `php -l`; HTTP 200 на главной/архиве/Москве; **вывод страниц не меняется** (реестр ещё не вызывается — `single-yc_city.php` по-прежнему legacy); отсутствие PHP-ошибок в логе; `function_exists('yk_render_city_sections') === true` (проверка безопасным способом на этапе QA).
- **Зависимости:** этап I-0 (можно выполнять сразу; не зависит от I-1a/b/c).

### Этап I-3 — Создать новый тонкий шаблон (не активируя)
- **Цель:** подготовить файл нового шаблона, не меняя текущий вывод.
- **Файлы:** новый `page-templates/page-city-sections.php` (имя — по решению D-9; legacy `page-city.php` не трогать — резерв для отката). Содержимое — §5: `get_header()` → `<div id="primary" class="site-main">` → `yk_city_breadcrumbs()` (вне `.yk-scope`) → `<div class="yk-scope">` → `yk_render_city_sections( get_post() )` (в `function_exists`) → `get_footer()`.
- **Объём:** только новый файл; **не** подключать его в `single-yc_city.php` на этом этапе.
- **Приёмка:** `php -l`; файл не влияет на сайт (не подключён) — HTTP-проверки без изменений.
- **Зависимости:** этапы I-1b (если делать один проход по разметке) и I-2 (для реального рендера на I-4).

### Этап I-4 — Переключение шаблона + `.yk-scope` + хлебные крошки + Kadence-обёртки
- **Цель:** городская страница рендерится новой секционной архитектурой.
- **Файлы:** `single-yc_city.php` — заменить `require … '/page-templates/page-city.php';` на `require … '/page-templates/page-city-sections.php';` (одна строка; откат — обратная замена). Legacy `page-city.php` остаётся на диске.
- **Объём:** одна строка в `single-yc_city.php`; шаблон I-3 без изменений; никакие partials/CSS не менять.
- **Приёмка (Москва):** HTTP 200; в HTML ровно один `<h1>` («Работа курьером в Яндекс Еде — Москва»); присутствуют 11/10 секций (hero, calc `id="calc"`, formats, how-work, conditions `id="conditions"`, steps `id="steps"`, audience, local, faq, final-cta; content-zone отсутствует — контент пуст); `.yk-scope` обёртка вокруг секций; хлебные крошки на месте (`.yk-breadcrumbs`); **нет** legacy `.yc-hero`/`.yc-tariffs`/`.lc-spoiler`/`.yc-related`; нет второго `<main>`; нет `the_content()`-дубля; калькулятор отображается один раз (`#calc-yandex-eda` — 1); CTA disabled/active по настройке; `php -l`.
- **Зависимости:** I-2 (иначе пустой вывод по `function_exists`; при желании — fallback на legacy), I-3.

### Этап I-5 — Cache busting CSS
- **Цель:** гарантировать загрузку нового CSS у пользователей.
- **Файлы:** `inc/assets.php` — версия `yk-main-css` `0.1.0` → `1.0.0` (стр. 30).
- **Объём:** одна строка; хэндлы/зависимости/порядок не менять.
- **Приёмка:** `php -l`; HTTP 200 CSS; в HTML `main.css?ver=1.0.0`; размер файла не меняется (49 548 Б).
- **Зависимости:** I-4 (или выполняется вместе с ним — по решению, но отдельным коммитом).

### Этап I-6 — Техническая проверка после переключения
- **Цель:** убедиться, что новая страница корректна технически (без визуальных суждений).
- **Объём:** без изменений кода; проверки: Москва + Казань + ещё 2–3 города (HTTP 200, один H1, наличие/отсутствие секций по данным, `.yk-scope`, якоря `#calc`/`#steps`/`#conditions` имеют цели, нет legacy-классов, нет дублей `the_content`/калькулятора, нет PHP-ошибок в логе); архив `/rabota-kurerom/` — 200 и без изменений; главная и общие страницы — 200 и без изменений; `/wp-json` и sitemap — 200; `php -l` изменённых файлов.
- **Приёмка:** все пункты зелёные (для незаполненных городов: local/content-zone скрыты — это норма).
- **Зависимости:** I-4, I-5.

### Этап I-7 — Визуальная приёмка (после интеграции)
- **Цель:** проверить реальный рендер, недоступный ранее.
- **Объём:** без изменений кода (или отдельные согласованные правки по результатам): скриншоты 320/375/414/768/1024/1440 для Москвы (все секции, местный блок 8A, FAQ открыт/закрыт, калькулятор, финальная панель), для Казани (без local/content-zone, 3 шага в steps — 3 колонки ≥960 vs 2×2 для Москвы), проверка контраста, focus-колец, `:has()` в целевых браузерах, двойного бокового поля `.content-area` + `.yk-container`, фона (`--yk-bg`), шрифтов (fallback Golos).
- **Зависимости:** I-6; решения по `--yk-bg` (D-4) и варианту `related` (D-1).

### Этап I-8 — Задачи после интеграции (не блокируют переключение)
- **I-8a** `.yk-related` (D-1): новый `template-parts/city/related.php` + мини-этап CSS `.yk-related`/`.yk-chips` (DS §7.11), исправленные тексты ссылок; подключается в шаблоне I-3 после `yk_render_city_sections()` (без изменения реестра 11 секций).
- **I-8b** Хлебные крошки: привести разметку к DS §7.12 (`nav[aria-label]` + `ol`, `aria-current`) — правка `yk_city_breadcrumbs()` (PHP) + стили в `main.css` (кроме legacy `.yk-breadcrumbs` в conversion.css); до этого — текущий вид.
- **I-8c** Синхронизация DS 1.2 (P1-7 из CSS-аудита: 30 токенов, 960/840, §8 шаги, §5.1 wide, §7.10 ≥840, §9/§12.2 D4) — документальный шаг.
- **I-8d** Наполнение `post_content` (Москва, блок 6b) → включение content-zone; проверка prose 4.9 на реальном HTML.
- **I-8e** Технический долг: удаление/вывод из обихода legacy `yk_city_calculator_shortcode` + `calculator.js`, `page-city.php` после стабилизации, оптимизация размера `main.css` (запас 452 Б), motion/transitions (O-6.2-4).
- **Зависимости:** I-7.

---

## 9. Реестр проблем

### P0 — блокирует интеграцию

**Нет.** Переключение возможно после утверждения решений и выполнения I-2…I-5; блокирующих дефектов PHP/CSS не выявлено.

### P1 — необходимо исправить до публичного запуска

| ID | Файл / строки | Фактическое состояние | Последствия | Рекомендуемое решение | Этап |
|---|---|---|---|---|---|
| P1-1 | `functions.php:116–169` (хук 169) | JobPosting выводится на всех `yc_city`: `target = YOUR_AFFILIATE_LINK`, `baseSalary.value = 0`, `datePosted`/`validThrough` — динамические `date('c')` | невалидная разметка JobPosting, нарушение решения «не публиковать без проверки»; риск санкций поисковиков | отключить хук (не переписывая функцию) | I-1a (решение D-2) |
| P1-2 | `steps.php:147`, `how-work.php:85`; `main.css:520`, `1213` | нет `aria-hidden="true"` на `.yk-step__num` (Q13); `list-style:none` у `ol.yk-steps` и `ul.yk-cond-panel__list` | двойное озвучивание номеров; возможная потеря list-семантики в Safari/VoiceOver | `aria-hidden="true"` на номера; `role="list"` при утверждении | I-1b (D-6) |
| P1-3 | `functions.php:175–185` | легаси-фильтр `yk_city_wp_title` (`pre_get_document_title`, 20) перекрывает title Rank Math; в title подставляется `yk_city_salary` | title управляется не SEO-плагином; при правке salary-меты меняется title | решить: оставить фильтр или снять его (отдать title Rank Math) | отдельное решение D-3 (до запуска) |
| P1-4 | `main.css:70` | `--yk-bg` объявлен, `var(--yk-bg)` — 0 внедрений → кремовый фон страницы не назначен | белые карточки на белом фоне темы, визуальное отклонение от DS | `background: var(--yk-bg)` на `.yk-scope` (отдельный согласованный мини-этап CSS, +≈35 Б) или палитра Customizer | D-4 / мини-CSS этап |
| P1-5 | `page-city.php:213–226` | 6 внутренних ссылок `.yc-related` с повреждённым текстом; в новой архитектуре related-секции нет | после переключения внутренняя перелинковка исчезнет | новый partial `related` (после секций, вне реестра) + мини-CSS `.yk-related` (DS §7.11), исправленные тексты; либо в контент-зону | I-8a (D-1) |
| P1-6 | `inc/assets.php:30` | версия `yk-main-css` = `0.1.0` | кэш старого CSS у пользователей после переключения | поднять версию (напр. `1.0.0`) | I-5 |
| P1-7 | `formats.php:82–88` (сравн. `conditions.php:57,115`) | московские дополнения formats не гейтятся `$local_available` (в conditions — гейтятся) | при скрытой/пустой секции local тексты ссылаются на отсутствующий раздел | добавить `$local_available` (diff в §4.3) | I-1c (D-7) |
| P1-8 | `DESIGN_SYSTEM_SPEC.md` (ред. 1.1) | 30 токенов, брейкпоинты 960/840, §8 (768/56px), §5.1 wide, §7.10 ≥840, §9/§12.2 D4 не синхронизированы | документация отстаёт от реализации | документальный шаг DS 1.2 | I-8c |
| P1-9 | — (процесс) | Визуальная приёмка не выполнялась | скрытые визуальные дефекты | I-7 после переключения | I-7 |

### P2 — можно отложить (после интеграции)

| ID | Файл / строки | Наблюдение | Решение |
|---|---|---|---|
| P2-1 | `functions.php:191–203` | `yk_city_breadcrumbs()`: легаси-разметка `nav.yk-breadcrumbs` без `aria-label`, с `xmlns:v`; стили — `conversion.css:455–460` | рестайл по DS §7.12 (`nav[aria-label]` + `ol`, `aria-current`) — PHP+CSS | I-8b |
| P2-2 | `main.css` | `.yk-related`/`.yk-chips` не реализованы (DS §7.11 — задел); утилиты `.yk-grid/.yk-stack/.yk-visually-hidden` без разметки | добавить при внедрении related | I-8a |
| P2-3 | Kadence `.content-area` + `.yk-container` | возможное двойное боковое поле | проверить визуально (I-7) |
| P2-4 | Kadence skip-link `#main` | `id="main"` отсутствует в DOM (существующая особенность темы, не наша) | INFO/решение Kadence-уровня | — |
| P2-5 | `functions.php:46–110`, `assets/js/calculator.js` | легаси-шорткод `[yk_city_calculator]` + JS не используются новыми секциями | вывести из обихода после стабилизации | I-8e |
| P2-6 | ACF Москвы: `city_intro` пусто | hero без лида (только H1, чипы, кнопки) | контентное решение — заполнить `city_intro` при наполнении | контент-этап |
| P2-7 | `local.php:89–102` | при заполненных 8A и 8B выводятся оба (допустимо по DS §7.8) | учитывать в редакционной инструкции | контент-этап |
| P2-8 | `main.css` | motion/transitions отсутствуют (все `none`) | O-6.2-4 отдельным шагом (см. CSS-аудит) | I-8e |

### INFO

| ID | Наблюдение |
|---|---|
| INFO-1 | В реестре ключ пути — `partial` (не `template`); имена совпадают с файлами |
| INFO-2 | `yk_city_section_has_final_cta()` определена, но реестром не вызывается (`has_data = null`, D-1) — безвредно |
| INFO-3 | Переключатели `section_*` сохранены только у Москвы (9 строк = 1); у 19 городов отсутствуют → default ON |
| INFO-4 | `post_content` пуст у всех 20 городов (0/20) → `content_zone` скрыт (ожидаемо) |
| INFO-5 | `city_hero_image` пуст у всех (0) → в hero будет CSS-заглушка `.yk-media` |
| INFO-6 | Москва: `h1_title`, `city_name_prepositional`, `city_intro` пусты → H1 из фолбэка «Работа курьером в Яндекс Еде — Москва»; лид отсутствует |
| INFO-7 | Хуков `template_include`/`template_redirect`/`single_template` нет; других шаблонов города нет |
| INFO-8 | Якоря: `#calc`, `#steps`, `#conditions` — цели существуют; ссылок на `#local/#faq/#audience/#formats` нет |
| INFO-9 | Живой title Москвы: легаси-формат с `yk_city_salary` = 445 ₽/час |
| INFO-10 | Сейчас в DOM два `<main>` (Kadence `#inner-wrap` + legacy `#primary`) — новый шаблон делает `#primary` через `<div>`, вложенность устраняется |
| INFO-11 | PHP error log — без новых ошибок темы/плагинов |

---

## 10. Итоговый вердикт

**Вердикт: READY WITH DECISIONS.**

Обоснование: блокирующих дефектов (**P0 — нет**); CSS принят (3-04.6.3.6.0 — READY WITH DECISIONS); реестр `inc/sections.php` содержит все 11 секций, порядок/toggle/has_data/partial корректны, побочных эффектов (хуков) нет; все 11 partials соответствуют фактическому CSS; цепочка шаблонов минимальна (одна строка в `single-yc_city.php` + новый тонкий шаблон, §5). **НО:** до начала любых правок требуется утвердить решения **D-1…D-9** (§10.3), а предварительные исправления (I-1a…I-1c) и этапы I-2…I-5 выполнять строго по отдельности. Пока решения не утверждены — интеграция не начинается.

### 10.1. Ответы на обязательные вопросы

1. **Можно ли начинать предварительные PHP-исправления?** — **Да**, после утверждения D-2 (JobPosting), D-6 (`role="list"` / `aria-hidden`), D-7 (`$local_available`). Этапы I-1a, I-1b, I-1c независимы друг от друга и от I-2, каждый — отдельный маленький шаг с `php -l` и HTTP-проверкой. Самая безопасная первая правка — I-1a (снятие хука `wp_head`, функцию не удалять).
2. **Какие исправления обязательны до подключения нового шаблона?** — **I-2** (подключение `inc/sections.php` в `functions.php` после стр. 36 — иначе тонкий шаблон выведет пустой `.yk-scope` по `function_exists`) и **I-3** (создание нового шаблона). **I-1b** и **I-1c** рекомендованы до I-4, но технически не блокируют переключение (без них: нет `aria-hidden`/`role="list"`; у Москвы при выключенной `section_local` московские дополнения formats ссылаются на отсутствующий `#local`). **I-5** (версия `yk-main-css`) обязателен одновременно или сразу после I-4 (кэш CSS).
3. **Какие решения необходимо утвердить перед интеграцией?** — D-1…D-9 (§10.3). Минимум для старта: **D-2, D-6, D-7** (для I-1a/b/c), **D-9** (имя нового шаблона), **D-1** (поведение final CTA и судьба related). D-3, D-4, D-5, D-8 можно утвердить к моменту I-4 / I-7.
4. **Какие задачи можно оставить после интеграции?** — I-8a (`.yk-related`), I-8b (рестайл крошек по DS §7.12), I-8c (синхронизация DS 1.2), I-8d (наполнение `post_content` → content-zone), I-8e (техдолг: legacy `[yk_city_calculator]` + `calculator.js`, судьба `page-city.php`, оптимизация `main.css` — запас 452 Б, motion). Также P2-1…P2-8.
5. **Какие риски могут привести к поломке текущих городских страниц?**
   - Переключение `single-yc_city.php` (I-4) без I-2 → пустой `<div class="yk-scope">` (не fatal, но город без контента) ⇒ I-2 строго раньше I-4 (или fallback по D-5).
   - `main.css?ver=0.1.0` из кэша ⇒ I-5.
   - I-1a меняет `<head>` города (исчезает `JobPosting`/`YOUR_AFFILIATE_LINK`) — ожидаемо; проверить, что title/canonical не пострадали.
   - I-1c меняет тексты formats у Москвы (регресс-diff HTML при `section_local=1` — должен быть идентичен).
   - I-1b меняет только атрибуты разметки (классы/DOM — без изменений).
   - После I-4 исчезают legacy-секции, в т.ч. `.yc-related` (6 внутренних ссылок, P1-5) — ожидаемо; перелинковку вернуть в I-8a.
   - Legacy `page-city.php` остаётся на диске ⇒ откат одной строкой в `single-yc_city.php`.
   - Архив `/rabota-kurerom/` (`archive-yc_city.php`), главная и общие страницы не используют `single-yc_city.php`/`page-city.php` ⇒ переключение их не затрагивает.

### 10.2. Условия перехода к реализации

- Утверждены минимум **D-1, D-2, D-6, D-7, D-9**.
- Каждый этап I-1a…I-5 — отдельным шагом со своей приёмкой из §8; **не объединять** I-1a/I-1b/I-1c/I-2/I-3/I-4/I-5 в один коммит.
- Перед I-4 (переключением) — резервная копия `single-yc_city.php` (или фиксация SHA-256 `3D4AD868D94ABBC3`), чтобы откат был однострочным.

### 10.3. Решения, требующие утверждения (D-1…D-9)

| ID | Решение | Зачем | Этап | Рекомендация |
|---|---|---|---|---|
| D-1 | Финальный CTA: `has_data = null` — выводится при включённом `section_final_cta` даже при пустом Workle URL (disabled `span` без href). Внутренняя перелинковка `.yc-related` в реестр 11 секций не входит — возвращается отдельным partial `related.php` после интеграции (вариант «а») | фиксирует поведение final_cta и судьбу 6 внутренних ссылок | I-0 → I-8a | принять как рекомендовано |
| D-2 | JobPosting: **отключить** публикацию (снять хук `wp_head`, функцию не удалять; при желании — под фильтр), не переписывать схему | невалидная разметка (`baseSalary.value=0`, `YOUR_AFFILIATE_LINK`, динамические даты); архитектурное решение «не публиковать без проверки» | I-1a | отключить |
| D-3 | `<title>` города: оставить легаси-фильтр `yk_city_wp_title` или отдать управление Rank Math | фильтр перекрывает Rank Math; влияет на SEO-консистентность и на зависимость title от `yk_city_salary` | до публичного запуска | отдать Rank Math (после сверки шаблона title) — решение владельца |
| D-4 | `--yk-bg`: назначить `background: var(--yk-bg)` на `.yk-scope` отдельным мини-этапом CSS | токен объявлен, но `var(--yk-bg)` — 0 внедрений ⇒ кремовый фон не применён | мини-этап CSS (до/после I-4) | на `.yk-scope` (+≈35 Б, запас 452 Б) |
| D-5 | Поведение при отсутствии `yk_render_city_sections()`: пустой scope (текущий §5) или откат на legacy-шаблон | защита от неверного порядка подключения | I-3 / I-4 | оставить `function_exists` + I-2 раньше I-4 (без legacy-fallback) |
| D-6 | Доступность: `aria-hidden="true"` на `.yk-step__num`; `role="list"` на `ol.yk-steps` и `ul.yk-cond-panel__list` (у них `list-style:none`) | двойное озвучивание номеров (Q13); потеря list-семантики в Safari/VoiceOver | I-1b | `aria-hidden` — да; `role="list"` — да |
| D-7 | `formats.php`: московские дополнения гейтить `$is_moscow && $local_available` (как в `conditions.php`) | ссылки на `#local` при скрытой/пустой секции local | I-1c | принять |
| D-8 | Хлебные крошки: при интеграции сохранить текущую legacy-разметку `.yk-breadcrumbs` **вне** `.yk-scope`; рестайл по DS §7.12 — позже | не смешивать интеграцию шаблона с редизайном крошек | I-4 → I-8b | принять |
| D-9 | Имя нового тонкого шаблона — `page-templates/page-city-sections.php`; legacy `page-city.php` **не удалять** | резерв для однострочного отката | I-3 | принять |

---

## 11. Подтверждение READ-ONLY

- **Изменённые/созданные файлы WordPress-проекта: нет.** Единственный файл, созданный/обновлённый в этом этапе, — данный отчёт `Референс/STAGE3_04_6_4_0_PHP_INTEGRATION_READINESS.md` (вне `app/public`).
- Не выполнялось: подключение `inc/sections.php`, создание нового шаблона, переключение `single-yc_city.php`, добавление `.yk-scope`, назначение фона, правки CSS/JS/PHP/ACF/Rank Math/БД/настроек WordPress, удаление legacy-кода, автоисправления.
- Контрольная проверка mtime (19.12.2026 18:37): последний изменённый файл внутри `app/public` — `assets/css/main.css` (17:35, этап 3-04.6.3.5.5, до начала настоящего аудита); PHP-файлы темы не менялись. Временные артефакты HTTP-проверок — только в `%TEMP%` (вне проекта).

**Остановка.** Следующие этапы (I-0…I-8) не выполнялись и требуют отдельного разрешения.
