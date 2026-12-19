# STAGE 3-04.6.3.5.1 — HERO + HOW-WORK SECTION CSS: отчёт о реализации

**Дата:** 19.12.2026. **Область:** только `assets/css/main.css` (`kadence-child`). **Реализовано:** секционный слой — `4.10 SECTION: HERO` (12 правил) и `4.11 SECTION: HOW-WORK` (1 правило) перед `5. MOTION`.

---

## 1. Состояние файла до и после

| Параметр | До | После |
|---|---|---|
| Размер | 29 462 Б | 32 981 Б (+3 519) |
| Строк | 922 | 1 033 (+111) |
| SHA-256 | `2EFB03D3234BA530ABA54F363221EA3C54759F894586729180EEFD5CFB1720D4` | `C13051D19003EE6153761539408AE41532516291C29CB00FB53A194070540272` |
| Токены `--yk-*` | 87 / 91 | 87 / 91 — без изменений |
| Неиспользуемых токенов | 28 | **22** (задействованы 6: eyebrow + h1) |
| `@media` | 6 | **8** (+560 hero, +768 hero) |

**Резервная копия:** `%TEMP%\yk36351_main_before.css` (29 462 Б, SHA `2EFB03D3…1720D4`, вне проекта).

## 2. Точный diff

1. **Баннер (стр. 4):** `Stage 3-04.6.3.3.8: COMPONENTS — prose` → `Stage 3-04.6.3.5.1: SECTIONS — hero, how-work`.
2. **Вставка секционного блока (стр. 903–1013, 111 строк)** — после `4.9 PROSE` и перед `5. MOTION`:
   - заголовок-комментарий «CITY SECTIONS — section-level styles» (903–905);
   - `4.10. SECTION: HERO` (907–997);
   - `4.11. SECTION: HOW-WORK` (999–1012).

### 2.1. Hero (ключевые правила)

```css
.yk-scope .yk-hero { padding-block: calc(var(--yk-section-py) * 0.5) var(--yk-section-py); }
.yk-scope .yk-hero__grid { display: grid; grid-template-columns: minmax(0, 1fr);
  gap: var(--yk-gap-block); align-items: start; }
.yk-scope .yk-hero__body { min-width: 0; }
.yk-scope .yk-hero__eyebrow { margin: 0 0 10px; font-size: var(--yk-fs-eyebrow); line-height: var(--yk-lh-eyebrow);
  font-weight: var(--yk-fw-bold); letter-spacing: var(--yk-tr-eyebrow); text-transform: uppercase; color: var(--yk-accent-ink); }
.yk-scope .yk-hero__title { margin: 0 0 12px; font-size: var(--yk-fs-h1); line-height: var(--yk-lh-h1);
  letter-spacing: var(--yk-tr-h1); font-weight: var(--yk-fw-extra); color: var(--yk-ink);
  text-wrap: balance; overflow-wrap: break-word; }
.yk-scope .yk-hero__lead { margin: 0 0 20px; max-width: var(--yk-measure); font-size: var(--yk-fs-lead);
  line-height: var(--yk-lh-lead); color: var(--yk-ink-2); overflow-wrap: break-word; }
.yk-scope .yk-hero__chips { display: flex; flex-wrap: wrap; gap: 8px; margin: 0 0 20px; }
.yk-scope .yk-hero__actions { display: flex; flex-wrap: wrap; gap: 12px; }
.yk-scope .yk-hero__actions .yk-btn { width: 100%; }
.yk-scope .yk-hero__media { min-width: 0; }
@media (min-width: 560px) { .yk-scope .yk-hero__actions .yk-btn { width: auto; } }
@media (min-width: 768px) { .yk-scope .yk-hero__grid { grid-template-columns: minmax(0, 58fr) minmax(0, 42fr); align-items: center; } }
```

### 2.2. How-work

```css
.yk-scope .yk-how-work > .yk-container > p { margin: var(--yk-gap-block) 0 0; max-width: var(--yk-measure);
  font-size: var(--yk-fs-sm); line-height: var(--yk-lh-sm); color: var(--yk-ink-2); overflow-wrap: break-word; }
```

