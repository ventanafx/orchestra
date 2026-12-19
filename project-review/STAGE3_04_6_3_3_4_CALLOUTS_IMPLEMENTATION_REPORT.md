# STAGE 3-04.6.3.3.4 — CALLOUTS CSS: отчёт о реализации

**Дата:** 19.12.2026. **Область:** только `assets/css/main.css` (`kadence-child`). **Реализовано:** `4.5 CALLOUTS — .yk-callout` (4 правила) в разделе `4. COMPONENTS`. 4.1–4.4, BASE, LAYOUT, TOKENS и MOTION не изменялись.

---

## 1. Состояние `main.css` до и после

| Параметр | До | После |
|---|---|---|
| Размер | 16 192 Б | 17 675 Б (+1 483) |
| Строк | 483 | 524 (+41) |
| SHA-256 (первые 16) | `5A6DAECED73CEBDD` | `4D991332FD6FEC4F` |
| Разделы | … · 4 COMPONENTS (4.1–4.4) · 5 MOTION | то же + **4.5 CALLOUTS** |
| Токены `--yk-*` | 87 / 91 определение | 87 / 91 — без изменений |
| Правил в 4.x | 3 + 16 + 5 | + **4** (всего 28) |
| `@media`-блоков | 3 | 3 |

Эталон «до»: `%TEMP%\yk36334_main_before.css` (16 192 Б, SHA `5A6DAECED73CEBDD`).

## 2. Точный diff

Изменения — ровно два места:

1. **Баннер (стр. 4):** `Stage 3-04.6.3.3.3: COMPONENTS — lists` → `Stage 3-04.6.3.3.4: COMPONENTS — callouts` (1 строка заменена).
2. **Вставка `4.5. CALLOUTS` (стр. 464–504, 41 строка)** — между концом `4.4 LISTS` и заголовком `5. MOTION`:

```css
/* 4.5. CALLOUTS — .yk-callout
   Actual markup (DESIGN_SYSTEM_SPEC.md §7.13):
     calculator.php:110–112  div.yk-callout.yk-callout--warn > div.yk-callout__text
     steps.php:161–163       div.yk-callout > p.yk-callout__text
     conditions.php:172–175  div.yk-callout > p.yk-callout__title + p.yk-callout__text
   Only the --warn modifier exists; __icon and --info/--success/--note are
   reserved (not in partials). __text is a <div> in calculator and a <p> in
   steps/conditions → class-only selectors, no tag binding.
   Base callout (steps, conditions) uses the DS contract pair:
   --yk-accent-soft background + --yk-accent-ink text.
   No flex layout here (unlike the preview): there is no icon wrapper, and in
   conditions two block children (__title + __text) must stack vertically. */
.yk-scope .yk-callout {
  padding: 14px 18px;
  border: 1px solid var(--yk-accent);
  border-radius: var(--yk-radius);
  background: var(--yk-accent-soft);
  color: var(--yk-accent-ink);
}

.yk-scope .yk-callout--warn {
  border-color: var(--yk-warn-border);
  background: var(--yk-warn-bg);
  color: var(--yk-warn);
}

.yk-scope .yk-callout__title {
  margin: 0 0 2px;
  font-size: var(--yk-fs-body);
  line-height: var(--yk-lh-h4);
  font-weight: var(--yk-fw-bold);
  color: currentColor;
}

.yk-scope .yk-callout__text {
  margin: 0;
  font-size: var(--yk-fs-sm);
  line-height: var(--yk-lh-sm);
  color: var(--yk-ink-2);
}
```

**Итого:** 41 добавленная строка (вставка) + 1 заменённая (баннер); net +41. Проверка «обратной сборки»: из нового файла удалить вставленный блок и вернуть строку баннера → содержимое **побайтно совпадает с исходным** (16 075 = 16 075 символов) → BASE, LAYOUT, TOKENS, 4.1–4.4 и MOTION не затронуты.

## 3. Перечень обработанных компонентов и разметки

