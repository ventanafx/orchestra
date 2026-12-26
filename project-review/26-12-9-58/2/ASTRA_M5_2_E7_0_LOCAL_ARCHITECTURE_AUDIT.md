# ASTRA M5.2 — E7.0. READ-ONLY АУДИТ АРХИТЕКТУРЫ LOCAL

- **Дата:** 2026-12-26
- **Режим:** READ-ONLY (чтение файлов, `SELECT`, CLI-рендер `do_blocks()` с подстановкой ACF в памяти, анонимные Playwright viewport-замеры)
- **Объект:** секция Local («Особенности работы в городе») — Element 128 (Москва), `template-parts/city/local.php` (19 городов), ACF-поля Local, изображения 13/14/19/20.webp, уведомление
- **Источники:** `local.php`; `inc/acf-schema.php`; Element 128 (БД); `inc/sections.php`; `single-yc_city.php`; `page-city-sections.php`; `inc/m51-moscow-routing.php`; `inc/assets.php`; `yk_city_field()/yk_city_field_html()/yk_city_lines()/yk_city_has_local_data()` (`inc/template-tags.php`); `yk_astra_city_local_image_id()/yk_astra_city_img()/yk_astra_city_icon()`; CSS `astra-city.css` + `astra-city-blocks.css`; `ASTRA_M5_2_CITY_COMPONENT_MAP_FINAL.md` §4.9; `DESIGN_SYSTEM_SPEC.md` §7.8; Skills проекта (активированы в этой сессии на E5-A)

---

## 1. Фактическая маршрутизация Local

| Город | Маршрут | Реализация Local | На фронте |
|---|---|---|---|
| **Москва (13)** | `inc/m51-moscow-routing.php` → `single.php` Kadence → `replace_single_content` → **Element 128** | `kadence/rowlayout` `128_a65213-eb`, `className:"yk-city-section yk-city-local"`, `kbVersion:2`, `kadenceConditional` = `acf_meta\|section_local is_true` → 2 колонки: **кол. 1** = `core/group.yk-city-panel.yk-city-local__content` → `kadence/dynamichtml` (`uniqueID 128_m516`, `acf_meta\|city_local_requirements`); **кол. 2 — пустая** (963 Б, 5 блоков, строки 794–804) | **PRESENT** (`.yk-city-local`, 1200×2737 на 1440) |
| **Казань (19), Новосибирск (17), остальные 18** | `single-yc_city.php` → `page-city-sections.php` → `yk_render_city_sections()` → `inc/sections.php` (`'local' => ['order'=>9,'partial'=>'local','toggle'=>'section_local','has_data'=>'yk_city_has_local_data']`) → `template-parts/city/local.php` | PHP-партиал: `section.yk-astra-city-section.yk-astra-city-local` (иллюстрация `aspect-ratio 3.4` + уведомление `.yk-astra-city-notice` + 8A HTML **или** fallback H2 + 4 списка 8B) | **ABSENT** — у 19 городов нет данных Local → `yk_city_has_local_data()` = false → секция не выводится (проверено: на Казани в HTML нет ни `.yk-astra-city-local`, ни Element-разметки) |

- Комментарий в `local.php` («Not connected to the frontend yet… single-yc_city.php still renders the legacy template») — **устарел**: реестр подключён (`functions.php:37`), секции рендерятся через `yk_render_city_sections()`; `local.php` — действующая реализация 19 городов (когда появятся данные).
- **`section_local`:** мета `'1'` есть **только у Москвы**; у 19 городов мета **отсутствует** (`yk_city_field_bool(..., default true)` → в PHP-маршруте секция считалась бы включённой, но её скрывает `has_data`). В Element условие `is_true` при отсутствии меты дало бы скрытие (см. §5–6).
- **Почему в Element только Dynamic HTML:** московская секция — промежуточная реализация: перенесён только 8A-текст (в белой панели `.yk-city-panel`), а иллюстрация, уведомление, fallback-H2 и четыре списка 8B не переносились. Плюс дефект компоновки: в Row Layout нет `columns`/`colLayout`, вторая колонка пустая, у колонок нет `kbVersion` (FINAL §4.9, «дефект старого Local»).

---

## 2. Сравнение Element 128 и `local.php`

