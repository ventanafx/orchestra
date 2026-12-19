# STAGE 3-04.6.3.2 — READ-ONLY аудит общих CSS-компонентов и CTA BRIDGE

**Дата:** 19.12.2026. **Режим:** READ-ONLY (чтение файлов, grep-сверки, разбор кода). В проекте ничего не изменялось; создан только этот отчёт.

---

## 1. Executive summary

- **Вердикт: `READY WITH DECISIONS`** — разметка стабильна, токены достаточны, конфликтов с legacy нет; для 6 решений (O-6.2-1…6) нужен ответ владельца до/во время реализации.
- **В `main.css` (289 стр., 10 437 Б) правил компонентов нет** — только TOKENS (27–147), медиа-overrides (154–162), BASE (174–234), LAYOUT (240–268), MOTION (270–287). Из компонентных слов в нём только focus-селекторы (214–217). Все стили компонентов пишутся с нуля.
- **Общие компоненты (8 групп):** `.yk-section-head` (7 секций), `.yk-list` (4), `.yk-callout` (3), `.yk-cta` (3), `.yk-btn` (2), `ol.yk-steps` (2), проза `.yk-content` / `.yk-local` (2), `.yk-chip` (1), `.yk-media` (1).
- **Секционные (не общие):** `.yk-format-card*` (только formats:108–125), `.yk-aud-tile*` (только audience:100–103), `.yk-cond-panel*` (conditions), `.yk-faq*` (faq), `.yk-final*` (final-cta), `.yk-calc-*` (calculator).
- **CTA BRIDGE:** 8 классов шорткода (`.yk-cta-wrap`, `.yk-cta-btn`, `.yk-cta-{size}`, `.yk-cta-{color}`, `.yk-cta-icon`, `.yk-cta-arrow`, `.yk-cta-note`, `.yk-cta-btn--disabled`); legacy-правила — `conversion.css:7–57`. Все новые правила — с префиксом `.yk-scope`.
- **Изоляция:** `.yk-scope` отсутствует в legacy-шаблонах (проверено ранее и подтверждено), `.yk-cta-btn` — общий класс (legacy: `page-city.php` ×5, `archive-yc_city.php` ×1, `content-pages.php` ×10) → **все** bridge-правила, включая disabled, только под `.yk-scope`.
- **Главные технические риски:** (1) специфичность bridge против `conversion.css`; (2) специфичность `.yk-scope .yk-*` (0,2,0) перекрывает reduced-motion `.yk-scope *` (0,1,0) → блок MOTION придётся дополнить селекторами компонентов; (3) `:has()` для 2×2 шагов и 2-колоночного final CTA; (4) `.yk-callout__text` бывает `div` (calculator:111) и `p` (steps:162, conditions:174).

## 2. Проверенные файлы и их состояние

### 2.1. CSS

| Файл | Факт | Проверено |
|---|---|---|
| `assets/css/main.css` | 289 стр., 10 437 Б, 4 раздела | TOKENS 27–147; overrides 154–162; BASE 174–234 (`.yk-scope` 174, box-sizing 183–186, controls 192–195, media 201–203, focus 214–220, `.yk-visually-hidden` 223); LAYOUT 240–268 (`.yk-container` 240, `--wide` 247, `.yk-section` 251, `.yk-grid` 257, `.yk-stack` 264); MOTION 270–287 |
| `assets/css/conversion.css` | 463 стр. | `.yk-cta-wrap` 7, `.yk-cta-btn` 11, `:hover` 29, `.yk-cta-secondary` 35, `.yk-cta-secondary:hover` 39, `.yk-cta-icon` 43, `.yk-cta-arrow` 46, `:hover .yk-cta-arrow` 50, `.yk-cta-note` 53; legacy `.yk-trigger` 60–78; `.yc-*` 81–452; `.yk-calculator*` 313–396; `.yk-breadcrumbs` 455–460 |
| `style.css` | 13 стр. | только заголовок темы, правил нет |

### 2.2. PHP-разметка (11 partials)

| Файл | Разметка (строки) | Общие компоненты в файле |
|---|---|---|
| `hero.php` | 82–125 | `.yk-chip` (98), `.yk-btn--primary/--outline/--lg` (105, 108), `.yk-media` (116–120) |
| `calculator.php` | 100–156 | `.yk-section-head` (103–106), `.yk-callout.yk-callout--warn` (110–112), `.yk-cta` (117), `.yk-list` ×3 (123, 134, 141), `.yk-calc-note` (151) |
| `formats.php` | 98–137 | `.yk-section-head` (101–104), `.yk-btn--link` (133), `.yk-format-card` (108–125), 2 списка `.yk-format-card__list` (113, 120) |
| `how-work.php` | 74–95 | `.yk-section-head` (77–80), `ol.yk-steps` (82–90), `<p>` без класса (92) |
| `conditions.php` | 148–178 | `.yk-section-head` (151–154), `.yk-cond-panel` (161–168), `.yk-callout` `__title`+`__text` (172–175) |
| `steps.php` | 134–172 | `.yk-section-head` (137–140), `ol.yk-steps` (142–159), `.yk-list` (151), `.yk-callout` `__text` (161–163), `.yk-cta` (166) |
| `content-zone.php` | 179–185 | `.yk-content` (181) |
| `audience.php` | 88–116 | `.yk-section-head` (91–94), `h3` без класса (97, 108), `.yk-aud-tile` (100–103), `.yk-list` (109–113) |
| `local.php` | 86–105 | `.yk-local` (86), `h2`/`h3` без классов (92, 96), `.yk-list` (97–101) |
| `faq.php` | 98–115 | `.yk-section-head` только `__title` (101–103), `details.yk-faq__item`/`summary.yk-faq__q` (107–109) |
| `final-cta.php` | 64–81 | `.yk-final__panel` (67), `.yk-cta` (72) |

