# STAGE 3-04.6.3.5.5 — FAQ + FINAL CTA SECTION CSS: отчёт о реализации

**Дата:** 19.12.2026. **Область:** только `assets/css/main.css` (`kadence-child`). **Реализовано:** секционный слой — `4.17 SECTION: FAQ` (11 правил) и `4.18 SECTION: FINAL CTA` (9 правил) перед `5. MOTION`. Это последняя группа секционных стилей.

---

## 1. Состояние файла до и после

| Параметр | До | После |
|---|---|---|
| Размер | 44 854 Б | 49 548 Б (+4 694) |
| Строк | 1 416 | 1 572 (+156) |
| SHA-256 | `DE63A657642CA2A8C65B26E97DA188AC5FAF9C5DA860364BCD3B19572C9416AB` | `6AA5380654914E64A00FD7CCA2BE0C5D386834069CA88E43DA1A5606DBC2E43E` |
| Токены `--yk-*` | 87 / 91 | 87 / 91 — без изменений |
| Неиспользуемых токенов | 18 | **17** (задействован `--yk-ink-inverse-2`) |
| `@media` | 13 | **14** (+840 final CTA) |

**Резервная копия:** `%TEMP%\yk36355_main_before.css` (44 854 Б, SHA `DE63A657…72C9416AB`, вне проекта).

## 2. Точный diff

1. **Баннер (стр. 4):** `Stage 3-04.6.3.5.4: SECTIONS — audience, local` → `Stage 3-04.6.3.5.5: SECTIONS — FAQ, final CTA`.
2. **Вставка `4.17 FAQ` + `4.18 FINAL CTA` (стр. 1397–1551, 156 строк с пустой последней)** — после `4.16 LOCAL`, перед `5. MOTION`.

**Итого:** 156 добавленных строк + 1 заменённая (баннер). Обратная сборка: файл без новых блоков и со строкой баннера 3.5.4 **побайтно равен исходному** (44 425 = 44 425 символов).

## 3. Реальные классы PHP-разметки (проверено по файлам)

### 3.1. FAQ (`faq.php:98–115`)

```html
<section class="yk-section yk-faq-section">
  <div class="yk-container">
    <div class="yk-section-head"><h2 class="yk-section-head__title">Частые вопросы</h2></div>
    <div class="yk-faq">
      <details class="yk-faq__item">
        <summary class="yk-faq__q"><span>вопрос</span></summary>
        <div class="yk-faq__a"><p>ответ (nl2br(esc_html()))</p></div>
      </details>
    </div>
  </div>
</section>
```
Классы `.yk-faq__list`, `.yk-faq__question`, `.yk-faq__answer` из брифа в разметке **отсутствуют** — фактически: `.yk-faq` (контейнер), `.yk-faq__item` (`details`), `.yk-faq__q` (`summary`), `.yk-faq__a` (`div` ответа). Ответ — `nl2br(esc_html())`: HTML-ссылок внутри ответа нет (только `<br>`).

### 3.2. Final CTA (`final-cta.php:64–81`)

```html
<section class="yk-section yk-final">
  <div class="yk-container">
    <div class="yk-final__panel">
      <h2>Рассматриваете работу курьером в вашем городе?</h2>
      <p class="yk-final__lead">…</p>
      <div class="yk-cta">[yk_cta_button …]</div>   <!-- условно -->
      <p class="yk-final__disclaimer">…</p>
    </div>
  </div>
</section>
```
Классов `.yk-final__title` / `.yk-final__text` в разметке **нет**: `h2` без класса (контекстно `.yk-final__panel > h2`, Q10), текст — `.yk-final__lead`, дисклеймер — `.yk-final__disclaimer`. `.yk-cta` выводится только если шорткод вернул разметку (`final-cta.php:71–75`).

---

## 4. Полный список новых CSS-селекторов (20)

### FAQ (11)

