# ASTRA M5.2 — E7-C. ACF-ПОЛЕ `city_local_image` ДЛЯ LOCAL — ОТЧЁТ

- **Дата:** 2026-12-26 (локальное 18:10–19:0x; UTC 15:10–16:0x)
- **Объект:** новое необязательное поле `city_local_image` в группе `group_yk_city_local` + его значения у 20 городов
- **Основание:** задание E7-C; `ASTRA_M5_2_E7_0_LOCAL_ARCHITECTURE_AUDIT.md` (§9, §16); `ASTRA_M5_2_E7_A_LOCAL_BACKUP_REPORT.md`; `ASTRA_M5_2_E7_B_SECTION_LOCAL_BACKFILL_REPORT.md`; резервы E7-A / E7-B; `inc/acf-schema.php`; `inc/astra-city.php`
- **Skills:** повторно активированы все шесть проектных Skills (`ya-kurier-kadence`, `kadence-block-composition`, `kadence-responsive`, `kadence-dynamic-acf`, `kadence-theme-system`, `ya-kurier-design-system`) инструментом `skills`

---

## 1. Итоговый вердикт

**PASS** — в существующую группу Local добавлено одно поле `city_local_image` (`image`, `return_format: id`, необязательное); заполнено у всех **20/20** городов (75 ×1, 80 ×1, 81 ×1, 74 ×17); служебные ссылки `_city_local_image = field_yk_city_local_image` у 20/20; поле редактируется в записи Москвы (просмотр текущей картинки, выбор другой из Media Library, сохранение → `get_field` вернул новый ID), временная замена отменена; Element 128, остальные ACF-поля/значения, `local.php`, PHP-карта изображений, CSS/JS, маршрутизация и медиатека не изменялись.

---

## 2. Определение нового ACF-поля

Поле добавлено **в существующую группу** `group_yk_city_local` («Город: Локальная информация», `menu_order 30`, `position normal`, `location: post_type == yc_city`), сразу после поля `local_examples`. Новая Field Group **не создавалась**; другие поля и группы не менялись.

Файл `wp-content/themes/kadence-child/inc/acf-schema.php` — добавлен один элемент массива `fields`:

```php
array(
    'key'           => 'field_yk_city_local_image',
    'label'         => 'Изображение местной информации',
    'name'          => 'city_local_image',
    'type'          => 'image',
    'instructions'  => 'Необязательно. Иллюстрация для секции локальных особенностей города (Media Library). Само по себе изображение не включает секцию: она показывается только при заполненных текстовых полях Local.',
    'required'      => 0,
    'return_format' => 'id',
    'preview_size'  => 'medium',
    'library'       => 'all',
    'mime_types'    => '',
),
```

---

## 3. Точный key, name, тип и настройки

| Параметр | Требование задания | Фактически (`acf_get_field`) |
|---|---|---|
| Key | `field_yk_city_local_image` | `field_yk_city_local_image` |
| Name | `city_local_image` | `city_local_image` |
| Label | «Изображение местной информации» | «Изображение местной информации» |
| Type | `image` | `image` |
| Required | `0` | `0` |
| Return format | `id` | `id` |
| Preview size | `medium` | `medium` |
| Library | `all` | `all` |
| Mime types | — (не указано) | `''` (все) |
| Parent group | `group_yk_city_local` | `group_yk_city_local` |

**Соответствие реальной схеме ACF Free 6.8.13.1** (проверено по `class-acf-field-image.php`): дефолты типа — `return_format: array`, `preview_size: medium`, `library: all`, `mime_types: ''`, `min/max` = 0. В нашем поле `return_format` задан `id` (как требует задание, отличается от дефолта ACF), `preview_size` и `library` — совпадают с дефолтами. Отличий структуры поля от предложенных параметров нет; дополнительные ключи (`min_width` и т.п.) не задавались (0 — без ограничений).