Дополнительно: `inc/affiliate.php:210–251` (вывод `[yk_cta_button]`), `Референс/DESIGN_SYSTEM_SPEC.md` ред. 1.1 (§3–§8, §7.1, §7.13, §7.15–7.17, §7.20), отчёты `STAGE3_04_6_2_…` и `STAGE3_04_6_2_1_…`.

---

## 3. Реестр общих компонентов

| Группа | Классы | Где используется (файл:строки) | Повторяемость | CSS сейчас | Решение для этапа компонентов |
|---|---|---|---|---|---|
| 1. Section heading | `.yk-section-head`, `__title`, `__lead` | calculator:103–106; formats:101–104; how-work:77–80; conditions:151–154; steps:137–140; audience:91–94; faq:101–103 (`__title` только) | **7 секций** | нет | **общий** — реализовать; `__lead` опционален |
| 2. Buttons | `.yk-btn`, `--primary`, `--outline`, `--link`, `--lg` | hero:105 (`--primary --lg`), hero:108 (`--outline --lg`), formats:133 (`--link`) | 2 секции, 4 варианта классов | нет | **общий** — реализовать; `--dark/--sm/--md` — задел (DS §7.1) |
| 3. Chips | `.yk-chip` | hero:98 (`span`) | 1 секция | нет | **общий** — реализовать `span`; `a.yk-chip` — правило заложить (Q7), в partials пока нет |
| 4. Callouts | `.yk-callout`, `--warn`, `__title`, `__text` | calculator:110–112 (`div.yk-callout__text`, `--warn`); steps:161–163 (`p.yk-callout__text`); conditions:172–175 (`p.yk-callout__title` + `p.yk-callout__text`) | **3 секции** | нет | **общий** — реализовать; `__text` — `div` **и** `p` → без привязки к тегу |
| 5. Lists | `.yk-list`, `--bullets`, `__item` | calculator:123, 134, 141; steps:151; audience:109; local:97 | **4 секции** | нет | **общий** — реализовать; `--ordered/--sm` — задел |
| 6. Steps | `ol.yk-steps`, `li.yk-step`, `__num`, `__title`, `__text` | how-work:82–90 (**4** шага); steps:142–159 (**3** / Москва **4**) | **2 секции** | нет | **общий** — реализовать; ≥960: 3 колонки для 3 шагов, **2×2 для 4** (`:has()`) |
| 7. CTA wrapper | `.yk-cta` | calculator:117 (`+ --yk-calc-mobile-cta`), steps:166, final-cta:72 | **3 секции** | нет | **общий** — отступы/выравнивание контейнера вокруг шорткода |
| 8. CTA BRIDGE | `.yk-cta-wrap`, `.yk-cta-{large\|medium\|small}`, `.yk-cta-btn`, `.yk-cta-{primary\|secondary}`, `.yk-cta-icon`, `.yk-cta-arrow`, `.yk-cta-note`, `.yk-cta-btn--disabled` | вывод `[yk_cta_button]`: calculator:49, steps:128, final-cta:58; legacy: `page-city.php` ×5, `archive-yc_city.php` ×1, `content-pages.php` ×10 | 3 новые секции + legacy | **есть** (`conversion.css:7–57`) | **BRIDGE** — только `.yk-scope .yk-cta-*`; legacy не меняем; см. §7 |
| 9. Media | `.yk-media`, `--hero`, `__img` | hero:116–120 | 1 секция | нет | **общий** (DS §7.17) — заглушка + `img`; используется в hero, задел для карточек |
| 10. Prose | `.yk-content`, `.yk-local` (без собственных классов у `h2/h3/p/ul/li`) | content-zone:181; local:86–103 | 2 секции | нет | **общий** — проза через `:where(.yk-content) …` / `.yk-local …`; не трогать `.kb-*` |
| 11. Section-specific | `.yk-format-card*`, `.yk-aud-tile*`, `.yk-cond-panel*`, `.yk-faq*`, `.yk-final*`, `.yk-calc-*` | formats, audience, conditions, faq, final-cta, calculator | по 1 секции | нет | **секционные этапы**, не сейчас |
| 12. Utilities (есть) | `.yk-scope`, `.yk-container`, `.yk-container--wide`, `.yk-section`, `.yk-grid`, `.yk-stack`, `.yk-visually-hidden`, focus, reduced-motion | `main.css` 174–287 | все | **есть** | не трогать (кроме дополнения MOTION — §6/§10) |

**Вывод:** общих групп — 9 (1–10 без секционных), из них 8 требуют новых правил, 1 (BRIDGE) — перекрытия legacy-правил под `.yk-scope`. Секционные карточки (`.yk-format-card`, `.yk-aud-tile`) не выносить в общие: у них разная структура и по одному потребителю.

---

## 4. Таблица классов и источников разметки

### 4.1. Общие компоненты

