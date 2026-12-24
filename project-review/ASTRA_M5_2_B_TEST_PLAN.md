# ASTRA-M5.2, этап B — план изолированного теста Hero (проектирование)

**Дата:** 24.12.2026
**Проект:** `c:\Users\user\Local Sites\ya-kurier`
**Статус:** **план на утверждение** (этап B не выполняется; сайт не изменялся).
**Основание:** `ASTRA_M5_2_CITY_COMPONENT_MAP_FINAL.md` §11 (этап B), §4.1 (Hero), §7, §10; `ASTRA_M5_2_A_BACKUP_REPORT.md` (этап A — PASS; копия `_backup_astra_m5_2_a_element128_20261224_082206`).
**Режим этого шага:** только чтение кода/данных и подготовка плана.

> **Ред. 2 (24.12.2026) — поправки перед запуском этапа B:**
> 1. **Part 1:** динамическая привязка изображения (`source="13"`) **убрана** — в Part 1 используется **статическое изображение из медиатеки, attachment ID 75** (`14.webp`). Dynamic Image проверяется **только** в Part 2 (черновой `yc_city`).
> 2. **Part 1, кнопки:** фиктивные ссылки `#` **не используются** — `kadence/singlebtn` без `link` (рендерится как `<span class="… kb-button …">`, см. `singlebtn-block.php:527`) с тем же оформлением.
> 3. Остальные решения без изменений: H1 с `before:"Работа курьером в Яндекс Еде — "`; `dynamichtml` с пустым `city_intro`; fallback-проба `city_intro` — опциональна; блок с `city_local_requirements` не добавляется; Part 2 — для Dynamic Image; условия сохранности Element 128 / страницы 137 / Москвы 13 — прежние.

---

## 1. Задача и границы этапа B

**Проверяется (и только это):**
- динамический **H1** (Advanced Text, Replacement);
- динамический **вводный текст** (`kadence/dynamichtml`, поведение пустого поля);
- **hero-image** (`kadence/image` Dynamic + нормализатор);
- композиция **Row Layout + 2 колонки** (54/46, gutter, padding, радиусы);
- **пропорции** (замеры 1440) и **адаптивность** 1440 / 768 / 390;
- **самостоятельное редактирование** основных параметров через Gutenberg/Kadence UI.

**Не проверяется на этапе B:** `kadence/accordion` (Conditions/FAQ), Local (`dynamichtml` + условие), `listitem.markColor`, `kadence/icon`, вложенный `maxWidth:920`, `align:"full"`, переключатели `section_*`, Content zone, остальные секции — всё это этапы D–E/G.

**Объекты, которые нельзя менять:** Element 128, страница 137, Москва (ID 13) и её ACF, остальные 19 городов, PHP/CSS/JS, маршрутизация, настройки WP, рабочая БД (кроме создания тестовых черновиков, см. §2.8 и §8).

---

## 2. Главный вопрос — контекст ACF (как тест получит значения Москвы)

### 2.1 Как Dynamic Content определяет источник (по коду Pro 2.9.5)

| Факт | Источник |
|---|---|
| `get_content($args, $post = null)`: дефолт `source => 'current'` | `class-kadence-blocks-pro-dynamic-content.php:2889-2906` |
| `get_field_content()`: `$item_id = $args['source']`; при `'current'`/`''` → **`get_the_ID()`**, иначе **`intval($source)`**; затем `$post = get_post($item_id)` | там же, `3044-3056` |
| ACF-чтение: `kbp_dynamic_content_acf($key, 'acf_meta', $type, $post->ID, $args)` → `get_field($key, $object_id)` | `3147`; `includes/dynamic-content/inc/acf.php:24-28` |
| Guard: источник должен быть `is_post_publicly_viewable()` / `publish` / `inherit` **или** `current_user_can('read_post')` | `3057` (Москва ID 13 — `publish` → проходит) |
| UI: у Dynamic Content есть **выбор источника** («Current Post» / конкретная запись). Для Advanced Text выбранный source пишется в placeholder-спан как **`data-source`** | `pro/dist/blocks.js` (генерация `data-source="…"`) |
| Разбор атрибутов спана: все `data-*` попадают в `$args` (в т.ч. `source`, `before`, `after`, `fallback`) | `parse_inline_dynamic_attributes()`, `4008-4039` |
| `kadence/image`: `kadenceDynamic.url.source` передаётся в `get_content()` | `854-855` (`802` — аналогично для `imgURL`) |
| `kadence/dynamichtml`: атрибут `source` (пусто → `'current'`) | `class-kadence-blocks-pro-dynamichtml-block.php:572, 610` |
| `before`/`after` применяются к текстовым типам (не к `image`/`background`) | `2925-2930` |
| Источник `post|post_title` есть в списке полей | `class-kadence-blocks-dynamic-content-controller.php:1717` |

**Следствие:** если в блоке явно указать источник `13`, Dynamic Content прочитает ACF **Москвы** независимо от того, на какой странице рендерится блок (`get_field('city_hero_image', 13)`).