**Проверка конфликтов (до регистрации):**
- строк `wp_postmeta` с `city_local_image` / `_city_local_image` в БД — **0**;
- `acf_get_field('field_yk_city_local_image')` — поле отсутствовало (`NO`);
- в коде темы совпадений имени `city_local_image` нет (встречается только как имя PHP-функции `yk_astra_city_local_image_id()` в `astra-city.php:44`, `local.php:88`);
- группа Local до E7-C содержала **20** полей, среди них одноимённого поля нет; после — **21**.

**Изменение файла:** `inc/acf-schema.php` 33 297 Б → **34 281 Б**, `sha256 e7b38d95… → 38d8b8522183827fb4cdf70cff2c0e9a52f87b96ea20d771fcf02f6fed2393ca`; `php -l` — без синтаксических ошибок.

---

## 4. Проверка Media Library и соответствие городов картам

Все четыре вложения существуют, файлы доступны, совпадают с исходниками аудита E7.0 (размер + SHA-256), `alt` и `caption` пустые, размер 960×960; файлы, alt, подписи и метаданные вложений **не изменялись**.

| Attachment | Файл | Байт | SHA-256 | Габариты | alt / caption | = E7.0 |
|---|---:|---:|---|---|---|---|
| 74 | `13.webp` | 140 784 | `896006ea9c654dcfd947e5e9dda1b5e281f9a40eb35adf064af7f4caf10839fb` | 960×960 | пусто / пусто | YES |
| 75 | `14.webp` | 129 780 | `fbde7f071c312a5a1e9926ffbe8b75b0da5a51d867ee21bd942f9597fc5bcb0c` | 960×960 | пусто / пусто | YES |
| 80 | `19.webp` | 113 954 | `66936b043f4480da678bfc878ba1d389e08655597d5080a81b10296419717ae1` | 960×960 | пусто / пусто | YES |
| 81 | `20.webp` | 120 878 | `5285bc94bd54cec1dcf1e11b07d1e896bb7ba812831df008f972822e20cd6370` | 960×960 | пусто / пусто | YES |

Соответствие городов **карте PHP** `yk_astra_city_local_image_id()` (slug → файл: `moskva → 14.webp`, `kazan → 19.webp`, `novosibirsk → 20.webp`, остальные → `13.webp`): сверка по 20 городам — **20 / 20 совпало** (`map mismatch: 0`), т.е. таблица задания эквивалентна действующей карте: 13 → 75, 17 → 81, 19 → 80, остальные → 74.

---

## 5. Результат редактируемости (запись Москвы, ID 13)

Тест выполнялся в штатном редакторе Gutenberg под администратором (Chrome + Playwright, headless; **Element 128 не открывался** — редактировалась запись города). Для теста создавалась временная админ-сессия (`WP_Session_Tokens`), после теста уничтожена; `usermeta session_tokens` восстановлен (4 сессии).

| # | Проверка | Результат |
|---|---|---|
| 1 | Поле видно в группе Local | да: метабокс «Город: Локальная информация», поле `.acf-field[data-key="field_yk_city_local_image"]`, label «Изображение местной информации»; скриншот `_screenshots_astra_m5_2_e7c_20261226/editor_moscow_city_local_image_field.png` |
| 2 | Текущая картинка отображается | да: preview `<img src="…/uploads/2026/12/14-300x300.webp">` (medium 300×300), hidden-input `acf[field_yk_city_local_image]` = `75` |
| 3 | Можно выбрать другую картинку из Media Library | да: «Удалить» → «Добавить изображение» → модальное окно библиотеки (24 вложения в гриде, attachment 80 найден) → выбор `19.webp` → кнопка выбора; после выбора hidden-input = `80`, превью `19-300x300.webp`; скриншот `editor_moscow_city_local_image_replaced.png` |
| 4 | После сохранения `get_field('city_local_image', 13)` возвращает attachment ID | да: кнопка «Сохранить» → `POST /wp-json/wp/v2/yc_city/13?_locale=user` (200) + `POST /wp-admin/post.php?…meta-box-loader=1` (302); в БД `city_local_image = '80'`, `get_field` → `80`; скриншот `editor_moscow_city_local_image_saved.png` |
| 5 | Служебная ссылка соответствует новому ключу | да: `_city_local_image = field_yk_city_local_image` |
| 6 | Исходное изображение восстановлено без изменения медиатеки | да: `update_field('city_local_image', 75, 13)` → `75`, `get_field` → `75`, `_city_local_image = field_yk_city_local_image`; медиатека не менялась |

