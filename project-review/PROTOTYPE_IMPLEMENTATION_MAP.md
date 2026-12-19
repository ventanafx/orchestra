# PROTOTYPE_IMPLEMENTATION_MAP.md — техническая инвентаризация и карта сборки прототипа страницы Москвы

**ЭТАП 3.1. Редакция 1.0. Дата: 17.12.2026.**

**Назначение:** ответить, как именно собрать утверждённую страницу Москвы средствами существующего проекта, что переиспользовать и чего действительно не хватает.

**Основание:** `ROADMAP_COURIER_SITE.md` (§12, ЭТАП 3), `ARCHITECTURE_SPEC.md` (ред. 2.1), `DESIGN_SYSTEM_SPEC.md` (ред. 1.0), `MOSCOW_PAGE_STRUCTURE_PROPOSAL.md` (ред. 1.2.1), `MOSCOW_PAGE_DRAFT.md` (ред. 1.2), `MOSCOW_FACTS_REGISTER.md` (ред. 1.1), `MOSCOW_CONTENT_MAP.md`, `MOSCOW_CONTENT_BRIEF.md`, `MOSCOW_EDITORIAL_AUDIT_725.md`, `MOSCOW_EDITORIAL_REVISION_726.md`, `MOSCOW_EDITORIAL_REVISION_7261.md`.

**Метод:** только чтение. Чтение файлов темы и плагинов; PHP-скрипты через `wp-load.php` (PHP 8.5.12 LocalWP); HTTP-проверки `curl` (страница города, sitemap, robots, заголовки); поиск по файлам. Ни один файл, параметр БД, плагин или настройка не изменялись; статический экспорт не запускался.

**Обозначения:** **[Ф]** — подтверждено фактической проверкой; **[?]** — проверить не удалось; **[Р]** — рекомендация.

---

## 1. Назначение и границы документа

1.1. Документ отвечает на вопрос: как собрать утверждённую страницу Москвы существующими средствами проекта, какие компоненты можно переиспользовать и чего действительно не хватает.

1.2. Это аналитический этап: реализация не начинается; документ — основа для согласования и последующей сборки (ЭТАП 3 ROADMAP).

1.3. Границы: только ЭТАП 3 «Прототип страницы». Не входят: ЭТАП 4 (функциональность), ЭТАП 5 (SEO), ЭТАП 6 (тестирование/экспорт), массовое создание городов (ЭТАП 8), фактчек и доработка калькулятора.

1.4. Состав страницы — по `MOSCOW_PAGE_DRAFT.md` ред. 1.2: блоки 0, 1, 2, 3, 4, 5, 6, 6b, 7, 8 (8A/8B), 9, 10, 11.

---

## 2. Фактическое состояние проекта

### 2.1. Базовые параметры [Ф]

| Параметр | Значение |
|---|---|
| WordPress | 7.2 |
| PHP сайта | 8.5.12 (LocalWP, php-8.5.12+0) |
| Environment type | `local` |
| siteurl / home | `https://ya-kurier.local` |
| Постоянные ссылки | `/%postname%/` |
| show_on_front / page_on_front | `page` / `8` |
| blog_public | `1` |
| Активная тема | `kadence-child` 1.6.0.1794324819; родитель `kadence` 1.6.0.2 |
| Меню | «Основное меню» (term_id 10, 6 пунктов); локации `primary`, `mobile` |
| mu-plugins | каталога нет |
| Simply Static | **не установлен** (нет каталога плагина, класс `Simply_Static` отсутствует) |
| acf-json | не используется: все ACF-группы описаны кодом (в БД `acf-field-group`/`acf-field` — 0 записей) |

**Активные плагины (8) [Ф]:**

| Плагин | Версия |
|---|---|
| advanced-custom-fields/acf.php | 6.8.13.1 |
| child-theme-configurator | 2.6.7 |
| cyr2lat (cyr-to-lat.php) | 7.3.0 |
| kadence-blocks | 3.9.4 |
| kadence-blocks-pro | 2.9.3 |
| kadence-pro | 1.3.1 |
| kurier-calculator | 1.0 |
| seo-by-rank-math | 1.0.285 |

### 2.2. Города и страница Москвы [Ф]

- Записей `yc_city`: **20** (ID 13–32).
- Москва: **ID 13**, `post_name = moskva`, `post_title = «Москва»`, статус `publish`, `_wp_page_template = default` (для CPT не используется — рендер идёт через `single-yc_city.php`).
- `post_content` Москвы — **пуст (0 символов)**.
- Post meta Москвы (легаси): `yk_city_salary = 445`, `yk_city_stable_rate = «от 445»`, `yk_city_subtitle = «Работа курьером в Яндекс Еде в городе Москва: ставки, требования, как устроиться»`; `rank_math_seo_score = 9`; `rank_math_internal_links_processed = 1`.
- ACF-значения (`get_fields(13)`): все текстовые поля пусты, `city_hero_image = false`, `city_data_verified = false`, все 9 переключателей `section_* = true`.
- HTTP: `/rabota-kurerom/moskva/` → **200**; `/sitemap_index.xml` → **200**; `/robots.txt` → **200**.

### 2.3. Страницы сайта [Ф]

| ID | Slug | Статус | Длина post_content | Шаблон |
|---|---|---|---|---|
| 3 | privacy-policy | publish | 8 736 | default |
| 8 | home (главная, `page_on_front`) | publish | 6 753 | — |
| 9 | kak-ustroit-sya | publish | 3 425 | — |
| 10 | dokumenty | publish | 4 411 | — |
| 11 | transport | publish | 5 481 | — |
| 12 | zarplata | publish | 3 024 | default |

### 2.4. Использование блоков и шорткодов в контенте БД [Ф]

| Что искали | Результат |
|---|---|
| Записи с `wp:kadence` (блоки Kadence Blocks) | **0** — в контенте блоки Kadence не используются |
| Записи с `[yandex_calc` | 4 (страницы + ревизии) |
| Записи с `[yk_cta_button` | 10 (страницы + ревизии) |
| Записи с `[yk_city_calculator` | 0 |
| `acf-field-group` / `acf-field` в БД | 0 / 0 (вся схема — в PHP) |

### 2.5. Расхождения документации и фактического состояния (сводно)