### 2.2 Варианты тестового контекста

| Вариант | Что это | `get_the_ID()` при рендере | Что использует Dynamic Content | ACF Москвы | Плюсы | Минусы/риски |
|---|---|---|---|---|---|---|
| **A. Черновик `yc_city`** с копированием метаданных | новая запись `yc_city` (черновик), в неё копируются `city_hero_image` и др.; Hero — в `post_content` записи | ID черновой записи | `source='current'` → ID черновика → его скопированные ACF | да, **через копирование** (Москва не меняется) | контекст `is_singular('yc_city')` → **работает нормализатор** (Dynamic Image); путь `source='current'` как в продакшене | (1) нужен **второй** тестовый объект; (2) legacy-шаблон рендерит контент только в **content-zone** (`max-width:820`) → **нельзя замерить 1240/54-46**; (3) вокруг рендерятся legacy-секции; (4) запись метаданных в БД |
| **B. Preview post у Element** (`_kad_element_preview_post`=13) | тестовый `kadence_element` (черновик) с preview post 13 | на фронте — запись города (элемент без хука/маршрутизации не применяется); в редакторе — контекст элемента | в **редакторе** JS передаёт `source=13` в REST-превью (`kadenceElementParams.the_post_id`); на фронт не влияет | только в редакторском превью значений | штатный механизм Kadence | (1) **не даёт фронт-рендера** тестовой композиции (нужен хук `replace_single_content` + маршрутизация); (2) в канве — placeholder-спаны, а не значения (M5.1); (3) создание элемента = изменение набора Template Elements (в B не разрешено) |
| **C. Черновая `page` + явный `source="13"`** | новая черновая страница; Hero-блоки с `source="13"` (в Advanced Text — `data-source` в спане) | ID **страницы** | **ID 13** (явный source) → `get_post(13)` → `get_field(…, 13)` | да, **без копирования** | (1) один лёгкий объект (`page`), города/ACF не трогаются; (2) полный контроль размеров (fullwidth, 1240); (3) проверяет `post|post_title` (значение «Москва»); (4) чистое удаление | (1) **Dynamic Image на `page` не сработает**: нормализатор выходит при `! is_singular('yc_city')` → Pro-регэксп (ждёт `/>`) не сработает → останется placeholder `ajax-loader.gif`; (2) путь `source='current'` не проверяется (проверяется в D/E) |
| **D. Черновая `page` без source** | как C, но `source` пустой | ID страницы | ID страницы → `get_field('…', page_id)`: группа ACF привязана к `post_type==yc_city` → пусто | **нет** | — | все динамические поля пустые (H1 → fallback, intro → ничего, image → placeholder) — **не подтверждает работу ACF**; как «готовое решение» не годится |

### 2.3 Ключевое ограничение (новое, по коду)

Нормализатор `inc/m51-dynamic-image-normalizer.php` работает **только** при `is_singular('yc_city')` (строки 37-39). Следовательно:

- **Dynamic Image принципиально нельзя проверить на `page`** — ни с `source=13`, ни без него (Pro 2.9.5 ищет `/…kb-img…\/>/`, а `kadence/image` с включённой динамикой печатает `<img …>` без `/>`; подтверждено `ASTRA_M5_0D` §2–§4).
- Для проверки Dynamic Image нужен **контекст `yc_city`**: единственный доступный без изменения PHP/маршрутизации путь — **черновая запись `yc_city`** (вариант A, Part 2), где `is_singular('yc_city')` = true.
- Обычная `page` **не является** решением для динамического изображения — доказано кодом (нормализатор) и отчётом M5.0D. **В Part 1 поэтому используется статическое изображение из медиатеки (attachment ID 75)** — оно рендерится без нормализатора (статический `kadence/image` печатает `<img … />`, `ASTRA_M5_0D` §4).

### 2.4 Что возвращает `get_the_ID()` и что использует Dynamic Content — сводно

| Сценарий | `get_the_ID()` во время рендера | Dynamic Content при `source=''` | Dynamic Content при `source='13'` | Нормализатор (image) |
|---|---|---|---|---|
| Черновая `page` (C/D) | ID страницы | `get_field(…, page_id)` → **пусто** (ACF не привязана к `page`) | `get_field(…, 13)` → **значения Москвы** | **не работает** (`is_singular('yc_city')` = false) |
| Черновой `yc_city` (A) | ID черновой записи | `get_field(…, draft_id)` → **скопированные значения** | `get_field(…, 13)` → значения Москвы | **работает** |
| Москва ID 13 (продакшн, не трогаем) | 13 | `get_field(…, 13)` | то же | работает |
| Editor-превью Element (B) | элемент (в REST) / запись города (фронт) | — (placeholder в канве; JS-превью идёт с `source=13`) | — | — |

### 2.5 Рекомендуемая архитектура тестового контекста

**Двухчастный изолированный тест (рекомендуется):**

