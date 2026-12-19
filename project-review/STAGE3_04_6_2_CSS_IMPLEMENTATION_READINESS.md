# STAGE 3-04.6.2 — READ-ONLY аудит готовности к реализации CSS

**Дата:** 19.12.2026. **Режим:** только чтение (файлы, `grep`, статические подсчёты; ничего не изменялось, CSS-прототипы не создавались). **Итоговый файл:** этот отчёт.

---

## 1. Общая готовность — вердикт

**`READY WITH DECISIONS`.**

- **Токены, база и layout готовы:** `main.css` (9 032 Б, 260 строк) содержит 87 `--yk-*`-переменных (`:root`), BASE (`.yk-scope`, `isually-hidden`, font-controls, focus-visible) и LAYOUT (`.yk-container`, `--wide`, `.yk-section`, `.yk-grid`, `.yk-stack`). Все 57 токенов, упомянутых в DS 1.1, определены (расхождений DS→CSS нет).
- **Разметка стабильна:** 11 partials, 71 уникальный `yk-*`-класс; ранее синхронизированные DS §6–§8 соответствуют коду.
- **Предстоит реализовать ~65 классов** (в `main.css` только 3 из 68 используемых в partials) — это ожидаемо и не является блокером для старта CSS-этапа.
- **Требуются решения до начала** (детали — §14): стратегия `.yk-scope` для CSS; немедленное перестиливание `.yk-cta-btn` из BRIDGE затронет **текущую legacy-страницу**; конфликт брейкпоинтов шагов (≥960 в §7.6 vs «3 колонки» в Medium 768–1023 §8); финальный CTA 2-колонки «≥840»; несоответствие §5.1 «wide для hero/панели» фактическому `.yk-container`; 30 дополнительных токенов в `main.css` не описаны в DS; статус preview-компонентов.

---

## 2. Перечень проверенных файлов

| Файл | Размер / строки | Что проверено |
|---|---|---|
| `Референс/DESIGN_SYSTEM_SPEC.md` (ред. 1.1) | 91 703 Б / 706 стр. | §1.4–1.7, §2, §3 (токены, контраст), §4 (типографика), §5 (сетка, bp), §6.1–6.4, §7.1–7.20, §8 |
| `Референс/STAGE3_04_6_1_DESIGN_SYSTEM_CONFORMANCE_AUDIT.md` (в репо — `..._SYNC_AUDIT.md`) | 55 652 Б | реестр D1–D5, карта покрытия |
| `Референс/STAGE3_04_6_1_1_DESIGN_SYSTEM_SYNC_REPORT.md` | 20 960 Б | внесённые правки DS, Q1–Q14 |
| `assets/css/main.css` | 9 032 Б / 260 стр. | целиком: токены, BASE, LAYOUT |
| `assets/css/conversion.css` | 9 379 Б / 463 стр. | перечень селекторов, `.yk-cta-*`, `.yk-breadcrumbs`, legacy `.yc-*`/`.yk-calculator*` |
| `style.css` | 1 069 Б | заголовок темы, правил нет |
| `inc/assets.php` | 50 стр. | порядок подключения: `yk-conversion-css` → `yk-main-css` (dep) → JS |
| `plugins/kurier-calculator/kurier-calculator.php` | 100 177 Б | инлайн `<style>` (стр. 681–~800), `#calc-yandex-eda`, переменные, bp `≤820`/`≤480`, `.calc-btn`, `.calc-btn--disabled`, экспорт (стр. 1341–1365) |
| `template-parts/city/hero.php` | 5 449 Б | классы, состояния, медиа |
| `…/calculator.php` | 8 389 Б | `.yk-calc-shell`, callout, h3/списки, mobile CTA, `.yk-calc-note` |
| `…/formats.php` | 7 537 Б | карточки `article`, h4, списки, ссылка `btn--link` |
| `…/how-work.php` | 4 422 Б | `ol.yk-steps`, plain `<p>` |
| `…/conditions.php` | 14 279 Б | вложенные `section.yk-cond-panel`, callout |
| `…/steps.php` | 10 657 Б | `ol.yk-steps` (+моск. список), callout, `.yk-cta` |
| `…/content-zone.php` | 7 501 Б | `.yk-content-zone` → `.yk-container` → `.yk-content` |
| `…/audience.php` | 6 291 Б | группы `h3`, `.yk-aud-tile` (`h4`+`p`), `.yk-list` |
| `…/local.php` | 4 501 Б | вариант A (HTML 8A), вариант B (`h2`+`h3`+`ul`), пустой вывод |
| `…/faq.php` | 4 458 Б | `yk-faq-section` → `section-head` → `.yk-faq` → `details/summary>span/a>p` |
| `…/final-cta.php` | 4 222 Б | `.yk-final__panel`, `h2`, `.yk-final__lead`, `.yk-cta` (shortcode), `.yk-final__disclaimer` |
| `design-preview/design-system-preview.html` | 46 807 Б | 74 `.yk-*`-селектора (компоненты), сверка с DS 1.1 и partials |

Также использованы: `inc/sections.php` (порядок/состояния), `inc/affiliate.php` (классы вывода CTA-шорткода: `.yk-cta-wrap`, `.yk-cta-{size}`, `.yk-cta-btn`, `.yk-cta-{color}`, `.yk-cta-btn--disabled`, `.yk-cta-icon`, `.yk-cta-arrow`, `.yk-cta-note`), `page-templates/page-city.php` (legacy — что нельзя задеть).

## 3. Проверка дизайн-системы (DS 1.1)

### 3.1. Токены

- В `main.css` `:root` — **87** `--yk-*`-переменных; DS 1.1 упоминает **57**; **DS-only = 0** (все описанные токены существуют).
- В CSS есть **30 дополнительных** токенов, не упомянутых в DS: `--yk-lh-h1…h4/lead/body/sm/xs/eyebrow`, `--yk-tr-h1/h2/xs/eyebrow`, `--yk-fw-regular/medium/bold/extra`, `--yk-success-bg/-border`, `--yk-info-bg/-border`, `--yk-warn-bg/-border`, `--yk-danger-bg/-border`, `--yk-btn-h`, `--yk-btn-h-lg`, `--yk-chip-h`, `--yk-field-h`, `--yk-icon` (часть отражена в таблицах DS §3/§4, часть — только в CSS). Решение: дополнить DS или считать деталями реализации (Q-CSS-6).
- Значения совпадают с DS: `--yk-bg #FDF7EC`, `--yk-accent #FFD84D`, `--yk-dark #201C19`, `--yk-ink #1F1B18`, `--yk-radius 14px`, `--yk-container 1140px`, `--yk-container-wide 1240px`, `--yk-measure 68ch`, `--yk-section-py clamp(40px,6vw,76px)`.
- Адаптивные overrides (`main.css:150–162`): `@media (min-width:768px)` → `--yk-gap-card:24px`, `--yk-pad-card:28px`, `--yk-btn-h:52px`; `@media (min-width:1024px)` → `--yk-gutter:32px` — соответствуют DS §5.2/§8.
- Токены — на `:root` (доступны без `.yk-scope`); BASE-правила — только внутри `.yk-scope`.