| № | Документы предполагают | Факт | Влияние / этап |
|---|---|---|---|
| 1 | Simply Static используется/существует | **не установлен** (нет каталога плагина и класса) | экспорт не проверить; установка — ЭТАП 6 |
| 2 | ACF-схема применяется в шаблонах | поля зарегистрированы (4 группы / 24 поля), но **не заполнены** и **не используются** (в теме нет ни одного `get_field()`) | заполнить и подключить в ЭТАПЕ 3 |
| 3 | Kadence Blocks используются для контента | в БД **0** постов с блоками Kadence; контент страниц — HTML/шорткоды | 6b наполнить блоками Kadence в ЭТАПЕ 3 |
| 4 | Реализована дизайн-система (компоненты) | `main.css`: только токены, base (`.yk-scope`) и layout (`.yk-container`, `.yk-section`, `.yk-grid`, `.yk-stack`); компоненты (кнопки, карточки, FAQ и т.д.) — только в `DESIGN_SYSTEM_SPEC` и `design-preview/design-system-preview.html` (50 572 Б) | компоненты CSS — ЭТАП 3/4 |
| 5 | Каркас секций (`inc/sections.php`, `template-parts/city/*`) | заготовки; фактический рендер города — legacy `page-templates/page-city.php` через `single-yc_city.php` | заменить в ЭТАПЕ 3 |
| 6 | ARCHITECTURE_SPEC §4: `city_data_verified` — Date Picker; локальный FAQ `local_faq_q1/a1…` | Фактически: `city_data_verified` — **true_false**; поля — `local_faq_question_1/answer_1 …`; название группы `Город: Переключатели секций` (в спеке — «Управление секциями») | принято на этапе 3 (ACF); зафиксировать, спека — уточнить позже |
| 7 | Title задаётся шаблоном Rank Math `pt_yc_city_title` | Тема перекрывает Title фильтром `pre_get_document_title` (priority 20): фактический `<title>` = «Работа курьером в Яндекс Еде — Москва — заработок от 445 ₽/час: зарплата, устройство, требования» | ЭТАП 5 (убрать/согласовать фильтр; «445 ₽/час» — из легаси-меты, противоречит N-13) |
| 8 | Description — согласованный шаблон | `pt_yc_city_description` содержит «**Ежедневные выплаты, гибкий график, без опыта.**» (фактически выводится в meta) | противоречит реестру (X04/X06/оговорки) → ЭТАП 5 + фактчек |
| 9 | Локальный noindex (X-Robots-Tag, `Disallow: /`) | **не реализовано**: `X-Robots-Tag` в ответе нет; `robots.txt` стандартный с `Sitemap: https://ya-kurier.local/sitemap_index.xml` | ЭТАП 5 (по ARCHITECTURE §11.3) |
| 10 | JobPosting не выводится (архитектура §11.2) | **выводится** темой: 1 JSON-LD `JobPosting` (ApplyAction, baseSalary=0 и т.д.) | ЭТАП 5 |
| 11 | Страница города — новый шаблон | legacy `page-templates/page-city.php` (16 633 Б): жёстко зашит контент, есть «до 8500 ₽/день», «Первый слот уже на этой неделе», повреждённые строки («асто задаваемые вопросы», «урьеры также ищут», «отовы начать зарабатывать») | заменить в ЭТАПЕ 3 |
| 12 | `template-parts/city/` — 11 файлов, включая `content-zone.php` | фактически 10 файлов; **`content-zone.php` отсутствует** | создать в ЭТАПЕ 3 |
| 13 | CSS: `tokens/base/components/city/site.css`; JS: `site/analytics/calculator-enhance.js` | фактически: `main.css` (токены+base+layout) и legacy `conversion.css`; `main.js` (пустой) и legacy `calculator.js` | принято решением 6.1; остальное — ЭТАП 3/4 |
| 14 | CTA — только кнопка | `[yk_cta_button]` дополнительно выводит `.yk-cta-note` с текстом «Регистрация онлайн, первый слот уже на этой неделе» и эмодзи 🚀 (иконки дизайн-системы — SVG) | текст вне реестра; решить в ЭТАПЕ 3 (редакционно/технически) |
| 15 | Legacy удаляется по мере замещения | `YK_AFFILIATE_LINK`, `[yk_city_calculator]` + `calculator.js` + `.yk-calc-*` в `conversion.css`, `includes/content-pages.php`, `tools/*.php` (7 скриптов) — присутствуют | техдолг; без согласования не удалять |
| 16 | Локальный `blog_public` не единственный механизм защиты | `blog_public = 1` (сайт открыт для индексации), защиты по env нет | ЭТАП 5 |

**Вывод по §2:** документационная база опережает факт: архитектура и дизайн спроектированы, ACF/CTA/калькулятор/CPT реализованы, но прототипная сборка страницы (шаблоны секций, контент-зона Kadence, значения ACF, компоненты CSS) ещё не выполнена; часть SEO-долга (Title, Description, JobPosting, noindex) сохраняется до ЭТАПА 5.

---

## 3. Инвентаризация дочерней темы

### 3.1. Файлы (факт) [Ф]

```
wp-content/themes/kadence-child/
├── functions.php                13 000 Б   активен (bootstrap + legacy)
├── style.css                     1 069 Б   заголовок темы (Child Theme Configurator)
├── single-yc_city.php              252 Б   активен: require page-templates/page-city.php
├── archive-yc_city.php            3 403 Б   активен (архив /rabota-kurerom/)
├── inc/
│   ├── post-types.php             3 476 Б   активен (CPT yc_city + yc_region)
│   ├── assets.php                 1 359 Б   активен (enqueue)
│   ├── acf-schema.php            22 169 Б   активен (4 группы ACF)
│   ├── affiliate.php              8 270 Б   активен (yk_workle_url + [yk_cta_button])
│   ├── setup.php                    444 Б   ЗАГОТОВКА (не подключён)
│   ├── calculator.php               510 Б   ЗАГОТОВКА (не подключён)
│   ├── sections.php                 446 Б   ЗАГОТОВКА (не подключён)
│   ├── template-tags.php            378 Б   ЗАГОТОВКА (не подключён)
│   └── seo.php                      476 Б   ЗАГОТОВКА (не подключён)
├── includes/content-pages.php    24 702 Б   активен (require из functions.php; контент главной/разделов)
├── page-templates/
│   ├── page-city.php             16 633 Б   фактический рендер города (legacy)
│   └── page-calculator.php        4 341 Б   шаблон страницы «Зарплата» (сейчас страница 12 — default)
├── template-parts/city/           10 файлов-заглушек (~216–240 Б): audience, calculator, conditions,
│                                            faq, final-cta, formats, hero, how-work, local, steps
│                                            (content-zone.php ОТСУТСТВУЕТ)
├── assets/css/main.css            9 032 Б   токены + .yk-scope + layout (этап 6.1)
├── assets/css/conversion.css      9 379 Б   legacy-стили .yc-* / .yk-cta-* / .yk-trigger / .yk-calc-*
├── assets/js/main.js                206 Б   пустой каркас
├── assets/js/calculator.js        2 557 Б   legacy-скрипт старого калькулятора ([yk_city_calculator])
└── tools/ (7 CLI-скриптов)                  enable-rankmath, final-cleanup, rankmath-options,
                                             refresh-pages, setup-content, setup-menu, sync-city-rates
```

### 3.2. Подключённые модули и хуки [Ф]

`functions.php` подключает: `inc/post-types.php`, `inc/assets.php`, `inc/acf-schema.php`, `inc/affiliate.php`, `includes/content-pages.php`.

| Хук / функция | Где | Что делает |
|---|---|---|
| `child_theme_configurator_css` (`wp_enqueue_scripts`, 10) | functions.php | подключает `style.css` (зависимости: kadence-global/header/content/footer/rankmath) |
| `yk_register_city_cpt` (`init`, 0) | inc/post-types.php | CPT `yc_city`, rewrite slug `rabota-kurerom`, supports: title, editor, thumbnail, custom-fields; `show_in_rest` |
| `yk_register_region_taxonomy` (`init`, 1) | inc/post-types.php | таксономия `yc_region` (hierarchical, slug `region`) |
| `yk_enqueue_assets` (`wp_enqueue_scripts`) | inc/assets.php | `yk-conversion-css`, `yk-main-css` (dep: conversion), `yk-calculator-js`, `yk-main-js` |
| `yk_register_city_acf_field_groups` (`acf/init`) | inc/acf-schema.php | регистрация 4 локальных групп ACF (guard `function_exists`) |
| `yk_ensure_workle_url_option` (`init`, 5) | inc/affiliate.php | создаёт пустую опцию `yk_workle_url`, если её нет |
| `yk_register_affiliate_settings` (`admin_init`) | inc/affiliate.php | Settings API: `yk_workle_url` |
| `yk_add_affiliate_settings_page` (`admin_menu`) | inc/affiliate.php | Настройки → «Партнёрская программа» (`options-general.php?page=yk-affiliate-settings`) |
| `[yk_cta_button]` → `yk_cta_button_shortcode` | inc/affiliate.php | CTA-кнопка (см. §7) |
| `[yk_city_calculator]` → `yk_city_calculator_shortcode` | functions.php | LEGACY-калькулятор (свой HTML + `calculator.js`); в контенте не используется |
| `yk_output_job_posting_schema` (`wp_head`, 20) | functions.php | JSON-LD JobPosting для `yc_city` (см. §8) |
| `yk_city_wp_title` (`pre_get_document_title`, 20) | functions.php | переопределяет `<title>` для `yc_city` (+ «заработок от N ₽/час») |
| `yk_city_breadcrumbs()` | functions.php | ручные крошки: Главная → округ (`yc_region`) → город; без JSON-LD |
| `yk_create_affiliate_pages` (`after_switch_theme`) | functions.php | автосоздание 5 страниц (уже выполнено) |
| `YK_AFFILIATE_LINK = 'YOUR_AFFILIATE_LINK'` | functions.php | легаси; новой CTA-логикой (`inc/affiliate.php`) не используется; используется JobPosting |
| фильтр `yk_affiliate_url` | inc/affiliate.php | точка расширения для URL (применяется к валидному значению) |

### 3.3. Фактический рендер страницы города [Ф]