- **Part 1 — черновая `page`** «M5.2B — Hero Test (Moscow context)» (draft):
  `_kad_post_layout=fullwidth`, `_kad_post_title=hide`; внутри — Hero-композиция §4.1 FINAL с **явным `source="13"`** у текстовых динамических привязок и со **статическим изображением (attachment 75)** вместо Dynamic Image. Проверяет: Row Layout + 2 колонки, пропорции 1240/54-46/gutter/padding, типографику, адаптив 1440/768/390, динамический H1 (`post|post_title` + before), поведение intro (пусто → блока нет), кнопки/чипы, редактирование в UI. **Dynamic Image в Part 1 отсутствует** (заменён статическим изображением — §2.3, §4).
- **Part 2 — черновая запись `yc_city`** «M5.2B — Hero Image Test (draft)» (draft, не публикуется): в `post_content` — только hero-image блок (`kadence/image` Dynamic) с `source="13"` (либо `source='current'` + скопированный `city_hero_image=75`), чтобы получить истинный контекст `is_singular('yc_city')` и проверить нормализатор → подстановку `14.webp` (wp-image-75, srcset/sizes, 960×960) и пустое состояние.

**Почему так:** `page` — единственный объект, где можно чисто измерить 1240/54-46 без legacy-обвязки и без правок PHP; `yc_city` — единственный контекст, где работает нормализатор Dynamic Image. Ни один из вариантов по отдельности не покрывает все пункты §1 без изменения кода/маршрутизации.

**Если владелец не согласует второй объект (`yc_city`):** Dynamic Image переносится на этап D (проверка в Element 128 на Москве), а этап B закрывается со статусом **PARTIAL** по пункту «динамическое изображение» (остальные пункты — PASS).

**Чего делать не следует:** менять нормализатор/маршрутизацию ради теста; создавать Template Element в этапе B; вставлять Hero в `post_content` Москвы (ID 13); включать тестовые объекты в меню/индексацию.

---

## 3. Обоснование работы ACF-привязок в тесте

| Элемент Hero | Привязка в тесте | `source` | Ожидаемое значение (Москва, ID 13) | Что проверяет |
|---|---|---|---|---|
| **H1** | `kadence/advancedheading` level 1, `kadenceDynamic.content { enable:true, field:"post|post_title", before:"Работа курьером в Яндекс Еде — ", shouldReplace:1 }` | `"13"` (в спане `data-source="13"`) | **«Работа курьером в Яндекс Еде — Москва»** | динамический H1 + источник `post|post_title` (решение §1 FINAL п.4) + `before` |
| **Вводный текст** | `kadence/dynamichtml { field:"post|post_custom_field", metaField:"acf_meta|city_intro" }` | `"13"` (атрибут `source` блока) | **пусто → блок не выводится** (у Москвы `city_intro` пуст) | поведение пустого ACF-поля (нет пустого контейнера) |
| **Вводный текст — fallback** (опц.) | `advancedheading` (`htmlTag:"p"`), Replacement `acf_meta|city_intro`, `fallback:"M5.2B FALLBACK"` | `"13"` | текст **«M5.2B FALLBACK»** | ветка `fallback` при пустом ACF (код: 2917-2923) |
| **Hero-image (Part 1 — статическое)** | `kadence/image` **без динамики**: `id:75`, `sizeSlug:"large"`, `align:"center"`, `imgMaxWidth:420`, `imgMaxWidthTablet:305`, `imgMaxWidthMobile:260`, `borderRadius:["28"×4]` | — (не используется) | `<img … src="…/2026/12/14.webp" … class="kb-img wp-image-75" width="960" height="960" srcset=…>` | статическое изображение из медиатеки на `page` (работает без нормализатора), размеры 420/305/260, радиус 28, вторая колонка |
| **Hero-image (Part 2 — Dynamic)** | `kadence/image` Dynamic `kadenceDynamic.url { enable:true, field:"post|post_custom_field", para:"acf_meta|city_hero_image" }` | `"13"` | то же изображение `14.webp` (wp-image-75, 960×960, srcset) | Dynamic Image + нормализатор (только контекст `yc_city`) |
| **Eyebrow (пилюля)** | `kadence/singlebtn` (без ссылки) `kadenceDynamic.content { field:"post|post_title", before:"Партнёрский проект · " }` | `"13"` | **«Партнёрский проект · Москва»** | `post|post_title` на `singlebtn` (вторая точка проверки; необязательно для PASS ядра) |

**Почему H1 в тесте = `post|post_title`, а не `h1_title`:**
- `h1_title` у Москвы **пуст** → Replacement показал бы только fallback и **не проверил бы динамическую подстановку значения**;
- ветка `h1_title` + fallback уже **CONFIRMED** в M5.1 (Element 128, прод-Москва) — повторять не требуется;
- `post|post_title` — **PROPOSED**-решение (§1 FINAL п.4), и именно его нужно подтвердить практикой до общего шаблона.

**Ограничение по `city_intro`:** у Москвы поле пусто, поэтому «непустой динамический вводный текст» на данных Москвы проверить нельзя без записи в ACF (запрещено). Проверяются: (а) пустое значение → блока нет; (б) fallback в Replacement. Непустой `dynamichtml` с ACF-HTML уже подтверждён в проекте (`city_local_requirements`, M5.1, Local).

