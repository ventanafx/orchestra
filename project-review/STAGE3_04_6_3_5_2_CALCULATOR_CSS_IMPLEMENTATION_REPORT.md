# STAGE 3-04.6.3.5.2 — CALCULATOR SECTION CSS: отчёт о реализации

**Дата:** 19.12.2026. **Область:** только `assets/css/main.css` (`kadence-child`). **Реализовано:** секционный слой калькулятора — `4.12 SECTION: CALCULATOR` (7 правил + 1 media-правило) перед `5. MOTION`. Внутренности плагина не затрагивались.

---

## 1. Состояние файла до и после

| Параметр | До | После |
|---|---|---|
| Размер | 32 981 Б | 35 474 Б (+2 493) |
| Строк | 1 033 | 1 103 (+70) |
| SHA-256 | `C13051D19003EE6153761539408AE41532516291C29CB00FB53A194070540272` | `315B91A8495861BE8B7C57C95538AC05E7837D8A5E71846830F8D11FA67D64CF` |
| Токены `--yk-*` | 87 / 91 | 87 / 91 — без изменений |
| Неиспользуемых токенов | 22 | **21** (задействован `--yk-radius-lg`) |
| `@media` | 8 | **9** (+`max-width: 820px` для mobile CTA) |

**Резервная копия:** `%TEMP%\yk36352_main_before.css` (32 981 Б, SHA `C13051D1…0540272`, вне проекта).

## 2. Точный diff

1. **Баннер (стр. 4):** `Stage 3-04.6.3.5.1: SECTIONS — hero, how-work` → `Stage 3-04.6.3.5.2: SECTIONS — calculator`.
2. **Вставка `4.12. SECTION: CALCULATOR` (стр. 1014–1083, 70 строк)** — после `4.11 HOW-WORK`, перед `5. MOTION`.

### 2.1. Добавленный CSS (сжато)

```css
.yk-scope .yk-calc-shell {
  padding: clamp(16px, 3vw, 32px);
  border: 1px solid var(--yk-border);
  border-radius: var(--yk-radius-lg);
  background: var(--yk-surface-tint);
}
.yk-scope .yk-calc-shell > .yk-callout { margin: 0 0 var(--yk-gap-block); }
.yk-scope .yk-calc-shell > h3 {
  margin: var(--yk-gap-block) 0 10px; font-size: var(--yk-fs-h3); line-height: var(--yk-lh-h3);
  font-weight: var(--yk-fw-bold); color: var(--yk-ink); overflow-wrap: break-word;
}
.yk-scope .yk-calc-shell > p {
  margin: 0 0 10px; font-size: var(--yk-fs-body); line-height: var(--yk-lh-body);
  color: var(--yk-ink-2); overflow-wrap: break-word;
}
.yk-scope .yk-calc-shell > .yk-list { margin: 0 0 10px; }         /* spacing only (4.4 не дублируется) */
.yk-scope .yk-calc-shell > p.yk-calc-note {
  margin: 12px 0 0; max-width: var(--yk-measure);
  font-size: var(--yk-fs-xs); line-height: var(--yk-lh-xs); color: var(--yk-ink-3);
}
.yk-scope .yk-calc-mobile-cta { display: none; }
@media (max-width: 820px) { .yk-scope .yk-calc-mobile-cta { display: block; } }
```

**Итого:** 70 добавленных строк + 1 заменённая (баннер). Обратная сборка: файл без нового блока и со строкой баннера 3.5.1 **побайтно равен исходному** (32 740 = 32 740 символов).

## 3. Реальные PHP-классы, которые оформлены

Из `calculator.php:100–156` (фактическая разметка: `section.yk-section.yk-calc-section#calc` → `.yk-container.yk-container--wide` → `.yk-section-head` → `.yk-calc-shell`):

| Класс/элемент | Строки PHP | Что сделано |
|---|---|---|
| `.yk-calc-shell` | 108–153 | **оболочка**: фон `--yk-surface-tint`, рамка `1px --yk-border`, `--yk-radius-lg`, padding `clamp(16px,3vw,32px)` (DS §7.3) |
| `> .yk-callout` (`.yk-callout--warn`) | 110–112 | **только отступ** снизу `--yk-gap-block` (сам callout — 4.5; у плагина нет вертикальных margin) |
| `> h3` (5 шт. без классов) | 122, 129, 133, 140, 148 | контекстная типографика (Q10): `--yk-fs-h3/-lh-h3`, bold, `--yk-ink`, `margin: --yk-gap-block 0 10px` |
| `> p` (без классов) | 130–131, 146, 149 | `--yk-fs-body/-lh-body`, `--yk-ink-2`, `margin: 0 0 10px` |
| `> .yk-list` (3 списка) | 123, 134, 141 | **только margin** `0 0 10px`; типографика/маркеры — из 4.4 |
| `> p.yk-calc-note` | 151 | дисклеймер: `--yk-fs-xs/-lh-xs`, `--yk-ink-3`, `--yk-measure`, `margin: 12px 0 0` |
| `.yk-calc-mobile-cta` (на `.yk-cta`) | 117 | `display: none`; `display: block` только `@media (max-width: 820px)` (зеркало брейкпоинта плагина: `.calc-btn` скрыт ≤820, DS §8/§10 риск 6) |