| # | Селектор | Назначение |
|---|---|---|
| 1 | `.yk-scope .yk-faq` | контейнер списка: flex-колонка, `gap: 10px` |
| 2 | `.yk-scope .yk-faq__item` | `details`: рамка `--yk-border`, `--yk-radius`, фон `--yk-surface` (**без** `overflow:hidden`, чтобы не резать focus-outline) |
| 3 | `.yk-scope .yk-faq__item:hover` | рамка `--yk-border-strong` |
| 4 | `.yk-scope .yk-faq__item[open]` | рамка `--yk-accent` (DS §7.9) |
| 5 | `.yk-scope .yk-faq__q` | `summary`: flex (текст + маркер), `padding: 16px`, `list-style: none`, `cursor: pointer`, `--yk-fs-body`, bold, `--yk-ink`, `line-height: 1.45` |
| 6 | `.yk-scope .yk-faq__q::-webkit-details-marker` | `display: none` (Safari) |
| 7 | `.yk-scope .yk-faq__q::after` | псевдо-маркер «+» (`--yk-ink-3`, bold) — RD-2, без SVG |
| 8 | `.yk-scope .yk-faq__item[open] .yk-faq__q::after` | «−» (`content: "\2212"`) в открытом состоянии |
| 9 | `.yk-scope .yk-faq__q > span` | `flex: 1 1 auto; min-width: 0; overflow-wrap: anywhere` (длинные вопросы/ссылки) |
| 10 | `.yk-scope .yk-faq__a` | ответ: `padding: 0 16px 16px`, `--yk-fs-body/-lh-body`, `--yk-ink-2`, перенос слов |
| 11 | `.yk-scope .yk-faq__a > p` | `margin: 0` |

### Final CTA (9)

| # | Селектор | Назначение |
|---|---|---|
| 12 | `.yk-scope .yk-final__panel` | панель: `padding: clamp(24px, 4vw, 48px)`, `--yk-radius-lg`, фон `--yk-dark`, текст `--yk-ink-inverse`, перенос слов |
| 13 | `.yk-scope .yk-final__panel > h2` | `--yk-fs-h2/-lh-h2/-tr-h2`, `--yk-fw-extra`, `--yk-ink-inverse`, `margin: 0 0 12px`, `balance` |
| 14 | `.yk-scope .yk-final__lead` | `--yk-fs-lead/-lh-lead`, `--yk-ink-inverse-2`, `--yk-measure`, `margin: 0` |
| 15 | `.yk-scope .yk-final__panel .yk-cta-note` | только цвет подписи CTA на тёмном: `--yk-ink-inverse-2` (вместо `--yk-ink-3`, контраст 3,0:1 → 9,5:1) |
| 16 | `.yk-scope .yk-final__disclaimer` | `--yk-fs-xs/-lh-xs`, `--yk-ink-inverse-2`, `margin: --yk-gap-card 0 0` |
| 17 | `@media 840` → `.yk-final__panel:has(> .yk-cta)` | 2 колонки `minmax(0,1fr) minmax(280px,360px)`, `column-gap: --yk-gap-block` — только при наличии `.yk-cta` |
| 18 | `… > h2, … > .yk-final__lead` | `grid-column: 1` (левая колонка) |
| 19 | `… > .yk-cta` | `grid-column: 2; grid-row: 1 / span 2; align-self: center; margin-top: 0` |
| 20 | `… > .yk-final__disclaimer` | `grid-column: 1 / -1` (под обеими колонками) |

## 5. Состояния FAQ

