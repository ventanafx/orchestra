# ASTRA M5.2 — E6-B. BACKFILL И DEFAULT ДЛЯ `section_audience` — ОТЧЁТ

- **Дата:** 2026-12-26 (локальное 10:03–10:3x; UTC 07:0x–07:3x)
- **Объект:** поле `field_yk_section_audience` / метаданные `section_audience` (`_section_audience`) у 20 опубликованных `yc_city`
- **Основание:** задание E6-B; `ASTRA_M5_2_E6_0_AUDIENCE_ARCHITECTURE_AUDIT.md`; `ASTRA_M5_2_E6_A_AUDIENCE_BACKUP_REPORT.md`; резерв `_backup_astra_m5_2_e6a_20261226_093103`; `inc/acf-schema.php`

---

## 1. Итоговый вердикт

**PASS** — существующие 19 городов получили `section_audience = 1` (Москва уже имела 1 и не менялась), новые записи городов при обычном сохранении в редакторе получают `section_audience = 1` автоматически (штатный `default_value = 1` поля подтверждён эмпирически), Conditional Display корректно показывает секцию при `1` и скрывает при `0`/отсутствии. Element 128, ACF-схема (файл), другие переключатели и тексты не изменялись.

---

## 2. Исходное состояние 20 городов (предпроверка)

| Проверка | Факт | Ожидание E6-A | Итог |
|---|---|---|---|
| `yc_city` (publish) | 20 (всего 20 в любом статусе) | 20 | ✓ |
| `section_audience = 1` | 1 город — **Москва (ID 13)** | только Москва | ✓ |
| `section_audience` отсутствует | 19 городов | 19 | ✓ |
| Москва: `_section_audience` | `field_yk_section_audience` | ссылка на ключ поля | ✓ |
| Условия Element 128 | `ids:[13]` | только Москва | ✓ |
| Element 128 | 99 224 Б, `dd4dec53…` | без изменений | ✓ |

Отличий от E6-A не обнаружено → изменения разрешены.

**Побочные эффекты поля:** `section_audience` используется только в реестре секций (`inc/sections.php:58`, `'toggle' => 'section_audience'`, `'partial' => 'audience'`) — других использований в теме нет (поиск по `inc/*.php`, `template-parts/city/*.php`, корню темы). Другие переключатели (`section_calculator`, `section_formats`, `section_how_work`, `section_conditions`, `section_steps`, `section_local`, `section_faq`, `section_final_cta`) имеют по 1 строке (`'1'`, Москва) — не затрагивались.

---

## 3. Конфигурация `default_value`

**Изменений не потребовалось:** в `inc/acf-schema.php` поле `field_yk_section_audience` уже имеет

```php
'key'           => 'field_yk_section_audience',
'name'          => 'section_audience',
'type'          => 'true_false',
'instructions'  => 'Показывать секцию «Кому подойдёт работа».',
'required'      => 0,
'default_value' => 1,
'ui'            => 1,
'ui_on_text'    => 'Да',
'ui_off_text'   => 'Нет',
```

Поэтому файл `acf-schema.php` **не редактировался** (`sha256 e7b38d95…537758930` — тот же, что до E6-B). Новые поля/группы не создавались.
Примечание: `default_value` в ACF влияет только на UI новой записи (чекбокс включён) и на сохранение из редактора; при **отсутствии** метаданных `get_field()` возвращает `null` (это причина, по которой ранее требовался backfill, — см. §6).

---

## 4. Изолированный тест новой записи

1. Создана временная запись `yc_city` **ID 206** (`e6b-test-new-city`, статус `draft`), без метаданных `section_audience` (`meta_exists = NO`, `get_field = null`).
2. Запись открыта в Gutenberg (администратор). ACF-поле `section_audience` отображается, чекбокс **включён** (`checked="checked"`, hidden-input = 0) — скриншот `_screenshots_astra_m5_2_e6b_20261226/editor_new_city_default_toggle.png`.
3. Запись сохранена штатной кнопкой «Сохранить черновик» (без касания переключателя). Зафиксированы запросы: `POST /wp-json/wp/v2/yc_city/206` и `POST /wp-admin/post.php?post=206&action=edit&meta-box-loader=1` (сохранение ACF-метабоксов).
   *(Первый прогон с `Ctrl+S` не сохранил запись — она не была «грязной»; повторено явной кнопкой.)*
