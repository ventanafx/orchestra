# STAGE 3-04.6.3.3.2 — BUTTONS & CHIPS CSS: отчёт о реализации

**Дата:** 19.12.2026. **Область:** только `assets/css/main.css` (`kadence-child`). **Реализовано:** `4.2 BUTTONS — .yk-btn` и `4.3 CHIPS — .yk-chip` в разделе `4. COMPONENTS`. Разделы 1–3 и 5, `.yk-section-head`, BASE, LAYOUT, MOTION не изменялись.

---

## 1. Состояние `main.css` до и после

| Параметр | До | После |
|---|---|---|
| Размер | 11 678 Б | 15 304 Б (+3 626) |
| Строк | 326 | 452 (+126) |
| SHA-256 (первые 16) | `E183561C3D0FAEB9` | `0DA12AB4A692DA00` |
| Разделы | 1 TOKENS · 2 BASE · 3 LAYOUT · 4 COMPONENTS (4.1) · 5 MOTION | то же + **4.2 BUTTONS**, **4.3 CHIPS** |
| Токены `--yk-*` | 87 / 91 определение | 87 / 91 — без изменений |
| Селекторов компонентов | 3 (4.1) | 3 + **16** (`.yk-btn*`, `.yk-chip*`) |
| `@media`-блоков | 3 | 3 |

Эталон «до»: `%TEMP%\yk36332_main_before.css` (восстановлен по SHA `E183561C3D0FAEB9` — совпал).

## 2. Точный diff

**Итого:** 127 добавленных строк, 1 заменённая (баннер: `Stage 3-04.6.3.3.1: COMPONENTS — section heading` → `Stage 3-04.6.3.3.2: COMPONENTS — buttons & chips`), net +126 строк. Вставка — строго между концом `4.1` (правило `__lead`) и заголовком `5. MOTION`.

### 2.1. `4.2. BUTTONS` (стр. 307–400)

```css
/* 4.2. BUTTONS — .yk-btn … */
.yk-scope .yk-btn {
  display: inline-flex; align-items: center; justify-content: center; gap: 8px;
  min-height: var(--yk-btn-h); padding: 10px 24px;
  border: 1px solid transparent; border-radius: var(--yk-radius-sm);
  font-family: inherit; font-size: var(--yk-fs-body); font-weight: var(--yk-fw-medium);
  line-height: 1.2; text-align: center; text-decoration: none;
  color: var(--yk-ink); background: transparent; cursor: pointer;
}
.yk-scope .yk-btn--primary { background: var(--yk-accent); border-color: var(--yk-accent); color: var(--yk-ink); }
.yk-scope .yk-btn--primary:hover  { background: var(--yk-accent-hover); border-color: var(--yk-accent-hover); }
.yk-scope .yk-btn--primary:active { background: var(--yk-accent-press); border-color: var(--yk-accent-press); }
.yk-scope .yk-btn--outline { border-color: var(--yk-border-strong); color: var(--yk-ink); }
.yk-scope .yk-btn--outline:hover  { background: var(--yk-surface-tint); }
.yk-scope .yk-btn--outline:active { background: var(--yk-accent-soft); }
.yk-scope .yk-btn--link {
  min-height: 0; padding: 0; border: 0; border-radius: 0; background: none;
  color: var(--yk-ink); font-weight: var(--yk-fw-bold);
  text-decoration: underline; text-decoration-thickness: 1px; text-underline-offset: 3px;
}
.yk-scope .yk-btn--link:hover  { color: var(--yk-info); }
.yk-scope .yk-btn--link:active { color: var(--yk-info); }
.yk-scope .yk-btn--link::after { content: "\2192"; line-height: 1; }
.yk-scope .yk-btn--lg { min-height: var(--yk-btn-h-lg); padding: 12px 32px; font-size: var(--yk-fs-lead); font-weight: var(--yk-fw-bold); }
```
(в файле — многострочная запись; здесь сжата для отчёта).

### 2.2. `4.3. CHIPS` (стр. 402–431)

```css
.yk-scope .yk-chip {
  display: inline-flex; align-items: center; max-width: 100%;
  min-height: var(--yk-chip-h); padding: 6px 14px;
  border-radius: var(--yk-radius-pill);
  background: var(--yk-accent-soft); color: var(--yk-accent-ink);
  font-size: var(--yk-fs-sm); font-weight: var(--yk-fw-medium);
  line-height: 1.25; overflow-wrap: break-word;
}
.yk-scope a.yk-chip { text-decoration: none; cursor: pointer; }
.yk-scope a.yk-chip:hover,
.yk-scope a.yk-chip:active { background: var(--yk-accent); color: var(--yk-ink); }
```

### 2.3. Решения по значениям

