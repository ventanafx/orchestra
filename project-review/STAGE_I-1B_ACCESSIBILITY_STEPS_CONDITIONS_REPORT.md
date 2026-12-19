# STAGE I-1b — ACCESSIBILITY: STEPS И CONDITIONS — REPORT

**Дата:** 19.12.2026. **Решение:** D-6 (утверждено), Q13. **Режим:** ограниченная PHP-реализация — изменены только 3 partials; CSS/JS/functions/реестр/шаблоны/настройки не менялись.

---

## 1. Предварительный анализ (факт)

| Вопрос | Факт (проверено) |
|---|---|
| Где `.yk-step__num` | Только 2 файла: `steps.php:147` (генерируется в цикле, 3 у обычных городов / **4 у Москвы**) и `how-work.php:85` (4 всегда). Других вхождений в теме нет |
| Декоративность номеров | `<ol class="yk-steps">` — нативный нумерованный список; позиция шага уже передаётся семантикой `<ol>`/`<li>`, визуальный номер (`span`) её дублирует → декоративный |
| Списки с `list-style: none` | `main.css:520` — `.yk-scope .yk-steps { list-style: none; }`; `main.css:1213` — `.yk-scope .yk-cond-panel__list { list-style: none; }`. Списки `.yk-list` сохраняют нативные маркеры (`main.css:457` `list-style: disc`, комментарий L437–438) → role не требуется; FAQ `summary` (L1434) — вне рамок D-6 |
| `role="list"` до правки | **0** вхождений в теме |
| `aria-hidden` до правки | В этих 3 partials — **0**; единственное вхождение в теме — `hero.php:120` (заглушка `.yk-media`, не трогали) |
| Не скрывается ли содержимое | Нет: `aria-hidden` ставится только на `<span class="yk-step__num">`; `<li class="yk-step">`, `h3.yk-step__title`, `p.yk-step__text`, `ul.yk-list` остаются доступными |
| Нет ли дублирования в доступном имени | Нет: у нумерации `<ol>` семантика своя; текст вопроса/пункта не содержит номера |
| Conditions | `conditions.php:163` `<ul class="yk-cond-panel__list">` с `li` без классов; «✓» — псевдоэлемент `::before` (`main.css:1230–1238`), в HTML его нет; текст пункта несёт смысл сам |

---

## 2. Исходная разметка и точный diff

### `template-parts/city/steps.php`
```diff
-142: <ol class="yk-steps">
+142: <ol class="yk-steps" role="list">
-147: <span class="yk-step__num"><?php echo esc_html( (string) $step_num ); ?></span>
+147: <span class="yk-step__num" aria-hidden="true"><?php echo esc_html( (string) $step_num ); ?></span>
```

### `template-parts/city/how-work.php`
```diff
-82: <ol class="yk-steps">
+82: <ol class="yk-steps" role="list">
-85: <span class="yk-step__num"><?php echo esc_html( $step['num'] ); ?></span>
+85: <span class="yk-step__num" aria-hidden="true"><?php echo esc_html( $step['num'] ); ?></span>
```

### `template-parts/city/conditions.php`
```diff
-163: <ul class="yk-cond-panel__list">
+163: <ul class="yk-cond-panel__list" role="list">
```

Проверка `Compare-Object` backup ↔ current по каждому файлу: изменены **только эти строки** (по 2 строки в steps/how-work, 1 строка в conditions). Текст, порядок, классы, ссылки, структура — не тронуты.