| Аспект | Element 128 (Москва, сейчас) | `local.php` (эталон) |
|---|---|---|
| Иллюстрация | **нет** | `yk_astra_city_local_image_id()` → `yk_astra_city_img()` (`.yk-astra-city-local__img`, `aspect-ratio:3.4`, radius 26, `mix-blend-mode:multiply`) |
| Уведомление | **нет** | `.yk-astra-city-notice` (иконка `info` + общий текст), `margin-bottom:28` |
| Заголовок H2 | берётся **из поля** 8A (в WYSIWYG есть свой H2 «Особенности работы курьером в Москве») | 8A H2 из поля; если 8A пуст — fallback `h2` «Особенности работы курьером в вашем городе» |
| Списки 8B (4 поля) | **нет** | `h3` (ACF-label) + `ul.yk-astra-city-list--bullets` (по каждому непустому полю) |
| Условие показа | `section_local is_true` | `has_data` (`yk_city_has_local_data`: 8A или любой из 4 списков) + переключатель `section_local` |
| Пустое состояние | если поле пусто → `dynamichtml` пуст, **панель `.yk-city-panel` остаётся** (пустая белая карточка) | `return;` до вывода разметки → секции нет вообще |
| Компоновка | 2 колонки (вторая пустая) → контент зажат в **584 px** на 1440 | одна колонка `.yk-astra-wrap` (ширина секции) |
| Стили HTML из ACF | типографика из слоя `.yk-city-page` (замер: h2 44 px, h3 26 px, цвет `#1a202c`) | `.yk-astra-city-local__html` (h2 до 46, h3 24, p 17/1.65, `max-width:880`, muted-цвет, зелёные маркеры) |
| Классы-обёртки | `.yk-city-panel.yk-city-local__content` (белая, рамка `#e3e4dc`, радиус 34, padding `clamp(22px,3.6vw,56px)`) | `.yk-astra-city-local` + `__art`/`__html` |

Совпадает только текст 8A (тот же `city_local_requirements`).

---

## 3. Таблица заполненности ACF по всем 20 городам

| ID | Город (slug) | `section_local` | `city_data_verified` | `city_local_requirements` (WYSIWYG) | `city_features` | `popular_areas` | `transport_features` | `local_examples` |
|---|---|---|---|---|---:|---:|---:|---:|
| **13** | moskva | **1** | meta есть, значение **пустое** | **6 658 Б** | 0 | 0 | 0 | 0 |
| 14 | sankt-peterburg | нет меты | нет меты | 0 | 0 | 0 | 0 | 0 |
| 15 | krasnodar | нет меты | нет меты | 0 | 0 | 0 | 0 | 0 |
| 16 | ekaterinburg | нет меты | нет меты | 0 | 0 | 0 | 0 | 0 |
| 17 | novosibirsk | нет меты | нет меты | 0 | 0 | 0 | 0 | 0 |
| 18 | nizhniy-novgorod | нет меты | нет меты | 0 | 0 | 0 | 0 | 0 |
| 19 | kazan | нет меты | нет меты | 0 | 0 | 0 | 0 | 0 |
| 20 | samara | нет меты | нет меты | 0 | 0 | 0 | 0 | 0 |
| 21 | chelyabinsk | нет меты | нет меты | 0 | 0 | 0 | 0 | 0 |
| 22 | rostov-na-donu | нет меты | нет меты | 0 | 0 | 0 | 0 | 0 |
| 23 | ufa | нет меты | нет меты | 0 | 0 | 0 | 0 | 0 |
| 24 | voronezh | нет меты | нет меты | 0 | 0 | 0 | 0 | 0 |
| 25 | volgograd | нет меты | нет меты | 0 | 0 | 0 | 0 | 0 |
| 26 | perm | нет меты | нет меты | 0 | 0 | 0 | 0 | 0 |
| 27 | krasnoyarsk | нет меты | нет меты | 0 | 0 | 0 | 0 | 0 |
| 28 | vladivostok | нет меты | нет меты | 0 | 0 | 0 | 0 | 0 |
| 29 | khabarovsk | нет меты | нет меты | 0 | 0 | 0 | 0 | 0 |
| 30 | tyumen | нет меты | нет меты | 0 | 0 | 0 | 0 | 0 |
| 31 | saratov | нет меты | нет меты | 0 | 0 | 0 | 0 | 0 |
| 32 | tolyatti | нет меты | нет меты | 0 | 0 | 0 | 0 | 0 |

