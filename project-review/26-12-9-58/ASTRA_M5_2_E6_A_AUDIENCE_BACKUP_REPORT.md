# ASTRA M5.2 — E6-A. РЕЗЕРВНАЯ КОПИЯ ПЕРЕД МИГРАЦИЕЙ AUDIENCE — ОТЧЁТ

- **Дата:** 2026-12-26 (каталог создан 09:31, снимок 09:44 локального / 06:44 UTC; ZIP — 09:5x)
- **Режим:** READ-ONLY по рабочей БД и файлам проекта; запись — только в каталог резервной копии, её ZIP и данный отчёт
- **Объект:** Element 128 (секция Audience), `inc/acf-schema.php`, поле `section_audience` + метаданные 20 городов, вложения 68–72, `audience.php`, `astra-city.css`, `assets.php`, скриншоты E6.0
- **Основание:** задание E6-A; `ASTRA_M5_2_E6_0_AUDIENCE_ARCHITECTURE_AUDIT.md`; `ASTRA_M5_2_CITY_COMPONENT_MAP_FINAL.md` §4.8; процедура-образец E5-D (`_backup_astra_m5_2_e5d_20261225_213239`)

---

## 1. Итоговый вердикт

**PASS** — резервная копия создана вне webroot и вне Git, состав полный, каталог и ZIP проверены, состояние проекта соответствует отчёту E6.0, **рабочая БД и файлы не изменялись**.

| Проверка | Результат |
|---|---|
| Каталог копии | `_backup_astra_m5_2_e6a_20261226_093103/` — 20 файлов + `SHA256SUMS.txt` |
| ZIP | `_backup_astra_m5_2_e6a_20261226_093103.zip` — 411 945 Б, `sha256 be8b5c72…ce98ef6a` |
| Суммы каталога | **20 / 20 OK** |
| Распаковка ZIP и сверка | **20 / 20 OK**, 21 файл (20 + `SHA256SUMS.txt`) |
| Состояние БД/файлов после копирования | без изменений (§7) |

---

## 2. Расположение и состав копии

