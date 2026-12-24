# ASTRA-M5.2, этап B — практический изолированный тест Hero (отчёт)

**Дата:** 24.12.2026 (UTC 09:52–10:20; локально UTC+3 — 12:52–13:20)
**Проект:** `c:\Users\user\Local Sites\ya-kurier`
**Основание:** одобренный план `ASTRA_M5_2_B_TEST_PLAN.md` (ред. 2), `ASTRA_M5_2_CITY_COMPONENT_MAP_FINAL.md` §11 (этап B).
**Разрешённый объём:** две временные черновые записи (Part 1 — `page`, Part 2 — `yc_city`), затем их удаление.
**Итоговый статус:** **PASS** (Part 1 — PASS, Part 2 — PASS; обязательные проверки выполнены, защищённые объекты не затронуты).

---

## 1. Созданные объекты (оба — `draft`, удалены после фиксации результатов)

| Часть | Объект | ID | Slug | Статус | Блоков | Примечание |
|---|---|---:|---|---|---:|---|
| Part 1 | `page` «M5.2B — Hero Test (Moscow context)» | **144** | `m5-2b-hero-test-moscow-context` | draft | 11 | meta: `_kad_post_layout=fullwidth`, `_kad_post_title=hide` |
| Part 2 | `yc_city` «M5.2B — Hero Image Test (draft)» | **145** | `m5-2b-hero-image-test-draft` | draft | 1 | в `post_content` — только `kadence/image` Dynamic |

Создание — 24.12.2026 ~09:55:40 UTC (WP-CLI, от администратора, KSES отключён); публикация не выполнялась, в меню не добавлялись. Удаление — ~10:11:57 UTC (§6).

---

## 2. Part 1 — композиция и результаты

### 2.1 Состав (как собрано)

`kadence/rowlayout` (2 колонки, `columnsUnlocked:true`, 54/46, `colLayout:"equal"`, `maxWidth:1240`, `inheritMaxWidth:false`, gutter `custom` 62/36/18 + явные `tabletGutter`/`mobileGutter:"custom"`, верт. 24/24/20 + явные device-режимы, padding 43 / tablet 36 / mobile 28, `verticalAlignment:"middle"`, `bgColor:"#faf9f5"`, `kbVersion:2`, `tabletLayout` по умолчанию `inherit`, `mobileLayout` по умолчанию `row`) →

- **Колонка 1** (`kbVersion:2`):
  - `kadence/advancedheading` (H1, level 1): `fontSize [62,36,35]`, `fontHeight [1.1em]`, `letterSpacing −0.047em`, `color #1d211f`, `margin [0,"",22,""]`, `typography "Onest Variable"`, `fontWeight 700`; **`kadenceDynamic.content`**: `enable:true, source:"13", field:"post|post_title", before:"Работа курьером в Яндекс Еде — ", shouldReplace:1`; в разметке — спан `data-source="13" data-field="post|post_title" data-before="…" class="kb-inline-dynamic"`;
  - `kadence/dynamichtml`: `{"field":"post|post_custom_field","metaField":"acf_meta|city_intro","source":"13"}`;
  - `core/buttons` → `core/button` (без URL) — чип «3 формата: пеший, вело, авто» (фон `#fff1b8`, radius 99, padding 8/13, 14px/600);
  - `kadence/advancedbtn` (`hAlign:left`, `gap:["16","16","16"]`, `orientation:["row","row","column"]`, margin 20/20/18) → два `kadence/singlebtn` **без атрибута `link`**: «Рассчитать доход» (`#ffda31`, padding 18/23, mobile 16/23, radius 15, 16px/600) и «Как стать курьером» (`#ffffff`, рамка `1px #dbded5`).
- **Колонка 2** (`id:2`, `verticalAlignment:"middle"`): `kadence/image` **статическое** — `id:75`, `sizeSlug:"large"`, `align:"center"`, `imgMaxWidth 420 / 305 / 260`, `borderRadius ["28","28","28","28"]` (+ tablet/mobile 28).

**Чего нет в Part 1 (по плану ред. 2):** Dynamic Image, breadcrumbs, eyebrow, fallback-проба, `city_local_requirements`, другие секции, собственный CSS — **0 строк CSS**.

### 2.2 Редактор Gutenberg

