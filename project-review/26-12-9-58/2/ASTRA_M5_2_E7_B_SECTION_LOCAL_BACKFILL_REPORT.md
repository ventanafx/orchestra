# ASTRA M5.2 — E7-B. `section_local`: DEFAULT И BACKFILL — ОТЧЁТ

- **Дата:** 2026-12-26 (локальное 16:39–17:5x; UTC 13:39–14:5x)
- **Объект:** поле `field_yk_section_local` / метаданные `section_local` + `_section_local` у 20 опубликованных `yc_city`
- **Основание:** задание E7-B; `ASTRA_M5_2_E7_0_LOCAL_ARCHITECTURE_AUDIT.md` (§6, §16); `ASTRA_M5_2_E7_A_LOCAL_BACKUP_REPORT.md`; резерв `_backup_astra_m5_2_e7a_20261226_133104`; `inc/acf-schema.php`; образец — `ASTRA_M5_2_E6_B_SECTION_AUDIENCE_BACKFILL_REPORT.md`

---

## 1. Итоговый вердикт

**PASS** — `default_value = 1` у поля `section_local` уже был установлен (схема не менялась); новые записи `yc_city` при обычном сохранении в редакторе получают `section_local = 1` (подтверждено на временной записи: чекбокс включён до сохранения, после «Сохранить черновик» в БД появились `section_local = 1` и `_section_local = field_yk_section_local`); 19 городов получили `section_local = 1` (Москва не менялась); Conditional Display у всех 20 городов показывает секцию при `1` и скрывает при `0`/отсутствии (0 байт, без пустой оболочки); старая PHP-секция Local у 19 городов по-прежнему не выводится. Element 128, ACF-схема, `local.php`, PHP/CSS/JS, медиатека и прочие ACF-поля не изменялись.

---

## 2. Исходное состояние 20 городов (предпроверка до изменений)

| Проверка | Ожидание (E7-A / E7.0) | Факт | Итог |
|---|---|---|---|
| `yc_city` всего / `publish` | 20 / 20 | 20 / 20 | ✓ |
| `section_local = 1` | только Москва (ID 13) | 13 → `'1'`; распределение `YES:'1'` → 1, `NO:NULL` → 19 | ✓ |
| `section_local` у остальных 19 | меты нет | мета отсутствует (19) | ✓ |
| Москва: `_section_local` | `field_yk_section_local` | `field_yk_section_local` | ✓ |
| `section_local` / `_section_local` у 19 | нет | нет | ✓ |
| `city_local_requirements` | заполнен только у Москвы (6 658 Б) | `{13: 6658}`, у 19 — 0 | ✓ |
| 4 textarea (`city_features`, `popular_areas`, `transport_features`, `local_examples`) | пусты у всех 20 | непустых ячеек — 0 | ✓ |
| Метаданных 20 городов | 226 | 226 | ✓ |
| Условия Element 128 | `ids:[13]` | `[{"rule":"singular|yc_city","select":"ids","ids":[13]}]` | ✓ |
| Element 128 `post_content` | 112 341 Б, `38974386…` | 112 341 Б, `38974386316026643c43ff5eb2cbc60b06c1ed852e9576daf360a0d5db8ce529`, 9 мета-строк | ✓ |
| Сверка с резервом E7-A (`element-128.json`) | совпадение | `sha_match = YES` | ✓ |
| Следы прежних тестовых записей (`e6a/e6b/e7b-test-*`) | нет | 0 | ✓ |

**Отличий от резерва E7-A не обнаружено** → изменения разрешены; ничего не восстанавливалось.

---

## 3. `default_value`: текущее и итоговое значение

**Файл `inc/acf-schema.php` не изменялся** — поле уже сконфигурировано правильно (строки 205–216):

```php
'key'           => 'field_yk_section_local',
'label'         => 'Показывать местную информацию',
'name'          => 'section_local',
'type'          => 'true_false',
'instructions'  => 'Показывать секцию локальных особенностей города (если заполнены поля группы «Локальная информация»).',
'required'      => 0,
'default_value' => 1,
'ui'            => 1,
'ui_on_text'    => 'Да',
'ui_off_text'   => 'Нет',
```