| Класс | Элемент | Где (файл:строки) | Роль | Стиль |
|---|---|---|---|---|
| `.yk-callout` | `div` | `steps.php:161–163`; `conditions.php:172–175` | базовая плашка-примечание (без модификатора) | фон `--yk-accent-soft`, текст `--yk-accent-ink`, рамка `--yk-accent`, `--yk-radius`, padding `14px 18px` |
| `.yk-callout--warn` | модификатор `div` | `calculator.php:110–112` | предупреждение о реферальной надбавке (до виджета) | фон `--yk-warn-bg`, рамка `--yk-warn-border`, цвет `--yk-warn` |
| `.yk-callout__title` | `p` | `conditions.php:173` | заголовок плашки («Перед стартом») | `--yk-fs-body`, `--yk-lh-h4` (1.35), `--yk-fw-bold`, `currentColor`, `margin: 0 0 2px` |
| `.yk-callout__text` | `div` (`calculator.php:111`) **и** `p` (`steps.php:162`, `conditions.php:174`) | все 3 места | текст | `--yk-fs-sm`, `--yk-lh-sm`, `--yk-ink-2`, `margin: 0` |

**Найдено, но НЕ является `.yk-callout` (не стилизовалось, зафиксировано):**
- `.yk-calc-note` (`calculator.php:151`) — дисклеймер-примечание в конце калькулятора; отдельный класс секции calculator → секционный этап;
- `.yk-final__disclaimer` (`final-cta.php:77`) — дисклеймер финального CTA → секционный этап final-cta;
- `.yk-media` (`hero.php:120`) — заглушка изображения (не плашка) → этап media.

Не реализовывались (задел, в partials отсутствуют): `.yk-callout__icon`, `.yk-callout--info`, `--success`, `--danger`, `--note`.

---

## 4. Реализованные селекторы (4 правила)

| # | Селектор | Строка | Назначение |
|---|---|---|---|
| 1 | `.yk-scope .yk-callout` | 476 | базовая плашка: padding, рамка, радиус, фон, цвет |
| 2 | `.yk-scope .yk-callout--warn` | 484 | предупреждение: warning-палитра |
| 3 | `.yk-scope .yk-callout__title` | 490 | заголовок плашки |
| 4 | `.yk-scope .yk-callout__text` | 498 | текст плашки |

## 5. Использованные токены

`--yk-accent`, `--yk-accent-soft`, `--yk-accent-ink`, `--yk-warn`, `--yk-warn-bg`, `--yk-warn-border`, `--yk-radius`, `--yk-fs-body`, `--yk-lh-h4`, `--yk-fw-bold`, `--yk-fs-sm`, `--yk-lh-sm`, `--yk-ink-2`.

Новых токенов нет; значения существующих не менялись (сверка 87/87, 0 отличий). Литералы (из preview, токенов нет): `padding: 14px 18px`, `margin: 0 0 2px`, `border: 1px solid`.

## 6. Читаемость, контраст и мобильная ширина