4. **Результат в БД после сохранения:**

| Проверка | Результат |
|---|---|
| `metadata_exists('post', 206, 'section_audience')` | **YES** |
| `section_audience` | **`1`** |
| `_section_audience` | **`field_yk_section_audience`** |
| `get_field('section_audience', 206)` | **`true`** |

Вывод: штатный `default_value = 1` работает — метаданные реально записываются в БД при обычном сохранении новой записи, отдельные хуки/временные конфигурации не потребовались.

5. **Conditional Display:** для черновика `is_true` скрывал блок (Pro разрешает ACF-поля только публично доступным записям — `class-kadence-blocks-pro-dynamic-content.php:3057`, `is_post_publicly_viewable()`). После перевода тестовой записи в `publish` (для теста): `is_true` → **VISIBLE**, `is_false` → hidden. На рабочие города (все `publish`) это ограничение не влияет.
6. Временная запись удалена навсегда (`wp_delete_post(206, true)`): остатков нет — `post_name LIKE 'e6b-test-%'` = 0, метаданных/ревизий 206 = 0, `yc_city` = 20 (20 publish), в каталоге упоминаний `e6b-test` — 0.

---

## 5. Backfill 19 городов

- Москва (13) — **не трогалась** (осталась `1`).
- Для остальных 19 опубликованных `yc_city` выполнено `update_field('section_audience', 1, $id)` (штатная ACF-запись: значение + служебная ссылка на ключ поля), по одному вызову на город.
- `post_modified` городов **не менялся** (проверено по каждому: `post_modified_unchanged = YES`).
- Прочие поля и метаданные не затрагивались (диф — §9).

---

## 6. Состояние всех 20 городов после backfill

| ID | Город (slug) | Мета | Значение | `_section_audience` | `get_field` | `is_true` | `is_false` | PHP-секция |
|---|---|---|---|---|---|---|---|---|
| 13 | moskva | YES | 1 | ✓ | true | VISIBLE | hidden | ON |
| 14 | sankt-peterburg | YES | 1 | ✓ | true | VISIBLE | hidden | ON |
| 15 | krasnodar | YES | 1 | ✓ | true | VISIBLE | hidden | ON |
| 16 | ekaterinburg | YES | 1 | ✓ | true | VISIBLE | hidden | ON |
| 17 | novosibirsk | YES | 1 | ✓ | true | VISIBLE | hidden | ON |
| 18 | nizhniy-novgorod | YES | 1 | ✓ | true | VISIBLE | hidden | ON |
| 19 | kazan | YES | 1 | ✓ | true | VISIBLE | hidden | ON |
| 20 | samara | YES | 1 | ✓ | true | VISIBLE | hidden | ON |
| 21 | chelyabinsk | YES | 1 | ✓ | true | VISIBLE | hidden | ON |
| 22 | rostov-na-donu | YES | 1 | ✓ | true | VISIBLE | hidden | ON |
| 23 | ufa | YES | 1 | ✓ | true | VISIBLE | hidden | ON |
| 24 | voronezh | YES | 1 | ✓ | true | VISIBLE | hidden | ON |
| 25 | volgograd | YES | 1 | ✓ | true | VISIBLE | hidden | ON |
| 26 | perm | YES | 1 | ✓ | true | VISIBLE | hidden | ON |
| 27 | krasnoyarsk | YES | 1 | ✓ | true | VISIBLE | hidden | ON |
| 28 | vladivostok | YES | 1 | ✓ | true | VISIBLE | hidden | ON |
| 29 | khabarovsk | YES | 1 | ✓ | true | VISIBLE | hidden | ON |
| 30 | tyumen | YES | 1 | ✓ | true | VISIBLE | hidden | ON |
| 31 | saratov | YES | 1 | ✓ | true | VISIBLE | hidden | ON |
| 32 | tolyatti | YES | 1 | ✓ | true | VISIBLE | hidden | ON |

