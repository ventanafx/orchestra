# STAGE 3-04.6.3.4.0 — FINAL CSS READINESS AUDIT (READ-ONLY)

**Дата:** 19.12.2026. **Режим:** строго READ-ONLY (чтение файлов, grep/parse-проверки, HTTP-проверка не выполнялась — см. §8). Ни один файл проекта не изменялся; создан только этот отчёт.

**Проверяемый объект:** `app/public/wp-content/themes/kadence-child/assets/css/main.css` — 29 462 Б, 922 строки, SHA-256 (16) `2EFB03D3234BA530`.

---

## 1. Общий вердикт

**`READY WITH DECISIONS`** — **компонентный слой готов**; интеграция новых городских шаблонов ещё не может быть завершена, потому что **секционные стили (P0) и PHP-обвязка (P0) не реализованы** — это запланированные следующие этапы, а не дефекты текущего CSS.

Обоснование:
- `main.css` синтаксически корректен (`{}` 97/97, глубина 0, 402 декларации, 6 `@media`, пустых блоков 0), дублей селекторов нет, `!important` — 0 в объявлениях, внешних зависимостей нет, объём 28,8 КБ (< 50 КБ бюджета DS §9).
- Токены: 87 уникальных (без изменений значений); используются 60; 28 зарезервированы под секции/документацию.
- Изоляция соблюдена: компонентные правила — под `.yk-scope` (117 вхождений), legacy-селекторы `conversion.css` не тронуты, калькулятор не затронут (единственное упоминание `#calc-yandex-eda` — в комментарии, стр. 16).
- **Покрытие:** из 71 уникального класса partials стилизовано **32**; **39** — секционные классы (hero, calc wrapper, formats, conditions, audience, local, faq, final, how-work) — их CSS ещё нет.
- **Интеграция не выполнена:** `inc/sections.php` не подключён в `functions.php` (0 вхождений), `single-yc_city.php` по-прежнему подключает legacy `page-templates/page-city.php`, `.yk-scope` в разметке отсутствует → все scoped-правила пока не применяются.

---

## 2. Матрица покрытия компонентов

### 2.1. Разделы `main.css`

| Раздел | Строки | Правил* | Фактическая разметка | Статус |
|---|---|---|---|---|
| 1. TOKENS | 27–168 | 1 `:root` + 2 media override | — | **Готово** (87 токенов; 4 намеренных media-override: `--yk-gutter`, `--yk-gap-card`, `--yk-pad-card`, `--yk-btn-h`) |
| 2. BASE | 171–238 | 6 | `.yk-scope` (будет на интеграции), фокус, `.yk-visually-hidden` | **Готово** |
| 3. LAYOUT | 239–272 | 5 | `.yk-container`, `--wide` (calc), `.yk-section`, `.yk-grid`, `.yk-stack` | **Готово**; `.yk-grid`/`.yk-stack` в partials пока не используются |
| 4.1 SECTION HEADING | 276–306 | 3 | `div.yk-section-head` → `h2.__title` + `p.__lead` (7 секций) | **Готово** |
| 4.2 BUTTONS | 307–401 | 12 | `a.yk-btn` + `--primary/--outline/--link/--lg` (hero, formats) | **Готово** |
| 4.3 CHIPS | 402–432 | 4 | `span.yk-chip` (hero); `a.yk-chip` — резерв | **Готово** |
| 4.4 LISTS | 433–463 | 5 | `ul.yk-list.yk-list--bullets > li.yk-list__item` (6 списков, 4 секции) | **Готово** (нативные маркеры) |
| 4.5 CALLOUTS | 464–504 | 4 | 3 места: base (steps, conditions), `--warn` (calculator), `__title` (conditions), `__text` (`div`/`p`) | **Готово** |
| 4.6 STEPS | 505–601 | 7 + media 960 (3) | `ol.yk-steps > li.yk-step` (how-work 4; steps 3/Москва 4) | **Готово** (лента <960, 3 кол. / 2×2 ≥960) |
| 4.7 MEDIA | 602–640 | 2 + media 1024 (1) | `div.yk-media.yk-media--hero` + `img.yk-media__img` / заглушка (hero) | **Готово** |
| 4.8 CTA BRIDGE | 641–784 | 16 + media 560 (1) | `[yk_cta_button]`: `.yk-cta-wrap`, `.yk-cta-btn`, disabled `span`, `.yk-cta-note`; обёртка `.yk-cta` | **Готово** (legacy не затронут) |
| 4.9 PROSE | 785–902 | 16 | `div.yk-content` → `the_content()`: `p`, `h2/h3`, `a`, `ul/ol`, `table`, `figure` | **Готово** (контент пока пуст у всех 20 городов) |
| 5. MOTION | 903–922 | 1 `@media` | `.yk-scope` tree | **Готово**; последний блок |