### 3.2. Что из §1–§5 остаётся действующим контрактом

| Положение DS | Статус | Комментарий для CSS |
|---|---|---|
| §1.6 — калькулятор изолирован `#calc-yandex-eda`; не трогать внутренности и `--color-*`/`--fs-*`/`--border-radius`; bp плагина `≤820`/`≤480`; `.calc-btn--disabled` без стилей | **действует** | Проверено по коду (стр. 682–800): vars `--color-bg/-text/-surface/-white/-accent`, `--fs-title/-label/-income/-explan/-dropdown-options`, `--border-radius`; `@media (max-width:820px)` скрывает `.calc-btn` (793); 31 класс плагина. Правила темы — только для родительской секции |
| §3 — палитра/контраст; §3.5: белый на `#FFD700` (conversion.css) ≈1.5:1 — исправить при реализации | **действует** | Требует BRIDGE для `.yk-cta-btn` в `main.css` |
| §4.1 — Golos Text (`@font-face` в `main.css`, preload 400/800, локальные woff2), fallback-стек в `--yk-font` | **действует; шрифты не подключены** | `--yk-font` в `main.css` есть; каталога `assets/fonts/` нет → используется fallback |
| §4.2 — шкала clamp-токенов, правила заголовков, `text-wrap: balance/pretty` | **действует** | Токены есть; правила компонентов — CSS-этап |
| §5.1 — контейнеры 1140/1240, gutter 20→32, measure 68ch | **действует, кроме строки про wide** | DS стр. 281: «`--yk-container-wide` — широкие блоки (hero, калькуляторная секция, тёмная плашка)». Факт: `--wide` использует **только calculator** (`calculator.php:101`); hero (`hero.php:83`) и final (`final-cta.php:65`) — базовый `.yk-container` (Q-CSS-5) |
| §5.2 — вертикальный ритм (`--yk-section-py`, `--yk-gap-block`, `--yk-gap-card`, `--yk-pad-card`, `--yk-head-mb`) | **действует** | `.yk-section` уже использует `--yk-section-py` |
| §5.3 — сетка `auto-fit minmax`, bp `560/768/1024/1280` | **действует** | Токены `--yk-bp-*` — «documentation only» (`main.css:141–146`); медиа — литеральными px |
| §2 — концепция (крем/жёлтый/графит, без градиентов, тени только hover, без анимаций появления) | **действует** | Учесть в секционных стилях |

### 3.3. Правила доступности в DS (действуют)

- `--yk-focus` — только кольцо `:focus-visible` (2 px, offset 2 px); `main.css:206–207` — под `.yk-scope` (в partials его нет — Q-CSS-1).
- Размеры нажатия (DS §8.5): кнопки ≥48 px (mobile)/52 (desktop), крупная CTA 56–60; чипы 32–36 (зона padding); поля 48; токены `--yk-btn-h/--yk-btn-h-lg/--yk-chip-h/--yk-field-h/--yk-icon` (`main.css:134–139`).
- Контраст — DS §3.5 (все пары AA, кроме disabled; белый-на-жёлтом подлежит исправлению).
- `prefers-reduced-motion` — требуется DS §6.2 п.9; в `main.css` **отсутствует** (в preview — одна строка, `:217`).
- `aria-disabled="true"` у неактивной CTA — в `inc/affiliate.php:240`.

## 4. Фактическое состояние CSS и зависимостей

### 4.1. `main.css` (9 032 Б, 260 строк) — production

| Раздел | Содержимое | Строки |
|---|---|---|
| Шапка | комментарий: Stage 6.1, rev 1.0; правила (`.yk-`, без `!important`, не трогать `#calc-yandex-eda`, `.kb-/.kadence-`, legacy `.yc-/.lc-`) | 1–18 |
| TOKENS | 87 `--yk-*` в `:root` + 2 медиа-блока overrides | 20–162 |
| BASE | `.yk-scope` (font/color), box-sizing, controls, media, `:focus-visible`, `.yk-visually-hidden` | 164–224 |
| LAYOUT | `.yk-container`, `.yk-container--wide`, `.yk-section`, `.yk-grid`, `.yk-stack` | 226–259 |

Замечание: docstring устарел («rev 1.0 / Stage 6.1») — обновить баннер при CSS-этапе.

### 4.2. `conversion.css` (9 379 Б, 463 строки) — legacy, подключается **первым**

| Группа | Классы (строки) | Статус для новой страницы |
|---|---|---|
| CTA (реальные стили) | `.yk-cta-wrap` (7), `.yk-cta-btn` (11; фон `#FFD700`, белый текст, radius 8, тень), `:hover` (29), `.yk-cta-secondary` (35, `#1a73e8`), `.yk-cta-icon` (43), `.yk-cta-arrow` (46), `:hover .yk-cta-arrow` (50), `.yk-cta-note` (53) | **Используется** шорткодом `[yk_cta_button]` в calculator/steps/final и в legacy. Нужен BRIDGE в `main.css` (грузится после conversion → равная специфичность перекрывает) |
| Триггеры legacy | `.yk-hero-triggers`, `.yk-trigger` (60, 67) | Новыми partials не используются (hero — `.yk-chip`) |
| Legacy `.yc-*` | hero, тарифы, требования, шаги, калькулятор, related, final (81–452) | Только legacy-шаблон и главная; новые секции `.yc-*` не используют |
| Крошки | `.yk-breadcrumbs`, `.yk-breadcrumbs a` (455, 460) | Выводит `yk_city_breadcrumbs()` (legacy); в новых partials нет |
| Легаси-калькулятор | `.yk-calculator*`, `.yk-calc-*` (313–396) | Для `[yk_city_calculator]`; новые partials не используют; с `.yk-calc-section`/`.yk-calc-shell` не пересекается (разные имена) |

### 4.3. `style.css` (1 069 Б) — только заголовок темы; правил нет.

### 4.4. Инлайн-CSS плагина (`kurier-calculator.php:681–~800`; экспорт — `1341–1365`)