Итого: **20 / 20** — мета существует, значение `1`, ссылка на ключ поля корректна, `get_field` → `true`, PHP-секция ON. Распределение: `1` → **20**.

---

## 7. Результат Conditional Display

Изолированный серверный тест (`do_blocks()` в CLI, без записи в БД; блок — `kadence/rowlayout` с условием по `acf_meta|section_audience` и маркером внутри) для **каждого** из 20 городов:

| Условие | Результат (все 20 городов) |
|---|---|
| `compare: is_true` | **VISIBLE** (20/20) |
| `compare: is_false` | **hidden** (20/20), 0 байт — пустой оболочки нет |

Element 128 **не расширялся** (условия — `ids:[13]`); для остальных 19 городов проверка выполнена в CLI-контексте записи, без изменения условий Element. Случай «0 → скрыто» подтверждён в E6.0 (симуляция `0` через `acf/load_value` в памяти) и в E6-B на тестовой записи до публикации (мета отсутствовала → `is_true` скрывал).

---

## 8. Совместимость с будущим импортом

- **Импортёр городов в проекте отсутствует:** в теме нет кода импорта (совпадения «import» в `inc/*.php` — только комментарии, не относящиеся к делу), среди плагинов импортёра нет (`advanced-custom-fields`, `child-theme-configurator`, `cyr2lat`, `kadence-blocks`, `kadence-blocks-pro`, `kadence-pro`, `kurier-calculator`, `seo-by-rank-math`). Массовой загрузки городов сейчас нет.
- **Требование для будущего импорта (зафиксировано; импортёр не создавался):** при создании/обновлении записи `yc_city` из таблицы/CSV записывать `section_audience = 1` (и `_section_audience = 'field_yk_section_audience'`), **если в источнике явно не задано отключение** (`0`).
- При создании города **вручную** в редакторе значение `1` проставляется автоматически (`default_value = 1`, §4).
- При **программном** создании города (`wp_insert_post`, WP-CLI, REST без ACF-метабоксов) метаданные не создаются — импортёр/скрипт должен явно вызывать `update_field('section_audience', 1, $id)` (или писать обе строки метаданных).


---

## 9. Список изменённых файлов и метаданных

| Объект | Изменение |
|---|---|
| `wp_postmeta`: 19 городов (ID 14–32, кроме 13) | **+38 строк**: по 2 на город — `section_audience = '1'` и `_section_audience = 'field_yk_section_audience'` (meta_id 599…636) |
| Всего метаданных 20 городов | 188 → **226** строк; изменённых существующих строк — **0**, исчезнувших — **0** |
| `wp_posts` (города) | не изменялись (`post_modified` не обновлялся) |
| `wp_posts` ID 206 (временная запись E6-B) | создана (draft), сохранена из редактора, переведена в publish для теста условия, **удалена навсегда** — следов нет |
| `wp_posts` ID 128 (Element 128) | **не изменялся** |
| `inc/acf-schema.php` | **не изменялся** (`default_value = 1` уже был установлен) |
| PHP / CSS / JS, маршрутизация, `audience.php`, тексты Audience | не изменялись |
| Прочие переключатели (`section_steps`, `section_local`, `section_calculator`, `section_formats`, `section_how_work`, `section_conditions`, `section_faq`, `section_final_cta`) | не изменялись (по 1 строке — только Москва) |

---

## 10. Контрольные суммы и проверки

| Объект | Значение |
|---|---|
| Element 128 `post_content` | 99 224 Б, `sha256 dd4dec536ca38bc629ef5cae3c1da7ad544a06e04f28c95d0ed268e1cfb4f45e`, `publish`, `post_modified_gmt 2026-12-25 19:01:38`, 264 блока, 9 мета-строк |
| Условия Element 128 | `[{"rule":"singular|yc_city","select":"ids","ids":[13]}]` |
| `inc/acf-schema.php` | 33 297 Б, `sha256 e7b38d95669b5b3c88c89a47361be502d6c692e09a067f94e68b66b537758930` (без изменений) |
| `default_value` поля | `1` (файл и `acf_get_field`) |
| `section_audience` | `1` → **20** городов |
| `_section_audience = field_yk_section_audience` | **20** строк |
| Метаданные 20 городов | **226** строк (после backfill) |
| Фронт | Москва 200, Казань 200, каталог 200 (101 ссылка на города, упоминаний `e6b-test` — 0) |
| `logs/php/error.log` | только прежние CLI-предупреждения (`php_imagick.dll`, «Module mysqli is already loaded»); веб-ошибок нет |