**Итоги инвентаризации:**
- Заполнено **только у Москвы** и **только WYSIWYG** `city_local_requirements` (6 658 Б). Четыре списка 8B пусты **у всех 20 городов**.
- Городов «только с WYSIWYG» — 1 (Москва); «только со списками» — 0; с несколькими источниками — 0; со всеми пятью пустыми — **19**.
- `local_faq_question_1..3` / `local_faq_answer_1..3`: по 1 строке (Москва), **все значения пустые**.
- Значения не изменялись (только чтение).

---

## 4. Назначение и структура пяти основных полей

| Поле | Тип | Назначение | Фактическое использование |
|---|---|---|---|
| `city_local_requirements` | `wysiwyg` | основной редакционный HTML-блок 8A (свои H2/H3/абзацы/списки) | читается `yk_city_field_html()` (`wp_kses_post`, allow-list `yk_city_html_fields`); в Element — `kadence/dynamichtml`; в PHP — `.yk-astra-city-local__html` |
| `city_features` | `textarea` (`new_lines: ''`) | «Особенности города» — один пункт на строку | `yk_city_field()` + `yk_city_lines()` → `h3` (label) + `ul` |
| `popular_areas` | `textarea` | «Популярные районы» | то же |
| `transport_features` | `textarea` | «Особенности транспорта» | то же |
| `local_examples` | `textarea` | «Местные примеры» | то же |
| `section_local` | `true_false` | переключатель секции (default 1) | PHP: `yk_city_section_is_enabled('local')`; Element: `kadenceConditional is_true` |
| `city_data_verified` | `true_false` | статус проверки локальных данных | **на фронте не используется** (только схема + комментарий в `local.php`); значение пустое |

**Структура московского 8A (6 658 Б):** H2 ×1 («Особенности работы курьером в Москве»), H3 ×6 («КИС «АРТ»: что это и кого касается», «Внешний вид и экипировка», «Велосипед и СИМ: техника и скорость», «Автомобиль: предсменный осмотр», «Кто проверяет и какая бывает ответственность», «Курьерский центр и помощь»), P ×1, UL ×6, LI ×18, ссылок `<a>` — 0, `<strong>` — 0. Т.е. заголовок секции — **внутри поля** (fallback-H2 не нужен, пока поле заполнено).


---

## 5. Поведение пустых данных

**Требуемое поведение (задание §5):** `section_local=0` → секция скрыта; `section_local=1` + все пять полей пусты → секция скрыта полностью; `section_local=1` + хотя бы одно поле заполнено → показываются только заполненные части.

**Что умеет Kadence Conditional Display** (проверено по коду `class-kadence-blocks-pro-dynamic-content.php`, строки 599–649):
- один блок = один список условий `conditions[]` и **одна логика на весь список**: `logic: "AND"` (все) или `logic: "OR"` (любое) — **вложенных групп нет**;
- сравнения: `not_empty` → `! empty( get_content() )`, `is_empty` → `empty(...)`, `is_true` → `$v == true`, `is_false` → `$v == false` и др.;
- скрытие — серверное: `render_block` возвращает `''` (скрытый блок не попадает в HTML);
- **одним условием** сочетание «`section_local` = 1 **И** хотя бы одно из 5 полей непусто» **не выражается** (нужны AND + OR одновременно).

**Изолированный тест** (CLI `do_blocks()`, значения ACF подменялись в памяти через `acf/load_value`, БД не изменялась):

| Сценарий | A. Двухуровневый: ряд `AND[section_local is_true]` → колонка `OR[5 × not_empty]` | B. Одноуровневый: ряд `OR[5 × not_empty]` (вариант FINAL) | C. Как сейчас в Element: ряд `AND[section_local is_true]` |
|---|---|---|---|
| Москва, реальные данные (`section_local=1`, 8A заполнен) | **видно** (2 702 Б) | **видно** (2 563 Б) | **видно** (2 563 Б) |
| `section_local=1`, все 5 полей пусты (симуляция) | маркер скрыт, но **оболочка осталась**: 991 Б (235 Б HTML + 756 Б inline-CSS): `<div class="kb-row-layout-wrap …"><div class="kt-row-column-wrap kt-has-1-columns …"></div></div>` | **скрыто полностью — 0 Б**, оболочки нет | **видно** (2 563 Б) — пустая секция |
| `section_local=0`, данные есть (симуляция) | **скрыто** (0 Б) | **видно** (2 563 Б) — переключатель игнорируется | **скрыто** (0 Б) |