\* правила с многострочными селекторами могут считаться как 1 блок; порядок величины подтверждён отчётами 3.3.1–3.3.8.

### 2.2. Секции (11 partials): что покрыто, что нет

| # | Секция (файл) | Компоненты (готовы) | Секционные классы без CSS (**39**) | Статус секции |
|---|---|---|---|---|
| 1 | hero (`hero.php`) | `.yk-btn*`, `.yk-chip`, `.yk-media*` (4.2/4.3/4.7) | `yk-hero`, `yk-hero--city`, `yk-hero__grid`, `__body`, `__eyebrow`, `__title`, `__lead`, `__actions`, `__chips` (9) | **CSS секции не готов** |
| 2 | calculator (`calculator.php`) | `.yk-section-head`, `.yk-container--wide`, `.yk-callout--warn`, `.yk-list`, `.yk-cta` | `yk-calc-section`, `yk-calc-shell`, `yk-calc-mobile-cta`, `yk-calc-note` (4) | **не готов** |
| 3 | formats (`formats.php`) | `.yk-section-head`, `.yk-btn--link` | `yk-formats`, `yk-formats__grid`, `yk-format-card`, `__title`, `__list` (5) | **не готов** |
| 4 | how_work (`how-work.php`) | `.yk-section-head`, `ol.yk-steps` | `yk-how-work` (1; плюс контекстный `<p>`-note) | **частично; обвязка не готова** |
| 5 | conditions (`conditions.php`) | `.yk-section-head`, `.yk-callout` (title+text) | `yk-conditions`, `yk-conditions__grid`, `yk-cond-panel`, `__title`, `__list` (5) | **не готов** |
| 6 | steps (`steps.php`) | `.yk-section-head`, `ol.yk-steps`, `.yk-list`, `.yk-callout`, `.yk-cta` | `yk-steps-section` (1; обёртка, возможно без правил) | **практически готов** (проверить на интеграции) |
| 7 | content_zone (`content-zone.php`) | `.yk-content` prose (4.9) | `yk-content-zone` (обёртка; правил не требует) | **Готов** (контент сейчас пуст) |
| 8 | audience (`audience.php`) | `.yk-section-head`, `.yk-list` | `yk-audience`, `__grid`, `yk-aud-tile`, `__title`, `__text` (5; + контекстные `h3`) | **не готов** |
| 9 | local (`local.php`) | `.yk-list` (4.4) | `yk-local` (1) + **проза 8A/8B (`h2/h3/p` без классов) — не стилизована** | **не готов** (см. P1-1) |
| 10 | faq (`faq.php`) | `.yk-section-head__title`; focus-селектор `.yk-faq__q` (BASE) | `yk-faq-section`, `yk-faq`, `yk-faq__item`, `yk-faq__a` (4) | **не готов** |
| 11 | final_cta (`final-cta.php`) | `.yk-cta` (4.8) | `yk-final`, `yk-final__panel`, `__lead`, `__disclaimer` (4) | **не готов** |

Итог: компоненты внутри секций готовы; **у 9 из 11 секций нет собственных секционных стилей** (обёртки/сетки/карточки/аккордеон/панель). Секции `content_zone` и `steps` фактически покрыты.

### 2.3. Сводные цифры