**Побочные эффекты сохранения записи в редакторе и их откат.** Сохранение поста в редакторе запускает штатное сохранение всех ACF-полей и пересчёт Rank Math. Зафиксировано и обработано:

| Побочный эффект | Было → стало при сохранении | Действие |
|---|---|---|
| `city_local_image` | `75` → `80` | откачено на `75` (`update_field`) |
| `city_local_requirements` | переводы строк LF → CRLF (3 770 → 3 808 символов, HTML идентичен) | возвращены исходные байты (6 658 Б, IDENTICAL) |
| `city_steps_extra_content` | LF → CRLF (1 085 → 1 093) | возвращены исходные байты (1 926 Б, IDENTICAL) |
| `city_data_verified` | `''` → `'0'` | возвращено `''` |
| добавлены строки `city_conditions_schedule_extra` (''), `_city_conditions_schedule_extra`, `_acf_changed` | появились | удалены |
| `rank_math_seo_score` | `9` → `12` (пересчёт Rank Math) | **оставлено** (реальный пересчёт SEO-плагина) |
| `_edit_lock` | `1798298632:1` → `1798299180:1` | **оставлено** (штатный lock редактора) |
| `post_modified` / `post_modified_gmt` | `2026-12-17 14:31:54` → `2026-12-26 15:32:59` GMT | **оставлено** (реальное время сохранения) |

Итог сверки записи 13 «до теста» и «после отката»: добавленных/удалённых мета-строк — **0**; изменённых — **2** (`_edit_lock`, `rank_math_seo_score`); все ACF-значения байт-в-байт совпадают с состоянием до теста; `revisions` у `yc_city` нет (тип записи не поддерживает ревизии — `supports: title, editor, thumbnail, custom-fields`), новых ревизий/автосохранений не создано.


---

## 6. Таблица значений всех 20 городов

| Город | ID города | `city_local_image` | `get_field` | Служебная ссылка `_city_local_image` |
|---|---:|---:|---|---|
| Москва | 13 | 75 | 75 | `field_yk_city_local_image` |
| Санкт-Петербург | 14 | 74 | 74 | `field_yk_city_local_image` |
| Краснодар | 15 | 74 | 74 | `field_yk_city_local_image` |
| Екатеринбург | 16 | 74 | 74 | `field_yk_city_local_image` |
| Новосибирск | 17 | 81 | 81 | `field_yk_city_local_image` |
| Нижний Новгород | 18 | 74 | 74 | `field_yk_city_local_image` |
| Казань | 19 | 80 | 80 | `field_yk_city_local_image` |
| Самара | 20 | 74 | 74 | `field_yk_city_local_image` |
| Челябинск | 21 | 74 | 74 | `field_yk_city_local_image` |
| Ростов-на-Дону | 22 | 74 | 74 | `field_yk_city_local_image` |
| Уфа | 23 | 74 | 74 | `field_yk_city_local_image` |
| Воронеж | 24 | 74 | 74 | `field_yk_city_local_image` |
| Волгоград | 25 | 74 | 74 | `field_yk_city_local_image` |
| Пермь | 26 | 74 | 74 | `field_yk_city_local_image` |
| Красноярск | 27 | 74 | 74 | `field_yk_city_local_image` |
| Владивосток | 28 | 74 | 74 | `field_yk_city_local_image` |
| Хабаровск | 29 | 74 | 74 | `field_yk_city_local_image` |
| Тюмень | 30 | 74 | 74 | `field_yk_city_local_image` |
| Саратов | 31 | 74 | 74 | `field_yk_city_local_image` |
| Тольятти | 32 | 74 | 74 | `field_yk_city_local_image` |