- Блоков **11**, невалидных **0**; типы: `kadence/rowlayout`, `kadence/column`×2, `kadence/advancedheading`, `kadence/dynamichtml`, `core/buttons`, `core/button`, `kadence/advancedbtn`, `kadence/singlebtn`×2, `kadence/image`.
- Атрибуты в редакторе соответствуют заданным: `maxWidth 1240`, `customGutter ["62","36","18"]`, `columnsUnlocked true`, 54/46; H1 `fontSize [62,36,35]` + `kadenceDynamic`; image `id 75`, `imgMaxWidth 420`, `borderRadius 28`, `kadenceDynamic` отсутствует; `singlebtn.link = null` у обоих.
- Панель настроек Row Layout (рус. UI) содержит нужные контролы: «Макет», «Стиль», «Расширенные», «Столбцы», «Отступ между колонками», «Отступ между рядами», «Макс. ширина содержимого», «Наследовать от темы», «Максимальная ширина» (скриншот `editor_144_rowlayout_panel.png`).
- **Наблюдение:** при первом сохранении редактор нормализовал `uniqueID` (читаемые `m52b1_*` → `144_<hex>`); классы и CSS-селекторы перестроились автоматически, валидность сохранилась (0 невалидных). После этого измерения велись по общим селекторам.

### 2.3 Замеры фронта (до UI-правок)

| Ширина | Контейнер | Gap (кол./верт.) | Padding-top | Колонки | H1 | Изображение | Overflow | Битых | `ajax-loader` |
|---|---|---|---|---|---|---|---|---|---|
| **1440** | **1240 × 463** | 62 / 24 | 43 | **638.6 / 539.4** (`grid 638.594px 539.391px`) | **62px**, margin-top **0**, 1 шт. | **420 × 420**, radius **28px**, natural 960, `kb-img wp-image-75` | **0** | 0 | нет |
| **768** | 704 × 341 | 36 / 24 | 36 | **362.2 / 305.8** | **36px**, margin-top 0 | **305 × 305**, radius 28 | **0** | 0 | нет |
| **390** | 342 × 617.9 | 18 / 20 | 28 | **1 колонка 342** (`grid-template-columns: 342px`) | **35px**, margin-top 0 | **260 × 260**, radius 28 | **0** | 0 | нет |

Совпадает с эталоном M5.1.7 (54/46 → 638.6/539.4 при gap 62; H1 62/36/35; image 420/305/260). `dynamic text placeholder` в видимой части страницы отсутствует.

### 2.4 Динамические значения (HTML-подтверждения)

| Что | Ожидалось | Факт |
|---|---|---|
| H1 (Replacement, `post|post_title`, `source=13`, `before`) | «Работа курьером в Яндекс Еде — Москва» | **совпало**: `<h1 …>Работа курьером в Яндекс Еде — Москва</h1>` |
| Плейсхолдер в body | отсутствует | отсутствует (`placeholderVisible: false`) |
| `dynamichtml` `city_intro` (пусто) | блока нет | **блока нет** (в HTML отсутствует разметка `dynamichtml`) |
| Кнопки `singlebtn` без `link` | `<span>`, без `href`, оформление сохранено | **`<span>` ×2**, `href` — 0 вхождений; фон `rgb(255,218,49)` / `rgb(255,255,255)`, radius 15px |
| Контекст страницы | `page` (не город) | body: `page-id-144`, `content-width-fullwidth`, `content-title-style-hide` (мета `_kad_post_layout`/`_kad_post_title` сработали; второго H1 нет) |

### 2.5 Самостоятельное редактирование через UI (4+ параметра: изменение → замер → возврат)

Изменения выполнялись в редакторе через API атрибутов блоков (`wp.data.dispatch('core/block-editor').updateBlockAttributes` — тот же обработчик, что вызывают контролы панелей; наличие самих панелей подтверждено скриншотом и текстом панели в §2.2), сохранение — `core/editor.savePost()`.

| Параметр | Было | Временно изменено | Замер на фронте (изменённое) | После возврата |
|---|---|---|---|---|
| Ширина Row Layout (`maxWidth`) | 1240 | **1200** | контейнер **1200**, колонки 628 / 532 | **1240**; 638.6 / 539.4 |
| Gutter (`customGutter[0]`) | 62 | **40** | `column-gap` **40px** | **62px** |
| Размер H1 (`fontSize[0]`) | 62 | **52** | H1 **52px** | **62px** |
| Изображение: `imgMaxWidth` / tablet / mobile | 420 / 305 / 260 | **360 / 280 / 220** | 1440 → **360×360**; 390 → **220×220** | **420**; 390 → **260** |
| Изображение: радиус | 28 | **20** | `border-radius` **20px** (1440 и 390) | **28px** |
| Кнопка №1: текст | «Рассчитать доход» | «Рассчитать доход (тест)» | текст на фронте изменился | «Рассчитать доход» |
| Кнопка №1: оформление (`background`) | `#ffda31` | **#ffcf09** | фон `rgb(255,207,9)` | `rgb(255,218,49)` |