| Решение | Обоснование |
|---|---|
| Кнопки: `border-radius: var(--yk-radius-sm)` (8px) | DS §3.4: `--yk-radius-pill` — «чипы/бейджи/переключатели — **не** кнопки»; preview использует `--yk-radius-sm` для `.yk-btn` |
| Кнопки: базовый `--yk-fw-medium`, `--lg` → `--yk-fw-bold` + `--yk-fs-lead` | соответствует preview (визуальный ориентир) и токенам DS |
| `--primary` hover/active: `--yk-accent-hover` / `--yk-accent-press` | токены DS §3.3 (назначение — hover/active главной кнопки) |
| `--outline` hover `--yk-surface-tint`, active `--yk-accent-soft` | hover — как в preview (surface-tint); active — минимальная обратная связь из палитры (preview active не задавал) |
| `--link`: `--yk-ink` → hover/active `--yk-info` | утверждено O-6.2-7 (приоритет над preview, где было accent-ink → ink) |
| `--link::after` `content: "\2192"` | O-6.2-6; фактический текст ссылки стрелки не содержит (formats:133 «Посчитать доход в калькуляторе») |
| Нет `transition`/hover-сдвига | правило с `transition` на `.yk-scope .yk-btn` (0,2,0) перекрыло бы MOTION `.yk-scope *` (0,1,0); по условию этапа MOTION не изменяется (O-6.2-4 отложено до отдельного шага). Состояния применяются мгновенно, reduced-motion соблюдён |
| `.yk-chip`: фон `--yk-accent-soft`, текст `--yk-accent-ink`, pill, `min-height: var(--yk-chip-h)` | токены по заданию и матрице 3-04.6.3.2; `min-height` (не `height`) — чтобы текст мог переноситься |
| `.yk-chip` для `span` без cursor/hover; интерактив — только `a.yk-chip` | Q7 / DS §7.15; в partials пока только `span` (hero:98) |
| `[aria-disabled="true"]` для `.yk-btn` не реализовывался | в текущей разметке отсутствует (кнопки-ссылки hero/formats без aria-disabled); не расширять объём (disabled — зона CTA BRIDGE/будущих компонентов) |

---

## 3. Реализованные селекторы (16 новых правил)

| # | Селектор | Строка |
|---|---|---|
| 1 | `.yk-scope .yk-btn` | 316 |
| 2 | `.yk-scope .yk-btn--primary` | 337 |
| 3 | `.yk-scope .yk-btn--primary:hover` | 343 |
| 4 | `.yk-scope .yk-btn--primary:active` | 348 |
| 5 | `.yk-scope .yk-btn--outline` | 354 |
| 6 | `.yk-scope .yk-btn--outline:hover` | 359 |
| 7 | `.yk-scope .yk-btn--outline:active` | 363 |
| 8 | `.yk-scope .yk-btn--link` | 368 |
| 9 | `.yk-scope .yk-btn--link:hover` | 381 |
| 10 | `.yk-scope .yk-btn--link:active` | 385 |
| 11 | `.yk-scope .yk-btn--link::after` | 389 |
| 12 | `.yk-scope .yk-btn--lg` | 395 |
| 13 | `.yk-scope .yk-chip` | 407 |
| 14 | `.yk-scope a.yk-chip` | 422 |
| 15 | `.yk-scope a.yk-chip:hover` | 427 |
| 16 | `.yk-scope a.yk-chip:active` | 428 |

Focus-правил не добавлено: `.yk-btn:focus-visible` и `a.yk-chip:focus-visible` уже есть в BASE (стр. 217–218, Q-CSS-1) — не дублируются.

## 4. Использованные токены

`--yk-btn-h`, `--yk-btn-h-lg`, `--yk-chip-h`, `--yk-radius-sm`, `--yk-radius-pill`, `--yk-fs-body`, `--yk-fs-lead`, `--yk-fs-sm`, `--yk-fw-medium`, `--yk-fw-bold`, `--yk-ink`, `--yk-info`, `--yk-accent`, `--yk-accent-hover`, `--yk-accent-press`, `--yk-accent-soft`, `--yk-accent-ink`, `--yk-border-strong`, `--yk-surface-tint`.

Новых токенов не введено; значения существующих не изменялись (сверка: 87/87, 0 расхождений).

## 5. Проверка фактической HTML-разметки

| Селектор | Элемент | Источник | Текст / примечание |
|---|---|---|---|
| `.yk-btn--primary.yk-btn--lg` | `a` | hero.php:105 | «Рассчитать доход»; `href="#calc"` |
| `.yk-btn--outline.yk-btn--lg` | `a` | hero.php:108 | «Как стать курьером»; `href="#steps"` |
| `.yk-btn--link` | `a` | formats.php:133 | «Посчитать доход в калькуляторе» — **стрелки в тексте нет** → `::after` не дублирует |
| `.yk-chip` | `span` | hero.php:98 | «3 формата: пеший, вело, авто» — статический элемент |
| `a.yk-chip` | — | в partials отсутствует | зарезервировано Q7/DS §7.15; правила hover/active — только для `<a>` |

Неподтверждённые модификаторы (`--dark`, `--sm`, `--md`, `--secondary`, `.yk-chip--active`) не добавлялись.

---

## 6. Проверки (раздел 6 задания)