Выводы:
1. **Вариант A** удовлетворяет всем трём требованиям по видимости контента, но в случае «включено, данных нет» оставляет **пустую обёртку Row Layout** (235 Б HTML + inline-CSS; визуально — отступы 88/52/52). Убирается **одним CSS-правилом** в скоупе секции: `.yk-city-local:not(:has(.wp-block-kadence-column)) { display: none; }` (современные браузеры, `:has()`).
2. **Вариант B** (рекомендация FINAL §4.9 — условие по данным) даёт **полное отсутствие разметки** (0 Б) при пустых данных, но **не реагирует на `section_local=0`**.
3. **Вариант C** (как сейчас) оставляет пустую панель при пустом поле — не годится.
4. «AND+OR одним условием» в Kadence нет; PHP/JS-обходы не требуются — достаточно двухуровневых условий (+ CSS для оболочки) **или** одноуровневого OR по данным.

---

## 6. Состояние `section_local`

| Проверка | Результат |
|---|---|
| Поле | `field_yk_section_local`, `group_yk_city_sections`, `true_false`, default **1**, UI «Да/Нет» |
| Значения в БД | `'1'` — **только Москва (13)**; у 19 городов **мета отсутствует** |
| PHP-маршрут | `yk_city_section_is_enabled('local', $city)` → `yk_city_field_bool(..., default true)` → при отсутствии меты ON; фактически секцию скрывает `has_data` (`yk_city_has_local_data` false у 19) |
| `get_field('section_local', $id)` при отсутствии меты | `null` → в Kadence `is_true` = false → **скрытие** (как в E6.0/E6-B для `section_audience`) |
| Element 128 | условие `acf_meta\|section_local is_true` на внешнем Row Layout (только Москва) |

**Следствие для E7:** если в E7 условие `section_local is_true` оставить/добавить, то у 19 городов без меты секция будет скрыта — сейчас это совпадает с фактическим отсутствием данных, но при появлении данных у города без меты секция не покажется. Для предсказуемости нужен **backfill `section_local = 1` для 19 городов** (по образцу E6-B для `section_audience`) — отдельным согласованным шагом.


---

## 7. Решение для Dynamic HTML / WYSIWYG (`city_local_requirements`)

- **Механизм:** `kadence/dynamichtml` (`field:"post|post_custom_field"`, `metaField:"acf_meta|city_local_requirements"`) — уже используется в Element 128 (`uniqueID 128_m516`) и подтверждён на московском фронте: 7 заголовков (H2 + 6 H3) и 18 пунктов списков выводятся как HTML, форматирование сохраняется.
- **Пустое значение:** `dynamichtml` при пустом поле **не выводит ничего** (проверено в E4/E5/E6-B) → пустых обёрток нет.
- **Дублирование H2:** московский 8A содержит **свой H2** («Особенности работы курьером в Москве»). Поэтому статический H2 секции в Element должен выводиться **только при пустом поле** — `kadence/advancedheading` (level:2) с `kadenceConditional: acf_meta|city_local_requirements is_empty` (паттерн E5). Текст из WYSIWYG в блоки не переносится — контент остаётся в ACF города.
- **Безопасность:** в PHP-маршруте значение проходит `wp_kses_post()` (`yk_city_field_html()`); в Element — прямой вывод ACF WYSIWYG (как уже сделано для московского Local); отдельной санитизации у `dynamichtml` нет — существующее поведение, риск отмечен в §15.
- **Совместимость:** поле пусто у 19 городов → блок ничего не выведет; H2-заглушка покажет общий заголовок (если у города появятся только списки 8B).

---

## 8. Решение для четырёх textarea-списков