| Параметр | Текущее значение | Итоговое значение | Изменение |
|---|---|---|---|
| `default_value` (файл `acf-schema.php:212`) | `1` | `1` | не требовалось |
| `default_value` (`acf_get_field('field_yk_section_local')`) | `1` | `1` | не требовалось |
| `sha256` `inc/acf-schema.php` | `e7b38d95…537758930` | `e7b38d95…537758930` | без изменений |

Новые ACF-поля и группы не создавались. Примечание: `default_value` в ACF влияет на UI новой записи и на сохранение из редактора; при **отсутствии** метаданных `get_field()` возвращает `null` (поэтому и нужен backfill — см. §6, §7).


---

## 4. Изолированный тест новой записи

Методика (как в E6-B): временная запись `yc_city` с пустым содержимым → открытие штатного редактора под администратором (Chrome + Playwright, headless) → проверка состояния переключателя **до** сохранения → сохранение стандартной кнопкой WordPress **без касания переключателя** → проверка БД → серверный тест Conditionals → удаление записи навсегда.

Использованы временные записи **ID 210** (первый проход; подтвердил сохранение) и **ID 211** (чистый тест «до сохранения»). Обе — `draft`, `post_name e7b-test-city*`, без метаданных ACF (`meta_exists = NO`, `get_field = null`).

| # | Проверка | Результат |
|---|---|---|
| 1 | Переключатель отображается включённым при создании | `checkbox checked = true`, `attr checked="checked"`, hidden-input = `0`; поле `#acf-field_yk_section_local`, label «Показывать местную информацию», метабокс «Город: Переключатели секций»; скриншот `_screenshots_astra_m5_2_e7b_20261226/editor_new_city_section_local_default.png` |
| 1a | Остальные переключатели новой записи | по умолчанию `1`: `section_calculator`, `section_formats`, `section_how_work`, `section_conditions`, `section_steps`, `section_audience`, `section_local`, `section_faq`, `section_final_cta` |
| 2 | Сохранение стандартной кнопкой WordPress | кнопка «Сохранить черновик»; запросы `POST /wp-json/wp/v2/yc_city/211?_locale=user` (200) и `POST /wp-admin/post.php?post=211&action=edit&meta-box-loader=1…` (302) → ACF-метабоксы сохранились; переключатель не трогался |
| 3 | В `wp_postmeta` появилось `section_local = 1` | **да**: `section_local = '1'` |
| 4 | Служебная ссылка `_section_local` | **да**: `_section_local = field_yk_section_local` |
| 5 | `get_field('section_local', 211)` | **`true`** |
| 6 | Conditional Display `is_true` | на **черновике** — hidden (Pro разрешает ACF-поля только публично доступным записям, `is_post_publicly_viewable`); после перевода в `publish` — **VISIBLE** (1 164 Б, маркер внутри) |
| 7 | Conditional Display `is_false` | **hidden**, 0 байт (пустой оболочки нет) |
| 8 | Значение `0` | `update_field('section_local', 0, 211)`: `get_field = false`, `is_true` → **hidden (0 Б)**, `is_false` → VISIBLE (1 172 Б), PHP-переключатель → **OFF** |
| 9 | Состояние «меты нет» | до backfill на Казани (19): `get_field = null`, `is_true` → **hidden (0 Б)**, `is_false` → VISIBLE — подтверждает необходимость backfill для остальных 19 |

**Удаление временных объектов.** `wp_delete_post(210, true)` и `wp_delete_post(211, true)`:

| Проверка остатков | 210 | 211 |
|---|---:|---:|
| записей (`ID` или `post_parent`) | 0 | 0 |
| `wp_postmeta` по `post_id` | 0 | 0 |
| `wp_term_relationships` | 0 | 0 |
| ревизий/автосохранений до удаления | 0 | 0 |

После удаления: `yc_city` — 20 (20 `publish`), метаданных 20 городов — 226 (как до теста), совпадений `post_name LIKE 'e7b-test%'`/`'e6b-test%'` — 0; каталог `https://ya-kurier.local/rabota-kurerom/` — HTTP 200, упоминаний `e7b-test` — **0**.