| Класс | Разметка | Источник (partial:строка) | В legacy? | Примечание |
|---|---|---|---|---|
| `.yk-section-head` | `div` | calculator:103, formats:101, how-work:77, conditions:151, steps:137, audience:91, faq:101 | нет | 7 секций |
| `.yk-section-head__title` | `h2` | те же 7 | нет | один H2 на секцию |
| `.yk-section-head__lead` | `p` | 6 секций (кроме faq) | нет | опционален |
| `.yk-btn` | `a` | hero:105, 108; formats:133 | нет | только ссылки (`<a>`), кнопок `<button>` в partials нет |
| `.yk-btn--primary` | модификатор | hero:105 | нет | жёлтая, тёмный текст (DS §7.1) |
| `.yk-btn--outline` | модификатор | hero:108 | нет | рамка `--yk-border-strong` |
| `.yk-btn--link` | модификатор | formats:133 | нет | текстовая со стрелкой (DS §7.1) |
| `.yk-btn--lg` | модификатор | hero:105, 108 | нет | `--yk-btn-h-lg` 56px |
| `.yk-chip` | `span` | hero:98 | нет | статический; `a.yk-chip` — правило заложить (Q7) |
| `.yk-list` | `ul` | calculator:123, 134, 141; steps:151; audience:109; local:97 | нет | |
| `.yk-list--bullets` | модификатор | там же | нет | маркер через `::before` |
| `.yk-list__item` | `li` | там же | нет | |
| `ol.yk-steps` | `ol` | how-work:82; steps:142 | нет | нумерованный список шагов |
| `li.yk-step` | `li` | how-work:84; steps:146 | нет | 4 шт. (how-work; Москва) / 3 шт. (steps, не Москва) |
| `.yk-step__num` | `span` | how-work:85; steps:147 | нет | 44px (DS §8); `aria-hidden` — будущая PHP-правка (Q13) |
| `.yk-step__title` | `h3` | how-work:86; steps:148 | нет | |
| `.yk-step__text` | `p` | how-work:87; steps:149 | нет | в steps может содержать `<a href="#conditions">` |
| `.yk-callout` | `div` | calculator:110; steps:161; conditions:172 | нет | |
| `.yk-callout--warn` | модификатор | calculator:110 | нет | фактически единственный модификатор |
| `.yk-callout__title` | `p` | conditions:173 | нет | опционален |
| `.yk-callout__text` | `div` (calculator:111) / `p` (steps:162, conditions:174) | | нет | **без привязки к тегу** |
| `.yk-cta` | `div` | calculator:117; steps:166; final-cta:72 | нет | обёртка шорткода; шорткод её не выводит (DS §7.1) |
| `.yk-media` | `div` | hero:116 (с `img`), hero:120 (заглушка) | нет | заглушка содержит текст, `aria-hidden="true"` |
| `.yk-media--hero` | модификатор | hero:116, 120 | нет | base 16/10; `--hero` 4/3 ≥768 (DS §8) |
| `.yk-media__img` | `img` | hero:117 | нет | `object-fit: cover`; width/height из ACF-массива |
| `.yk-content` | `div` | content-zone:181 | нет | произвольный Gutenberg/Kadence Blocks |
| `.yk-local` | `section` | local:86 | нет | 8A HTML или 8B (`h2`/`h3` без классов + `.yk-list`) |

### 4.2. Классы шорткода (BRIDGE) и legacy

| Класс | Разметка | Источник | В legacy? | Примечание |
|---|---|---|---|---|
| `.yk-cta-wrap` | `div` | affiliate.php:228 | **да** | в `conversion.css:7–10` (margin 24px 0, center) |
| `.yk-cta-{large\|medium\|small}` | класс обёртки | affiliate.php:228 (`size`, default `large`) | да | новые partials: только `large`; legacy: `medium` (page-city:86, 95) |
| `.yk-cta-btn` | `a` (активна) / `span` (disabled) | affiliate.php:230, 240 | **да** | в `conversion.css:11–34` |
| `.yk-cta-primary` | цвет (default) | affiliate.php:231 | да | новых правил в legacy нет |
| `.yk-cta-secondary` | цвет | affiliate.php:231; legacy page-city:86, 95 | да | в `conversion.css:35–42` (синий `#1a73e8`); в scope — графит |
| `.yk-cta-icon` | `span` (🚀) | affiliate.php:235, 241 | да | `conversion.css:43–45` |
| `.yk-cta-arrow` | `span` (→) | affiliate.php:237, 243 | да | `conversion.css:46–52` |
| `.yk-cta-note` | `div` | affiliate.php:246 | да | канон подписи (Q8); `conversion.css:53–57` |
| `.yk-cta-btn--disabled` (+ `[aria-disabled="true"]`) | `span` | affiliate.php:240 | да | правил нет ни в одном CSS; URL пуст → disabled виден и на legacy |

---

## 5. Матрица токенов

Все значения — из `main.css:27–147` (не меняются). Формат: токен (значение при необходимости).