**Не оформлялось (и почему):**
- `.yk-calculator` — это **legacy-класс** `conversion.css` для `[yk_city_calculator]`; в новой разметке отсутствует.
- `.yk-calc-section` — обёртка секции: вертикальные отступы уже даёт `.yk-section` (LAYOUT), `.yk-container--wide` — LAYOUT, `.yk-section-head` — 4.1; собственных правил не требует.
- `#calc-yandex-eda` и любые внутренние классы плагина — **запрещено** (см. §4).

---

## 4. Подтверждение изоляции плагина калькулятора

- В новых правилах **нет** ни одного селектора `#calc-yandex-eda`, `.calc-*`, `.calculator__*`, `.income_text_container`, `.refferal*`, `.slider__*`, `.dropdown__*`, `.transport-button*` (программная проверка по файлу без комментариев: `plugin_refs = 0`).
- Все правила секции работают **только с прямыми детьми** `.yk-calc-shell` (`>`) — вывод плагина (`<div id="calc-yandex-eda">…`, `max-width: 920px; margin: 0 auto`, инлайн `<style>` и `#calc-yandex-eda * { margin:0; padding:0 }`) не матчится (он один контейнер-ребёнок, его потомки — не дети шелла).
- Файл плагина `kurier-calculator.php` (100 177 Б) не изменялся; его инлайн-CSS, JS, данные 186 городов и настройки не тронуты; версия/шорткод `[yandex_calc]` не затрагивались.
- Внешняя оболочка темы изолирована: фон/рамка/радиус/padding — на `.yk-calc-shell`, отступы до/после виджета — через соседей (`> .yk-callout { margin-bottom }`, `> h3 { margin-top }`).

## 5. Использованные токены

`--yk-border`, `--yk-radius-lg`, `--yk-surface-tint`, `--yk-gap-block`, `--yk-fs-h3`, `--yk-lh-h3`, `--yk-fw-bold`, `--yk-ink`, `--yk-fs-body`, `--yk-lh-body`, `--yk-ink-2`, `--yk-measure`, `--yk-fs-xs`, `--yk-lh-xs`, `--yk-ink-3`.
Новых токенов нет; значения не менялись (87/87, 0 отличий). Впервые задействован `--yk-radius-lg` (неиспользуемых токенов 22 → 21). Литералы: `clamp(16px, 3vw, 32px)`, `10px`, `12px`, `1px`, `820px` (брейкпоинт плагина).

## 6. Адаптивность

| Ширина | Поведение |
|---|---|
| 320 / 375 / 414 | shell padding 16px; callout (4.5), виджет плагина (сам → 1 колонка ≤820), mobile CTA **виден** (≤820); h3/p/списки — одна колонка; note под всем |
| 768 | shell padding ≈ 23px (3vw); mobile CTA виден (до 820) |
| 821–1023 | mobile CTA **скрыт** (`display:none`); CTA плагина (`.calc-btn`) возвращается (свой брейкпоинт 820) |
| 1024 / 1440 | shell padding 32px; контейнер wide 1240; виджет центрирован (`max-width: 920px; margin: 0 auto`); gutter 32 |

Новых брейкпоинтов не вводилось: `820px` — существующий брейкпоинт плагина (DS §8/§10), применён зеркально (`max-width`, т.к. является свойством плагина, а не нашей шкалы); padding — `clamp`, без media.

---

## 7. Результаты проверок (раздел «Проверки» задания)