---

## 4. Точное дерево Hero (Part 1 — черновая `page`, `source="13"`)

Отличия от FINAL §4.1 — только в динамических привязках (`source:"13"`); остальные атрибуты идентичны.

```
kadence/rowlayout { columns:2, colLayout:"equal", columnsUnlocked:true, firstColumnWidth:54, secondColumnWidth:46,
   kbVersion:2, columnGutter:"custom", customGutter:["62","36","18"], gutterType:"px",
   tabletGutter:"custom", mobileGutter:"custom",
   collapseGutter:"custom", customRowGutter:["24","24","20"], rowGutterType:"px",
   tabletRowGutter:"custom", mobileRowGutter:"custom",
   maxWidth:1240, maxWidthUnit:"px", inheritMaxWidth:false, verticalAlignment:"middle", bgColor:"#faf9f5",
   topPadding:43, bottomPadding:0, leftPadding:0, rightPadding:0, paddingUnit:"px",
   tabletPadding:["36","0","0","0"], mobilePadding:["28","0","0","0"],
   tabletLayout:"inherit", mobileLayout:"row" }
├─ kadence/column { kbVersion:2 }
│  ├─ kadence/singlebtn { link:"", background:"#fff1b8", color:"#1d211f", borderRadius:["99"×4],
│  │     padding:["8","13","8","13"], icon:"pin", iconSide:"left", iconColor:"#1d211f",
│  │     kadenceDynamic.content:{ enable:true, source:"13", field:"post|post_title",
│  │        before:"Партнёрский проект · ", shouldReplace:1 } }          ← ОПЦИОНАЛЬНО (post_title на singlebtn)
│  ├─ kadence/advancedheading (level:1)  size:62, tabSize:36, mobileSize:35, lineHeight:1.1, lineType:"em",
│  │     letterSpacing:-0.047, letterSpacingType:"em", color:"#1d211f", topMargin:0, bottomMargin:22,
│  │     typography:"Onest Variable",
│  │     kadenceDynamic.content:{ enable:true, source:"13", field:"post|post_title",
│  │        before:"Работа курьером в Яндекс Еде — ", shouldReplace:1 }
│  ├─ kadence/dynamichtml { source:"13", field:"post|post_custom_field", metaField:"acf_meta|city_intro" }
│  ├─ [опц. fallback-проба] kadence/advancedheading (htmlTag:"p")  Replacement acf_meta|city_intro,
│  │     source:"13", fallback:"M5.2B FALLBACK"
│  ├─ core/buttons → core/button (без URL)   background #fff1b8, radius 99, padding 8/13, 14px/600  ← «3 формата: пеший, вело, авто»
│  └─ kadence/advancedbtn { hAlign:"left", gap:["16","16","16"], orientation:["row","row","column"],
│         margin:[{desk:["20","0","0","0"], tablet:["20","0","0","0"], mobile:["18","0","0","0"]}] }
│     ├─ kadence/singlebtn { (без link — визуальная кнопка, рендер <span class="… kb-button …">),
│     │     background:"#ffda31", color:"#1d211f", padding:["18","23","18","23"],
│     │     mobilePadding:["16","23","16","23"], borderRadius:["15"×4], typography 16px/600 }  ← «Рассчитать доход»
│     └─ kadence/singlebtn { (без link), background:"#ffffff", borderStyle:"solid", border:"1px #dbded5",
│           color:"#1d211f", padding/radius как выше }                                        ← «Как стать курьером»
└─ kadence/column { id:2, kbVersion:2, verticalAlignment:"middle" }
   └─ kadence/image { id:75, sizeSlug:"large", align:"center", imgMaxWidth:420, imgMaxWidthTablet:305,
         imgMaxWidthMobile:260, borderRadius:["28"×4] }   ← СТАТИЧЕСКОЕ изображение (медиатека, 14.webp), без динамики
```

**Примечания к Part 1:**
- `[yk_city_breadcrumbs]` **исключить** из Part 1 (это `page`, не город; в FINAL вернётся на этапе D).
- **Изображение — статическое (attachment 75):** `kadence/image` **без** `kadenceDynamic`; рендерится `<img … class="kb-img wp-image-75" width="960" height="960" srcset=…>` (файл `2026/12/14.webp`); нормализатор не требуется; `ajax-loader.gif` и «пустых `<figure>`» в Part 1 быть не должно.
- **Кнопки — без ссылок:** у `singlebtn` атрибут `link` не задаётся; при пустом `link` блок печатает `<span class="kb-button kt-button button kb-btn{uniqueID} …">` вместо `<a>` (`class-kadence-blocks-singlebtn-block.php:527`), оформление (фон/паддинги/радиус/типографика) сохраняется; фиктивных `href="#"` нет. Ссылки `#calc`/`#steps` вернутся в реальном шаблоне на этапе D.
- `_kad_post_layout=fullwidth` — иначе контент-область Kadence (1290/1178) обрежет 1240; `_kad_post_title=hide` — иначе тема выведет **второй `<h1>`** (название страницы).
- `bgColor:"#faf9f5"` как в FINAL; вне 1240 фон белый (принятое отличие, FINAL §3.2).
- Ширина контента на странице проверяется как 1240 (как в M5.1.7, page 137).

