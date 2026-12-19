# STAGE I-5 — CSS VERSION BUMP — REPORT (вариант A выполнен)

**Дата:** 19.12.2026. **Статус:** ВЫПОЛНЕНО по согласованному **варианту A**. Изменены 2 файла: `inc/assets.php` и `style.css` дочерней темы. `main.css`, `conversion.css`, JS, плагин CTC, шаблоны, БД/ACF/настройки — не менялись. Предыдущая READ-ONLY версия отчёта (BLOCKED) сохранена: `_backup_stage_i5_20261219\STAGE_I-5_READONLY_BLOCKED.md`.

---

## 1. Итог READ-ONLY аудита (до правок)

- Версия `yk-main-css` задаётся **напрямую в `wp_enqueue_style()`** — `inc/assets.php:26–31`, аргумент **`'0.1.0'`** (стр. 30); `functions.php:33` только подключает модуль. Констант/фильтров в теме нет.
- Активный плагин **Child Theme Configurator 2.6.7** (`child-theme-configurator.php:46–53`, хук `style_loader_src` → `chld_thm_cfg_version`) перезаписывает `ver=` **всех** стилей дочерней темы на `wp_get_theme()->Version`. Поэтому в HTML `main.css` имел `?ver=1.6.0.1794324819` (не `0.1.0`), и правка аргумента сама по себе URL бы не изменила → согласован вариант A (правка `inc/assets.php` + `Version` темы).
- Рядом: `yk-main-js` `'0.1.0'` (стр. 46), `yk-conversion-css` `'1.0.0'`, `yk-calculator-js` `'1.0.0'` — не трогались.

## 2. Схема версии темы (сохранена)

- CTC формирует `Version` как `{база}.{time()}` — `includes/classes/CSS.php:459`: `'Version' => $this->get_prop( 'version' ) . '.' . time()`; `Updated` — `current_time('mysql')` (стр. 460).
- CTC «отрезает» авто-суффикс при чтении: `Admin.php:154` — `preg_replace( "/\.\d{6}\d+$/", '', $version )` → база `1.6.0`.
- Было: `1.6.0.1794324819` = база `1.6.0` + unix `1794324819` (2026-11-10 15:33:39 UTC = 18:33:39 local = строка `Updated`).
- Стало: **`1.6.0.1797702949`** = база `1.6.0` + текущий unix (2026-12-19 17:55:49 UTC = 20:55:49 local). Произвольного значения нет, формат идентичен.
- Строка `Updated:` не менялась (в разрешение входила только `Version`; при следующем сохранении CTC обновит её сама).

## 3. Точные diff

`inc/assets.php` (только `yk-main-css`):
```diff
         array( 'yk-conversion-css' ),
-        '0.1.0'
+        '0.1.1'
     );
```
`style.css` (только строка версии):
```diff
-Version: 1.6.0.1794324819
+Version: 1.6.0.1797702949
```
`Compare-Object` с бэкапами: изменено ровно по 1 строке в каждом файле. `yk-main-js` остался `'0.1.0'`.

---

## 4. Результаты проверок

| # | Проверка | Результат |
|---|---|---|
| 1 | `php -l inc/assets.php` (PHP 8.5.12) | ✅ No syntax errors |
| 2 | `yk-main-css` в HTML | ✅ ровно **1** раз на каждой странице |
| 3 | HTML главной, Москвы, Казани (+ архива, zarplata, dokumenty, transport, kak-ustroit-sya) | ✅ все **HTTP 200**; старый `ver=1.6.0.1794324819` — **0**; новый — 3 (style.css, conversion.css, main.css) |
| 4 | URL `main.css` содержит новую версию | ✅ `…/assets/css/main.css?ver=1.6.0.1797702949` |
| 5 | HTTP по новому URL CSS | ✅ main.css **200**, 49 577 Б, SHA `90B2B34A…`; conversion.css **200**, 9 379 Б, SHA `B8BBEB8B…`; style.css **200**, 1 069 Б, SHA `F34F97CB…` |
| 6 | Содержимое CSS не изменилось | ✅ `main.css` SHA = `90B2B34A80130DD0…71DB9` (идентично I-4); `conversion.css` SHA = `B8BBEB8B953E2ACD…4B966B` (идентично до этапа); в `style.css` изменена только строка `Version` (CSS-правил нет) |
| 7 | Остальные CSS/JS | ✅ `calculator.js?ver=1.0.0`, `main.js?ver=0.1.0` — без изменений (файлы: 2 557 Б / `8A4A70AC…`, 206 Б / `E6479774…`); родительские Kadence-стили не затронуты |
| 8 | PHP error log | ✅ новых записей нет (mtime 19:49:18; последние — CLI-артефакты I-3) |
| 9 | Визуально/функционально страницы | ✅ HTML всех 8 страниц **идентичен «до»** после нормализации `ver` (меняется только query-параметр стилей) — разметка, контент, скрипты не затронуты |