| # | Проверка | Результат |
|---|---|---|
| 1 | PHP-разметка и текст `.yk-btn--link` | **OK** — grep по partials: только hero:105/108 и formats:133; текст без стрелки (`…в калькуляторе`) |
| 2 | Синтаксис и баланс `{}` | **OK** — Node: глубина 0, `{}` 36/36, деклараций 194, `@media` 3, пустых блоков 0, `;;` 0 |
| 3 | Все новые селекторы под `.yk-scope` | **OK** — 16/16 начинаются с `.yk-scope` |
| 4 | Нет новых глобальных селекторов | **OK** — новых «голых» селекторов нет; BASE focus-селекторы — прежние |
| 5 | Нет `!important` | **OK** — 1 вхождение: комментарий-правило баннера (стр. 15) |
| 6 | Токены не изменены | **OK** — 87 до / 87 после, 0 отличий |
| 7 | BASE, LAYOUT, SECTION HEADING, MOTION идентичны | **OK** — BASE+LAYOUT: идентично; блок 4.1: 880 = 880 символов, общий SHA-16 `DEE5DBE2C34C09CB`; MOTION: идентично |
| 8 | MOTION последний | **OK** — `5. MOTION` стр. 434–436, `@media (prefers-reduced-motion: reduce)` стр. 442, файл заканчивается его `}` |
| 9 | Нет внешних URL/`@import`, нет вмешательства в калькулятор и legacy | **OK** — `url(` 0, `@import` 0, `http` 0; селекторов `#calc-yandex-eda` нет; `conversion.css` не изменялся; новые классы (`.yk-btn`, `.yk-chip`) в legacy-шаблонах отсутствуют |
| 10 | Изменён только разрешённый файл | **OK** — скан mtime: только `assets/css/main.css` (15 304 Б, 13:21:22); эталон «до» — в `%TEMP%` |
| 11 | `.yk-btn--link::after` не дублирует стрелку | **OK** — единственное `content: "\2192"` в CSS (стр. 390); в HTML-тексте стрелки нет |
| 12 | Обычный `.yk-chip` не интерактивен | **OK** — правило `.yk-scope .yk-chip` (407–420) не содержит `cursor`/`:hover`; `cursor: pointer` и hover/active — только у `.yk-scope a.yk-chip` (422–431) |

Дополнительно по HTTP: `main.css` → 200 (15 304 Б), содержит новые правила и `5. MOTION`; главная / `/rabota-kurerom/` / `/rabota-kurerom/moskva/` → 200.

## 7. Подтверждение неизменности запрещённых файлов

Не изменялись: `assets/css/conversion.css`, `style.css`, `assets/js/*`, все PHP-файлы темы (`functions.php`, `inc/*`, `template-parts/city/*`, `page-templates/*`, `single-yc_city.php`, `archive-yc_city.php`, `inc/assets.php`), `design-preview/design-system-preview.html`, `Референс/DESIGN_SYSTEM_SPEC.md`, плагин `kurier-calculator` и его 3 патча, ACF, БД, настройки WordPress.

`.yk-cta-btn`, `.yk-cta-wrap`, `.yk-cta-note` и остальные CTA BRIDGE-классы не затрагивались; `#calc-yandex-eda` — тоже. Новых файлов в проекте, кроме настоящего отчёта, не создавалось; `.yk-scope` в PHP не добавлялся.

## 8. Известные ограничения

1. **Визуальная проверка невозможна:** `.yk-scope` в разметке нет, новые partials не рендерятся → правила не применяются к DOM. Проверены структура, специфичность, разметка и отдача файла по HTTP.
2. **Нет transition/анимаций** (осознанно): MOTION в этом этапе неизменяем, а transition-правило (0,2,0) перекрыло бы `.yk-scope *` (0,1,0). Добавление motion — отдельным шагом вместе с дополнением MOTION (O-6.2-4).
3. **Hover для `a.yk-chip`** (фон `--yk-accent`, текст `--yk-ink`) — выбран из палитры (в DS не зафиксирован), т.к. в partials ссылочной формы пока нет; визуально подтвердить при появлении `a.yk-chip`.
4. **`--outline:active`** (фон `--yk-accent-soft`) — минимальная обратная связь; в preview active не задавался.
5. **Кэш:** версия `yk-main-css` в `inc/assets.php` осталась `0.1.0` (PHP вне этапа) — локально жёсткая перезагрузка.
6. `[aria-disabled="true"]` для `.yk-btn` не реализован (нет в разметке; вне объёма этапа).

## 9. Итоговый вердикт

**Готово.** Реализованы `4.2 BUTTONS` (12 правил) и `4.3 CHIPS` (4 правила) в разделе `4. COMPONENTS`; все селекторы под `.yk-scope`; токены, BASE, LAYOUT, SECTION HEADING и MOTION не изменены; MOTION остаётся последним; legacy и CTA BRIDGE не затронуты. Все 12 проверок раздела 6 задания пройдены.

**Остановка:** списки, callouts, steps, media, CTA BRIDGE, prose и другие компоненты не начинались. Жду проверки отчёта и отдельного разрешения.