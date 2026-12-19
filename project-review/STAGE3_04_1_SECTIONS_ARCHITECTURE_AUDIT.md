# STAGE3_04_1_SECTIONS_ARCHITECTURE_AUDIT.md — аудит архитектуры секций страницы города

**Этап:** 3-04.1 — технический аудит существующей архитектуры секций и план их реализации.
**Дата:** 17.12.2026.
**Режим:** только чтение проекта + создание этого документа. Код, ACF-схема, ACF-значения, БД, шаблоны, CSS/JS, настройки WordPress, плагины, калькулятор, CTA, SEO и существующие документы **не изменялись**.

Основано на фактической проверке проекта (файлы темы, БД через WP API, HTTP-рендер), а не на предположениях.

Обозначения статусов: **готов** / **частично готов** / **заглушка** / **отсутствует**.

---

## 1. Текущее состояние шаблона

### 1.1. Цепочка формирования страницы города

1. Иерархия шаблонов WordPress выбирает `single-yc_city.php` (252 Б):
   ```php
   if ( ! defined( 'ABSPATH' ) ) exit;
   require get_stylesheet_directory() . '/page-templates/page-city.php';
   ```
2. `page-templates/page-city.php` (16 711 Б, 252 строки) — фактический рендер:
   - `get_header()` (стр. 9) → шапка/меню Kadence;
   - `<main class="site-main" id="primary"><article class="post-{ID} yc-city-page post_class()">` (стр. 11–12);
   - `get_footer()` (стр. 252).
3. Заголовок записи Kadence не выводится (шаблон не вызывает его функции) → H1 ровно один (стр. 21).
4. У всех 20 городов `_wp_page_template = page-city.php` (20/20), но при запросе `/rabota-kurerom/{slug}/` срабатывает `single-yc_city.php` (выше в иерархии), подключающий тот же файл.
5. `template-parts/city/*.php` **не подключаются** (см. §3). `inc/sections.php` не подключён: в `functions.php` (стр. 32–36) подключены только `post-types.php`, `assets.php`, `acf-schema.php`, `affiliate.php`, `template-tags.php`.

### 1.2. Порядок вывода в `page-city.php` (факт)

| № | Элемент | Строки | Источник | Примечание |
|---|---|---|---|---|
| 1 | Хлебные крошки | 14–18 | `yk_city_breadcrumbs()` (`functions.php` 191–203) | `.yk-breadcrumbs`; без BreadcrumbList (ЭТАП 5) |
| 2 | Шапка записи | 20–28 | inline | `<h1 class="entry-title">` = `yk_city_get_h1()` (стр. 21); подзаголовок из legacy meta `yk_city_subtitle` (стр. 23) |
| 3 | Hero | 31–64 | inline | `.yc-hero`: `<h2 class="yc-hero-heading">` (34–36), лид с legacy `yk_city_salary` (40–43), 1 CTA `[yk_cta_button]` (47), 4 чипа `.yk-trigger` (49–54), `.yc-hero-image` (`the_post_thumbnail`, не задано) |
| 4 | Калькулятор | 67–72 | шорткод плагина `[yandex_calc city="{название}"]` (70) | `.yc-calc-section`; нет `id="calc"` |
| 5 | Тарифы | 75–99 | inline | `.yc-tariffs`, 2 карточки; `yk_city_stable_rate` (fallback `'от 280'`, стр. 83) и жёстко вписанное «до 8500 ₽/день» (92); 2 CTA |
| 6 | Требования | 102–144 | inline | `.yc-requirements`, 4 карточки (тексты жёстко в шаблоне) |
| 7 | Шаги | 147–171 | inline | `.yc-steps`, 3 шага + CTA (168); нет `id="steps"` |
| 8 | FAQ | 173–211 | inline | `.yc-faq`, разметка `.lc-spoiler*` (5 вопросов); CSS/JS для `.lc-spoiler` нет (§4); текст с повреждёнными первыми символами (стр. 175, 180–182) |
| 9 | Перелинковка | 214–226 | inline | `.yc-related`, 6 ссылок (тексты также с повреждёнными первыми символами, 218–223) |
| 10 | Финальный CTA | 229–238 | inline | `.yc-final-box`: H2, текст, CTA (234), дисклеймер (235) |
| 11 | `the_content()` | 240–246 | WordPress | `post_content` пуст у всех 20 городов (0/20) → ничего не выводится |
| 12 | Подвал | 252 | `get_footer()` | глобальный (Kadence) |

### 1.3. Фактические маркеры HTML Москвы (17.12.2026)

- `<h1>` — 1, `<h2>` — 8, `<h3>` — 9.
- `.yk-cta-btn--disabled` — **5** (hero, 2 тарифа, шаги, финальный CTA); активных CTA-ссылок нет (`yk_workle_url` пуст).
- CTA калькулятора: 1 неактивный `<span class="calc-btn calc-btn--disabled">`; активного `<a class="calc-btn">` нет.
- `id="calc"` — 0, `id="steps"` — 0 (якорей для hero-кнопок пока нет).
- `.lc-spoiler` — 22 вхождения (разметка FAQ без стилей и скрипта).

### 1.4. Ключевые наблюдения