**Служебная сессия.** Для браузерного теста создавалась временная админ-сессия штатным `WP_Session_Tokens::create()` (прежние cookies истекли). После теста: сессия уничтожена, `usermeta session_tokens` возвращён к исходному состоянию — 4 сессии (как до E7-B); временные файлы с cookie удалены.


---

## 5. Результаты backfill

- Резерв E7-B снят **до** любых изменений (§11).
- **Москва (ID 13)** — не изменялась: `section_local = '1'`, `_section_local = field_yk_section_local` (как было).
- Для остальных **19 опубликованных** городов выполнен `update_field( 'section_local', 1, $id )` — штатная ACF-запись: значение + служебная ссылка на ключ поля (по одному вызову на город).
- `post_modified` / `post_modified_gmt` городов **не изменились** (проверено по каждому из 20: `changed_modified = []`, `modified_unchanged = YES`).
- Прочие поля и метаданные не затрагивались (диф — §10).

---

## 6. Состояние всех 20 городов после backfill

| ID | Город (slug) | `section_local` meta | Значение | `_section_local` | `get_field` | `is_true` | `is_false` | PHP-переключатель | PHP-секция (факт) |
|---|---|---|---|---|---|---|---|---|---|
| 13 | moskva | YES | 1 | ✓ | true | VISIBLE | hidden | ON | ON (есть данные) |
| 14 | sankt-peterburg | YES | 1 | ✓ | true | VISIBLE | hidden | ON | OFF (нет данных) |
| 15 | krasnodar | YES | 1 | ✓ | true | VISIBLE | hidden | ON | OFF (нет данных) |
| 16 | ekaterinburg | YES | 1 | ✓ | true | VISIBLE | hidden | ON | OFF (нет данных) |
| 17 | novosibirsk | YES | 1 | ✓ | true | VISIBLE | hidden | ON | OFF (нет данных) |
| 18 | nizhniy-novgorod | YES | 1 | ✓ | true | VISIBLE | hidden | ON | OFF (нет данных) |
| 19 | kazan | YES | 1 | ✓ | true | VISIBLE | hidden | ON | OFF (нет данных) |
| 20 | samara | YES | 1 | ✓ | true | VISIBLE | hidden | ON | OFF (нет данных) |
| 21 | chelyabinsk | YES | 1 | ✓ | true | VISIBLE | hidden | ON | OFF (нет данных) |
| 22 | rostov-na-donu | YES | 1 | ✓ | true | VISIBLE | hidden | ON | OFF (нет данных) |
| 23 | ufa | YES | 1 | ✓ | true | VISIBLE | hidden | ON | OFF (нет данных) |
| 24 | voronezh | YES | 1 | ✓ | true | VISIBLE | hidden | ON | OFF (нет данных) |
| 25 | volgograd | YES | 1 | ✓ | true | VISIBLE | hidden | ON | OFF (нет данных) |
| 26 | perm | YES | 1 | ✓ | true | VISIBLE | hidden | ON | OFF (нет данных) |
| 27 | krasnoyarsk | YES | 1 | ✓ | true | VISIBLE | hidden | ON | OFF (нет данных) |
| 28 | vladivostok | YES | 1 | ✓ | true | VISIBLE | hidden | ON | OFF (нет данных) |
| 29 | khabarovsk | YES | 1 | ✓ | true | VISIBLE | hidden | ON | OFF (нет данных) |
| 30 | tyumen | YES | 1 | ✓ | true | VISIBLE | hidden | ON | OFF (нет данных) |
| 31 | saratov | YES | 1 | ✓ | true | VISIBLE | hidden | ON | OFF (нет данных) |
| 32 | tolyatti | YES | 1 | ✓ | true | VISIBLE | hidden | ON | OFF (нет данных) |

Итог: **20 / 20** — метаданные существуют, значение `1`, `_section_local = field_yk_section_local`, `get_field` → `true`. Распределение: `1` → **20** (было `1` → 1, «меты нет» → 19).