**URL стилей до → после (все страницы):**

| Asset | До | После |
|---|---|---|
| `style.css` | `?ver=1.6.0.1794324819` | `?ver=1.6.0.1797702949` |
| `conversion.css` | `?ver=1.6.0.1794324819` | `?ver=1.6.0.1797702949` |
| `main.css` | `?ver=1.6.0.1794324819` | `?ver=1.6.0.1797702949` |
| `calculator.js` | `?ver=1.0.0` | `?ver=1.0.0` (без изменений) |
| `main.js` | `?ver=0.1.0` | `?ver=0.1.0` (без изменений) |

## 5. Влияние на остальные CSS (зафиксировано)

- Обновление `Version` темы меняет query `ver` **у всех стилей дочерней темы** (`style.css`, `conversion.css`, `main.css`) — штатное поведение фильтра CTC; иного способа повлиять на `ver` без отключения фильтра нет.
- Содержимое `conversion.css` не изменилось (SHA совпадает) — меняется только URL-параметр, визуального эффекта нет.
- Стили родительской темы Kadence, плагинные CSS и все JS версии не меняют.

## 6. SHA-256 изменённых файлов

| Файл | До | После |
|---|---|---|
| `inc/assets.php` | 1 359 Б / `9EFB3FD95E96CC58B9908EDA1019AE351E3EE6444B525D1272DA5002A78F2C71` | 1 359 Б / `A1E22A05E6567573550C5E33C1CCE2B7BC724B5441C4F30FD1056AC8236E692F` |
| `style.css` | 1 069 Б / `A5822FAC6DCBB73ABD3F22CB2D7286EE8F3565D3D6CCE2EC750DCA786606AFFA` | 1 069 Б / `F34F97CB6713589D1D19E2BBF76B02526E009DFB5E714F663F37867FA63DCE9B` |

Не менялся: `assets/css/main.css` — 49 577 Б / `90B2B34A80130DD08D4170487979A6DF23620FFCF55E5AD00BF53D5578571DB9`.

## 7. Изменённые файлы

- `app/public/wp-content/themes/kadence-child/inc/assets.php` — версия `yk-main-css`: `0.1.0` → `0.1.1`.
- `app/public/wp-content/themes/kadence-child/style.css` — `Version: 1.6.0.1794324819` → `1.6.0.1797702949`.
- Обновлён этот отчёт; бэкапы: `_backup_stage_i5_20261219\` (`assets.php.bak`, `style.css.bak`, `STAGE_I-5_READONLY_BLOCKED.md`); временные `%TEMP%\yk_i5a_*` — вне проекта.
- **Не изменялись:** `main.css`, `conversion.css`, `style.css` (CSS-правила), JS-файлы, `functions.php`, `inc/*` (кроме `assets.php`), `inc/sections.php`, шаблоны и partials, плагины (включая `child-theme-configurator` и `kurier-calculator`), ACF, Rank Math, БД, настройки WordPress. Фильтр CTC не отключался.

## 8. Вердикт

**ВЫПОЛНЕНО (вариант A).** Версия `yk-main-css` обновлена на `0.1.1`; версия темы обновлена по штатной схеме CTC (`1.6.0.{unix}`), поэтому все стили дочерней темы получили новый URL `?ver=1.6.0.1797702949` — кэш-бастинг работает. Содержимое CSS/JS и разметка страниц не изменились, сайт визуально и функционально не затронут. Остановка: следующий этап не начинался.

