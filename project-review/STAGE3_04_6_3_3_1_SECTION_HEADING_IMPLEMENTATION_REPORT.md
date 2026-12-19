# STAGE 3-04.6.3.3.1 — SECTION HEADING CSS: отчёт о реализации

**Дата:** 19.12.2026. **Область:** только `assets/css/main.css` (тема `kadence-child`). **Реализовано:** раздел `4. COMPONENTS` → подраздел `4.1 SECTION HEADING` (`.yk-section-head`, `__title`, `__lead`); MOTION перенумерован в `5. MOTION` и остался последним.

---

## 1. Состояние `main.css` до и после

| Параметр | До | После |
|---|---|---|
| Размер | 10 437 Б | 11 678 Б |
| Строк | 289 | 326 (+37) |
| SHA-256 (первые 16) | `FD8D02F677BB899F` | `E183561C3D0FAEB9` |
| Разделы | 1 TOKENS · 2 BASE · 3 LAYOUT · 4 MOTION | 1 TOKENS · 2 BASE · 3 LAYOUT · **4 COMPONENTS** · **5 MOTION** |
| Токены `--yk-*` | 87 уникальных / 91 определение | 87 / 91 — без изменений |
| Селекторов компонентов | 0 | 3 (все под `.yk-scope`) |
| `@media`-блоков | 3 | 3 (добавлен раздел без новых media) |

Резервная копия исходника: `%TEMP%\yk36331_main_before.css` (вне проекта).

## 2. Точный diff

### 2.1. Баннер (стр. 1–23)

- stage-строка: `Stage 3-04.6.3.1: BASE CSS …` → `Stage 3-04.6.3.3.1: COMPONENTS — section heading` + вторая строка `(DESIGN_SYSTEM_SPEC.md, rev. 1.1; Q-CSS-1…12; O-6.2-1…8).`;
- список разделов: добавлен `4. COMPONENTS — shared components, active only inside .yk-scope`, `MOTION` перенумерован в `5.`;
- правило: `SECTION 4 (MOTION)` → `SECTION 5 (MOTION)`, текст уточнён («new component sections are added ABOVE it»).

### 2.2. Вставка раздела `4. COMPONENTS` (стр. 270–305, между LAYOUT и MOTION)

```css
/* ==========================================================================
   4. COMPONENTS — shared components, active only inside .yk-scope
   ========================================================================== */

/* 4.1. SECTION HEADING — .yk-section-head
   Used in 7 sections: calculator, formats, how_work, conditions, steps,
   audience, faq (faq has __title only, __lead is optional).
   Markup: div.yk-section-head > h2.yk-section-head__title + p.yk-section-head__lead. */
.yk-scope .yk-section-head {
  display: flex;
  flex-direction: column;
  gap: 10px;
  margin-bottom: var(--yk-head-mb);
}

.yk-scope .yk-section-head__title {
  margin: 0;
  font-size: var(--yk-fs-h2);
  line-height: var(--yk-lh-h2);
  letter-spacing: var(--yk-tr-h2);
  font-weight: var(--yk-fw-extra);
  color: var(--yk-ink);
  text-wrap: balance;
}

.yk-scope .yk-section-head__lead {
  margin: 0;
  max-width: var(--yk-measure);
  font-size: var(--yk-fs-lead);
  line-height: var(--yk-lh-lead);
  font-weight: var(--yk-fw-regular);
  color: var(--yk-ink-2);
  text-wrap: pretty;
}
```

### 2.3. Заголовок MOTION

`4. MOTION — prefers-reduced-motion (KEEP THIS SECTION LAST)` → `5. MOTION — prefers-reduced-motion (KEEP THIS SECTION LAST)` (только номер; сам блок `@media (prefers-reduced-motion: reduce)` не изменён).

### 2.4. Решения по значениям

| Решение | Обоснование |
|---|---|
| `display: flex; flex-direction: column; gap: 10px` | интервал между title и lead; в DS §7.16 не зафиксирован, в preview — `gap: 10px` (справочно); литерал, новых токенов не вводит |
| `margin-bottom: var(--yk-head-mb)` | DS §5.2: «отступ заголовка секции до контента» |
| `margin: 0` у title и lead | нейтрализация глобальных отступов Kadence/`h2`/`p`; специфичность (0,2,0) перекрывает базовые правила без `!important` |
| `max-width: var(--yk-measure)` у lead | DS §4.2 «максимальная длина строки — `--yk-measure: 68ch`»; в preview был литерал `60ch` — использован токен по DS |
| `text-wrap: balance` / `pretty` | DS §4.2 (согласовано с заданием) |
| `__eyebrow`, `--center`, `--on-dark` не реализованы | задел (DS §7.16, Q14); в partials не используются |

---

## 3. Проверки (раздел 6 задания)