| Метрика | Значение |
|---|---|
| Классов в partials (уникальных) | 71 |
| Из них с CSS в `main.css` | **32** |
| Без CSS (секционные) | **39** |
| Классы CSS вне partials (шорткод/утилиты/резерв) | `.yk-scope`, `.yk-grid`, `.yk-stack`, `.yk-visually-hidden` (утилиты); `.yk-cta-*` (шорткод `affiliate.php`) |
| CSS-правил с префиксом `.yk-scope` | 117 вхождений `.yk-scope` |
| Нескоупленные (по дизайну) | `:root`; `.yk-btn:focus-visible`, `a.yk-chip:focus-visible`, `.yk-faq__q:focus-visible` (Q-CSS-1); `.yk-container`, `.yk-container--wide`, `.yk-section`, `.yk-grid`, `.yk-stack`, `.yk-visually-hidden` (LAYOUT/BASE) |
| Токены: определено / используется / не используется | 87 / 60 / 28 |
| `@media` в `main.css` | 6: `768` (:156, токены), `1024` (:164, токены), `960` (:588, steps), `1024` (:635, media-hero), `560` (:779, CTA width), `prefers-reduced-motion` (:912) |
| Размер | 29 462 Б (≈28,8 КБ) |

---

## 3. Найденные конфликты и риски

### 3.1. Каскад и специфичность

- **Порядок загрузки** (`inc/assets.php`): Kadence (родитель) → `conversion.css` (`yk-conversion-css`, 1.0.0, без зависимостей) → **`main.css`** (`yk-main-css`, 0.1.0, depends on conversion) → инлайн-`<style>` плагина (в теле, только при рендере шорткода). `main.css` — последний из файлов темы → при равной специфичности его правила выигрывают.
- **Пересечение с `conversion.css`** — только классы `.yk-cta-*` (legacy, строки 7–57). Все они перекрыты scoped-правилами 4.8 с большей специфичностью (`.yk-scope .yk-cta-btn` (0,2,0) > `.yk-cta-btn` (0,1,0); `a.yk-cta-btn:hover` (0,3,1) > `:hover` (0,2,0); disabled-hover (0,4,0) > legacy hover). `!important` не требуется. Legacy-страницы (без `.yk-scope`) правила 4.8 не затрагивают.
- **Внутренние пересечения `main.css`** (аддитивные, без конфликтов):
  - `.yk-media` (0,2,0, 16/10) → `@media 1024 .yk-media--hero` (0,3,0, 4/3);
  - `.yk-cta-btn` (0,2,0) → `--secondary` (0,3,0) → `a:hover/:active` (0,3,1) → `--secondary:hover/:active` (0,4,1) → disabled (0,3,0) / disabled:hover (0,4,0) — disabled идёт позже и перекрывает по фону/цвету;
  - `.yk-steps` 3 колонки (0,2,0) → `:has(> .yk-step:nth-child(4))` (0,4,0) 2×2;
  - `.yk-scope .yk-content > p` (0,2,1) не конфликтует с `.yk-list`/`.yk-callout` (другие контейнеры).
- **Focus без двойного кольца:** единственное focus-правило в BASE (`.yk-scope :focus-visible` + 3 нескоупленных селектора, один `outline`); ни один компонент не задаёт `outline`/focus-`box-shadow`.
- **Наследование от Kadence:** `.yk-scope` (BASE, стр. 174–181) задаёт `font-family/size/line-height/color` → компоненты наследуют базу; `margin: 0` у заголовков/абзацев/списков компонентов нейтрализует глобальные отступы. В `4.9` правила применяются **только к прямым детям** `.yk-content`, поэтому обёртки и внутренности Gutenberg/Kadence Blocks не переопределяются. Риск остаётся только для `.yk-local` (8A/8B) — см. P1-1.
- **Активный и disabled CTA:** активный — `a.yk-cta-btn` (accent/ink, hover/active из палитры); disabled — `span.yk-cta-btn--disabled[aria-disabled="true"]` (disabled-палитра, `not-allowed`, hover-сбросы, без `href`). Hover/active заданы только для `<a>` — `span` их не получает; legacy-hover на `span` перекрыт.

### 3.2. Брейкпоинты