- Всё под `#calc-yandex-eda` (ID-специфичность выше любых классовых правил темы).
- Переменные: `--color-bg`, `--color-text`, `--color-surface`, `--color-white`, `--color-accent`, `--fs-title`, `--fs-label`, `--fs-income`, `--fs-explan`, `--fs-dropdown-options`, `--border-radius`.
- Классы (31): `.calculator__wrapper`, `.calculator__top`, `.calculator__sliders`, `.dropdown*`, `.transport-buttons`, `.transport-button` (+`.active`), `.slider__*`, `.income_text_container`, `#income`, `.calc-btn`, `.note-text`, `.refferal-*`, `.active`, `.disabled`, `.info`.
- Брейкпоинты: `@media (max-width:820px)` (1 колонка; `.calc-btn{display:none}` — стр. 793), `@media (max-width:480px)`.
- `.calc-btn--disabled` — **правил нет** (неактивная кнопка выглядит активной).
- `YS Text`/`YS Geo` не подключены → fallback `Helvetica Neue`, Arial.

### 4.5. `design-preview/design-system-preview.html` — 74 `.yk-*`-селектора (демо, не production)

Есть: `.yk-btn*` (`--primary/--secondary/--outline/--link/--lg`, `__arrow`), `.yk-badge*`, `.yk-card*`, `.yk-callout*` (все модификаторы, `__icon/__title/__text`), `.yk-chip` (`--active`), `.yk-cta`/`__note`, `.yk-faq` (`__item/__q/__a/__icon(--plus/--minus)`), `.yk-field/.yk-input/.yk-select/.yk-textarea`, `.yk-icon*`, `.yk-list*` (`--bullets/--ordered/--sm`, `__icon`, `__item`), `.yk-scope`, `.yk-section`, `.yk-section-head*` (`__eyebrow`, `--center`, `--on-dark`), `.yk-container*`, `.yk-grid`, `.yk-stack`, `.yk-visually-hidden`.
**Нет** (используются в partials): все секционные классы (`.yk-hero*`, `.yk-calc-*`, `.yk-formats*`, `.yk-step*`, `.yk-cond-*`, `.yk-aud-*`, `.yk-local`, `.yk-final*`, `.yk-content*`, `.yk-faq-section`, `.yk-media*`).

**Вывод:** из preview можно брать за основу только общие компоненты (`yk-btn`, `yk-chip`, `yk-list`, `yk-callout`, `yk-section-head`, `yk-faq`, `yk-scope`, `yk-container`), с корректировками: (1) FAQ-маркер — псевдоэлемент (RD-2), не SVG-иконки preview; (2) `.yk-cta__note` → канон `.yk-cta-note` (Q8); (3) `.yk-btn--secondary` в DS не утверждён (`--primary/--dark/--outline/--link`); (4) `.yk-faq__icon*` не использовать; (5) секционные стили в preview отсутствуют — пишутся с нуля. Копировать preview целиком нельзя (Q-CSS-8).

### 4.6. Порядок и конфликты

1. Kadence (`global.css`, header/content/footer) → `conversion.css` (`yk-conversion-css`) → **`main.css`** (`yk-main-css`, depends on conversion) → инлайн-`<style>` плагина (в теле, только при выводе шорткода).
2. `main.css` перекрывает `conversion.css` при равной специфичности (идёт позже); для `.yk-cta-btn.yk-cta-secondary` (0,2,0) и `:hover` (0,2,0) новые правила должны иметь ту же/большую специфичность.
3. `#calc-yandex-eda` (ID) перекрывает классы темы — внутренности плагина не переопределяем; оформляем `.yk-calc-section`, `.yk-calc-shell`, `.yk-calc-note`, `.yk-calc-mobile-cta` (вне `#calc-yandex-eda`).
4. `!important` запрещён (DS §6.2 п.3, шапка `main.css`).
5. Legacy-страницы (город, главная, архив) тоже подключают `main.css` → правила `.yk-…` их не затронут, **кроме** правил классов шорткода `.yk-cta-btn*` (используются и в legacy) — см. Q-CSS-2.

## 5. Карта CSS-покрытия по 11 секциям

**Сводка (уточнение к §1):** 11 partials → **71** статический `yk-*`-класс + **3** динамических модификатора `yk-format-card--walk|bike|car` = **74** эффективных класса. Из них в `main.css` покрыто **3** (`.yk-section`, `.yk-container`, `.yk-container--wide`), в `conversion.css` — **0** (там только классы шорткода `.yk-cta-*`). Без CSS — **71** класс (68 статических + 3 модификатора).

| # | Секция (файл) | Корень | Классов | В `main.css` | Условные состояния | Проблемы / примечания |
|---|---|---|---|---|---|---|
| 1 | hero — `hero.php` | `section.yk-hero.yk-hero--city` (без `.yk-section`) | 19 | 1 (`.yk-container`) | `h1.yk-hero__title` и `p.yk-hero__lead` — только при непустых ACF; `yk-hero__actions` — если включён calculator и/или steps; `yk-btn--primary` — calculator, `yk-btn--outline` — steps; медиа: фото → `yk-media__img`, без фото → заглушка `div.yk-media.yk-media--hero[aria-hidden="true"]` | Свой padding (не `.yk-section` — Q-CSS-11); `.yk-hero--city` выводится всегда; нужны `.yk-media` с `aspect-ratio`, `.yk-chip`, `.yk-btn*`; единственная секция с `h1` |
| 2 | calculator — `calculator.php` | `section.yk-section.yk-calc-section#calc` → `.yk-container.yk-container--wide` | 17 | 3 (`.yk-section`, `.yk-container`, `.yk-container--wide`) | `.yk-callout.yk-callout--warn` до виджета; `[yandex_calc]` — при активном плагине (`yk_city_section_has_calculator`); `.yk-cta.yk-calc-mobile-cta` — если шорткод `yk_cta_button` отдал разметку; `.yk-calc-note` — всегда | Внутри `#calc-yandex-eda` — инлайн-CSS плагина (ID-специфичность; не переопределять); `.yk-calc-mobile-cta` показывать только при `≤820px` (плагин скрывает `.calc-btn`, стр. 793); секция/шелл/примечание — зона темы; якорь `#calc` |
| 3 | formats — `formats.php` | `section.yk-section.yk-formats` | 14 + 3 модификатора | 2 (`.yk-section`, `.yk-container`) | 3 карточки `yk-format-card--walk|bike|car` — всегда; `<p>`-примечание — всегда; `<p>`-пояснение и `a.yk-btn.yk-btn--link[href="#calc"]` — только при `$calc_enabled` | `h4` и `li` внутри карточек без классов → контекстные селекторы `.yk-format-card h4`, `.yk-format-card__list li` (Q11); `--link` — текстовая кнопка со стрелкой |
| 4 | how_work — `how-work.php` | `section.yk-section.yk-how-work` | 11 | 2 (`.yk-section`, `.yk-container`) | после `ol.yk-steps` — `<p>` без класса (примечание); CTA/аккордеонов нет | Делит общий компонент `ol.yk-steps` со `steps`; контекстный `.yk-how-work p`; колонки — Q-CSS-3 |
| 5 | conditions — `conditions.php` | `section.yk-section.yk-conditions#conditions` | 13 | 2 | 5 панелей `section.yk-cond-panel`; московские пункты — без отдельных классов; `.yk-callout` с `__title` + `__text` | Вложенные `<section>` (Q12); `li` без классов → `.yk-cond-panel__list li::before` («✓» цветом `--yk-success`); сетка 1 → 2 при `@768`; якорь `#conditions` |