1. Шаблон — legacy: секции не соответствуют 11 блокам черновика 1.2 (нет форматов доставки, «как устроена работа», «кому подойдёт», локального блока, контент-зоны 6b, FAQ черновика).
2. Данные — из legacy post meta (`yk_city_salary`, `yk_city_stable_rate`, `yk_city_subtitle`), а не из ACF; ACF-поля (кроме H1-хелпера) шаблон не читает.
3. В тексте выводятся числовые ставки «₽/час» и «до 8500 ₽/день» — противоречит N-13 (числа `calc.xlsx` в публичный текст не выносить).
4. Часть текстов повреждена (потеряны первые буквы); новый шаблон заменит их текстами черновика 1.2.
5. `yk_city_salary` также используется в фильтре `<title>` (`functions.php` 179–181) — вне этапа (SEO, ЭТАП 5).

---

## 2. Инвентаризация ACF

Фактическая схема — `inc/acf-schema.php` (4 группы, **25 полей**; после этапа 3-01 добавлено `city_local_requirements`, поэтому цифра «24 поля» в `PROTOTYPE_IMPLEMENTATION_MAP.md` устарела).

Проверено фактически через `get_fields(13)`:
- возвращается 25 ключей;
- **непустое только `city_local_requirements`** (Москва, HTML блока 8A);
- все 9 переключателей = `true`; `city_hero_image = false`, `city_data_verified = false`;
- остальные строковые поля пустые. По всем 20 городам: `city_local_requirements` заполнено только у ID 13; остальные поля пусты у всех.

### 2.1. Все поля города

| Поле (`name`) | Группа | Тип | Назначение | Используется сейчас | Где должно выводиться |
|---|---|---|---|---|---|
| `h1_title` | SEO (`group_yk_city_seo`) | text | Пользовательский H1 (приоритет 1) | **да** — `inc/template-tags.php:40` | H1 в hero |
| `city_name_prepositional` | Основное (`group_yk_city_main`) | text | Предложный падеж («Москве») | **да** — `inc/template-tags.php:48` | H1 (приоритет 2), фразы вида «в …» |
| `city_intro` | Основное | textarea | Краткое вступление для hero | нет | лид hero (пусто → текст шаблона) |
| `city_hero_image` | Основное | image (return `array`) | Изображение hero | нет | media в hero (пусто → CSS-заглушка) |
| `city_data_verified` | Основное | true_false | Флаг проверки локальных данных | нет | не выводить без решения N-19 |
| `section_calculator` | Переключатели (`group_yk_city_sections`) | true_false (default 1) | Показывать калькулятор | нет | условие вывода `calculator.php` |
| `section_formats` | Переключатели | true_false | Форматы доставки | нет | `formats.php` |
| `section_how_work` | Переключатели | true_false | Как устроена работа | нет | `how-work.php` |
| `section_conditions` | Переключатели | true_false | Условия и требования | нет | `conditions.php` |
| `section_steps` | Переключатели | true_false | Как начать | нет | `steps.php` |
| `section_audience` | Переключатели | true_false | Кому подойдёт | нет | `audience.php` |
| `section_local` | Переключатели | true_false | Локальная информация (8A/8B) | нет | `local.php` (+ проверка наличия данных) |
| `section_faq` | Переключатели | true_false | FAQ | нет | `faq.php` |
| `section_final_cta` | Переключатели | true_false | Финальный CTA | нет | `final-cta.php` |
| `city_local_requirements` | Локальная (`group_yk_city_local`) | wysiwyg | HTML блока 8A | нет (заполнено у Москвы) | `local.php` (8A), `wp_kses_post` |
| `city_features` | Локальная | textarea (по строкам) | Особенности города (8B) | нет (пусто) | `local.php` (8B) |
| `popular_areas` | Локальная | textarea | Популярные районы (8B) | нет (пусто) | `local.php` (8B) |
| `transport_features` | Локальная | textarea | Особенности транспорта (8B) | нет (пусто) | `local.php` (8B) |
| `local_examples` | Локальная | textarea | Местные примеры (8B) | нет (пусто) | `local.php` (8B) |
| `local_faq_question_1..3`, `local_faq_answer_1..3` (6 полей) | Локальная | text / textarea | Локальный FAQ (3 пары) | нет (пусто) | `faq.php` (дополняют общий FAQ) |

**Итого:** 1 (SEO) + 4 (Основное) + 9 (Переключатели) + 11 (Локальная) = 25 полей. Отдельного ACF-поля подзаголовка нет — сейчас используется legacy meta `yk_city_subtitle`.

### 2.2. Не-ACF данные, которые сейчас читает шаблон

| Источник | Где | Заполнено | Комментарий |
|---|---|---|---|
| `yk_city_salary` (post meta) | `page-city.php:40`, `functions.php:179` | 20/20 (Москва — `445`) | В новом шаблоне **не использовать** (N-13) |
| `yk_city_stable_rate` | `page-city.php:83` | 20/20 (Москва — `от 445`) | Legacy; в новом шаблоне не использовать |
| `yk_city_subtitle` | `page-city.php:23` | 20/20 | Legacy; в новом шаблоне не использовать |

Данные калькулятора (`kc_cities_data`, 186 городов) шаблон напрямую не читает — только через `[yandex_calc city="…"]`; дублировать их в ACF не требуется.


---

## 3. Инвентаризация PHP-файлов и заглушек

