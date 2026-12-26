# ASTRA-M5.2.2 — Финальная карта компонентов городского шаблона (FINAL)

**Дата:** 24.12.2026
**Проект:** `c:\Users\user\Local Sites\ya-kurier`
**Статус:** **финальный архитектурный документ** (объединяет и заменяет `ASTRA_M5_2_CITY_COMPONENT_MAP_REPORT.md` и `ASTRA_M5_2_1_DECISION_ADDENDUM.md`; при расхождении приоритет у этого файла).
**Стек:** WordPress 7.2 · Kadence Theme 1.6.0.2 · Theme Kit Pro 1.3.3 · Kadence Blocks 3.9.5 · Blocks Pro 2.9.5 · ACF Free 6.8.13.1 · Rank Math 1.0.285.
**Режим:** READ-ONLY по сайту. Создан только этот файл.
**Объект:** один общий Template Element (`kadence_element`, `replace_single_content`) для всех 20 городов `yc_city`; Москва (ID 13) — пилот.
**Исходное состояние на момент документа:** Element 128 (`publish`, 231 блок, 47 517 Б), страница 137 (`draft`), ACF — 4 local-группы / 25 полей, значения ACF есть только у Москвы (11 из 25), `post_content` пуст у всех 20.

Обозначения статусов: **CONFIRMED** — проверено кодом/рантаймом/практикой; **PROPOSED** — предложено, требует проверки или согласования; **NOT VERIFIED** — не подтверждено, использовать нельзя без проверки; **BLOCKER** — без решения реализация/масштабирование невозможны.

---

## 1. Зафиксированные решения

| # | Решение | Статус | Следствие для карты |
|---:|---|---|---|
| 1 | **Один общий Template Element** для всех российских городов (включая Москву); отдельный шаблон/элемент для города не создаётся | **CONFIRMED** (принято) | Композиция и тексты — один раз в Element 128; городское — в ACF; масштабирование только через условие Element + маршрутизацию |
| 2 | **Astra 2.0: Onest, контейнер 1240 px, радиус панели 34 px**; источник истины — **утверждённые скриншоты** (замер: 1240 px, `#faf9f5`), затем прототип 2.0, затем токены WP | **CONFIRMED** (принято) | Прототип «Город» (Manrope/1200/38) и `DESIGN_SYSTEM_SPEC.md` — исторические, при конфликте отклоняются |
| 3 | **Существующие PHP-регистрации ACF не менять** (4 local-группы, 25 полей) | **CONFIRMED** (принято) | Новые поля не создаются; недостающие привязки делаются в блоках Element, не в схеме |
| 4 | **Название города — `post|post_title`**, если практическая проверка подтвердит корректный вывод | **PROPOSED** (проверка на этапе B) | Шаблонные строки с городом (H2 калькулятора, Steps, CTA, eyebrow) переводятся на `post|post_title` только после подтверждения; до этого — заглушка/импорт `h1_title` |
| 5 | **Общие секции не зависят от незаполненных городских переключателей** | **CONFIRMED** (принято) | 8 общих секций не оборачиваются в `kadenceConditional` по `section_*`; скрытие — только по данным (Local, локальные FAQ, Content zone) |
| 6 | **Не использовать корневую обёртку `.yk-city-page`** | **CONFIRMED** (принято) | Шаблон = плоский список верхнеуровневых `kadence/rowlayout`; правила `astra-city-blocks.css` (в т.ч. конфликтное `.yk-city-page .kb-row-layout-wrap`) не применяются |
| 7 | **Для новой стилизации не наследовать конфликтующие старые правила** | **CONFIRMED** (принято) | Никаких `.yk-city-*` классов в новом шаблоне; файл CSS не удаляется и не правится в M5.2 (отдельная уборка) |
| 8 | **Content zone исключена из первой реализации** до отдельного безопасного теста | **CONFIRMED** (принято) | Секции Content zone в шаблоне нет; `post|post_content` в `dynamichtml` — запрещён; `[yk_city_content]` — NOT VERIFIED |
| 9 | **CTA-кнопка — только при наличии настоящей партнёрской ссылки** | **CONFIRMED** (принято) | `yk_get_affiliate_url()` пуст → кнопок нет; вставляется вручную после появления URL (или согласованное решение) |
| 10 | **Не включать все 20 городов одновременно** | **CONFIRMED** (принято) | Поэтапное расширение: Москва → пилот №2 → группы 3–5 городов (этап I) |

### 1.1 Что отменено/исправлено относительно M5.2 (по итогам M5.2.1)

| Было в M5.2 | Финально | Причина |
|---|---|---|
| `kadence/accordion { titleTag:"h3", titleBorderColor:"…" }` | `titleTag` — только у `kadence/pane`; `titleBorderColor` не существует; цвет разделителей — `contentBorderColor` (**NOT VERIFIED**) | атрибутов нет в `block.json` 3.9.5 |
| `align:"full"` для полноширинного фона | **не используется** (NOT VERIFIED); фон секции ограничен контейнером; белый фон вне 1240 принимается или решается отдельным CSS | `bgColor` выводится на `.kb-row-layout-id{uid}` (0,1,0), отдельного CSS для `align:full` нет |
| `iconStyle:"plus"` у аккордеона | **NOT VERIFIED** (default `basic`; значения в исходниках не найдены) | проверить на этапе B |
| Корневая обёртка `core/group.yk-city-page` как вариант | **запрещена** | конфликт специфичности 0,2,0 против 0,1,0 |
| Content zone: `[yk_city_content]` как рекомендуемая архитектура | **исключена из первой реализации**; статус NOT VERIFIED | поведение в REST-рендере Element не проверялось |
| Дефектный `kadence/rowlayout` в Local | устраняется при пересборке секции (этап E) | нет `columns`/`colLayout`, пустая колонка |

---

## 2. Источник истины дизайна (кратко)

| Источник | Значение | Статус |
|---|---|---|
| Утверждённые скриншоты (`Референс от Астра общий/screenshots/*`) | замер: контейнер **1240 px**, фон `#faf9f5`, Onest (прототип 2.0) | **приоритет 1** |
| Прототип 2.0 (`docs/DESIGN_SYSTEM.md`, `docs/DESIGN_TOKENS.md`, `src/index.css`, `sections.css`) | Onest 100–900; H1 36–62, H2 31–46, H3 22–27; текст 17/1.55; панели **34**, карточки **26**, поля 15; `#1d211f/#ffda31/#e3e4dc/#f2f1e9/#faf9f5` | приоритет 2 |
| Реализованные токены WP (`astra-foundation.css`, `astra-city.css`) | совпадает с п.2 (Onest, 1240, 34/26/15) | приоритет 3 |
| Прототип «Город» (Manrope, 1200, radius 38, `#20221e/#ffda36`) | итерация 20.12, раньше 2.0 (21.12) | исторический, отклоняется |
| `DESIGN_SYSTEM_SPEC.md` (Golos Text, `--yk-*`) | ранняя спецификация | исторический, отклоняется |

Подробности и таблица спорных параметров — `ASTRA_M5_2_1_DECISION_ADDENDUM.md` §4.1–4.4.

---

## 3. Архитектура шаблона (оболочка)

### 3.1 Структура

- **Element 128 = плоский список** из 10 верхнеуровневых `kadence/rowlayout` (по одному на секцию). Обёртка `core/group.yk-city-page` **не используется**.
- Каждая секция задаёт сама: `columns:1`, `colLayout:"equal"`, `kbVersion:2`, `maxWidth:1240` + `maxWidthUnit:"px"` + `inheritMaxWidth:false`, внешние отступы `margin:[88,"","",""]` + `tabletMargin` 52 + `mobileMargin` 52, фон/границы/радиусы/паддинги.
- Якоря: `anchor:"calc"` (Calculator), `"conditions"`, `"steps"`, `"faq"` — обязательны (на них ссылаются кнопки Hero и навигация).
- `uniqueID` уникален на страницу; классы `kb-image{uniqueID}` / `kt-adv-heading{uniqueID}` вручную не задаются.
- Никаких `.yk-city-*` классов: правила `astra-city-blocks.css` к новому шаблону не применяются (файл не удаляется; судьба — отдельная уборка).

### 3.2 Фон страницы