| Компонент | Токены | Примечание |
|---|---|---|
| `.yk-section-head` | `--yk-fs-h2` (24→34), `--yk-lh-h2` (1.18), `--yk-tr-h2` (−0.01em), `--yk-fw-extra` (800), `--yk-ink`; lead: `--yk-fs-lead` (17→19), `--yk-lh-lead` (1.6), `--yk-fw-regular`, `--yk-ink-2`; отступ `--yk-head-mb` (20→32) | `text-wrap: balance` (h2) / `pretty` (lead) — DS §4.2 |
| `.yk-btn` | `--yk-btn-h` (48→52), `--yk-btn-h-lg` (56), `--yk-radius` (14), `--yk-fs-body`, `--yk-fw-bold`, `--yk-ink`, `--yk-accent`, `--yk-accent-hover`, `--yk-accent-press`, `--yk-ease`, `--yk-shadow-md` (hover), `--yk-disabled-bg/-ink/-border` | outline: `--yk-border-strong`; link: цвет — см. O-6.2-7 |
| `.yk-chip` | `--yk-chip-h` (36), `--yk-radius-pill` (999), `--yk-accent-soft`, `--yk-accent-ink`, `--yk-fs-sm`/`--yk-fs-xs`, `--yk-fw-medium` | контраст `--yk-accent-ink` на `--yk-accent-soft` ≈ 8,2:1 |
| `.yk-list` | `--yk-fs-body`, `--yk-lh-body` (1.65), `--yk-ink`; цвет маркера — O-6.2-3 (рекоменд. `--yk-accent`) | маркер `::before`, без нативного `list-style` |
| `.yk-steps` / `.yk-step` | `--yk-gap-card` (20→24), `--yk-fs-h3`, `--yk-lh-h3`, `--yk-fw-bold`, `--yk-fs-body`, `--yk-lh-body`, `--yk-ink-2`, `--yk-accent` + `--yk-ink` (номер), `--yk-border` (линия) | номер 44 px — литерал из DS §8 (токена нет) |
| `.yk-callout` | `--yk-warn-bg`, `--yk-warn-border`, `--yk-warn` (текст/заголовок), `--yk-info-*`, `--yk-success-*`, `--yk-danger-*` (задел), `--yk-radius`, `--yk-pad-card` (20→28), `--yk-fs-sm`/`--yk-fs-body`, `--yk-ink` | фактически используется только `--warn` |
| `.yk-cta` | `--yk-gap-block`/`--yk-gap-card` | обёртка шорткода |
| CTA BRIDGE | `--yk-accent`, `--yk-ink`, `--yk-accent-hover`, `--yk-accent-press`, `--yk-btn-h`, `--yk-btn-h-lg`, `--yk-radius`, `--yk-fs-body`, `--yk-fw-bold`, `--yk-icon` (20), `--yk-ease`, `--yk-shadow-md`, `--yk-disabled-bg/-ink/-border`, `--yk-ink-3`, `--yk-fs-xs`/`--yk-fs-sm`; `secondary`: `--yk-dark`, `--yk-ink-inverse` | контраст primary: `--yk-ink` на `--yk-accent` ≈ 12,4:1 (было 1,5:1 белым на `#FFD700`) |
| `.yk-media` | `--yk-bg-alt`, `--yk-border` (dashed), `--yk-radius`, `--yk-ink-3`, `--yk-fs-xs`, `--yk-surface-tint` (задел) | заглушка: `aspect-ratio`, подпись по центру |
| Prose (`.yk-content`, `.yk-local`) | `--yk-measure` (68ch), `--yk-fs-body`, `--yk-lh-body`, `--yk-ink`, `--yk-fs-h2/h3/h4` (+`--yk-lh-*`, `--yk-tr-h2`), `--yk-gap-block`, `--yk-info` (ссылки), `--yk-radius` (img) | только `:where()`/контекстно |
| Утилиты (есть) | `--yk-container`, `--yk-container-wide`, `--yk-gutter` (20→32), `--yk-section-py` (`clamp(40px,6vw,76px)`), `--yk-grid` (`--yk-col`), `--yk-stack` (`--yk-gap-block`) | не менять |

**Достаточность:** все нужные токены существуют; новые значения не требуются. Токены `--yk-fs-eyebrow`, `--yk-tr-eyebrow`, `--yk-bp-*` (documentation only) на этапе компонентов не используются.

## 6. Предлагаемая структура CSS

Всё новое добавляется в `assets/css/main.css` **выше** раздела MOTION (MOTION остаётся последним). Предлагается ввести раздел `4. COMPONENTS` и перенумеровать MOTION в `5. MOTION` (правка комментариев; баннер обновить).

| Подраздел (порядок) | Селекторы (все — под `.yk-scope `, кроме уже существующих focus) | Примечание |
|---|---|---|
| 4.1 Section heading | `.yk-scope .yk-section-head`, `__title`, `__lead` | |
| 4.2 Buttons | `.yk-scope .yk-btn` + `--primary`, `--outline`, `--link`, `--lg`, `[aria-disabled="true"]` | `--sm/--md/--dark` не реализовывать (задел) |
| 4.3 Chips | `.yk-scope .yk-chip`, `a.yk-chip` (hover/focus) | |
| 4.4 Lists | `.yk-scope .yk-list`, `--bullets`, `__item`, `::before` | |
| 4.5 Steps | `.yk-scope .yk-steps`, `.yk-step`, `__num`, `__title`, `__text` + media 960 + `:has()` | 2×2 для 4 шагов |
| 4.6 Callouts | `.yk-scope .yk-callout`, `--warn`, `__title`, `__text` | без привязки к тегу у `__text` |
| 4.7 Media | `.yk-scope .yk-media`, `--hero`, `__img` | |
| 4.8 CTA wrapper | `.yk-scope .yk-cta` (+ media 559: кнопка 100%) | см. §8 |
| 4.9 CTA BRIDGE | `.yk-scope .yk-cta-wrap`, `.yk-cta-{size}`, `.yk-cta-btn`, `a.yk-cta-btn:hover`, `.yk-cta-{primary\|secondary}`, `.yk-cta-icon`, `.yk-cta-arrow`, `.yk-cta-note`, `.yk-cta-btn--disabled` | см. §7 |
| 4.10 Prose | `:where(.yk-scope .yk-content)` / `.yk-scope .yk-local` контекстно | не трогать `.kb-*` |
| 5. MOTION | `.yk-scope *` (есть) **+ дополнить селекторами компонентов с `transition`** | обязательно, см. §10 |