| 6 | steps — `steps.php` | `section.yk-section.yk-steps-section#steps` | 17 | 2 | Москва — 4 шага (внутри шага `ul.yk-list.yk-list--bullets`), остальные — 3; `.yk-callout` только с `__text`; `.yk-cta` — только если шорткод вернул разметку | Общий `ol.yk-steps`; `.yk-step__num` — будущий `aria-hidden` (Q13, вне CSS); колонки: §7.6 ≥960 vs §8 Medium 768 (Q-CSS-3); якорь `#steps` |
| 7 | content_zone — `content-zone.php` | `section.yk-section.yk-content-zone` → `.yk-container` → `.yk-content` | 4 | 2 | Только при непустом `post_content` (`yk_city_has_content`); собственных заголовка/CTA/`id` нет | Внутри `.yk-content` — произвольный контент Gutenberg/Kadence Blocks без наших классов; прозу стилизовать контекстно, `.kb-*` не переопределять; возможны `[yk_cta_button]`, `.yk-list` |
| 8 | audience — `audience.php` | `section.yk-section.yk-audience` | 13 | 2 | Два `h3` без классов (заголовок группы и «Скорее не подойдёт…»); плитки `.yk-aud-tile` на `--yk-bg-alt` без рамок; `.yk-list` в конце | Контекстный `.yk-audience h3`; сетка плиток 1 → 2 при `@560`; иконок нет |
| 9 | local — `local.php` | `section.yk-section.yk-local` | 6 | 2 | Вариант A (HTML 8A из ACF) — произвольные `h2/h3/p/ul/li` без классов; вариант B (8A пусто) — собственный `h2` + `h3` по полям + `ul.yk-list`; если пусто всё — partial не выводит ничего (`yk_city_has_local_data`) | `.yk-section-head` не используется; проза — только контекстно внутри `.yk-local`; в PHPDoc остались упоминания снятых классов (только комментарий — §12); колонок «факты» нет |
| 10 | faq — `faq.php` | `section.yk-section.yk-faq-section` | 9 | 2 | Q1–Q7 — всегда; Q8 — только `post_name === 'moskva'`; локальные пары `local_faq_*` — 0…3; пустой список → partial ничего не выводит | `.yk-section-head` только с `__title` (без `__lead`); `details/summary > span`; маркер «+/−» — псевдоэлемент (RD-2), нужен сброс нативного `marker`; `[open]` — акцентная рамка |
| 11 | final_cta — `final-cta.php` | `section.yk-section.yk-final` → `.yk-container` → `.yk-final__panel` | 7 | 2 | `.yk-cta` → `[yk_cta_button]`: валидный `yk_workle_url` → `<a>`, пустой → `span.yk-cta-btn.yk-cta-btn--disabled[aria-disabled="true"]`; `has_data = null` → секция при включённом toggle (D-1) | Тёмная панель (`--yk-dark`, inverse-токены); `h2` без класса; центрирование `.yk-cta`; стили disabled; 2-колоночная компоновка ≥840 (Q-CSS-4) |

**Итог карты:** базовый layout уже работает для всех секций (`.yk-container`; `.yk-section` — кроме hero). Секционных стилей в production-CSS нет ни для одной секции — предстоит реализовать 71 класс.

## 6. Общие компоненты

| Компонент | Где используется (partials) | CSS | Контракт для CSS-этапа |
|---|---|---|---|
| `.yk-container` | все 11 секций | **есть** (`main.css:230–235`) | max-width 1140, gutter 20 → 32 (`@1024`) |
| `.yk-container--wide` | calculator (1) | **есть** (`main.css:237–239`) | 1240; фактическое использование уже, чем §5.1 (Q-CSS-5) |
| `.yk-section` | 10 из 11 (кроме hero) | **есть** (`main.css:241–243`) | `padding-block: var(--yk-section-py)` |
| `.yk-section-head` (`__title`, `__lead`) | calculator, formats, how_work, conditions, steps, audience (title+lead), faq (только title) — **7 секций** | нет | `h2` + `p`; `__lead` не во всех секциях; margin-bottom `--yk-head-mb`; центрирование не по умолчанию (DS §7.16) |
| `.yk-list` (`--bullets`, `__item`) | calculator, steps, audience, local — **4 секции** | нет | `ul > li`; маркер через `::before`; списки `conditions`/`formats` — свои классы с обычными `<li>` (Q11) |
| `ol.yk-steps` + `li.yk-step` (`__num`, `__title`, `__text`) | steps, how_work — **2 секции** | нет | общий компонент (§7.6); колонки — Q-CSS-3 |
| `.yk-callout` (`--warn`, `__title`, `__text`) | calculator (`--warn`), steps, conditions — **3 секции** | нет | фактически только `--warn`; в steps/conditions — без модификатора; `__title` — `p`, необязателен; иконок нет |
| `.yk-cta` | calculator (mobile CTA), steps, final_cta — **3 секции** | нет | обёртка вокруг вывода шорткода; сам шорткод `.yk-cta` не выводит (§7.1) |
| `.yk-cta-wrap`, `.yk-cta-btn`, `.yk-cta-{large\|medium\|small}`, `.yk-cta-{primary\|secondary}`, `.yk-cta-icon`, `.yk-cta-arrow`, `.yk-cta-note`, `.yk-cta-btn--disabled` | вывод `[yk_cta_button]` в calculator, steps, final_cta **и на legacy-страницах** | частично: `conversion.css` (7 правил: `.yk-cta-wrap`, `.yk-cta-btn`, `:hover`, `.yk-cta-secondary`, `.yk-cta-icon`, `.yk-cta-arrow`, `.yk-cta-note`) | **BRIDGE** в `main.css`; классов `.yk-cta-{size}`, `.yk-cta-primary`, `--disabled` нет нигде; `.yk-cta-secondary` и `:hover` — специфичность (0,2,0) |
| `.yk-btn` (`--primary`, `--outline`, `--link`, `--lg`) | hero, formats — **2 секции** | нет | `--dark/--sm/--md` — задел; `--primary` — жёлтая с тёмным текстом; `--outline` — рамка; `--link` — текстовая со стрелкой |
| `.yk-chip` | hero (`span`) — 1 секция | нет | `span` (статический) и `a` (ссылка), Q7; hover/focus — только `a.yk-chip` |
| `.yk-media`, `.yk-media--hero`, `.yk-media__img` | hero — 1 секция | нет | заглушка без картинки (текст, `aria-hidden`), `aspect-ratio`, `object-fit` |