---

## 11. Резервная копия E6-B

Каталог: `C:\Users\user\Local Sites\ya-kurier\_backup_astra_m5_2_e6b_20261226_100350\` (вне webroot и Git; резерв E6-A не перезаписывался).
Архив: `_backup_astra_m5_2_e6b_20261226_100350.zip` — 15 702 Б, `sha256 b68431fc632b63bd74b7aef2f4f0e693777c214704cc5bb948cbe7719b2040d9`.

| Файл | Байт | SHA-256 |
|---|---:|---|
| `acf-schema.php` | 33 297 | `e7b38d95669b5b3c88c89a47361be502d6c692e09a067f94e68b66b537758930` |
| `section-audience-field.json` | 1 299 | `a5fdccc0ac35d86a2f2d46781ab8af1c0d373f7964e6fa412100240c8bc33d15` |
| `yc-city-section-audience-before.json` | 5 554 | `ed72c96d1e0c29289150dee220a79533847042b9bbee1a69cc38642696be7a02` |
| `yc-city-postmeta-before.json` (188 строк) | 55 368 | `c1389e1c521bab0e1f09a9f7af60fc59885ee3885ecc33696d4ebf8a789f0e49` |
| `RESTORE.md` | 3 938 | `8c7afdf664318dcfc08cc29e91748204f694c66484faee93d778938b65172a67` |
| `SHA256SUMS.txt` | 450 | — |

Проверка: каталог — **5 / 5 сумм OK**; ZIP распакован (6 файлов: 5 + `SHA256SUMS.txt`) — **5 / 5 OK**, `bad = 0`.
`RESTORE.md` содержит процедуру откатa: удалить `section_audience` и `_section_audience` у всех городов, кроме Москвы (ID 13), либо восстановить все 188 строк из `yc-city-postmeta-before.json`.

---

## 12. Подтверждение неизменности Element 128 и других ACF-полей

- **Element 128:** `sha256 dd4dec53…4f45e`, 99 224 Б, `publish`, 264 блока, 9 мета-строк, условие `ids:[13]` — **без изменений**; Gutenberg Element 128 не открывался.
- **`inc/acf-schema.php`** — без изменений; новые поля и группы не создавались; единственное затронутое поле — `section_audience` (только значения метаданных у 19 городов).
- **Прочие ACF-поля городов:** из 188 строк «до» — изменённых **0**, удалённых **0**; добавлены только `section_audience` + `_section_audience` у 19 городов.
- Тексты Audience, `audience.php`, CSS/JS/PHP, маршрутизация, медиатека — не изменялись.
- Автосохранения и ревизии не удалялись (единственное удаление — временная тестовая запись 206 вместе со своими метаданными).

---

## 13. Заключение

**PASS** — существующие 19 городов получили `section_audience = 1` (Москва уже была `1`), все 20 городов дают `get_field = true` и корректное поведение Conditional Display (`is_true` → показ, `is_false` → скрытие без пустой оболочки); новые записи городов при обычном сохранении в редакторе автоматически получают `section_audience = 1` (штатный `default_value = 1`, подтверждено тестом с реальной записью метаданных в БД).

Ограничения и примечания:

1. При **программном** создании города (без редактора) метаданные не пишутся — будущий импортёр должен явно задавать `section_audience = 1` (требование зафиксировано, §8).
2. Conditional Display в Pro разрешает ACF-поля только **публично доступным** записям (`is_post_publicly_viewable`, `class-kadence-blocks-pro-dynamic-content.php:3057`): у черновиков/неопубликованных городов условие считается пустым. На рабочие города (все `publish`) не влияет.
3. `default_value = 1` уже присутствовал в схеме — файл `acf-schema.php` не менялся.

**E6-C не начат.**