### 4.1 Part 2 — минимальный тест Dynamic Image (черновой `yc_city`)

```
kadence/image { uniqueID, sizeSlug:"large", align:"center",
   imgMaxWidth:420, imgMaxWidthTablet:305, imgMaxWidthMobile:260, borderRadius:["28"×4],
   kadenceDynamic.url:{ enable:true, field:"post|post_custom_field",
      para:"acf_meta|city_hero_image", source:"13" } }
```

- Рендерится legacy-шаблоном города в **content-zone** (`.yk-astra-city-content`, `max-width:820`) — для проверки картинки ширина не важна.
- Ожидаемый HTML: `<figure class="wp-block-kadence-image …"><img … src="…/2026/12/14.webp" … class="kb-img wp-image-75" width="960" height="960" srcset=…>` — то есть сработали нормализатор (p11) → Pro-подстановка.
- Дополнительно (по желанию): такой же блок **без** `source` — тогда в черновом городе нужен скопированный `city_hero_image=75` (проверка пути `source='current'`).
- Пустое состояние (по желанию): блок с `source:"13"` и полем, у которого нет значения (например, `para:"acf_meta|city_features"`), — увидеть поведение «пустой `<figure>`/пусто» (фиксируется как факт, не как ошибка).

---

## 5. Параметры UI (только Hero)

| Параметр | Значение (desktop / tablet / mobile) | Где в UI |
|---|---|---|
| Контейнер | 1240 px (`inheritMaxWidth:false`, `maxWidthUnit:"px"`) | Row Layout → «Максимальная ширина» |
| Колонки | 54 / 46 (`columnsUnlocked:true`) | Row Layout → «Макет» → пресет `equal` + индивидуальные ширины |
| Раскладка | desktop 2 кол.; tablet `inherit`; mobile `row` | Row Layout → «Макет» → переключатель устройства |
| Горизонтальный gutter | 62 / 36 / 18 (`custom`, `gutterType:"px"` + device-режимы `custom`) | Row Layout → «Отступ между колонками» |
| Вертикальный gutter | 24 / 24 / 20 (`custom` + device-режимы) | Row Layout → «Отступ между строками» |
| Padding секции | 43 / 36 / 28 сверху, прочие 0 | Row Layout → «Отступы» |
| Внешние отступы | 88 / 52 / 52 (в Part 1 можно 0 — тест одиночной секции; замерять не критично) | Row Layout → «Поля» |
| Выравнивание | `verticalAlignment:"middle"` | Row Layout → «Выравнивание» |
| H1 | 62 / 36 / 35; lh 1.1em; ls −0.047em; `topMargin:0`, `bottomMargin:22`; `#1d211f`; Onest | Advanced Text |
| Лид (при наличии) | 21 / 18 / 17; `#454944`; lh 1.48; `maxWidth:620` | Advanced Text (`htmlTag:"p"`) |
| Кнопки | padding 18/23 (mobile 16/23), radius 15, 16px/600; жёлтая `#ffda31` + белая с рамкой `#dbded5`; `orientation:["row","row","column"]`; **`link` не задаётся** (визуальные кнопки; блок печатает `<span>`) | Advanced Buttons → Single Button (поле «Ссылка» — пустое) |
| Пилюли (eyebrow/чип) | фон `#fff1b8`, radius 99, padding 8/13, 14px/600, ls −0.012em | Single Button (без ссылки) / core/button без URL |
| Изображение (Part 1) | **статическое из медиатеки: вложение 75** (`14.webp`, 960×960); `sizeSlug:"large"`; `imgMaxWidth` 420 / 305 / 260; `align:"center"`; `borderRadius:[28×4]` | Advanced Image → «Выбрать изображение» → «Размер изображения» / «Максимальная ширина» / «Радиус границ» |
| Фон секции | `#faf9f5` | Row Layout → «Фон» |

**Что владелец меняет сам (проверяется в B):** ширины колонок, gutter по устройствам, padding, радиус, размеры/цвета текста, `maxWidth` заголовка, изображение (медиатека) и его размер, тексты и ссылки кнопок, фон секции.

---

## 6. Матрица Desktop / Tablet / Mobile (Hero)

Брейкпоинты блоков Kadence: desktop ≥1025, tablet ≤1024, mobile ≤767.

| Ширина | Ожидаемо |
|---|---|
| **1440** | Контейнер 1240; 2 колонки 54/46 (≈638.6 / 539.4 при gap 62); H1 62px; padding секции 43; изображение 420×420 |
| **768** | `tabletLayout:"inherit"` → 2 колонки (≈362.2 / 305.8, gap 36); H1 36px; `tabletPadding` 36; изображение 305×305 |
| **390** | `mobileLayout:"row"` → 1 колонка; gap 18 / верт. 20; H1 35px; padding 28; изображение 260×260; кнопки в столбик (`orientation[2]:"column"`) |