- Фон секций — `bgColor` у панелей (`#fff1b8`, `#1d211f`, `#ffda31`, `#ffffff`) и `#faf9f5` у «бумажных» секций.
- Вне 1240-контейнера фон остаётся белым (`--global-palette9`). `align:"full"` **не используется** (NOT VERIFIED). Это **принятое отличие** (`known-limitations` §6 #13); при требовании полной заливки — отдельное согласованное решение (CSS или глобальные цвета Customizer, меняющие весь сайт).

### 3.3 Обязательные правила сборки

1. `colLayout` — всегда (иначе «Select Your Layout» в редакторе).
2. `kbVersion:2` — только у `rowlayout`, `column`, `infobox`, `testimonials`, `advancedgallery`, `googlemaps`, `slider`.
3. Gutter по устройствам: вместе с `columnGutter:"custom"` / `collapseGutter:"custom"` — обязательно `tabletGutter:"custom"`, `mobileGutter:"custom"`, `tabletRowGutter:"custom"`, `mobileRowGutter:"custom"` (иначе 768/390 берут desktop-значение).
4. Заголовки: явные `topMargin`/`bottomMargin`; H1 — `topMargin:0` (тема даёт `1.5em`).
5. Пилюли: `core/buttons`+`core/button` без URL или `kadence/singlebtn` без ссылки; `advancedheading[htmlTag:"span"]` запрещён.
6. Динамика: Advanced Text — только Replacement; тексты/HTML — `dynamichtml`; изображение — `kadence/image` Dynamic + нормализатор p11; условия — на блоках с `ktdynamic`.
7. Никаких пустых колонок/секций; скрытие — условием по данным, а не пустым контентом.
8. Изображения — только медиатека (attachment ID).
9. Правки Element — только в Gutenberg под администратором (KSES ломает порядок `data-*` у placeholder-спана).

---

## 4. Окончательная карта 11 секций

Формат: **Astra** → **блоки (дерево)** → **параметры/UI** → **данные и условия** → **адаптив** → **CSS**.
Общее для всех: контейнер 1240 (`inheritMaxWidth:false`), `kbVersion:2`, внешние отступы 88/52/52, `uniqueID` уникален.

### 4.1 Hero

- **Astra:** 2 колонки `1.16fr/1fr`, padding сверху `clamp(36px,3vw,44px)`; слева крошки, пилюля-eyebrow с пином (`#fff1b8`, radius 99, padding 7/13, 14px), H1 62/730, лид 21 `#454944` max 620, чип, 2 кнопки (жёлтая + белая с рамкой `#dbded5`); справа иллюстрация `14.webp` (`max-height:420px`, contain). DOM-порядок: текст → арт (`hero.php:57, 89`).
- **Дерево (рецепт проверен M5.1.7, 0 CSS):**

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
│  ├─ core/shortcode                          → [yk_city_breadcrumbs]
│  ├─ kadence/singlebtn { link:"", background:"#fff1b8", color:"#1d211f", borderRadius:["99"×4],
│  │     padding:["8","13","8","13"], icon:"pin", iconSide:"left", iconColor:"#1d211f",
│  │     kadenceDynamic.content:{ field:"post|post_title", before:"Партнёрский проект · ", shouldReplace:1 } }   ← PROPOSED (проверка этапа B)
│  ├─ kadence/advancedheading (level:1)  size:62, tabSize:36, mobileSize:35, lineHeight:1.1, lineType:"em",
│  │     letterSpacing:-0.047, letterSpacingType:"em", color:"#1d211f", topMargin:0, bottomMargin:22,
│  │     typography:"Onest Variable",
│  │     kadenceDynamic.content:{ field:"post|post_custom_field", para:"acf_meta|h1_title",
│  │        fallback:"Работа курьером в Яндекс Еде — Москва", shouldReplace:1 }
│  ├─ kadence/dynamichtml { field:"post|post_custom_field", metaField:"acf_meta|city_intro" }
│  ├─ core/buttons → core/button (без URL)   background #fff1b8, radius 99, padding 8/13, 14px/600  ← «3 формата: пеший, вело, авто»
│  └─ kadence/advancedbtn { hAlign:"left", gap:["16","16","16"], orientation:["row","row","column"],
│         margin:[{desk:["20","0","0","0"], tablet:["20","0","0","0"], mobile:["18","0","0","0"]}] }
│     ├─ kadence/singlebtn { link:"#calc", background:"#ffda31", color:"#1d211f", padding:["18","23","18","23"],
│     │     mobilePadding:["16","23","16","23"], borderRadius:["15"×4], typography 16px/600 }  ← «Рассчитать доход»
│     └─ kadence/singlebtn { link:"#steps", background:"#ffffff", borderStyle:"solid", border:"1px #dbded5", color:"#1d211f" } ← «Как стать курьером»
└─ kadence/column { id:2, kbVersion:2, verticalAlignment:"middle" }
   └─ kadence/image { id:75, sizeSlug:"large", align:"center", imgMaxWidth:420, imgMaxWidthTablet:305,
         imgMaxWidthMobile:260, borderRadius:["28"×4],
         kadenceDynamic.url:{ field:"post|post_custom_field", para:"acf_meta|city_hero_image" } }
```

- **Данные/условия:** H1 — `h1_title` (CONFIRMED-привязка; для 19 городов требуется значение — **BLOCKER**); лид — `city_intro` (`dynamichtml`, пусто → блок исчезает); изображение — `city_hero_image` (без значения → пустой `<figure>` — **BLOCKER**); eyebrow — `post|post_title` (**PROPOSED**). Секция не скрывается.
- **CSS:** не требуется; опционально `font-weight:730`, `text-wrap:balance`.

### 4.2 Calculator

- **Astra:** H2 + лид; панель `#fff`, рамка `1px #e3e4dc`, radius 34, padding `clamp(16px,2vw,24px)`, тень; `[yandex_calc]`; method-блок `max-width:920` (5 групп «H3 + список»).
- **Дерево:**

```
kadence/rowlayout { columns:1, colLayout:"equal", kbVersion:2, anchor:"calc", maxWidth:1240, inheritMaxWidth:false,
    margin:[88,…], tabletMargin:[52,…], mobileMargin:[52,…], bgColor:"#faf9f5" }
└─ kadence/column { kbVersion:2 }
   ├─ kadence/advancedheading (level:2)  size:46, tabSize:31, mobileSize:31, lineHeight:1.1, letterSpacing:-0.047,
   │     maxWidth:["960","",""], topMargin:0, bottomMargin:24,
   │     kadenceDynamic.content:{ field:"post|post_title", before:"Калькулятор дохода курьера в городе ", shouldReplace:1 }  ← PROPOSED
   ├─ kadence/advancedheading (htmlTag:"p")  лид: size 18/16, #525752, maxWidth 780, topMargin −10, bottomMargin 0
   ├─ kadence/rowlayout { columns:1, colLayout:"equal", kbVersion:2, topMargin:28, background:"#ffffff",
   │     border:"#e3e4dc", borderWidth:[1,1,1,1], borderStyle:"solid", borderRadius:["34"×4], mobileBorderRadius:["24"×4],
   │     padding:[24,24,24,24], tabletPadding:["16"×4], mobilePadding:["12"×4] }
   │  └─ kadence/column → core/shortcode [yk_city_calc]
   └─ kadence/rowlayout { columns:1, colLayout:"equal", kbVersion:2, maxWidth:920, inheritMaxWidth:false, topMargin:36 }
      └─ kadence/column → 5 × ( advancedheading level:3 size:20 topMargin:26 bottomMargin:8 + core/list | advancedheading p )
```

- **Данные/условия:** город — `post|post_title` (**PROPOSED**); секция не скрывается переключателем (решение 5). Калькулятор — существующий плагин (не менять).
- **CSS:** тень панели (`box-shadow`) — по согласованию; `maxWidth:920` вложенного Row Layout — **проверить** (⚠).

### 4.3 Formats

- **Astra:** 3 карточки (`repeat(3,1fr)`, gap 24), белые, radius 26, арт `1.51` (3/4/5.webp), тело `clamp(18px,2vw,30px)`, H3 25, описание 16/1.5, подзаголовки H4 14/650, списки 15/1.45 с зелёными маркерами, кнопка 48px радиус 15; примечание `max-width:900`, calc-note, ссылка на калькулятор.
- **Дерево (проверено M5.1.7, 0 CSS):**

```
kadence/rowlayout { columns:1, colLayout:"equal", kbVersion:2, maxWidth:1240, inheritMaxWidth:false,
    margin:[88,…], tabletMargin:[52,…], mobileMargin:[52,…], padding:[0,0,0,0], bgColor:"#faf9f5" }
└─ kadence/column { kbVersion:2 }
   ├─ kadence/advancedheading (level:2)  H2 (46/31/31, maxWidth 960, bottomMargin 24)
   ├─ kadence/advancedheading (htmlTag:"p")  лид (18/16, #525752, maxWidth 780, topMargin −10)
   ├─ kadence/rowlayout { columns:3, colLayout:"equal", columnsInnerHeight:true, kbVersion:2, topMargin:28,
   │      columnGutter:"custom", customGutter:["24","14","14"], gutterType:"px", tabletGutter:"custom", mobileGutter:"custom",
   │      collapseGutter:"custom", customRowGutter:["24","14","14"], rowGutterType:"px", tabletRowGutter:"custom", mobileRowGutter:"custom",
   │      tabletLayout:"two-grid", mobileLayout:"row", padding:[0,0,0,0] }
   │  ├─ kadence/column (карточка) { background:"#ffffff", border:"#e3e4dc", borderWidth:[1,1,1,1], borderStyle:"solid",
   │  │      borderRadius:["26"×4], mobileBorderRadius:["24"×4], padding:[0,0,0,0], verticalAlignment:"top", kbVersion:2 }
   │  │  ├─ kadence/image { id:125|126|127, sizeSlug:"full", align:"center",
   │  │  │      borderRadius:["25","25","0","0"], mobileBorderRadius:["23","23","0","0"] }
   │  │  └─ kadence/column (тело) { padding:[29,29,29,29], tabletPadding:["18"×4], mobilePadding:["18"×4] }
   │  │     ├─ advancedheading level:3 (27/22/22, lh 1.2, ls −0.035) + advancedheading p (16/1.5, #525752, topMargin 12, bottomMargin 4)
   │  │     ├─ advancedheading level:4 «Что нужно» (14/1.35, 700, topMargin 16, bottomMargin 4) + core/list → core/list-item (15px/1.45, #525752, padding-left 18)
   │  │     ├─ advancedheading level:4 «Ограничения» + core/list → core/list-item
   │  │     └─ advancedbtn { hAlign:"left", margin-top 20/20/18 } → singlebtn { widthType:"full", padding:["15","16","15","16"],
   │  │            borderRadius:["15"×4], background:"#ffda31", color:"#1d211f", link:"#calc" }
   │  ├─ kadence/column … (126, 4.webp)   ├─ kadence/column … (127, 5.webp)
   ├─ kadence/advancedheading (htmlTag:"p")  примечание (maxWidth 900, 15px, muted)
   ├─ kadence/advancedheading (htmlTag:"p")  calc-note (16px)
   └─ kadence/advancedbtn → singlebtn (вторичная, link:"#calc")  «Посчитать доход в калькуляторе»
```

- **Данные/условия:** общие (изображения — медиатека 125/126/127); секция не скрывается переключателем.
- **Адаптив:** 1440 — 3 колонки; 768 — `two-grid` (2 колонки); 390 — `row` (1 колонка).
- **CSS:** не требуется; опционально `margin-top:auto` кнопки, `li::marker` (или `listitem.markColor` — **NOT VERIFIED**).

### 4.4 How it works

- **Astra:** панель `#fff1b8`, radius 34, padding `clamp(28px,4vw,60px)`; 4 шага (иконка 52×52 белая плитка radius 16, пунктирный коннектор, H3 21, текст 16/1.55); примечание.
- **Дерево:**

```
kadence/rowlayout { columns:1, colLayout:"equal", kbVersion:2, maxWidth:1240, inheritMaxWidth:false,
    bgColor:"#fff1b8", borderRadius:["34"×4], mobileBorderRadius:["24"×4],
    padding:[56,56,56,56], tabletPadding:["38"×4], mobilePadding:["24","19","24","19"], paddingUnit:"px",
    margin:[88,…], tabletMargin:[52,…], mobileMargin:[52,…] }
└─ kadence/column { kbVersion:2 }
   ├─ kadence/advancedheading (level:2)  H2 (46/31/31, maxWidth 960, bottomMargin 24)
   ├─ kadence/advancedheading (htmlTag:"p")  лид (18/16, #525752, maxWidth 780, topMargin −10)
   ├─ kadence/rowlayout { columns:4, colLayout:"equal", kbVersion:2, topMargin:32,
   │      columnGutter:"custom", customGutter:["24","24","16"], gutterType:"px", tabletGutter:"custom", mobileGutter:"custom",
   │      collapseGutter:"custom", customRowGutter:["24","24","20"], rowGutterType:"px", tabletRowGutter:"custom", mobileRowGutter:"custom",
   │      tabletLayout:"two-grid", mobileLayout:"row" }
   │  └─ kadence/column × 4: kadence/icon { icons:[{icon:<из библиотеки Kadence>, size:52}] }
   │        + advancedheading level:3 (size 21, topMargin 22, bottomMargin 9) + advancedheading p (16/1.55, #525752)
   └─ kadence/advancedheading (htmlTag:"p")  примечание (16/1.55, #525752, topMargin 28)
```

- **Данные/условия:** общие; секция не скрывается переключателем.
- **⚠ Проверить:** иконки `kadence/icon` (библиотека ≠ SVG темы) — подобрать ближайшие или принять отличие; пунктирный коннектор — `::after` (CSS) или отказаться.
- **Адаптив:** 4 → `two-grid` (2×2) → `row` (1 колонка).

### 4.5 Conditions

- **Astra:** grid `0.75fr 1fr` gap 5%; слева H2 + лид + иллюстрация `6.webp` (`max-height:300px`); справа аккордеон из 5 пунктов (разделитель `border-bottom 1px #d9dbd3`, summary 18px/610, `+`-маркер) и callout (`#f2f1e9`, radius 20, padding 22/24). ≤760 — одна колонка, иллюстрация скрыта.
- **Дерево (исправленный рецепт аккордеона):**

```
kadence/rowlayout { columns:2, colLayout:"equal", columnsUnlocked:true, kbVersion:2, anchor:"conditions",
    firstColumnWidth:43, secondColumnWidth:57, columnGutter:"custom", customGutter:["48","28","16"], gutterType:"px",
    tabletGutter:"custom", mobileGutter:"custom", maxWidth:1240, inheritMaxWidth:false, verticalAlignment:"top",
    margin:[88,…], tabletMargin:[52,…], mobileMargin:[52,…], bgColor:"#faf9f5" }
├─ kadence/column { kbVersion:2 }
│  ├─ kadence/advancedheading (level:2)  «Условия и требования»
│  ├─ kadence/advancedheading (htmlTag:"p")  лид
│  └─ kadence/image { id:67, sizeSlug:"large", imgMaxWidth:320, imgMaxWidthTablet:280, imgMaxWidthMobile:260 }
└─ kadence/column { id:2, kbVersion:2 }
   ├─ kadence/accordion { paneCount:5, showIcon:true, iconStyle:<значение из UI — проверить>, iconSide:"right",
   │        contentBgColor:"transparent", contentBorderColor:"#d9dbd3", titleBorder:[{top:["","",""],right:["","",""],bottom:["0.5","0.5","0.5"],left:["","",""]}] }
   │  └─ kadence/pane × 5 { title:"…", titleTag:"h3" } → advancedheading p / core/list
   └─ kadence/column { background:"#f2f1e9", borderRadius:["20"×4], padding:[22,24,22,24], topMargin:24 }
        ├─ kadence/advancedheading (level:4) «Перед стартом» (17px/650)
        └─ kadence/advancedheading (htmlTag:"p") (16/1.55, #525752)
```

- **Важно (исправление M5.2):** у `kadence/accordion` **нет** `titleTag` (он у `kadence/pane`) и **нет** `titleBorderColor`; цвет разделителей задаётся `contentBorderColor` — **NOT VERIFIED**, проверить на этапе B. Значения `iconStyle` (кроме default `basic`) не подтверждены — **NOT VERIFIED**.
- **Резерв:** `core/details` × 5 (нативный блок) + callout-колонка; тогда `+`-маркер и разделители — CSS.
- **Данные/условия:** общие; не скрывается переключателем.
- **Адаптив:** 1440/768 — 43/57; 390 — `row`; иллюстрацию скрыть на мобильном (`column.vsmobile:true` — у `column`/`rowlayout` есть `vsdesk/vstablet/vsmobile`).

### 4.6 Steps

- **Astra:** тёмная панель `#1d211f`, radius 34, padding `clamp(28px,4vw,60px)`; H2 белый, лид `#ccd0cb`; 4 шага: жёлтый номер 38/730, H3 24, текст `#ccd0cb`; callout на `rgba(255,255,255,.08)`; CTA-кнопка жёлтая только при реальном URL; примечание.
- **Дерево:**

```
kadence/rowlayout { columns:1, colLayout:"equal", kbVersion:2, anchor:"steps", maxWidth:1240, inheritMaxWidth:false,
    bgColor:"#1d211f", borderRadius:["34"×4], mobileBorderRadius:["24"×4],
    padding:[56,56,56,56], tabletPadding:["38"×4], mobilePadding:["24","19","24","19"], paddingUnit:"px",
    margin:[88,…], tabletMargin:[52,…], mobileMargin:[52,…] }
└─ kadence/column { kbVersion:2 }
   ├─ kadence/advancedheading (level:2, color:"#ffffff")  «Как начать работать курьером в {Городе}»
   │     kadenceDynamic.content:{ field:"post|post_title", before:"Как начать работать курьером в ", shouldReplace:1 }  ← PROPOSED
   ├─ kadence/advancedheading (htmlTag:"p", color:"#ccd0cb")  лид
   ├─ kadence/rowlayout { columns:4, colLayout:"equal", kbVersion:2, topMargin:32,
   │      columnGutter:"custom", customGutter:["24","24","16"] + device-режимы,
   │      collapseGutter:"custom", customRowGutter:["24","24","20"] + device-режимы,
   │      tabletLayout:"two-grid", mobileLayout:"row" }
   │  └─ kadence/column × 4: advancedheading (htmlTag:"p", color:"#ffda31", size:38, lineHeight:1, letterSpacing:-0.04) «01»
   │        + advancedheading level:3 (size 24, color "#ffffff") + advancedheading p (16/1.55, #ccd0cb)
   │        + [шаг 3] core/list
   ├─ kadence/column { background:"#2f332f", borderRadius:["20"×4], padding:[22,24,22,24], topMargin:28 }  ← callout (hex-приближение rgba)
   │     └─ advancedheading (htmlTag:"p", color:"#e3e6e2")
   ├─ kadence/advancedbtn → kadence/singlebtn { background:"#ffda31", color:"#1d211f", link:<реальный партнёрский URL> }
   │     — вставляется ТОЛЬКО при реальном URL (сейчас `yk_get_affiliate_url()` пуст → блока нет)
   └─ kadence/advancedheading (htmlTag:"p", color:"#ccd0cb")  примечание 14px
```

- **Данные/условия:** город — `post|post_title` (**PROPOSED**); партнёрский URL — опция сайта (не ACF); условие по опции `kadenceConditional` не поддерживает → кнопку добавляет/удаляет владелец.
- **Адаптив:** 4 → `two-grid` → `row`.
- **CSS:** не требуется; `rgba`-подложка callout — hex-приближение `#2f332f` (или CSS по согласованию).

### 4.7 Content zone (исключена из первой реализации)

- **Astra:** `.yk-astra-city-content` — `max-width:820`, редакционная типографика (H2 26–35, H3 20–24, абзацы 17/1.72).
- **Финальное решение (решение 8):** секции в шаблоне **нет**. `kadence/dynamichtml` с `field: post|post_content` внутри Template Element — **запрещён** (механизм рекурсии подтверждён по коду: `class-kadence-blocks-pro-dynamic-content.php:3044-3056`, `3086-3098`; `elements-init.php` не переключает глобальный `$post`; при REST-рендере Element `get_the_ID()` = ID Element).
- **Актуальность:** `post_content` пуст у всех 20 городов; `has_data` = `yk_city_has_content` → секция не выводилась бы ни у одного города.
- **Статус механизмов:** `[yk_city_content]` — **NOT VERIFIED** (псевдокод — не доказательство). Требуется отдельный изолированный тест (этап G), только после основной сборки.
- **Требования к будущему тесту (если он будет разрешён):** ID города только `get_queried_object_id()`; `is_singular('yc_city')` + `get_post_type($id)==='yc_city'`; re-entrance guard; вывод через `apply_filters('the_content', $raw)`; проверки: фронт, `POST /wp/v2/kadence_element/128` → 200, `GET …?context=edit` → 200, `logs/php/error.log` без новых записей, откат.
- **Запреты:** `post|post_content` в `dynamichtml`; код, берущий ID через `get_the_ID()` без проверки типа записи.

### 4.8 Audience

- **Astra:** bento `repeat(6,1fr)`, gap 16; 2 широкие карточки (`span 3`, текст + арт справа ~118 px, mint `#d9f2e6` / peach `#ffe5d5`), 3 обычные (`span 2`), radius 26, padding 26; подписи групп; список «Скорее не подойдёт, если…»; иллюстрации 7…11.webp.
- **Дерево (bento-спаны пресетами не выражаются → два ряда):**

```
kadence/rowlayout { columns:1, colLayout:"equal", kbVersion:2, maxWidth:1240, inheritMaxWidth:false,
    margin:[88,…], tabletMargin:[52,…], mobileMargin:[52,…], bgColor:"#faf9f5" }
└─ kadence/column { kbVersion:2 }
   ├─ kadence/advancedheading (level:2)  «Кому может подойти работа курьером»
   ├─ kadence/advancedheading (htmlTag:"p")  лид
   ├─ kadence/advancedheading (level:3)  подпись группы 1
   ├─ kadence/rowlayout { columns:2, colLayout:"equal", columnsInnerHeight:true, kbVersion:2, topMargin:16,
   │      columnGutter:"custom", customGutter:["16","14","14"] + device-режимы, collapseGutter то же,
   │      tabletLayout:"two-grid", mobileLayout:"row" }
   │  ├─ kadence/column { background:"#d9f2e6", borderRadius:["26"×4], padding:[26,26,26,26],
   │  │      tabletPadding:["18"×4], mobilePadding:["18"×4], verticalAlignment:"middle" }
   │  │  └─ kadence/rowlayout { columns:2, columnsUnlocked:true, colLayout:"equal", kbVersion:2,
   │  │         firstColumnWidth:65, secondColumnWidth:35, columnGutter:"custom", customGutter:["16","12","12"] + device-режимы,
   │  │         mobileLayout:"row", verticalAlignment:"middle" }
   │  │     ├─ kadence/column → advancedheading level:3 + advancedheading p (16/1.5, #525752, topMargin 12)
   │  │     └─ kadence/column → kadence/image { id:70, sizeSlug:"full", align:"center", imgMaxWidth:118, imgMaxWidthMobile:75 }
   │  └─ kadence/column { background:"#ffe5d5", … } → id:71
   ├─ kadence/advancedheading (level:3)  подпись группы 2 («Другие ситуации»)
   ├─ kadence/rowlayout { columns:3, colLayout:"equal", columnsInnerHeight:true, kbVersion:2, topMargin:16,
   │      gutter/collapse 16/14/14 + device-режимы, tabletLayout:"two-grid", mobileLayout:"row" }
   │  └─ kadence/column × 3 { background:"#ffffff" (или cream #f2f1e9), radius 26, padding 26/18 }
   │        → advancedheading level:3 + advancedheading p + kadence/image { id:72|73|74, imgMaxWidth:118 }
   ├─ kadence/advancedheading (level:3)  «Скорее не подойдёт, если…»
   └─ core/list → core/list-item × 4
```

- **Данные/условия:** общие; не скрывается переключателем.
- **Адаптив:** 1440 — 2 широкие + 3; 768 — `two-grid` (2 в ряд); 390 — `row` (1 колонка).
- **Отличия (приняты):** bento-спаны не воспроизводятся (двухрядная структура); горизонтальные карточки на ≤760 не воспроизводятся (арт под текстом); `mix-blend-mode` не требуется.

### 4.9 Local

- **Astra:** иллюстрация `aspect-ratio:3.4` radius 26 (Москва `14.webp`, остальные `13.webp`); редакционный HTML `city_local_requirements` (h2 до 46, h3 24, абзацы 17/1.65, списки, `max-width:880`); опциональные списки `city_features`, `popular_areas`, `transport_features`, `local_examples`.
- **Дерево (с исправлением дефекта старого Row Layout — см. §10.4):**

```
kadence/rowlayout { columns:1, colLayout:"equal", kbVersion:2, maxWidth:1240, inheritMaxWidth:false,
    bgColor:"#ffffff", border:"#e3e4dc", borderWidth:[1,1,1,1], borderStyle:"solid",
    borderRadius:["34"×4], mobileBorderRadius:["24"×4],
    padding:[56,56,56,56], tabletPadding:["38"×4], mobilePadding:["24","19","24","19"],
    margin:[88,…], tabletMargin:[52,…], mobileMargin:[52,…],
    kadenceConditional: { postData: { enable:true, logic:"AND", conditions:[
        { field:"post|post_custom_field", para:"acf_meta|city_local_requirements", compare:"not_empty" } ] } } }
└─ kadence/column { kbVersion:2 }
   ├─ kadence/image { id:<по карте города>, sizeSlug:"full", borderRadius:["26"×4] }
   ├─ kadence/dynamichtml { field:"post|post_custom_field", metaField:"acf_meta|city_local_requirements" }
   └─ [опционально] advancedheading level:3 + dynamichtml по acf_meta|city_features /
          popular_areas / transport_features / local_examples
```

- **Условие показа — по данным:** рекомендуется `acf_meta|city_local_requirements not_empty` (текстовое поле — `not_empty` разрешён). Вариант «как сейчас» — `acf_meta|section_local is_true` (для 19 городов тоже скрыто). Переключатель `section_*` как единственное условие не использовать (решение 5).
- **Данные:** `city_local_requirements` (wysiwyg, 6 658 симв. у Москвы) — CONFIRMED-привязка; опциональные списки — PROPOSED.
- **Дефект старого Local (исправляется здесь):** у текущего `kadence/rowlayout` нет `columns`/`colLayout` («Select Your Layout»), вторая колонка пустая, у колонок нет `kbVersion`.
- **CSS:** **вероятно требуется** — `max-width:880` и типографика HTML из ACF (h2/h3/p/ul) внутри `dynamichtml`; единственная секция с «чужим» HTML.

### 4.10 FAQ

- **Astra:** `0.75fr 1fr`; слева H2 + лид + иллюстрация `12.webp` (скрывается ≤760); справа карточки-аккордеоны (`#fff`, рамка `1px #eeeee8`, radius 18, padding `0 24px`, `+`-маркер).
- **Дерево (исправленный рецепт аккордеона):**

```
kadence/rowlayout { columns:2, colLayout:"equal", columnsUnlocked:true, kbVersion:2, anchor:"faq",
    firstColumnWidth:32, secondColumnWidth:68, columnGutter:"custom", customGutter:["48","28","16"] + device-режимы,
    maxWidth:1240, inheritMaxWidth:false, verticalAlignment:"top",
    margin:[88,…], tabletMargin:[52,…], mobileMargin:[52,…], bgColor:"#faf9f5" }
├─ kadence/column { kbVersion:2 }
│  ├─ kadence/advancedheading (level:2)  «Частые вопросы»
│  ├─ kadence/advancedheading (htmlTag:"p")  лид
│  └─ kadence/image { id:73, sizeSlug:"large", imgMaxWidth:300 }
└─ kadence/column { id:2, kbVersion:2 }
   └─ kadence/accordion { paneCount:8, showIcon:true, iconStyle:<значение из UI>, iconSide:"right",
          contentBgColor:"#ffffff", contentBorderColor:"#eeeee8", contentBorderRadius:["18"×4],
          contentPadding:["4","24","18","24"], titleBorder:… }
      └─ kadence/pane × 8 { title:"вопрос", titleTag:"h3" } → advancedheading p (16/1.6, #525752)
         + [опционально] 3 панели с kadenceConditional not_empty по local_faq_question_1..3 (PROPOSED)
```

- **Почему не `core/details`:** у `core/details` нет border-radius (`__experimentalBorder` — только color/width/style) → карточки FAQ с радиусом 18 атрибутами не собрать. `core/details` допустим только как «плоский» вариант по согласованию (тогда radius/border/shadow/`+`-маркер — CSS).
- **Статусы:** `contentBgColor`/`contentBorderColor`/`contentBorderRadius`/`contentPadding` — атрибуты есть (CONFIRMED по схеме); фактический вид (`iconStyle`, цвет разделителя) — **NOT VERIFIED** (этап B).
- **Данные/условия:** 8 общих вопросов — общие; локальные панели — PROPOSED (`local_faq_*` пусты у всех 20).
- **Адаптив:** 1440/768 — 32/68; 390 — `row`, иллюстрация скрыта.
- **CSS:** не требуется при `kadence/accordion`; при `core/details` — см. выше.

### 4.11 Final CTA

- **Astra:** жёлтая панель `#ffda31`, radius 34, padding `clamp(28px,4vw,60px)`; сетка `1.7fr/1fr`; слева H2, лид 18/1.5 `#39361b` (max 620), CTA-кнопка (тёмная, только при реальном URL), дисклеймер 14px; справа иллюстрация `16.webp` ≤340 px, прижата к низу.
- **Дерево:**

```
kadence/rowlayout { columns:2, colLayout:"equal", columnsUnlocked:true, kbVersion:2,
    firstColumnWidth:63, secondColumnWidth:37, columnGutter:"custom", customGutter:["32","24","16"] + device-режимы,
    maxWidth:1240, inheritMaxWidth:false, bgColor:"#ffda31", borderRadius:["34"×4], mobileBorderRadius:["24"×4],
    padding:[48,48,48,48], tabletPadding:["38"×4], mobilePadding:["24","19","24","19"],
    verticalAlignment:"middle", tabletLayout:"inherit", mobileLayout:"row",
    margin:[88,…], tabletMargin:[52,…], mobileMargin:[52,…] }
├─ kadence/column { kbVersion:2 }
│  ├─ kadence/advancedheading (level:2, color:"#1d211f")  «Рассматриваете работу курьером в {Городе}?»
│  │     kadenceDynamic.content:{ field:"post|post_title", before:"Рассматриваете работу курьером в ", after:"?", shouldReplace:1 }  ← PROPOSED
│  ├─ kadence/advancedheading (htmlTag:"p", color:"#39361b")  лид (maxWidth 760)
│  ├─ kadence/advancedbtn → kadence/singlebtn { background:"#1d211f", color:"#ffffff", borderRadius:["15"×4],
│  │        padding:["16","26","16","26"] } — ТОЛЬКО при реальном партнёрском URL (сейчас URL пуст → блока нет)
│  └─ kadence/advancedheading (htmlTag:"p", color:"#39361b", size 14)  дисклеймер
└─ kadence/column { id:2, kbVersion:2, verticalAlignment:"bottom" }
   └─ kadence/image { id:77, sizeSlug:"large", align:"right", imgMaxWidth:340, imgMaxWidthTablet:300, imgMaxWidthMobile:235 }
```

- **Данные/условия:** город — `post|post_title` (**PROPOSED**); кнопка — только при реальном URL (решение 9); секция не скрывается переключателем.
- **Адаптив:** 1440 — 63/37; 768 — 63/37; 390 — `row` (текст, затем картинка 235).
- **CSS:** не требуется. Вне панели фон белый (принятое отличие, §3.2).

---

## 5. Актуальное дерево Kadence-блоков (сводно)

| Секция | Верхний уровень | Вложенность | Ключевые блоки |
|---|---|---|---|
| Hero | `rowlayout` (2 кол., 54/46) | `column` → `column` | `core/shortcode`, `singlebtn`, `advancedheading` H1, `dynamichtml`, `core/buttons`+`core/button`, `advancedbtn`+2×`singlebtn`, `image` |
| Calculator | `rowlayout` (1 кол., anchor `calc`) | `column` → `rowlayout`(панель) → `column` → `shortcode`; `rowlayout`(method 920) → `column` | `advancedheading` H2/p/H3, `core/shortcode`, `core/list` |
| Formats | `rowlayout` (1 кол.) | `column` → `rowlayout`(3 кол.) → `column`(карточка) → `column`(тело) | `advancedheading` H2/p/H3/H4, `image` ×3, `core/list`, `advancedbtn`+`singlebtn` |
| How it works | `rowlayout` (1 кол., sun-панель) | `column` → `rowlayout`(4 кол.) → `column` | `icon` ×4, `advancedheading` |
| Conditions | `rowlayout` (2 кол., 43/57, anchor `conditions`) | `column` → `image`; `column` → `accordion` → 5×`pane`; `column`(callout) | `accordion`/`pane`, `advancedheading`, `core/list`, `image` |
| Steps | `rowlayout` (1 кол., ink-панель, anchor `steps`) | `column` → `rowlayout`(4 кол.) → `column`; `column`(callout) | `advancedheading` (номера `#ffda31`), `core/list`, `advancedbtn`+`singlebtn` (условно) |
| Content zone | — (исключена) | — | — |
| Audience | `rowlayout` (1 кол.) | `column` → `rowlayout`(2 кол.) → `column` → `rowlayout`(2 кол., 65/35); `rowlayout`(3 кол.) → `column` | `advancedheading`, `image` ×5, `core/list` |
| Local | `rowlayout` (1 кол., белая панель, условие) | `column` | `image`, `dynamichtml` (×1–5), `advancedheading` |
| FAQ | `rowlayout` (2 кол., 32/68, anchor `faq`) | `column` → `image`; `column` → `accordion` → 8×`pane` (+3 условных) | `accordion`/`pane`, `advancedheading` |
| Final CTA | `rowlayout` (2 кол., 63/37, жёлтая панель) | `column` → …; `column` → `image` | `advancedheading`, `advancedbtn`+`singlebtn` (условно), `image` |

**Глубина Row Layout:** максимум 3 уровня (Audience: секция → ряд → карточка-ряд) — в пределах правила.

---

## 6. Настройки UI (визуальный редактор)

### 6.1 Контейнер, ритм, радиусы

| Параметр | Значение | Как задаётся в UI |
|---|---|---|
| Контейнер | 1240 px | Row Layout → «Максимальная ширина» 1240 px, «Наследовать ширину контента» — выкл |
| Отступы секций | 88 / 52 / 52 | Row Layout → «Отступы» → Верхний (desktop / tablet / mobile) |
| Фон «бумажных» секций | `#faf9f5` | `bgColor` |
| Радиус панели | 34 (mobile 24) | «Границы» → «Радиус» |
| Радиус карточки | 26 (mobile 24) | Column → «Границы» → «Радиус» |
| Радиус кнопок/полей | 15 | `singlebtn.borderRadius` |
| Радиус пилюль | 99 | `core/button` / `singlebtn` |

### 6.2 Gutter по секциям (desktop / tablet / mobile)

| Секция | Горизонтальный | Вертикальный |
|---|---|---|
| Hero | 62 / 36 / 18 | 24 / 24 / 20 |
| Formats | 24 / 14 / 14 | 24 / 14 / 14 |
| How it works | 24 / 24 / 16 | 24 / 24 / 20 |
| Conditions | 48 / 28 / 16 | — |
| Steps | 24 / 24 / 16 | 24 / 24 / 20 |
| Audience | 16 / 14 / 14 | 16 / 14 / 14 |
| FAQ | 48 / 28 / 16 | — |
| Final CTA | 32 / 24 / 16 | — |

### 6.3 Типографическая шкала (desktop / tablet / mobile)

| Элемент | Размеры | Прочее |
|---|---|---|
| H1 (Hero) | 62 / 36 / 35 | lh 1.1em, ls −0.047em, `topMargin:0`, `bottomMargin:22` |
| H2 (секции) | 46 / 31 / 31 | lh 1.1em, ls −0.047em, `maxWidth:["960","",""]`, `bottomMargin:24` |
| H3 (форматы) | 27 / 22 / 22 | lh 1.2, ls −0.035em |
| H3 (how it works 21, steps 24) | — | lh 1.2 |
| H4 (подзаголовки карточек) | 14 | lh 1.35, 700, `topMargin:16`, `bottomMargin:4` |
| Лид hero | 21 / 18 / 17 | `#454944`, lh 1.48, `maxWidth:620` |
| Лид секции | 18 / 16 | `#525752`, lh 1.5, `maxWidth:780`, `topMargin:-10` |
| Абзац карточки | 16 | `#525752` |
| Примечание | 14–15 | `#525752` |
| Номер шага | 38 (mobile 30) | `#ffda31`, lh 1, ls −0.04em |

Шрифт: `Onest Variable` (`typography` у `advancedheading`; в `core/list` — `style.typography.fontFamily:"'Onest Variable'"`). `font-weight:730` в UI недоступен → 700 (§10.5).

### 6.4 Цвета (hex; палитра Kadence не используется)

`#faf9f5` paper · `#ffffff` · `#f2f1e9` cream · `#1d211f` ink · `#525752` muted · `#ffda31` yellow · `#ffcf09` hover · `#fff1b8` sun · `#ffe5d5` peach · `#e2edff` blue · `#d9f2e6` mint · `#246852` green · `#e3e4dc` line · `#39361b` текст на жёлтом · `#ccd0cb` / `#e3e6e2` текст на тёмном · `#dbded5` рамка вторичной кнопки · `#454944` лид hero · `#eeeee8` рамка FAQ-карточки · `#2f332f` callout Steps (приближение `rgba(255,255,255,.08)` на ink).
Причина: `kadence_global_palette` не задана → `palette1…9` — синие дефолты Kadence (`design-tokens.md` §4).

### 6.5 Что владелец меняет в Gutenberg сам

- Секции: порядок/наличие, фон, радиус, padding, внешние отступы, якорь.
- Сетки: число колонок и ширины (`columnsUnlocked`, `firstColumnWidth…`), gutter по устройствам, `columnsInnerHeight`, `tabletLayout`/`mobileLayout`.
- Карточки: фон, рамка, радиус, внутренние отступы, выравнивание.
- Тексты: содержимое, размеры по устройствам, цвет, интерлиньяж/трекинг, `maxWidth`, отступы.
- Изображения: выбор из медиатеки (attachment), размер по устройствам, радиус, выравнивание.
- Кнопки: текст, ссылка, цвета/hover, padding, радиус, ширина, иконка.
- Аккордеоны: число панелей (`paneCount`), заголовки/содержимое, цвета/радиус/padding панели.
- Переключатели устройств в панелях (Планшет/Мобильный).

---

## 7. Адаптивная матрица (Desktop / Tablet / Mobile)

Брейкпоинты блоков Kadence: desktop `≥1025`, tablet `≤1024`, mobile `≤767`. Пороги проекта (1050/920/850/860/640/560/480) блоками не воспроизводятся — принимаются 1024/767 либо структурные варианты (`kadence-responsive` §6).

| Секция | 1440 | 768 | 390 |
|---|---|---|---|
| Hero | 2 кол. 54/46 (638.6/539.4), gap 62, padding 43, H1 62, лид 21, image 420×420 | `inherit` → 2 кол. 362.2/305.8, gap 36, padding 36, H1 36, лид 18, image 305×305 | `row` → 1 кол., gap 18/верт. 20, padding 28, H1 35, лид 17, image 260×260, кнопки в столбик |
| Calculator | 1 кол. 1240; панель padding 24, radius 34; method 920 | padding панели 16; method на всю ширину | padding 12, radius 24, лид 16 |
| Formats | 3 кол. 397.3, gap 24, равная высота | `two-grid` → 2 кол. 345, gap 14 | `row` → 1 кол., тело 18 |
| How it works | 4 шага, gap 24, padding 56, H3 21 | `two-grid` 2×2, padding 38 | `row` 1 кол., padding 24/19, иконка над заголовком |
| Conditions | 43/57, gap 48, иллюстрация видна | 43/57, gap 28 | 1 кол., иллюстрация скрыта (`vsmobile`), summary 17 |
| Steps | 4 шага, padding 56, номер 38 | `two-grid` 2×2, padding 38 | `row` 1 кол., padding 24/19, номер 30 |
| Content zone | — (исключена) | — | — |
| Audience | 2 широкие (65/35 внутри) + 3 обычные, gap 16 | `two-grid` → 2 в ряд, padding 18 | `row` → 1 кол., padding 18, арт 75 |
| Local | панель 1240, padding 56, HTML до 880 | padding 38 | padding 24/19, radius 24 |
| FAQ | 32/68, gap 48, иллюстрация видна | 32/68, gap 28 | 1 кол., иллюстрация скрыта, summary 17 |
| Final CTA | 63/37, padding 48, image 340 | 63/37, padding 38, image 300 | `row`, padding 24/19, image 235 |

### 7.1 Критерии приёмки (на каждой ширине)

1. HTTP 200; JS/console ошибок — 0; в `logs/php/error.log` новых записей нет.
2. `document.documentElement.scrollWidth - window.innerWidth === 0`.
3. `<h1>` — ровно 1; `nav.yk-breadcrumbs` — 1; `#masthead`/`#colophon` — по 1.
4. Битых изображений — 0; пустых `<figure>` — 0; «dynamic text placeholder» — 0.
5. Видимых секций — по числу включённых; пустых секций/колонок — 0.
6. Якоря `#calc`, `#conditions`, `#steps`, `#faq` присутствуют; ссылки кнопок Hero работают.
7. Калькулятор `#calc-yandex-eda` отрисован, город = название города.
8. Редактор: 0 невалидных блоков; динамические привязки сохраняются после сохранения и переоткрытия; структура переставляется мышью; REST-сохранение — 200.

---

## 8. ACF-привязки с подтверждёнными статусами

Схема: 4 local-группы, 25 полей (`inc/acf-schema.php`, `acf/init`), в БД 0 постов `acf-field-group`/`acf-field`, ACF JSON отсутствует. Значения — только у Москвы (11 из 25). Определения полей не редактируются в UI (решение 3).

| Поле | Тип | Статус поля | Привязка в финальном шаблоне | Условие/поведение |
|---|---|---|---|---|
| `h1_title` | text | **CONFIRMED** | `advancedheading` H1, Replacement, `para:"acf_meta|h1_title"`, fallback — статический текст | Пусто → fallback (**для 19 городов неверен** → BLOCKER §12) |
| `city_intro` | textarea | **CONFIRMED** | `kadence/dynamichtml` `metaField:"acf_meta|city_intro"` | Пусто → блок не выводится |
| `city_hero_image` | image | **CONFIRMED** | `kadence/image` Dynamic + нормализатор p11 | Пусто → пустой `<figure>` (BLOCKER §12) |
| `city_local_requirements` | wysiwyg | **CONFIRMED** | `kadence/dynamichtml` + условие `not_empty` на `rowlayout` секции Local | Пусто → секция скрыта |
| `section_local` | true_false | **CONFIRMED** | Альтернативное условие `is_true` для Local | Для 19 городов `NULL` → скрыто |
| `section_calculator`…`section_final_cta` (8) | true_false | **CONFIRMED** (поля) / привязка **PROPOSED** | **Не подключать** до наполнения значений (решение 5) | Иначе секции исчезнут у 19 городов |
| `city_name_prepositional` | text | **PROPOSED** | Возможная H1-формула / подписи «в …» | Не подключено |
| `city_data_verified` | true_false | **CONFIRMED** (служебное) | Не используется | — |
| `city_features`, `popular_areas`, `transport_features`, `local_examples` | textarea | **PROPOSED** | Опциональные списки Local (`dynamichtml` / `core/list`) | Пусто → не выводить |
| `local_faq_question_1..3`, `local_faq_answer_1..3` | text/textarea | **PROPOSED** | `kadence/pane` + `kadenceConditional` `not_empty` | Пусто → панель скрыта |
| `post|post_title` (не ACF, источник Pro) | — | **PROPOSED** | Строки с городом: eyebrow, H2 калькулятора, H2 Steps, H2 CTA | Проверка корректности — этап B |

**Запреты:** Inline-режим Advanced Text; `not_empty` на ACF-изображениях; `post|post_content` в `dynamichtml`; динамика/условия на `kadence/advancedbtn` и обёртке `accordion`; ACF Free — без Repeater/Flexible.

---

## 9. Общие и городские данные

| Категория | Что | Где хранится | Кто меняет |
|---|---|---|---|
| Общая композиция | 10 секций, сетки, ширины, gutter, отступы, радиусы, фоны, типографика | Element 128 (один на все города) | владелец в Gutenberg |
| Общие тексты | H2/H3/лиды/примечания, карточки форматов, 4 шага, 5 условий, 4 шага Steps, карточки Audience, 8 FAQ, тексты CTA | Element 128 (один раз) | владелец в Gutenberg |
| Общие изображения | форматы 125/126/127, арт условий 67, FAQ 73, Audience 70–74, CTA 77 | медиатека (attachment) | владелец |
| Городские данные | `h1_title`, `city_intro`, `city_hero_image`, `city_local_requirements`, локальные списки/FAQ | ACF (`yc_city`) | владелец в записи города |
| Строки с городом | eyebrow, H2 калькулятора/Steps/CTA | `post|post_title` (**PROPOSED**) | автоматически |
| Служебное | калькулятор (`[yk_city_calc]`), крошки (`[yk_city_breadcrumbs]`), партнёрский URL, маршрутизация | плагин/тема/опции | не в шаблоне |

**Классификация секций по данным:** A. общие (Calculator, Formats, How it works, Conditions, Steps, Audience, FAQ, Final CTA) — работают без городских данных (при `post|post_title`); B. Hero — зависит от `h1_title` и `city_hero_image`; C. необязательные (Local, локальные FAQ-панели, локальные списки, Content zone) — скрываются по данным.

**Правила:** один Element; общий текст — один раз; городское — только уникальное; пустые секции не выводятся; изображения — медиатека; двух систем контента не создавать (Content zone исключена).

---

## 10. Технические ограничения и известные дефекты

### 10.1 Аккордеон Kadence (исправление M5.2)

- У `kadence/accordion` **нет** `titleTag` (он у `kadence/pane`) и **нет** `titleBorderColor`. Цвет разделителя — вероятно `contentBorderColor` (**NOT VERIFIED**).
- `iconStyle`: default `basic`; значения (напр. «plus») в исходниках не найдены — **NOT VERIFIED**, проверить в UI.
- `kadence/accordion` и `kadence/advancedbtn` не имеют `ktdynamic` → условия/динамика только на `pane` / `singlebtn`.

### 10.2 `align:"full"` (полноширинный фон) — NOT VERIFIED

`bgColor` выводится на `.kb-row-layout-id{uniqueID}` (специфичность 0,1,0; `class-kadence-blocks-row-layout-block.php:343, 847-860`); отдельного CSS для `align:"full"` в `build_css()` нет. `align:"full"` **не используется**; фон секций ограничен контейнером; вне 1240 — белый (`--global-palette9`, `known-limitations` §6 #13).

### 10.3 Конфликт специфичности `.yk-city-page .kb-row-layout-wrap`

`astra-city-blocks.css:264-267`: `.yk-city-page .kb-row-layout-wrap { background: transparent; border: none; }` (0,2,0) перекрывает `.kb-row-layout-id{uid}` (0,1,0). **Решение:** корневая обёртка `yk-city-page` не используется (решение 6) → правило не применяется. Файл CSS не удаляется/не правится; на другие города не влияет (enqueue только для ID 13).

### 10.4 Дефектный Row Layout в текущем Local

У `kadence/rowlayout` секции Local нет `columns`/`colLayout` («Select Your Layout»), вторая колонка пустая, у колонок нет `kbVersion`. **Устраняется при пересборке Local** (этап E; §4.9).

### 10.5 Лишняя `}` в `astra-city-blocks.css`

Строка 345 — одиночная `}` после `@media (max-width:640px)`. Не исправлять в M5.2; не полагаться на правила после строки 345; вынести в уборку.

### 10.6 `core/details` без радиуса

`__experimentalBorder` у `core/details` — только color/width/style. Карточки FAQ с радиусом 18 — только `kadence/accordion`; `core/details` — «плоский» резерв (radius/border/shadow/`+` — CSS).

### 10.7 Маршрутизация 19 городов

`inc/m51-moscow-routing.php` — только ID 13 (`template_include` p99). Остальные 19 — legacy-цепочка, Element не применяется. Расширять синхронно с условием Element (единый список ID).

### 10.8 Память / REST-сохранение

Причина OOM (M5.1.1) — рекурсия `post_content`; после M5.1.2 сохранение — 200. Не возвращать `post|post_content`; после каждого этапа — проверка REST 200 и `logs/php/error.log`.

### 10.9 Партнёрская кнопка

`yk_get_affiliate_url()` пуст → CTA-кнопки (Steps, Final CTA) отсутствуют. Условие по опции сайта `kadenceConditional` не поддерживает → кнопку добавляет/удаляет владелец (решение 9).

### 10.10 Прочие

- `kadence/icon` — библиотека ≠ inline-SVG темы (How it works) — **NOT VERIFIED**.
- `kadence/listitem.markColor` — атрибут есть, действие не проверялось — **NOT VERIFIED**.
- `maxWidth:920` вложенного Row Layout (Calculator) — **проверить**.
- ACF UI «Группы полей» пуст (local-группы) — поля на экране записи города; владельцу нужна инструкция.
- Пороги адаптива 1050/920/850/860/640/560/480 блоками не воспроизводятся (только 1024/767).
- `rgba`-подложка callout Steps — hex-приближение `#2f332f`.
- Брейкпоинты/типографика прототипа «Город» (Manrope/1200/38) не применяются.

---

## 11. Последовательность реализации

**Общие правила:** каждый этап — **отдельное задание** с отдельным разрешением владельца (этапы нельзя выполнить одним заходом). Перед этапом — резервная копия, после — отчёт и прогон критериев §7.1. Правки Element — только в Gutenberg под администратором; тексты переносятся 1:1.

### Этап A. Подготовка и резервирование текущего Element 128

- **Объём изменений:** только чтение и бэкап; контент Element не меняется.
- **Объекты WordPress:** `kadence_element` 128 (чтение), БД (дамп), медиатека (список вложений), опции/настройки (снимок).
- **Бэкап:** SQL-дамп БД; выгрузка `post_content` Element 128 и мета `_kad_element_*`; снимок HTML Москвы «до»; скриншоты 1440/768/390; список SHA256.
- **Откат:** восстановление дампа или `wp_update_post` из снимка (не требуется, если контент не менялся).
- **PASS:** бэкап полон и проверен по SHA256; Element 128 — `publish`, 231 блок, `post_modified_gmt` не изменился; `GET /wp/v2/kadence_element/128?context=edit` → 200; фронт Москвы 200.
- **Допуск к B:** бэкап подтверждён; владелец подтвердил решения §1 (G0).

### Этап B. Изолированная проверка Hero на Kadence Row Layout и Column (данные Москвы)

- **Объём изменений:** только **отдельная тестовая страница** (новая черновая `page`, не Element 128 и не страница 137); проверяются: Hero-композиция §4.1, динамика (`h1_title` Replacement, `city_intro`, `city_hero_image` + нормализатор), `post|post_title` (before/after), а также механики, помеченные ⚠: `kadence/accordion` (`iconStyle`, `contentBorderColor`), `listitem.markColor`, `kadence/icon`, вложенный `maxWidth:920`.
- **Объекты WordPress:** новая `page` (draft) + её метаданные; при тесте динамики — чтение ACF Москвы (без записи).
- **Бэкап/откат:** достаточно удалить тестовую страницу (или вернуть `draft` → `trash`); БД-дамп этапа A.
- **PASS:** Hero с данными Москвы отрисован (H1 = «Работа курьером в Яндекс Еде — Москва», изображение 75, лид отсутствует → блока нет); `post|post_title` даёт корректное значение; 0 невалидных блоков; 0 CSS; REST-сохранение тестовой страницы — 200; по каждому ⚠-пункту — протокол «атрибутами / CSS / принять».
- **Допуск к C:** все ⚠-пункты имеют решение; `post|post_title` подтверждён (иначе — запасной путь: `h1_title` + импорт, §12).

### Этап C. Проверка адаптивности Hero на 1440 / 768 / 390 px

- **Объём изменений:** без правок контента; только замеры тестовой страницы этапа B (при необходимости — корректировка её же блоков: gutter/padding/image).
- **Объекты WordPress:** тестовая `page` этапа B (настройки блоков).
- **Бэкап/откат:** снимок блоков тестовой страницы до/после; откат — восстановлением снимка.
- **PASS:** 1440 — 54/46 (638.6/539.4), gap 62, H1 62, image 420×420; 768 — 362.2/305.8, gap 36, H1 36, image 305×305; 390 — 1 колонка, H1 35, image 260×260, кнопки в столбик; overflow 0 на всех ширинах; 0 битых изображений; 0 пустых `<figure>`.
- **Допуск к D:** замеры совпадают с эталоном (допуск ±1–2 px) и зафиксированы в отчёте.

### Этап D. Перенос проверенной композиции в общий шаблон

- **Объём изменений:** в Element 128 заменяется **только секция Hero** (старая `group.yk-city-hero` удаляется; добавляется проверенная композиция из B/C; при этом **удаляется корневая обёртка `yk-city-page`** — либо Hero выносится наверх, если обёртка снимается на этом же этапе; решение о снятии обёртки фиксируется в задании этапа). Остальные 9 секций остаются как есть до этапов E.
- **Объекты WordPress:** `kadence_element` 128 (`post_content`, `post_modified`), ревизия Element.
- **Бэкап/откат:** снимок Element 128 до этапа (`post_content` + мета); откат — восстановление снимка или откат к ревизии; дамп БД этапа A.
- **PASS:** Москва 200; 1 H1, 1 крошки, 1 изображение Hero; overflow 0 на 1440/768/390; 0 невалидных блоков; привязки сохранились после переоткрытия; REST-сохранение 200; остальные 19 городов и каталог/главная — HTML байт-в-байт.
- **Допуск к E:** Hero в Element 128 идентичен проверенному в B/C; конфликт §10.3 не проявляется (обёртка снята); регрессий нет.

### Этап E. Последовательная сборка остальных секций

- **Объём изменений:** по одной секции за проход, в порядке: Formats → Calculator → How it works → Conditions → Steps → Audience → Local → FAQ → Final CTA (рецепты §4.2–4.11; каждая — с исправлениями §10). На каждом проходе заменяется **только одна** секция.
- **Объекты WordPress:** `kadence_element` 128 (`post_content`, ревизии).
- **Бэкап/откат:** снимок Element 128 перед каждой секцией + откат к ревизии / из снимка; общий дамп этапа A.
- **PASS (на каждую секцию):** замеры из §7 (ширины/гуттер/шрифты/радиусы/картинки) на 1440/768/390; overflow 0; 0 невалидных блоков; REST 200; якоря и ссылки; остальные города и страницы — без изменений.
- **Особые условия:** Local — устранить дефект §10.4 (обязательно); Conditions/FAQ — по решению этапа B (accordion или `core/details`); Steps/Final CTA — **без** CTA-кнопки, пока URL пуст (решение 9).
- **Допуск к F:** все 10 секций собраны, каждая прошла свои PASS-критерии; нет незакрытых отклонений.

### Этап F. Проверка всех общих и необязательных секций

- **Объём изменений:** без новой композиции; допускаются точечные правки отступов/условий по результатам проверки.
- **Объекты WordPress:** `kadence_element` 128 (условия на Local, локальные FAQ-панели — `not_empty`).
- **Бэкап/откат:** снимок Element до/после; откат — снимок/ревизия.
- **PASS:** Москва: 10 секций, тексты 1:1 к текущему Element; Local выводится по данным (`city_local_requirements not_empty`) и скрыт при пустом (проверка на тестовой копии/временно пустом значении — без записи в ACF Москвы); переключатели `section_*` **не подключены**; `post|post_title` подтверждён в H2 калькулятора/Steps/CTA; 1440/768/390 — overflow 0, 0 пустых `<figure>`; JSON-ошибок/предупреждений нет; `logs/php/error.log` без новых записей; остальные 19 городов и каталог/главная — HTML байт-в-байт.
- **Допуск к G:** основная сборка завершена и стабильна (не менее 1 контрольного переоткрытия редактора и повторного сохранения — REST 200).

### Этап G. Отдельная проверка Content zone (только после основной сборки)

- **Объём изменений:** временный шорткод-обёртка (только чтение) **или** ничего — по решению владельца; секция Content zone в Element **не добавляется** до положительного результата теста.
- **Объекты WordPress:** файл темы (`inc/astra-city-shortcodes.php` или временный mu-plugin) — только по отдельному согласованию; тестовая запись города с `post_content` (черновик/тестовая страница, не Москва) — тоже по согласованию.
- **Бэкап/откат:** копия файла(ов) + удаление шорткода; снимок Element 128 (не меняется).
- **PASS (все 5 проверок §4.7):** фронт выводит контент города; `POST /wp/v2/kadence_element/128` → 200 без OOM; `GET …?context=edit` → 200; `logs/php/error.log` без новых записей; откат выполнен (шорткод удалён/выключен).
- **Допуск к H:** не требуется — этап G **не блокирует** H/I. Content zone остаётся вне шаблона до отдельного положительного решения.

### Этап H. Подготовка данных и изображений остальных городов

- **Объём изменений:** только мета-поля `yc_city` и медиатека (импорт изображений) — без изменения Element 128, PHP и ACF-схемы.
- **Объекты WordPress:** `wp_postmeta` городов (`h1_title`, `city_hero_image`, `city_intro`, `city_local_requirements`, `section_*`, локальные списки/FAQ), медиатека (вложения).
- **Бэкап/откат:** SQL-дамп мета-полей `yc_city` до импорта; dry-run отчёт; откат — восстановление мета из дампа (или обратные значения из лога импорта).
- **PASS (на группу городов):** dry-run без пустых обязательных значений; после импорта — счётчики (аналог §1.1 M5.2.1), `get_field()` на выборке, рендер 3 городов 1440/768/390; ни один город без `h1_title`/`city_hero_image` в группе.
- **Допуск к I:** минимум один город-пилот №2 полностью готов (данные + изображение + `section_*`), проверен в редакторе записи.

### Этап I. Поэтапное расширение маршрутизации и условий применения шаблона

- **Объём изменений:** маршрутизация (`inc/m51-moscow-routing.php` или преемник — единый список ID) + условие Element (`_kad_element_show_conditionals` → `ids`) — **синхронно**, по одному пилоту/группе за проход. Массовое включение всех 20 запрещено (решение 10).
- **Объекты WordPress:** PHP-файл маршрутизации; мета Element 128 (`_kad_element_show_conditionals`); опционально — единый список ID (константа/опция).
- **Бэкап/откат:** копия PHP-файла; снимок мета Element; откат — вернуть файл и мета (город снова идёт legacy-цепочкой).
- **PASS (пилот/группа):** новый город — 200, 1 H1, overflow 0, без пустых `<figure>`; ранее включённые — без регрессий; остальные (не включённые) — HTML байт-в-байт; каталог/главная/sitemap/SEO не изменились; `logs/php/error.log` без новых записей.
- **Допуск к следующей группе:** наблюдение без регрессий; при сбое — откат только текущей группы.
- **Завершение (отдельным решением):** после 20/20 — вывод legacy-партиалов из эксплуатации и уборка `astra-city-blocks.css` (§10.5).

---

## 12. Оставшиеся блокеры

| # | Блокер | Что нужно от владельца | Где закрывается |
|---:|---|---|---|
| 1 | **H1 для 19 городов** (fallback «…— Москва» неверен) | Решить: импорт `h1_title` всем городам **или** H1 через `post|post_title` (если этап B подтвердит) | Решение — до этапа H/I; закрытие — этап H |
| 2 | **Hero-изображение для 19 городов** (пустой `<figure>`) | Импорт `city_hero_image` (карта legacy 14/19/20/2) **или** `fallback` в блоке | До этапа I; закрытие — этап H |
| 3 | **Переключатели `section_*`** (у 19 городов `NULL`) | Не подключать; выбрать: импорт значений / PHP-дефолт `acf/load_value` / только условия по данным | Решение — до этапа F |
| 4 | **Партнёрская кнопка при пустом URL** | Способ включения CTA-кнопок (вручную в редакторе после появления ссылки / согласованное PHP-решение) | Решение — до этапа E (Steps/CTA) |
| 5 | **Маршрутизация 19 городов** | Согласовать расширение маршрутизации синхронно с условием Element; единый список ID | Этап I (поэтапно) |
| 6 | **Неподтверждённые механики** (`align:"full"`, `iconStyle`, `contentBorderColor` как цвет разделителя, `listitem.markColor`, `kadence/icon`, `maxWidth:920`, `post|post_title`) | Разрешить этап B (тестовая страница) и зафиксировать решения «атрибутами / CSS / принять» | Этап B |
| 7 | **Content zone** | Решение: отложить (текущее) или разрешить этап G | Не блокирует основную сборку |
| 8 | **Судьба `astra-city-blocks.css`** (лишняя `}`, legacy-правила) и legacy-партиалов | Отдельное решение после 20/20 | После этапа I |

**Не блокируют первую реализацию (M5.2):** блокеры 1, 2, 3, 5 (касаются городов кроме Москвы), 6 (закрывается этапом B), 7, 8.
**Блокируют:** этапы B/C (нужно разрешение на тестовую страницу), этап E для Steps/CTA (п.4 — иначе кнопок просто нет), этапы H/I (п.1–3, 5).

---

## 13. Ссылки на исходные документы

| Тема | Документ и раздел |
|---|---|
| Полная карта секций, ACF-карта, риски (исходная версия) | `ASTRA_M5_2_CITY_COMPONENT_MAP_REPORT.md` §3–§12 |
| Готовность 20 городов, матрица ACF-полей, Content zone-анализ, источник истины дизайна, поправки к аккордеону/`align:full`/специфичности | `ASTRA_M5_2_1_DECISION_ADDENDUM.md` §1–§7 |
| Практический эталон Hero и Formats (замеры, 0 CSS) | `ASTRA_M5_1_7_KADENCE_DESIGN_PRACTICAL_TEST_REPORT.md` §7 |
| Синхронизация Skills после M5.1.7, 13 отличий A–E | `ASTRA_M5_1_8_KADENCE_SKILLS_PRACTICAL_SYNC_REPORT.md`; `known-limitations.md` §6 |
| Сборка Element 128 (11 секций), медиатека, ACF-привязки | `ASTRA_M5_1_MOSCOW_KADENCE_TEMPLATE_REPORT.md` §2–§5 |
| Рекурсия `post_content` и её устранение | `ASTRA_M5_1_1_MEMORY_DIAGNOSTIC_REPORT.md`; `ASTRA_M5_1_2_MEMORY_RECURSION_FIX_REPORT.md` §9 |
| Dynamic Content: что работает/не работает | `ASTRA_M5_0B`, `ASTRA_M5_0C`, `ASTRA_M5_0D` |
| Маршрутизация пилота | `ASTRA_M5_0A_KADENCE_ROUTING_PILOT_REPORT.md` |
| Skills и справочники | `.cline/skills/ya-kurier-kadence/SKILL.md` (+ 5 навыков), `_ya_kurier_reference/*` |

---

## 14. Ограничения и подтверждение READ-ONLY

- В этом этапе (M5.2.2) выполнялись только чтение документов и создание этого файла; SQL/`wp eval-file`/HTTP не использовались.
- **Не изменялись:** Element 128, страница 137, другие страницы и записи, ACF, PHP, CSS, JS, маршрутизация, настройки WordPress, база данных.
- Создан **один файл** — `Референс/ASTRA_M5_2_CITY_COMPONENT_MAP_FINAL.md`.
- Реализация M5.2 не начиналась. После этого документа — остановка и ожидание проверки владельцем.

---

## Вердикт

Финальная архитектура городского шаблона зафиксирована: один общий Template Element (плоский список 10 `kadence/rowlayout`, без обёртки `.yk-city-page`), дизайн — Astra 2.0 (Onest, 1240, 34), 11 секций с исправленными рецептами (§4), актуальное дерево (§5), настройки UI (§6), адаптивная матрица (§7), ACF-привязки со статусами (§8), разделение общих и городских данных (§9), перечень технических ограничений (§10), последовательность реализации A–I с бэкапами, откатом, PASS-критериями и условиями допуска (§11), список оставшихся блокеров (§12).

**К первой реализации (этапы A–F на Москве) архитектура готова** при условии разрешения этапа B (тестовая страница) и решения по CTA-кнопке; масштабирование (H–I) требует закрытия блокеров 1, 2, 3, 5.