> «PHP-секция (факт)» — `yk_city_section_is_enabled( 'local', $id )` = переключатель **И** наличие данных (`yk_city_has_local_data()`); у 19 городов данных Local нет (`has_data = NO`), поэтому секция не выводится, хотя переключатель включён. Это ожидаемое поведение E7-B.


---

## 7. Результаты Conditional Display (серверный тест, все 20 городов)

Изолированный тест `do_blocks()` в CLI (анонимный контекст, без записи в БД): тестовый блок `kadence/rowlayout` с условием `acf_meta|section_local` (`post|post_custom_field`) и маркером внутри; контекст записи задавался через `$GLOBALS['post']` + `setup_postdata()`.

| Условие | Результат |
|---|---|
| `compare: is_true` | **VISIBLE — 20 / 20** (по 1 157 Б, маркер внутри) |
| `compare: is_false` | **hidden — 20 / 20** (0 Б; пустой оболочки Row Layout в выводе нет) |
| `section_local = 0` (временная запись 211) | `is_true` → hidden (0 Б), `is_false` → VISIBLE (1 172 Б) |
| меты нет (Казань 19 до backfill) | `is_true` → hidden (0 Б), `is_false` → VISIBLE (1 165 Б) |
| черновик (до публикации) | `is_true` → hidden (ACF-поля Pro читает только у публично доступных записей) |

Element 128 **не изменялся** (условия — `ids:[13]`); проверка остальных 19 выполнена в CLI-контексте записи, без расширения применения Element.

---

## 8. Проверка старой PHP-секции Local

| Проверка | Результат |
|---|---|
| `local.php` | не изменялся (`sha256 e3f5e0541c025234c3aa45b8d75aff82f1672402be8a6ac5944b55bc549e82dd`, 5 788 Б) |
| `yk_city_section_toggle_is_on('section_local', $id)` | **ON — 20 / 20** |
| `yk_city_has_local_data($id)` | YES только у Москвы (13); у 19 — NO |
| `yk_city_section_is_enabled('local', $id)` | ON только у Москвы (13) |
| Фронт: HTTP-коды 20 городов | **200 — 20 / 20** |
| `.yk-astra-city-local` (PHP-партиал) в HTML | **0** у всех 20 городов |
| `.yk-city-local` (Element) в HTML | **2** вхождения только у Москвы (13); у 19 — **0** |

Вывод: у 19 городов без Local-контента старая PHP-секция **по-прежнему не выводится** (пустой раздел не появляется, несмотря на включённый переключатель); Москва не изменилась.

---

## 9. Требования для будущего импорта

**Существующий механизм:** в теме есть `wp-content/themes/kadence-child/tools/setup-content.php` — одноразовый скрипт первичного наполнения (запуск вручную: `wp eval-file wp-content/themes/kadence-child/tools/setup-content.php`). Он **не изменялся**.

Что он делает (зафиксировано):

- массив из 20 городов → `get_page_by_path( $slug, OBJECT, 'yc_city' )`; если записи нет — `wp_insert_post( post_type: yc_city, post_status: publish, post_content: '' )`;
- затем `update_post_meta()`: `yk_city_salary`, `yk_city_stable_rate`, `yk_city_subtitle`, `_wp_page_template = page-city.php`, и `wp_set_object_terms( $id, $region, 'yc_region', false )`;
- **ACF-поля (в т.ч. `section_local`) не пишутся:** ни `update_field()`, ни `update_post_meta('section_local')` — у созданного таким образом города метаданных `section_local` не будет, `get_field()` вернёт `null`, и условие `is_true` в Element 128 такой город **скроет**;
- скрипт идемпотентен по существующим городам (находит по slug и только обновляет свои мета-поля).

**Правило для будущего импорта (обязательное; импортёр в E7-B не создавался и не менялся):**

> При создании/обновлении записи `yc_city` из внешнего источника (CSV/таблица/скрипт) записывать `section_local = 1` и `_section_local = field_yk_section_local`, **если в источнике явно не указано `0`**.
> При программном создании (`wp_insert_post`, WP-CLI, REST без ACF-метабоксов) — явно вызывать `update_field( 'section_local', 1, $id )` (или писать обе строки метаданных).
> При ручном создании города в редакторе значение `1` проставляется автоматически (`default_value = 1`).