| Файл | Размер | Статус | Фактическое содержание / назначение |
|---|---|---|---|
| `functions.php` | 13 068 Б | **частично готов** (легаси-ядро этапа 0) | подключает 5 модулей `inc/` (стр. 32–36); legacy: `[yk_city_calculator]` (46–110, не используется), JobPosting JSON-LD (116–169, дублирует SEO-задачу — в этапе 5 убрать/согласовать), `yk_city_wp_title` (175–185), `yk_city_breadcrumbs` (191–203), автосоздание страниц (209–288), `require includes/content-pages.php` (290) |
| `inc/sections.php` | 446 Б | **заглушка** | только `ABSPATH`-guard и комментарий; не подключён |
| `inc/template-tags.php` | 2 287 Б | **частично готов** | реализована только `yk_city_get_h1()` (18–66); заявленные в PHPDoc хелперы (парсер строк, FAQ, поля) отсутствуют |
| `inc/post-types.php` | 3 476 Б | **готов** | CPT `yc_city` (slug `rabota-kurerom`) + таксономия `yc_region` |
| `inc/assets.php` | 1 359 Б | **готов** | подключает `conversion.css` (`yk-conversion-css`), `main.css` (`yk-main-css`), `calculator.js`, `main.js` (footer) |
| `inc/acf-schema.php` | 23 389 Б | **готов** | 4 группы / 25 полей, хук `acf/init` |
| `inc/affiliate.php` | 8 270 Б | **готов** | `yk_workle_url` (пусто), `yk_get_affiliate_url()`, `[yk_cta_button]` (активная `<a rel="nofollow sponsored noopener" target="_blank">` / неактивный `<span class="yk-cta-btn yk-cta-btn--disabled" aria-disabled="true">`), страница настроек |
| `inc/calculator.php` | 510 Б | **заглушка** | guard + PHPDoc; не подключён |
| `inc/seo.php` | 476 Б | **заглушка** | guard + PHPDoc; не подключён |
| `inc/setup.php` | 444 Б | **заглушка** | guard + PHPDoc; не подключён |
| `template-parts/city/hero.php`, `calculator.php`, `formats.php`, `how-work.php`, `conditions.php`, `steps.php`, `audience.php`, `local.php`, `faq.php`, `final-cta.php` | 216–240 Б каждый | **заглушки** | только PHPDoc + `ABSPATH`-guard, пустой вывод; не подключаются |
| `template-parts/city/content-zone.php` | — | **отсутствует** | нужен для блока 6b (`the_content()`) |
| `page-templates/page-city.php` | 16 711 Б | **частично готов** (legacy) | реальный рендер города (§1) |
| `single-yc_city.php` | 252 Б | **готов** | делегирует в `page-city.php` |
| `archive-yc_city.php` | 3 403 Б | **частично готов** | архив: группировка по `yc_region`; классы `.yc-archive*`, `.yc-region-block`; стилей для них в CSS нет |

**Вывод:** каркас есть (модули, ACF-поля, CTA, калькулятор), но сама система секций (`sections.php` + partials) — полностью в состоянии заготовок.


---

## 4. Инвентаризация CSS

### 4.1. `assets/css/main.css` (9 032 Б) — **частично готов**

Только три раздела (этап 6.1):
1. `TOKENS` — `:root` с `--yk-*` (цвета, типографика, размеры, контейнеры, сетка, радиусы, тени, тайминги, брейкпоинты «для справки»);
2. `BASE` — `.yk-scope` (шрифт/размер/цвет + `box-sizing` для потомков, `font: inherit` для контролов, `max-width` для медиа), `.yk-visually-hidden`, `:focus-visible` внутри `.yk-scope`;
3. `LAYOUT` — `.yk-container`, `.yk-container--wide`, `.yk-section`, `.yk-grid`, `.yk-stack`.

**Компонентов в `main.css` нет** (кнопки, чипы, карточки, панели, callout, FAQ, списки, section-head, заглушка медиа, тёмная плашка, шаги). Классы дизайн-системы в шаблонах пока не используются.

### 4.2. `design-preview/design-system-preview.html` — **демо-макеты (вне темы)**

72 уникальных класса `yk-*` (образцы, к сайту не подключены):
`yk-actions`; `yk-badge` (+`--accent/--danger/--info/--success/--warn`); `yk-btn` (`--primary/--secondary/--outline/--link/--lg`, `__arrow`); `yk-callout` (`__icon/__title/__text`, `--note/--info/--success/--warn/--danger`); `yk-card` (`__icon/__title/__text/__meta/__footer`, `--accent/--info/--link/--row`); `yk-chip` (`--active`); `yk-cta`, `yk-cta__note`; `yk-faq` (`__item/__q/__a/__icon`); `yk-field` (`__label/__help/__error`), `yk-input`, `yk-select`, `yk-textarea`; `yk-icon` (`--sm/--md/--lg`); `yk-list` (`__item/__icon`, `--bullets/--ordered/--sm`); `yk-section-head` (`__eyebrow/__title/__lead`, `--center/--on-dark`).

**Вывод:** визуальные компоненты спроектированы, но **в тему не перенесены** — отдельный шаг (§9).

### 4.3. `assets/css/conversion.css` (9 379 Б, 60 классов) — legacy, **подключён**

