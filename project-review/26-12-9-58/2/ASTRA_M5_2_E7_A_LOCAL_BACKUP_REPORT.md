# ASTRA M5.2 — E7-A. РЕЗЕРВНАЯ КОПИЯ ПЕРЕД МИГРАЦИЕЙ LOCAL — ОТЧЁТ

- **Дата:** 2026-12-26 (E7-A; каталог начат прерванным проходом в 13:31 локального времени, содержимое перегенерировано и сверено в 12:20–12:43 UTC = 15:20–15:43 локального)
- **Режим:** строго **READ-ONLY** по проекту (только `SELECT` и чтение файлов). Запись — исключительно в каталог резерва, ZIP и данный отчёт
- **Объект:** Element 128, ACF-поля Local, метаданные 20 городов `yc_city`, вложения 74/75/80/81, файлы реализации секции Local, скриншоты E7.0
- **Источники:** `ASTRA_M5_2_E7_0_LOCAL_ARCHITECTURE_AUDIT.md`; `ASTRA_M5_2_E6_C_AUDIENCE_IMPLEMENTATION_REPORT.md`; `ASTRA_M5_2_E5_E_FULL_PAGE_QA_REPORT.md`; резервы E6-A/E6-B/E6-C; живая БД (MySQL 8.4.0, WordPress 7.2, тема `kadence-child`)
- **Инструменты:** PHP CLI 8.5.12 с конфигом Local (`-c <Local run conf php>`), `define('DB_HOST','localhost:10054')` до `wp-load.php`; `curl.exe` для анонимного GET фронта; PowerShell для ZIP/контрольных сумм
- **Артефакты-скрипты (следы проверки):** `_tmp_e7a\probe.php`, `dump1.php`, `dump2.php`, `dump3.php`, `extract.php`, `checks.php`, `verify_live.php`, `state.php`, `verify-live.json`, `state.json`

---

## 0. Итоговый вердикт