| Состояние | Реализация |
|---|---|
| Закрыт | рамка `--yk-border`, фон `--yk-surface`, маркер «+» (`::after`), ответ скрыт нативно (`details`) |
| Hover | рамка `--yk-border-strong` (фон не меняется — без острых углов на скруглении) |
| Focus-visible | существующий BASE-селектор `.yk-faq__q:focus-visible` (outline 2px, offset 2px) — **не дублируется**; `overflow: hidden` у item отсутствует → кольцо не обрезается |
| `[open]` | рамка `--yk-accent` (DS §7.9), маркер «−», ответ виден |
| Клавиатура | нативные `<details>/<summary>`: Enter/Space, Tab — сохранены; JS не используется; `display` у `details` не менялся |
| Маркер | CSS-псевдоэлемент `::after` (RD-2); нативный маркер скрыт (`list-style: none` + `::-webkit-details-marker`); текст вопроса — в `<span>` (RD-4), псевдоэлемент его не дублирует |
| Читаемость | ответ `--yk-fs-body/-lh-body`, `--yk-ink-2` на `--yk-surface` (≈9,4:1); вопрос `--yk-ink` (≈16:1); маркер `--yk-ink-3` (≈5,7:1) |

## 6. Компоновка Final CTA

| Ширина | Панель |
|---|---|
| 320 / 375 / 414 | 1 колонка: h2 → lead → `.yk-cta` (margin-top `--yk-gap-block` из 4.8; кнопка 100% ширины через 4.8 `<560`) → disclaimer (`margin-top: --yk-gap-card`); padding 24px |
| 560–839 | 1 колонка; кнопка `auto` (4.8 ≥560); padding по `clamp` |
| 840–1023 | при наличии `.yk-cta`: **2 колонки** — слева h2+lead, справа CTA (центрирован по вертикали, `margin-top: 0`), disclaimer под обеими (`.yk-cta` есть всегда при активном шорткоде; при отсутствии `.yk-cta` — 1 колонка) |
| 1024 / 1440 | 2 колонки; padding до 48px; контейнер 1140 |

`:has()` без поддержки → панель остаётся одноколоночной (безопасная деградация). Контраст на `--yk-dark`: h2 ≈16,3:1, lead/disclaimer/подпись CTA ≈9,5:1; primary-кнопка (accent/ink) и disabled-кнопка (`--yk-disabled-*`) видимы на тёмном фоне.

## 7. Проверка CTA Bridge и disabled CTA

- **4.8 не тронут** (побайтовая проверка предыдущих разделов пройдена): `.yk-cta`, `.yk-cta-wrap`, `.yk-cta-btn`, `--primary/--secondary`, размеры `large/small`, hover/active, disabled — без изменений.
- Внутри панели добавлены только: `grid-column/grid-row/align-self/margin-top: 0` для `.yk-cta` (сетка 2 колонок, селектор `(0,4,0)` > 4.8 `(0,2,0)`) и цвет `.yk-cta-note` (`--yk-ink-inverse-2`) для контраста на тёмном. Остальные свойства CTA наследуются из 4.8.
- **Disabled CTA** (URL пуст): шорткод выводит `span.yk-cta-btn.yk-cta-btn--disabled[aria-disabled="true"]` — стили 4.8 (disabled-палитра, `not-allowed`, без hover, без `href`, не фокусируется) продолжают работать; на тёмной панели disabled-фон `--yk-disabled-bg` и текст `--yk-disabled-ink` видимы (светлая кнопка на тёмном).
- Поведение шорткода `[yk_cta_button]` и PHP не менялись; `target/rel` остаются из PHP.

---

## 8. Использованные токены

`--yk-border`, `--yk-border-strong`, `--yk-radius`, `--yk-surface`, `--yk-fs-body`, `--yk-fw-bold`, `--yk-ink`, `--yk-ink-3`, `--yk-fs-h2`, `--yk-lh-h2`, `--yk-tr-h2`, `--yk-fw-extra`, `--yk-ink-inverse`, `--yk-ink-inverse-2`, `--yk-fs-lead`, `--yk-lh-lead`, `--yk-measure`, `--yk-gap-card`, `--yk-gap-block`, `--yk-fs-xs`, `--yk-lh-xs`, `--yk-radius-lg`, `--yk-dark`, `--yk-accent` (рамка `[open]`).
Новых токенов нет; значения не менялись (87/87, 0 отличий). Впервые задействован `--yk-ink-inverse-2` (неиспользуемых 18 → 17).
Литералы: `10px` (gap FAQ), `16px` (padding summary/answer), `12px` (gap summary, margin h2), `1.45` (line-height вопроса), `clamp(24px, 4vw, 48px)` (padding панели), `280px/360px` (колонка CTA), `840px` (брейкпоинт O-CSS-4).