- Сохранение возврата: `POST /wp/v2/pages/144` → **200** (зафиксировано). Сохранение изменённого состояния также persisted (подтверждено содержимым БД: `maxWidth 1200`, `fontSize [52,36,35]`, `imgMaxWidth 360/280/220`, radius 20, текст «(тест)» — и замером фронта); REST-ответ именно этого сохранения не был записан из-за ошибки вспомогательного скрипта, возникшей **после** сохранения (предикат ожидания использовал несуществующий селектор `isDirty`).
- После возврата все значения совпали с исходными; overflow 0, битых 0.

---

## 3. Part 2 — Dynamic Image (черновой `yc_city` 145)

### 3.1 Состав

В `post_content` записи 145 — один блок:

```
<!-- wp:kadence/image {"sizeSlug":"full","uniqueID":"m52b2_img","kadenceDynamic":{"url":{"enable":true,
  "useRepeaterContext":false,"source":"13","field":"post|post_custom_field","custom":"",
  "para":"acf_meta|city_hero_image","before":"","after":"","fallback":"","relate":"","relcustom":""}}} -->
<figure class="wp-block-kadence-image kb-imagem52b2_img size-full"><img src="…/uploads/2026/12/14.webp" alt="" class="kb-img"/></figure>
<!-- /wp:kadence/image -->
```

ACF-данные Москвы в черновик **не копировались**, ACF Москвы **не менялся** (`city_hero_image` = 75 до и после).

### 3.2 Предпросмотр под администратором

URL: `https://ya-kurier.local/?post_type=yc_city&p=145&preview=true` (получен `get_preview_post_link(145)`), HTTP **200**, HTML 221 426 симв.

| Проверка | Факт |
|---|---|
| Контекст запроса | body-классы: `wp-singular … single single-yc_city postid-145 …` → **`is_singular('yc_city')` подтверждён непосредственно** (по классам тела документа, а не только по срабатыванию нормализатора) |
| Разметка изображения | `<figure class="wp-block-kadence-image kb-imagem52b2_img size-full"><img fetchpriority="high" decoding="async" src="…/2026/12/14.webp" alt="" width="960" height="960" class="kb-img wp-image-75 " srcset="… 960w, …-300x300.webp 300w, …-150x150.webp 150w, …-768x768.webp 768w" sizes="(max-width: 960px) 100vw, 960px" /></figure>` |
| Нормализатор | тег `<img … />` **self-closing** → нормализатор `render_block` p11 отработал; Pro-подстановка сработала |
| `ajax-loader.gif` | **отсутствует** |
| Битые изображения | 0 |
| Натуральный размер / рендер | natural **960×960**; отрисовано **820×820** (контейнер content-zone легаси-шаблона `max-width:820`) |
| Ошибки JS | нет |
| Расположение | внутри `.yk-astra-city-content` (content-zone легаси-шаблона города) — как и предполагалось планом |

Скриншоты: `part2_city145_preview_1440.png`, `part2_city145_preview_390.png`.

---

## 4. Отклонения и наблюдения (не влияют на PASS)

| # | Наблюдение | Оценка |
|---:|---|---|
| 1 | Редактор при первом сохранении переписал `uniqueID` (`m52b1_*` → `144_<hex>`), классы и inline-CSS перестроились | Штатное поведение Gutenberg/Kadence; валидность 0 невалидных, замеры после этого корректны |
| 2 | Rank Math для черновой страницы 144 сформировал `meta description` / JSON-LD из сырого контента: «dynamic text placeholder 3 формата: пеший, вело, авто» | Косметика мета-тегов черновика (в видимой части страницы плейсхолдера нет); исчезло вместе с удалением страницы; в реальном шаблоне не проявится (там `h1_title`/`source='current'`) |
| 3 | PHP-лог: 3 новые строки за этап (09:53:03, 09:55:40, 10:11:57 UTC) — только `PHP Startup: Unable to load dynamic library 'php_imagick.dll'` | Это стартовые предупреждения **CLI**-процессов WP-CLI (наш PHPRC), а не ошибки сайта; WP-предупреждений/фаталов от рендера страниц 144/145 нет |
| 4 | REST-ответ сохранения «изменённого» состояния не записан (скрипт упал после сохранения) | Факт сохранения подтверждён БД-содержимым и рендером; сохранение возврата — `POST → 200` |
| 5 | Кнопки в редакторе имеют `link: null` | Ожидаемо (план ред. 2); реальные ссылки `#calc`/`#steps` — этап D |