То же правило действует для `section_audience` (зафиксировано в E6-B) — унифицировать при появлении импортёра.


---

## 10. Изменённые файлы и метаданные

| Объект | Изменение |
|---|---|
| `wp_postmeta`: 19 городов (ID 14–32, кроме 13) | **+38 строк**: по 2 на город — `section_local = '1'` и `_section_local = 'field_yk_section_local'` (meta_id **794…831**) |
| Всего метаданных 20 городов | 226 → **264** строки; изменённых существующих — **0**, удалённых — **0** (диф по резерву E7-B) |
| Москва (13) | метаданные не менялись (`section_local = '1'`, `_section_local = field_yk_section_local`) |
| `wp_posts` (города) | не изменялись: `post_modified` / `post_modified_gmt` — без изменений у всех 20 |
| `wp_posts` ID 210, 211 (временные записи E7-B) | созданы (draft), 211 сохранена из редактора и переведена в `publish` для теста условия, **обе удалены навсегда**; остатков нет (posts/meta/terms — 0) |
| `wp_posts` ID 128 (Element 128) | **не изменялся** |
| `inc/acf-schema.php` | **не изменялся** (`default_value = 1` уже был установлен) |
| PHP / CSS / JS темы (13 файлов из резерва E7-A) | не изменялись — SHA-256 совпали (0 изменённых) |
| `template-parts/city/local.php` | не изменялся |
| Маршрутизация (`m51-moscow-routing.php`), нормализатор | не изменялись |
| Медиатека (74/75/80/81 и др.) | не изменялась |
| Прочие переключатели (`section_audience`, `section_steps`, `section_calculator`, `section_formats`, `section_how_work`, `section_conditions`, `section_faq`, `section_final_cta`) | не изменялись — по каждому городу `unchanged = YES` |
| Пять контентных полей Local | не изменялись (`city_local_requirements` — 6 658 Б только у Москвы; 4 textarea пусты у всех 20) |
| Существующие ревизии/автосохранения | не удалялись |
| `usermeta session_tokens` (пользователь 1) | временно создавалась одна сессия для браузерного теста, затем уничтожена; состояние восстановлено — **4** сессии (как до E7-B) |

---

## 11. Резервная копия E7-B и контрольные суммы