| Breakpoint | Где используется | Оценка |
|---|---|---|
| **480** | только плагин калькулятора (`@media max-width: 480px`, стр. 797/1365) | вне нашей зоны; конфликтов нет |
| **560** | `main.css:779` (`.yk-cta .yk-cta-btn` width: 100% → auto); DS `--yk-bp-sm` | согласовано (O-6.2-2) |
| **768** | `main.css:156` (токены: `--yk-gap-card`, `--yk-pad-card`, `--yk-btn-h`); `conversion.css` ×5; DS `--yk-bp-md` | согласовано |
| **820** | только плагин (`max-width: 820px`, `.calc-btn` скрыт); `main.css` не использует | `.yk-calc-mobile-cta` (показ ≤820) — ещё не реализовано (этап calc); не противоречие |
| **840** | в `main.css` **нет** | нужен для final CTA 2 колонки (DS §8, O-CSS-4) — будет на этапе секции final_cta |
| **960** | `main.css:588` (`.yk-steps`: 3 колонки / 2×2) | по решению Q-CSS-3; **DS §8 (Medium, стр. 598) всё ещё пишет «шаги 3 колонки» с 768** — документальное расхождение (D-1) |
| **1024** | `main.css:164` (токены `--yk-gutter: 32px`), `main.css:635` (media-hero 4/3); DS `--yk-bp-lg` | согласовано |
| **1280** | только токен `--yk-bp-xl` (documentation only) | по дизайну: контейнер не растягивается, media не нужен |

**Вывод:** функциональных конфликтов брейкпоинтов нет; 960/840 — компонентные значения вне шкалы 560/768/1024/1280 (зафиксированы решениями); 480/820 принадлежат плагину.

### 3.3. Доступность

| Пункт | Факт |
|---|---|
| Контраст | CTA primary `--yk-ink` на `--yk-accent` ≈ 12,4:1; secondary `--yk-ink-inverse` на `--yk-dark` ≈ 16,3:1; chip `--yk-accent-ink` на `--yk-accent-soft` ≈ 8,2:1; callout warn: заголовок ≈ 5,4:1, текст ≈ 9,6:1; focus-кольцо `#1F6FE0` на `--yk-bg` ≈ 4,47:1 (≥3:1 для UI), на белом ≈ 4,76:1, на `--yk-dark` ≈ 3,59:1 |
| Focus-visible | Один `outline` 2px + `offset 2px` (BASE); `.yk-btn:focus-visible`, `a.yk-chip:focus-visible`, `.yk-faq__q:focus-visible` — нескоупленно (Q-CSS-1); `.yk-cta-btn` — через `.yk-scope :focus-visible`; bridge не добавляет второе кольцо |
| Disabled | `aria-disabled="true"` в разметке шорткода; палитра `--yk-disabled-*`; `cursor: not-allowed`; hover/active нейтрализованы; `span` не фокусируется; контраст disabled ≈ 2,1:1 — допустимо (WCAG 1.4.3 исключает неактивные) |
| Reduced motion | MOTION отключает `animation`/`transition` в `.yk-scope`; в компонентах **все** `transition` — `none` (строки 683, 739, 762, 918), т.е. движения нет в принципе → предпочтение соблюдено |
| Семантика списков | `.yk-list` — нативные маркеры (`list-style: disc` + `::marker`), семантика сохранена; `.yk-content > ul/ol` — тоже нативные; **`.yk-steps` — `list-style: none`** (скрыта нативная нумерация `<ol>`; возможна потеря list-семантики в Safari/VoiceOver — см. P1-2) |
| Нумерация шагов | визуальная `.yk-step__num`; `aria-hidden` (Q13) в PHP не добавлен — фиксируется как PHP-правка |
| Интерактивные элементы | `.yk-btn`/`.yk-cta-btn` — `<a>`; disabled — `span`; `a.yk-chip` — будущая ссылка; FAQ — `<details>/<summary>` (CSS ещё не написан); размеры: кнопки 48/52/56, chip 36 + padding, focus-visible у всех |
| Увеличение текста | размеры на `rem`/`clamp`, `min-height` вместо `height` у кнопок/chip, `overflow-wrap` у прозы и ссылок; фиксированные `px` — только padding/геометрия; риска обрезки при zoom не выявлено |

### 3.4. Изоляция

- Legacy-страницы: ни один класс `main.css` не встречается в `page-city.php`, `archive-yc_city.php`, `content-pages.php`, `page-calculator.php` (проверено ранее; исключение — `.yk-cta-*`, перекрытые только под `.yk-scope`, которого в legacy нет).
- Legacy CTA вне `.yk-scope` сохраняет вид `conversion.css:7–57` (9 правил не менялись).
- Калькулятор: в `main.css` нет селекторов `#calc-yandex-eda`, `.calc-*`, `calculator__*`, `income_text_container`, `refferal*` — единственное упоминание `#calc-yandex-eda` — комментарий (стр. 16); инлайн-стили плагина (ID-специфичность) не переопределяются.
- Kadence/Gutenberg: нет глобальных `body/h1/p/a/ul/...`; в `4.9` — только прямые дети `.yk-content`; `.kb-*`/`.kadence-*` не стилизуются.
- Observation (P2): `.yk-container*`, `.yk-section`, `.yk-grid`, `.yk-stack`, `.yk-visually-hidden` и 3 focus-селектора не имеют префикса `.yk-scope` — это LAYOUT/BASE из этапа 6.1 и утверждённые Q-CSS-1; классы отсутствуют в legacy → безопасны.