- `yc-*`: `.yc-hero*`, `.yc-section-inner`, `.yc-section-title`, `.yc-subtitle`, `.yc-tariff-*`, `.yc-requirements-*`, `.yc-req-*`, `.yc-steps-*`, `.yc-step-*`, `.yc-related-*`, `.yc-final-*`.
- `yk-*` (legacy, не путать с будущими компонентами): `.yk-cta-wrap`, `.yk-cta-btn`, `.yk-cta-secondary`, `.yk-cta-icon`, `.yk-cta-arrow`, `.yk-cta-note`, `.yk-hero-triggers`, `.yk-trigger`, `.yk-breadcrumbs`, `.yk-calculator-wrap`, `.yk-calculator`, `.yk-calc-*` (10 классов legacy-калькулятора `[yk_city_calculator]`, не используется).
- Стилей `.lc-spoiler*` **нет нигде** (только упоминание в комментарии `main.css`); стилей `.yc-archive*`/`.yc-region-*` также нет.

### 4.4. CSS калькулятора

Живой `[yandex_calc]` выводит собственные inline-стили в `<style>` внутри `#calc-yandex-eda`. Правило: **не затрагивать** `#calc-yandex-eda` и его внутренние классы; в `main.css` — только `.yk-*` вне этого контейнера.

### 4.5. Риски конфликтов CSS

| Риск | Детали | Мера |
|---|---|---|
| Пересечение имён | legacy `.yk-cta-btn` (conversion.css) vs новые `.yk-btn`/`.yk-cta` (ДС) | новые классы — только из утверждённой ДС; legacy не трогать до удаления старого шаблона |
| Legacy `.yk-calc-*` | относятся к неиспользуемому `[yk_city_calculator]`, не к плагину | не использовать в новых partials |
| `.yk-breadcrumbs` | уже определён в conversion.css | не дублировать; до ЭТАПА 5 оставить как есть |
| Глобальные теги | запрещены вне `.yk-scope` | проверять на ревью |
| Kadence | `.kb-*`, `.kadence-*` не трогать; в контент-зоне 6b стили остаются Kadence | не переопределять |


---

## 5. Карта соответствия структуры Москвы

Порядок вывода зафиксирован ARCHITECTURE §6.1: hero → calculator → formats → how_work → conditions → steps → content_zone → audience → local (8A/8B) → faq → final_cta. Состав — `MOSCOW_PAGE_DRAFT.md` ред. 1.2. Ни один блок ещё не перенесён в partials.

| Блок структуры | ACF-поле / источник | Предполагаемый template-part | Текущее состояние | Зависимости |
|---|---|---|---|---|
| 0. Шапка и крошки | тема Kadence (меню) + `yk_city_breadcrumbs()` (PHP) | — (в шаблоне) | **частично готов**: крошки выводятся, BreadcrumbList нет | ЭТАП 5 |
| 1. Hero | `h1_title` / `city_name_prepositional` (H1 через `yk_city_get_h1()`), `city_intro`, `city_hero_image`; чипы/лид/кнопки — PHP | `hero.php` | **заглушка**; в legacy — другой hero (с «₽/час») | CSS-компоненты (btn/chip/media-placeholder); якоря `#calc`/`#steps` |
| 2. Калькулятор + методика | шорткод `[yandex_calc city="…"]` (название города = `post_title`), `section_calculator`; тексты — PHP | `calculator.php` | **заглушка**; в legacy — только шорткод без предупреждения/методики | плагин калькулятора не менять; предупреждение о реферальной надбавке **до** виджета (ред. 1.2); `#calc` |
| 3. Форматы доставки | `section_formats`; тексты — PHP; ставки в тексте **не публикуются** (N-13) | `formats.php` | **отсутствует** в legacy | CSS-карточки; ссылка `#calc` |
| 4. Как устроена работа | `section_how_work`; тексты — PHP | `how-work.php` | **отсутствует** | CSS (шаги) |
| 5. Условия и требования | `section_conditions`; тексты — PHP | `conditions.php` | **заглушка** (в legacy есть лишь 4 карточки «требования») | CSS (панели/списки/callout); фактчек-оговорки из черновика сохранить |
| 6. Как начать | `section_steps`; тексты — PHP; `[yk_cta_button text="Оставить заявку" size="large"]` | `steps.php` | **частично** (в legacy — «3 шага» без КИС) | `id="steps"`; CTA при пустом URL неактивна (уже так) |
| 6b. Контент-зона | `post_content` (Gutenberg/Kadence Blocks); переключателя нет — выводить, если не пусто | `content-zone.php` (**отсутствует**) | **отсутствует**; `post_content` пуст у всех 20 городов | Kadence Blocks/Pro активны; контент Москвы добавить отдельным согласованным шагом |
| 7. Кому подойдёт | `section_audience`; тексты — PHP | `audience.php` | **отсутствует** | CSS (карточки/списки) |
| 8A. Особенности Москвы | **ACF `city_local_requirements`** (wysiwyg; у Москвы заполнено, у остальных пусто) | `local.php` (часть 8A) | **поле готово и заполнено**; partial — заглушка; на фронт не выводится | вывод через `wp_kses_post`; при пустом поле блок не выводится |
| 8B. Локальные поля | `city_features`, `popular_areas`, `transport_features`, `local_examples`, `local_faq_*` | `local.php` (часть 8B) | **поля готовы, пусты у всех 20** | парсер строк; при пустых данных не выводить (N-04) |
| 9. FAQ | общий массив (PHP, 11 вопросов черновика) + `local_faq_*`; `section_faq` | `faq.php` | **заглушка**; в legacy — 5 вопросов в `.lc-spoiler` без стилей/скрипта и с повреждённым текстом | общий массив FAQ; разметка `<details>/<summary>`; CSS |
| 10. Финальный CTA | `section_final_cta`; `[yk_cta_button text="Оставить заявку" size="large"]`; дисклеймер | `final-cta.php` | **частично** (в legacy — `.yc-final-box` без тёмной плашки ДС) | CSS тёмной плашки `.yk-final`; `yk_workle_url` пуст → кнопка неактивна |
| 11. Футер | Kadence + настройки темы; политика — стр. 3 | — (глобально) | **частично** (контакты N-18 не заполнены) | вне этапа 3 |