**Каталог:** `C:\Users\user\Local Sites\ya-kurier\_backup_astra_m5_2_e7b_20261226_163933\` (вне webroot и Git; резерв **E7-A** не перезаписывался).
**ZIP:** `_backup_astra_m5_2_e7b_20261226_163933.zip` — **16 311 Б**, `sha256 33bb64875285257c60ff3b7317b1b61177022129b931de8081c8ba42181bd791`.

| Файл | Байт | SHA-256 |
|---|---:|---|
| `acf-schema.php` | 33 297 | `e7b38d95669b5b3c88c89a47361be502d6c692e09a067f94e68b66b537758930` |
| `section-local-field.json` | 3 457 | `b5bd4d231d776b01b0ca31e0d369190ed6abf4886ad275be2d73dcaf11705c6e` |
| `yc-city-section-local-before.json` | 8 158 | `e0f4c6fb7a22c0af45ee779ae607678997d9e12cb474a39d0e6ac33674613a29` |
| `yc-city-postmeta-before.json` (226 строк) | 63 234 | `e03909288864af1308506f23fe7469f0d7f72f734db7a88c295e94a9443e0ab7` |
| `RESTORE.md` | 4 024 | `3b95e106bd66354d907f37dd1766cd2014a36beb700fc768f837167f31ad7af8` |
| `SHA256SUMS.txt` | 449 | `8e5ca1f86b4b0865a54f59207848444cb601a800f756e35062bcae9b7a9b0a26` |

Проверка: каталог — **5 / 5 сумм OK**; ZIP распакован (6 файлов: 5 + `SHA256SUMS.txt`) — **5 / 5 OK**, `bad = 0`.
`RESTORE.md` содержит откат: удалить `section_local` и `_section_local` у 19 городов (ID 14–32) — либо восстановить все 226 строк из `yc-city-postmeta-before.json`.


---

## 12. Подтверждение неизменности Element 128 и других ACF-полей

| Объект | Значение после E7-B | Статус |
|---|---|---|
| Element 128 `post_content` | 112 341 Б, `sha256 38974386316026643c43ff5eb2cbc60b06c1ed852e9576daf360a0d5db8ce529` | **без изменений** (совпадает с резервом E7-A) |
| Element 128 `post_status` / `post_modified_gmt` | `publish` / `2026-12-26 08:10:33` | без изменений |
| Element 128 метаданные | 9 строк; `_kad_element_show_conditionals = [{"rule":"singular|yc_city","select":"ids","ids":[13]}]` | без изменений |
| Gutenberg (Element 128) | не открывался | — |
| `inc/acf-schema.php` | 33 297 Б, `sha256 e7b38d95669b5b3c88c89a47361be502d6c692e09a067f94e68b66b537758930` | без изменений; новые поля/группы не создавались |
| ACF-поля 20 городов (кроме `section_local`) | диф по резерву: изменённых **0**, удалённых **0** | без изменений |
| Пять контентных полей Local | `city_local_requirements` — 6 658 Б у Москвы, 0 у 19; 4 textarea — 0 у всех | без изменений |
| `local.php`, PHP/CSS/JS, маршрутизация, нормализатор | 13 файлов темы — SHA-256 совпали с E7-A | без изменений |
| Медиатека | вложения не затрагивались | без изменений |
| `logs/php/error.log` | только CLI-предупреждения (`php_imagick.dll`, `DB_HOST already defined` от `define()` до `wp-load.php`); веб-ошибок нет | — |

---

## 13. Артефакты проверки и заключение

**Артефакты** (вне webroot): `_tmp_e7b\precheck.php|json`, `dump_backup.php`, `temp_post.php`, `editor_test.js|json`, `domprobe.js|json`, `cond_test.php|json`, `cond_zero.php`, `set_temp_value.php`, `backfill.php|json`, `postcheck.php|json`, `toggle_check.php|json`, `session.php`; скриншоты — `_screenshots_astra_m5_2_e7b_20261226/editor_new_city_section_local_default.png` (32 536 Б), `editor_new_city_after_save.png` (34 102 Б).

**Заключение: PASS.**

- `default_value = 1` подтверждён (схема не менялась); новая запись получает `section_local = 1` при обычном сохранении в редакторе (переключатель виден включённым до сохранения, в БД появились обе строки метаданных).
- Backfill: 19 городов → `section_local = 1` + `_section_local = field_yk_section_local`; Москва не менялась; `post_modified` не изменился; прочие метаданные не тронуты (+38 строк, 0 изменённых, 0 удалённых).
- Все 20 городов: метаданные есть, значение `1`, `get_field` → `true`, `is_true` → показ, `is_false` → скрытие (0 Б). Значение `0` и отсутствие меты → скрытие.
- Старая PHP-секция у 19 городов не выводится (переключатель ON, но `has_data = NO`); Element 128 не расширялся; `local.php` и `acf-schema.php` не изменялись.
- Резерв E7-B снят до изменений, проверен (5/5 + ZIP 5/5); резерв E7-A не перезаписывался.

Примечания и ограничения:

1. При **программном** создании города метаданные `section_local` не пишутся — будущий импортёр обязан задавать `section_local = 1` (правило — §9). Существующий `tools/setup-content.php` этого не делает и в E7-B не менялся.
2. Conditional Display в Pro разрешает ACF-поля только **публично доступным** записям (`is_post_publicly_viewable`): у черновиков условие считается пустым. На рабочие города (все `publish`) не влияет.
3. До E7-C секция Local в Element 128 всё ещё выводит только `city_local_requirements` (текущая компоновка Element не менялась — это предмет E7-C).

**E7-B завершён. E7-C не начинался.**