| Пара | Значения | Контраст (расчёт) |
|---|---|---|
| `__title` на базовой плашке | `--yk-accent-ink` (#5A4200) на `--yk-accent-soft` (#FFF3C4) | ≈ 8,2:1 |
| `__text` на базовой плашке | `--yk-ink-2` (#453E38) на `--yk-accent-soft` | ≈ 9,4:1 |
| `__text` на `--warn` | `--yk-ink-2` на `--yk-warn-bg` (#FFF4DE) | ≈ 9,6:1 |
| Заголовок на `--warn` (если появится) | `--yk-warn` (#8A5A00) на `--yk-warn-bg` | ≈ 5,4:1 |

Плашка — блочный элемент на всю ширину контейнера, `border-radius: 14px`, padding сжимаемый (фиксированный 14/18 — помещается на 320 px); длинный текст переносится штатно (`overflow-wrap` по умолчанию `normal` достаточен для кириллицы; при необходимости — правка на этапе визуальной проверки). Горизонтального скролла не создаёт (`div` без фиксированной ширины).

## 7. Проверки (раздел «Проверки» задания)

| # | Проверка | Результат |
|---|---|---|
| 1 | Фактическая PHP-разметка и соответствие CSS | **OK** — 3 места (§3); селекторы только по классам, без привязки к `div`/`p`; `__title` — только `p` в conditions; `--warn` — только calculator |
| 2 | Валидность CSS и баланс `{}` | **OK** — Node: глубина 0, `{}` 45/45, деклараций 220, `@media` 3, пустых блоков 0, `;;` 0 |
| 3 | Новые селекторы ограничены `.yk-scope` | **OK** — 4/4 начинаются с `.yk-scope` |
| 4 | Нет глобальных селекторов и `!important` | **OK** — `div/p/li` вне классов не используются; `!important` — 1 вхождение, комментарий баннера (стр. 15) |
| 5 | Неизменность всех токенов | **OK** — 87 до / 87 после, 0 отличий |
| 6 | Побайтная неизменность предыдущих разделов (кроме баннера) | **OK** — после удаления блока 4.5 и возврата строки баннера файл совпадает с исходным (16 075 = 16 075) |
| 7 | MOTION неизменен и остаётся последним | **OK** — входит в совпадающую часть; `5. MOTION` стр. 505–507, `@media` стр. 514, файл заканчивается его `}` (стр. 522) |
| 8 | Нет изменений посторонних файлов | **OK** — скан mtime: только `assets/css/main.css` (17 675 Б, 14:41:50); эталон «до» — в `%TEMP%` |
| 9 | HTTP 200 | **OK** — `main.css` → 200 (17 675 Б), содержит `.yk-scope .yk-callout`, `--warn`, `__text`, `var(--yk-accent-soft)`, `5. MOTION`; главная, `/rabota-kurerom/`, `/rabota-kurerom/moskva/` → 200 |

## 8. Подтверждение неизменности остальных файлов

Не изменялись: `conversion.css`, `style.css`, JS, все PHP-файлы темы, `inc/assets.php`, `design-preview/design-system-preview.html`, `Референс/DESIGN_SYSTEM_SPEC.md`, плагин `kurier-calculator` и его 3 патча, ACF, БД, настройки WordPress. `.yk-steps`, `.yk-media`, `.yk-cta-*`, `.yk-content`, `.yk-local`, `#calc-yandex-eda` не затрагивались. `.yk-scope` в PHP не добавлялся; новых файлов в проекте, кроме отчёта, нет.

## 9. Ограничения и открытые вопросы

**Ограничения:**
1. **Визуальная проверка невозможна** до интеграции `.yk-scope` (partials не рендерятся) — проверены структура, специфичность, контраст (расчётно) и отдача по HTTP.
2. Отличие от preview: **нет `display: flex`** — в preview flex рассчитан на пару «иконка + контент», а у нас иконок нет и в conditions два блочных ребёнка (`__title`, `__text`), которые должны идти друг под другом; поэтому плашка блочная (дефолт).
3. `line-height` заголовка — `--yk-lh-h4` (1.35, совпадает со значением preview); семантически это переиспользование токена шкалы (своего токена для callout-title нет).
4. Кэш: версия `yk-main-css` в `inc/assets.php` осталась `0.1.0` — локально жёсткая перезагрузка.

**Открытые вопросы (визуальные, не блокируют):**
- **O-4.5-1** — цвет рамки базовой плашки: выбрана `--yk-accent` (как `--note` в preview). DS фиксирует только пару фон/текст (`--yk-accent-soft` + `--yk-accent-ink`). Альтернатива — `--yk-border` (нейтральнее) или `--yk-accent-soft` (без видимой рамки). Подтвердить после визуального теста.
- **O-4.5-2** — padding `14px 18px` и `margin: 0 0 2px` — литералы из preview; при необходимости вынести в токены отдельным согласованным шагом.

## 10. Итоговый вердикт

**Готово.** Реализован `4.5 CALLOUTS` (4 scoped-правила) для трёх подтверждённых мест разметки; `--info/--success/--danger/--note` и `__icon` не добавлялись (задел). Токены, TOKENS, BASE, LAYOUT, 4.1–4.4 и MOTION не изменены; MOTION остаётся последним; прочие файлы не тронуты. Все 9 проверок выполнены.

**Остановка:** steps, media, CTA BRIDGE, prose и другие компоненты не начинались. Жду проверки отчёта и отдельного разрешения.