| `.yk-content` | content_zone — 1 секция | нет | проза Gutenberg: без переопределения `.kb-*`; заголовки/ссылки/списки — только контекстно внутри `.yk-content` |
| `.yk-faq` (`__item`, `__q`, `__a`) | faq — 1 секция | нет | `details/summary`, маркер-псевдоэлемент, `[open]`, `summary > span` |

Не в partials (не блокируют CSS-этап): `.yk-breadcrumbs` (legacy `yk_city_breadcrumbs()`, стили есть в `conversion.css:455–463`), `.yk-related`/`.yk-chips`, `.yk-table`, `.yk-badge`, `.yk-field/.yk-input/.yk-select/.yk-textarea`, `.yk-icon*`, `.yk-faq__icon*` — задел (Q-CSS-7).

**Вывод по компонентам:** общий CSS-контракт нужен для 12 групп: контейнеры, `.yk-section`, `.yk-section-head`, `.yk-list`, `.yk-steps`, `.yk-callout`, `.yk-cta` + BRIDGE, `.yk-btn`, `.yk-chip`, `.yk-media`, `.yk-content`, `.yk-faq`. Остальные 40+ классов — секционные (уникальные для одной секции).

---

## 7. Калькулятор: границы вмешательства CSS

**Что находится в ведении плагина (не трогать):**
- всё внутри `#calc-yandex-eda` (инлайн `<style>`, `kurier-calculator.php:681–~800`): `--color-bg/-text/-surface/-white/-accent`, `--fs-*`, `--border-radius`, `.calculator__*`, `.dropdown*`, `.transport-button*`, `.slider__*`, `#income`, `.calc-btn`, `.note-text`, `.refferal-*` (31 класс);
- брейкпоинты плагина: `max-width: 820px` (`.calc-btn { display: none }`, стр. 793) и `max-width: 480px`;
- `.calc-btn--disabled` — **правил нет** (в плагине не оформлен);
- шрифты `YS Text` / `YS Geo` не подключены → fallback `Helvetica Neue`, Arial.

**Что оформляет тема (вне `#calc-yandex-eda`):**
| Селектор/класс | Что делает CSS |
|---|---|
| `.yk-calc-section` | padding/фон секции (`.yk-section` уже даёт ритм; при необходимости — фон `--yk-bg`) |
| `.yk-calc-shell` | панель-обёртка вокруг виджета: поверхность/рамка/радиус/padding (не внутри виджета) |
| `.yk-callout.yk-callout--warn` | предупреждение до виджета (общий компонент) |
| `.yk-calc-mobile-cta` | `display: none` по умолчанию; `display: block` при `@media (max-width: 820px)` (зеркалит брейкпоинт плагина, `.calc-btn` скрыт) |
| `.yk-cta` (внутри mobile CTA) | отступы/центрирование, `width:100%` кнопки на мобильном |
| `.yk-calc-note` | подпись-примечание под калькулятором (`--yk-fs-sm`, `--yk-ink-3`) |
| `.yk-section-head*` до калькулятора | общий компонент |

**Почему так:** ID-специфичность `#calc-yandex-eda` выше любых классовых правил темы; любое вмешательство внутрь виджета требует `!important` или ID-селекторов (запрещено DS §6.2). Поэтому визуальная интеграция достигается только внешними обёртками.

**Ограничение:** `.calc-btn--disabled` без стилей (неактивная кнопка плагина выглядит активной) — зона плагина; не исправлять в CSS (Q-CSS-12).

## 8. Локальный контент: два варианта разметки

| Вариант | Источник | Разметка | Что должен уметь CSS |
|---|---|---|---|
| **A (8A)** | ACF `city_local_requirements` (WYSIWYG, `wp_kses_post`) | произвольный HTML: `h2/h3/p/ul/ol/li/a/img` **без наших классов**; собственный `h2` секции не выводится | стилизовать прозу **только внутри `.yk-local`**: `.yk-local h2`, `.yk-local h3`, `.yk-local p`, `.yk-local ul/ol`, `.yk-local li`, `.yk-local a`, `.yk-local img` (или через `:where(.yk-local) :is(...)` для нулевой специфичности) |
| **B (8B)** | ACF `city_features`, `popular_areas`, `transport_features`, `local_examples` (по строкам) | собственный `h2` (без класса) + на каждое непустое поле `h3` (метка, без класса) + `ul.yk-list.yk-list--bullets > li.yk-list__item` | контекстные заголовки + общий компонент `.yk-list`; пустое поле → блок не выводится |
| пусто | 8A и все 8B пусты | partial не выводит ничего (секция скрывается реестром `yk_city_has_local_data`) | не требуется |

Правила: только контекстные селекторы; глобальные `h2/h3/ul/li` запрещены (DS §6.2, Q10); `.yk-section-head` в секции не используется; контент 8A может содержать `[yk_cta_button]` и любые блоки Gutenberg — не переопределять `.kb-*`.

## 9. FAQ: состояния и требования к CSS

- **Структура:** `section.yk-section.yk-faq-section` → `.yk-container` → `div.yk-section-head > h2.yk-section-head__title` → `div.yk-faq` → `details.yk-faq__item` → `summary.yk-faq__q > span` → `div.yk-faq__a > p`.
- **Сброс нативного маркера:** `summary { list-style: none; }`, `summary::-webkit-details-marker { display: none; }`; свой маркер — `summary::after` (или `::before`) с «+» в закрытом и «−» в открытом состоянии (`details[open] summary::after`), псевдоэлемент по RD-2 (SVG не используется).
- **Состояния:** закрыт (рамка `--yk-border`, фон `--yk-surface`), открыт `[open]` (рамка `--yk-accent`), `:hover` (лёгкий фон/рамка — без сдвигов), `:focus-visible` (кольцо `--yk-focus`).
- **Компоновка `summary`:** flex (`span` + маркер), `min-height` зоны нажатия ≥ 44–48 px, перенос текста на мобильных (DS §8 Mobile: padding 16 px).
- **Ответ:** `.yk-faq__a` padding, `p` внутри; `nl2br()` → возможны `<br>`, поэтому без `white-space: nowrap`; последний отступ `p` убрать.
- **Без JS**, работает нативно; `prefers-reduced-motion` — маркер не анимируется.
- **Количество:** 7 общих (Q1–Q7) + Q8 только Москва + 0…3 локальных. `__lead` в `.yk-section-head` отсутствует.