**Проблема:** `city_features`, `popular_areas`, `transport_features`, `local_examples` — `textarea` с `new_lines: ''` (plain text, один пункт на строку). `kadence/dynamichtml` выводит значение как есть, а в HTML переводы строк схлопываются в пробел → все пункты сольются в одну строку. Преобразовать строки в маркированный список средствами Kadence (без PHP/JS) **нельзя**: `core/list` статический; `kadence/iconlist`/`listitem` — динамика только через Repeater (ACF Free его не имеет); у `dynamichtml` нет опции «строки → список».

| Вариант | Плюсы | Минусы |
|---|---|---|
| **1. CSS `white-space: pre-line`** на `dynamichtml` (скоуп секции) | 0 PHP/JS, пункты идут отдельными строками | **нет маркеров и семантики списка** |
| **2. Сменить `new_lines` у 4 полей** на `wpautop`/`br` (правка ACF-схемы) | каждая строка — `<p>`/`<br>`, читаемо | всё равно не список; **изменение ACF-схемы** (согласование), влияет на PHP-маршрут (`yk_city_lines()` начнёт видеть `<br>`) |
| **3. Небольшой PHP-хелпер** (шорткод «строки → `<ul><li>`», как `yk_city_lines()`) | полноценный список, паритет с PHP-маршрутом | **кастомный PHP** — требует отдельного разрешения (в E7 запрещён) |
| **4. Отложить списки** (в E7 не выводить) | 0 рисков, данные остаются в ACF | 8B не показывается (сейчас пусто у всех 20 городов) |

**Факт:** ни у одного из 20 городов списки не заполнены → E7 может быть выполнен **без них** без потери отображаемых данных. Выбор варианта — за ChatGPT/владельцем.


---

## 9. Карта изображений и Media Library

`yk_astra_city_local_image_id($city)` (в `inc/astra-city.php`) — карта по **slug**:

| Город | id (файл) | Attachment | Файл темы `assets/astra/img/` | Uploads | Совпадение |
|---|---|---|---|---|---|
| **moskva** | **14** (`14.webp`) | **75** | 129 780 Б, `fbde7f071c…` | 129 780 Б | **IDENTICAL** |
| kazan | 19 (`19.webp`) | **80** | 113 954 Б, `66936b043f…` | 113 954 Б | **IDENTICAL** |
| novosibirsk | 20 (`20.webp`) | **81** | 120 878 Б, `5285bc94bd…` | 120 878 Б | **IDENTICAL** |
| остальные 17 | 13 (`13.webp`) | **74** | 140 784 Б, `896006ea9c…` | 140 784 Б | **IDENTICAL** |

- В PHP-партиале изображение выводится `yk_astra_city_img($id, '', 'yk-astra-city-local__img')` — **файлы темы**, не медиатека (как в Audience).
- В Media Library есть **идентичные** файлы (74/75/80/81, 960×960 по `yk_astra_home_image_size`, alt пуст) → перевод на нативный `kadence/image` возможен (для Москвы — `id:75`).
- **Важно:** карта «город → изображение» зашита в PHP по slug; **ACF-поля для иллюстрации Local нет**. В общем шаблоне (после расширения на другие города) понадобится либо новое ACF-поле `city_local_image` (image), либо согласованная карта/фильтр. Сейчас Element работает только для Москвы → `id:75`.
- CSS: `.yk-astra-city-local__img { aspect-ratio: 3.4; object-fit: cover; object-position: center 60%; border-radius: 26px; mix-blend-mode: multiply }`, на ≤760 `aspect-ratio: 1.65`. В Kadence: `kadence/image` с `ratio`/`useRatio` (или CSS) + `borderRadius:26`.
- В текущем московском Element **изображения Local нет** (`imgs = 0` на 1440/768/390).

---

## 10. Информационное уведомление

- Текст **общий** (зашит в `local.php`): «Условия сервиса и городские требования меняются. Перед подачей заявки откройте правила сервиса и базу знаний и сверьте условия на текущую дату.»
- Разметка: `.yk-astra-city-notice` (flex, gap 12, padding 18/22, radius 16, фон `--yk-astra-blue #e2edff`, 16/1.5, ink) + inline-SVG иконки `info` (`yk_astra_city_icon('info')`), `margin: 0 0 28px`.
- **Когда не показывается:** в PHP-партиале `return` при отсутствии данных происходит **до** вывода разметки → при скрытой Local уведомление не выводится (у Казани секции нет вовсе). В Element уведомления **сейчас нет**.
- Для E7: уведомление — статический общий блок (живёт в Element один раз, не в ACF), внутри секции → скрывается вместе с ней. Иконку можно сделать `kadence/icon` + `single-icon` (используется в проекте) либо оставить CSS-деталью.