### 3.5. Техническое качество

| Пункт | Результат |
|---|---|
| Синтаксис | `{}` 97/97, глубина 0, 402 декларации, 6 `@media`, пустых блоков 0, `;;` 0 (Node-парсер, 3.3.8) |
| Дубли селекторов | 0 (78 однострочных открывающих правил); 2 блока `@media (min-width: 1024px)` — разные (токены и media-hero), не дубли |
| Неиспользуемые селекторы | `.yk-grid`, `.yk-stack`, `.yk-visually-hidden` — утилиты без разметки пока; `.yk-cta-small`/`.yk-cta-secondary` — API шорткода (в новых partials не используются, в legacy да); `a.yk-chip` — резерв (Q7); иных «мёртвых» правил нет |
| Неиспользуемые токены (28) | `--yk-bg`, `--yk-bp-sm/md/lg/xl` (doc-only), `--yk-danger/-bg/-border`, `--yk-ease`, `--yk-field-h`, `--yk-fs-eyebrow`, `--yk-fs-h1`, `--yk-info-bg/-border`, `--yk-ink-inverse-2`, `--yk-lh-eyebrow`, `--yk-lh-h1`, `--yk-pad-card`, `--yk-radius-lg`, `--yk-shadow-sm/-md`, `--yk-success/-bg/-border`, `--yk-surface`, `--yk-tr-eyebrow`, `--yk-tr-h1`, `--yk-tr-xs` — резерв под секции/документацию, не удалять. `--yk-stack-gap` в `var(--yk-stack-gap, …)` — намеренный локальный параметр |
| Внешние зависимости | `url(` 0, `@import` 0, `http(s)://` 0, `@font-face` 0 (Golos Text не подключён — fallback-стек) |
| Объём | 29 462 Б (≈28,8 КБ) < 50 КБ (DS §9 п.9) |
| Кэширование/версии | `yk-conversion-css` 1.0.0; `yk-main-css` 0.1.0 (depends on conversion); `yk-calculator-js` 1.0.0; `yk-main-js` 0.1.0. **Версию `main.css` нужно поднять при интеграции** (иначе браузерный кэш) |
| `style.css` | 13 строк, правил нет — ок |

### 3.6. Визуальная готовность — что НЕЛЬЗЯ проверить сейчас

- `.yk-scope` в разметке отсутствует; `inc/sections.php` не подключён (`functions.php` — 0 вхождений), `single-yc_city.php` подключает legacy `page-templates/page-city.php` → новые partials **не рендерятся**, scoped-правила к DOM не применяются.
- Все 20 городов имеют пустой `post_content` (REST-проверка: 20/0) → контент-зона не выводится.
- Следовательно, нельзя проверить: фактические отступы/ритм между секциями; переносы строк и высоту первого экрана (hero); вид калькулятора во внешней оболочке; сетки/карточки форматов, условий, аудитории; FAQ `details` (закрыт/открыт/`[open]`/маркер); финальную панель; фокус-кольцо на реальных фонах (обрезка в FAQ); поведение 320–1440 px; горизонтальный скролл; реальный контраст на рендере; работу `:has()` в браузерах заказчика.
- Вывод о визуальном качестве по одним селекторам **не делается** — текущий статус: структурно-техническая готовность подтверждена, визуальное приёмочное тестирование впереди (после интеграции и наполнения).

### 3.7. Сводный реестр рисков