## 10. Адаптивная матрица

Источник: DS §8 (таблица брейкпоинтов) + §7.x (секционные указания) + токены `main.css` (clamp/медиа). XL (≥1280) отдельно не выделен, т.к. контейнер не растягивается.

| Элемент | Mobile ≤559 | Small 560–767 | Medium 768–1023 | Large 1024–1279 |
|---|---|---|---|---|
| Контейнер / гуттер | gutter 20 | gutter 20 | gutter 20 | gutter 32; max 1140 (`.yk-container--wide` 1240 — только calculator) |
| Ритм секций (`--yk-section-py`, clamp 40–76) | 40 | 40–46 | 46–61 (в DS §8 указано «56» — Q-CSS-10) | 61–76 |
| Hero (`.yk-hero`, без `.yk-section`) | 1 колонка: eyebrow → H1 (clamp 32→~37) → лид → чипы (перенос) → кнопки `width:100%` → медиа-заглушка под текстом (16/10) | 1 колонка; кнопки инлайн (`flex-wrap`, `width:auto`) | 2 колонки 58/42 (`@768`); медиа 4/3 | 2 колонки; gutter 32 |
| Calculator (`.yk-calc-section`) | `.yk-calc-shell` padding меньше; плагин сам → 1 колонка (`≤820`), `.calc-btn` скрыт → `.yk-calc-mobile-cta` видим | то же; mobile CTA видим | 768–820: плагин 1 колоночная, mobile CTA видим; 821–1023: плагин 2 колонки, mobile CTA скрыт | `.yk-container--wide`; mobile CTA скрыт |
| Formats (`.yk-formats__grid`) | 1 колонка | 2 (`minmax(240px,1fr)`) | 2 | 3 (`@1024`) |
| How-work / Steps (`ol.yk-steps`) | вертикальная лента: номер слева (44px), текст справа | лента | **конфликт:** §8 Medium — 3 колонки, §7.6 — только с ≥960 (Q-CSS-3) | 3 колонки с линией (≥960) |
| Conditions (`.yk-conditions__grid`) | 1 колонка, панели с разделителями | 1 колонка | 2×2 (`@768`) | 2×2 |
| Content-zone (`.yk-content`) | проза `--yk-measure` (68ch), сетки блоков — как задал редактор | то же | то же | то же |
| Audience (`.yk-audience__grid`) | 1 колонка | 2 (`@560`) | 2 | 2 (DS >2 не задаёт) |
| Local (`.yk-local`) | проза без колонок (8A или 8B) | то же | то же | то же |
| FAQ (`.yk-faq`) | `summary` padding 16px, перенос текста, зона нажатия ≥44 | то же | то же | без изменений |
| Final CTA (`.yk-final__panel`) | padding 24, H2 clamp (24), `.yk-cta` на всю ширину | кнопка `auto` | 2 колонки при ≥840 (Q-CSS-4) | 2 колонки; padding по `--yk-pad-card`/clamp |
| Шапка / подвал | Kadence — не переопределяем (§8) | | | |

**Элементы без однозначного адаптивного решения (нужны решения владельца или явная фиксация):**
1. Шаги: 3 колонки с 768 (DS §8) или с 960 (DS §7.6) — Q-CSS-3.
2. Final CTA: 2 колонки с 840 (только §8, в §7.10 не указано) — Q-CSS-4.
3. Отступы секций: 56 px в Medium против фактического clamp 46–61 — Q-CSS-10.
4. Hero без `.yk-section`: собственные вертикальные отступы в DS не заданы — Q-CSS-11.
5. Audience на Large: DS не задаёт >2 колонок; предлагается оставить 2.
6. Размеры H2/лида в DS §8 указаны как пиксели mobile (24/16), а токены clamp дают 24→26,4 и 17→17,5 — реализация по токенам, DS §8 трактовать как ориентир.
7. Padding FAQ и `.yk-calc-shell` на десктопе в DS не зафиксированы — на усмотрение реализации в рамках токенов (`--yk-pad-card`, `--yk-gap-card`).

## 11. Доступность (что учесть в CSS)

| Требование | Факт | Действие на CSS-этапе |
|---|---|---|
| `:focus-visible` | `main.css:206–210` — только под `.yk-scope`, которого пока нет в разметке | продублировать кольцо для интерактивных компонентов без привязки к `.yk-scope`: `.yk-btn:focus-visible`, `a.yk-chip:focus-visible`, `.yk-faq__q:focus-visible`, `.yk-cta-btn:focus-visible` (Q-CSS-1) |
| Контраст CTA | `conversion.css` — белый на `#FFD700` ≈1.5:1 (DS §3.5) | BRIDGE: тёмный текст на `--yk-accent` (Q-CSS-2) |
| Неактивная CTA | `span.yk-cta-btn.yk-cta-btn--disabled[aria-disabled="true"]` (affiliate.php:240) — стилей нет | `[aria-disabled="true"]`: `--yk-disabled-*`, `cursor: not-allowed`, без hover-сдвига; разметку не менять |
| Размеры нажатия | токены `--yk-btn-h` 48→52, `--yk-btn-h-lg` 56, `--yk-chip-h` 36, `--yk-field-h` 48, `--yk-icon` 20 | применить в `.yk-btn`, `.yk-cta-btn`, `.yk-faq__q` (≥44), `.yk-chip` |
| `prefers-reduced-motion` | в `main.css` отсутствует (DS §6.2 п.9, §8) | добавить блок, отключающий `transform`/`transition` у кнопок/карточек/маркера |
| Декоративные элементы | заглушка hero — `aria-hidden="true"` (hero.php:120) | стилизовать без фокуса; `.yk-step__num` — `aria-hidden` отдельной PHP-правкой (Q13) |
| Семантика | `section`, `article` (formats), вложенные `section` (conditions), `details/summary`, `ol/ul` | не использовать `list-style`-зависимые стили для `summary`; не менять `display` у `details` ломающим образом |
| Иерархия заголовков | H1 — только hero; H2 секций; H3/H4 внутри | CSS не влияет; проверить после интеграции |

## 12. Необходимые HTML/PHP-правки (не выполняются на CSS-этапе)

