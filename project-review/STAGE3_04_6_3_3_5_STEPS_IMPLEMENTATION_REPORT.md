# STAGE 3-04.6.3.3.5 — STEPS CSS: отчёт о реализации

**Дата:** 19.12.2026. **Область:** только `assets/css/main.css` (`kadence-child`). **Реализовано:** `4.6 STEPS` (10 правил, включая media 960) в разделе `4. COMPONENTS`.

---

## 1. Состояние `main.css` до и после

| Параметр | До | После |
|---|---|---|
| Размер | 17 675 Б | 20 344 Б (+2 669) |
| Строк | 524 | 621 (+97) |
| SHA-256 (первые 16) | `4D991332FD6FEC4F` | `D68EA82985276A3D` |
| Разделы | … · 4 COMPONENTS (4.1–4.5) · 5 MOTION | то же + **4.6 STEPS** |
| Токены `--yk-*` | 87 / 91 | 87 / 91 — без изменений |
| `@media`-блоков | 3 | **4** (+ `min-width: 960px`) |

Эталон «до»: `%TEMP%\yk36335_main_before.css` (17 675 Б, SHA `4D991332FD6FEC4F`).

## 2. Точный diff

1. **Баннер (стр. 4):** `Stage 3-04.6.3.3.4: COMPONENTS — callouts` → `Stage 3-04.6.3.3.5: COMPONENTS — steps` (1 строка заменена).
2. **Вставка `4.6. STEPS` (стр. 505–601, 97 строк)** — между концом `4.5 CALLOUTS` и заголовком `5. MOTION`:

```css
.yk-scope .yk-steps {
  margin: 0; padding: 0; list-style: none;
  display: grid; grid-template-columns: minmax(0, 1fr); gap: var(--yk-gap-card);
}
.yk-scope .yk-step {
  position: relative;
  display: grid;
  grid-template-columns: 44px minmax(0, 1fr);
  grid-template-areas: "num title" "num text" "num list";
  column-gap: 16px; row-gap: 6px; align-items: start;
}
.yk-scope .yk-step:not(:last-child)::before {
  content: ""; position: absolute; left: 21px; top: 48px;
  bottom: calc(-1 * var(--yk-gap-card));
  width: 2px; border-radius: 1px; background: var(--yk-border);
}
.yk-scope .yk-step__num {
  grid-area: num; display: inline-flex; align-items: center; justify-content: center;
  width: 44px; height: 44px; border-radius: 50%;
  background: var(--yk-accent); color: var(--yk-ink);
  font-size: var(--yk-fs-h4); font-weight: var(--yk-fw-bold); line-height: 1;
}
.yk-scope .yk-step__title {
  grid-area: title; margin: 0; font-size: var(--yk-fs-h3); line-height: var(--yk-lh-h3);
  font-weight: var(--yk-fw-bold); color: var(--yk-ink);
}
.yk-scope .yk-step__text {
  grid-area: text; margin: 0; font-size: var(--yk-fs-body); line-height: var(--yk-lh-body);
  color: var(--yk-ink-2);
}
.yk-scope .yk-step > .yk-list { grid-area: list; }
@media (min-width: 960px) {
  .yk-scope .yk-steps { grid-template-columns: repeat(3, minmax(0, 1fr)); }
  .yk-scope .yk-steps:has(> .yk-step:nth-child(4)) { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .yk-scope .yk-step:not(:last-child)::before { display: none; }
}
```
(в файле — многострочная запись с комментариями; здесь сжата для отчёта).

**Итого:** 97 добавленных строк + 1 заменённая (баннер); net +97. Обратная сборка: файл без вставленного блока и со строкой баннера этапа 3.3.4 **побайтно равен исходному** (17 547 = 17 547 символов).

## 3. Фактические классы и места использования