---

## 5. Откат (выполнен)

После фиксации доказательств обе тестовые записи удалены **окончательно** (`wp_delete_post($id, true)`).

| Проверка | Результат |
|---|---|
| `page` 144 | `deleted: true`, `still_there: false` |
| `yc_city` 145 | `deleted: true`, `still_there: false` |
| Остатки `wp_postmeta` (144 / 145) | **0 / 0** |
| Остатки `wp_term_relationships` | **0 / 0** |
| Ревизии (144 / 145) | **0 / 0** |
| Записи с заголовком `M5.2B%` | **0** |
| Страниц (publish+draft) / черновых | **9 / 3** — как до этапа |
| Городов `yc_city` / опубликованных | **20 / 20** — как до этапа |
| `MAX(ID)` в `wp_posts` | **143** (как до этапа) |

Существующие страницы, города, меню и таксономии не удалялись и не изменялись.

---

## 6. Защищённые объекты — до и после (совпадение)

| Объект | До этапа B (09:52 UTC) | После отката | Статус |
|---|---|---|---|
| Element 128 | `publish`, 47 517 Б, `post_modified_gmt 2026-12-23 17:04:30`, sha256 `b843c909306b5356a0748b4ab7d5603ce0c0a3f9ec8b72cabc9827cbbd5e937b`, мета 9 строк | то же | **без изменений** |
| Страница 137 | `draft`, 26 716 Б, `post_modified_gmt 2026-12-23 22:08:58`, sha256 `b5384cea3f80ef1684989ac89a8dbe6ee84b70e8da5c4306a5b2027a0384b809` | то же | **без изменений** |
| Москва (ID 13) | ACF-мета 73 строки, `city_hero_image = 75` | то же | **без изменений** |
| HTTP Москвы | 200, HTML 211 551 симв. | 200, HTML 211 551 симв. | **без изменений** |
| PHP / CSS / JS / маршрутизация / настройки WP | — | не изменялись | **без изменений** |
| Резервная копия этапа A (`_backup_astra_m5_2_a_element128_20261224_082206`) | 7 файлов, SHA256SUMS | цела (все суммы совпали) | **не изменялась** |

---

## 7. Доказательства (файлы)