| # | Что | Где | Когда | Влияет на CSS? |
|---|---|---|---|---|
| 1 | Обёртка `<div class="yk-scope">` вокруг вывода секций | новая точка входа (`single-yc_city.php` / `yk_render_city_sections()`), Q9 | интеграционный этап | Да: BASE (font, box-sizing, media, `:focus-visible`) рассчитан на `.yk-scope` — до интеграции не применяется (Q-CSS-1) |
| 2 | `aria-hidden="true"` на `span.yk-step__num` (Q13) | `steps.php`, `how-work.php` | отдельная PHP-правка | Нет |
| 3 | Упоминания снятых классов `.yk-local__grid`, `__block`, `__fact`, `yk-local-faq` в PHPDoc (не в разметке) | `local.php:24–25` | косметика, по желанию | Нет |
| 4 | `yk_city_section_has_final_cta()` определена, но реестром не используется (`has_data = null`, D-1) | `inc/sections.php:212–228` | не блокер (оставить как helper или удалить позже) | Нет |
| 5 | Баннер `Stage 6.1 / rev 1.0` устарел | `main.css:1–18` | CSS-этап | Нет |
| 6 | Версии ассетов фиксированы (`yk-main-css` `0.1.0`) — при правках CSS не будет cache-busting | `inc/assets.php:26–31` | согласовать отдельно (PHP) | Косвенно (кэш браузера) |
| 7 | Иконка 🚀 и текст `.yk-cta-note` — запланированы к замене (O-6/GD-5) | `inc/affiliate.php:235–246` | отдельная задача | Нет: BRIDGE стилизует текущую разметку |
| 8 | `.yk-cta-wrap` имеет `margin:24px 0; text-align:center` в `conversion.css:7–10` | — | — | Учесть при BRIDGE (переопределение в `main.css`) |
| 9 | Буферный маркер `<!--yk-content-zone-...-->` — не класс | `content-zone.php:109` | — | Нет |

**Вывод:** ни одна PHP-правка не блокирует CSS-этап; критична только будущая обёртка `.yk-scope` (интеграция).

## 13. Рекомендуемый порядок CSS-реализации

Порядок по умолчанию (как в задании) подтверждается; уточнение — общий компонент `ol.yk-steps` реализуется в шаге общих компонентов (его используют две секции), а BRIDGE CTA — до секций, где рендерится шорткод.

| Шаг | Содержание | Зависит от | Проверка |
|---|---|---|---|
| 1. База | баннер, `prefers-reduced-motion`, ревизия токенов (без изменения значений) | — | визуальных изменений нет; `!important` = 0 |
| 2. Общие компоненты | `.yk-section-head`, `.yk-btn`, `.yk-chip`, `.yk-list`, `.yk-steps`/`.yk-step*`, `.yk-callout`, `.yk-media`, `.yk-cta`, **BRIDGE** `.yk-cta-*` + `[aria-disabled]` | Q-CSS-1, Q-CSS-2, Q-CSS-3 | legacy-страницы: меняется только CTA (если Q-CSS-2 = «да»); контраст ≥ AA; disabled не выглядит активным |
| 3. Hero | `.yk-hero*`, заглушка медиа | шаг 2 | 320–1440 без горизонтального скролла |
| 4. Calculator | только внешние обёртки (`.yk-calc-shell`, `.yk-calc-note`, `.yk-calc-mobile-cta`, `.yk-callout`) | шаг 2 | `#calc-yandex-eda` до/после идентичен; mobile CTA виден только ≤820 |
| 5. Formats | `.yk-formats__grid`, `.yk-format-card*` (3 модификатора, `h4`, `li`) | шаг 2 | 1→2→3 колонки |
| 6. How-work + Steps | секционные обёртки, `.yk-steps-section`, номера, московский шаг с `.yk-list`, `.yk-cta` | шаг 2, Q-CSS-3 | лента → колонки; якорь `#steps` |
| 7. Conditions | `.yk-conditions__grid`, `.yk-cond-panel*`, `.yk-callout` | шаг 2 | 1→2×2; маркер «✓» |
| 8. Content-zone + Local | `.yk-content` (проза), `.yk-local` (8A/8B, контекстные селекторы) | шаг 2 | Gutenberg-блоки не сломаны; `.kb-*` не затронуты |
| 9. Audience | `.yk-audience__grid`, `.yk-aud-tile*`, `h3` | шаг 2 | 1→2 колонки |
| 10. FAQ | `.yk-faq*`, `details/summary`, псевдо-маркер, `[open]` | шаг 2 | клавиатура, «+/−», переносы |
| 11. Final CTA | `.yk-final*`, тёмная панель, `.yk-cta`, disabled | шаг 2, Q-CSS-4 | контраст на `--yk-dark`; 2 колонки ≥840 |
| 12. Финальная проверка | вся страница 320/375/414/768/1024/1440; контраст; скриншоты; калькулятор | все шаги | критерии §15 |

## 14. Вопросы, требующие решения владельца

| ID | Вопрос | Рекомендация | Почему |
|---|---|---|---|
| **Q-CSS-1** | Компонентные правила писать с префиксом `.yk-scope` или без? До интеграции `.yk-scope` в разметке нет → BASE (`font`, `box-sizing`, `img`, `:focus-visible`) не применяется | BASE/проза/типографика — под `.yk-scope`; интерактивные компоненты (`:focus-visible`, кнопки, `summary`) — дублировать без scope, чтобы фокус был виден до/после интеграции | не потерять доступность; не плодить двойные правила для всего |
| **Q-CSS-2** | BRIDGE `.yk-cta-btn` применять сразу ко всем страницам (включая legacy, где тоже есть `.yk-cta-btn`) или только под `.yk-scope` (эффект — только на новой странице после интеграции)? | Применить без привязки к `.yk-scope` отдельным шагом: исправляет контраст 1.5:1 на всех страницах; зафиксировать визуальное изменение | `.yk-cta-btn` используется и в legacy-шаблоне/главной |
| **Q-CSS-3** | Шаги: 3 колонки с `≥960` (§7.6) или с `768` (§8 Medium)? | `≥960` по §7.6; §8 привести в соответствие | на 768–959 три колонки с номером 44px и заголовками тесны; §7.6 — более частное правило |
| **Q-CSS-4** | Final CTA: 2 колонки при `≥840` (есть только в §8, в §7.10 нет) | Подтвердить `≥840`; синхронизировать §7.10 | без решения CSS-этап не сможет выбрать компоновку |
| **Q-CSS-5** | `.yk-container--wide`: факт — только calculator; §5.1 упоминает hero и тёмную плашку | Зафиксировать факт (wide только calculator), PHP не менять | менять разметку ради документации не нужно |
| **Q-CSS-6** | 30 токенов в `main.css` не описаны в DS (line-height, weights, `--yk-*-bg/-border`, `--yk-btn-h/+lg`, `--yk-chip-h`, `--yk-field-h`, `--yk-icon`) | Считать деталями реализации; при желании дополнить DS отдельной таблицей | значения согласованы, конфликта нет |
| **Q-CSS-7** | Статус preview-компонентов: какие использовать как основу, какие — «задел» | Основа: `.yk-btn`, `.yk-chip`, `.yk-list`, `.yk-callout`, `.yk-section-head`, `.yk-container`, `.yk-scope`; задел (не реализовывать сейчас): `.yk-badge`, `.yk-table`, `.yk-field/.yk-input/.yk-select/.yk-textarea`, `.yk-icon*`, `.yk-faq__icon*`, `.yk-btn--secondary` | превью — черновик, в нём нет секционных стилей и есть отклонения (RD-2, Q8) |
| **Q-CSS-8** | Подтвердить, что preview не является источником истины и не копируется целиком | Подтвердить | конфликт с фактической разметкой и решениями Q2–Q14 |
| **Q-CSS-9** | Шрифты Golos Text: CSS-этап без шрифтов (fallback-стек `--yk-font`) | Да; подключение woff2 — отдельная задача; CSS не хардкодит файлы | DS §4.1, токен уже с fallback |
| **Q-CSS-10** | Отступы секций: DS §8 Medium «56px» vs фактический `clamp(40, 6vw, 76)` (46–61) | Оставить clamp (токен реализован и согласован), §8 поправить | менять значение токена без нужды не требуется |
| **Q-CSS-11** | `.yk-hero` не использует `.yk-section`; собственные вертикальные отступы в DS не заданы | Задать hero `padding-block` на базе `--yk-section-py` (например, `calc(var(--yk-section-py) * 0.75)` или отдельное clamp-значение) — выбрать на CSS-этапе | hero — первая секция; отступы влияют на «первый экран» |
| **Q-CSS-12** | `.calc-btn--disabled` внутри `#calc-yandex-eda` без стилей (плагин) | Не трогать; зафиксировать ограничение до отдельного согласованного патча плагина | ID-селекторы/`!important` запрещены |