| ID | Приоритет | Риск / пробел | Детали и рекомендация |
|---|---|---|---|
| **P0-1** | P0 | Нет секционных стилей (39 классов, 9 секций) | hero (9), calc (4), formats (5), conditions (5), audience (5), faq (4), final (4), local (1), how-work (1). Без них новая страница не готова. Реализовать секционные подэтапы (4.10+) до интеграции |
| **P0-2** | P0 | PHP-интеграция не выполнена | `.yk-scope` не добавлен; реестр `inc/sections.php` не подключён; `single-yc_city.php` → legacy. Отдельный интеграционный этап (не CSS) |
| **P1-1** | P1 | `.yk-local` проза не стилизована | `local.php` выводит 8A HTML (`h2/h3/p/ul/li` без классов) или 8B (`h2`, `h3` + `.yk-list`). Заголовки/абзацы получат стили Kadence/UA. Нужен блок правил `.yk-scope .yk-local …` (по DS §7.8) — как 4.10 |
| **P1-2** | P1 | `.yk-steps` `list-style: none` + `aria-hidden` (Q13) | Потенциальная потеря list-семантики в Safari/VoiceOver; меры: `role="list"` на `ol` и/или `aria-hidden="true"` на `.yk-step__num` — PHP-правка на интеграции |
| **P1-3** | P1 | Motion отсутствует | Все `transition: none`; reduced-motion соблюдён, но hover резок. O-6.2-4: при добавлении motion дополнить MOTION селекторами компонентов (0,2,0) |
| **P1-4** | P1 | Документальные расхождения DS 1.1 | §8 Medium: шаги 3 колонки с 768 (факт 960); §7.10 без 2 колонок ≥840 (будет в final); §5.1 wide; §9 п.3 / §12.2 D4 — бридж только `.yk-scope`; 30 токенов не описаны. Синхронизировать DS отдельным документным шагом |
| **P1-5** | P1 | Хлебные крошки вне 11 partials | `.yk-breadcrumbs` стилизованы только в legacy (`conversion.css:455–460`, синие ссылки). При интеграции решить: оставить legacy-вид, стилизовать в `main.css` (DS §7.12) или не выводить |
| **P1-6** | P1 | `.yk-faq` CSS не написан, а focus-правило для `.yk-faq__q` уже есть | Безвредно (селектор не матчится), но к этапу FAQ нужно реализовать `details/summary`, `[open]`, маркер-псевдоэлемент (RD-2), проверить обрезку кольца |
| **P2-1** | P2 | Неиспользуемые утилиты | `.yk-grid`, `.yk-stack`, `.yk-visually-hidden` — без разметки; оставить (резерв), проверить при секциях |
| **P2-2** | P2 | 28 неиспользуемых токенов | Резерв секций (`--yk-fs-h1`, `--yk-shadow-*`, `--yk-pad-card`, `--yk-surface`, `--yk-ease`, `--yk-success/info/danger*`, `--yk-ink-inverse-2`, `--yk-radius-lg`, `--yk-field-h`, `--yk-bg`) и doc-only `--yk-bp-*`, `--yk-tr-xs`. Не удалять |
| **P2-3** | P2 | `@media (min-width:1024px)` дважды | Токены (:164) и media-hero (:635) — разные блоки; допустимо, но при желании объединить в секции 4.7 |
| **P2-4** | P2 | 960/840 вне шкалы DS 560/768/1024/1280 | Компонентные bп (Q-CSS-3, O-CSS-4); отразить в DS §5.3/§8 |
| **P2-5** | P2 | `.yk-content > p a` при шорткоде внутри `<p>` | Крайний случай: ссылка CTA внутри абзаца получит цвет ссылок прозы; в Gutenberg шорткод — отдельный блок (не внутри p) |
| **P2-6** | P2 | Версия CSS `0.1.0` | При интеграции поднять версию `yk-main-css` (PHP-правка `inc/assets.php`) |
| **P2-7** | P2 | Открытые визуальные решения прежних этапов | O-4.5-1 (рамка callout `--yk-accent`), O-4.6-1 (линия шагов ≥960), O-4.7-1 (dashed-рамка с фото), O-4.7-2 (4/3 с 1024), O-4.8-1 (отступ `.yk-cta` в calc), O-4.9-1…7 (prose) |

---

## 4. Вопросы, требующие решений