**Скриншоты** — `_screenshots_astra_m5_2b_20261224\` (13 файлов):
`part1_1440_full.png`, `part1_1440_top.png`, `part1_768_full.png`, `part1_390_full.png`, `part1_changed_1440_full.png`, `part1_changed_390_full.png`, `part1_reverted_1440_full.png`, `editor_144_blocks.png`, `editor_144_rowlayout_panel.png`, `editor_144_changed.png`, `editor_144_reverted.png`, `part2_city145_preview_1440.png`, `part2_city145_preview_390.png`.

**HTML/JSON-выгрузки** (в `%TEMP%`, в проект не входят):
`yk_b_page144_front.html` (фронт Part 1 до правок, uniqueID `m52b1_*`), `yk_b_page144_final_front.html` (после возврата, uniqueID `144_*`), `yk_b_city145_front.html` (Part 2), `yk_b_before.json` (снимок «до»), `yk_b_created.json` (ID/slug/len/sha созданных объектов), `yk_b_evidence.json` (мета/счётчики до удаления), `yk_b_deleted.json` (результат удаления и контроль защищённых объектов), `yk_b_pw_run1.json` (замеры 1440/768/390 + редактор), `yk_b_pw_run3.json` (изменённые/возвращённые значения), `yk_b_pw_run4.json` (Part 2: контекст/изображение).

**Ключевые HTML-подтверждения:**
- H1: `<h1 class="kt-adv-heading…" data-kb-block="kb-adv-heading…">Работа курьером в Яндекс Еде — Москва</h1>`;
- статическое изображение Part 1: `<img fetchpriority="high" decoding="async" width="960" height="960" src="…/2026/12/14.webp" alt="" class="kb-img wp-image-75" srcset="…960w …300w …150w …" …>`;
- Dynamic Image Part 2: `<figure class="wp-block-kadence-image kb-imagem52b2_img size-full"><img … src="…/2026/12/14.webp" … width="960" height="960" class="kb-img wp-image-75 " srcset=… sizes=… /></figure>`;
- кнопки: `<span class="kb-button kt-button button kb-btn…">` (×2), `href` — 0.

---

## 8. Оценка и итоговый статус

### Part 1 — **PASS**
Проверено: нативный Row Layout + 2 колонки (0 невалидных блоков в редакторе, 0 строк CSS); пропорции 54/46 (638.6/539.4) при контейнере 1240 и gutter 62; padding 43/36/28; динамический H1 «Работа курьером в Яндекс Еде — Москва» (`post|post_title`, `source=13`, `before`); `dynamichtml` с пустым `city_intro` не выводится; статическое изображение attachment 75 (`14.webp`, `wp-image-75`) 420/305/260, радиус 28 px, во второй колонке; кнопки `singlebtn` без `link` (`<span>`, без `href`), оформление сохранено; адаптив 1440/768/390 (перестроение в 1 колонку на 390), overflow 0, битых 0, `ajax-loader` отсутствует; редактирование ≥4 параметров через UI с последующим возвратом (ширина Row Layout, gutter, размер H1, ширина и радиус изображения; плюс текст и фон кнопки).

### Part 2 — **PASS**
Проверено: черновой `yc_city` 145, предпросмотр под администратором — HTTP 200, body-классы `single-yc_city` + `postid-145` (**`is_singular('yc_city')` подтверждён непосредственно**); Dynamic Image с `source:"13"` и `acf_meta|city_hero_image` подставил `14.webp` (`kb-img wp-image-75`, 960×960, srcset/sizes, `fetchpriority`); тег self-closing (нормализатор p11 сработал); `ajax-loader.gif` отсутствует; изображение отрисовано 820×820; ACF Москвы не менялся.

### Итог

| Критерий | Статус |
|---|---|
| Part 1 — все обязательные проверки | **выполнены** |
| Part 2 — Dynamic Image проверена | **да** |
| Защищённые объекты не затронуты | **да** |
| Тестовые объекты удалены, следов нет | **да** |
| **Итоговый статус этапа B** | **PASS** |

---

## 9. Ограничения проверки (что не проверялось)

- **Путь `source='current'`** (как будет в общем шаблоне на городе) — не проверялся; в Part 1/Part 2 использован явный `source="13"`. Проверка `source='current'` — этап D (Элемент 128 на Москве, где `get_the_ID()` = 13).
- **Реальные ссылки кнопок** (`#calc`, `#steps`) — по плану ред. 2 не тестировались (подключаются на этапе D).
- **`h1_title` Replacement + fallback** — не перепроверялся (CONFIRMED в M5.1); в тесте H1 намеренно построен на `post|post_title`.
- **Eyebrow (`singlebtn` с `kadenceDynamic.content`) и fallback-проба `city_intro`** — опциональные пункты плана, не выполнялись.
- **Визуальная проверка скриншотов человеком** — скриншоты приложены; машинные замеры (computed styles/rects) выполнены Playwright; субъективная оценка «как в Astra» — за владельцем.
- Другие разрешения (планшет 1024, промежуточные ширины) не измерялись — матрица 1440/768/390 по плану.

---

## 10. Итоговое подтверждение

- Созданы и **удалены** ровно два разрешённых черновых объекта: `page` 144 и `yc_city` 145; иных тестовых страниц/записей не создавалось.
- Element 128, страница 137, Москва (13) и её ACF, остальные 19 городов, прочие страницы/записи, PHP, CSS, JS, маршрутизация, настройки WordPress, БД (кроме временных объектов) и резервная копия этапа A — **не изменялись** (сверка в §6).
- В рамках этапа записаны: два временных объекта (удалены), каталог скриншотов `_screenshots_astra_m5_2b_20261224\`, этот отчёт; вспомогательные материалы — в `%TEMP%`.
- Ошибок PHP уровня WordPress при рендере тестовых страниц нет (новые строки лога — только CLI-предупреждения `php_imagick.dll`).

**Этап C/D не начинался.** Ожидается проверка отчёта и отдельное разрешение владельца.