---

## 11. Поля Local FAQ и `city_data_verified`

| Поле | Где используется | Вывод |
|---|---|---|
| `local_faq_question_1..3` / `local_faq_answer_1..3` | `yk_city_local_faq()` (`inc/template-tags.php:317`) → **`template-parts/city/faq.php:76-77`** (пары добавляются в общую секцию **FAQ**), а также `yk_city_has_faq()` | **относятся к FAQ, не к Local**; все 6 полей пусты у всех городов (по 1 пустой строке у Москвы) |
| `city_data_verified` | только определение в `acf-schema.php` и комментарий в `local.php` | **на фронтенде не используется**; у Москвы строка есть, значение пустое; у 19 — меты нет |

Вывод: оба набора **вне E7** — Local FAQ остаются частью секции FAQ (переносить в Local не нужно), `city_data_verified` в композицию Local не включать.

---

## 12. Визуальные замеры 1440 / 768 / 390 (анонимно, viewport-скриншоты после прокрутки)

**Москва (Element, `128_a65213-eb`):**

| Показатель | 1440×900 | 768×1024 | 390×844 |
|---|---|---|---|
| Секция (w×h) | 1200 × 2737 | 680 × 4442 | 310 × 4489 |
| Панель `.yk-city-panel` | 584 × 2689 (белая, радиус 34, padding ≈51.8) | 324 × 4394 (радиус 34, padding ≈27.6) | 310 × 4409 (радиус 24, padding 22) |
| Заголовков | 7 (H2 + 6 H3 из WYSIWYG) | 7 | 7 |
| Списки (`ul` → пунктов) | 3, 3, 4, 2, 4, 2 (18) | то же | то же |
| Изображения Local | **0** | **0** | **0** |
| Уведомление | **0** | **0** | **0** |
| H2 (из 8A) | 44 px, `#1a202c` | 28 px | 28 px |
| H3 (из 8A) | 26 px, `#1a202c`, margin-top 0 | 20 px | 20 px |
| Overflow X | 0 | 0 | 0 |
| Стыки (Audience→Local / Local→FAQ) | 88 / **−1** | 53 / **0** | 52 / 0 |

**Казань:** секции Local нет на всех трёх ширинах (ни Element-, ни PHP-разметки) — соответствует отсутствию данных.

**Наблюдения (не исправлять в E7.0):** на 1440/768 контент зажат в половину ширины (вторая колонка Row Layout пустая); нет иллюстрации, уведомления; заголовки H2/H3 из WYSIWYG имеют цвет `#1a202c` (палитра Kadence `palette3`), а не `--yk-astra-ink #1d211f`; стык Local→FAQ на 1440 = −1 px (унаследовано, как в E5-E).

Скриншоты: `_screenshots_astra_m5_2_e7_0_20261226/local_moscow_{1440,768,390}.png`, `no_local_kazan_{1440,768,390}.png`.


---

## 13. Рекомендуемое дерево Kadence Blocks (E7)

Основа — FINAL §4.9 (с исправлением дефекта: панель на колонке, т.к. `.yk-city-page .kb-row-layout-wrap` гасит фон/рамку Row Layout — опыт E1–E6):