| # | Проверка | Метод | Результат |
|---|---|---|---|
| 1 | CSS синтаксически корректен | Node (без комментариев): баланс `{}`, глубина; подсчёт деклараций/пустых блоков; PowerShell-подсчёт | **OK**: `{}` 21/21, глубина 0, деклараций 132, `@media` 3, пустых блоков 0, `;;` 0 |
| 2 | Все новые селекторы изолированы `.yk-scope` | Список селекторов верхнего уровня | **OK**: `.yk-scope .yk-section-head` (280), `.yk-scope .yk-section-head__title` (287), `.yk-scope .yk-section-head__lead` (297) |
| 3 | Нет глобальных селекторов | Список неиндентируемых строк + grep «голых» | **OK**: новых глобальных нет; остались только ранее существовавшие `.yk-scope :focus-visible`, `.yk-btn:focus-visible`, `a.yk-chip:focus-visible`, `.yk-faq__q:focus-visible` (BASE, утверждены Q-CSS-1) |
| 4 | Нет `!important` | Grep | **OK**: 1 вхождение — комментарий-правило баннера (стр. 15); в объявлениях 0 |
| 5 | Токены не изменены | Сверка пар «имя → значение» до/после | **OK**: 87/87, расхождений 0 |
| 6 | BASE и LAYOUT не повреждены | Побайтовое сравнение срезов «2. BASE → начало раздела 4» до/после | **OK**: идентично (2935 = 2935 символов); блок MOTION также идентичен |
| 7 | MOTION остаётся последним | Позиция раздела и конец файла | **OK**: `5. MOTION` начинается на стр. 307–309, `@media (prefers-reduced-motion: reduce)` — стр. 316, файл заканчивается его `}` |
| 8 | Нет внешних URL и импортов | Grep `url(`, `@import`, `http(s)://`, `@font-face` | **OK**: 0 / 0 / 0 / 0 |
| 9 | Legacy CSS не затронут | Новые селекторы требуют `.yk-scope` (в legacy отсутствует); `conversion.css` не изменялся; HTTP-проверка сущности и страниц | **OK**: `main.css` по HTTP → 200 (11 678 Б), в отдаваемом файле есть `.yk-scope .yk-section-head`, `__lead` и `5. MOTION`; главная / `/rabota-kurerom/` / `/rabota-kurerom/moskva/` → HTTP 200 |
| 10 | Изменён только разрешённый файл | Скан файлов проекта по mtime | **OK**: за период этапа изменён только `assets/css/main.css` (11 678 Б, 12:47:52); бэкап — в `%TEMP%` (вне проекта) |

## 4. Подтверждение неизменности остальных файлов

Не изменялись: `assets/css/conversion.css`, `style.css`, `assets/js/*`, все PHP-файлы темы (`functions.php`, `inc/*`, `template-parts/city/*`, `page-templates/*`, `single-yc_city.php`, `archive-yc_city.php`, `inc/assets.php`), `design-preview/design-system-preview.html`, `Референс/DESIGN_SYSTEM_SPEC.md`, плагин `kurier-calculator` и его 3 патча, ACF и данные, БД, настройки WordPress.

Новых файлов в проекте, кроме настоящего отчёта, не создавалось. `.yk-scope` в PHP-шаблоны не добавлялся; остальные компоненты (кнопки, chips, списки, callouts, steps, media, prose, CTA BRIDGE) не реализовывались.

## 5. Известные ограничения

1. **Визуальная проверка пока невозможна:** `.yk-scope` в разметке нет, новые partials не рендерятся (реестр секций не подключён) → правила не применяются к DOM. Проверены структура, специфичность и отдача файла по HTTP; визуальный smoke-тест — после интеграции.
2. **Кэш:** версия `yk-main-css` в `inc/assets.php` осталась `0.1.0` (PHP вне области этапа) — локально жёсткая перезагрузка.
3. **`text-wrap: balance/pretty`** — прогрессивное улучшение (игнорируется старыми браузерами), деградация безопасна.
4. **`gap: 10px`** — литерал (в DS не зафиксирован; взят как референс из preview). Если понадобится токен — отдельное решение (новые токены в этом этапе не вводятся).
5. **Reduced-motion:** компонент не задаёт `transition`, поэтому блок MOTION (`.yk-scope *`, (0,1,0)) его покрывает; при добавлении transition-правил в следующих компонентах потребуется дополнить MOTION (O-6.2-4).
6. `__eyebrow`, `--center`, `--on-dark` — не реализованы (задел, не используются в partials).

## 6. Итоговый вердикт

**Готово.** Компонент Section Heading реализован тремя scoped-правилами в новом разделе `4. COMPONENTS`; баннер и нумерация разделов обновлены; BASE/LAYOUT/MOTION не изменены; MOTION остаётся последним; токены не тронуты; legacy-страницы не затронуты. Все 10 проверок раздела 6 задания пройдены.

**Остановка:** следующие компоненты (кнопки, chips, списки, callouts, steps, media, CTA BRIDGE, prose) не начинались. Жду проверки отчёта и отдельного разрешения.