| ID | Вопрос | Рекомендация | Когда нужно |
|---|---|---|---|
| **Q-A1** | Очередность: сначала все секционные CSS (P0-1), затем интеграция — или интеграция раньше с «пустыми» секциями? | Сначала секционные CSS (hero, calc, formats, conditions, audience, local, faq, final, how-work), затем интеграция — иначе тестировать нечего | до следующего этапа |
| **Q-A2** | Разбивка секционных CSS на этапы | Группами: (a) hero + how-work note; (b) calculator wrapper; (c) formats + conditions; (d) audience + local prose; (e) faq + final CTA | до старта |
| **Q-A3** | `.yk-local` проза (P1-1) | Отдельный подэтап `4.10 LOCAL PROSE` (h2/h3/p/ul внутри `.yk-local`, 8A/8B) по DS §7.8; использовать те же принципы, что 4.9 (прямые дети) | в очереди секций |
| **Q-A4** | Хлебные крошки (P1-5) | Решить: не выводить в новом шаблоне (сейчас их нет в 11 partials) или стилизовать `.yk-breadcrumbs` в `main.css` по DS §7.12 | на интеграции |
| **Q-A5** | Семантика шагов (P1-2) | На интеграции добавить `aria-hidden="true"` на `.yk-step__num` (Q13) и, при необходимости, `role="list"` на `ol.yk-steps` | PHP-этап |
| **Q-A6** | Motion/переходы (P1-3) | Отдельный шаг: добавить transition для `.yk-btn`, `a.yk-cta-btn`, `a.yk-chip` и парные переопределения в MOTION | после секций |
| **Q-A7** | Открытые визуальные O-пункты (P2-7) | Закрыть на визуальном тесте после интеграции (списком) | визуальный этап |
| **Q-A8** | Синхронизация DS 1.1→1.2 (P1-4) | Отдельный документный шаг (не смешивать с CSS) | параллельно/после |

## 5. Что можно отложить до визуальной интеграции

1. Все визуальные уточнения значений: отступы (`1em`, `6px`, `14/18px`, `10px` gap), рамка callout (`--yk-accent` vs `--yk-border`), цвет ссылок прозы, dashed-рамка `.yk-media` при фото, пропорция hero 4/3 (1024 vs 768), линия шагов на ≥960, ширина/отступ `.yk-cta` в калькуляторе.
2. Мелкие косметики: объединение двух `@media (min-width: 1024px)`; удаление лишних пустых строк в конце файла.
3. Поднятие версии `yk-main-css` (сделать в момент интеграции вместе с PHP-правкой).
4. Проверку `.yk-grid`/`.yk-stack`/`.yk-visually-hidden` (использовать или удалить — решить при секциях).
5. Проверку `:has()` в целевых браузерах (fallback: 3+1 для шагов; 1 колонка final CTA).
6. Прогон контента через `.yk-content` prose (сейчас все `post_content` пусты) — после наполнения.

---

## 6. Рекомендованная последовательность следующих этапов

1. **Секционные CSS, группа A:** hero (`yk-hero*`, `.yk-hero__actions/__chips/__media` — с учётом O-CSS-11 padding), how-work (`<p>` note, обёртка).
2. **Секционные CSS, группа B:** calculator wrapper (`yk-calc-section`, `yk-calc-shell`, `yk-calc-note`, `.yk-calc-mobile-cta` — показ ≤820; не трогать `#calc-yandex-eda`).
3. **Секционные CSS, группа C:** formats (`yk-formats__grid`, `yk-format-card*`, `h4`, `li`, 3 модификатора `--walk/--bike/--car`) + conditions (`yk-conditions__grid`, `yk-cond-panel*`, маркер «✓» `--yk-success`).
4. **Секционные CSS, группа D:** audience (`yk-audience__grid`, `yk-aud-tile*`, `h3`) + **local prose** (`.yk-local` 8A/8B — Q-A3).
5. **Секционные CSS, группа E:** faq (`details/summary`, `[open]`, псевдо-маркер RD-2) + final CTA (`yk-final__panel`, тёмная панель, 2 колонки ≥840 через `:has(> .yk-cta)`).
6. **Визуальные уточнения и motion (опционально):** закрыть O-пункты; при добавлении transition — дополнить MOTION (O-6.2-4).
7. **Интеграционный этап (PHP):** подключить `inc/sections.php` в `functions.php`, тонкий `single-yc_city.php` → `yk_render_city_sections()`, обёртка `.yk-scope`, поднять версию `yk-main-css` (0.1.0 → напр. 1.0.0), `aria-hidden` на `.yk-step__num` (Q13), решение по breadcrumbs (Q-A4).
8. **QA после интеграции:** 20/20 городов, скриншоты 320–1440, контраст/focus/disabled, калькулятор не затронут, legacy-страницы без изменений; visual smoke-проход.
9. **Наполнение контент-зоны** (Москва, блок 6b) и проверка 4.9 prose на реальном контенте.
10. **Синхронизация документации** (DS 1.2) — отдельным шагом.