```
kadence/rowlayout { uniqueID:128_e7a101-01, className:"yk-city-local", columns:1, colLayout:"equal",
                    maxWidth:1240, inheritMaxWidth:false, bgColor:"#faf9f5", padding 0, margin 88/52/52,
                    kadenceConditional: AND [ acf_meta|section_local is_true ] }        ← переключатель
└── kadence/column { uniqueID:…-02, background:"#ffffff", border: 1px #e3e4dc, borderRadius:34 (24 mobile),
        padding 56 / tablet 38 / mobile 24-19, kbVersion:2,
        kadenceConditional: OR [ city_local_requirements not_empty,
                                 city_features not_empty, popular_areas not_empty,
                                 transport_features not_empty, local_examples not_empty ] }   ← «есть данные»
    ├── kadence/column { …-03, vsmobile:true } → kadence/image { id:75, sizeSlug:"full", borderRadius:26 }
    ├── kadence/column { …-04, background:"#e2edff", radius 16, padding 18/22, margin-bottom 28 }
    │       └── [ иконка kadence/icon + single-icon "info" ] + advancedheading p (16/1.5) — общее уведомление
    ├── kadence/advancedheading (level:2, 46/31/31, #1d211f)  «Особенности работы курьером в вашем городе»
    │       + kadenceConditional: AND [ acf_meta|city_local_requirements is_empty ]   ← fallback-H2
    ├── kadence/dynamichtml { acf_meta|city_local_requirements }   ← 8A: H2/H3/p/ul (моск. H2 внутри поля)
    └── [опционально, вариант 1/3 из §8] 4 × ( advancedheading level:3 «label» + dynamichtml { acf_meta|city_features | … } )
              — каждый блок с условием not_empty по своему полю
```

- Двухуровневые условия: переключатель — на внешнем Row Layout, «есть данные» — на колонке-панели (`logic:"OR"` по 5 полям).
- Пустая оболочка (когда `section_local=1`, а данных нет) — скрывается CSS-правилом `.yk-city-local:not(:has(.wp-block-kadence-column)) { display:none; }` (см. §5).
- H2 из 8A не дублируется: fallback-H2 показывается только при пустом поле.

---

## 14. Адаптивность и CSS

**Нативно (атрибуты Kadence):** `columns:1`, `maxWidth:1240`, `inheritMaxWidth:false`, `padding/tabletPadding/mobilePadding` (56/38/24-19), `border`/`borderRadius`/`mobileBorderRadius` (34/24), `margin` 88/52/52, цвета панели/уведомления, `kadence/image` `borderRadius:26`, `ratio`/`useRatio` или CSS для `aspect-ratio:3.4` (≤760 — 1.65), скрытие иллюстрации на мобильном (`vsmobile:true` у обёртки-колонки/Row Layout).

**Минимальный CSS (скоуп `.yk-city-local`, новый `assets/css/city-local.css` по образцу `city-audience.css`):**
1. типографика HTML из ACF внутри `dynamichtml`: `h2` до 46 / `h3` 24 / `p` 17 c `1.65` / `ul` `max-width:880`, цвет `--yk-astra-muted`, зелёные маркеры `li::marker` — иначе HTML стилизуется общими правилами `.yk-city-page` (замер: h2 44 px, цвет `#1a202c`);
2. `aspect-ratio`/`object-position` иллюстрации (если не через `kadence/image` ratio) и `mix-blend-mode: multiply` (как в Astra);
3. правило скрытия пустой оболочки `:not(:has(.wp-block-kadence-column))` (для варианта A);
4. при выборе варианта 1 из §8 — `white-space: pre-line` для блоков-списков.

**Чек-лист адаптивности (по итогам E5-E/E6-C):** 1440 — панель на всю ширину контейнера (1200), иллюстрация сверху, HTML до 880; 768 — padding 38, панель 680; 390 — padding 24/19, радиус 24, иллюстрация скрыта (или `aspect-ratio 1.65`), overflow 0.


---

## 15. Риски и ограничения