**Итого:** 111 добавленных строк + 1 заменённая (баннер). Обратная сборка: файл без нового блока и со строкой баннера 3.3.8 **побайтно равен исходному** (29 256 = 29 256 символов).

## 3. Соответствие фактической PHP-разметке

**Hero** (`hero.php:82–125`): `section.yk-hero.yk-hero--city` → `.yk-container` → `.yk-hero__grid` → `.yk-hero__body` (`p.yk-hero__eyebrow` 86, `h1.yk-hero__title` 89, `p.yk-hero__lead` 93, `div.yk-hero__chips > span.yk-chip` 96–100, `div.yk-hero__actions > a.yk-btn.yk-btn--lg` 103–110) + `.yk-hero__media > .yk-media.yk-media--hero` (116–120; `img` или заглушка). Компоненты `.yk-btn`, `.yk-chip`, `.yk-media`, `.yk-container` — из 4.2/4.3/4.7/LAYOUT, не дублируются. `.yk-hero--city` отдельных правил не имеет (базовый `.yk-hero` = городской вариант; `--home` — резерв).

**How-work** (`how-work.php:74–95`): `section.yk-section.yk-how-work` → `.yk-container` → `.yk-section-head` (4.1) → `ol.yk-steps` (4.6) → **`<p>` без класса** (92) → конец. CTA/аккордеонов нет. Единственное секционное правило — для этого `<p>`, ограничено `> .yk-container > p` (не задевает `__lead` секции-шапки и `p.yk-step__text`).

---

## 4. Добавленные селекторы (13 правил)

| # | Селектор | Строка | Назначение |
|---|---|---|---|
| 1 | `.yk-scope .yk-hero` | 919 | вертикальные отступы hero: top `0.5 × --yk-section-py`, bottom `--yk-section-py` (Q-CSS-11) |
| 2 | `.yk-scope .yk-hero__grid` | 923 | сетка: 1 колонка, gap `--yk-gap-block`, `align-items: start` |
| 3 | `.yk-scope .yk-hero__body` | 930 | `min-width: 0` (защита от переполнения) |
| 4 | `.yk-scope .yk-hero__eyebrow` | 934 | eyebrow: `--yk-fs-eyebrow/-lh-eyebrow/-tr-eyebrow`, bold, uppercase, `--yk-accent-ink` |
| 5 | `.yk-scope .yk-hero__title` | 944 | H1: `--yk-fs-h1/-lh-h1/-tr-h1`, `--yk-fw-extra`, `--yk-ink`, `balance` |
| 6 | `.yk-scope .yk-hero__lead` | 955 | лид: `--yk-fs-lead/-lh-lead`, `--yk-measure`, `--yk-ink-2` |
| 7 | `.yk-scope .yk-hero__chips` | 964 | flex-wrap, gap 8px, `margin-bottom: 20px` |
| 8 | `.yk-scope .yk-hero__actions` | 971 | flex-wrap, gap 12px |
| 9 | `.yk-scope .yk-hero__actions .yk-btn` | 978 | мобильно: кнопка `width: 100%` |
| 10 | `.yk-scope .yk-hero__media` | 982 | `min-width: 0` |
| 11 | `@media 560` → `.yk-hero__actions .yk-btn` | 986–990 | ≥560: `width: auto` (инлайн-группа) |
| 12 | `@media 768` → `.yk-hero__grid` | 992–997 | ≥768: 2 колонки `58fr / 42fr`, `align-items: center` |
| 13 | `.yk-scope .yk-how-work > .yk-container > p` | 1005 | note how-work: `margin-top: --yk-gap-block`, `--yk-measure`, `--yk-fs-sm/-lh-sm`, `--yk-ink-2` |

## 5. Использованные токены