## 7. Полный список проверенных файлов

| Файл | Размер / строк | Что проверено |
|---|---|---|
| `app/public/wp-content/themes/kadence-child/assets/css/main.css` | 29 462 Б / 922 | полностью: разделы, селекторы, токены, media, дубли |
| `…/assets/css/conversion.css` | 9 379 Б / 463 | `.yk-cta-*` (7–57), media 768 (×5), legacy-классы, пересечения с `main.css` |
| `…/style.css` | 1 069 Б / 13 | нет правил |
| `…/inc/assets.php` | 1 359 Б / 50 | порядок, зависимости, версии |
| `…/inc/sections.php` | 11 810 Б / 289 | реестр 11 секций, not connected |
| `…/inc/affiliate.php` | 8 270 Б / 253 | вывод `[yk_cta_button]` (228–246) |
| `…/functions.php` | 13 068 Б / 290 | подключения модулей (`sections.php` — 0) |
| `…/single-yc_city.php` | 252 Б / 11 | legacy-подключение `page-city.php` |
| `template-parts/city/hero.php` | 5 449 Б / 126 | разметка, классы |
| `…/calculator.php` | 8 389 Б / 157 | разметка, вызов шорткода |
| `…/formats.php` | 7 537 Б / 138 | разметка, `.yk-btn--link` |
| `…/how-work.php` |4 422 Б / 96 | `ol.yk-steps` (4), note `<p>` |
| `…/conditions.php` | 14 279 Б / 180 | сетка, панели, callout |
| `…/steps.php` | 10 657 Б / 174 | 3/4 шага, `.yk-list` в шаге, callout, `.yk-cta` |
| `…/content-zone.php` | 7 501 Б / 185 | `.yk-content`, пустой контент |
| `…/audience.php` | 6 291 Б / 117 | сетка, плитки, `h3`, `.yk-list` |
| `…/local.php` | 4 501 Б / 106 | 8A/8B, `.yk-list` |
| `…/faq.php` | 4 458 Б / 116 | `details/summary` |
| `…/final-cta.php` | 4 222 Б / 82 | панель, `.yk-cta` |
| `plugins/kurier-calculator/kurier-calculator.php` | 100 177 Б | границы: media 820/480, `#calc-yandex-eda` — только чтение |
| `Референс/DESIGN_SYSTEM_SPEC.md` | ред. 1.1 | §3–§8, §6.4, §7.1/7.13/7.17/7.20, §8, §9 |
| `Референс/STAGE3_04_6_2_CSS_IMPLEMENTATION_READINESS.md` | — | §5–§15 |
| `Референс/STAGE3_04_6_2_1_CSS_DECISIONS_VERIFICATION.md` | — | Q-CSS-1…12, O-1…O-6 |
| `STAGE3_04_6_3_3_1…3_3_8` отчёты (8 файлов) | 10 693–17 858 Б | реализованные разделы 4.1–4.9 |
| `MOSCOW_PAGE_DRAFT.md` (блок 6b) | — | состав контент-зоны |
| REST API `/wp-json/wp/v2/yc_city` | 20 items | `post_content`: 20/0 пустых |

## 8. Подтверждение READ-ONLY

- Все действия этапа — только чтение: `Get-Content`, `Select-String`, regex-анализ, `Get-FileHash`, REST GET-запрос (не изменяет данные), PHP/Node-скрипты не создавались (использованы только чтение и парсинг в памяти).
- В проекте **ни один файл не изменён**: скан mtime за 20 минут до начала этапа показывает последние изменения `main.css` (16:05:56) и отчёта 3.3.8 (16:10:15) — оба относятся к предыдущему этапу и не тронуты в рамках аудита.
- Единственный созданный файл — этот отчёт: `Референс/STAGE3_04_6_3_4_0_FINAL_CSS_READINESS_AUDIT.md`.
- Рекомендации и риски выше — не исправления; ничего не правилось и не подключалось.

**Конец аудита.** Жду решения по Q-A1…Q-A8 и отдельного разрешения на следующий этап.