Итог: **20 / 20** — значение записано, `get_field` возвращает attachment ID, служебная ссылка корректна, все attachment ID существуют (`post_type = attachment`), файлы на диске есть.
Распределение: **75 → 1** (Москва), **80 → 1** (Казань), **81 → 1** (Новосибирск), **74 → 17**.

**Правило отображения (§5 задания):** изображение **не** является триггером секции. `yk_city_has_local_data()` (`inc/template-tags.php:370-388`) проверяет только пять текстовых полей (`city_local_requirements`, `city_features`, `popular_areas`, `transport_features`, `local_examples`); `city_local_image` в проверку не добавлялся. Факт: при заполненном `city_local_image` у всех 20 городов `has_data = YES` только у Москвы, у 19 городов — `NO` (секция не выводится).

---

## 7. Подтверждение неизменности остальных ACF-значений

Диф метаданных 20 городов против резерва E7-C (до изменений):

| Показатель | Значение |
|---|---:|
| Строк метаданных «до» | 264 |
| Строк метаданных «после» | **304** |
| Добавлено строк | **+40** (по 2 на город: `city_local_image` и `_city_local_image`, `meta_id 832…871`) |
| Удалено строк | **0** |
| Изменено существующих значений | **2** — `13\|_edit_lock` и `13\|rank_math_seo_score` (побочные эффекты теста редактирования, см. §5) |

Проверки по полям:

| Поле / группа | Состояние |
|---|---|
| `section_local` | `1` — у всех **20/20** (не менялся) |
| `section_audience` | `1` — у всех 20 (не менялся) |
| `section_steps` | `1` — только Москва, у 19 меты нет (не менялся) |
| Пять контентных полей Local | `city_local_requirements` — 6 658 Б только у Москвы, у 19 — 0/нет; 4 textarea — пусты у всех 20 (байты сверены с p13-before для Москвы — IDENTICAL) |
| `city_data_verified`, `local_faq_*` | без изменений (значения пустые; `city_data_verified` Москвы возвращён к `''`) |
| Остальные 264 строки метаданных | не изменялись (кроме двух побочных строк Москвы, §5) |
| `post_modified` / `post_modified_gmt` городов при заполнении | **не изменились** (`changed_modified = []` по всем 20); изменились только у Москвы в результате теста редактирования (§5) |
| Медиатека (вложения 74/75/80/81 и др.) | не изменялась: файлы, SHA-256, alt, caption, метаданные — без изменений |


---

## 8. Список изменённых файлов и метаданных

| Объект | Изменение |
|---|---|
| `wp-content/themes/kadence-child/inc/acf-schema.php` | **+1 поле** в группе `group_yk_city_local` (`field_yk_city_local_image`), 33 297 → **34 281 Б**; других правок нет |
| `wp_postmeta`: 20 городов | **+40 строк** (`city_local_image` = ID вложения, `_city_local_image` = `field_yk_city_local_image`), `meta_id 832…871` |
| `wp_postmeta` записи 13 (Москва) | временно `city_local_image` 75 → 80 → **возвращено 75**; нормализованные значения (`city_local_requirements`, `city_steps_extra_content`, `city_data_verified`) возвращены к исходным байтам; удалены созданные сохранением строки (`city_conditions_schedule_extra`, `_city_conditions_schedule_extra`, `_acf_changed`); остались `_edit_lock` (новый timestamp), `rank_math_seo_score` 9 → 12 |
| `wp_posts` (города) | `post_modified` не менялся при заполнении; у Москвы обновлён тестом редактора (2026-12-26 15:32:59 GMT) |
| `wp_posts` ID 128 (Element 128) | **не изменялся** |
| `inc/astra-city.php` (PHP-карта изображений) | не изменялся (`sha256 a64b725c…`) |
| `template-parts/city/local.php` | не изменялся (`sha256 e3f5e054…`) |
| `inc/sections.php`, `inc/template-tags.php`, `inc/assets.php`, `inc/m51-*.php`, `functions.php`, `single-yc_city.php`, `page-city-sections.php` | не изменялись |
| `assets/css/*.css`, `assets/js/*.js` | не изменялись |
| Маршрутизация | не изменялась |
| Медиатека (вложения, файлы, alt, подписи) | не изменялась |
| Новые записи/страницы | не создавались (временные записи не требовались; тест — только на существующей Москве) |
| Сессия администратора | временная сессия создана и уничтожена; `usermeta session_tokens` — 4 (как до E7-C); cookie-файлы удалены |