| Класс / элемент | Тег | Где | Примечание |
|---|---|---|---|
| `ol.yk-steps` | `ol` | `how-work.php:82`; `steps.php:142` | how-work — всегда **4** шага; steps — **3**, Москва — **4** |
| `li.yk-step` | `li` | `how-work.php:84`; `steps.php:146` | |
| `.yk-step__num` | `span` | `how-work.php:85`; `steps.php:147` | номер; 44px (DS §8); `aria-hidden` — будущая PHP-правка (Q13) |
| `.yk-step__title` | `h3` | `how-work.php:86`; `steps.php:148` | |
| `.yk-step__text` | `p` | `how-work.php:87`; `steps.php:149` | в steps может содержать `<a href="#conditions">` |
| `.yk-list` внутри шага | `ul` | `steps.php:151` (только Москва) | уже стилизован в 4.4; здесь — только `grid-area` (позиционирование) |

Проверено: `.yk-step*`-селекторов в `main.css` до этого этапа **не было** (0 вхождений) — дублирования нет; `.yk-list` повторно не стилизуется.

---

## 4. Добавленные CSS-селекторы и назначение

| # | Селектор | Строка | Назначение |
|---|---|---|---|
| 1 | `.yk-scope .yk-steps` | 517 | сетка шагов: сброс списка, 1 колонка, `gap: var(--yk-gap-card)` |
| 2 | `.yk-scope .yk-step` | 526 | раскладка шага: grid `44px / 1fr`, области `num / title / text / list` |
| 3 | `.yk-scope .yk-step:not(:last-child)::before` | 540 | соединительная линия ленты (только <960) |
| 4 | `.yk-scope .yk-step__num` | 551 | круг 44×44, `--yk-accent` фон, `--yk-ink` текст |
| 5 | `.yk-scope .yk-step__title` | 566 | `--yk-fs-h3`, `--yk-lh-h3`, `--yk-fw-bold`, `--yk-ink` |
| 6 | `.yk-scope .yk-step__text` | 575 | `--yk-fs-body`, `--yk-lh-body`, `--yk-ink-2` |
| 7 | `.yk-scope .yk-step > .yk-list` | 584 | только `grid-area: list` (позиционирование; стили списка — 4.4) |
| 8 | `@media (min-width: 960px)` → `.yk-scope .yk-steps` | 588–591 | 3 колонки |
| 9 | `.yk-scope .yk-steps:has(> .yk-step:nth-child(4))` | 593 | 4 шага → 2×2 (O-6.2-1) |
| 10 | `.yk-scope .yk-step:not(:last-child)::before` (`display: none`) | 597 | в колоночном режиме вертикальная линия скрыта |

**Токены:** `--yk-gap-card`, `--yk-border`, `--yk-accent`, `--yk-ink`, `--yk-fs-h4`, `--yk-fw-bold`, `--yk-fs-h3`, `--yk-lh-h3`, `--yk-fs-body`, `--yk-lh-body`, `--yk-ink-2`. Новых токенов нет; значения не менялись (87/87, 0 отличий).
**Литералы:** `44px` (DS §8), `16px` (column-gap), `6px` (row-gap), `21px`/`48px`/`2px`/`1px` (геометрия линии), `960px` (Q-CSS-3).

## 5. Адаптивное поведение

| Диапазон | how-work (4 шага) | steps (3 шага) | steps Москва (4 шага) |
|---|---|---|---|
| <960 (mobile/small/medium до 959) | вертикальная лента: номер слева 44px, контент справа, тонкая линия между шагами | то же | то же (в 3-м шаге внутри `li` — `ul.yk-list` в области `list`) |
| ≥960 | **2×2** (`:has(… nth-child(4))`) | **3 колонки** | **2×2** |

- `:has()` специфичность (0,4,0) > базового правила 3 колонок (0,2,0) — перекрывает независимо от порядка; без поддержки `:has()` деградация — 3 колонки для 4 шагов (3+1) — приемлемо.
- Соединительная линия: `::before` у шага кроме последнего, от низа круга (`top: 48px`) до следующего шага (`bottom: calc(-1 * var(--yk-gap-card))`); в колоночном режиме скрыта.
- Горизонтального скролла нет: все треки `minmax(0, 1fr)`.

## 6. Проверки