**Критерии на каждой ширине:** `document.documentElement.scrollWidth - window.innerWidth === 0`; 0 битых изображений; 0 пустых `<figure>` (кроме ожидаемого «пустого» блока Part 2, если он добавлен намеренно); один `<h1>`; 0 JS/console-ошибок; в `logs/php/error.log` новых записей нет.

---

## 7. План проверки динамических значений

### 7.1 Ожидаемые значения и способ проверки (Part 1, страница)

| Проверка | Где смотреть | Ожидаемый результат |
|---|---|---|
| H1 — динамика | HTML страницы | `<h1 …>Работа курьером в Яндекс Еде — Москва</h1>`; **нет** строки `dynamic text placeholder`; в разметке блока — спан с `data-source="13"` и `data-field="post\|post_title"` |
| H1 — типографика | computed/визуально | 62px (1440), 36px (768), 35px (390); `margin-top: 0` (правило темы `1.5em` перекрыто) |
| Вводный текст (пустой) | HTML | **нет** блока/`<p>` от `dynamichtml` (пустой ACF → пустая строка) |
| Fallback (если добавлен) | HTML | текст `M5.2B FALLBACK` в абзаце |
| Eyebrow (если добавлен) | HTML | «Партнёрский проект · Москва» |
| Статическое изображение (Part 1) | HTML + computed (UI-панель Advanced Image) | во **второй колонке**; `<img … src="…/2026/12/14.webp" … class="kb-img wp-image-75" width="960" height="960" srcset=…>`; отображается **420×420 / 305×305 / 260×260** (1440/768/390); `border-radius: 28px`; **нет `ajax-loader.gif`**; битых изображений — 0; пустых `<figure>` — 0 |
| Кнопки/чип | HTML/визуально | 2 кнопки: `<span class="kb-button …">` **без `href`** (не `<a href="#">`), жёлтая `#ffda31` и белая с рамкой `#dbded5`, padding/радиус как в §5; чип-пилюля; на 390 — кнопки в столбик |
| Редактор | Gutenberg | 0 невалидных блоков; динамические привязки сохраняются после сохранения и переоткрытия; `POST /wp/v2/pages/<id>` → 200 |
| Правки в UI | панели блоков | изменить `maxWidth` 1240→1200, gutter 62→40, ширину колонок, размер H1, `imgMaxWidth` 420→360 и «Радиус границ» 28→24 у изображения (панель Advanced Image: «Размер изображения» / «Максимальная ширина» / «Радиус») → значения меняются на фронте; вернуть исходные |

### 7.2 Ожидаемые значения и способ проверки (Part 2, черновой `yc_city`)

| Проверка | Где | Ожидаемо |
|---|---|---|
| Dynamic Image сработал | HTML чернового города (предпросмотр под администратором) | `<img … src="…/2026/12/14.webp" … class="kb-img wp-image-75" width="960" height="960" srcset=…>`; **нет** `ajax-loader.gif` |
| Нормализатор активен | HTML | тег `<img … />` (self-closing) в месте вывода |
| Пустое состояние (если добавлено) | HTML | пустой `<figure>`/отсутствие изображения — фиксируется как факт |

### 7.3 Порядок выполнения проверок (когда этап B будет разрешён)

1. Снять «до»-состояние: список страниц/городов (чтобы потом доказать отсутствие изменений), HTTP Москвы.
2. Создать черновую страницу Part 1 (draft), задать `_kad_post_layout=fullwidth`, `_kad_post_title=hide`.
3. Собрать Hero в Gutenberg (администратор), сохранить, переоткрыть (проверка валидности и сохранности привязок).
4. Замеры 1440 / 768 / 390 (Playwright/DevTools): ширины, gutter, шрифты, изображение, overflow.
5. Проверка редактируемости: изменить 3–4 параметра в UI (в т.ч. параметры статического изображения: размер/ширина/радиус) → замерить → вернуть.
6. Part 2: создать черновой `yc_city`, добавить блок в `post_content`, открыть предпросмотр под администратором, проверить HTML изображения.
7. Снять «после»-состояние, сверить с «до» (Element 128/137/города/настройки не изменились).
8. Отчёт `ASTRA_M5_2_B_PRACTICAL_TEST_REPORT.md` (новый) + откат/удаление черновиков (по решению владельца — удалить сразу после фиксации результатов).

**Важно про `is_singular('yc_city')` в Part 2:** предпросмотр черновика должен открываться под администратором (`?p=<id>&preview=true`); ожидается `is_singular('yc_city') === true` — это проверяется косвенно: сработал нормализатор (тег `<img … />` + подстановка `14.webp`). Если изображение осталось `ajax-loader.gif` — значит контекст не тот, и Part 2 нужно повторить/разобрать.

---

## 8. План отката этапа B

Этап B создаёт **только временные объекты** (черновики) и не меняет существующие. Откат — удаление этих объектов.