| Проверка | Результат |
|---|---|
| Каталог копии | `_backup_astra_m5_2_e7a_20261226_133104\` — **35 файлов**, 2 085 060 Б |
| ZIP | `_backup_astra_m5_2_e7a_20261226_133104.zip` — **763 529 Б**, `sha256 a5d86afd…8f5889ae71752` |
| Контрольные суммы каталога | **34 / 34 OK** (расхождений и пропусков нет) |
| Распаковка ZIP + сверка | успешно, **35 файлов**; суммы распакованного — **34 / 34 OK**; ZIP ≡ каталог — **35 / 35 идентичны** |
| Сверка копии с живой БД | **82 сравнения, 0 расхождений — `COPY == LIVE`** |
| Контрольные проверки состояния | **42 / 42 OK**, расхождений с E6-C и E7.0 нет |
| Состояние БД/файлов после снятия копии | без изменений (READ-ONLY подтверждён, §9) |

**Расхождений фактического состояния с ожидаемым (E7.0 / E6-C) не выявлено.** Ничего не восстанавливалось и не исправлялось.

---

## 1. Расположение каталога и ZIP

| Объект | Путь |
|---|---|
| Каталог копии | `C:\Users\user\Local Sites\ya-kurier\_backup_astra_m5_2_e7a_20261226_133104\` |
| ZIP | `C:\Users\user\Local Sites\ya-kurier\_backup_astra_m5_2_e7a_20261226_133104.zip` |

- Расположение — **вне webroot** (`app/public`) и **вне Git** (в проекте нет ни `.git` в корне, ни `app\.git`, ни `.gitignore` — резерв не попадает в систему контроля версий).
- Резервы **E6-A, E6-B, E6-C не перезаписывались** и не изменялись: `_backup_astra_m5_2_e6a_20261226_093103(.zip)`, `_backup_astra_m5_2_e6b_20261226_100350(.zip)`, `_backup_astra_m5_2_e6c_20261226_105506(.zip)`.
- В каталоге нет ни одного файла, взятого из webroot «на живую» без копирования: все PHP/CSS — побайтовые копии (`files-manifest.json` → `copy_ok = YES`, `sha256 источника = sha256 копии`).

---

## 2. Размеры

| Объект | Файлов | Байт |
|---|---:|---:|
| Каталог копии (включая `SHA256SUMS.txt`) | 35 | 2 085 060 |
| ZIP-архив | 1 | 763 529 |

Крупнейшие файлы копии: `front-moscow-13.html` (465 856), `element-128.json` (275 977), `front-kazan-19.html` (217 117), `element-128-split.json` (148 968), `element-128.post_content.html` (112 341), `yc-city-postmeta.json` (63 234), `yc-city-local-fields.json` (46 152), `acf-schema.php` (33 297), `astra-city.css` (28 021), `template-tags.php` (18 596), `functions.php` (15 414), `local-fields-definition.json` (14 720), `sections.php` (11 810), `attachments-74-75-80-81.json` (10 941), `control-checks.json` (10 764), `RESTORE.md` (9 994).

---

## 3. Полный состав копии (34 файла + `SHA256SUMS.txt`)

### 3.1 Element 128

| Файл | Байт | SHA-256 | Что внутри |
|---|---:|---|---|
| `element-128.json` | 275 977 | `8e570c4aa494c967f1bc0c858086268c6c4a2013eaab17271a11633a0b3d31f2` | все 23 колонки `wp_posts` (`columns`), 9 строк `wp_postmeta` (base64), `terms` (0), `post_content_b64`, размер и SHA-256 |
| `element-128.post_content.html` | 112 341 | `38974386316026643c43ff5eb2cbc60b06c1ed852e9576daf360a0d5db8ce529` | побайтовая копия `post_content` (277 блоков) |
| `element-128-local.html` | 963 | `6dca16ba41e485d5ceffbfe7a129d138f50759006a48c3b3fbfc8b4ef4ec61b5` | текущая секция Local (`kadence/rowlayout` `128_a65213-eb`, 5 блоков, строки 794–804) |
| `element-128-split.json` | 148 968 | `5ed94bc02dffcf567bf99e409d8dbb8bf57a8a961a86bda8e7f0225c60247d2f` | позиция 104 267, SHA-256 и base64 префикса и суффикса — точечный откат |
| `element-128-local-rendered.html` | 7 362 | `cc2f4503b3305caab47026328801dbaf88bb7041e6a3a98442847d6684b4b866` | секция Local, отрендеренная на фронте (DOM-выгрузка узла `.yk-city-local`) |
| `front-moscow-13.html` | 465 856 | `c8f08bf8b67c7c54c6bfddb846010db71bc2edb4386a18dc92b32093b6413338` | свежая HTML-выгрузка Москвы (`/rabota-kurerom/moskva/`, HTTP 200, анонимно) |
| `front-kazan-19.html` | 217 117 | `b158e4c5c4dac20e349e8c0e81df520118bd3d706fb0486fa39ae5194adc0995` | свежая HTML-выгрузка Казани (`/rabota-kurerom/kazan/`, HTTP 200; узлов `.yk-city-local` / `.yk-astra-city-local` — 0) |
| `control-checks.json` | 10 764 | `bff2914be2182de962e291337aa9543352533aecd45dd8b4535290628a2ee99e` | 42 контрольные проверки состояния, `verdict: ALL OK` |

### 3.2 ACF и метаданные городов

| Файл | Байт | SHA-256 | Что внутри |
|---|---:|---|---|
| `acf-schema.php` | 33 297 | `e7b38d95669b5b3c88c89a47361be502d6c692e09a067f94e68b66b537758930` | актуальная `inc/acf-schema.php` (34 поля) |
| `local-fields-definition.json` | 14 720 | `345f918ffe7b858cd23c42a4398690ecf23038af4197b7b558180766a754f983` | определения 13 полей Local-набора (тип, label, instructions, `new_lines`, `rows`, `parent`) + группы `group_yk_city_local`, `group_yk_city_sections`, `group_yk_city_main` |
| `yc-city-postmeta.json` | 63 234 | `3c83a51c56b219e96503677eb771cf4ca6a0fcd915edf128c20f973527fd6ffb` | все **226** строк `wp_postmeta` 20 городов (`meta_id`, `post_id`, `meta_key`, длина, base64) |
| `yc-city-local-fields.json` | 46 152 | `60444497ceccaed9355c88049e9348bee7a5190f2da6e48800abdd5d5af0b473` | по каждому из 20 городов: `has_meta` / `bytes` / `value` для 13 полей (`section_local`, `city_local_requirements`, 4 textarea, `city_data_verified`, 6 `local_faq_*`) |
| `yc-city-list.json` | 7 926 | `4d4da64e89a5bf9a077e48a6255e3f40919785f934cfe93d3486003199c43c04` | 20 городов: ID, slug, title, статус, даты, число мета-строк |

### 3.3 Изображения

| Файл | Байт | SHA-256 | Что внутри |
|---|---:|---|---|
| `attachments-74-75-80-81.json` | 10 941 | `d37601e217dfb12c26958ee70b72f358c2bbd08fa6b2a8e66394d441f2a5080b` | вложения 74/75/80/81: файл, размер, SHA-256, 960×960, полные метаданные, `alt`, `caption` (пустые), роль города, сверка с файлом темы (`IDENTICAL`) |


### 3.4 Файлы текущей реализации (13)

| Файл копии | Путь в теме | Байт | SHA-256 |
|---|---|---:|---|
| `local.php` | `template-parts/city/local.php` | 5 788 | `e3f5e0541c025234c3aa45b8d75aff82f1672402be8a6ac5944b55bc549e82dd` |
| `astra-city.php` | `inc/astra-city.php` | 4 886 | `a64b725cd3ac8eacc4d17cc49e3092b871e382983a6a1b30b4bfb3b46a0dceed` |
| `template-tags.php` | `inc/template-tags.php` | 18 596 | `095f36609f94971ce25bda7a21477c82fc36352fc4f8f4b52e16d9b08791dcab` |
| `sections.php` | `inc/sections.php` | 11 810 | `861894711ed07d8b6b072be4069f87f545a394c47d25e96878d1c95900748647` |
| `assets.php` | `inc/assets.php` | 11 836 | `2da8646f36cfd9ce41b5da567d500ae1cab48d6142d2d6f76fd13a06ab3c923c` |
| `astra-city.css` | `assets/css/astra-city.css` | 28 021 | `8e9fe598c10e0c6b2ed3ceabaf690d352fe2108ee234f450506f893fc20b88b4` |
| `astra-city-blocks.css` | `assets/css/astra-city-blocks.css` | 8 897 | `77c2f669ad966eab0b539822a5540539b28631f83fd347944c447f4c467b022c` |
| `acf-schema.php` | `inc/acf-schema.php` | 33 297 | `e7b38d95669b5b3c88c89a47361be502d6c692e09a067f94e68b66b537758930` |
| `m51-moscow-routing.php` | `inc/m51-moscow-routing.php` | 1 541 | `764e04504119d148d6ece913995af35b5bf309c1e8abaeabfbc17687818af01c` |
| `m51-dynamic-image-normalizer.php` | `inc/m51-dynamic-image-normalizer.php` | 2 091 | `175485e927209c247e66c9e5dfddc8f5d0df3a2047f6a49343dd23678af62b48` |
| `functions.php` | `functions.php` | 15 414 | `c35ef5b8e023a0bb0eb57363bb3ea3c2616af8e9d33e4c1c3eb655537b005804` |
| `single-yc_city.php` | `single-yc_city.php` | 261 | `964a1a12a86d51eaa4825d626573b52212dc2d8e8d76666bf21bdeec3022d92c` |
| `page-city-sections.php` | `page-templates/page-city-sections.php` | 1 315 | `3e1d10b5c7fc81dbc8e48ba68a01309d70be78cc616337e00d69a6ef0b6ed7bb` |

Дополнительно (сверх списка задания) включены файлы, необходимые для безопасного восстановления: `functions.php` (подключение реестра секций и маршрута), `m51-moscow-routing.php` (Москва ID 13 → `single.php` Kadence), `m51-dynamic-image-normalizer.php` (нормализатор Dynamic Image, `render_block` p11), `single-yc_city.php` + `page-templates/page-city-sections.php` (PHP-маршрут 19 городов). Карта «плоское имя → путь» — `files-manifest.json` (9 462 Б, `9575cade112fc2c9fa10b86394a821f1ec61832154d5d396cf44b4a00093d5aa`).

### 3.5 Скриншоты E7.0 (6 PNG, источник `_screenshots_astra_m5_2_e7_0_20261226\`)

| Файл | Байт | SHA-256 |
|---|---:|---|
| `screenshots_e7_0/local_moscow_1440.png` | 31 045 | `e7db6cee7e998915b8fe8f9bdcb274e2edc00c7f6800f91b10bac93054f52393` |
| `screenshots_e7_0/local_moscow_768.png` | 22 305 | `7188b6583f33f985a322d82ad42f70d33c61719d2d26f4a129433061461cb178` |
| `screenshots_e7_0/local_moscow_390.png` | 15 975 | `f2e948cccabe7bb96f94b70ab30306c0b5f4d3674f3a6fe396cb703cb87bf816` |
| `screenshots_e7_0/no_local_kazan_1440.png` | 219 734 | `557612edc41d527d3063b97b015d13ca50bbceb91577c40149ee268051d7d3f4` |
| `screenshots_e7_0/no_local_kazan_768.png` | 145 143 | `9e927b13450d7d9754ae7218f7c0955d82017fe9623542ebcafecdbe2242fca2` |
| `screenshots_e7_0/no_local_kazan_390.png` | 102 242 | `d21197ae295adf6a307e25e58b4241b9fecc368e14ddb0116d8d6d8e27cd46f3` |

### 3.6 Инструкции и суммы

| Файл | Байт | Примечание |
|---|---:|---|
| `SHA256SUMS.txt` | — | 34 строки, формат `<sha256>  <путь>` (как в E6-A/B/C) |
| `RESTORE.md` | 9 994 | `2a65a3e2b0279e15c97888ba42b3920bc45717ff69732619003988a2e6e4a9e0`; пошаговый откат (Element побайтово / точечно, файлы, ACF, метаданные) и проверка целостности |


---

## 4. SHA-256 критичных объектов (эталон для сверки после E7)

| Объект | Байт | SHA-256 | Статус |
|---|---:|---|---|
| Element 128 `post_content` | 112 341 | `38974386316026643c43ff5eb2cbc60b06c1ed852e9576daf360a0d5db8ce529` | = состоянию после E6-C; 277 блоков |
| Секция Local в Element 128 | 963 | `6dca16ba41e485d5ceffbfe7a129d138f50759006a48c3b3fbfc8b4ef4ec61b5` | позиция 104 267, строки 794–804 |
| Префикс до секции Local | 104 267 | `06421f8eda490e9d6a6dc6bddfcee6f77059fbe666bcd12d7f53e9b05d401e71` | совпадает с прежним снимком |
| Суффикс после секции Local | 7 111 | `3fb2df6fe37df77694906fa47f390cfaac6a770a089d376ba1ece07ca6f44683` | совпадает с прежним снимком |
| `element-128.json` (обёртка) | 275 977 | `8e570c4aa494c967f1bc0c858086268c6c4a2013eaab17271a11633a0b3d31f2` | — |
| `element-128-split.json` | 148 968 | `5ed94bc02dffcf567bf99e409d8dbb8bf57a8a961a86bda8e7f0225c60247d2f` | — |
| `inc/acf-schema.php` | 33 297 | `e7b38d95669b5b3c88c89a47361be502d6c692e09a067f94e68b66b537758930` | не изменялась с E6-A |
| `inc/assets.php` | 11 836 | `2da8646f36cfd9ce41b5da567d500ae1cab48d6142d2d6f76fd13a06ab3c923c` | = состоянию после E6-C |
| `assets/css/astra-city.css` | 28 021 | `8e9fe598c10e0c6b2ed3ceabaf690d352fe2108ee234f450506f893fc20b88b4` | не изменялся |
| `assets/css/astra-city-blocks.css` | 8 897 | `77c2f669ad966eab0b539822a5540539b28631f83fd347944c447f4c467b022c` | не изменялся |
| `template-parts/city/local.php` | 5 788 | `e3f5e0541c025234c3aa45b8d75aff82f1672402be8a6ac5944b55bc549e82dd` | PHP-эталон Local (19 городов) |
| `inc/astra-city.php` | 4 886 | `a64b725cd3ac8eacc4d17cc49e3092b871e382983a6a1b30b4bfb3b46a0dceed` | карта иллюстраций Local |
| `inc/template-tags.php` | 18 596 | `095f36609f94971ce25bda7a21477c82fc36352fc4f8f4b52e16d9b08791dcab` | `yk_city_has_local_data()` и др. |
| `inc/sections.php` | 11 810 | `861894711ed07d8b6b072be4069f87f545a394c47d25e96878d1c95900748647` | реестр секций |
| Вложение 74 → `13.webp` | 140 784 | `896006ea9c654dcfd947e5e9dda1b5e281f9a40eb35adf064af7f4caf10839fb` | 17 городов, = файлу темы |
| Вложение 75 → `14.webp` | 129 780 | `fbde7f071c312a5a1e9926ffbe8b75b0da5a51d867ee21bd942f9597fc5bcb0c` | Москва (13), = файлу темы |
| Вложение 80 → `19.webp` | 113 954 | `66936b043f4480da678bfc878ba1d389e08655597d5080a81b10296419717ae1` | Казань (19), = файлу темы |
| Вложение 81 → `20.webp` | 120 878 | `5285bc94bd54cec1dcf1e11b07d1e896bb7ba812831df008f972822e20cd6370` | Новосибирск (17), = файлу темы |
| Фронт Москвы (HTML) | 465 856 | `c8f08bf8b67c7c54c6bfddb846010db71bc2edb4386a18dc92b32093b6413338` | HTTP 200, анонимно |
| Фронт Казани (HTML) | 217 117 | `b158e4c5c4dac20e349e8c0e81df520118bd3d706fb0486fa39ae5194adc0995` | HTTP 200; секции Local нет |
| Рендер секции Local (фронт) | 7 362 | `cc2f4503b3305caab47026328801dbaf88bb7041e6a3a98442847d6684b4b866` | 1 узел `.yk-city-local` |

Полный перечень сумм — `SHA256SUMS.txt` в каталоге копии (34 строки).

---

## 5. Количество метаданных и записей

| Показатель | Значение |
|---|---:|
| `yc_city` — всего записей | **20** |
| `yc_city` — `publish` | **20** |
| Строк `wp_postmeta` у 20 городов | **226** |
| Строк `wp_postmeta` у Element 128 | **9** |
| Полей ACF в Local-наборе (определения) | 13 (12 в `group_yk_city_local` + `field_yk_section_local`) |
| Блоков в Element 128 | **277** |
| Блоков в секции Local | **5** |
| Вложений в снимке | **4** (74, 75, 80, 81) |
| Файлов темы в копии | **13** |
| Скриншотов E7.0 | **6** |
| Ревизий Element 128 (для контроля неизменности) | **40** (последняя — ID 208, 2026-12-26 08:10:33 GMT, E6-C) |
| Автосохранений (revision/inherit) всего в БД | 102 |


---

## 6. Результаты проверки ZIP

| Шаг | Результат |
|---|---|
| Создание архива | `Compress-Archive -CompressionLevel Optimal` → `_backup_astra_m5_2_e7a_20261226_133104.zip` |
| Размер / SHA-256 архива | **763 529 Б** / `a5d86afd44251568bdfeb7f2f6d3aa03fd4f2503b5675148bce8f5889ae71752` |
| Распаковка (временный каталог `_tmp_e7a\unzip`, затем удалён) | успешно, **35 файлов**, 2 085 060 Б |
| Сверка `SHA256SUMS.txt` по распакованным файлам | **34 OK / 0 BAD / 0 MISSING** |
| Побайтовое сравнение распакованного с каталогом копии | 35 файлов, **0 расхождений** |
| Вывод | архив целостен и пригоден для восстановления |

---

## 7. Сверка копии с живой БД

Выполнена скриптом `_tmp_e7a\verify_live.php` (только чтение; результат — `_tmp_e7a\verify-live.json`): копия читается из каталога резерва, живое состояние — заново из БД и файлов.

**Итог: `TOTAL=82 FAILED=0 VERDICT=COPY == LIVE`.**

| Что сверялось | Сравнений |
|---|---:|
| Element 128: 23 колонки `wp_posts` + `post_content` (размер и SHA-256) | 24 (+1: `post_content == element-128.post_content.html`) |
| Element 128: `wp_postmeta` (количество строк и все 9 значений) | 2 |
| Секция Local: наличие `element-128-local.html` в живом `post_content`, позиция 104 267, `prefix.local.suffix == post_content` | 3 |
| Города: 226 мета-строк (ключ + base64-значение), количество строк | 2 |
| Local-поля 20 городов: `has_meta` + значение (13 полей × 20 городов) | 1 (сводно, 0 расхождений) |
| Вложения 74/75/80/81: размер+SHA-256, `width×height`, `alt`/`caption`, идентичность файлу темы | 16 |
| Файлы темы (13): SHA-256 копии = SHA-256 живого файла, SHA-256 копии из `files-manifest` = файл в каталоге резерва | 26 |
| Скриншоты E7.0: количество и SHA-256 6 файлов | 7 |

Дополнительно (независимая проверка, без обращения к БД) — `control-checks.json`: **42 проверки, 0 расхождений** (`verdict: ALL OK`).

---

## 8. Контроль состояния (ожидание → факт)

| Проверка | Ожидание | Факт | Итог |
|---|---|---|---|
| Element 128 применяется только к Москве | `ids:[13]` | `[{"rule":"singular|yc_city","select":"ids","ids":[13]}]`; `_kad_element_hook = replace_single_content`, `_type = default`, priority `10`, preview `{"id":13,"name":"Москва"}` / `yc_city` | ✓ |
| SHA-256 Element 128 vs состояние после E6-C | `38974386…8ce529` | `38974386316026643c43ff5eb2cbc60b06c1ed852e9576daf360a0d5db8ce529` (112 341 Б, 277 блоков, 9 мета-строк, `post_modified_gmt 2026-12-26 08:10:33`) | ✓ |
| `section_local = 1` только у Москвы | `[13]` | `[13]` | ✓ |
| `section_local` у остальных 19 городов | меты нет | мета отсутствует у всех 19 | ✓ |
| `city_local_requirements` заполнен только у Москвы | 6 658 Б у 13, 0 у остальных | `{13: 6658}`, у 19 — 0 | ✓ |
| Четыре textarea (`city_features`, `popular_areas`, `transport_features`, `local_examples`) | пусты у всех 20 | пусты у всех 20 (0 Б) | ✓ |
| `yc_city` | 20 | 20 (`publish` — 20) | ✓ |
| Секция Local в контенте (сверка с E7.0) | 963 Б, `6dca16ba…`, строки 794–804 | 963 Б, `6dca16ba41e485d5ceffbfe7a129d138f50759006a48c3b3fbfc8b4ef4ec61b5`, строки 794–804, позиция 104 267 | ✓ |
| `city_data_verified` | мета только у Москвы, значение пустое | `13:0` (0 Б), у 19 меты нет | ✓ |
| `local_faq_question_1..3` / `local_faq_answer_1..3` | пусты у всех 20 | все значения пусты | ✓ |
| Вложения 74/75/80/81 | 960×960, alt/caption пустые, = файлам темы | 74: 140 784 Б, 75: 129 780 Б, 80: 113 954 Б, 81: 120 878 Б; `IDENTICAL`; alt и caption пустые | ✓ |
| Файлы темы | без изменений после E6-C | 13/13 SHA-256 совпали (в т.ч. `assets.php` = E6-C-версия) | ✓ |
| Разметка фронта | Москва — `.yk-city-local` есть, Казань — нет | Москва: 1 узел `.yk-city-local`, 0 `.yk-astra-city-local`; Казань: 0 и 0 | ✓ |

**Расхождений нет** → восстановление/исправление не требовалось и не выполнялось.


---

## 9. Подтверждение READ-ONLY

| Область | Доказательство |
|---|---|
| База данных | В ходе E7-A выполнялись только `SELECT` (`wp_posts`, `wp_postmeta`), `get_post()`, `get_post_meta()`, `wp_get_attachment_metadata()`, `get_attachment`-чтение. Ни `INSERT`/`UPDATE`/`DELETE`, ни `wp_update_post()` не вызывались |
| Element 128 | `post_modified` = `2026-12-26 11:10:33`, `post_modified_gmt` = `2026-12-26 08:10:33` (момент E6-C) — **не изменился**; `post_content` 112 341 Б, SHA `38974386…` |
| Правки в БД за период E7-A | `modified_last_12h` = только Element 128 и его ревизии 207 (07:58:35 GMT) и 208 (08:10:33 GMT) — обе созданы в E6-C, **до** начала E7-A (12:05 GMT) |
| Ревизии и автосохранения | `revisions_128 = 40`, последняя — ID 208 (08:10:33 GMT); `revision/inherit` всего 102. Новых ревизий/автосохранений не создавалось |
| ACF | `inc/acf-schema.php` — SHA `e7b38d95…` без изменений; поля и группы не создавались, значения не менялись (226 мета-строк сверены) |
| Element 128 / Gutenberg | Gutenberg не открывался, `post_content` не редактировался (сверено побайтово) |
| Медиатека | Вложения 74/75/80/81 не изменялись: размеры и SHA-256 совпали, `mtime` файлов — `2026-12-22T18:51`; новые вложения не создавались |
| Файлы темы (PHP/CSS) | 13 файлов: SHA-256 живых файлов = SHA-256 в копии (изменений нет) |
| Записи | Новых записей любого типа не создавалось (`yc_city` = 20, `kadence_element` = 95 draft, 97 draft, 128 publish — как до этапа) |
| Единственные записи на диск | каталог резерва `_backup_astra_m5_2_e7a_20261226_133104\`, ZIP `_backup_astra_m5_2_e7a_20261226_133104.zip`, данный отчёт, а также временные скрипты/лог-артефакты в `_tmp_e7a\` (вне webroot). Временные каталоги `_tmp_e7a\out` и `_tmp_e7a\unzip` удалены после проверки |

---

## 10. Примечание о прерванном проходе E7-A

Каталог `_backup_astra_m5_2_e7a_20261226_133104\` был начат предыдущим проходом в 13:31 локального времени (24 файла: 23 объекта + `SHA256SUMS.txt`, без ZIP и без отчёта).

Порядок действий текущего прохода:

1. Проверена внутренняя целостность прежнего снимка: **23 / 23 строк SHA256SUMS — OK**.
2. Состояние перепроверено по живой БД: Element 128 — 112 341 Б, SHA `38974386…`, 277 блоков, 9 мета-строк, условие `ids:[13]` — **совпало** с прежним снимком (расхождений нет).
3. Артефакты перегенерированы заново из живой БД и файлов (`captured_at` 12:20:15–12:32:11 GMT), состав расширен: добавлены `front-moscow-13.html`, `front-kazan-19.html`, `element-128-local-rendered.html`, `control-checks.json`, `yc-city-list.json`, `files-manifest.json`, а также 5 связанных файлов (`functions.php`, `m51-moscow-routing.php`, `m51-dynamic-image-normalizer.php`, `single-yc_city.php`, `page-city-sections.php`).
4. `RESTORE.md` и `SHA256SUMS.txt` переписаны под фактический состав; создан ZIP; выполнены распаковка, сверка сумм и сверка с живой БД.

Итог: один каталог и один ZIP для E7-A; расхождений между прежним снимком и живым состоянием не обнаружено.

---

## 11. Ограничения объёма

- Полный дамп БД (`mysqldump`) не снимался — вне объёма E7-A; сохранены все объекты, которые может затронуть E7.
- Черновики `kadence_element` 95 и 97 не копировались (в E7 не участвуют).
- Плагины и тема целиком (кроме 13 файлов реализации), `uploads` целиком не копировались.
- 19 городов на PHP-маршруте не изменялись; их поведение обеспечивается файлами `local.php`, `sections.php`, `template-tags.php`, `astra-city.php`, `page-city-sections.php`, `single-yc_city.php`.

---

**E7-A завершён. E7-B не начинался. Остановка по заданию.**

