# STAGE 3-04.6.1 — Аудит соответствия `DESIGN_SYSTEM_SPEC.md` фактической разметке секций

**Режим:** READ-ONLY (чтение PHP/CSS/документов, статические проверки, подсчёт классов). Дата: 19.12.2026.
**Предмет:** сопоставление `DESIGN_SYSTEM_SPEC.md` (§6.1–6.4, §7.1–§7.19, §8) с фактической HTML-разметкой 11 partials `template-parts/city/*.php` и фактическим CSS темы.

---

## 1. Цель и границы аудита

- Установить, где действующая дизайн-система совпадает с фактическим PHP-кодом, а где расходится.
- Перепроверить известные расхождения (`local.php` ↔ §7.8; `final-cta.php` ↔ §7.10; `faq.php` ↔ §7.9; `content-zone.php`; `calculator.php`; `hero.php`; `formats.php`).
- Классифицировать расхождения по D1–D5 и подготовить предложения по синхронизации документации.
- **Ничего не изменялось**: PHP, CSS, JS, `DESIGN_SYSTEM_SPEC.md`, ACF, БД, настройки WP, реестр секций и шаблон страницы — без изменений; CSS не разрабатывался.

---

## 2. Список проверенных файлов

**Документы** (`Референс/`): `DESIGN_SYSTEM_SPEC.md` (полностью, в т. ч. §1.4–1.5, §6.1–6.4, §7.1–7.19, §8, §11–12 — выборочно), `ARCHITECTURE_SPEC.md`, `STAGE3_04_2_ARCHITECTURE_DECISIONS.md`, `STAGE3_04_4_2_ARCHITECTURE_DECISIONS_FINAL.md`, `STAGE3_04_6_0_CITY_PAGE_INTEGRATION_READINESS.md`, отчёты реализации секций (3-04.5.1…3-04.5.11.1).

**PHP** (`wp-content/themes/kadence-child/template-parts/city/`): `hero.php`, `calculator.php`, `formats.php`, `how-work.php`, `conditions.php`, `steps.php`, `content-zone.php`, `audience.php`, `local.php`, `faq.php`, `final-cta.php`; дополнительно `inc/sections.php`, `inc/affiliate.php` (классы CTA-шорткода), `page-templates/page-city.php` (legacy, классы `.yc-*`/`.lc-spoiler`).

**CSS/превью:** `assets/css/main.css`, `assets/css/conversion.css`, `style.css`; `design-preview/design-system-preview.html`.

---

## 3. Общая оценка соответствия

- В 11 partials используется **71 уникальный `yk-*`-класс**.
- В проектном CSS (`main.css` + `conversion.css` + `style.css`) определены только **3**: `.yk-section`, `.yk-container`, `.yk-container--wide`.
- **21 класс** есть только в `design-preview` (`.yk-btn*`, `.yk-chip`, `.yk-callout*`, `.yk-cta`, `.yk-faq*`, `.yk-list*`, `.yk-section-head*`).
- **47 классов** не встречаются ни в CSS, ни в preview (все секционные классы, `.yk-hero*`, `.yk-formats*`, `.yk-cond-panel*`, `.yk-step*`, `.yk-aud-*`, `.yk-local`, `.yk-final*`, `.yk-content*`, `.yk-steps*`, `.yk-media*`, `.yk-calc-shell/note/mobile-cta` и др.).
- Структурно **9 из 11 секций** в целом соответствуют своим разделам §7 (с локальными расхождениями в деталях), **`how-work` не описан в §7 вообще**, **`local` содержит разметку, отличную от §7.8** (уже зафиксировано ранее), **`content-zone` имеет недокументированную обёртку `.yk-content-zone`**.
- Спецификация в основном описывает *идеальную* разметку (ранние планы), а реализация — результат последующих утверждённых решений (FAQ RD-2/RD-4, local Q3–Q5, audience Q2, final GD-1…GD-4). Это **D1 (документация устарела)** в большинстве случаев; для части пунктов нужно решение владельца (D2/D4).

## 4. Таблица аудита всех 11 секций

> **Положение:** у всех 11 секций порядок соответствует фиксированному (§6.1, реестр `inc/sections.php:50–62`: hero 1 → … → final_cta 11). Сами partials порядок не задают — он определяется реестром. Ниже «№» = позиция в реестре.