**Про MOTION (важно):** текущее правило `.yk-scope, .yk-scope *` имеет специфичность (0,1,0). Любое новое правило вида `.yk-scope .yk-btn { transition: … }` имеет (0,2,0) и **перекроет** reduced-motion, даже если MOTION идёт последним. Поэтому при добавлении компонентов с `transition` блок MOTION нужно дополнить перечнем тех же селекторов (или группой `:is(...)`) с `transition: none; animation: none;`.

---

## 7. CTA BRIDGE — отдельная спецификация

### 7.1. Фактический вывод `[yk_cta_button]` (`inc/affiliate.php:228–246`)

```html
<div class="yk-cta-wrap yk-cta-{size}">
  <!-- URL валиден -->
  <a href="…" class="yk-cta-btn yk-cta-{color}"
     target="_blank" rel="nofollow sponsored noopener" data-event="affiliate_click">
    <span class="yk-cta-icon">🚀</span> ТЕКСТ <span class="yk-cta-arrow">→</span>
  </a>
  <!-- URL пуст / невалиден -->
  <span class="yk-cta-btn yk-cta-{color} yk-cta-btn--disabled" aria-disabled="true">
    <span class="yk-cta-icon">🚀</span> ТЕКСТ <span class="yk-cta-arrow">→</span>
  </span>
  <div class="yk-cta-note">Регистрация онлайн, первый слот уже на этой неделе</div>
</div>
```
- `size` default `large` (в partials — `large`; legacy использует ещё `medium`); `color` default `primary` (legacy: `secondary`);
- при пустом `yk_workle_url` — `span` без `href` и без `#` (проверено по коду 229–245; `#` не выводится);
- `.yk-cta-note` выводится всегда; `.yk-cta__note` не используется (Q8).

### 7.2. Legacy-правила и способ перекрытия (без `!important`)

| Правило `conversion.css` | Специфичность | Значение | Селектор BRIDGE | Специфичность BRIDGE |
|---|---|---|---|---|
| `.yk-cta-wrap` (7) | 0,1,0 | margin 24px 0; center | `.yk-scope .yk-cta-wrap` | 0,2,0 |
| `.yk-cta-btn` (11) | 0,1,0 | `#FFD700` / белый текст / radius 8 / 16×32 / 18px / тень | `.yk-scope .yk-cta-btn` | 0,2,0 |
| `.yk-cta-btn:hover` (29) | 0,2,0 | translateY(−2px), `#e6c200`, тень | `.yk-scope a.yk-cta-btn:hover` | 0,3,1 |
| `.yk-cta-btn.yk-cta-secondary` (35) | 0,2,0 | `#1a73e8` | `.yk-scope .yk-cta-btn.yk-cta-secondary` | 0,3,0 |
| `.yk-cta-secondary:hover` (39) | 0,3,0 | `#1557b0` | `.yk-scope a.yk-cta-btn.yk-cta-secondary:hover` | 0,4,1 |
| `.yk-cta-icon` (43) | 0,1,0 | 20px | `.yk-scope .yk-cta-icon` | 0,2,0 |
| `.yk-cta-arrow` (46) | 0,1,0 | 20px + transition | `.yk-scope .yk-cta-arrow` | 0,2,0 |
| `.yk-cta-btn:hover .yk-cta-arrow` (50) | 0,3,0 | translateX(4px) | `.yk-scope a.yk-cta-btn:hover .yk-cta-arrow` | 0,4,0 |
| `.yk-cta-note` (53) | 0,1,0 | 14px, `#666` | `.yk-scope .yk-cta-note` | 0,2,0 |

> **Важно:** legacy-правило `.yk-cta-btn:hover` (0,2,0) действует и на `span`-disabled при наведении (span тоже ловит `:hover`). Поэтому для disabled нужны явные сбросы `transform`/`box-shadow`/`background` (см. 7.3) со специфичностью ≥ (0,3,0).

### 7.3. Предлагаемый CSS-bridge (эскиз, не реализация)