---

## 6. Предлагаемая архитектура `inc/sections.php`

### 6.1. Сравнение вариантов

| Вариант | Суть | Плюсы | Минусы | Решение |
|---|---|---|---|---|
| A. Вся вёрстка в `sections.php` | функции-секции с HTML прямо в файле | один файл | файл на 800+ строк, смешение логики и разметки, тяжело проверять/откатывать | отклонён |
| B. **Реестр + маршрутизация** (выбран) | `sections.php` — фиксированный порядок, переключатели и условия доступности; разметка — в `template-parts/city/*.php`; данные — в `template-tags.php` | тонкий слой, каждая секция — отдельный файл (малый diff на шаг), безопасный постепенный ввод, легко откатить секцию | чуть больше файлов | **принят** |
| C. Класс/контейнер (`Yk_City_Sections`) | ООП-класс с методами-секциями | расширяемо | избыточно для 11 фиксированных секций, не соответствует действующему стилю темы (функции + guard) | отклонён (до необходимости) |

### 6.2. Ответственность `inc/sections.php`

1. **Реестр секций** — единый массив `yk_city_sections_registry()`: ключ → `part` (имя файла в `template-parts/city/`), `toggle` (имя ACF-переключателя или `null`), приоритет/порядок = порядок в массиве.
2. **Проверка переключателей** — `yk_city_section_enabled( $key, $post = null )`:
   - берёт `toggle` из реестра;
   - если `toggle` = `null` (hero, content-zone) → включено;
   - иначе читает ACF-поле (ACF-safe: если `get_field` недоступна — считаем `true`);
   - дополнительно вызывает «условие данных» (callable в реестре), например: `local` — есть 8A или 8B-данные; `faq` — есть общий или локальный FAQ; `content_zone` — `post_content` не пуст.
3. **Ориентирование (роутинг)** — `yk_city_render_sections( $post = null )`: `get_post()` → итерация реестра → для каждой включённой секции `yk_city_render_section( $key, $post )` → `get_template_part( 'template-parts/city/' . $part, null, array( 'post' => $post ) )`.
4. **Никакой бизнес-логики расчётов/ставок** — только условия вывода; данные извлекаются в partials через хелперы `template-tags.php`.
5. **Безопасность**: `ABSPATH`-guard; partials тоже с guard; весь `$args` передаётся явно; `$post` всегда валидируется (`get_post()`; если не `yc_city` — выход).

Почему так: переключатели и порядок в одном месте (легко проверить по §5), разметка — рядом с текстами секций (редактируется отдельным шагом), данные — в хелперах (переиспользуются hero/local/faq). Дублирования кода нет: `get_field` вызывается только в хелперах.

### 6.3. Что добавить в `inc/template-tags.php` (следующий шаг, не сейчас)

- `yk_city_field( $name, $post = null )` — ACF-safe чтение скалярного поля (строка/число), `''` при отсутствии ACF или пустом значении;
- `yk_city_field_bool( $name, $post = null, $default = true )` — для `true_false`-переключателей (при отсутствии ACF — `$default`);
- `yk_city_field_html( $name, $post = null )` — для wysiwyg (`city_local_requirements`), возвращает строку, выводится через `wp_kses_post()`;
- `yk_city_lines( $text )` — парсер textarea «один пункт — одна строка» → массив непустых строк (`trim`, отбросить пустые);
- `yk_city_local_faq( $post = null )` — массив пар «вопрос/ответ» из `local_faq_question_N`/`local_faq_answer_N` (только заполненные пары);
- `yk_city_common_faq()` — общий массив FAQ (11 вопросов черновика 1.2) — утверждается отдельно (см. §12).

### 6.4. Ключевые решения по подключению

- `functions.php`: добавить `require_once get_stylesheet_directory() . '/inc/sections.php';` (рядом с остальными, после `template-tags.php`).
- Шаблон города: см. §12 (вопрос Q1) — переключение выполнять **после** готовности всех partials, а не в начале.


---

## 7. Предлагаемая структура `template-parts/city/`

Все файлы получают `$args['post']` (WP_Post города). Каждый partial открывается `if ( ! defined( 'ABSPATH' ) ) exit;` и не зависит от глобального `$post`.