1. **Сочетание «переключатель AND данные» одним условием не выражается** — нужен двухуровневый вариант A (+ CSS `:has()` от пустой оболочки) или одноуровневый OR по данным (FINAL) с потерей переключателя. Выбор — за ChatGPT/владельцем.
2. **`section_local` отсутствует у 19 городов** → при условии `is_true` секция у них скрыта. Сейчас это совпадает с отсутствием данных, но для будущих городов с данными нужен **backfill `section_local=1`** (как E6-B для `section_audience`).
3. **Четыре textarea-списка** не преобразуются в `<ul>` нативно (без PHP/JS) — варианты в §8; данные сейчас пусты у всех городов.
4. **Иллюстрация Local:** карта «город → id» зашита в PHP (`yk_astra_city_local_image_id`), ACF-поля для неё нет. В Element сейчас можно зафиксировать `id:75` (Москва); для 19 городов при расширении шаблона потребуется новое ACF-поле `city_local_image` (или согласованная карта/фильтр).
5. **Уведомление** — общий текст в PHP; переносится в Element как статический блок (не в ACF). При скрытой секции не показывается (в Element — внутри секции).
6. **WYSIWYG без `wp_kses_post`** в Element (как и сейчас) — риск ограничен тем, что поле правит администратор.
7. **Возможный дубль H2:** если не добавить fallback-H2 с `is_empty`, у города без 8A заголовка не будет; если добавить без условия — будет два H2 у Москвы.
8. **Текущий московский Element** содержит дефект компоновки (пустая вторая колонка, контент в 584 px) — E7 его устраняет; это изменит вид московской Local (станет полноширинной панелью с иллюстрацией и уведомлением) — согласовать как в E5/E6.
9. **19 городов** остаются на PHP-маршруте; `local.php` не изменяется; при появлении у них данных они увидят PHP-версию (иллюстрация + уведомление + списки).
10. `city_data_verified` и `local_faq_*` в E7 не включаются (вне объёма).
11. Стили HTML из ACF сейчас берутся из общих правил `.yk-city-page` (цвет `#1a202c`, h2 44 px) — при переносе типографики в `city-local.css` вид изменится осознанно (по Astra).

---

## 16. Рекомендации к реализации E7

**Однозначные ответы:**

- **Какие существующие поля использовать:** `city_local_requirements` (WYSIWYG, 8A) — основной контент; `section_local` — переключатель; четыре textarea (`city_features`, `popular_areas`, `transport_features`, `local_examples`) — опционально (см. ниже). `city_data_verified` и `local_faq_*` — **не использовать** (вне E7).
- **Нужны ли новые ACF-поля:** для текстов — **нет**. Для иллюстрации — **да, рекомендуется** `city_local_image` (image) как единственный способ сделать картинку редактируемой per-city в общем шаблоне; до его появления (Element только для Москвы) допустимо зафиксировать `id:75`.
- **Как скрывать пустые данные:** внешний Row Layout — `section_local is_true`; колонка-панель — `logic:"OR"` по 5 полям `not_empty`; пустая оболочка — CSS `.yk-city-local:not(:has(.wp-block-kadence-column)) { display:none }`. Требует backfill `section_local=1` для 19 городов. Альтернатива по FINAL (без переключателя): одноуровневый OR по данным на внешнем Row Layout (0 байт при пустых данных).
- **Как сохранить локальные изображения:** `kadence/image` с вложением из Media Library (Москва — **75** / `14.webp`; остальные — 74/80/81 по карте городов), `sizeSlug:"full"`, радиус 26, `aspect-ratio 3.4` (≤760 — 1.65); файлы не импортировать, медиатеку не менять.
- **Как реализовать общую композицию:** одна панель на `kadence/column` (фон `#fff`, рамка `#e3e4dc`, радиус 34/24, padding 56/38/24-19) внутри `kadence/rowlayout` 1240; внутри — иллюстрация, уведомление (статический общий блок), fallback-H2 (при `city_local_requirements is_empty`), `kadence/dynamichtml` c 8A; списки 8B — отдельными условными блоками, если будет выбран вариант 1/3 из §8.
- **Можно ли приступить к E7 без кастомного PHP/JS:** **да — для 8A (WYSIWYG), fallback-H2, уведомления, иллюстрации и сокрытия пустых состояний** (нативные Kadence-блоки + 1 небольшой CSS-файл в скоупе `.yk-city-local`). **Нет — для четырёх textarea-списков в виде `<ul>`**: без PHP-хелпера возможно только `white-space: pre-line` (строки без маркеров, вариант 1) либо отказ от 8B в E7 (вариант 4 — данные сейчас пусты у всех городов). Это единственный технический блокер, и он не мешает миграции 8A.

**Ограничения E7.0 (READ-ONLY):** выполнялись только чтение файлов, `SELECT`, CLI-рендер `do_blocks()` с подменой ACF в памяти, анонимные Playwright-замеры/скриншоты. Element 128, ACF-схема и значения, PHP/CSS/JS, маршрутизация, медиатека не изменялись; Gutenberg не открывался; временных объектов в БД не создавалось; автосохранения не трогались. Созданы только `_screenshots_astra_m5_2_e7_0_20261226/` и данный отчёт.

**E7 не начат.**