| Шаг | Действие | Проверка |
|---|---|---|
| 1 | Черновая страница Part 1 → «Удалить» (в корзину), затем окончательно | `wp_posts` не содержит записи с slug `m5-2b-hero-test…`; список страниц совпадает с исходным (6 publish + 3 draft: 58, 59, 137) |
| 2 | Черновой `yc_city` Part 2 (если создавался) → удалить окончательно | список `yc_city` снова 20 (ID 13–32) |
| 3 | Проверка: Element 128 (`publish`, 231 блок, sha256 `b843c909…`), страница 137 (`draft`, 25 689 симв.), Москва 13 (ACF не менялась), HTTP Москвы 200 / 211 551 симв. | совпадение с «до» |
| 4 | Проверка: настройки/меню/таксономии без изменений (черновики не публикуются и в меню не добавляются) | — |

**Резервная копия перед B** повторно не требуется для существующих объектов (их не трогаем); копия этапа A (`_backup_astra_m5_2_a_element128_20261224_082206`) остаётся нетронутой как страховка. Для создаваемых черновиков откат = удаление; дополнительно снимается снимок «до» (список записей + HTTP Москвы), чтобы доказать отсутствие побочных изменений.

**Если что-то пошло не так на Part 2** (черновой город): удалить запись `yc_city` (в корзину → окончательно); на Москву/другие города это не влияет (маршрутизация и условия Element не менялись).

---

## 9. Критерии PASS этапа B

**Part 1 (страница) — обязательно:**
1. Hero собран нативными блоками: `kadence/rowlayout` (2 колонки) + `kadence/column` ×2; **0 строк собственного CSS**; в редакторе **0 невалидных** блоков.
2. Замеры 1440: контейнер 1240, колонки 54/46 (±1–2 px), gutter 62, padding 43, H1 62, `margin-top` H1 = 0.
3. Замеры 768: `inherit`, 2 колонки, gutter 36, padding 36, H1 36.
4. Замеры 390: 1 колонка, gutter 18/20, padding 28, H1 35, кнопки в столбик.
5. Overflow = 0 на всех трёх ширинах; 0 битых изображений; **`ajax-loader.gif` отсутствует**; один `<h1>`.
5.1. **Статическое изображение (Part 1):** attachment **75** (`2026/12/14.webp`, `wp-image-75`, `width/height 960`), **вторая колонка**, размеры **420×420 / 305×305 / 260×260** на 1440/768/390, `border-radius: 28px`; параметры меняются через UI (выбор изображения, «Размер изображения», «Максимальная ширина», «Радиус границ»).
5.2. **Кнопки (Part 1):** `<span class="kb-button …">` **без `href`** (никаких `<a href="#">`); оформление сохранено (жёлтая `#ffda31` / белая с рамкой `#dbded5`, padding 18/23, радиус 15, 16px/600); на 390 — в столбик.
6. Динамический H1: **«Работа курьером в Яндекс Еде — Москва»**, без `dynamic text placeholder`.
7. `dynamichtml` с пустым `city_intro` → **блока нет** (нет пустого контейнера/абзаца).
8. Редактируемость: 3–4 параметра меняются через UI и отражаются на фронте; привязки сохраняются после сохранения и переоткрытия; `POST /wp/v2/pages/<id>` → 200.
9. Element 128, страница 137, Москва 13, прочие 19 городов, PHP/CSS/JS, маршрутизация, настройки WP — **без изменений**.

**Part 2 (черновой `yc_city`, Dynamic Image) — обязательно (или этап B = PARTIAL):**
10. `<img … src="…/2026/12/14.webp" … class="kb-img wp-image-75" width="960" height="960" …>`; нет `ajax-loader.gif`; тег self-closing (нормализатор сработал).
11. Предпросмотр под администратором открывается, `is_singular('yc_city')` действует (косвенно — по п.10).

**Дополнительно (не блокирует PASS ядра, фиксируется в отчёте):** eyebrow `post|post_title` на `singlebtn`; fallback-проба `M5.2B FALLBACK`; пустое состояние динамического изображения.

**PARTIAL:** если Part 2 не выполнялась/не согласована — пункты 1–9 PASS, пункт 10 переносится на этап D, статус этапа B — **PARTIAL** (аналогично M5.0B).
**FAIL:** если H1/динамика не выводятся при корректном `source=13`; если замеры расходятся сверх допуска; если требуются CSS-правки для базовой композиции; если затронуты Element 128/137/города/настройки.

---

## 10. Риски и неподтверждённые механики