| Файл | Назначение | Источник данных | Условие вывода | Зависимости | Статус |
|---|---|---|---|---|---|
| `hero.php` | Eyebrow «Партнёрский проект · {Город}», **единственный H1** (`yk_city_get_h1()`), лид (`city_intro`, пусто → текст шаблона), 4 чипа, 2 кнопки-якоря `#calc`/`#steps`, медиа (фото или CSS-заглушка) | ACF: `city_intro`, `city_hero_image`, `h1_title`/`city_name_prepositional`; `post_title` | всегда | `yk_city_get_h1()`, CSS: `.yk-btn`, `.yk-chip`, `.yk-media-placeholder` | заглушка |
| `calculator.php` | H2, подзаголовок, **предупреждение о реферальной надбавке до виджета**, `[yandex_calc city="{post_title}"]`, «Как считается», «Что не входит в расчёт», «От чего зависит расчёт», источник ставок, дисклеймер, мобильный дубль `[yk_cta_button text="Оставить заявку"]`; `id="calc"` | `post_title`, плагин, `section_calculator` | toggle `section_calculator` | плагин `kurier-calculator` (не менять), CTA | заглушка |
| `formats.php` | H2, интро, 3 карточки форматов, «что нужно», ограничения (со ссылками к блоку 8A), скидки, ссылка `#calc` | `section_formats`; тексты PHP | toggle `section_formats` | CSS карточки/список | заглушка (нет в legacy) |
| `how-work.php` | H2, интро, 4 шага, подпись | `section_how_work`; тексты PHP | toggle `section_how_work` | CSS шаги | заглушка |
| `conditions.php` | H2, интро, 5 H3-панелей (Кто может / Документы / График и совмещение / Выплаты / Экипировка), callout «Перед стартом» | `section_conditions`; тексты PHP | toggle `section_conditions` | CSS панель/список/callout | заглушка |
| `steps.php` | H2, интро, 4 шага, callout, CTA `[yk_cta_button text="Оставить заявку" size="large"]`; `id="steps"` | `section_steps`; тексты PHP | toggle `section_steps` | CTA | заглушка |
| `content-zone.php` | H2-подготовленный контент из редактора: `<section class="yk-section"><div class="yk-container"> … the_content() … </div></section>` | `post_content` (Kadence Blocks) | `trim( post_content ) !== ''` (переключателя нет) | Kadence Blocks (статические), CSS контейнер | **отсутствует** |
| `audience.php` | H2, интро, 2 H3-блока, 5 сценариев, «Скорее не подойдёт» | `section_audience`; тексты PHP | toggle `section_audience` | CSS карточки/список | заглушка |
| `local.php` | **8A**: H2 + `city_local_requirements` через `wp_kses_post`; **8B**: списки `city_features`, `popular_areas`, `transport_features`, `local_examples` (каждый — только если не пуст) | ACF `city_local_requirements`, `city_features`, `popular_areas`, `transport_features`, `local_examples`; `section_local` | toggle `section_local` **И** (8A не пусто **ИЛИ** любой из 8B не пуст) | `yk_city_field_html()`, `yk_city_lines()` | заглушка (8A-данные готовы) |
| `faq.php` | H2, `<details>/<summary>`: общий FAQ (11) + локальные пары ACF | `yk_city_common_faq()` (PHP), `local_faq_*`; `section_faq` | toggle `section_faq` **И** (есть общий или локальный вопрос) | `yk_city_local_faq()`, CSS FAQ | заглушка |
| `final-cta.php` | Тёмная плашка `.yk-final`: H2, текст, CTA `size="large"`, дисклеймер | `section_final_cta`; тексты PHP | toggle `section_final_cta` | CSS `.yk-final`; CTA (пустой URL → неактивна) | заглушка |

Дополнительно не требуется дробить: hero-чипы, кнопки, дисклеймеры остаются внутри своих секций (отдельные partials не создаём).


---

## 8. Правила обработки пустых данных и особые случаи

| Ситуация | Поведение |
|---|---|
| 1. ACF-поле пустое | Хелперы возвращают `''`/`false`/`[]`; partial не выводит соответствующий элемент (лид → текст шаблона; фото → CSS-заглушка; списки → не выводятся; локальные FAQ → не добавляются) |
| 2. Переключатель `section_*` выключен (ACF = `0`) | Секция не выводится вообще (ни заголовка, ни обёртки) |
| 3. ACF отключён/недоступен | `yk_city_field*` не падают (проверка `function_exists('get_field')`); переключатели считаются `true` (дефолт); 8B-блоки скрыты, т.к. данных нет; 8A скрыт; H1 — по `yk_city_get_h1()` (fallback на `post_title`) |
| 4. `local.php` — пустые локальные блоки | Каждый подблок (8A, каждый из 4 списков) выводится только при наличии содержимого; если пусто всё — секция не выводится, даже при `section_local = true` |
| 5. `city_local_requirements` пустое | 8A не выводится (никаких пустых `<h2>`/обёрток). У Москвы поле заполнено → 8A выводится; у остальных 19 пусто → 8A отсутствует |
| 6. FAQ пустой | `faq.php` выводится только если есть хотя бы один вопрос (общий массив или локальная пара). Никаких пустых `<details>` |
| 7. Корректный H1 | Единственный `<h1>` — в `hero.php` через `yk_city_get_h1()` + `esc_html()`; `<header class="entry-header">` с `the_title()` в новом шаблоне не используется; Kadence-заголовок не вызывается |
| 8. Дубли калькулятора и CTA | `[yandex_calc]` — строго один раз в `calculator.php` (условие `section_calculator`); `[yk_cta_button]` — только в hero (кнопки-якоря — не CTA), steps, final-cta и мобильный дубль в calculator; в content-зоне допустима 1 мягкая CTA по решению редактора; повторное подключение шорткодов не допускается |
| 9. Неподтверждённые данные | В partials не выводятся: числовые ставки `calc.xlsx` (N-13), дата проверки (N-19), адреса/часы курьерского центра (N-14), неподтверждённые районы/локальные данные (N-04), «средняя зарплата», обещания сроков/слотов; тексты — строго из черновика 1.2 с сохранением оговорок |
| 10. CTA при пустом `yk_workle_url` | `[yk_cta_button]` и CTA калькулятора выводят неактивный `<span>` (уже реализовано); активных `<a href="#">` быть не должно |
| 11. `post_content` пуст | `content-zone.php` ничего не выводит (сейчас у всех 20) |
| 12. Город без ACF-значений (19 городов) | Все секции с переключателями = true выводятся с текстами шаблона; 8A/8B/локальный FAQ не выводятся; H1 — fallback «Работа курьером в Яндекс Еде — {Город}» |