`--yk-section-py`, `--yk-gap-block`, `--yk-measure`, `--yk-fs-eyebrow`, `--yk-lh-eyebrow`, `--yk-tr-eyebrow`, `--yk-fw-bold`, `--yk-accent-ink`, `--yk-fs-h1`, `--yk-lh-h1`, `--yk-tr-h1`, `--yk-fw-extra`, `--yk-ink`, `--yk-fs-lead`, `--yk-lh-lead`, `--yk-ink-2`, `--yk-fs-sm`, `--yk-lh-sm`.
Новых токенов нет; значения не менялись (87/87, 0 отличий). Задействовано **6 ранее неиспользуемых** токенов (eyebrow ×3, h1 ×3); неиспользуемых осталось 22 (резерв секций).
Литералы: `10px`, `12px`, `20px`, `8px`, `12px` — отступы/gap (в DS не зафиксированы; проверить визуально).

## 6. Адаптивность

| Ширина | Hero | How-work |
|---|---|---|
| 320 / 375 / 414 (mobile) | 1 колонка: eyebrow → H1 (`clamp` 32→) → lead → chips (перенос) → actions (кнопки 100% ширины, высота 56 `--yk-btn-h-lg`) → media (16/10, заглушка или фото) | секция `--yk-section-py`; head `--yk-head-mb`; `ol.yk-steps` — вертикальная лента (4.6); note под списком (`--yk-gap-block`) |
| 560–767 | кнопки hero — инлайн (`width: auto`, flex-wrap) | без изменений |
| 768–1023 | 2 колонки 58/42, `align-items: center`; media 16/10 | 4 шага → 2×2 (4.6, ≥960); 768–959 — лента |
| 1024–1279 | 2 колонки; media 4/3 (4.7, @1024); gutter 32 | 2×2 (`:has`, 4.6) |
| 1440 | контейнер 1140, поля растут; media 4/3 | 2×2 |

Новых произвольных брейкпоинтов нет: использованы существующие `560` (bp-sm) и `768` (bp-md); поведение media на ≥1024 — из 4.7.

---

## 7. Результаты проверок (раздел «Проверки» задания)

| # | Проверка | Результат |
|---|---|---|
| 1 | CSS-синтаксис | **OK** — Node: глубина 0, 447 деклараций, 8 `@media`, пустых блоков 0, `;;` 0 |
| 2 | Баланс фигурных скобок | **OK** — `{` 112 / `}` 112 |
| 3 | Отсутствие повторных селекторов | **OK** — 89 однострочных правил, дублей **0** (`DUP=0`) |
| 4 | Все новые селекторы ограничены `.yk-scope` | **OK** — 13/13 (в т.ч. 2 внутри `@media` — с отступом, после trim начинаются с `.yk-scope`) |
| 5 | Отсутствие `!important` | **OK** — 1 вхождение: комментарий-правило баннера (стр. 15) |
| 6 | Использование существующих токенов | **OK** — 18 токенов `--yk-*`; новых нет; значения не менялись (87/87, 0 отличий) |
| 7 | Отсутствие изменений предыдущих CSS-разделов | **OK** — файл без нового блока и строки баннера побайтно равен исходному (29 256 = 29 256) → TOKENS, BASE, LAYOUT, 4.1–4.9 не затронуты |
| 8 | MOTION неизменён и последний | **OK** — входит в совпадающую часть; `5. MOTION` стр. 1015, `@media (prefers-reduced-motion: reduce)` стр. 1023, далее до конца файла (1 033 строки) |
| 9 | Стили калькулятора не затронуты | **OK** — правил с `#calc-yandex-eda`, `.calc-*` нет (единственное упоминание — комментарий банера/стр. 16, не менялся) |
| 10 | Стили legacy-страниц не затронуты | **OK** — новые классы (`.yk-hero*`, `.yk-how-work`) в legacy-шаблонах не встречаются; все новые правила под `.yk-scope` |
| 11 | HTTP 200 | **OK** — `main.css` → 200 (32 981 Б), содержит `.yk-scope .yk-hero`, `58fr) minmax(0, 42fr)`, `.yk-how-work > .yk-container > p`, `5. MOTION`; главная, `/rabota-kurerom/`, `/rabota-kurerom/moskva/` → 200 |

## 8. Что остаётся проверить после интеграции (визуально)

