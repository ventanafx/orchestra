# STAGE I-1a — JOBPOSTING JSON-LD DISABLE REPORT

**Дата:** 19.12.2026. **Решение:** D-2 (утверждено). **Режим:** IMPLEMENTATION строго в разрешённом объёме — изменён только `functions.php`; других правок PHP/CSS/JS/ACF/Rank Math/БД/настроек не выполнялось.

---

## 1. Исходное состояние (до правки)

- `functions.php`: **13 068 Б**, SHA-256 `6D0C71A730CDC5114721CE1EBA0DC4FF577A776323CB045BD5C8DC55AA2A66A4`, mtime 17.12.2026 23:15:48.
- Функция генерации — `function yk_output_job_posting_schema()` (**стр. 116–168**): guard `is_singular( 'yc_city' )`; `$affiliate_link = YK_AFFILIATE_LINK` (стр. 120); `baseSalary.value = 0` (стр. 157); `datePosted = date( 'c' )` / `validThrough = date( 'c', strtotime( '+30 days' ) )` (стр. 132–133); вывод `<script type="application/ld+json">` (стр. 166).
- Регистрация хука (**стр. 169**, единственная):
```php
add_action( 'wp_head', 'yk_output_job_posting_schema', 20 );
```
- **Других вызовов функции нет:** поиск по всем `*.php` темы — только `functions.php` L116 (объявление) и L169 (хук); в плагине `kurier-calculator` — 0 вхождений; `do_action`/фильтров с этим именем нет.

---

## 2. Точный diff (`functions.php`)

**Было (стр. 169):**
```php
add_action( 'wp_head', 'yk_output_job_posting_schema', 20 );
```

**Стало (стр. 169–175):**
```php
/*
 * Stage I-1a (decision D-2): automatic JobPosting JSON-LD output is intentionally disabled.
 * Reason: the markup carried YOUR_AFFILIATE_LINK, baseSalary.value = 0 and non-verified
 * dynamic dates. The generator function above is kept intact; publication may be revisited
 * only after a separate Schema compliance check.
 */
// add_action( 'wp_head', 'yk_output_job_posting_schema', 20 );
```

Проверка `Compare-Object` backup ↔ current: добавлено 7 строк (комментарий + закомментированный вызов), удалена 1 строка (старый `add_action`). **Иных изменений в файле нет.**

**Резервная копия:** `C:\Users\user\Local Sites\ya-kurier\_backup_stage_i1a_20261219\functions.php.bak` и `moskva_before.html` (вне `app/public`). Откат — восстановление одной строки `add_action(...)`.

---

## 3. Результаты проверок

| # | Проверка | Результат |
|---|---|---|
| 1 | `php -l functions.php` | **No syntax errors detected** (CLI PHP 8.2.29; сайт работает на PHP 8.5.12 — CLI-бинарник 8.5.12 в `...\php-8.5.12+0\bin\win32\php.exe` отсутствует, использован доступный CLI; корректность runtime подтверждена HTTP 200) |
| 2 | Diff относительно backup | Только отключение регистрации JobPosting-хука (см. §2) |
| 3 | Функция генерации сохранена | ✅ `function yk_output_job_posting_schema() {` — **стр. 116**, тело 116–168 не тронуто |
| 4 | Прочие хуки/функции | ✅ не изменились (diff пуст за пределами §2) |
| 5 | HTTP страницы Москвы | ✅ **200**, размер HTML 154 267 → 153 162 Б |
| 6 | HTML Москвы до/после | `application/ld+json`: 1 → **0**; `JobPosting`: 1 → **0**; `YOUR_AFFILIATE_LINK`: 1 → **0**; `"value":0`: 1 → **0** |
| 7 | Прочие метаданные | ✅ meta/link/title тегов 36 до = 36 после; `Compare-Object` → **идентичны**; `<title>` (Rank Math), `meta description`, `robots`, `canonical = https://ya-kurier.local/rabota-kurerom/moskva/`, `og:*`, `twitter:*` — на месте; H1 — 1 |

**Регрессия (HTTP):** `/` — 200, `/rabota-kurerom/` — 200, `/rabota-kurerom/kazan/` — 200, `/zarplata/` — 200; `JobPosting` — 0 на всех. JSON-LD Rank Math (граф `Person/WebSite`, `Organization/Person`) на главной (1) и архиве (1) — на месте, к отключённой функции не относится и не затронут. На Москве Rank Math graph не выводился и до правки — это факт, не следствие правки.

**Логи:** `logs/php/error.log` — новых записей после правки нет (последняя — 06:51:08 UTC / 09:51 местного, до изменения; только известные `PHP Startup: php_imagick.dll`). `wp-content/debug.log` отсутствует.

---

## 4. SHA-256 и размеры

| | Размер | SHA-256 |
|---|---|---|
| `functions.php` до | 13 068 Б | `6D0C71A730CDC5114721CE1EBA0DC4FF577A776323CB045BD5C8DC55AA2A66A4` |
| `functions.php` после | 13 402 Б (+334) | `60D09F8D6B501EB77AD4E951788C08EDEBC24210F8798493DF5FDE33819AC776` |

---

## 5. Изменённые файлы

- **`app/public/wp-content/themes/kadence-child/functions.php`** — единственный изменённый файл проекта.
- Вне webroot: `_backup_stage_i1a_20261219\functions.php.bak`, `moskva_before.html`; временные `%TEMP%\yk_i1a_*` (вне проекта).
- Не изменялись: `inc/*`, `template-parts/city/*`, `page-templates/*`, `single-yc_city.php`, `archive-yc_city.php`, CSS/JS, плагин `kurier-calculator`, Rank Math (настройки/опции), ACF, БД, настройки WordPress, title/description/canonical.

---

## 6. Замечания и ограничения

- Константа `YK_AFFILIATE_LINK` (стр. 42) и её использование внутри сохранённой функции (стр. 120) **оставлены без изменений** (функция сохраняется по требованию). В активном выводе константа больше не участвует: `inc/affiliate.php` её не использует (зафиксировано в комментарии L6), в плагине калькулятора — 0 вхождений. Поскольку функция снята с хука, `YOUR_AFFILIATE_LINK` исчез из HTML города.
- JobPosting JSON-LD больше не выводится нигде (иных хуков/вызовов нет). Альтернативная разметка не добавлялась.
- Визуальная часть страницы не затрагивалась (правка только в `<head>`).

## 7. Вердикт

**ВЫПОЛНЕНО** в разрешённом объёме, все проверки зелёные. Остановка: этапы I-1b, I-1c, I-2 и последующие не выполнялись.