---

## 9. Порядок будущей реализации (предложение; каждый шаг — отдельное согласование)

| Шаг | Что делается | Файлы | Проверка |
|---|---|---|---|
| 3-04.2 | Хелперы данных: `yk_city_field()`, `yk_city_field_bool()`, `yk_city_field_html()`, `yk_city_lines()`, `yk_city_local_faq()` | `inc/template-tags.php` | `php -l`; юнит-проверки на пустых/заполненных значениях (Москва/Казань); 20 городов 200; HTML не меняется |
| 3-04.3 | Реестр и рендер секций (`yk_city_sections_registry()`, `yk_city_section_enabled()`, `yk_city_render_sections()`, `yk_city_render_section()`) + подключение в `functions.php` | `inc/sections.php`, `functions.php` | `php -l`; вызов рендера в изолированном тесте; на фронте ничего не меняется (шаблон ещё не переключён) |
| 3-04.4 | `hero.php` + переключение шаблона (Q1) — если согласовано; иначе отложенный шаг | `template-parts/city/hero.php`, `page-templates/page-city.php` (или `single-yc_city.php`) | 1 H1; H1 = `yk_city_get_h1()`; 20 городов 200; `<title>` не меняется |
| 3-04.5 | `formats.php`, `how-work.php`, `conditions.php`, `steps.php`, `audience.php`, `final-cta.php` (тексты черновика 1.2) | 6 partials | порядок секций; нет дублей текста; CTA-состояния; 20 городов 200 |
| 3-04.6 | `calculator.php` (предупреждение до виджета, тексты блока 2, `#calc`) | `template-parts/city/calculator.php` | предупреждение стоит до `#calc-yandex-eda` в HTML; виджет рисуется; нет «₽/час» в тексте |
| 3-04.7 | `local.php` (8A + 8B) | `template-parts/city/local.php` | Москва: 8A выводится, 8B нет; Казань: секции нет; `section_local` off → секции нет |
| 3-04.8 | `faq.php` + `yk_city_common_faq()` (11 вопросов) | `inc/template-tags.php`, `template-parts/city/faq.php` | 11 вопросов; `<details>` работают без JS; локальные пары добавляются при заполнении |
| 3-04.9 | `content-zone.php` + наполнение `post_content` Москвы блоками Kadence (отдельное согласование на запись контента) | `template-parts/city/content-zone.php`, БД (post_content ID 13) | контент после steps и до audience; нет H1; только статические блоки |
| 3-04.10 | CSS-компоненты из `design-preview` → `main.css` (btn, chip, card, callout, badge, list, section-head, faq, media-placeholder, steps, тёмная плашка) | `assets/css/main.css` | `calc-yandex-eda` не затронут; визуальная проверка desktop/mobile; без `!important` |
| 3-04.11 | Приёмочная проверка прототипа (чек-лист этапа 3) | без изменений | 200/один H1/порядок/якоря/предупреждение/CTA/FAQ/логи |

Порядок выбран так, чтобы каждый шаг был обратим и проверяем, а существующие 20 страниц не ломались до момента согласованного переключения шаблона.


---

## 10. Риски и зависимости

| Риск / зависимость | Описание | Мера |
|---|---|---|
| «Большой взлом» при переключении шаблона | Legacy-разметка (`.yc-*`) заменит все секции сразу; при неполной готовности partials тексты/блоки пропадут | Переключать шаблон только после готовности всех partials (шаг 3-04.5+); до этого новые partials не подключать |
| Двойной H1 | Если случайно оставить `the_title()` или вывести заголовок Kadence | H1 — только в `hero.php`; в шаблоне не использовать `the_title()` для заголовка |
| Legacy CSS остаётся подключённым | `conversion.css` (60 классов) конфликтует с новыми `.yk-*` лишь частично | новые классы — из ДС; legacy не трогать; удаление — после приёмки прототипа |
| Данные legacy-meta | `yk_city_salary`/`yk_city_stable_rate` используются в legacy и в `<title>` | в новых partials не читать; фильтр `<title>` — ЭТАП 5 |
| Пустое 8B у всех городов | Секция локальных данных фактически пуста (N-04) | `local.php` выводит только 8A Москвы; переключатель учитывает наличие данных |
| FAQ-массив | 11 вопросов определены в PHP, не редактируются в WP | Соответствует архитектуре (PHP-тексты секций); изменение — через согласованную правку |
| `[yandex_calc]` внутри partials | Риск повторного вывода или вывода вне контейнера | Строго один вызов в `calculator.php`, внутри `<div class="yk-container">`; стили плагина не переопределять |
| Якоря | Кнопки hero ссылаются на `#calc`/`#steps` | ID добавляются в `calculator.php` и `steps.php`; проверка после шага 3-04.6 |
| Статический экспорт (Simply Static) | Все новые секции — серверный HTML без AJAX; `<details>` — нативный | JS не обязателен; `main.js` — только прогрессивное улучшение |