| № | Секция | Внешний тег | Контейнер | Заголовок | Внутренние элементы | Спека | Расхождения |
|---|---|---|---|---|---|---|---|
| 1 | hero | `<section class="yk-hero yk-hero--city">` — **без `.yk-section`** (соответствует §7.2) | `.yk-container` → `.yk-hero__grid` → `__body` / `__media` | **H1** `h1.yk-hero__title` (через `yk_city_get_h1( $city )`) | `p.yk-hero__eyebrow`; `p.yk-hero__lead` (`nl2br(esc_html)`); `div.yk-hero__chips > span.yk-chip`; `div.yk-hero__actions > a.yk-btn.yk-btn--primary.yk-btn--lg` (#calc) и `a.yk-btn.yk-btn--outline.yk-btn--lg` (#steps); `div.yk-hero__media > div.yk-media.yk-media--hero > img.yk-media__img` или заглушка `<div class="yk-media yk-media--hero" aria-hidden="true">` | §7.2, §7.1, §7.15, §7.17 | **D1-10** (`__meta` отсутствует), **D2-01** (`yk-chip` — `<span>`, а не ссылка §7.15) |
| 2 | calculator | `<section class="yk-section yk-calc-section" id="calc">` | `.yk-container.yk-container--wide` | `div.yk-section-head` → `h2.yk-section-head__title` + `p.yk-section-head__lead` | `div.yk-calc-shell`: `div.yk-callout.yk-callout--warn > div.yk-callout__text` → `[yandex_calc]` (плагин, `#calc-yandex-eda`) → `div.yk-cta.yk-calc-mobile-cta` (усл.) → 5× `<h3>` (без классов) + 3× `ul.yk-list.yk-list--bullets > li.yk-list__item` + `<p>` → `p.yk-calc-note` | §7.3 | **D1-01** (в спеке нет callout, h3-блоков/списков, расположения `.yk-calc-note`) |
| 3 | formats | `<section class="yk-section yk-formats">` | `.yk-container` | `.yk-section-head` (`h2` + `p.yk-section-head__lead`) | `div.yk-formats__grid` → 3× `<article class="yk-format-card yk-format-card--walk\|bike\|car">`: `h3.yk-format-card__title`, `<p>` (описание), `<h4>Что нужно</h4>` + `ul.yk-format-card__list > li`, `<h4>Ограничения</h4>` + `ul.yk-format-card__list > li`; после сетки `<p>` (скидки); при `$calc_enabled`: `<p>` + `<p><a class="yk-btn yk-btn--link" href="#calc">…</a></p>` | §7.4 | **D1-02** (нет `__icon`/`__rate`; фактическая анатомия карточки и абзацы не описаны) |
| 4 | how_work | `<section class="yk-section yk-how-work">` | `.yk-container` | `.yk-section-head` (`h2` + `lead`) | `<ol class="yk-steps">` → `<li class="yk-step">`: `<span class="yk-step__num">`, `h3.yk-step__title`, `p.yk-step__text`; после списка `<p>` (примечание, **без класса**) | **§7 — нет раздела** (только §6.1:330, §7.19:481); используется компонент §7.6 | **D1-08** (секция не описана; общий компонент `.yk-steps`; безымянный `<p>`) |
| 5 | conditions | `<section class="yk-section yk-conditions" id="conditions">` | `.yk-container` | `.yk-section-head` (`h2` + `lead`) | `div.yk-conditions__grid` → `<section class="yk-cond-panel">`: `h3.yk-cond-panel__title`, `ul.yk-cond-panel__list > li` (без классов); после — `div.yk-callout`: `p.yk-callout__title`, `p.yk-callout__text` | §7.5 (+ §7.13) | **D1-03** (`--accent` нет; callout не описан в §7.5), **D5-01** (вложенные `<section>`) |
| 6 | steps | `<section class="yk-section yk-steps-section" id="steps">` | `.yk-container` | `.yk-section-head` (`h2` + `lead`) | `<ol class="yk-steps">` → `<li class="yk-step">`: `span.yk-step__num`, `h3.yk-step__title`, `p.yk-step__text` (+ у московского шага `ul.yk-list.yk-list--bullets > li.yk-list__item`); `div.yk-callout > p.yk-callout__text`; `div.yk-cta` (шорткод) | §7.6 (+ §7.13, §7.1) | Структурных нет; **D5-04** (нумерация дублируется `<ol>` и `__num`) |

| 7 | content_zone | `<section class="yk-section yk-content-zone">` | `.yk-container` | **нет собственного заголовка** (контракт: контент может содержать свои H2/H3) | `div.yk-content` → вывод `the_content()` (Gutenberg/Kadence Blocks; сейчас `post_content` пуст — секция не выводится) | §6.4, §6.1 (только `.yk-content`) | **D1-09** (`.yk-content-zone` и обёртки `section`+`.yk-container` не описаны) |
| 8 | audience | `<section class="yk-section yk-audience">` | `.yk-container` | `.yk-section-head` (`h2` + `lead`) | `<h3>` (заголовок группы, без класса) → `div.yk-audience__grid` → `div.yk-aud-tile`: `h4.yk-aud-tile__title`, `p.yk-aud-tile__text`; затем `<h3>` («Скорее не подойдёт…») → `ul.yk-list.yk-list--bullets > li.yk-list__item` | §7.7 | **D1-04** (`__icon` нет; группы/`h4`/список ограничений не описаны) |
| 9 | local | `<section class="yk-section yk-local">` | `.yk-container` | (A) H2 внутри HTML поля 8A; (B) собственный `<h2>` (без класса), если 8A пусто | без `.yk-section-head`: (A) HTML 8A из ACF (`h2/h3/p/ul/li` без классов); (B) на каждое непустое поле 8B — `<h3>` (без класса) + `ul.yk-list.yk-list--bullets > li.yk-list__item` | §7.8 | **D1-05** — фактическая разметка **не соответствует** §7.8 (нет `.yk-local__grid`, `__block`, `__fact`, `.yk-local-faq`) |
| 10 | faq | `<section class="yk-section yk-faq-section">` | `.yk-container` | `div.yk-section-head` → `h2.yk-section-head__title` | `div.yk-faq` → `details.yk-faq__item`: `summary.yk-faq__q > span` (RD-4), `div.yk-faq__a > p` | §7.9 (+ §6.1, §7.16) | **D1-06** (обёртки `.yk-faq-section`/`.yk-section-head`/`.yk-faq` и `<span>` в `summary` не описаны) |
| 11 | final_cta | `<section class="yk-section yk-final">` | `.yk-container` | `<h2>` **без класса** внутри `.yk-final__panel` | `div.yk-final__panel`: `p.yk-final__lead`, `div.yk-cta` → вывод `[yk_cta_button]` (`.yk-cta-wrap.yk-cta-large` → `.yk-cta-btn…` / `--disabled`), `p.yk-final__disclaimer` | §7.10 (+ §7.1, §1.5) | **D1-07** (`.yk-container` не показан в цепочке §7.10; кнопка — `.yk-cta` + legacy-классы шорткода, а не `.yk-btn--primary`) |

**Итог §4:** порядок — 11/11; внешние обёртки `.yk-section` — 10/11 (hero по §7.2 без него); `.yk-container` — 11/11; `.yk-section-head` — 7/11; H2 — 9/11 (нет у hero — там H1 — и content_zone); полное структурное совпадение со спекой — у `steps`, `faq`, `final_cta` (с оговорками D1-06/D1-07), у остальных — локальные расхождения (§10).

---

## 5. Подробный перечень фактических CSS-классов каждой секции

*(Извлечено из PHP-кода; 71 уникальный `yk-*`-класс. «dynamic» — модификатор подставляется из массива.)*

| Секция | Классы (фактически в разметке) | Кол-во |
|---|---|---|
| hero | `yk-hero`, `yk-hero--city`, `yk-container`, `yk-hero__grid`, `yk-hero__body`, `yk-hero__eyebrow`, `yk-hero__title`, `yk-hero__lead`, `yk-hero__chips`, `yk-chip`, `yk-hero__actions`, `yk-btn`, `yk-btn--primary`, `yk-btn--lg`, `yk-btn--outline`, `yk-hero__media`, `yk-media`, `yk-media--hero`, `yk-media__img` | 19 |
| calculator | `yk-section`, `yk-calc-section`, `yk-container`, `yk-container--wide`, `yk-section-head`, `yk-section-head__title`, `yk-section-head__lead`, `yk-calc-shell`, `yk-callout`, `yk-callout--warn`, `yk-callout__text`, `yk-cta`, `yk-calc-mobile-cta`, `yk-list`, `yk-list--bullets`, `yk-list__item`, `yk-calc-note` | 17 |
| formats | `yk-section`, `yk-formats`, `yk-container`, `yk-section-head`, `yk-section-head__title`, `yk-section-head__lead`, `yk-formats__grid`, `yk-format-card`, `yk-format-card--walk` / `--bike` / `--car` (dynamic), `yk-format-card__title`, `yk-format-card__list`, `yk-btn`, `yk-btn--link` | 12 static + 3 dynamic |
| how_work | `yk-section`, `yk-how-work`, `yk-container`, `yk-section-head`, `yk-section-head__title`, `yk-section-head__lead`, `yk-steps`, `yk-step`, `yk-step__num`, `yk-step__title`, `yk-step__text` (+ `<p>` без класса) | 11 |
| conditions | `yk-section`, `yk-conditions`, `yk-container`, `yk-section-head`, `yk-section-head__title`, `yk-section-head__lead`, `yk-conditions__grid`, `yk-cond-panel`, `yk-cond-panel__title`, `yk-cond-panel__list`, `yk-callout`, `yk-callout__title`, `yk-callout__text` | 13 |
| steps | `yk-section`, `yk-steps-section`, `yk-container`, `yk-section-head`, `yk-section-head__title`, `yk-section-head__lead`, `yk-steps`, `yk-step`, `yk-step__num`, `yk-step__title`, `yk-step__text`, `yk-list`, `yk-list--bullets`, `yk-list__item`, `yk-callout`, `yk-callout__text`, `yk-cta` | 17 |
| content_zone | `yk-section`, `yk-content-zone`, `yk-container`, `yk-content` | 4 |
| audience | `yk-section`, `yk-audience`, `yk-container`, `yk-section-head`, `yk-section-head__title`, `yk-section-head__lead`, `yk-audience__grid`, `yk-aud-tile`, `yk-aud-tile__title`, `yk-aud-tile__text`, `yk-list`, `yk-list--bullets`, `yk-list__item` | 13 |
| local | `yk-section`, `yk-local`, `yk-container`, `yk-list`, `yk-list--bullets`, `yk-list__item` (плюс `h2/h3` без классов; HTML 8A — без классов) | 6 |
| faq | `yk-section`, `yk-faq-section`, `yk-container`, `yk-section-head`, `yk-section-head__title`, `yk-faq`, `yk-faq__item`, `yk-faq__q`, `yk-faq__a` | 9 |
| final_cta | `yk-section`, `yk-final`, `yk-container`, `yk-final__panel`, `yk-final__lead`, `yk-cta`, `yk-final__disclaimer` (+ классы шорткода: `.yk-cta-wrap`, `.yk-cta-large`, `.yk-cta-btn`, `.yk-cta-primary`, `.yk-cta-btn--disabled`, `.yk-cta-icon`, `.yk-cta-arrow`, `.yk-cta-note`; при активном URL — только CTA без `--disabled`) | 7 (+8 шорткода) |
| **Всего** | объединение уникальных: **71** | — |

## 6. Таблица CSS-покрытия

Проверено: `main.css` (TOKENS/BASE/LAYOUT), `conversion.css` (legacy `.yc-*`, `.yk-cta-*`), `style.css` (метаданные), `design-preview/design-system-preview.html` (демо-компоненты).

| Секция | Всего классов | В проектном CSS | Только в preview | Нигде (ни CSS, ни preview) |
|---|---:|---:|---:|---:|
| hero | 19 | 1 (`yk-container`) | 5 (`yk-btn`, `--primary`, `--outline`, `--lg`, `yk-chip`) | 13 |
| calculator | 17 | 3 (`yk-section`, `yk-container`, `yk-container--wide`) | 10 | 4 |
| formats | 12 (+3 dynamic) | 2 | 5 | 5 (+3 модификатора) |
| how_work | 11 | 2 | 3 | 6 |
| conditions | 13 | 2 | 6 | 5 |
| steps | 17 | 2 | 9 | 6 |
| content_zone | 4 | 2 | 0 | 2 |
| audience | 13 | 2 | 6 | 5 |
| local | 6 | 2 | 3 | 1 |
| faq | 9 | 2 | 6 | 1 |
| final_cta | 7 (+~8 шорткода) | 2 | 1 | 4 |
| **Уникальных всего** | **71** | **3** | **21** | **47** |

- **В проектном CSS (3):** `.yk-section`, `.yk-container`, `.yk-container--wide`. Дополнительно в `main.css` определены `.yk-scope`, `.yk-visually-hidden`, `.yk-grid`, `.yk-stack`, но в partials они **не используются**.
- **Только в preview (21):** `yk-btn`, `yk-btn--lg`, `yk-btn--link`, `yk-btn--outline`, `yk-btn--primary`, `yk-callout`, `yk-callout__text`, `yk-callout__title`, `yk-callout--warn`, `yk-chip`, `yk-cta`, `yk-faq`, `yk-faq__a`, `yk-faq__item`, `yk-faq__q`, `yk-list`, `yk-list__item`, `yk-list--bullets`, `yk-section-head`, `yk-section-head__lead`, `yk-section-head__title`.
- **Нигде (47):** `yk-audience`, `yk-audience__grid`, `yk-aud-tile`, `yk-aud-tile__text`, `yk-aud-tile__title`, `yk-calc-mobile-cta`, `yk-calc-note`, `yk-calc-section`, `yk-calc-shell`, `yk-conditions`, `yk-conditions__grid`, `yk-cond-panel`, `yk-cond-panel__list`, `yk-cond-panel__title`, `yk-content`, `yk-content-zone`, `yk-faq-section`, `yk-final`, `yk-final__disclaimer`, `yk-final__lead`, `yk-final__panel`, `yk-format-card`, `yk-format-card__list`, `yk-format-card__title`, `yk-formats`, `yk-formats__grid`, `yk-hero`, `yk-hero__actions`, `yk-hero__body`, `yk-hero__chips`, `yk-hero__eyebrow`, `yk-hero__grid`, `yk-hero__lead`, `yk-hero__media`, `yk-hero__title`, `yk-hero--city`, `yk-how-work`, `yk-local`, `yk-media`, `yk-media__img`, `yk-media--hero`, `yk-step`, `yk-step__num`, `yk-step__text`, `yk-step__title`, `yk-steps`, `yk-steps-section` (+3 динамических модификатора `yk-format-card--walk/bike/car`).
- Классы, описанные **только в документации** (нет ни в partials, ни в CSS/preview): `.yk-section-head__eyebrow`, `.yk-section-head--center`, `.yk-section-head--row` (§7.16), `.yk-btn--dark`, `.yk-btn--sm`, `.yk-btn--md` (§7.1), `.yk-step__time` (§7.6), `.yk-cta__note` (§7.1 — фактически шорткод выводит `.yk-cta-note`), `.yk-local__grid`, `__block`, `__fact`, `.yk-local-faq` (§7.8), `yk-cond-panel--accent` (§7.5), `yk-format-card__icon`, `__rate` (§7.4), `yk-aud-tile__icon` (§7.7), `yk-hero__meta` (§7.2), `.yk-related`, `.yk-chips`, `.yk-breadcrumbs*`, `.yk-table*`, `.yk-badge` (§7.11–7.15, вне 11 секций).
- **Важно для CSS:** `.yk-cta-btn--disabled` и `.yk-cta-large|medium|small` — стилей нет (§1.5:99–100): неактивная кнопка CTA визуально выглядит активной. Касается `calculator` (mobile CTA), `steps`, `final_cta`.

## 7. Проверка общих компонентов

| Компонент / элемент | Где фактически используется | Спека | Вывод |
|---|---|---|---|
| `.yk-section` | 10/11: calculator, formats, how_work, conditions, steps, content_zone, audience, local, faq, final_cta | §6.1 LAYOUT | Hero по §7.2 намеренно без `.yk-section` (`.yk-hero` — самостоятельная секция) — согласовано |
| `.yk-container` | 11/11 (по 1 на секцию; у hero — 1) | §6.1 | Единообразно; `.yk-container--wide` — только calculator (§7.3) ✓ |
| `.yk-section-head` (`__title` h2 + `__lead` p) | 7/11: calculator, formats, how_work, conditions, steps, audience, faq | §7.16 «Где: все секции» | Фактически не у hero (H1), content_zone (нет заголовка), local (свой `<h2>`/8A), final_cta (h2 в панели). Формулировку §7.16 нужно уточнить (D1-12) |
| `h2.yk-section-head__title` | те же 7 секций | §7.16 | Единообразно ✓ |
| H2 вне `.yk-section-head` | local (`<h2>` без класса), final_cta (`<h2>` в `.yk-final__panel`) | — | Нужны контекстные селекторы (D4-02) |
| H3 | formats (`yk-format-card__title`), how_work/steps (`yk-step__title`), conditions (`yk-cond-panel__title`), audience (группы — без класса), local (8B — без класса; 8A — HTML ACF), calculator (5× `<h3>` без класса) | частично | Смешанные: с классами (карточки/шаги/панели) и «голые» (calculator/local/audience) → D4-02 |
| H4 | formats («Что нужно»/«Ограничения» — без класса), audience (`h4.yk-aud-tile__title`) | частично | Не описаны в §7.4/§7.7 (D1-02, D1-04) |
| Кнопки `.yk-btn` | hero (`--primary`, `--outline`, `--lg`), formats (`--link`) | §7.1 | Соответствует; `.yk-btn--link` — ссылка внутри `<p>` (D5-02) |
| CTA `.yk-cta` + шорткод | calculator (`.yk-cta.yk-calc-mobile-cta`), steps (`.yk-cta`), final_cta (`.yk-cta`) | §7.1, §7.3, §7.6, §7.10 | Внутри — legacy-классы шорткода (`.yk-cta-wrap`, `.yk-cta-btn*`); §7.1 предусматривает BRIDGE; канон подписи — D4-03 |
| `.yk-chip` | hero — **`<span>`** (статические триггеры) | §7.15: «кликабельная пилюля-ссылка» | Расхождение семантики (D2-01) |
| `.yk-list` (`--bullets`, `__item`) | calculator (3 списка), steps (список московского шага), audience (ограничения), local (8B) | только §7.8:423 (отдельного §7 нет) | Нужен раздел компонента (D1-11); в conditions/formats списки — собственные классы с «голыми» `<li>` (D4-04) |
| `ol.yk-steps` / `li.yk-step` | how_work, steps | §7.6 (компонент `.yk-steps`) | Переиспользование корректно; раздела для how_work в §7 нет (D1-08) |
| `.yk-callout` | calculator (`--warn`, только `__text`), steps (без модификатора, `__text`), conditions (`__title` + `__text`) | §7.13 (модификаторы `--info/--warn/--success/--note`; `__icon`, `__title`, `__text`) | Иконок нет; наборы детей различаются; `__title` — `<p>`; в §7.3/§7.5/§7.6 callout не упомянут (только §7.13) |
| «Карточки» | `.yk-format-card` (`<article>`), `.yk-aud-tile` (`<div>`), `.yk-cond-panel` (`<section>`), `.yk-step` (`<li>`) | разные § | Разные элементы для карточко-подобных сущностей — допустимо, но CSS должен нормализовать (D5-01) |
| `.yk-media` | hero: `div.yk-media.yk-media--hero > img.yk-media__img` или заглушка `div[aria-hidden]` | §7.17 | Соответствует; `--16x9/--square` не используются |
| `.yk-scope` | **0/11** | §6.1 BASE: box-sizing/focus-visible «внутри .yk-scope» | Ни один шаблон не оборачивает вывод в `.yk-scope` (`main.css:169`: «no template uses this class yet») — вопрос для CSS-этапа (D4-01) |
| `.yk-visually-hidden`, `.yk-grid`, `.yk-stack` | 0/11 | §6.1 | Определены в CSS, в разметке не используются — задел |

## 8. Проверка семантики и доступности (статически)

> Выводы сделаны по коду; фактическая доступность не проверялась в браузере/скринридере.

| Аспект | Факт | Оценка |
|---|---|---|
| Иерархия H1/H2/H3/H4 | H1 — только `hero.php:89`; H2 — 9 секций (в т. ч. `h2.yk-section-head__title` ×7; `local` и `final` — без класса); H3 — внутри секций; H4 — `formats` (h4 внутри карточек), `audience` (`h4.yk-aud-tile__title`); `content_zone` — без собственных заголовков | В целом корректная иерархия; `formats`: h2 → h3 → h4 ✓; `audience`: h3 (группа) → h4 (плитка) ✓. Исключение — `local`: заголовки 8A задаёт редактор в ACF (сейчас H2 + H3) |
| Секции/лендмарки | Все секции — `<section>` (11/11); `<main>`/`<article>` даёт будущая обёртка шаблона (в partials отсутствуют — 3-04.6.0). В `conditions` — вложенные `<section class="yk-cond-panel">` (5 панелей) внутри секции | Допустимо: у каждой панели есть `h3`; альтернатива `div`/`article` — D5-01 |
| `<article>` | `formats`: `<article class="yk-format-card">` с `h3` | Семантически допустимо |
| `<details>/<summary>` (FAQ) | `faq.php:107–110`: `details.yk-faq__item` → `summary.yk-faq__q` (первый потомок, внутри `<span>`) → `div.yk-faq__a > p` | Нативно, без JS; корректно; маркер — псевдоэлемент (RD-2, CSS) |
| Списки | `ol.yk-steps` (how_work, steps); `ul.yk-list.yk-list--bullets` c `li.yk-list__item` (calculator, steps, audience, local); `ul.yk-cond-panel__list` и `ul.yk-format-card__list` с «голыми» `<li>` | Семантика корректна; разнобой классов `li` — D4-04 |
| Нумерация шагов | `<ol>` нумерует + визуальный `span.yk-step__num` дублирует номер | Возможное двойное чтение скринридером; рекомендация — `aria-hidden="true"` на `__num` (D5-04) |
| Кнопки/CTA | `.yk-btn` — `<a href="#calc|#steps">` (hero) и `<a href="#calc">` (formats); CTA шорткода: активная — `<a target="_blank" rel="nofollow sponsored noopener" data-event="affiliate_click">`; неактивная — `<span class="yk-cta-btn … yk-cta-btn--disabled" aria-disabled="true">` без `href` | Активные — корректно; неактивная — `aria-disabled`, не фокусируется (ожидаемо) |
| Иконки | В partials иконок нет (0 `<svg>`); `🚀` приходит из шорткода (`inc/affiliate.php:235,241,243`) без `aria-hidden` | Косметика/O-6 (D4-03); эмодзи может озвучиваться |
| Медиа-hero | `img.yk-media__img` — `alt` из ACF (или название города), `width/height` при наличии; заглушка `<div class="yk-media yk-media--hero" aria-hidden="true">Изображение города</div>` | alt есть; заглушка скрыта от AT — осознанно (D5-05) |
| Заголовки-подписи | `p.yk-hero__eyebrow`; `p.yk-callout__title` (conditions) — выглядит как заголовок, но `<p>` | Допустимо; элемент в спеке не зафиксирован (D5-03) |
| Фокус | `:focus-visible` в `main.css:206–207` — только под `.yk-scope` (в partials 0, D4-01); у `<summary>` и ссылок — браузерный outline | CSS-этапу предусмотреть `.yk-faq__q:focus-visible`, кнопки, ссылки |
| Якоря-цели | `id="calc"` (calculator:100), `id="steps"` (steps:134), `id="conditions"` (conditions:148) — уникальны; ссылки на них условны (D-2: hero 105,108; formats 133; steps 102) | Корректно |
| `content_zone` | `<section class="yk-section yk-content-zone">` без заголовка; содержимое — `the_content()` | Секция без доступного имени (generic); по контракту собственного заголовка нет — допустимо |

## 9. Проверка городских и условных вариантов

| Секция | Состояния по коду | Городские варианты | Требует CSS | Требует визуальной проверки |
|---|---|---|---|---|
| hero | Изображение: `img` или заглушка `.yk-media`; `__actions` скрывается целиком, если недоступны и `calculator`, и `steps` (102, 111); `__lead` — только при непустом `city_intro` (92) | Одинаково (город — в H1/eyebrow) | Заглушка vs `img`; скрытие `__actions`; `--city` | Да (2 колонки ≥768, медиа 42%) |
| calculator | Нет `[yandex_calc]` → `return` (36–38); CTA mobile — если есть шорткод (116–120); `.yk-callout--warn` — всегда | Одинаково | `.yk-calc-mobile-cta` только ≤820; `--disabled` CTA | Да |
| formats | `$calc_enabled=false` → блок «Посчитать доход…» не выводится (131–134); карточек фикс. 3 | Москва: доп. тексты в карточках (без классов) | Нет классов под Москву | Да (1→2→3 колонки) |
| how_work | Всегда (статический список) | Одинаково | — | Да (лента → 3 колонки ≥960) |
| conditions | Панель пропускается, если `items` пуст (158–160); часть пунктов — только Москва; отсылки к `content_zone/steps/local` — по доступности секций | Москва: возраст, КИС, «Стабильный доход» | Вложенный `section.yk-cond-panel`; сетка 1→2 | Да |
| steps | Москва: 4-й шаг (КИС) + список; список в шаге — при наличии; ссылка `#conditions` — по доступности; `callout` — всегда; `div.yk-cta` — только если шорткод отдал HTML (165–169) | Москва/остальные | `yk-cta` может отсутствовать | Да |
| content_zone | Только при непустом `post_content` (сейчас пуст → секции нет) | Нет | `.yk-content` (проза) | Да (при появлении контента) |
| audience | Всегда | Одинаково | — | Да (1→2 колонки) |
| local | A: 8A HTML (Москва); B: только 8B → свой H2; C: пусто → пустой вывод | Москва — 8A; остальные — пусто (секция скрыта реестром) | HTML 8A без классов → стилизация через `.yk-local` | Да |
| faq | Пусто → `return` (92–94) | Москва: + Q8 (69–74) | `details[open]`, маркер | Да |
| final_cta | `$cta_html` пуст (нет шорткода) → нет `.yk-cta`, остальные блоки остаются; при пустом `yk_workle_url` — неактивный `<span>` (D-1) | Одинаково (текст «в вашем городе») | `.yk-cta-btn--disabled` (стилей нет!), тёмная панель, mobile full-width | Да |

**Вывод:** CSS-состояния, которые нужно предусмотреть: заглушка медиа vs `img` (hero), скрытие `__actions`/отсутствие `.yk-cta` (без пустых «дыр»), `[open]` у FAQ, `--disabled` у CTA-шорткода, `.yk-calc-mobile-cta` только ≤820, отсутствие секций (не ломает отступы соседних). Городских CSS-вариантов разметка не содержит (Москва/регионы различаются только текстами).

## 10. Реестр расхождений D1–D5

### D1 — документация устарела (обновить `DESIGN_SYSTEM_SPEC.md`)

| ID | Файл и место (PHP) | Раздел DS | Фактическое состояние | Направление решения | Влияние на CSS |
|---|---|---|---|---|---|
| **D1-01** | `calculator.php:108–151` | §7.3 (стр. 397–398) | Внутри `.yk-calc-shell`: `.yk-callout.yk-callout--warn > __text` (до шорткода), шорткод, `div.yk-cta.yk-calc-mobile-cta`, 5 `<h3>` (без классов) + 3 × `ul.yk-list.yk-list--bullets > li.yk-list__item` + `<p>`, и только в конце `p.yk-calc-note`. DS: «shell → шорткод → .yk-calc-note» | Обновить §7.3: callout-warn, h3-блоки с `.yk-list`, место `.yk-calc-note`, мобильная CTA | CSS: `.yk-calc-shell h3`, `.yk-calc-shell > p`, `.yk-callout--warn`, `.yk-calc-note` |
| **D1-02** | `formats.php:106–134` | §7.4 (стр. 402) | `<article class="yk-format-card yk-format-card--{walk|bike|car}">` → `h3.yk-format-card__title` → `<p>` → `<h4>Что нужно</h4>` + `ul.yk-format-card__list > li` → `<h4>Ограничения</h4>` + `ul… > li`. Нет `__icon` и `__rate`. После сетки — `<p>` (скидки); при `$calc_enabled` — `<p>` + `<p><a class="yk-btn yk-btn--link" href="#calc">` | Убрать `__icon`/`__rate`; описать анатомию (article, h4, два списка, абзацы, `yk-btn--link`) | CSS: `.yk-format-card` (article), `h4` в карточке, `__list`, `--walk/--bike/--car`, ссылка-кнопка |
| **D1-03** | `conditions.php:156–175` | §7.5 (стр. 407) | Панели — `<section class="yk-cond-panel">` c `h3.yk-cond-panel__title` и `ul.yk-cond-panel__list > li`; `--accent` нет; после сетки — `div.yk-callout` (`p.yk-callout__title` + `p.yk-callout__text`) | Убрать `--accent`; описать callout и панель; «✓» — CSS-маркер | CSS: `.yk-cond-panel` (section), `__list li`, `.yk-callout` |
| **D1-04** | `audience.php:97–113` | §7.7 (стр. 417) | Нет `__icon`. Фактически: `<h3>` (группа) → `.yk-audience__grid` → `div.yk-aud-tile` (`h4.yk-aud-tile__title`, `p.yk-aud-tile__text`); затем `<h3>` («Скорее не подойдёт…») + `ul.yk-list.yk-list--bullets > li.yk-list__item` | Убрать `__icon` (решение Q2); добавить группы h3, h4, список ограничений | CSS: `h3` внутри `.yk-audience`, `.yk-aud-tile`, `.yk-list` |
| **D1-05** | `local.php:86–105` | §7.8 (стр. 421–424) | Нет `.yk-local__grid`, `__block`, `__fact`, `.yk-local-faq`. Фактически: `section.yk-section.yk-local > .yk-container` → (A) HTML 8A из ACF без классов / (B) `<h2>` без класса → на каждое 8B-поле `<h3>` без класса + `ul.yk-list.yk-list--bullets > li.yk-list__item` | Переписать §7.8 под факт (решения 3-04.5.9.0 Q3/Q4/Q5); факты/`local-faq` не используются | CSS: 8A-HTML через `.yk-local` (h2/h3/p/ul/li), `.yk-local h3`, `.yk-list` |
| **D1-06** | `faq.php:98–110` | §7.9 (стр. 426–435) | `section.yk-section.yk-faq-section > .yk-container > .yk-section-head (h2.yk-section-head__title)` → `div.yk-faq` → `details.yk-faq__item` → `summary.yk-faq__q > span` → `div.yk-faq__a > p`. В §7.9 нет `.yk-faq-section`, `.yk-section-head`, `.yk-faq`, `<span>` | Обновить §7.9: обёртки + `<span>` (RD-4); маркер — псевдоэлемент (RD-2) | CSS: `.yk-faq` (контейнер; стили есть в preview), `.yk-faq-section`, `.yk-section-head`, `.yk-faq__q > span` |

| **D1-07** | `final-cta.php:64–81` | §7.10 (стр. 437–440) | `section.yk-section.yk-final > .yk-container > .yk-final__panel` → `<h2>` без класса, `p.yk-final__lead`, `div.yk-cta` → шорткод (`.yk-cta-wrap.yk-cta-large`, `.yk-cta-btn`, `.yk-cta-btn--disabled`, `.yk-cta-icon`, `.yk-cta-arrow`, `.yk-cta-note`), `p.yk-final__disclaimer`. В §7.10 нет `.yk-container`; кнопка описана как `.yk-btn--primary` (или `.yk-cta`) | Добавить `.yk-container`; уточнить, что кнопка — шорткод в `.yk-cta` (legacy-классы, BRIDGE §7.1) | CSS: `.yk-container` в цепочке; `.yk-final__panel h2`, bridge `.yk-cta-btn*` (+`--disabled`, `--large`) |
| **D1-08** | `how-work.php:74–92` | §6.1:330, §7.19:481 — **§7 отсутствует** | `section.yk-section.yk-how-work > .yk-container > .yk-section-head` → `ol.yk-steps > li.yk-step` (`span.yk-step__num`, `h3.yk-step__title`, `p.yk-step__text`) → `<p>` (примечание, без класса) | Добавить §7.x «Как устроена работа — `.yk-how-work`»; отметить общий компонент `.yk-steps` (§7.6); определить `<p>` note | CSS: `.yk-how-work`, `.yk-steps` (общий), `p` note, `.yk-section-head` |
| **D1-09** | `content-zone.php:179–181` | §6.4 (стр. 360), §6.1:332 | `section.yk-section.yk-content-zone > .yk-container > div.yk-content` → `the_content()`. Класс `.yk-content-zone` в DS — 0 вхождений; §6.4 упоминает только `.yk-content` | Добавить в §6.4/§6.1 обёртку секции и `.yk-content-zone` | CSS: `.yk-content-zone` (паддинги), `.yk-content` (проза) |
| **D1-10** | `hero.php:82–122` | §7.2 (стр. 390) | `.yk-hero__meta` отсутствует (остальные элементы §7.2 на месте) | Убрать `__meta` из §7.2 или пометить «не реализовано/опционально» | Нет |
| **D1-11** | `calculator.php:123,134,141`; `steps.php:151`; `audience.php:109`; `local.php:97` | §7 (своего раздела нет; только §7.8:423) | `.yk-list`, `.yk-list--bullets`, `.yk-list__item` — общий компонент (4 секции); в preview — 3 класса, в проектном CSS — нет | Добавить раздел компонента `.yk-list` (`--bullets`, `--ordered`, `--sm`, `__item`) | CSS: единый компонент списков |
| **D1-12** | 7/11 секций (calculator, formats, how_work, conditions, steps, audience, faq) | §7.16 (стр. 464: «Где: все секции») | `.yk-section-head` используется в 7 из 11 (нет в hero, content_zone, local, final_cta); `__eyebrow`, `--center`, `--row` — 0 использований | Уточнить перечень; `__eyebrow`/модификаторы — пометить как задел | CSS: `.yk-section-head` — общий, «не все секции» |

### D2 — реализация не соответствует спецификации (нужно решение)

| ID | Файл и место | Раздел DS | Факт | Направление решения | Влияние на CSS |
|---|---|---|---|---|---|
| **D2-01** | `hero.php:96–99` | §7.15 (стр. 460) | Триггеры hero — `<span class="yk-chip">` (не ссылки), тогда как §7.15 описывает `.yk-chip` как «кликабельную пилюлю-ссылку» | Решить: (A) уточнить DS — chip бывает `<span>` (статический) и `<a>` (ссылка); (B) сделать чипы ссылками (изменение поведения/контента) | CSS: `.yk-chip` без привязки к `a`; hover/focus — только для `a.yk-chip` |

### D3 — неоднозначность спецификации

Не выявлено отдельных пунктов, кроме пересекающихся с D1 (формулировки §7.16 «все секции» и §7.7/§7.5 «иконки/акцент» — интерпретируются как устаревшие планы, D1).

### D4 — потенциальная проблема общей архитектуры (затрагивает несколько секций / будущий CSS)

| ID | Файл и место | Раздел DS | Факт | Направление решения | Влияние на CSS |
|---|---|---|---|---|---|
| **D4-01** | все 11 partials (0 вхождений `yk-scope`) | §6.1 BASE (стр. 326), `main.css:165–213` | BASE-правила (box-sizing, focus-visible, visually-hidden) привязаны к `.yk-scope`, но ни один шаблон не оборачивает вывод в `.yk-scope` (`main.css:169`: «no template uses this class yet»); 0 `<section>`/`partial` использует класс | Решить до CSS-этапа: (A) обернуть вывод секций в `<div class="yk-scope">` (новая обёртка шаблона/каждой секции); (B) пересмотреть базовые селекторы (применить к `.yk-section`/`.yk-*` без `.yk-scope`); (C) применять box-sizing точечно в компонентах | Ключевой вопрос: без решения `.yk-scope`-правила не сработают на новых секциях; focus-visible/box-sizing придётся дублировать |
| **D4-02** | `calculator.php:122–149` (5 `<h3>`), `local.php:92,96`, `final-cta.php:68`, `audience.php:97,108`, `formats.php:112,119`, `how-work.php:92`, `formats.php:129,132` | §6.2 п.2 (стр. 339: «никаких голых селекторов… все правила — `.yk-…`») | Часть заголовков и абзацев **без классов**: `<h3>` в calculator, `<h2>`/`<h3>` в local, `<h2>` в final, `<h3>` в audience (группы), `<h4>` в formats, `<p>` (notes) в how-work/formats | Решить: (A) в §6.2 разрешить контекстные селекторы (`.yk-calc-shell h3`, `.yk-local h3`, `.yk-final__panel h2`, `.yk-audience h3`, `.yk-format-card h4`, `.yk-how-work p`); (B) добавить классы в partials (изменение PHP — отдельным этапом) | CSS: потребуются scoped-селекторы для «голых» элементов; иначе эти заголовки останутся без стилей |
| **D4-03** | `inc/affiliate.php:228–246` (вывод шорткода), используется в calculator/steps/final; §7.1:380 | §7.1 (стр. 380, 386), §1.5:81 | DS-пример использует `.yk-cta__note`, фактически шорткод выводит `.yk-cta-note` (legacy; в `conversion.css` стиль есть); также `🚀` в `.yk-cta-icon` и текст «Регистрация онлайн, первый слот уже на этой неделе» (O-6/GD-5 — не утверждён) | Решить: (A) канон — `.yk-cta-note` (обновить §7.1); (B) новый `.yk-cta__note` + переименование в шорткоде (правка `inc/affiliate.php`); O-6 (🚀/текст) — отдельно | CSS: bridge для `.yk-cta-note`; иначе подпись CTA останется в старом жёлтом стиле/неоформленной |
| **D4-04** | `conditions.php:165` (`<li>` без класса в `.yk-cond-panel__list`), `formats.php:115,122` (`<li>` в `.yk-format-card__list`) vs `calculator.php:125,136,143`, `steps.php:153`, `audience.php:111`, `local.php:99` (`li.yk-list__item`) | §7.13/§7.x для `.yk-list` (нет) | Непоследовательность: `li.yk-list__item` только в `.yk-list`, в `yk-cond-panel__list`/`yk-format-card__list` — «голые» `<li>` | Решить: (A) CSS стилизует оба варианта (`.yk-list__item`, `.yk-cond-panel__list li`, `.yk-format-card__list li`); (B) унифицировать разметку позже | CSS: больше селекторов; при (B) — изменение PHP |

### D5 — косметические / необязательные расхождения

| ID | Файл и место | Раздел DS | Факт | Направление решения | Влияние на CSS |
|---|---|---|---|---|---|
| **D5-01** | `conditions.php:161,168` | §7.5 | Вложенные `<section class="yk-cond-panel">` внутри `<section class="yk-section yk-conditions">` (5 панелей — 5 вложенных регионов) | Оставить (валидно: есть `h3`) или заменить на `div`/`article` | CSS: `.yk-cond-panel` как grid-item — элемент не важен |
| **D5-02** | `formats.php:133` | §7.1 | `<p><a class="yk-btn yk-btn--link" href="#calc">…</a></p>` — кнопка-ссылка внутри абзаца | Оставить (валидно); при желании — обернуть в `.yk-cta` | CSS: `.yk-btn--link` в потоке текста |
| **D5-03** | `conditions.php:173` (`p.yk-callout__title`), `hero.php:86` (`p.yk-hero__eyebrow`) | §7.13, §7.2 | Заголовочные по смыслу подписи — `<p>`, не заголовки | Оставить (по спеке элемент не задан) | CSS: стили `p.yk-callout__title` |
| **D5-04** | `how-work.php:82–85`, `steps.php:142–147` | §7.6 | `<ol>` + визуальный `span.yk-step__num` дублируют нумерацию; у `span` нет `aria-hidden` | Рекомендация: `aria-hidden="true"` на `.yk-step__num` (отдельная правка) | CSS: не зависит |
| **D5-05** | `hero.php:120` | §7.17 | Заглушка медиа: `<div class="yk-media yk-media--hero" aria-hidden="true">Изображение города</div>` (подпись скрыта от AT) | Зафиксировать в §7.17 как осознанное поведение | CSS: подпись центрируется; `aria-hidden` не влияет |

## 11. Предложения по синхронизации `DESIGN_SYSTEM_SPEC.md`

*(Изменения документа — отдельным согласованным шагом; сейчас DS не редактировался.)*

| № | Раздел DS | Что изменить | Основание |
|---|---|---|---|
| 1 | §7.3 | Дополнить: внутри `.yk-calc-shell` есть `.yk-callout.yk-callout--warn > __text` (до шорткода), `div.yk-cta.yk-calc-mobile-cta`, 5× `<h3>` с `ul.yk-list.yk-list--bullets > li.yk-list__item` и `<p>`; `p.yk-calc-note` — в конце shell | D1-01 |
| 2 | §7.4 | Убрать `__icon`, `__rate`; описать: `<article class="yk-format-card yk-format-card--walk|bike|car">` → `h3.yk-format-card__title` → `<p>` → `<h4>` + `ul.yk-format-card__list`; после сетки `<p>` и (усл.) `<p><a class="yk-btn yk-btn--link" href="#calc">` | D1-02 |
| 3 | §7.5 | Убрать `--accent`; добавить `div.yk-callout` (`p.yk-callout__title` + `p.yk-callout__text`) после сетки; панель — `<section class="yk-cond-panel">` с `ul.yk-cond-panel__list > li`; «✓» — CSS-маркер | D1-03 |
| 4 | §7.6 | Добавить подраздел для `how-work`: `.yk-how-work` использует компонент `.yk-steps`/`.yk-step*`; отметить `<p>`-примечание после списка | D1-08 |
| 5 | §7.7 | Убрать `__icon`; описать группы `<h3>` (без класса), `div.yk-aud-tile` с `h4.yk-aud-tile__title`/`p.yk-aud-tile__text`, блок «Скорее не подойдёт…» (`h3` + `.yk-list.yk-list--bullets`) | D1-04 |
| 6 | §7.8 | Переписать под факт: `section.yk-section.yk-local > .yk-container`; (A) HTML 8A из ACF; (B) `<h2>` без класса; 8B — `<h3>` без класса + `ul.yk-list.yk-list--bullets > li.yk-list__item`. Убрать `.yk-local__grid`, `__block`, `__fact`, `.yk-local-faq` | D1-05 |
| 7 | §7.9 | Добавить обёртки: `section.yk-section.yk-faq-section > .yk-container > .yk-section-head (h2.yk-section-head__title)` → `div.yk-faq` → `details.yk-faq__item` → `summary.yk-faq__q > span` → `div.yk-faq__a > p`; `<span>` — RD-4; маркер — псевдоэлемент (RD-2) | D1-06 |
| 8 | §7.10 | В цепочку добавить `.yk-container`; уточнить, что кнопка — вывод `[yk_cta_button]` в `div.yk-cta` (`.yk-cta-wrap`, `.yk-cta-btn*`, при пустом URL — `--disabled`), а не `.yk-btn--primary`; `<h2>` — без класса | D1-07 |
| 9 | §7.2 | Убрать `.yk-hero__meta` (или пометить «не реализовано/опционально») | D1-10 |
| 10 | §7.1 | Уточнить: `[yk_cta_button]` выводит `.yk-cta-wrap/.yk-cta-btn` — обёртка `.yk-cta` добавляется секцией (calculator/steps/final); канон подписи — Q8; bridge `.yk-cta-btn--disabled`/`.yk-cta-large` (§1.5 — без стилей) | D1-07, D4-03 |
| 11 | §7.15 | Уточнить `.yk-chip`: может быть `<span>` (статический триггер, hero) и `<a>` (ссылка); hover/focus — только для ссылок | D2-01 |
| 12 | §7.16 | Заменить «Где: все секции» на фактический список (7: calculator, formats, how_work, conditions, steps, audience, faq); `__eyebrow`, `--center`, `--row` — пометить «задел» | D1-12 |
| 13 | §7.13 | Отметить: иконок нет; `__title` опционален (calculator/steps — только `__text`; conditions — `__title`+`__text`); `__title` — `<p>`; используется в calculator (`--warn`), steps, conditions | факт §7 |
| 14 | §7 (новый) | Добавить раздел компонента `.yk-list` (`--bullets`, `__item`; `--ordered`, `--sm` — из preview) | D1-11 |
| 15 | §7.17 | Зафиксировать: заглушка медиа — `div[aria-hidden="true"]` (декоративная); `img.yk-media__img` — с `alt` | D5-05 |
| 16 | §6.4 / §6.1 | Добавить `.yk-content-zone` и цепочку `section.yk-section.yk-content-zone > .yk-container > div.yk-content` | D1-09 |
| 17 | §6.2 | После решения Q10 — пункт о допустимых контекстных селекторах для элементов без классов | D4-02 |
| 18 | §8 (адаптив) | В строке «Локальные данные: факты над/под текстом» убрать «факты» (колонки фактов нет) | D1-05 |

## 12. Перечень вопросов, требующих решения владельца проекта

| № | Вопрос | Варианты | Рекомендация аудита |
|---|---|---|---|
| **Q1** | `how-work` отсутствует в §7 | (A) добавить §7.x для `.yk-how-work`; (B) изменить PHP под другие разделы | **(A)** — добавить раздел; PHP не менять |
| **Q2** | `formats`: `__icon`/`__rate` в §7.4 | (A) удалить из DS; (B) вернуть в PHP | **(A)** — удалить (реализация без иконок/ставок) |
| **Q3** | `conditions`: `--accent` в §7.5 | (A) удалить из DS; (B) назначить ключевую панель | **(A)** |
| **Q4** | `audience`: `__icon` в §7.7 | (A) удалить (решение Q2 этапа audience); (B) вернуть иконки | **(A)** |
| **Q5** | `local` §7.8 | (A) переписать DS под факт; (B) вернуть grid/facts-разметку | **(A)** — соответствует Q3/Q4/Q5 аудита 3-04.5.9.0 |
| **Q6** | `hero`: `__meta` | (A) удалить/пометить; (B) реализовать блок | **(A)** |
| **Q7** | `.yk-chip` = `<span>` в hero | (A) уточнить DS (span + a); (B) сделать чипы ссылками | **(A)** |
| **Q8** | Канон подписи CTA: `.yk-cta__note` (DS) vs `.yk-cta-note` (shortcode) | (A) канон `.yk-cta-note` + обновить §7.1/BRIDGE; (B) переименовать в шорткоде | **(A)** — без правки шорткода (O-6/🚀 — отдельно) |
| **Q9** | `.yk-scope` не используется шаблонами | (A) обернуть вывод секций в `.yk-scope`; (B) пересмотреть BASE-селекторы без `.yk-scope`; (C) точечный box-sizing | **(A)** — обёртка в новой точке входа (этап интеграции) |
| **Q10** | Элементы без классов (`<h3>`, `<h2>`, `<h4>`, `<p>` notes) | (A) разрешить контекстные селекторы в §6.2; (B) добавить классы в PHP (отдельный этап) | **(A)** — быстрее, без правки PHP |
| **Q11** | `<li>` без классов в `yk-cond-panel__list`/`yk-format-card__list` | (A) стилизовать оба варианта; (B) унифицировать разметку | **(A)** |
| **Q12** | Вложенные `<section class="yk-cond-panel">` | (A) оставить; (B) заменить на `div`/`article` | **(A)** |
| **Q13** | `span.yk-step__num` дублирует нумерацию `<ol>` | (A) добавить `aria-hidden="true"` (отдельная правка); (B) оставить | **(A)** |
| **Q14** | `__eyebrow`, `--center`, `--row`, `.yk-btn--dark/--sm/--md`, `.yk-step__time` в DS не используются | (A) оставить как задел с пометкой; (B) удалить из DS | **(A)** |

---

## 13. Итоговый вердикт

**`READY WITH DECISIONS`.**

- Расхождения понятны и классифицированы: **D1 — 12 пунктов** (документация устарела), **D2 — 1** (`yk-chip` span vs ссылка), **D4 — 4** (архитектурные для CSS: `.yk-scope`, элементы без классов, канон `.yk-cta-note` vs `.yk-cta__note`, разнобой `<li>`), **D5 — 5** (косметика/семантика). D3 отдельно не выявлено.
- Синхронизация `DESIGN_SYSTEM_SPEC.md` возможна после решений владельца по Q1–Q14 (в первую очередь Q8, Q9, Q10 — они влияют на CSS-архитектуру и не могут быть решены только правкой документа).
- Блокирующей архитектурной проблемы нет: фактическая разметка секций в целом соответствует модели «`.yk-section` + `.yk-container` + компоненты», расхождения концентрируются в деталях разделов §7 и в недокументированных обёртках.

---

## Приложение. Метаданные аудита

- **Режим:** READ-ONLY; файлы проекта не изменялись (в т. ч. `DESIGN_SYSTEM_SPEC.md`).
- **Метод:** чтение документов/кода, статический подсчёт классов (`class="…"` из PHP), трёхсторонняя сверка (проектный CSS / preview / нет), проверка тегов и атрибутов (`<section>`, `h1–h4`, `<details>`, `id=`, `aria-*`).
- **Не выполнялось:** браузерная/скринридерная проверка, визуальная оценки вёрстки, HTTP-рендер (в БД Local на момент этапа остановлен MySQL; для данного аудита рендер не требовался).