**Резервные копии:** `C:\Users\user\Local Sites\ya-kurier\_backup_stage_i1b_20261219\` (`steps.php.bak`, `how-work.php.bak`, `conditions.php.bak`).

---

## 3. Обоснование каждого ARIA-атрибута

- **`aria-hidden="true"` на `.yk-step__num` (5–8 экземпляров в рендере)** — номер чисто визуальный дубль позиции в `<ol>`; скрывает двойное озвучивание («1 … шаг 1»), не скрывая заголовок/текст шага. Контейнер `li.yk-step` и содержимое остаются в дереве доступности.
- **`role="list"` на `ol.yk-steps`** — `list-style: none` (`main.css:520`) в Safari/VoiceOver лишает `<ol>` list-семантики; явный `role="list"` возвращает её. Нативный `<ol>` + `role="list"` — валидная комбинация, дублирования ролей нет.
- **`role="list"` на `ul.yk-cond-panel__list`** — та же причина (`main.css:1213` `list-style: none`); маркер «✓» рисуется `::before` и не является носителем смысла (текст пункта самостоятелен). На `li` и содержимое `aria-hidden` не ставился; дополнительный текст в HTML не добавлялся.

---

## 4. Результаты проверок

| # | Проверка | Результат |
|---|---|---|
| 1 | `php -l` (PHP 8.5.12 — как в runtime) | ✅ по всем трём файлам: **No syntax errors detected** |
| 2 | Diff до/после | ✅ только атрибуты доступности (см. §2) |
| 3 | Декоративные `.yk-step__num` имеют `aria-hidden="true"` | ✅ в рендере: `step__num total=8`, `aria-hidden="true"=8`, **без атрибута — 0** |
| 4 | Контейнеры/содержимое не скрыты | ✅ `li.yk-step` с `aria-hidden` — 0; `h3/p` не затронуты; в cond-списках `aria-hidden` — 0 на всех 5 списках (27 `li`) |
| 5 | `ol.yk-steps` семантика | ✅ `<ol class="yk-steps" role="list">` — 2 из 2; без role — 0 |
| 6 | Conditions список | ✅ `<ul class="yk-cond-panel__list" role="list">` — 5 из 5; без role — 0 |
| 7 | Дубли ролей/лишние ARIA | ✅ `role="list"` в рендере = 7 (2 ol + 5 ul), `aria-hidden` = 9 (8 номеров + 1 существующая заглушка hero `.yk-media`, не из этой правки) |
| 8 | HTTP Москва / главная | ✅ **200** / **200** |
| 9 | HTML Москвы (live) | `yk-step__num` в live HTML = **0**, `class="yc-hero"` = 1 → страница пока рендерится **legacy**-шаблоном `page-city.php` (новые partials ещё не подключены) — см. §5 |

**Runtime-проверка partials (без переключения шаблона):** временный скрипт в `%TEMP%` (вне проекта) — bootstrap WordPress, `require_once inc/sections.php` (файл не подключён в `functions.php`, включён только в этом процессе), вызов `yk_render_city_sections( get_post( 13 ) )` для Москвы; результат — 99 894 Б HTML, 9 секций. Счётчики атрибутов — в таблице выше (#3, #5, #6, #7). Фрагменты: `<ol class="yk-steps" role="list">`, `<span class="yk-step__num" aria-hidden="true">1</span>`, `<ul class="yk-cond-panel__list" role="list">`.

**Логи:** в `logs/php/error.log` после правки — только известный `PHP Startup: php_imagick.dll` (от CLI-запуска проверки); ошибок темы/partials нет. Временные файлы (`%TEMP%\yk_i1b_render.php`, `yk_i1b_render.html`, `yk_i1b_live.html`) — вне проекта.

---

## 5. Ограничение runtime-проверки

Новый секционный шаблон не подключён (этапы I-2…I-4 не выполнялись), поэтому live-страницы Москвы и других городов по-прежнему используют legacy `page-templates/page-city.php`, где этих partials нет. Фактическое наличие атрибутов подтверждено рендером реестра секций в изолированном CLI-процессе (без изменения файлов/настроек). После этапа I-4 (переключение шаблона) потребуется повторная проверка атрибутов уже на live-странице.

---

## 6. SHA-256 и размеры изменённых файлов

| Файл | До (размер / SHA-256) | После (размер / SHA-256) |
|---|---|---|
| `template-parts/city/steps.php` | 10 657 Б / `FD965A4548FCB6D554E2A2E0380DD11530F0FA5B091B27CBE1075554756CC440` | 10 688 Б / `869647EDFA03BC7EECF6FAD8ACF4FF624FDCD103D87C4DAB99506709A207316B` |
| `template-parts/city/how-work.php` | 4 422 Б / `0379BA0DB571190C61F44DFE96F964221FCE8BA4615E4CD0435BD79A731FA741` | 4 453 Б / `CEEDC9E5CEBC216DCF1DC49D824938FB90F5161D5A35BB8A8C4369AD7183800A` |
| `template-parts/city/conditions.php` | 14 279 Б / `8CC70176953CA00DF5DEE865C0D32CDD5E8599BB9239092823C0AD84703D12A2` | 14 291 Б / `946219946D4B026516DF93B8FD5929C7552E6874E485E8B1B4E959AA8E75346A` |

---

## 7. Список изменённых файлов

- `app/public/wp-content/themes/kadence-child/template-parts/city/steps.php` — `role="list"` на `ol.yk-steps`; `aria-hidden="true"` на `.yk-step__num`.
- `app/public/wp-content/themes/kadence-child/template-parts/city/how-work.php` — то же.
- `app/public/wp-content/themes/kadence-child/template-parts/city/conditions.php` — `role="list"` на `ul.yk-cond-panel__list`.
- Создан отчёт `Референс/STAGE_I-1B_ACCESSIBILITY_STEPS_CONDITIONS_REPORT.md`; резервные копии — в `_backup_stage_i1b_20261219\` (вне webroot).
- **Не изменялись:** CSS (`main.css`, `conversion.css`), `functions.php`, `inc/sections.php`, `inc/*`, шаблоны, JS, плагин калькулятора, ACF, Rank Math, БД, настройки WordPress.

---

## 8. Открытые вопросы / замечания

- `<ol role="list">` возвращает list-семантику при `list-style:none`, но скринридер может озвучивать только «список» без порядковой нумерации; при этом номера скрыты как декоративные, а позиция передаётся структурой `<ol>`. Это соответствует D-6; при желании можно в будущем вернуть нативный `list-style: decimal`.
- `aria-hidden` на заглушке `.yk-media` в `hero.php:120` существовал до этой правки и не относится к D-6 — не трогался.
- Окончательная проверка на live-странице — после I-4 (переключение шаблона).

## 9. Вердикт

**ВЫПОЛНЕНО** в разрешённом объёме (D-6); все проверки зелёные. Остановка: I-1c и интеграция не выполнялись.