1. `/rabota-kurerom/moskva/` → WP находит `yc_city` → `single-yc_city.php`.
2. `single-yc_city.php` (252 Б) делает `require get_stylesheet_directory() . '/page-templates/page-city.php';`.
3. `page-templates/page-city.php` (legacy) выводит: `get_header()`, `yk_city_breadcrumbs()`, `<h1 class="entry-title">` (the_title), подзаголовок из `yk_city_subtitle`, hero (H2), `[yandex_calc city="…"]`, тарифы (H2/H3, `yk_city_stable_rate`), требования, шаги, FAQ (lc-spoiler; текст повреждён), перелинковку, финальный CTA, `the_content()` (пуст), `get_footer()`.
4. Опции ACF (`get_field`) в шаблоне **не читаются**; переключатели секций не учитываются; `inc/sections.php` не подключён; `template-parts/city/*` не используются.
5. `archive-yc_city.php` выводит хаб: регионы (`yc_region`) → города (по `yc_region` term). Работает (HTTP 200).

### 3.4. Что уже работает / подготовлено / отсутствует [Ф]

| Статус | Состав |
|---|---|
| **Работает** | CPT `yc_city` + `yc_region`, ЧПУ `/rabota-kurerom/`, 20 городов, меню, архив, single-рендер (legacy), ACF-группы (зарегистрированы), `[yandex_calc]` (плагин), `[yk_cta_button]` (через `yk_workle_url`), enqueue старых/новых ассетов, `yk_city_breadcrumbs()`, title-фильтр, JobPosting-фильтр |
| **Подготовлено, но не подключено / не заполнено** | 5 модулей-заготовок (`setup`, `calculator`, `sections`, `template-tags`, `seo`), 10 `template-parts/city/*` (заглушки), ACF-поля (существуют, пусты), `main.css` (только токены/base/layout), `main.js` (пуст) |
| **Отсутствует** | логика `inc/sections.php`, хэлперы `template-tags.php`, `template-parts/city/content-zone.php`, компоненты CSS (кнопки/карточки/FAQ/чипы и т.д.), значения ACF Москвы, контент в `post_content` (Kadence), якоря `#calc`/`#steps` в разметке, локальный noindex, установленный Simply Static |

**Примечание [Ф]:** в `page-templates/page-city.php` часть строк потеряла первые буквы («асто задаваемые вопросы», «урьеры также ищут», «отовы начать зарабатывать», «ы являемся партнёром…») — вероятно, следствие пересохранения файла. Учитывать при замене шаблона: тексты всё равно пересобираются по черновику 1.2.

---

## 4. Инвентаризация ACF

**Версия:** Advanced Custom Fields 6.8.13.1 (free), активен [Ф].
**Способ:** 4 локальные группы, `acf_add_local_field_group()` в `inc/acf-schema.php`; хук `acf/init`; guard `function_exists('acf_add_local_field_group')`; location `post_type == yc_city` [Ф]. В БД групп/полей нет (`acf-field-group` = 0) [Ф].

### 4.1. Группы и поля (факт, из `acf_get_fields`) [Ф]

**Group `group_yk_city_main` — «Город: Основное» (4 поля):**

| Лейбл | Имя | Ключ | Тип |
|---|---|---|---|
| Название города в предложном падеже | `city_name_prepositional` | `field_yk_city_prepositional` | text |
| Краткое вступление | `city_intro` | `field_yk_city_intro` | textarea |
| Изображение Hero | `city_hero_image` | `field_yk_city_hero_image` | image |
| Локальные данные проверены | `city_data_verified` | `field_yk_city_data_verified` | true_false |

**Group `group_yk_city_sections` — «Город: Переключатели секций» (9 полей, все true_false, default = 1):**

`section_calculator`, `section_formats`, `section_how_work`, `section_conditions`, `section_steps`, `section_audience`, `section_local`, `section_faq`, `section_final_cta`
(ключи — `field_yk_section_<имя>`).

**Group `group_yk_city_local` — «Город: Локальная информация» (10 полей):**

| Имя | Ключ | Тип |
|---|---|---|
| `city_features` | `field_yk_city_features` | textarea |
| `popular_areas` | `field_yk_popular_areas` | textarea |
| `transport_features` | `field_yk_transport_features` | textarea |
| `local_examples` | `field_yk_local_examples` | textarea |
| `local_faq_question_1` / `local_faq_answer_1` | `field_yk_local_faq_question_1` / `field_yk_local_faq_answer_1` | text / textarea |
| `local_faq_question_2` / `local_faq_answer_2` | `field_yk_local_faq_question_2` / `field_yk_local_faq_answer_2` | text / textarea |
| `local_faq_question_3` / `local_faq_answer_3` | `field_yk_local_faq_question_3` / `field_yk_local_faq_answer_3` | text / textarea |

**Group `group_yk_city_seo` — «Город: SEO» (1 поле):**

| Лейбл | Имя | Ключ | Тип |
|---|---|---|---|
| Пользовательский H1 | `h1_title` | `field_yk_h1_title` | text |

**Итого: 4 группы, 24 поля.**

### 4.2. Фактические значения (Москва, ID 13) [Ф]

`get_fields(13)` возвращает все 24 поля: все text/textarea — пустые строки; `city_hero_image` = `false`; `city_data_verified` = `false`; все 9 `section_*` = `true`.
То есть схема работает, но **данные города не заполнены**.

### 4.3. Использование в шаблонах [Ф]

В теме нет ни одного вызова `get_field()`, `get_fields()`, `the_field()` — **ACF-поля шаблонами не используются** (рендер идёт через legacy `page-city.php`).

### 4.4. Сопоставление с `MOSCOW_PAGE_DRAFT.md` ред. 1.2

| Что нужно черновику | Чем закрывается сейчас | Статус |
|---|---|---|
| H1 (hero) | `h1_title` (override) или формула «Работа курьером в {city_name_prepositional}» | поле есть, пустое → заполнить (`h1_title` = «Работа курьером в Яндекс Еде в Москве» либо заполнить предложный и использовать формулу — см. §11) |
| Предложный падеж (H1, фразы) | `city_name_prepositional` | поле есть, пустое → «Москве» |
| Лид hero | `city_intro` | есть, пусто → лид из черновика |
| Медиа hero | `city_hero_image` | есть, пусто → CSS-заглушка |
| Флаг проверки локальных данных | `city_data_verified` (true_false) | есть, `false` → оставить `false` (данных нет) |
| Переключатели 9 секций | `section_*` | есть, все `true` |
| Локальные списки и FAQ (8B) | 4 textarea + 6 полей FAQ | есть, пусто → блок 8B скрывается (N-04) |
| Тексты 6b (контент-зона) | `post_content` (Kadence Blocks) — **не ACF** | `post_content` пуст → наполнить |
| Общий FAQ (11 вопросов) | PHP-шаблон/массив (по ARCHITECTURE §4; поля нет) | реализуется в `template-tags.php` / `faq.php` |
| Текст блока 8A («Особенности Москвы») | **поля в ACF нет** | открытый вопрос (см. §11, §12) |
| Дата проверки (N-19) | поля/механизма нет | не выводится |
| Ставки | `kc_cities_data` (плагин) | не в ACF (решение) |
| SEO title/description | Rank Math | не в ACF (решение) |

**Вывод:** существующая ACF-схема покрывает данные города (основное, переключатели, локальные поля, H1) и **не требует дублирования полей**. Единственное «белое пятно» — текст блока 8A: места в текущей схеме для него нет (варианты решения — §11).

---

## 5. Инвентаризация Kadence Blocks

### 5.1. Установленные версии и состояние [Ф]

- `kadence-blocks` **3.9.4** (active); `kadence-blocks-pro` **2.9.3** (active); `kadence-pro` **1.3.1** (active, аддон к теме).
- `class_exists('Kadence_Blocks_Pro')` = `true`; `class_exists('Kadence_Blocks')` = `false` (класс с таким именем не зарегистрирован, при этом плагин активен и блоки доступны) — для проверок использовать факт активности плагина, а не имя класса.
- В контенте БД: **0** записей с `wp:kadence` — блоки Kadence нигде не используются [Ф].
- Контент страниц (8–12) — HTML + шорткоды, сохранённый в `post_content`.

### 5.2. Доступные блоки (по каталогам плагинов) [Ф]

**Kadence Blocks (free, `dist/blocks/`):** advancedbtn, advancedgallery, advancedheading, column (Column), rowlayout (Row Layout/Section), icon, iconlist, infobox, listitem, image, spacer, tabs, accordion, countdown, countup, progress-bar, show-more, table, tableofcontents, testimonial(s), lottie, vector, videopopup, posts, googlemaps, search, navigation, header, form/advanced-form, identity, singlebtn/single-icon.

