# E8 precheck — комплект файлов по FAQ (запрос оркестратора)

Собрано: 2026-12-26 (локальное ~22:0x). Все файлы — **копии актуального состояния** проекта (READ-ONLY, ничего не изменялось).

## 1. Состав комплекта

| Файл | Откуда (источник) | Байт | SHA-256 |
|---|---|---:|---|
| `ASTRA_M5_2_CITY_COMPONENT_MAP_FINAL.md` | `Референс/ASTRA_M5_2_CITY_COMPONENT_MAP_FINAL.md` — утверждённая карта секций (раздел «### 4.10 FAQ» — со строки 347) | 82 835 | `6dd8aba7e5fa9152ff361e1ee32d841b2b0d9cb5f6d2a80e9e98175bab4bf36a` |
| `acf-schema.php` | `wp-content/themes/kadence-child/inc/acf-schema.php` (актуальная схема ACF) | 34 281 | `38d8b8522183827fb4cdf70cff2c0e9a52f87b96ea20d771fcf02f6fed2393ca` |
| `faq.php` | `wp-content/themes/kadence-child/template-parts/city/faq.php` — **старый PHP-FAQ городских страниц** (19 городов) | 5 026 | `e1eee46734c58fe8ba13e358dadcf5962435c0dabcd75b74620de0aada5f1b06` |
| `template-tags.php` | `…/inc/template-tags.php` — FAQ-хелперы: `yk_city_common_faq()` (Q1–Q7), `yk_city_local_faq()` (пары из ACF), `yk_city_has_faq()` | 20 820 | `42430fe099ff281f702d722ed42627619e78e8c6ac5344bf297ccd7bb394debb` |
| `sections.php` | `…/inc/sections.php` — реестр секций: запись `'faq'` (order 10, partial `faq`, toggle `section_faq`, has_data `yk_city_has_faq`) | 11 810 | `861894711ed07d8b6b072be4069f87f545a394c47d25e96878d1c95900748647` |
| `astra-city.css` | `…/assets/css/astra-city.css` — CSS старого PHP-FAQ (`.yk-astra-city-faq`, `.yk-astra-city-questions*`, `.yk-astra-city-acc*`) | 28 021 | `8e9fe598c10e0c6b2ed3ceabaf690d352fe2108ee234f450506f893fc20b88b4` |
| `astra-city-blocks.css` | `…/assets/css/astra-city-blocks.css` — CSS секций Element 128; FAQ Москвы = `core/details` → правила `.yk-city-page details…` (строки 214–260) | 8 897 | `77c2f669ad966eab0b539822a5540539b28631f83fd347944c447f4c467b022c` |
| `main.css` | `…/assets/css/main.css` — legacy-селекторы `.yk-faq*` (строки 220–1527); в текущем FAQ городов **не используются** (см. §4) | 50 972 | `3983615c4935d1e448672e02c98970eff4c294b58ee29f00da0601a67a5889f5` |
| `element-128-faq-current.html` | живая БД: секция FAQ из Element 128 (Москва) — `core/group.yk-city-section.yk-city-faq` (anchor `faq`), `core/heading` H2 + 8 × `core/details`, 18 блоков | 5 839 | `b5da4dfbae167dbfe7e883433bbfa49c12683a8ffa7e73a70fe2887c336f972e` |

## 2. Есть ли в ACF поля FAQ (ответ по `acf-schema.php`)

FAQ-специфичные поля в схеме (и других нет):

| key | name | type | где |
|---|---|---|---|
| `field_yk_section_faq` | `section_faq` | `true_false` (ui Да/Нет, default 1) | группа `group_yk_city_sections` (строка ~218) |
| `field_yk_local_faq_question_1..3` | `local_faq_question_1..3` | `text` | группа `group_yk_city_local` (строки 332, 352, 372) |
| `field_yk_local_faq_answer_1..3` | `local_faq_answer_1..3` | `textarea` (`new_lines: ''`) | группа `group_yk_city_local` (строки 341, 361, 381) |

- Общий набор Q1–Q7 — **в PHP** (`yk_city_common_faq()` в `template-tags.php`), не в ACF.
- Q8 (только Москва) — **в PHP** (`faq.php`, условие `post_name === 'moskva'`).
- `local_faq_*` — необязательные локальные пары (в E7.0/E7-B зафиксировано: пусты у всех 20 городов; в композицию Local не входят).
- Отдельного поля «вопрос/ответ» для Element-шаблона или repeater (ACF Free) — нет.

## 3. Где какой FAQ сейчас работает

| Город | Маршрут | Реализация FAQ | Разметка |
|---|---|---|---|
| Москва (13) | Kadence `single.php` → Element 128 | **Element 128**: `core/group.yk-city-faq` (anchor `faq`) + `core/heading` + 8 × `core/details` | `element-128-faq-current.html` |
| Остальные 19 | `single-yc_city.php` → `page-city-sections.php` → `yk_render_city_sections()` | **PHP-партиал** `template-parts/city/faq.php` (секция `yk-astra-city-section yk-astra-city-faq`, id `faq`; `.yk-astra-city-questions--faq`, `details.yk-astra-city-acc`) | см. `faq.php` |

## 4. Где какой CSS оформляет FAQ

| CSS-файл | Селекторы | Что оформляет |
|---|---|---|
| `astra-city.css` | `.yk-astra-city-faq`, `.yk-astra-city-questions*`, `.yk-astra-city-acc*` (упоминания `faq` — строки 685, 745, 746, 756; блок `.yk-astra-city-acc` — часть строк 306–1168, общий с Conditions) | **старый PHP-FAQ** 19 городов (`faq.php`): сетка «интро + аккордеон», маркер `+ / −` через `::after`, тело ответа |
| `astra-city-blocks.css` | `.yk-city-page details`, `> summary`, `summary::after`, `details[open]` (строки 214–260) | **FAQ Москвы в Element 128** (`core/details`): карточки-аккордеоны (фон `#fff`, рамка `1px`, радиус, padding, маркер `+ / −`) |
| `main.css` | `.yk-faq*` (строки 220–1527) | legacy-слой Stage-I; **в текущих FAQ не используется** (ни `faq.php`, ни Element 128 не содержат классов `yk-faq*`; legacy `page-city.php` использует `.yc-faq`) |

Отдельного файла `city-faq.css` (по аналогии с `city-steps.css` / `city-audience.css` / `city-local.css`) **не существует**.
Класс `.yk-city-faq` в CSS-правилах темы отдельно не описан (только как контейнер группы в Element-разметке; стили приходят от `.yk-city-page`/темы/`astra-city-blocks.css`).

## 5. Примечания

- Манифест — `MANIFEST.json` (файл, размер, SHA-256, источник).
- Ничего в проекте не изменялось; комплект — только копии/выгрузки в `orchestra/e8-faq-input/`.