| # | Проверка | Результат |
|---|---|---|
| 1 | Соответствие CSS фактической разметке | **OK** — только существующие классы (`.yk-steps`, `.yk-step`, `__num`, `__title`, `__text`); теги не привязаны; `ol.yk-steps`/`li.yk-step` — по факту (§3) |
| 2 | Отсутствие дублирующих селекторов | **OK** — `.yk-step*` в файле ранее отсутствовали (0); `.yk-list` не переопределяется (только `grid-area`) |
| 3 | Баланс скобок и синтаксис | **OK** — Node: глубина 0, `{}` 56/56, 268 деклараций, 4 `@media`, пустых блоков 0, `;;` 0 |
| 4 | Все новые селекторы через `.yk-scope` | **OK** — 10/10 (включая правила внутри media) |
| 5 | Нет глобальных селекторов и `!important` | **OK** — `ol/li/h3/p/span` вне классов не используются; `!important` — 1 вхождение, комментарий баннера (стр. 15) |
| 6 | Токены не изменены | **OK** — 87 до / 87 после, 0 отличий |
| 7 | Побайтная неизменность предыдущих разделов | **OK** — после удаления блока 4.6 и возврата строки баннера файл совпадает с исходным (17 547 = 17 547) |
| 8 | MOTION неизменён и последний | **OK** — `5. MOTION` стр. 602–604, `@media` стр. 611, файл заканчивается его `}` (стр. 619); блок входит в совпадающую часть |
| 9 | Изменения только в `assets/css/main.css` | **OK** — скан mtime: только `main.css` (20 344 Б, 15:28:57); эталон «до» — в `%TEMP%`; PHP/JS/DS/preview/плагин/ACF/БД/настройки не тронуты |
| 10 | HTTP-доступность | **OK** — `main.css` → 200 (20 344 Б), содержит `.yk-scope .yk-steps`, `.yk-scope .yk-step`, `@media (min-width: 960px)`, `:has(> .yk-step:nth-child(4))`, `5. MOTION`; главная, `/rabota-kurerom/`, `/rabota-kurerom/moskva/` → 200 |

## 7. Открытые вопросы и ограничения

- **O-4.6-1 (визуальный).** DS §7.6 говорит «3 колонки с соединительной линией ≥960», но геометрия горизонтальной линии ни в DS, ни в preview не задана (правил `.yk-step*` в preview нет). Реализовано: линия — только в вертикальной ленте (<960); в колоночном режиме скрыта. Вариант «горизонтальная линия» — решить при визуальном тесте.
- **O-4.6-2 (семантика).** `list-style: none` скрывает нативную нумерацию `<ol>` (визуальный номер — `.yk-step__num`); в Safari/VoiceOver это может убирать list-семантику — аналогично замечанию к `.yk-list` в 4.4. Возможные меры (PHP, не в этом этапе): `aria-hidden="true"` на `__num` (Q13) и/или `role="list"` на `ol`.
- **O-4.6-3.** Размер цифры — `--yk-fs-h4` (17→19); при желании иной размер — отдельное решение.
- **O-4.6-4.** `how-work` всегда 4 шага → при ≥960 это 2×2 (по O-6.2-1), а не 3+1.
- **O-4.6-5.** Литералы `16px/6px/21px/48px/2px/1px` — геометрия без токенов; 44px — из DS §8.
- **Визуальная проверка невозможна** до интеграции `.yk-scope` (partials не рендерятся) — проверены структура, специфичность и отдача по HTTP.
- Кэш: версия `yk-main-css` в `inc/assets.php` осталась `0.1.0` — локально жёсткая перезагрузка.

## 8. Изменённые файлы

| Файл | Изменение |
|---|---|
| `app\public\wp-content\themes\kadence-child\assets\css\main.css` | баннер этапа + вставка `4.6 STEPS` (стр. 505–601) |
| `Референс\STAGE3_04_6_3_3_5_STEPS_IMPLEMENTATION_REPORT.md` | создан этот отчёт |

Других изменений в проекте нет.

## 9. Итоговый вердикт

**Готово.** Реализован `4.6 STEPS` (10 scoped-правил): лента на мобильных, 3 колонки ≥960, 2×2 для 4 шагов, соединительная линия; токены, предыдущие разделы и MOTION не изменены; MOTION последний. Все проверки выполнены.

**Остановка:** media, CTA BRIDGE, prose и другие компоненты не начинались. Жду проверки отчёта и отдельного разрешения.