## 9. Результаты проверок (раздел «Проверки» задания)

| # | Проверка | Результат |
|---|---|---|
| 1 | CSS-синтаксис и баланс скобок | **OK** — Node: глубина 0, 678 деклараций, 14 `@media`, пустых блоков 0, `;;` 0; `{` 184 / `}` 184 |
| 2 | Отсутствие повторных селекторов | **OK** — 165 селекторных строк; 11 групп повторов — все прежние намеренные base+`@media`; **новых дублей нет** (селекторы `:has(...)` различаются по потомкам) |
| 3 | Все новые селекторы под `.yk-scope` | **OK** — 20/20 (включая 4 правила внутри `@media 840`) |
| 4 | Нет `!important` | **OK** — 1 вхождение: комментарий-правило баннера (стр. 15) |
| 5 | Только существующие токены | **OK** — 24 токена; новых нет; значения не менялись (87/87, 0 отличий) |
| 6 | Предыдущие CSS-разделы побайтно сохранены | **OK** — файл без блоков 4.17/4.18 и строки баннера побайтно равен исходному (44 425 = 44 425) → TOKENS, BASE, LAYOUT, 4.1–4.16 не затронуты |
| 7 | MOTION не изменён и остаётся последним | **OK** — входит в совпадающую часть; `5. MOTION` заголовок стр. 1554, `@media (prefers-reduced-motion: reduce)` стр. 1562, далее до конца файла (1 572 строки) |
| 8 | FAQ сохраняет нативное поведение details/summary | **OK** — JS нет; `display` у `details`/контента не менялся; клавиатура (Enter/Space/Tab) нативная; нативный маркер скрыт (`list-style:none` + `::-webkit-details-marker`); focus из BASE (`.yk-faq__q:focus-visible`) не перекрыт и не обрезан (`overflow` не установлен) |
| 9 | CTA Bridge не дублируется и не ломается | **OK** — 4.8 не тронут; в панели только grid-размещение `.yk-cta` и цвет `.yk-cta-note`; поведение шорткода и PHP не менялись |
| 10 | Disabled CTA сохраняет доступное состояние | **OK** — стили 4.8 (`span[aria-disabled="true"]`, `not-allowed`, без href, не фокусируется) действуют и на тёмной панели; disabled-кнопка светло-бежевая на тёмном — видна |
| 11 | Legacy и калькулятор не затронуты | **OK** — все новые селекторы под `.yk-scope`; `.yk-faq*`/`.yk-final*` в legacy отсутствуют; правил калькулятора не добавлено |
| 12 | HTTP 200 | **OK** — `main.css` → 200 (49 548 Б), содержит `.yk-scope .yk-faq__item`, `content: "\2212"`, `.yk-scope .yk-final__panel`, `@media (min-width: 840px)`, `5. MOTION`; главная, `/rabota-kurerom/`, `/rabota-kurerom/moskva/` → 200 |

---

## 10. Ограничения и открытые вопросы