---

## 11. Перечень файлов, которые потребуется изменить или создать (для будущих шагов)

**Создать (1):**
- `template-parts/city/content-zone.php`.

**Изменить (существующие):**
- `inc/sections.php` — реестр + рендер;
- `inc/template-tags.php` — хелперы данных/FAQ;
- `functions.php` — `require_once …/inc/sections.php`;
- `page-templates/page-city.php` **или** `single-yc_city.php` (один из двух — см. Q1) — тонкий шаблон, вызывающий `yk_city_render_sections()`;
- 10 файлов `template-parts/city/*.php` (заглушки → реализация);
- `assets/css/main.css` — компоненты ДС (отдельный шаг);
- `post_content` записи ID 13 — контент 6b (отдельное согласование).

**Не изменять в рамках этапа 3:** `inc/acf-schema.php` (поля уже есть), ACF-значения, плагин калькулятора, `inc/affiliate.php`, `inc/assets.php` (отдельный вопрос — версии/подключение не требуют правок), `style.css`.

---

## 12. Открытые вопросы, требующие решения

| ID | Вопрос | Варианты / рекомендация |
|---|---|---|
| Q1 | Какой файл станет новым шаблоном города | (а) **`page-templates/page-city.php`** — single остаётся делегатом, «Template Name» сохраняется; (б) `single-yc_city.php` — page-city остаётся legacy-шаблоном. **Рекомендация: (а)** |
| Q2 | Заполнить ли ACF Москвы (`city_name_prepositional` = «Москве», `city_intro`) | сейчас пусто → H1 «…— Москва»; с «Москве» → «…в Москве». Это изменение данных — отдельное согласование |
| Q3 | Общий FAQ (11 вопросов) | рекомендую PHP-массив `yk_city_common_faq()` в `template-tags.php` (соответствует §6.3 ARCHITECTURE); альтернатива — Kadence-блоки в контент-зоне |
| Q4 | Контент 6b (`post_content` Москвы) | наполнять блоками Kadence отдельным шагом после готовности `content-zone.php` |
| Q5 | Компоненты CSS | переносить из `design-preview` в `main.css` отдельным шагом (до него partials можно верстать на токенах/лейауте) |
| Q6 | Переключатели при отсутствии ACF | принять `true` по умолчанию (рекомендуется), чтобы страница не «теряла» секции |
| Q7 | Тексты «не подтверждено» | в partials не добавлять; вопросы N-01…N-19 остаются на фактчек (вне этапа) |

---

## Контрольные проверки (выполнены после аудита)

- Все 20 городских URL → **HTTP 200** (`moskva` … `tolyatti`).
- H1 всех 20 городов совпадает с состоянием до аудита: `Работа курьером в Яндекс Еде — {Город}` (20/20).
- `<title>` на всех 20 страницах — без изменений (сравнение с зафиксированным ранее HTML: 0 расхождений).
- ACF-значения не изменялись: `get_fields(13)` — 25 ключей; непустое только `city_local_requirements`; переключатели `true`.
- Файлы проекта не изменялись (единственный новый файл — этот документ).
- PHP error log: новых ошибок после начала аудита нет (последняя не-imagick запись — 17.12 17:50 UTC, до начала этапа).


---

## Итог этапа 3-04.1

**Готовность архитектуры:** каркас секций спроектирован и подтверждён фактами проекта:
- ACF-поля для всех блоков (включая 8A `city_local_requirements`) **есть** — менять схему не требуется;
- система секций (`sections.php` + `template-parts/city/*.php`) — **заглушки**, требуется реализация;
- CSS-компоненты — **только в `design-preview`**, в `main.css` только токены/база/лейаут;
- текущий рендер — **legacy** `page-city.php` (не соответствует структуре черновика 1.2; содержит устаревшие/неподтверждённые данные и повреждённые тексты).

**Рекомендуемый порядок реализации (кратко):** 3-04.2 хелперы → 3-04.3 `sections.php` → 3-04.4 hero (+ переключение шаблона по Q1) → 3-04.5 остальные текстовые секции → 3-04.6 calculator → 3-04.7 local → 3-04.8 FAQ → 3-04.9 content-zone (6b) → 3-04.10 CSS-компоненты → 3-04.11 приёмочная проверка. После каждого шага: `php -l`, 20 городов 200, один H1, неизменность `<title>`, отсутствие новых ошибок в логах.

**Вопросы, требующие согласования:** Q1 (файл-шаблон: `page-city.php` vs `single-yc_city.php`), Q2 (заполнение ACF Москвы), Q3 (хранение общего FAQ), Q4 (наполнение `post_content` 6b), Q5 (шаг переноса CSS-компонентов), Q6 (поведение переключателей при отсутствии ACF).