**Kadence Blocks Pro (`dist/blocks/`):** query, postgrid, dynamichtml, dynamiclist, imageoverlay, modal, portfoliogrid, productcarousel, repeater, repeatertemplate, slide, slider, splitcontent, userinfo, videopopup.

> Примечание: отдельного блока «Advanced Text» в файлах 3.9.4 не обнаружено (в DESIGN_SYSTEM_SPEC/ARCHITECTURE он упоминается) — для текста использовать стандартные абзацы Gutenberg, **Advanced Heading** (heading), **Info Box**, **List Item** [Ф/?].

### 5.3. Правила использования (из ARCHITECTURE_SPEC §9) [Р]

1. Только **статические** блоки: никаких Query Loop, форм Kadence, AJAX-виджетов (для Simply Static).
2. CTA внутри блоков — только блок **Shortcode** с `[yk_cta_button text="…"]`.
3. Один H1 (в hero-секции шаблона); в блоках — только H2/H3.
4. Изображения — Image-блок или `.yk-media-placeholder` (CSS-заглушка); сейчас `city_hero_image` пуст.
5. Где используются: **контентная зона 6b** (`post_content` города) и (позже) главная/общие страницы. Функциональные секции (hero, калькулятор, форматы, …, FAQ, CTA) — PHP-шаблоны, не Kadence.

### 5.4. Что реализовано из дизайн-системы [Ф]