- **Визуальная проверка не выполнялась:** `.yk-scope` и новый шаблон не подключены, partials не рендерятся — проверены структура, специфичность и отдача по HTTP.
- **O-5.5-1.** Рамка `[open]` — `--yk-accent`: контраст жёлтой рамки на белом ≈1,5:1 (DS §7.9 требует именно `--yk-accent`); открытие дополнительно обозначено маркером «−». Если нужна более контрастная рамка — отдельное решение (например, `--yk-border-strong`).
- **O-5.5-2.** Псевдоэлемент «+/−» — декоративный (RD-2); в некоторых парах браузер/скринридер CSS-generated content может озвучиваться («плюс»/«минус») — допустимо; альтернатива (SVG/`aria-hidden` в PHP) — вне этапа.
- **O-5.5-3.** Focus-outline `summary` (offset 2px) выходит за рамку item; `overflow: hidden` отсутствует, кольцо не обрезается, но может слегка заходить на соседний элемент (gap 10px); проверить визуально; при необходимости — корректировка `outline-offset` в BASE отдельным шагом.
- **O-5.5-4.** Значения FAQ: `gap: 10px`, `padding: 16px`, `line-height: 1.45` — литералы (DS §7.9/§8: mobile padding 16px); проверить визуально.
- **O-5.5-5.** Панель final CTA: `padding: clamp(24px, 4vw, 48px)` (DS — «padding clamp» без чисел); h2 `--yk-fs-h2` (min 24px совпадает с DS §8 mobile).
- **O-5.5-6.** Двухколоночная панель — через `:has(> .yk-cta)`; без поддержки `:has()` остаётся 1 колонка (безопасно). При отсутствии `[yk_cta_button]` (`.yk-cta` не выводится) панель всегда 1-колоночная.
- **O-5.5-7.** В 2-колоночном режиме `margin-top` у `.yk-cta` (из 4.8) сброшен в 0, вертикальное центрирование `align-self: center`; проверить ритм.
- **O-5.5-8.** Кремовый фон страницы (`--yk-bg`) всё ещё нигде не назначен (O-5.1-2): тёмная панель и белые FAQ-карточки на текущем фоне темы — учесть при решении по фону.
- **O-5.5-9.** В ответах FAQ ссылок нет (`esc_html`), поэтому стили `a` внутри `.yk-faq__a` не добавлялись; длинные слова переносятся (`overflow-wrap: break-word`).

## 11. Изменённые файлы

| Файл | Изменение |
|---|---|
| `app\public\wp-content\themes\kadence-child\assets\css\main.css` | баннер этапа + вставка `4.17 FAQ` и `4.18 FINAL CTA` (стр. 1397–1551) |
| `Референс\STAGE3_04_6_3_5_5_FAQ_FINAL_CTA_CSS_IMPLEMENTATION_REPORT.md` | создан этот отчёт |

Бэкап исходника — `%TEMP%\yk36355_main_before.css` (вне проекта). Других изменений в проекте нет; PHP/JS/DS/preview/плагин/ACF/БД/настройки не тронуты; версия CSS в `inc/assets.php` не менялась (0.1.0).

## 12. Итоговый вердикт

**Готово.** Реализованы секционные стили FAQ (11 правил: flex-контейнер, `details`-item с рамкой/фоном, hover, `[open] --yk-accent`, `summary` с псевдо-маркером «+/−» без SVG, скрытие нативного маркера, `<span>`-вопрос, ответ) и Final CTA (9 правил: тёмная панель `--yk-dark` с `--yk-radius-lg` и clamp-padding, контекстный h2, lead, дисклеймер, подпись CTA на тёмном, 2 колонки ≥840 только при `.yk-cta` через `:has()`). Все 20 новых селекторов под `.yk-scope`; CTA Bridge (4.8), BASE-focus и нативное поведение `details/summary` сохранены; токены, предыдущие разделы и MOTION не изменены; MOTION последний. Все 12 проверок выполнены.

**Секционный слой CSS завершён** (4.10–4.18: hero, how-work, calculator, formats, conditions, audience, local, FAQ, final CTA). **Остановка:** дальнейшие действия не выполнялись; жду проверки отчёта и отдельного разрешения на следующий этап (интеграция / итоговый аудит).