| # | Проверка | Результат |
|---|---|---|
| 1 | CSS-синтаксис и баланс скобок | **OK** — Node: глубина 0, 471 декларация, 9 `@media`, пустых блоков 0, `;;` 0; `{` 121 / `}` 121 |
| 2 | Отсутствие повторных селекторов | **OK** — 107 селекторных строк; все 8 повторений — намеренные переопределения base + `@media` (`:root`×3, `.yk-scope *::after`×2, `.yk-steps`×2, `.yk-step:not(:last-child)::before`×2, `.yk-cta .yk-cta-btn`×2, `.yk-hero__grid`×2, `.yk-hero__actions .yk-btn`×2, `.yk-calc-mobile-cta`×2 — двухпозиционный тумблер этого этапа); конфликтующих дублей нет |
| 3 | Все новые селекторы ограничены `.yk-scope` | **OK** — 8/8 (7 правил + правило внутри `@media 820`) |
| 4 | Нет `!important` | **OK** — 1 вхождение: комментарий-правило баннера (стр. 15) |
| 5 | Используются только существующие токены | **OK** — 15 токенов `--yk-*`; новых нет; значения не изменялись (87/87, 0 отличий) |
| 6 | Предыдущие CSS-разделы не изменены | **OK** — файл без блока 4.12 и строки баннера побайтно равен исходному (32 740 = 32 740) → TOKENS, BASE, LAYOUT, 4.1–4.11 не затронуты |
| 7 | MOTION не изменён и последний | **OK** — `5. MOTION` заголовок стр. 1085, `@media (prefers-reduced-motion: reduce)` стр. 1093, закрытие стр. 1101 (файл 1 103 строки) |
| 8 | Внутренние стили плагина не затронуты | **OK** — `plugin_refs = 0` (§4); только прямые дети шелла; файл плагина не изменялся |
| 9 | Legacy-страницы не затронуты | **OK** — все новые селекторы под `.yk-scope`; legacy-классы `.yk-calculator*`/`.yk-calc-*` (conversion.css) не упоминаются; legacy-страницы без `.yk-scope` |
| 10 | HTTP 200 | **OK** — `main.css` → 200 (35 474 Б), содержит `.yk-scope .yk-calc-shell`, `p.yk-calc-note`, `.yk-calc-mobile-cta`, `@media (max-width: 820px)`, `5. MOTION`; главная, `/rabota-kurerom/`, `/rabota-kurerom/moskva/` → 200 |

## 8. Открытые вопросы и что проверить визуально после интеграции

- **O-5.2-1.** Отступы вокруг виджета: сверху — `> .yk-callout { margin-bottom: --yk-gap-block }`; снизу — `> h3 { margin-top: --yk-gap-block }`; при видимом mobile CTA между плагином и h3 стоит CTA (margin-top `--yk-gap-block` из 4.8). Проверить слияние вертикальных отступов и реальные зазоры.
- **O-5.2-2.** `padding: clamp(16px, 3vw, 32px)` — DS говорит «padding clamp» без конкретных значений; подтвердить на визуальном тесте.
- **O-5.2-3.** `@media (max-width: 820px)` для `.yk-calc-mobile-cta` — зеркалит брейкпоинт плагина (не mobile-first); при изменении брейкпоинта плагина правило нужно синхронно обновить.
- **O-5.2-4.** Размер информационных `h3` — `--yk-fs-h3` (19→23); при желании компактнее — `--yk-fs-h4` отдельным решением.
- **O-5.2-5.** Ширина виджета: плагин ограничивает себя `920px` и центрируется внутри wide-контейнера (1240) и shell — проверить, что на 1024–1440 «поля» внутри shell выглядят сбалансированно.
- **O-5.2-6.** Кремовый фон страницы (`--yk-bg`) всё ещё нигде не назначен (O-5.1-2) — актуально и для этой секции.
- **Визуальная проверка не выполнялась** (`.yk-scope` и новый шаблон не подключены; partials не рендерятся) — проверены структура, специфичность, изоляция и отдача по HTTP.

## 9. Изменённые файлы

| Файл | Изменение |
|---|---|
| `app\public\wp-content\themes\kadence-child\assets\css\main.css` | баннер этапа + вставка `4.12 SECTION: CALCULATOR` (стр. 1014–1083) |
| `Референс\STAGE3_04_6_3_5_2_CALCULATOR_CSS_IMPLEMENTATION_REPORT.md` | создан этот отчёт |

Бэкап исходника — `%TEMP%\yk36352_main_before.css` (вне проекта). Других изменений в проекте нет; PHP/JS/DS/preview/плагин/ACF/БД/настройки не тронуты; версия CSS в `inc/assets.php` не менялась (0.1.0).

## 10. Итоговый вердикт

**Готово.** Реализованы секционные стили внешней оболочки калькулятора (7 правил + media 820): `.yk-calc-shell` по контракту DS §7.3, отступы соседей, типографика контекстных `h3`/`p`, `p.yk-calc-note`, тумблер `.yk-calc-mobile-cta`; все селекторы под `.yk-scope`; `.yk-list`/`.yk-callout`/`.yk-cta` не дублируются; внутренности плагина не затронуты (`plugin_refs = 0`); токены, предыдущие разделы и MOTION не изменены; MOTION последний. Все 10 проверок выполнены.

**Остановка:** остальные секции (formats, conditions, audience, local, faq, final) не начинались. Жду проверки отчёта и отдельного разрешения.