```css
/* 4.9 CTA BRIDGE — только .yk-scope; legacy остаётся на conversion.css */
.yk-scope .yk-cta-wrap { margin: 0; }                 /* ритм задаёт .yk-cta */
.yk-scope .yk-cta-btn {
  display: inline-flex; align-items: center; justify-content: center; gap: 8px;
  min-height: var(--yk-btn-h); padding: 12px 24px;
  font-family: inherit; font-size: var(--yk-fs-body); font-weight: var(--yk-fw-bold); line-height: 1.2;
  color: var(--yk-ink); background: var(--yk-accent);
  border: 1px solid transparent; border-radius: var(--yk-radius);
  text-decoration: none; box-shadow: none;
  transition: background-color var(--yk-ease), border-color var(--yk-ease);
}
.yk-scope .yk-cta-large   .yk-cta-btn { min-height: var(--yk-btn-h-lg); padding: 14px 32px; font-size: var(--yk-fs-lead); }
.yk-scope .yk-cta-small   .yk-cta-btn { min-height: 40px; padding: 8px 16px; font-size: var(--yk-fs-sm); }
.yk-scope a.yk-cta-btn:hover  { background: var(--yk-accent-hover); box-shadow: var(--yk-shadow-md); }
.yk-scope a.yk-cta-btn:active { background: var(--yk-accent-press); box-shadow: none; }
.yk-scope .yk-cta-btn.yk-cta-secondary { background: var(--yk-dark); color: var(--yk-ink-inverse); }
.yk-scope a.yk-cta-btn.yk-cta-secondary:hover { background: var(--yk-dark-2); }
.yk-scope .yk-cta-icon, .yk-scope .yk-cta-arrow { font-size: var(--yk-icon); line-height: 1; }
.yk-scope a.yk-cta-btn:hover .yk-cta-arrow { transform: translateX(3px); }
.yk-scope .yk-cta-note { margin-top: 8px; font-size: var(--yk-fs-xs); color: var(--yk-ink-3); }
/* disabled: без hover/press/движения; сброс legacy-hover у span */
.yk-scope .yk-cta-btn[aria-disabled="true"],
.yk-scope .yk-cta-btn.yk-cta-btn--disabled {
  background: var(--yk-disabled-bg); color: var(--yk-disabled-ink);
  border-color: var(--yk-disabled-border); cursor: not-allowed;
  box-shadow: none; transform: none; transition: none;
}
.yk-scope .yk-cta-btn[aria-disabled="true"]:hover,
.yk-scope .yk-cta-btn.yk-cta-btn--disabled:hover {
  background: var(--yk-disabled-bg); box-shadow: none; transform: none;
}
.yk-scope .yk-cta-btn[aria-disabled="true"]:hover .yk-cta-arrow,
.yk-scope .yk-cta-btn.yk-cta-btn--disabled:hover .yk-cta-arrow { transform: none; }
```
Примечания: `focus` не описывается в bridge — кольцо даёт BASE `.yk-scope :focus-visible` (`main.css:214–220`); `outline`/`box-shadow` на `:focus` в bridge **не** добавлять (иначе двойное кольцо). `--yk-icon` (20px) — проверить визуально рядом с текстом `--yk-fs-body`; при необходимости `1.1em` (решение при реализации, O-6.2-8 не требуется — визуальная правка в рамках токена).

### 7.4. Подтверждения

| Проверка | Результат |
|---|---|
| Legacy CTA не меняется | Все селекторы — `.yk-scope .yk-cta-*`; `.yk-scope` на legacy-страницах отсутствует (проверено ранее); `conversion.css` не правится; токены `:root` не меняются |
| Disabled не реагирует на hover/active | Hover/active — только `a.yk-cta-btn`; disabled — `span`; дополнительно сбросы для span-hover (7.3) |
| Пустой URL не создаёт `#` | `affiliate.php:229–245`: при пустом/невалидном URL выводится `span` без `href` (ветки `#` в коде нет) |
| Focus-visible без двойного кольца | BASE: один `outline` (2px, offset 2px); bridge не объявляет `outline`/`box-shadow` для `:focus`/`:focus-visible` |
| Канонический `.yk-cta-note` | `affiliate.php:246`; `.yk-cta__note` в коде не используется (Q8) |
| Без `!important` | Все перекрытия достигаются специфичностью (таблица 7.2) |

---

## 8. Responsive-поведение

| Компонент | Mobile ≤559 | Small 560–767 | Medium 768–1023 | Large ≥1024 |
|---|---|---|---|---|
| `.yk-section-head` | `h2` `clamp` 24→; lead 17→; `--yk-head-mb` 20 | clamp | lead до 19; head-mb ~20 | h2 → 34; head-mb до 32 |
| `.yk-btn` | min-height 48 (`--yk-btn-h`) | 48 | 52 (`--yk-btn-h` @768) | 52; `--lg` 56 всегда |
| `.yk-chip` | высота 36 (`--yk-chip-h`), перенос строк | то же | то же | то же |
| `.yk-list` | тело `--yk-fs-body` | то же | то же | то же |
| `ol.yk-steps` | вертикальная лента (номер слева 44px) | лента | **лента до 959** (Q-CSS-3) | **≥960**: 3 колонки (3 шага) / **2×2** (4 шага) |
| `.yk-callout` | padding `--yk-pad-card` 20 | 20 | 28 | 28 |
| `.yk-media` | `aspect-ratio: 16/10` | 16/10 | `--hero`: 4/3 (DS §8) | 4/3 |
| `.yk-cta` | кнопка `width: 100%` (предложение, O-6.2-2) | `auto` | `auto` | `auto` |
| CTA BRIDGE | `.yk-cta-large` 56; `medium` 52; `small` 40 | — | — | — |
| Prose | `--yk-measure` 68ch; `--yk-gap-block` | — | — | — |