---

## 9. Резервная копия и хеши

**Каталог:** `C:\Users\user\Local Sites\ya-kurier\_backup_astra_m5_2_e7c_20261226_181052\` (вне webroot и Git; резервы **E7-A** и **E7-B** не перезаписывались).
**ZIP:** `_backup_astra_m5_2_e7c_20261226_181052.zip` — **18 987 Б**, `sha256 8dd94fc999391561295eda5dfc8f59211ecc91da93bdd4d200ee098b33fe0733`.

| Файл | Байт | SHA-256 |
|---|---:|---|
| `acf-schema.php` (до E7-C) | 33 297 | `e7b38d95669b5b3c88c89a47361be502d6c692e09a067f94e68b66b537758930` |
| `local-group-definition.json` (группа + 20 полей) | 6 583 | `d1559f3892cb5d94e56b3ad85a483029a27688c7bea09bcf14f10895b12fde57` |
| `yc-city-postmeta-before.json` (264 строки) | 74 046 | `0a658a02607cc1a9b73cf6ab6cceb6f5f0edc579daf2457835c892bdf142519f` |
| `attachments-74-75-80-81.json` (метаданные вложений) | 16 448 | `07e12245e2a37ca480b15af2f86427dbccf22a64577395cedd36d4c8224ad1de` |
| `RESTORE.md` | 4 899 | `e96ae9736886477ca4ad5cfb748e7e41515b1380dd8b30bcc3d2b2774cc7577a` |
| `SHA256SUMS.txt` | 447 | `3f02516a8a255a1b5897b68cc0221ae1ef70d2816d9190fd17680b161e42d3aa` |

Проверка: каталог — **5 / 5 сумм OK**; ZIP распакован во временный каталог — **6 файлов**, **5 / 5 сумм OK**, `bad = 0`.
`RESTORE.md` содержит откат: вернуть `acf-schema.php` из копии + удалить `city_local_image` / `_city_local_image` у 20 городов (метаданные снова 264 строки).

**Скриншоты теста редактирования** (`_screenshots_astra_m5_2_e7c_20261226/`):

| Файл | Байт | SHA-256 |
|---|---:|---|
| `editor_moscow_city_local_image_field.png` | 147 708 | `141f98aee758fee6141641fe0ca834c25158addc07aaaf7e543baf80b775cd9e` |
| `editor_moscow_city_local_image_replaced.png` | 139 003 | `67f677256ab928fab0af2790a82d7b7a136bccf5ffe86311ae26860c6fd7f514` |
| `editor_moscow_city_local_image_saved.png` | 139 693 | `7dc80f9d0f48b37a3e3a1f1248234a93c989043052fcb6fa076daadac8f562bf` |


---

## 10. Результаты регрессий

| Проверка | Результат |
|---|---|
| Москва `/rabota-kurerom/moskva/` | HTTP **200**, 465 856 Б (совпадает с E7-A/E7-B байт-в-байт), `.yk-city-local` — 2 вхождения, `.yk-astra-city-local` — 0 |
| Казань `/rabota-kurerom/kazan/` | HTTP **200**, 217 117 Б (как в E7-B), секций Local — 0 |
| Новосибирск `/rabota-kurerom/novosibirsk/` | HTTP **200**, 217 344 Б (как в E7-B), секций Local — 0 |
| PHP-переключатель `section_local` | ON — 20/20 (не менялся) |
| `yk_city_has_local_data()` | YES только у Москвы (13); у 19 — NO ⇒ старая PHP-секция Local у них по-прежнему не выводится, Element-секция — только у Москвы |
| `yk_astra_city_local_image_id()` | не изменялась; карта совпала с распределением `city_local_image` 20/20 |
| `local.php` | не изменялся (`sha256 e3f5e0541c025234c3aa45b8d75aff82f1672402be8a6ac5944b55bc549e82dd`) |
| CSS/JS, маршрутизация, нормализатор | не изменялись (SHA-совпадение с E7-A/E7-B) |
| `logs/php/error.log` | новых веб-ошибок нет (только штатные CLI-предупреждения `php_imagick.dll` и `DB_HOST already defined`) |
| `php -l inc/acf-schema.php` | без ошибок |
| Синтаксис/регистрация поля | `acf_get_field('field_yk_city_local_image')` возвращает поле; группа Local — 21 поле |

---

## 11. Подтверждение неизменности Element 128

| Параметр | Значение | Статус |
|---|---|---|
| `post_content` | 112 341 Б, `sha256 38974386316026643c43ff5eb2cbc60b06c1ed852e9576daf360a0d5db8ce529` | **без изменений** (совпадает с E7-A) |
| `post_status` / `post_modified_gmt` | `publish` / `2026-12-26 08:10:33` | без изменений |
| Метаданные | 9 строк; `_kad_element_show_conditionals = [{"rule":"singular|yc_city","select":"ids","ids":[13]}]` | без изменений |
| Gutenberg (Element 128) | **не открывался** (тест редактирования — в записи города 13) | — |
| Условия/композиция Local в Element | не менялись; OR-условие по контенту не расширялось | — |

---

## 12. Примечания и заключение

**Заключение: PASS.**

- Поле `city_local_image` добавлено в группу `group_yk_city_local` строго по заданию (`image`, `return_value id`, `preview_size medium`, `library all`, `required 0`, `mime_types ''`), конфликтов имени/ключа не было; новая Field Group не создавалась.
- Заполнение: 20/20 городов, распределение 75×1 / 80×1 / 81×1 / 74×17, обе строки метаданных, `get_field` возвращает ID, `post_modified` при заполнении не менялся (+40 строк, 0 удалённых, 2 побочных изменения от теста редактора).
- Редактируемость подтверждена: поле видно в группе Local, показывает текущую картинку, позволяет выбрать другую из Media Library, сохраняется; временная замена (80) отменена, исходное значение (75) восстановлено; медиатека не менялась.
- Правило «изображение не включает секцию» соблюдено: `city_local_image` не добавлен в проверку содержимого, `has_data` по-прежнему YES только у Москвы.
- Регрессии: Москва/Казань/Новосибирск — 200, размеры HTML совпали с E7-B; Element 128 не изменён.

Примечания:

1. Сохранение записи в редакторе (тест §5) неизбежно обновляет служебные данные: `post_modified_gmt` Москвы (`2026-12-26 15:32:59`), `_edit_lock` и `rank_math_seo_score` (9 → 12). Все ACF-значения возвращены к состоянию до теста байт-в-байт; отличия зафиксированы в §5/§7.
2. `return_format = id` — осознанное отличие от дефолта ACF (`array`): в шаблоне E7-D/D+ значение удобно передавать в `kadence/image` (`id`), не разбирая массив.
3. `city_local_image` — необязательное поле; поведение при пустом изображении и при наличии только текста будет проверяться в E7-D (в Element 128 композиция Local не менялась).
4. Будущему импортёру: `city_local_image` заполняется attachment ID (обе строки метаданных) — как и для `section_local` (см. E7-B, §9).

**E7-C завершён. E7-D не начинался.**