## 15. Критерии приёмки CSS-этапа

1. **Покрытие:** все 74 эффективных класса partials + классы шорткода `.yk-cta-*` имеют правила в `main.css`; селекторы — только `.yk-*` (плюс контекстные внутри `.yk-local`, `.yk-content`, `.yk-cond-panel__list`, `.yk-format-card__list`, `.yk-how-work`, `.yk-audience`).
2. **Чистота:** `!important` = 0; нет `body`, `h1–h6`, `p`, `a`, `ul`, `li`, `input` как глобальных селекторов; нет правил для `.kb-*`, `.kadence-*`, `#calc-yandex-eda`, `.yc-*`, `.lc-spoiler`.
3. **Токены:** цвета/радиусы/отступы — только через `--yk-*`; нет новых hex вне `:root`.
4. **Адаптивность:** на 320, 375, 414, 768, 1024, 1440 px нет горизонтального скролла; колонки соответствуют §10 (с учётом решений Q-CSS-3, Q-CSS-4).
5. **Доступность:** контраст пар ≥ AA (кроме disabled); видимый `:focus-visible` у `.yk-btn`, `a.yk-chip`, `.yk-faq__q`, `.yk-cta-btn`; `aria-disabled` визуально неактивен; `prefers-reduced-motion` реализован; зона нажатия ≥44 px.
6. **Калькулятор:** внутренности `#calc-yandex-eda` не изменены (сравнение разметки/стилей до и после); `.yk-calc-mobile-cta` видим только ≤820 px; `.yk-calc-note` стилизован.
7. **FAQ:** нативный `<details>` работает с клавиатуры; нативный маркер скрыт; псевдо «+/−»; `[open]` выделен; `<br>` в ответах не ломает вёрстку.
8. **Local / content-zone:** проза 8A и Gutenberg-контент читаемы; блоки `.kb-*` не переопределены; пустые варианты не выводят пустых рамок.
9. **Legacy:** изменения на существующих страницах — только `.yk-cta-*` (если Q-CSS-2 = «да»); остальное визуально не меняется.
10. **Размер:** `main.css` ≤ 50 КБ несжатого (DS §9 п.9).
11. **Валидность:** CSS разбирается без ошибок (lint/парсер), нет дублей селекторов.
12. **Статика:** нет внешних зависимостей и `url()` на внешние домены; всё работает без JS (кроме калькулятора — он и так без AJAX).

## 16. Риски

| Риск | Причина | Мера |
|---|---|---|
| BRIDGE меняет legacy-страницы | `.yk-cta-btn` используется и на старых шаблонах | отдельный шаг, скриншоты до/после, фиксация в отчёте (Q-CSS-2) |
| Специфичность с `conversion.css` | равная специфичность, `main.css` грузится после | для `.yk-cta-secondary`, `:hover` — правила (0,2,0)+; проверить фактический рендер |
| Вмешательство в калькулятор | ID-стили внутри `#calc-yandex-eda` | стилизуем только внешние обёртки; не использовать `#calc-yandex-eda` в селекторах |
| `.yk-scope` появится позже | BASE не активен до интеграции | дублировать `:focus-visible` на компонентах (Q-CSS-1) |
| Проза Gutenberg в `.yk-content`/`.yk-local` | global styles и Kadence Blocks | контекстные селекторы, `:where()`, не трогать `.kb-*` |
| Рост CSS на 186 страниц | один `main.css` | ≤50 КБ, без дублирования; версионирование после согласования |
| Шрифты не подключены | fallback-стек уже/шире → переносы | тесты на fallback; подключение woff2 — отдельная задача (Q-CSS-9) |
| Пропущенные состояния | 11 секций, много условных ветвей | чек-лист состояний из §5; рендер Москвы и Казани + пустых полей |
| Кэш браузера | версия `yk-main-css` `0.1.0` | обновить версию при согласовании PHP-правки (§12 п.6) |
| Simply Static | инлайн-стили плагина и шорткоды | CSS локальный, без AJAX; проверить в экспорте позже |

## 17. Итог аудита

- **Вердикт:** `READY WITH DECISIONS` — база (токены, scope, container/section) готова; разметка 11 секций стабильна и синхронизирована с DS 1.1; предстоит реализовать 71 класс.
- **Решения до старта:** Q-CSS-2 (legacy CTA), Q-CSS-3 (шаги), Q-CSS-4 (final CTA 840) — блокирующие для конкретных шагов; Q-CSS-1, Q-CSS-5…Q-CSS-12 — желательно подтвердить до соответствующего шага.
- **Порядок:** §13 (12 шагов, каждый — только `main.css`, с проверкой и остановкой).

**Режим:** READ-ONLY соблюдён — PHP, CSS, JS, HTML preview, ACF, БД, настройки WordPress и архитектурные документы не изменялись; создан только этот отчёт. CSS-прототипы в рабочих файлах не создавались.