- Фактические вертикальные отступы hero (выбран вариант Q-CSS-11: top = 0.5 × `--yk-section-py`, bottom = полный) и разрыв с калькулятором (его top-padding — секционный этап).
- Eyebrow: размер 12.5px, uppercase, межбуквенный `0.08em`, цвет `--yk-accent-ink` на фоне страницы.
- H1: 32→52px, переносы `balance`, `letter-spacing -0.02em`; лид 17→19px, ширина 68ch.
- Чипы на 320–414 px: перенос на 2 строки, отступы до кнопок.
- Кнопки hero: 100% ширины на mobile, инлайн с 560px; высота 56px (`--yk-btn-h-lg`); фокус-кольцо.
- 2 колонки 58/42 с 768px: вертикальное центрирование, пропорции заглушки/фото 16/10 → 4/3 (≥1024), отсутствие «прыжка» при загрузке.
- Общий горизонтальный скролл на 320/375/414/768/1024/1440.
- How-work: отступ note от списка (`--yk-gap-block`), ширина 68ch, цвет `--yk-ink-2`; ритм между шагами (4.6) на реальных 4 шагах.
- **Фон страницы:** кремовый `--yk-bg` пока нигде не назначен (см. O-5.1-2).

## 9. Открытые вопросы

- **O-5.1-1.** Значение padding hero (top `0.5×`, bottom полный) — выбрать/подтвердить на визуальном тесте (Q-CSS-11).
- **O-5.1-2 (важно).** Токен `--yk-bg` («page background, warm cream») нигде не применён: BASE заморожен, секции фон не задают, hero — тоже (намеренно, чтобы не делать половину решения). Нужно решить: задать `background: var(--yk-bg)` на `.yk-scope` (правка BASE отдельным согласованным шагом) или через Customizer Kadence. Пока страница останется на фоне темы.
- **O-5.1-3.** DS §8 (mobile) перечисляет порядок «CTA → чипы», а фактический DOM (hero.php) — «чипы → actions». Оставлен DOM-порядок (доступность и порядок чтения); CSS-`order` не применялся.
- **O-5.1-4.** Цвет eyebrow `--yk-accent-ink` — по аналогии с preview-компонентом eyebrow section-head (DS §7.2 цвет не фиксирует).
- **O-5.1-5.** Литералы отступов (`10px`, `12px`, `20px`, `8px`, `12px`) — в DS не зафиксированы; при желании — вынести в токены.
- **O-5.1-6.** `.yk-hero--city` без отдельных правил (база = город); `--home` — резерв (нет в partials).
- **O-5.1-7.** Секционный слой размещён как подразделы `4.10`/`4.11` (MOTION остался `5. MOTION` без изменения, чтобы не менять существующие блоки); при будущей косметической реорганизации можно выделить в отдельный раздел `5. SECTIONS` / `6. MOTION` отдельным согласованным шагом.

## 10. Изменённые файлы

| Файл | Изменение |
|---|---|
| `app\public\wp-content\themes\kadence-child\assets\css\main.css` | баннер этапа + вставка `4.10 HERO` и `4.11 HOW-WORK` (стр. 903–1013) |
| `Референс\STAGE3_04_6_3_5_1_HERO_HOW_WORK_CSS_IMPLEMENTATION_REPORT.md` | создан этот отчёт |

Бэкап исходника — `%TEMP%\yk36351_main_before.css` (вне проекта). Других изменений в проекте нет; PHP/JS/DS/preview/плагин/ACF/БД/настройки не тронуты; версия CSS в `inc/assets.php` не менялась (0.1.0).

## 11. Итоговый вердикт

**Готово.** Реализованы секционные стили Hero (12 правил) и How-work (1 правило) в отдельном блоке перед MOTION; все селекторы под `.yk-scope`; компоненты (`--yk-btn`, `--yk-chip`, `--yk-media`, `--yk-steps`, `--yk-section-head`) не дублируются; токены, предыдущие разделы и MOTION не изменены; MOTION последний. Все 11 проверок выполнены.

**Остановка:** остальные секции (calculator, formats, conditions, audience, local, faq, final) не начинались. Жду проверки отчёта и отдельного разрешения.