`assets/css/main.css` (этап 6.1) содержит:
- **Токены** `--yk-*`: шрифт (`--yk-font`: «Golos Text», Inter, системный стек), шкала размеров `--yk-fs-h1…h4/lead/body/sm/xs/eyebrow`, интерлиньяжи, цвета (`--yk-bg` #FDF7EC, `--yk-accent` #FFD84D, `--yk-ink`, `--yk-dark`, статусы success/info/warn/danger, disabled, focus), границы, тени, радиусы, контейнеры (`--yk-container` 1140px, `--yk-container-wide` 1240px, `--yk-measure` 68ch, `--yk-gutter`), ритм секций (`--yk-section-py`, `--yk-gap-*`, `--yk-pad-card`), сетка (`--yk-col` 260px), контролы (`--yk-btn-h`, `--yk-chip-h`, `--yk-field-h`), брейкпоинты (справочно).
- **Base**: `.yk-scope` (изоляция), box-sizing внутри, наследование шрифта контролов, `img/svg/video max-width`, `:focus-visible`, `.yk-visually-hidden`.
- **Layout**: `.yk-container`, `.yk-container--wide`, `.yk-section`, `.yk-grid`, `.yk-stack`.

**Не реализовано (только в документации):** компоненты — кнопки (`.yk-btn` и модификаторы), CTA-кнопки новой системы, карточки, бейджи/чипсы, информационные плашки, списки, таблицы, FAQ (`<details>`), поля форм, `.yk-media-placeholder`, тёмная плашка финального CTA. Демо всех компонентов есть в `design-preview/design-system-preview.html` (50 572 Б, автономный HTML, не подключён к сайту).

**Вывод по §5:** Kadence Blocks и Pro готовы; блоки в контенте ещё не применялись. Контентную зону 6b можно собирать стандартными статическими блоками (Row Layout + Column + Advanced Heading + Info Box/List Item + Shortcode для CTA). Дизайн-система в CSS — только токены/каркас; для прототипа потребуется добавить компоненты (перенос из `design-preview`, с согласования этапа 3).

---

## 6. Калькулятор

### 6.1. Состав и подключение [Ф]

- Плагин `kurier-calculator/kurier-calculator.php` (v1.0, ~100 КБ, один файл), класс `KurierCalculator` (singleton).
- Шорткод: **`[yandex_calc]`** → `KurierCalculator::render_shortcode($atts)`.
- Атрибут: **`city`** (default «Москва»; trim; пустое значение → «Москва»).
- Данные: опция **`kc_cities_data`** — **186 городов**; поля записи: `city`, `auto`, `velo`, `walk`, `ref`. Москва в данных присутствует.
- В БД `[yandex_calc` встречается в 4 записях (страницы + ревизии); на странице Москвы калькулятор выводится из `page-city.php` (`do_shortcode('[yandex_calc city="…"]')`, строка 70).
- Опции плагина: `kc_cta_link` — пустая (легаси, больше не читается в `get_cta_link()`); `kc_calc_url`, `kc_refferal_url` — в БД отсутствуют → используются дефолтные URL `lpc-ext.s3.yandex.net/.../calc.xlsx` и `refferal.xlsx`.

### 6.2. Вычисление и реферальная надбавка (текущее поведение) [Ф]

- В live-версии: `referralCount = 1` по умолчанию (строка 902), `#income` = база + реферальная надбавка (в экспортной версии — `b + rt`, стр. 1424–1425).
- Подпись результата: «**ваш доход в месяц:**» (стр. 808; в экспорте — стр. 1370).
- База: ставка выбранного формата (`auto`/`velo`/`walk`) × часы × дни × **4**.
- Блок реферального бонуса выводит `+ X ₽` (`.refferal-count` / `referralIncome`).
- **Экспорт:** `admin_post_kc_export` → `handle_export()` (nonce `kc_export`), формирует автономный `calculator.html` с тем же расчётом и `referralCount = 1`.
- CTA калькулятора: `get_cta_link()` → `function_exists('yk_get_affiliate_url') ? yk_get_affiliate_url() : ''`; при пустом URL кнопка `calc-btn calc-btn--disabled`, активная — `<a class="calc-btn" href="…" target="_blank" rel="nofollow sponsored noopener">`.
- В текущем HTML Москвы: `calc-btn--disabled` — 1, активных `calc-btn` — 0 (URL пуст).

### 6.3. Ограничения для прототипа (не менять) [Ф/Р]

1. **Плагин не редактируем.** Сохраняются три ранее внесённых патча (атрибут `city`, `initialCity`/`setCity`, `rel="nofollow sponsored noopener"`), данные 186 городов, формула, стили `#calc-yandex-eda`.
2. Встраивание — только шорткодом `[yandex_calc city="Москва"]` (в partial `calculator.php` или в блоке Shortcode).
3. **Предупреждение из черновика 1.2** («В текущей версии калькулятора итоговая сумма включает реферальную надбавку…») должно стоять в разметке **до** виджета; тект — из `MOSCOW_PAGE_DRAFT.md` (блок 2, строка 134). После виджета — краткая отсылка из «Как считается».
4. Не публиковать числовые ставки (N-13/D14); в формулах/тексте прототипа — без «₽/час».
5. Стили калькулятора изолированы (`#calc-yandex-eda` + локальные CSS-переменные) — не пересекаются с новыми `.yk-*`.
6. При пустом `yk_workle_url` CTA калькулятора неактивна — это штатное поведение, сохранять.

### 6.4. Что проверить отдельно (ЭТАП 4/6) [Р]

- Live и `calculator.html`: совпадение результата и подписи; `referralCount=1` по умолчанию.
- Переключение города/транспорта/слайдеров; работа в статическом экспорте (инлайн JS/JSON, без AJAX).
- Доступность/контрастность инлайнового виджета, мобильная вёрстка.
- После отдельной технической доработки (разделение дохода и надбавки) — обновить текст блока 2 и убрать предупреждение (см. [ПРОВЕРИТЬ] черновика).

---

## 7. CTA и партнёрская ссылка

### 7.1. Источник ссылки [Ф]

- Опция WordPress **`yk_workle_url`** — **пустая строка** (создана `yk_ensure_workle_url_option()` на `init` приоритет 5, autoload=no).
- Единственный резолвер: **`yk_get_affiliate_url()`** (inc/affiliate.php):
  - берёт `yk_workle_url`, проверяет `yk_is_valid_workle_url()` (непустая строка, `FILTER_VALIDATE_URL`, схема http/https, host);
  - применяет фильтр `yk_affiliate_url` (результат повторно валидируется);
  - иначе возвращает `''`. Fallback на `YK_AFFILIATE_LINK`, `kc_cta_link`, `YOUR_AFFILIATE_LINK` — **отсутствует** (это проверено по коду).
- `yk_is_affiliate_ready()` — `'' !== yk_get_affiliate_url()`.
- Настройки: `Настройки → Партнёрская программа` (`options-general.php?page=yk-affiliate-settings`), `register_setting('yk_affiliate_settings','yk_workle_url', sanitize_callback=yk_sanitize_workle_url)`. Валидация: некорректный URL не сохраняется (возвращается прошлое валидное значение + `settings_error`).

### 7.2. Шорткод `[yk_cta_button]` [Ф]

- Атрибуты (`shortcode_atts`): `text` (default «Устроиться курьером в Яндекс Еду»), `color` (default `primary`), `size` (default `large`).
- Разметка: `<div class="yk-cta-wrap yk-cta-{size}">… <div class="yk-cta-note">…</div></div>`.
- Если URL валиден: `<a href="…" class="yk-cta-btn yk-cta-{color}" target="_blank" rel="nofollow sponsored noopener" data-event="affiliate_click">…🚀 … →…</a>`.
- Если URL пуст/невалиден: `<span class="yk-cta-btn yk-cta-{color} yk-cta-btn--disabled" aria-disabled="true">…🚀 … →…</span>` — без `<a>`/`href`.
- **Важно (факт):** шорткод всегда выводит `.yk-cta-note` с текстом «**Регистрация онлайн, первый слот уже на этой неделе**» и иконку 🚀 (эмодзи). Текст не входит в утверждённые формулировки реестра; эмодзи не соответствует дизайн-системе (SVG). Требует решения на ЭТАПЕ 3 (текст) / ЭТАПЕ 4 (иконки) — **не менять без согласования** [Р].

### 7.3. Текущее состояние на странице Москвы [Ф]

- В HTML `/rabota-kurerom/moskva/`: 5 выводов `[yk_cta_button]` (hero, тарифы ×2, шаги, финальный) — **все неактивные** (`yk-cta-btn--disabled` = 5) и 1 неактивная CTA калькулятора (`calc-btn--disabled` = 1); активных `<a class="yk-cta-btn …">` — 0.
- Причина: `yk_workle_url` пуст. Это ожидаемое безопасное поведение; для проверки сценария перехода на этапе тестирования можно использовать фильтр `yk_affiliate_url` (в памяти, без записи в БД) [Р].

### 7.4. CTA в черновике Москвы ред. 1.2 (что должно быть) [Ф]

| Блок | CTA |
|---|---|
| Hero (1) | Нет регистрационной CTA; кнопки-якоря: «Рассчитать доход» → `#calc`; «Как стать курьером» → `#steps` (это не `[yk_cta_button]`, нужны обычные ссылки/кнопки) |
| Калькулятор (2) | Кнопка плагина внутри виджета + мобильный дубль `[yk_cta_button text="Оставить заявку"]` под виджетом |
| Как начать (6) | `[yk_cta_button text="Оставить заявку" size="large"]` |
| Контент-зона 6b | По ситуации — 0 или 1 мягкая CTA (`[yk_cta_button]`) |
| Финальный CTA (10) | `[yk_cta_button text="Оставить заявку" size="large"]` |

**Вывод по §7:** система ссылок централизована и готова; новых настроек/дублей не требуется. В прототипе CTA будут неактивны (URL пуст) — это корректно. Открытый вопрос — текст `.yk-cta-note` и эмодзи 🚀 (решить до/на этапе сборки).

---

## 8. SEO

### 8.1. Rank Math: состояние [Ф]

- Плагин `seo-by-rank-math` **1.0.285** активен.
- Опция `rank_math_modules` содержит активные модули: `link-counter`, `analytics`, `seo-analysis`, `sitemap`, `rich-snippet`, `acf`, `schema`, `local-seo`, `image-seo`, `404-monitor`, `redirections`, `links`, `role-manager`, `instant-indexing` и др.
- `rank_math_is_configured` — **опции нет**; `rank_math_registration_skip = 1` (мастер настройки не завершён, см. историю этапа 1).
- Опции: `rank-math-options-general` (47 ключей), `rank-math-options-titles` (116), `rank-math-options-sitemap` (18).

**Шаблоны для `yc_city` (заданы в `rank-math-options-titles`):**
- Title: `Работа курьером в Яндекс Еде — %title%: зарплата, устройство, требования`
- Description: `Как устроиться курьером в Яндекс Еде в городе %title%: ставки, требования, документы, пошаговая инструкция. Ежедневные выплаты, гибкий график, без опыта.`
- `pt_yc_city_sitemap = on`.

### 8.2. Фактический HTML страницы Москвы [Ф]

| Элемент | Факт |
|---|---|
| `<title>` | «Работа курьером в Яндекс Еде — Москва — заработок от 445 ₽/час: зарплата, устройство, требования» — формируется **фильтром темы** `yk_city_wp_title` (`pre_get_document_title`, 20), а не шаблоном Rank Math; «445 ₽/час» — из легаси-меты `yk_city_salary` (противоречит N-13) |
| `meta description` | = шаблон Rank Math (см. выше) — содержит «Ежедневные выплаты, гибкий график, без опыта» (в реестре: X04/X06 и оговорки; формулировка «без опыта» под запретом) |
| `canonical` | 1, `https://ya-kurier.local/rabota-kurerom/moskva/` |
| JSON-LD | **1** скрипт — `JobPosting` (функция темы `yk_output_job_posting_schema`): типы `JobPosting`, `Organization`, `Place`, `PostalAddress`, `PropertyValue`, `MonetaryAmount`, `QuantitativeValue`, `Country`, `ApplyAction`. Другой schema-разметки (Organization/WebPage/BreadcrumbList) в HTML не обнаружено |
| `robots.txt` | `User-agent: *` / `Disallow: /wp-admin/` / `Allow: /wp-admin/admin-ajax.php` / `Sitemap: https://ya-kurier.local/sitemap_index.xml` — **без** `Disallow: /` |
| `X-Robots-Tag` | **отсутствует** (локальный noindex не реализован) |
| `breadcrumbs` | `rank-math-options-general.breadcrumbs = "off"`; выводятся только ручные `yk_city_breadcrumbs()` (nav, без JSON-LD) |
| sitemap | `/sitemap_index.xml` → 200 |
| H1 (legacy) | `<h1 class="entry-title">` из `page-city.php` (`the_title`); hero в legacy — H2 |

### 8.3. Что придётся учитывать в прототипе (без изменений SEO на этом этапе) [Р]

1. В ЭТАПЕ 3 SEO-настройки **не менять**: прототип унаследует текущие хуки (title-фильтр, JobPosting) и текущие meta. Это нормально для прототипа; фиксируем как долг ЭТАПА 5.
2. При новом шаблоне (`hero` с H1) нужно **не выводить второй H1** из шапки записи (в legacy H1 = the_title): архитектура §11.1 требует один H1 в hero.
3. Пункты для ЭТАПА 5 (не сейчас): убрать/согласовать `yk_city_wp_title`; исправить/согласовать Description (убрать «ежедневные выплаты / гибкий график / без опыта»); удалить JobPosting (архитектура §11.2); включить локальный noindex по `wp_get_environment_type()` (X-Robots-Tag + `robots_txt`, §11.3); привести крошки к одному механизму; проверить canonical/OG/sitemap; исключить служебные архивы из sitemap.

**Вывод по §8:** Rank Math активен и базово настроен (sitemap, canonical, шаблоны), но фактический Title перекрывается темой, Description содержит непроверенные утверждения, JobPosting ещё выводится, локальная защита от индексации отсутствует — всё это задачи ЭТАПА 5, а не 3.

---

## 9. Статический экспорт

### 9.1. Факт [Ф]

- **Simply Static не установлен**: в `wp-content/plugins` его нет, класс `Simply_Static` отсутствует; экспорт не запускался, настройки не проверялись [?].
- Каталог `wp-content/mu-plugins` отсутствует.
- Архитектура (§13) предусматривает Simply Static + Netlify как будущие шаги (установка — отдельным согласованным этапом, предварительно — ЭТАП 6).

### 9.2. Что уже «дружественно» к статике [Ф]

- Весь контент рендерится на сервере (PHP-шаблоны + шорткоды) → в статику уходит готовый HTML.
- Калькулятор — инлайн CSS/JS внутри `#calc-yandex-eda`, без AJAX; данные 186 городов встроены в HTML (страница Москвы ~150 КБ HTML — стоит учитывать при оценке размера/скорости).
- Нет форм, поиска, комментариев, REST-виджетов на публичных страницах.
- Внутренние ссылки — обычные абсолютные URL текущего домена (`home_url()`); после экспорта потребуется заменять домен (см. ниже).
- FAQ в legacy — статичный HTML (`lc-spoiler`); в новом шаблоне — `<details>` (без JS).
- CTA при активном URL — обычная `<a href>`; при пустом — `<span>` (в статике останется неактивным).

### 9.3. Потенциальные моменты для проверки на этапе экспорта [Р/?]

| Тема | Что учесть |
|---|---|
| Домен | canonical, OG, sitemap, `robots.txt` сейчас содержат `https://ya-kurier.local` — при экспорте нужна замена на прод-домен (или экспорт с прод-конфигом). |
| `robots.txt` | Текущий файл содержит локальный Sitemap и не содержит `Disallow: /`; локальный noindex пока не реализован, поэтому «утечки» local-правил сейчас нет, но и защиты нет. После внедрения §11.3 — проверить, что `Disallow: /` не попал в экспорт. |
| Картинки / фоны | `city_hero_image` пуст → заглушки CSS; при появлении фото — проверить попадание файлов и `srcset` в экспорт. Фоновые изображения — из CSS (пока нет). |
| Внутренние ссылки/якоря | `#calc`, `#steps` — обычные id на секциях (в новом шаблоне добавить); проверить работу в статике. |
| Калькулятор | инлайн JS и JSON — переносятся; проверить работу `initialCity` и переключателей после экспорта; экспортный `calculator.html` (админ-экспорт плагина) — отдельный артефакт, не путать с экспортом сайта. |
| CTA | при активном `yk_workle_url` ссылка «застынет» в HTML; при пустом — неактивный `<span>`; после заполнения URL нужен повторный экспорт. |
| Kadence Blocks | появятся только после наполнения 6b; проверить, что CSS/JS Kadence Blocks попадают в артефакт (block CSS может инлайниться/генерироваться — проверить фактически). |
| Rank Math | `redirections`, `404-monitor` в статике не работают — нужен `_redirects` на Netlify (при необходимости); sitemap/robots — включить в экспорт или отдавать статикой. |
| Legacy | `conversion.css`/`calculator.js` подключаются глобально: при экспорте попадут все; после замены шаблонов — решить судьбу legacy (не в ЭТАПЕ 3). |

**Вывод по §9:** экспорт сейчас не проверяем (плагина нет); архитектурно страница к нему готова — серверный HTML, инлайн-калькулятор, `<details>` для FAQ, CTA как обычная ссылка. Главные задачи этапа экспорта: замена домена, robots/sitemap, проверка Kadence Blocks и калькулятора в статике.

---

## 10. Таблица реализации блоков Москвы

Основа состава — `MOSCOW_PAGE_DRAFT.md` ред. 1.2. Порядок вывода — фиксированный (ARCHITECTURE §6.1): hero → calculator → formats → how_work → conditions → steps → content_zone → audience → local (8A/8B) → faq → final_cta.

| Блок | Что должно быть на странице | Инструмент | Что уже готово | Что отсутствует | Зависимости |
|---|---|---|---|---|---|
| 0. Шапка и крошки | Меню; крошки «Главная / … / Москва» | Kadence header (тема) + `yk_city_breadcrumbs()` (PHP, functions.php) | Шапка/меню (Kadence; меню 10, локации primary/mobile); функция крошек | Единый механизм крошек (BreadcrumbList) — ЭТАП 5 | ЭТАП 5 (SEO) |
| 1. Hero | Eyebrow, H1, лид, 4 чипа, кнопки-якоря `#calc`/`#steps`, медиа-заглушка | PHP-partial `template-parts/city/hero.php` + ACF (`h1_title`, `city_name_prepositional`, `city_intro`, `city_hero_image`) + CSS (`--yk-*`, `.yk-scope`) | ACF-поля (пустые); токены CSS; файл-заглушка hero.php | Реализация partial; значения ACF Москвы; компоненты CSS (кнопки, чипы, заглушка); id `#calc`/`#steps` на секциях | заполнение ACF (шаг 3.1-A) |
| 2. Калькулятор | Предупреждение до виджета; `[yandex_calc city="Москва"]`; «Как считается»; «Что не входит в расчёт»; «От чего зависит расчёт»; источник ставок; дисклеймер; CTA плагина + мобильный дубль `[yk_cta_button text="Оставить заявку"]` | PHP-partial `calculator.php` + плагин `[yandex_calc]` + ACF `section_calculator` + `[yk_cta_button]` | Плагин и данные 186; атрибут `city`; shortcode CTA; переключатель (true) | Реализация partial; позиция предупреждения в разметке; id `#calc`; тексты блока 2 из черновика в шаблоне | черновик 1.2 (блок 2); проверка калькулятора — ЭТАП 4/6 |
| 3. Форматы доставки | 3 карточки, «что нужно», «ограничения», скидки, ссылка `#calc` | PHP-partial `formats.php` (тексты черновика) + ACF `section_formats` | Переключатель; тексты черновика; ставки — в данных калькулятора (не выводятся) | Реализация partial; компоненты карточек CSS | — |
| 4. Как устроена работа | 4 шага + подпись; определение слота | PHP-partial `how-work.php` + `section_how_work` | Переключатель; текст черновика | Реализация partial; CSS (шаги) | — |
| 5. Условия и требования | H3-панели: Кто может, Документы, График и совмещение, Выплаты, Экипировка; Callout «Перед стартом» | PHP-partial `conditions.php` + `section_conditions` | Переключатель; тексты черновика | Реализация partial; CSS (панели/списки) | фактчек N-01/N-02 и др. — не блокирует вёрстку осторожных текстов |
| 6. Как начать | 4 шага, callout, CTA `[yk_cta_button text="Оставить заявку" size="large"]` | PHP-partial `steps.php` + shortcode CTA + `section_steps` | Переключатель; shortcode; текст черновика | Реализация partial; id `#steps`; CTA неактивна (URL пуст) | `yk_workle_url` (не блокирует: кнопка безопасно неактивна) |
| 6b. Контент-зона | «Самозанятость, служба или парк», «Стабильный доход», «Слоты новичка», «Как проверить расчёт», объединённый чек-лист | `post_content` (Gutenberg/Kadence Blocks) + `template-parts/city/content-zone.php` (`the_content()`) + блок Shortcode для CTA | Kadence Blocks/Pro активны | Создать `content-zone.php`; наполнить `post_content` Москвы статическими блоками Kadence; вывод в фиксированном порядке | ЭТАП 3; правила ARCHITECTURE §9 |
| 7. Кому подойдёт | H3 «Подработка для студентов…», H3 «Другие ситуации»; 5 сценариев; блок «Скорее не подойдёт» | PHP-partial `audience.php` + `section_audience` | Переключатель; текст черновика | Реализация partial; CSS (карточки/списки) | — |
| 8A. Особенности Москвы | H2 + H3-подразделы: КИС «АРТ», внешний вид, вело/СИМ, авто, кто проверяет, курьерский центр (с атрибуцией) | PHP-partial (`local.php` или новый) + хранилище текста — **не решено** (в ACF-схеме поля нет) | Переключатель `section_local` (true); тексты черновика | Частиал; источник хранения текста 8A; решение: новое ACF-поле или иное место | открытый вопрос (§11) |
| 8B. Локальные поля | `city_features`, `popular_areas`, `transport_features`, `local_examples`, 3 локальных FAQ | PHP-partial `local.php` + ACF `group_yk_city_local` (10 полей) + `section_local` | Поля существуют (пусты); переключатель | Частиал; парсер строк; данные | N-04 — данных нет, секция скрыта |
| 9. FAQ | H2 «Частые вопросы», 11 Q&A (H3 / `<details>`) | PHP-partial `faq.php` + общий массив в `template-tags.php` + ACF `local_faq_*` + `section_faq` | Переключатель; локальные поля (пустые); вопросы/ответы в черновике | Частиал; общий массив FAQ; разметка `<details>/<summary>`; CSS | ЭТАП 4 (функц. проверка) + фактчек |
| 10. Финальный CTA | H2, текст, `[yk_cta_button text="Оставить заявку" size="large"]`, дисклеймер | PHP-partial `final-cta.php` + shortcode + `section_final_cta` | Переключатель; shortcode; текст черновика | Частиал; тёмная плашка (CSS); CTA неактивна (URL пуст) | `yk_workle_url` |
| 11. Футер | Навигация, «О проекте», политика, партнёрская оговорка, контакты | Kadence footer (тема) + настройки Kadence; политика — страница 3 | Страница политики (3); тема Kadence | Фактическое наполнение футера не проверялось [?]; контакты — N-18 | N-18; вне ЭТАПА 3 (глобально) |

**Пояснения к таблице:**
- 14 строк — блоки 0–11 (включая 6b и разделение 8A/8B).
- «PHP-partial» = файл в `template-parts/city/` (сейчас заглушка; `content-zone.php` отсутствует).
- «Тексты черновика» для секций 3, 4, 5, 6, 7, 10 — общие/редакционные тексты из `MOSCOW_PAGE_DRAFT.md` ред. 1.2; при реализации они размещаются в PHP-шаблонах (как и предусмотрено ARCHITECTURE §6.3: PHP-шаблоны отвечают за структуру/вывод). Переменные данные (H1, лид, фото, переключатели, локальные поля) — ACF.
- Ставки форматов в текстах не выводятся (N-13); при необходимости — данные калькулятора без публикации чисел.
- CTA-элементы: см. §7; при пустом `yk_workle_url` — неактивные `<span>`.

---

## 11. Открытые вопросы и ограничения

| Ограничение / вопрос | Что блокирует в ЭТАПЕ 3 | Статус / как учитывать |
|---|---|---|
| **N-01** — нормативные тексты (приказ, Регламент, ст. 15.5 КоАП) не открыты | Не блокирует прототип: тексты 6 и 8A уже в осторожной формулировке; юридическая квалификация убрана (C-03) | Не публиковать «по закону»; финальная выверка — позже (N-01) |
| **N-02** — медкнижка 18+ | Не блокирует (осторожная формулировка в блоке 5/FAQ-14) | Фактчек — отдельно |
| **N-03** — требование об опыте | Не блокирует (осторожная формулировка) | Фактчек — отдельно |
| **N-04** — нет подтверждённых локальных данных | **Блокирует блок 8B** (поля пусты → секция будет скрыта); остальное — нет | 8B не заполнять; `section_local` true, но вывод по наличию данных |
| **N-05…N-12, N-14…N-17** — прочие пробелы | Не блокируют прототип (тексты осторожные, даты/цифры не публикуются) | Не закрывать догадками |
| **N-13 / D14** — единицы и статус ставок не подтверждены | Блокирует публикацию числовых ставок (в тексте их и нет); калькулятор при этом работает как есть | Не выводить «₽/час»; предупреждение о надбавке — обязательно |
| **N-18** — контакты/реквизиты владельца | Блокирует футер/«О проекте» (вне ЭТАПА 3) | Запросить у владельца |
| **N-19** — механизм даты проверки | Не блокирует (дата на странице не выводится) | Отдельное решение |
| **`yk_workle_url` пуст** | Не блокирует: все CTA корректно неактивны (5 CTA-баннеров + CTA калькулятора) | Проверку перехода делать с фильтром `yk_affiliate_url` (в памяти) |
| **Калькулятор: итог включает реферальную надбавку** (`referralCount=1`, подпись «доход в месяц») | Не блокирует: в черновике 1.2 предупреждение стоит до виджета | Не менять плагин; предупреждение обязательно сохранить в разметке |
| **Текст 8A («Особенности Москвы»)** — в ACF-схеме поля нет | **Блокирует только сборку 8A** | Варианты: (а) новое ACF-поле (например, `city_local_requirements`, textarea) в `group_yk_city_local`; (б) размещение 8A в `post_content` (ломает порядок: content_zone — #7, а 8A — #9); (в) временно — PHP-константа в partial (не редактируется в WP). Рекомендация: (а), с согласованием изменения ACF-схемы |
| **`template-parts/city/content-zone.php` отсутствует** | Часть работы ЭТАПА 3 | Создать при сборке |
| **Компоненты CSS не реализованы** (только токены/base/layout) | Часть работы ЭТАПА 3 | Перенести нужные компоненты из `design-preview`/DESIGN_SYSTEM_SPEC в `main.css` (по согласованию) |
| **Simply Static не установлен** | Не блокирует ЭТАП 3 | ЭТАП 6 (установка — отдельным согласованием) |
| **SEO-долг** (title-фильтр, Description, JobPosting, noindex, крошки) | Не блокирует ЭТАП 3 | ЭТАП 5 |
| **Legacy-шаблон с повреждённым текстом и легаси-контентом** | Не блокирует (заменяется новым шаблоном) | Не удалять до готовности нового шаблона |
| **`.yk-cta-note` и эмодзи 🚀 в `[yk_cta_button]`** | Не блокирует, но требует решения | Текст: «Регистрация онлайн, первый слот уже на этой неделе» — вне реестра; иконка — не по дизайн-системе (SVG) → ЭТАП 3/4, по согласованию |

**Ничего из перечисленного не требует «догадок»:** спорные вопросы либо отложены (фактчек/SEO/экспорт), либо требуют явного решения владельца (см. §14).

---

## 12. Предлагаемая последовательность сборки (ЭТАП 3)

> Каждый шаг — небольшой, проверяемый, с откатом. Реализация не начата; шаги — предложение.

### Шаг 1. Заполнить ACF-данные Москвы
1. **Что:** в админке города Москва (ID 13) заполнить `city_name_prepositional` = «Москве»; `city_intro` = лид из черновика (блок 1); `h1_title` = «Работа курьером в Яндекс Еде в Москве» (либо принять формулу шаблона — см. §14); `city_hero_image` не заполнять; `city_data_verified` = false; переключатели оставить `true`.
2. **Файлы/настройки:** только данные в БД через админку WP (без правки файлов).
3. **Компоненты:** существующая ACF-схема (4 группы / 24 поля).
4. **Проверка:** `get_fields(13)` возвращает значения; страница 200.
5. **Зависимости:** нет.

### Шаг 2. Каркас вывода секций и «тонкий» single
1. **Что:** реализовать `inc/sections.php` (реестр/фиксированный порядок/проверка `section_*` через ACF-безопасный helper), `inc/template-tags.php` (`yk_city_field()`, `yk_city_prepositional()`, `yk_parse_lines()`, общий FAQ-массив), переписать `single-yc_city.php`: `get_header()` → крошки → `yk_render_city_sections($post)` → `get_footer()`; подключить модули в `functions.php` (`require_once`).
2. **Файлы:** `single-yc_city.php`, `inc/sections.php`, `inc/template-tags.php`, `functions.php`.
3. **Компоненты:** ACF (`get_field` c `function_exists`), `get_template_part()`, `locale`/`ABSPATH` guard.
4. **Проверка:** `/rabota-kurerom/moskva/` — 200; порядок секций по §6.1; **все 20 городов** — 200 (при пустых ACF — fallback на `post_title`); PHP error.log без новых ошибок.
5. **Зависимости:** шаг 1 (для данных Москвы); шаг можно начинать и до заполнения — с fallback.

### Шаг 3. Секции 1, 3, 4, 5, 6, 7, 10 (PHP-partials по черновику 1.2)
1. **Что:** реализовать `hero.php`, `formats.php`, `how-work.php`, `conditions.php`, `steps.php` (id `#steps`), `audience.php`, `final-cta.php`; тексты — из `MOSCOW_PAGE_DRAFT.md` ред. 1.2; вывести заголовок записи Kadence в single не выводить (один H1 — в hero).
2. **Файлы:** `template-parts/city/*.php` (7 файлов); при необходимости — классы-обёртки `.yk-scope`, `.yk-container`, `.yk-section`.
3. **Компоненты:** ACF (hero), `[yk_cta_button]`, токены/лейаут `main.css`.
4. **Проверка:** в HTML — один `<h1>`, секции на месте, порядок; CTA неактивна (URL пуст); нет дублей текста.
5. **Зависимости:** шаг 2.

### Шаг 4. Секция калькулятора (блок 2)
1. **Что:** `calculator.php`: предупреждение (текст из черновика 1.2, строка «Предупреждение (перед калькулятором…)») **до** `[yandex_calc city="Москва"]`; ниже — «Как считается» (2 абзаца), «Что не входит в расчёт» (5 пунктов), «От чего зависит расчёт», источник ставок, дисклеймер, CTA `[yk_cta_button text="Оставить заявку"]` (мобильный дубль); добавить `id="calc"`.
2. **Файлы:** `template-parts/city/calculator.php`.
3. **Компоненты:** `[yandex_calc]` (плагин), `[yk_cta_button]`, ACF `section_calculator`.
4. **Проверка:** предупреждение в HTML стоит до виджета; виджет рисуется; CTA калькулятора и `yk_cta_button` неактивны (URL пуст); нет вывода «₽/час» в тексте.
5. **Зависимости:** шаг 2; черновик 1.2 (блок 2). Плагин не изменять.

### Шаг 5. FAQ (блок 9)
1. **Что:** `faq.php` — общий массив 11 вопросов (в `template-tags.php`) + локальные пары ACF (если появятся); разметка `<details>/<summary>`; материал — из черновика 1.2.
2. **Файлы:** `template-parts/city/faq.php`, `inc/template-tags.php`.
3. **Компоненты:** ACF `local_faq_*`, `section_faq`.
4. **Проверка:** 11 вопросов; дублей нет; HTML без ошибок.
5. **Зависимости:** шаг 2.

### Шаг 6. Контент-зона 6b (Kadence Blocks)
1. **Что:** создать `template-parts/city/content-zone.php` (`the_content()` в `<section class="yk-section">…`), включить в реестр после `steps` и до `audience` (выводить, если `post_content` не пуст); наполнить `post_content` Москвы блоками Kadence (Row Layout/Column, Advanced Heading, Info Box/List Item; CTA — блок Shortcode с `[yk_cta_button]`) по тексту блока 6b черновика 1.2.
2. **Файлы:** новый `template-parts/city/content-zone.php`, `inc/sections.php` (если нужна отдельная проверка «не пуст»); контент — в БД (редактор блоков).
3. **Компоненты:** Kadence Blocks/Pro (статические блоки), `the_content()`, блок Shortcode.
4. **Проверка:** блоки в HTML, только статические (нет Query Loop/форм); нет H1 в контенте; позиция после «Как начать» и до «Кому подойдёт».
5. **Зависимости:** шаг 2; активные Kadence Blocks (есть).

### Шаг 7. Блок 8 (8A/8B)
1. **Что:** принять решение по хранению 8A (§11, §14); реализовать `local.php`: вывод 8A (если решено — из нового ACF-поля или иного источника) + 8B (списки `city_features` и др.; локальные FAQ — при наличии); при пустых данных 8B не выводить (секция `section_local` действует только при наличии данных для вывода).
2. **Файлы:** `template-parts/city/local.php`; при варианте (а) — `inc/acf-schema.php` (новое поле, с согласования).
3. **Компоненты:** ACF `group_yk_city_local`, `yk_parse_lines()`.
4. **Проверка:** сейчас 8B пуст → не выводится; 8A выводится (если подключён) с H3-подразделами; `section_local` можно выключить.
5. **Зависимости:** решение владельца (см. §14); N-04.

### Шаг 8. CSS-компоненты прототипа
1. **Что:** перенести из `design-preview`/DESIGN_SYSTEM_SPEC нужные компоненты в `main.css` (кнопки, чипы, карточки, панели, `<details>`-FAQ, `.yk-media-placeholder`, тёмная плашка, шаги) с префиксом `yk-`; обернуть секции `.yk-scope`.
2. **Файлы:** `assets/css/main.css` (и, при необходимости, подключение в `inc/assets.php` — без новых файлов, если не согласовано иное).
3. **Компоненты:** токены/лейаут из 6.1, HTML-разметка из `design-preview`.
4. **Проверка:** визуально desktop/mobile; калькулятор `#calc-yandex-eda` не затронут; нет `!important`; классы только `yk-*`.
5. **Зависимости:** шаги 3–7 (разметка).

### Шаг 9. Приёмочная проверка прототипа (в объёме ЭТАПА 3)
1. **Что:** чек-лист: 200; один H1; порядок 11 секций; якоря `#calc`/`#steps` работают; предупреждение до виджета; CTA неактивны (URL пуст); FAQ; отсутствие PHP-ошибок; 20 городов по-прежнему 200; при пустых ACF города не ломаются.
2. **Файлы:** без изменений (только проверка/отчёт).
3. **Компоненты:** все выше.
4. **Проверка:** фиксация результатов в отчёте этапа.
5. **Зависимости:** шаги 1–8.

---

## 13. Что не входит в текущий этап

**Не делать в ЭТАПЕ 3 (по ROADMAP и разделению этапов):**

| Этап | Что относится к нему |
|---|---|
| **ЭТАП 4 «Функциональность»** | Переключение способов доставки (в калькуляторе — уже есть, не менять), якорная навигация (плавный скролл), интерактив FAQ/аккордеонов, адаптивное поведение, функциональная проверка CTA и калькулятора, JS `analytics`/`calculator-enhance` |
| **ЭТАП 5 «SEO»** | Убрать/согласовать `yk_city_wp_title`; исправить Description (убрать «ежедневные выплаты / гибкий график / без опыта»); убрать JobPosting; включить локальный noindex (`X-Robots-Tag` + robots по env); крошки/BreadcrumbList; canonical/OG/sitemap; перелинковка; проверка исходного HTML |
| **ЭТАП 6 «Тестирование»** | Визуальное и мобильное тестирование, ссылки, ACF, Rank Math, калькулятор, скорость, доступность, статический экспорт; **установка Simply Static** (сейчас отсутствует) |
| **ЭТАП 7–8** | 2–3 альтернативные композиции; масштабирование на 186 городов |
| **Вне этапов** | Фактчек N-01…N-19; техническая доработка калькулятора (разделение дохода и надбавки, `referralCount=0`, подпись «4 недели»); заполнение `yk_workle_url`; механизм даты (N-19); контакты (N-18); удаление legacy (только после готовности нового шаблона и согласования) |

---

## 14. Итоговый статус готовности к прототипированию

### 14.1. Что уже есть под прототип

- CPT `yc_city` + ЧПУ `/rabota-kurerom/`, 20 городов, архив, меню, тема Kadence + дочерняя.
- ACF-схема (4 группы / 24 поля) — покрывает данные города (кроме текста 8A).
- Калькулятор (плагин, 186 городов, `[yandex_calc city="…"]`) и CTA-механизм (`yk_workle_url` + `[yk_cta_button]`, безопасное неактивное состояние).
- Kadence Blocks/Pro — активны и готовы к контент-зоне 6b.
- Дизайн-токены и каркас (`main.css`), демо компонентов (`design-preview`).
- Черновик страницы Москвы ред. 1.2 — источник текстов.

### 14.2. Чего не хватает для сборки

- Значений ACF Москвы; реализации `sections.php`/`template-tags.php`/partials (10 + `content-zone.php`); контента в `post_content`; CSS-компонентов; id-якорей.
- Решения по хранению текста 8A.
- Для последующих этапов: SEO-долг (title/description/JobPosting/noindex/крошки), Simply Static (не установлен), фактчек.

### 14.3. Вердикт

**К прототипированию — условно готов (технически — да).** Фундамент (CPT, ACF, калькулятор, CTA, Kadence, тема) проверен и работоспособен; сам прототип ещё не собран и состоит из шагов §12. Критических блокеров для старта нет, кроме одного решения: **где хранить текст блока 8A** (вариант с новым ACF-полем — рекомендация).

### 14.4. Решения, которые нужно получить перед стартом (или до соответствующего шага)

1. **8A:** где хранить текст «Особенности Москвы» — новое ACF-поле (рекомендуется), `post_content`/Kadence (конфликт порядка) или временная PHP-константа.
2. **H1 hero:** использовать `h1_title` («Работа курьером в Яндекс Еде в Москве») или формулу «Работа курьером в {предложный}» (тогда H1 = «Работа курьером в Москве»), либо поправить формулу в шаблоне.
3. **CSS:** подтвердить перенос компонентов из `design-preview` в `main.css` (без новых файлов) на этапе 3.
4. **`.yk-cta-note` / 🚀:** убирать/заменять текст «Регистрация онлайн, первый слот уже на этой неделе» и эмодзи (не из реестра/дизайн-системы) — или оставить до ЭТАПА 4.
5. **SEO-долг:** подтвердить, что в ЭТАПЕ 3 title-фильтр, Description, JobPosting и noindex не трогаем (переносим на ЭТАП 5).

### 14.5. Что можно начинать сразу после согласования

Шаги 1–6 (§12) не зависят от нерешённых вопросов, кроме H1/8A-нюансов; шаг 7 (8A/8B) — после решения по 8A; шаг 8 — после разметки.

---

**Статус:** техническая инвентаризация и карта сборки подготовлены (ред. 1.0). Реализация не начиналась; файлы проекта не изменялись.