**Каталог:** `C:\Users\user\Local Sites\ya-kurier\_backup_astra_m5_2_e6a_20261226_093103\` (вне `app/public`, Git в проекте нет).
**Архив:** `C:\Users\user\Local Sites\ya-kurier\_backup_astra_m5_2_e6a_20261226_093103.zip` (411 945 Б, `sha256 be8b5c72a449204366d4fd03ec6c99a8ab8f0a97ea61dbec84abf5b0ce98ef6a`).

| Файл | Байт | SHA-256 | Что внутри |
|---|---:|---|---|
| `element-128.json` | 243 731 | `66af01ce2499f50eb68b43d3b7b9f0daa7e7664c44e09ee92f3464898e852d65` | полный объект: все поля `wp_posts` (`columns`), 9 строк `wp_postmeta`, `terms`, `post_content_b64`, размер и SHA-256 |
| `element-128.post_content.html` | 99 224 | `dd4dec536ca38bc629ef5cae3c1da7ad544a06e04f28c95d0ed268e1cfb4f45e` | побайтовая копия `post_content` |
| `element-128-audience.html` | 4 766 | `d77845b83a6eb0cd14fd4b5568b093f105e4080934ec0cabd8445e5fe4a7996a` | текущая секция Audience (27 блоков) |
| `element-128-split.json` | 126 419 | `294d562530a340f0483c2d27fdc6d51f7e1ae8588c90a6acd8d1ec36297a28a1` | границы секции + SHA-256 и base64 префикса и суффикса (точечный откат) |
| `acf-schema.php` | 33 297 | `e7b38d95669b5b3c88c89a47361be502d6c692e09a067f94e68b66b537758930` | актуальная ACF-схема (34 поля) |
| `section-audience-field.json` | 1 299 | `8e3413c7faae1cadf3968083dfb2393fdc90ab400d098613ef56bbe57a39772f` | определение `field_yk_section_audience` + группа `group_yk_city_sections` |
| `yc-city-section-audience.json` | 6 729 | `0c2821bddf35e675ebe8c4915bc4c5d0296b94222592da71888fa6768eb220c2` | 20 городов: наличие меты, значение, `get_field`, PHP-статус секции; распределение значений |
| `yc-city-postmeta.json` | 55 368 | `67deb08fa3b7428305d72ccc26e20387911a4eaf700521a5e7466a8e1c7aea7f` | все **188** строк метаданных 20 опубликованных `yc_city` |
| `attachments-68-72.json` | 3 368 | `74aa9d908a601d6a74b94f690697cab3cf704e6aac9f2bbc5471a7e9ba93d551` | вложения 68–72: файл, размер, SHA-256, 600×600, alt, сценарий |
| `audience.php` | 8 292 | `d3fd32ac7d942a6966e54025e024d915e3efc968e06e2443087585d421bd796c` | текущая PHP-реализация Audience (19 городов) |
| `astra-city.css` | 28 021 | `8e9fe598c10e0c6b2ed3ceabaf690d352fe2108ee234f450506f893fc20b88b4` | стили города целиком |
| `audience-css-rules.css` | 2 760 | `2109895554f9ef278c800216b5424822c677d8d976efe7ebc925b82ff2aa21dd` | извлечённые 20 правил `.yk-astra-city-bento*` / `.yk-astra-city-audience*` (с `@media`-контекстом) |
| `assets.php` | 11 102 | `afd677d13e999f968b19af656a05290bbacffb70b5c7a432daefcbf945107ff7` | подключение стилей (включая `city-steps.css`) |
| `screenshots_e6_0/` (6 PNG) | 317 929 | см. `SHA256SUMS.txt` | скриншоты E6.0: Москва и Казань × 1440/768/390 |
| `RESTORE.md` | 6 467 | `1c5e36a6ba956eefff60e78cadda75dc9fd935c239fb7e5d992064019137f579` | инструкция восстановления |
| `SHA256SUMS.txt` | — | — | контрольные суммы 20 файлов |

Скриншоты: `audience_kazan_1440.png` (91 192), `audience_kazan_768.png` (68 751), `audience_kazan_390.png` (59 326), `audience_moscow_1440.png` (32 404), `audience_moscow_768.png` (33 294), `audience_moscow_390.png` (32 962) — байтово идентичны файлам E6.0.

---

## 3. Контрольные значения (актуальные SHA-256)

| Объект | Байт | SHA-256 |
|---|---:|---|
| Element 128 `post_content` | 99 224 | `dd4dec536ca38bc629ef5cae3c1da7ad544a06e04f28c95d0ed268e1cfb4f45e` |
| Секция Audience в Element 128 | 4 766 | `d77845b83a6eb0cd14fd4b5568b093f105e4080934ec0cabd8445e5fe4a7996a` |
| `inc/acf-schema.php` | 33 297 | `e7b38d95669b5b3c88c89a47361be502d6c692e09a067f94e68b66b537758930` |
| `inc/assets.php` | 11 102 | `afd677d13e999f968b19af656a05290bbacffb70b5c7a432daefcbf945107ff7` |
| `template-parts/city/audience.php` | 8 292 | `d3fd32ac7d942a6966e54025e024d915e3efc968e06e2443087585d421bd796c` |
| `assets/css/astra-city.css` | 28 021 | `8e9fe598c10e0c6b2ed3ceabaf690d352fe2108ee234f450506f893fc20b88b4` |
| Вложение 68 → 7.webp | 22 794 | `42275743bc7b574c72d2de03103ab389d8ea1d9ee7c3441c2f84b522c735c488` |
| Вложение 69 → 8.webp | 15 210 | `d930324e5aa642f3e5f4458cc5ec7fd6c63dfda0447d367ea26cc807829a5caa` |
| Вложение 70 → 9.webp | 22 170 | `9d40600591414a7bb3837a546bd9f4b593976a0a8665be77cb16d0b3d0d2d621` |
| Вложение 71 → 10.webp | 18 614 | `4da842973a9bb01ff8eb8287403ca3c8a703cefb08ddd5b43e6fc69aac5d6fdb` |
| Вложение 72 → 11.webp | 20 104 | `058fff51bf85e9b71da26444211a9a6a85cea5cd73c722aad91e1406dba608f3` |

Соответствие сценариям (по E6.0, подтверждено): 68 → «Ищете подработку во время учёбы?» (mint, wide), 69 → «Нужна подработка к основной работе?» (peach, wide), 70 → «Нет опыта в доставке?», 71 → «Есть автомобиль?», 72 → «Ищете основную занятость?». Все 600×600, `alt` пустой, файлы в `wp-content/uploads/2026/12/` (байтово идентичны файлам темы `assets/astra/img/7…11.webp`).

---

## 4. Проверка состояния (соответствие отчёту E6.0)

| Проверка | Ожидание (E6.0) | Факт | Итог |
|---|---|---|---|
| Element 128: статус / размер / SHA-256 | `publish`, 99 224 Б, `dd4dec53…` | `publish`, 99 224 Б, `dd4dec53…`, 264 блока, `post_modified_gmt 2026-12-25 19:01:38` | ✓ |
| Element 128 — условия применения | только Москва | `[{"rule":"singular|yc_city","select":"ids","ids":[13]}]` | ✓ |
| Метаданные Element 128 | 9 строк | 9 | ✓ |
| `section_audience` у Москвы (13) | `1` | `1` (`get_field` → `true`) | ✓ |
| `section_audience` у 19 остальных | мета отсутствует | мета отсутствует (19), распределение: `1` → 1, `(no meta)` → 19 | ✓ |
| `yc_city` (publish) | 20 | 20 | ✓ |
| Секция Audience в Element | 4 766 Б, `d77845b8…` | 4 766 Б, `d77845b8…`, 27 блоков | ✓ |
| Вложения 68–72 | существуют | существуют, 600×600, SHA-256 зафиксированы | ✓ |

**Отличий от отчёта E6.0 не обнаружено**; ничего не восстанавливалось и не исправлялось.

---

## 5. Проверка целостности копии

| Проверка | Результат |
|---|---|
| Каталог: файлов всего | 21 (20 файлов копии + `SHA256SUMS.txt`), 950 624 Б |
| Сверка `SHA256SUMS.txt` в каталоге | **20 / 20 OK**, расхождений/пропусков нет |
| ZIP: размер / SHA-256 | 411 945 Б / `be8b5c72a449204366d4fd03ec6c99a8ab8f0a97ea61dbec84abf5b0ce98ef6a` |
| Распаковка ZIP (во временный каталог) | успешно, **21 файл** (20 + `SHA256SUMS.txt`) |
| Сверка распакованных файлов с `SHA256SUMS.txt` | **20 / 20 OK**, `bad = 0` |
| `element-128.post_content.html` в копии ≡ живому `post_content` | YES (SHA-256 совпадает) |
| Копии `acf-schema.php` / `assets.php` / `audience.php` / `astra-city.css` ≡ живым файлам | YES (SHA-256 совпадают) |

---

## 6. Техническое замечание

При работе PHP CLI на этом сайте `wp-load.php` не подключается к БД с `DB_HOST = 'localhost'` (в `wp-config.php` порт не указан), а MySQL Local слушает `127.0.0.1:10054`. Для чтения через WordPress в скриптах копии использован приём `define('DB_HOST','localhost:10054')` до `wp-load.php` (файл `wp-config.php` не изменялся; PHP выводит предупреждение «Constant DB_HOST already defined», на результат не влияет). Прямые SQL-запросы выполнялись к `127.0.0.1:10054`. На рабочем сайте (nginx + PHP-FPM) ничего не менялось, сайт отвечает 200.

---

## 7. Подтверждение READ-ONLY

В рамках E6-A выполнялись только: чтение файлов, `SELECT`-запросы (и чтение через WordPress без записи), копирование файлов в каталог резервной копии, создание ZIP, запись отчёта. **Не выполнялось:** изменение значений ACF, backfill `section_audience`, изменение Element 128, изменение PHP/CSS/JS, изменение медиатеки, удаление/создание записей, открытие Gutenberg, изменение старых реализаций, восстановление/удаление автосохранений.

Контроль после завершения: Element 128 — `dd4dec53…` (99 224 Б, `publish`, 264 блока); секция Audience — `d77845b8…`; `acf-schema.php` — `e7b38d95…`; `assets.php` — `afd677d1…`; `audience.php` — `d3fd32ac…`; `astra-city.css` — `8e9fe598…`; `section_audience`: `1` только у Москвы, у 19 городов меты нет; `yc_city` — 20; вложения 68–72 — без изменений (SHA-256 совпадают).

**Создано в проекте:** `_backup_astra_m5_2_e6a_20261226_093103/`, `_backup_astra_m5_2_e6a_20261226_093103.zip`, `Референс/ASTRA_M5_2_E6_A_AUDIENCE_BACKUP_REPORT.md`.

**E6-B не начат.**