**Механизмы:**
- Шаги ≥960: `grid-template-columns: repeat(3, minmax(0, 1fr))`; для 4 шагов — `.yk-scope .yk-steps:has(> .yk-step:nth-child(4)) { grid-template-columns: repeat(2, minmax(0, 1fr)); }` (в how-work всегда 4 → 2×2; в steps Москва 4 → 2×2, остальные 3 → 3 колонки). Без поддержки `:has()` деградация — 3 колонки (3+1) — приемлемо.
- Final CTA (секционный этап): 2 колонки ≥840 только при `.yk-final__panel:has(> .yk-cta)` — вне общих компонентов, но зафиксировано для согласованности.
- `:has()` поддержка — Chrome 105+/Safari 15.4+/Firefox 121+; Simply Static/Netlify не влияет (чистый CSS).

## 9. Accessibility

| Требование | Факт / значение |
|---|---|
| Focus | BASE `.yk-scope :focus-visible` (outline 2px, offset 2px, `#1F6FE0`): на `--yk-bg` ≈4,47:1, на белом ≈4,76:1, на `--yk-dark` ≈3,59:1 (≥3:1). Component-селекторы `.yk-btn`, `a.yk-chip`, `.yk-faq__q` — без scope (уже в BASE). Bridge не добавляет второе кольцо |
| Контраст CTA | primary: `--yk-ink` (#1F1B18) на `--yk-accent` (#FFD84D) ≈ **12,4:1** (было ≈1,5:1); secondary: `--yk-ink-inverse` на `--yk-dark` ≈16,3:1 |
| Контраст chip | `--yk-accent-ink` (#5A4200) на `--yk-accent-soft` (#FFF3C4) ≈ **8,2:1** |
| Контраст callout | `--yk-warn` (#8A5A00) на `--yk-warn-bg` (#FFF4DE) ≈ **5,4:1** |
| Disabled | `--yk-disabled-ink` #9C9083 на `--yk-disabled-bg` #EDE4D6 ≈ 2,1:1 — допустимо для неактивных элементов (WCAG 1.4.3 исключает disabled); `aria-disabled="true"` присутствует в разметке; `cursor: not-allowed`; без hover/press |
| Размеры нажатия | `.yk-btn` 48/52, `.yk-cta-large` 56, `.yk-chip` 36 (+ padding-зона), `.yk-faq__q` ≥44 (FAQ-этап); номер шага не интерактивен |
| Семантика | `ol.yk-steps` + `li`; `ul.yk-list` + `li`; `details/summary` (FAQ); `a` для ссылок; disabled — `span` без `href` (не фокусируется) |
| `list-style: none` | Отключение маркеров у `ul/ol` может убирать list-семантику в Safari/VoiceOver; маркеры рисуем `::before`; при необходимости `role="list"` — это PHP-правка (не входит в CSS-этап) — зафиксировать как ограничение |
| Декоративные элементы | Заглушка `.yk-media` — `aria-hidden="true"` (hero:120); `.yk-step__num` — `aria-hidden` отдельной PHP-правкой (Q13); иконка 🚀/стрелка — часть текста кнопки (чтение не ломается) |
| Reduced motion | блок MOTION отключает `animation`/`transition`; состояния (hover/focus/[open]) остаются и применяются мгновенно; `transition: none` у disabled |

---

## 10. Риски и зависимости

| # | Риск | Детали | Мера |
|---|---|---|---|
| 1 | Специфичность BRIDGE vs `conversion.css` | `.yk-cta-btn:hover` (0,2,0), `.yk-cta-secondary:hover` (0,3,0), `:hover .yk-cta-arrow` (0,3,0) | селекторы из §7.2 (0,2,0…0,4,1); без `!important` |
| 2 | **MOTION перекрывается компонентами** | `.yk-scope .yk-btn { transition: … }` (0,2,0) > `.yk-scope *` (0,1,0) — reduced-motion не сработает | при добавлении `transition` дополнить блок MOTION теми же селекторами с `transition: none; animation: none;` |
| 3 | Legacy-hover на disabled `span` | `.yk-cta-btn:hover` в `conversion.css` действует на `span` тоже (transform/фон/тень) | явные сбросы для `[aria-disabled="true"]` и `.yk-cta-btn--disabled` (§7.3), специфичность ≥ (0,3,0) |
| 4 | `:has()` | 2×2 для 4 шагов; 2 колонки final CTA | современные браузеры; fallback: 3+1 и 1 колонка (деградация без поломки) |
| 5 | `.yk-callout__text` — `div` и `p` | calculator:111 (`div`), steps:162/conditions:174 (`p`) | селектор только по классу; не использовать `.yk-callout__text p` / `div.yk-callout__text` |
| 6 | Вложенный список в шаге Москвы | `li.yk-step` содержит `ul.yk-list` (steps:151) | сетка шага не должна ломать вложенный список (`grid-column: 1 / -1` или блочная раскладка внутри `li`) |
| 7 | Проза `.yk-content` | произвольные Gutenberg/Kadence Blocks | только `:where(.yk-scope .yk-content) …`; `.kb-*` не трогать; проверить, что `:where()` не ломает специфичность |
| 8 | `list-style: none` и VoiceOver | Safari может убрать list-семантику | зафиксировать как известное ограничение; при необходимости `role="list"` — отдельная PHP-правка |
| 9 | **Визуальная проверка невозможна до интеграции** | `.yk-scope` в разметке нет, новые partials не рендерятся (реестр не подключён) | на этапе компонентов — только структурные проверки (lint, grep, специфичность); визуальный smoke-тест — после интеграции (или вручную в DevTools на тестовой разметке) |
| 10 | Кэш CSS | версия `yk-main-css` в `inc/assets.php` осталась `0.1.0` | жёсткая перезагрузка; обновление версии — отдельным согласованным шагом (вне этапа) |
| 11 | `.yk-cta-btn` — общий класс с legacy | `page-city.php` ×5, `archive-yc_city.php` ×1, `content-pages.php` ×10 | все bridge-селекторы только `.yk-scope …`; после реализации — grep-контроль |
| 12 | Нежелательные глобальные селекторы | — | компоненты только `.yk-scope .yk-*`; контекстные — внутри компонента |

## 11. Предлагаемый порядок реализации

| Шаг | Компонент | Проверка после шага |
|---|---|---|
| 1 | Section heading | lint; селекторы `.yk-scope .yk-section-head*`; grep |
| 2 | Buttons (`.yk-btn` + модификаторы) + **дополнить MOTION** | lint; `transition` в MOTION; `!important` = 0 |
| 3 | Chips (`.yk-chip`, `a.yk-chip`) | lint; grep |
| 4 | Lists (`.yk-list*`) | lint; маркер `::before` |
| 5 | Callouts (`.yk-callout*`) | lint; `__text` без привязки к тегу |
| 6 | Steps (`.yk-steps*`, media 960, `:has()`) | lint; проверить селектор `:nth-child(4)`; MOTION |
| 7 | Media (`.yk-media*`) | lint; `aspect-ratio` |
| 8 | CTA wrapper (`.yk-cta`, mobile 100%) | lint; O-6.2-2 |
| 9 | **CTA BRIDGE** (`.yk-scope .yk-cta-*`) | grep: все `.yk-cta`-селекторы с `.yk-scope`; таблица специфичности §7.2; MOTION для bridge; legacy не изменён |
| 10 | Prose (`.yk-content`, `.yk-local`) | lint; `:where()`; `.kb-*` не затронуты |
| 11 | Финальная проверка | lint + brace-balance; `!important` = 0; `url(`/`@import` = 0; MOTION — последний раздел; список селекторов |

Порядок: от простых общих к рискованным (BRIDGE — после `.yk-cta`, проза — последней из-за сложных контекстных селекторов).

## 12. Открытые решения

| ID | Вопрос | Рекомендация | Блокирует |
|---|---|---|---|
| **O-6.2-1** | 2×2 для 4 шагов: механизм `:has(> .yk-step:nth-child(4))` (в каком-либо CSS-правиле) | принять `:has()`; fallback 3+1 | шаг 6 |
| **O-6.2-2** | `.yk-cta` на ≤559: кнопка `width: 100%` — общее правило обёртки? | да (DS §8: mobile CTA на всю ширину) | шаг 8 |
| **O-6.2-3** | Цвет маркера `.yk-list--bullets::before` (в DS не зафиксирован) | `--yk-accent` (брендовый), либо `--yk-ink-3` | шаг 4 |
| **O-6.2-4** | Дополнение MOTION селекторами компонентов с `transition` | обязательно (иначе (0,2,0) перекроет (0,1,0)) | шаги 2, 9 |
| **O-6.2-5** | `.yk-cta-note`: `--yk-fs-xs` (13px) vs `--yk-fs-sm` (14px, как в legacy) | `--yk-fs-xs` + `--yk-ink-3` | шаг 9 |
| **O-6.2-6** | `.yk-btn--link`: стрелка `::after` «→» (как в legacy `.yk-cta-arrow`) | да; hover-сдвиг отключён reduced-motion | шаг 2 |
| **O-6.2-7** | `.yk-btn--link`: цвет (DS не фиксирует) | `--yk-ink`, hover `--yk-info` | шаг 2 |
| **O-6.2-8** | Перенумерация разделов: `4. COMPONENTS`, `5. MOTION` (баннер обновить) | да | шаг 1 |

## 13. Итоговый вердикт

**`READY WITH DECISIONS`.**

- Разметка 11 partials стабильна; общие компоненты определены (9 групп), секционные карточки корректно исключены; `main.css` свободен от компонентных правил — поле для реализации чистое.
- Токенов достаточно; новых значений не требуется; контрасты основных пар соответствуют AA.
- CTA BRIDGE изолируем через `.yk-scope`; legacy не затрагивается; disabled-`span` требует явных сбросов из-за legacy-правила `.yk-cta-btn:hover`.
- Блокеров нет; до реализации нужны ответы на O-6.2-1…8 (критичны для шагов: O-6.2-1 — шаги, O-6.2-4 — любые компоненты с `transition`, O-6.2-2 — `.yk-cta`).
- Ограничение этапа: визуально проверить компоненты можно только после интеграции `.yk-scope`/секций; на этапе реализации — структурные проверки.

**Режим:** READ-ONLY соблюдён — CSS, PHP, JS, preview, DS, плагин, ACF, БД и настройки WordPress не изменялись; создан только этот отчёт.

**Остановка:** аудит завершён; реализация компонентов и CTA BRIDGE не начиналась — жду решений по O-6.2 и отдельного разрешения.