| # | Риск / механика | Статус | Как обрабатывать в B |
|---:|---|---|---|
| 1 | **Dynamic Image на `page` не работает** (нормализатор только `yc_city`) | **CONFIRMED** по коду | В Part 1 **не используется** — вместо неё статическое изображение (attachment 75); Dynamic Image — только Part 2 (или перенос на D) |
| 1.1 | Статическое `kadence/image` на `page` (без нормализатора) | **CONFIRMED** (`ASTRA_M5_0D` §4: статический блок печатает `<img … />`, нормализатор его не затрагивает) | Основной вариант изображения в Part 1 (замеры 420/305/260, радиус 28) |
| 1.2 | `singlebtn` без `link` — визуальная кнопка без ссылки | **CONFIRMED** по коду (`singlebtn-block.php:527`: пустой `link` → тег `span`, классы кнопки сохраняются) | Кнопки Part 1 без фиктивных `#`; проверить визуально, что оформление не изменилось |
| 2 | `source="13"` в Advanced Text (Replacement): запись `data-source` в спан и подстановка | **CONFIRMED** по коду (JS-генерация + PHP-разбор), на фронте **не проверялось** | Основная проверка B (H1) |
| 3 | `source="13"` у `dynamichtml` (атрибут `source`) | **CONFIRMED** по коду (`dynamichtml-block.php:572, 610`) | Проверка на пустом `city_intro` (отсутствие вывода) |
| 4 | `source="13"` у `kadence/image` | **CONFIRMED** по коду (`854-855`), на фронте **не проверялось** | Part 2 |
| 5 | `post|post_title` + `before` в Replacement | **CONFIRMED** по коду (`1717`, `2925-2930`), на фронте **не проверялось** | H1 + eyebrow (решение FINAL §1 п.4) |
| 6 | `singlebtn` с `kadenceDynamic.content` | `ktdynamic` есть (схема), на фронте не проверялось | Опционально (eyebrow) |
| 7 | `_kad_post_layout=fullwidth` + `_kad_post_title=hide` на `page` | **CONFIRMED** (M5.1.7, page 137) | Обязательно задать в Part 1 |
| 8 | KSES / порядок атрибутов спана (`data-*` до `class`) | **CONFIRMED** (M5.0C, M5.1) | Правки только под администратором; после сохранения проверить порядок |
| 9 | Пустой `city_intro` → блок `dynamichtml` не выводится | **CONFIRMED** (M5.0C) | Проверка B |
| 10 | `h1_title` Replacement + fallback (прод-Москва) | **CONFIRMED** (M5.1) | В B не перепроверяется (H1 намеренно на `post_title`) |
| 11 | REST-сохранение тестовой страницы (OOM) | Риск низкий (страница мала) | Проверять `POST` → 200 и `logs/php/error.log` |
| 12 | Part 2: `is_singular('yc_city')` в предпросмотре черновика | **не проверялось** | Косвенная проверка по нормализатору/картинке |
| 13 | Черновик `yc_city` попадёт в каталог/архив | Черновик не публикуется → публичные запросы его не видят | Проверить каталог `/rabota-kurerom/` до/после |
| 14 | Забытые тестовые объекты после B | — | Откат по §8 обязателен (до отчёта или сразу после фиксации результатов) |

---

## 11. Рекомендация по тестовому контексту

**Рекомендуется: вариант C (черновая `page` + явный `source="13"`) — для основной части этапа B, и вариант A (черновой `yc_city`) — как отдельная минимальная Part 2 только для Dynamic Image.**

Почему:
- **`source="13"`** — единственный подтверждённый кодом способ получить ACF Москвы без копирования данных и без изменения Москвы/ACF (штатный пикер источника Kadence Pro; для Replacement пишется `data-source`);
- **`page`** даёт чистые замеры геометрии (1240, 54/46, gutter, типографика, адаптив) без legacy-обвязки города, не требует правок PHP/маршрутизации и легко удаляется;
- **Dynamic Image требует `yc_city`** (нормализатор ограничен `is_singular('yc_city')`) — поэтому нужна минимальная Part 2 на черновом `yc_city`: это **единственный** способ проверить картинку в этапе B без правок кода;
- путь `source='current'` (как в будущем общем шаблоне) в B не проверяется — он будет проверен на этапе D/E на Москве (Element 128), где `get_the_ID()` = 13 естественно.

**Что требуется от владельца для запуска этапа B:**
1. Разрешение на создание **черновой страницы** (Part 1) с `_kad_post_layout=fullwidth`, `_kad_post_title=hide`.
2. Разрешение на создание **чернового `yc_city`** (Part 2) — либо решение отложить проверку Dynamic Image на этап D (тогда B = PARTIAL).
3. Подтверждение, что тестовые объекты удаляются сразу после фиксации результатов (§8).

**Чего делать не следует:** менять нормализатор/маршрутизацию под тест; создавать Template Element в этапе B; писать что-либо в ACF Москвы; вставлять Hero в `post_content` Москвы или в Element 128.

---

## 12. Подтверждение READ-ONLY (этот шаг)

- Выполнялись только чтение файлов плагинов/темы, чтение схемы блоков и подготовка этого документа; запросов на запись в БД, файлы сайта, ACF, Element 128 или страницу 137 не было.
- Создан **один файл** — `Референс/ASTRA_M5_2_B_TEST_PLAN.md`.
- Резервная копия этапа A (`_backup_astra_m5_2_a_element128_20261224_082206`) не изменялась.
- **Этап B не выполнялся.** Ожидается проверка плана и отдельное разрешение владельца.







