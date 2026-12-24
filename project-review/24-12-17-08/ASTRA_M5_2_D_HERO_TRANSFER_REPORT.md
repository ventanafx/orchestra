# ASTRA M5.2 — ЭТАП D. ПЕРЕНОС HERO В ELEMENT 128 — ОТЧЁТ

- **Дата:** 24.12.2026
- **Объект:** Kadence Element ID **128** «Городская страница — основной шаблон» (`publish`)
- **Пилот:** Москва, `yc_city` ID 13 (`/rabota-kurerom/moskva/`) — единственный город в условиях применения
- **Основание:** `ASTRA_M5_2_CITY_COMPONENT_MAP_FINAL.md` §4.1, §11 (этап D); `ASTRA_M5_2_B_PRACTICAL_TEST_REPORT.md` (PASS); `ASTRA_M5_2_A_BACKUP_REPORT.md` (PASS)
- **Статус этапа:** **PASS** (все обязательные проверки §8 выполнены; отклонения и открытые решения перечислены в §12)

---

## 1. Резюме

Hero перенесён в опубликованный Element 128 как **нативный верхнеуровневый `kadence/rowlayout`**.
Старое поддерево Hero (`.yk-city-section.yk-city-hero`, 4 вложенных `core/group`) удалено.
Корневая `core/group.yk-city-page` сохранена и содержит **все 9 остальных секций без изменений** — их разметка в `post_content` **побайтово идентична** исходной (33 044 символа, см. §10).

- `post_content` Element 128: было 47 517 Б → стало **50 963 Б** (`sha256 = e381e9d3f88d96f7ad680ebbcf6efdc5374950a2e2e303569e9a883f8e03244f`)
- Блоков: было 231 → стало **231** (валидных **231**, невалидных **0**)
- Верхний уровень: `[kadence/rowlayout (Hero), core/group.yk-city-page]`
- CSS/PHP/JS/ACF/медиатека/условия Element/страница 137/Москва 13 — **не изменялись**

---

## 2. Предварительная фиксация (до изменений)

| Показатель | Значение |
|---|---|
| Element 128 `post_content` | 47 517 Б, `sha256 b843c909306b5356a0748b4ab7d5603ce0c0a3f9ec8b72cabc9827cbbd5e937b` |
| Совпадение с копией этапа A | **да** (байт-в-байт) |
| `SHA256SUMS.txt` копии этапа A | 6/6 файлов — совпали |
| `post_modified_gmt` | 2026-12-23 17:04:30 |
| Метаданные Element | 9 строк; `_kad_element_hook = replace_single_content`, priority 10 |
| Условия применения | `[{"rule":"singular|yc_city","select":"ids","ids":[13]}]` |
| Таксономии Element | 0 связей |
| Страница 137 | `draft`, 26 716 Б, 2026-12-23 22:08:58 |
| HTTP Москвы | **200** |
| Кол-во страниц / городов / элементов | 9 / 20 / 3 |
| Верхний уровень Element | 1 блок: `core/group.yk-city-page` |
| Дети `.yk-city-page` | 10: hero + calc, formats, how, conditions, steps, audience, local (`kadence/rowlayout`), faq, cta |

Скриншоты «до»: `_screenshots_astra_m5_2_d_20261224/before_1440_full.png`, `before_1440_top.png`, `before_768_full.png`, `before_390_full.png`.

**Замеры «до» (Playwright, Chromium, 1440/768/390):**

| Показатель | 1440 | 768 | 390 |
|---|---|---|---|
| Контейнер `.yk-city-page` | 1240 @ left 100 | 720 @ 24 | 342 @ 24 |
| Hero (`group.yk-city-hero`) | 1200 @ left 120, h 520.6 | 680 @ 44, h 995 | 310 @ 40, h 766.2 |
| H1 | 58 px | 34 px | 34 px |
| Изображение | 520.6×520.6, radius 28 | 680×680 | 310×310 |
| Разрыв Hero → Calculator | **32 px** | **32 px** | **32 px** |
| Горизонтальная прокрутка | 0 | 0 | 0 |
| Битых изображений / `ajax-loader` | 0 / нет | 0 / нет | 0 / нет |


---

## 3. Итоговое дерево блоков Element 128

```
kadence/rowlayout  { uniqueID:"128_d1a101-09", kbVersion:2, columns:2, colLayout:"equal",
                     columnsUnlocked:true, firstColumnWidth:54, secondColumnWidth:46,
                     columnGutter:"custom", customGutter:["62","36","18"], gutterType:"px",
                     tabletGutter:"custom", mobileGutter:"custom",
                     collapseGutter:"custom", customRowGutter:["24","24","20"], rowGutterType:"px",
                     tabletRowGutter:"custom", mobileRowGutter:"custom",
                     maxWidth:1240, maxWidthUnit:"px", inheritMaxWidth:false,
                     verticalAlignment:"middle", bgColor:"#faf9f5",
                     padding:[43,20,0,20], tabletPadding:["36","20","0","20"],
                     mobilePadding:["28","16","0","16"], paddingUnit:"px",
                     margin:[0,0,72,0], tabletMargin:["0","0","36","0"], mobileMargin:["0","0","36","0"], marginUnit:"px",
                     tabletLayout:"inherit", mobileLayout:"row" }
├── kadence/column { uniqueID:"128_d1a101-06", kbVersion:2, borderWidth:["","","",""] }
│   ├── core/shortcode                        → [yk_city_breadcrumbs]
│   ├── kadence/advancedheading { level:1, fontSize:[62,36,35], fontHeight:[1.1,null,null],
│   │        letterSpacing:-0.047, typography:"Onest Variable", fontWeight:"700", color:"#1d211f",
│   │        margin:[0,"",22,""], kadenceDynamic.content:{ enable:true, source:"", field:"post|post_title",
│   │        before:"Работа курьером в Яндекс Еде — ", shouldReplace:1 } }
│   ├── kadence/dynamichtml { field:"post|post_custom_field", metaField:"acf_meta|city_intro" }
│   │        (атрибут source отсутствует → текущая запись)
│   ├── core/buttons { margin: 0 0 18px, layout flex / left }
│   │   └── core/button { text:"3 формата: пеший, вело, авто", bg #fff1b8, text #1d211f, radius 99px,
│   │                      padding 8/13/8/13, 14px / 600 / -0.012em }   (без URL)
│   └── kadence/advancedbtn { hAlign/thAlign/mhAlign:"left", btnCount:2, gap:["16","16","16"],
│           orientation:["row","row","column"],
│           margin:[{desk:["20","0","0","0"], tablet:["20","0","0","0"], mobile:["18","0","0","0"]}] }
│       ├── kadence/singlebtn { text:"Рассчитать доход", link:"#calc", bg #ffda31, color #1d211f,
│       │        padding 18/23, mobilePadding 16/23, radius 15, 16px/600 }
│       └── kadence/singlebtn { text:"Как стать курьером", link:"#steps", bg #ffffff, color #1d211f,
│                borderStyle 1px #dbded5, padding 18/23, mobilePadding 16/23, radius 15, 16px/600 }
└── kadence/column { id:2, uniqueID:"128_d1a101-08", kbVersion:2, verticalAlignment:"middle" }
    └── kadence/image { align:"center", sizeSlug:"large", uniqueID:"128_d1a101-07",
            imgMaxWidth:420, imgMaxWidthTablet:305, imgMaxWidthMobile:260,
            borderRadius:["28","28","28","28"], tabletBorderRadius:["28"×4], mobileBorderRadius:["28"×4],
            kadenceDynamic.url:{ enable:true, source:"", field:"post|post_custom_field",
                                 para:"acf_meta|city_hero_image" } }

core/group .yk-city-page   ← сохранена без изменений, 9 дочерних секций:
    #calc, formats, how, #conditions, #steps, audience, local (kadence/rowlayout), #faq, cta
```

Новых CSS-классов Hero не добавлено; `.yk-city-hero`, `.yk-city-section`, `.yk-city-page` на новом Hero **не используются**.
`.yk-city-page .kb-row-layout-wrap { background: transparent; border: none; }` на новый Hero не действует — он вне `.yk-city-page`.

---

## 4. Настройки Kadence UI (какие поля инспектора задают геометрию)

| Параметр | Где в UI | Значение (desktop / tablet / mobile) |
|---|---|---|
| Максимальная ширина контейнера | Row Layout → доп. настройки | `1240 px` |
| Внутренние отступы | Row Layout → Отступы | `43 / 20 / 0 / 20` · `36 / 20 / 0 / 20` · `28 / 16 / 0 / 16` |
| Внешние отступы (промежуток до Calculator) | Row Layout → Отступы | `0 / 0 / 72 / 0` · `0 / 0 / 36 / 0` · `0 / 0 / 36 / 0` |
| Отступ между колонками (gutter) | Row Layout → Столбцы | `62 px` / `36 px` / `18 px` |
| Отступ между рядами | Row Layout → Столбцы | `24 px` / `24 px` / `20 px` |
| Пропорции колонок | Row Layout → Столбцы (разблокировано) | `54 %` / `46 %` |
| Раскладка | Row Layout → Столбцы | desktop `equal`, tablet `inherit`, mobile `row` |
| Фон ряда | Row Layout → Фон | `#faf9f5` (paper) |
| Вертикальное выравнивание | Row Layout → доп. | `middle` |
| H1 | Advanced Heading | `62 / 36 / 35 px`, line-height `1.1 em`, letter-spacing `-0.047 em`, цвет `#1d211f`, `margin-top 0`, `margin-bottom 22`, шрифт `Onest Variable`, вес `700` |
| Изображение | Advanced Image | max-width `420 / 305 / 260 px`, radius `28 px` (все брейкпоинты), align `center`, размер `large` |
| Чип | Buttons / Button | `#fff1b8` + `#1d211f`, radius 99, padding 8/13, 14 px / 600 |
| Кнопки | Advanced Button | `#ffda31` (жёлтая) и `#ffffff` + рамка `#dbded5`, padding 18/23 (mobile 16/23), radius 15, 16 px / 600, gap 16, `row / row / column` |

Цвета и шрифт заданы **атрибутами блоков**, без CSS: paper `#faf9f5`, ink `#1d211f`, yellow `#ffda31`, sun `#fff1b8`, line `#dbded5`, Onest Variable.

---


## 5. Подключение Dynamic ACF (как сделано)

| Что | Блок | Атрибуты Dynamic Content | Источник |
|---|---|---|---|
| H1 | `kadence/advancedheading`, level 1 | `kadenceDynamic.content = {enable:true, source:"", field:"post|post_title", before:"Работа курьером в Яндекс Еде — ", after:"", fallback:"", shouldReplace:1}` | текущая запись (Element 128 применяется к запросу Москвы) |
| Вводный текст | `kadence/dynamichtml` | `field:"post|post_custom_field"`, `metaField:"acf_meta|city_intro"` | текущая запись |
| Изображение | `kadence/image` | `kadenceDynamic.url = {enable:true, source:"", field:"post|post_custom_field", para:"acf_meta|city_hero_image"}` | текущая запись |

Проверки:
- В `post_content` Element 128 **нет** `"source":"13"`, **нет** `data-source` (0 вхождений) и **нет** статического `id` вложения у `kadence/image` — жёсткая привязка к Москве отсутствует.
- Путь `source:""` (текущая запись) на этом этапе **проверен фактически**: H1 отрендерился как «Работа курьером в Яндекс Еде — Москва» (динамический `post|post_title`, не статический текст).
- `city_intro` у Москвы пуст (`CHAR_LENGTH = 0`) → `kadence/dynamichtml` **не вывел ничего**: в Hero нет ни пустого блока, ни текста `No content found`. Проверено по DOM: `[class*="dynamic"]` внутри `.kt-row-column-wrap` — 0 элементов.
- `h1_title` у Москвы пуст (`0`), поэтому привязка к `h1_title` (как в legacy) заменена на `post|post_title` + `before` — по указанию этапа D.

## 6. Изображение и нормализатор p11

- Отрендерено: `<img … class="kb-img wp-image-75 " src=".../uploads/2026/12/14.webp" … srcset=… >`, natural **960×960**, `border-radius: 28px`, alt пустой (как в ACF/медиатеке).
- **`ajax-loader.gif` отсутствует** (0 вхождений в HTML), битых изображений — **0**.
- Нормализатор `inc/m51-dynamic-image-normalizer.php` (priority 11) + Pro `render_block` (priority 12) сработали штатно: Pro подставил изображение из `acf_meta|city_hero_image` (Москва → вложение **75**), нормализатор обеспечил self-closing `<img … />`.
- Значение ACF Москвы `city_hero_image` не изменялось (осталось `75`).

## 7. Breadcrumbs и якоря

| Элемент | Реализация | Проверка |
|---|---|---|
| Breadcrumbs | `core/shortcode` `[yk_city_breadcrumbs]` в первой колонке, перед H1 | отрендерено: `nav.yk-breadcrumbs` «Главная / Центральный / Москва», позиция left = 152 px (как «до») |
| Кнопка «Рассчитать доход» | `kadence/singlebtn`, `link:"#calc"` | `<a href="#calc">`, якорь `id="calc"` у Calculator — 1 вхождение |
| Кнопка «Как стать курьером» | `kadence/singlebtn`, `link:"#steps"` | `<a href="#steps">`, якорь `id="steps"` у Steps — 1 вхождение |
| Дубли ID | — | `calc`=1, `steps`=1, `faq`=1, `conditions`=1; дублирующиеся `yk-astra-city-dialog*` — из `astra-shell.php` (тема), существовали до этапа и к Element не относятся |

Фиктивных ссылок `#` нет; статический текст «Москва» в шаблоне отсутствует.

---

## 8. Промежуток Hero → Calculator

**Что было (замер):** 32 px на 1440/768/390. Причина — правило `.yk-city-section { margin-top: var(--yk-astra-space, clamp(52px, 6.5vw, 88px)) }` фактически **перекрыто** правилом темы Kadence
`.single-content .wp-block-group { margin-top: 0; margin-bottom: var(--global-md-spacing) }` (32 px).
То есть ритм 88/52/52 в legacy-странице **не работал**: все секции разделялись `margin-bottom: 32px`.

**Что сделано (только средствами редактора, без CSS):**
`.yk-city-page` имеет `padding-top: 8px`, а Calculator — первый потомок (`:first-child` → `margin-top: 8px`). Итого 16 px даёт сама legacy-оболочка.
Задан внешний отступ Hero: `margin: [0,0,72,0]`, `tabletMargin: ["0","0","36","0"]`, `mobileMargin: ["0","0","36","0"]`.

**Результат (замер):**

| Ширина | margin-bottom Hero | Вклад оболочки | Фактический разрыв Hero → Calculator |
|---|---|---|---|
| 1440 | 72 px | 16 px | **88 px** |
| 768 | 36 px | 16 px | **52 px** |
| 390 | 36 px | 16 px | **52 px** |

Совпадает с целевыми ориентирами этапа (88 / 52 / 52) и с approved-скриншотом Astra 2.0 (большой промежуток под Hero). Уменьшения относительно «до» нет.
Фон между Hero и Calculator однородный: Hero `#faf9f5` (панель 1242 px, левый край 99), `.yk-city-page` `#faf9f5` (1240 px, левый край 100) — визуального шва нет (разница 1 px на сторону, скрыта одинаковым цветом).

> Примечание: остальные legacy-секции по-прежнему разделены 32 px (это их собственное состояние). Нормализация общего ритма — этап E.


---

## 9. Адаптивность — Desktop / Tablet / Mobile (замеры «после»)

| Показатель | 1440 | 768 | 390 |
|---|---|---|---|
| Контейнер Hero (`.kt-row-column-wrap`) | **1240** @ left 100 (max-width 1240) | **720** @ left 24 | **342** @ left 24 |
| Панель Hero (`.kb-row-layout-wrap`, фон) | 1242 @ left 99 | 720 | 342 |
| Padding внутренний | 43 / 20 / 0 / 20 | 36 / 20 / 0 / 20 | 28 / 16 / 0 / 16 |
| Колонок в строке | 2 | 2 | **1** (`mobileLayout: row`) |
| Колонка 1 / Колонка 2 | 617 / 521 (54/46) | 349.2 / 294.8 | 310 (одна колонка) |
| Column-gap / row-gap | 62 / 24 | 36 / 24 | 18 / 20 |
| Позиция текста | left 120 | left 44 | left 40 |
| H1 | 62 px, 3 строки, margin-top 0 | 36 px, 3 строки | 35 px, 3 строки |
| Изображение | 420 × 420 @ left 849.5 | 294.8 × 294.8 @ left 429.2 | 260 × 260 @ left 65 (под текстом) |
| Radius изображения | 28 px | 28 px | 28 px |
| Кнопки | в ряд (1 строка) | в столбик (колонка узкая) | в столбик (`orientation: column`) |
| Разрыв Hero → Calculator | 88 | 52 | 52 |
| Горизонтальная прокрутка (`scrollWidth − innerWidth`) | **0** | **0** | **0** |
| Битых изображений | 0 | 0 | 0 |
| `ajax-loader.gif` | нет | нет | нет |
| `h1` на странице | 1 | 1 | 1 |
| Высота страницы | 11 818 | 15 778 | 21 119 |

Перестроение: на 390 колонки складываются в одну (`kt-mobile-layout-row`), изображение уходит под текст, кнопки — в столбик; перекрытий и обрезаний нет (проверено по скриншотам `hero_390.png`, `after2_390_full.png`).

---

## 10. Неизменённые секции (доказательство)

Сравнение разметки: из «до» удалено поддерево старого Hero, из «после» — новый Hero; остаток совпал **байт-в-байт**.

| | Длина |
|---|---|
| Legacy-часть «до» (минус Hero) | 33 044 симв. |
| Legacy-часть «после» (минус новый Hero) | 33 044 симв. |
| Результат | **IDENTICAL = True** |

Секции, не изменённые и присутствующие на фронте: `#calc` (Calculator), Formats, How it works, `#conditions` (Conditions), `#steps` (Steps), Audience, Local (`kadence/rowlayout`), `#faq` (FAQ), Final CTA — **9 секций**, состав и порядок сохранены.
Высота блока Calculator: «до» 1713.5 / 1938.9 / 2941.1 → «после» **те же значения** при 1440/768/390 (сдвиг только по вертикали из-за нового Hero).
Дефектный Row Layout в Local **не трогался** (по условиям этапа).

---

## 11. Сравнение защищённых объектов

| Объект | До | После | Изменился |
|---|---|---|---|
| Element 128 `post_status` | publish | publish | нет |
| Element 128 `post_content` | 47 517 Б | 50 963 Б (Hero заменён) | **да — по плану этапа D** |
| Element 128 метаданные | 9 строк | 9 строк (идентично) | нет |
| Условия применения | `singular|yc_city` ids `[13]` | те же | нет |
| Hook / priority | replace_single_content / 10 | те же | нет |
| Таксономии Element | 0 | 0 | нет |
| Страница 137 | draft, 26 716 Б, 2026-12-23 22:08:58 | то же | нет |
| Москва ID 13 | publish, 2026-12-17 14:31:54, 73 мета-строки | то же | нет |
| `city_hero_image` Москвы | 75 | 75 | нет |
| Прочие города (19) | без ACF | без изменений | нет |
| Страниц / городов / элементов | 9 / 20 / 3 | 9 / 20 / 3 | нет |
| Резервная копия этапа A | SHA256SUMS 6/6 | 6/6 (не тронута) | нет |
| PHP / CSS / JS / `assets.php` | — | ни один файл темы не изменён (mtime не сегодня) | нет |
| Медиатека | 23 вложения | без изменений | нет |
| HTTP Москвы | 200 | **200** | нет |

Побочный эффект редактора: при сохранении Element WordPress создал ревизии (`revision`, ID 148–151) — штатное поведение Gutenberg, на публикацию и рендер не влияет.


---

## 12. Проверка блоков и редактора

| Проверка | Результат |
|---|---|
| Element 128 открывается в редакторе Gutenberg | да (Playwright + авторизация администратора) |
| Всего блоков после сохранения | **231** |
| Невалидных блоков | **0** |
| Ошибок сериализации / «восстановить блок» | нет |
| Сохранение `POST /wp/v2/kadence_element/128` | **200** |
| Повторное открытие: Dynamic Content сохраняется | `h1`: field `post|post_title`, source `""`, before на месте; `dynamichtml`: `acf_meta|city_intro`; `image`: `enable:true`, `acf_meta|city_hero_image`, source `""`, статического `id` нет |
| Правка параметров через редактор (атрибут → рендер → возврат) | `maxWidth` 1240 → **1210**: контейнер 1210 @ left 115 → возврат 1240: контейнер 1240 @ left 100 |
| `post_content` после возврата | совпал с состоянием сразу после переноса (`sha256 ccbfecb2…`), затем изменён только margin (см. §8) |
| Ошибки JS в консоли редактора и фронта | 0 |
| PHP-лог | новых ошибок нет (только прежние CLI-предупреждения `php_imagick.dll` при запуске WP-CLI) |
| Инспектор Row Layout доступен владельцу | да — скриншот `editor_128_rowlayout_inspector.png` |

---

## 13. Скриншоты

Каталог: `c:\Users\user\Local Sites\ya-kurier\_screenshots_astra_m5_2_d_20261224\`

| Файл | Что показывает |
|---|---|
| `before_1440_full.png`, `before_1440_top.png` | Москва до переноса (Hero legacy) |
| `before_768_full.png`, `before_390_full.png` | до переноса, планшет/мобильный |
| `after_1440_full.png`, `after_1440_top.png` | после переноса (промежуток 32 px) |
| `after_768_full.png`, `after_390_full.png` | после переноса, планшет/мобильный |
| `after2_1440_full.png`, `after2_1440_top.png`, `after2_768_full.png`, `after2_390_full.png` | финальное состояние (промежуток 88 / 52 / 52) |
| `hero_1440.png`, `hero_768.png`, `hero_390.png` | только Hero на трёх ширинах |
| `after_calc_1440.png` | Calculator (legacy) после переноса — оформление не изменилось |
| `editor_128_after_insert.png`, `editor_128_saved.png`, `editor_128_reopened.png` | редактор Element 128: после вставки, после сохранения, после повторного открытия |
| `editor_128_rowlayout_inspector.png` | инспектор Row Layout (поля ширины/отступов/gutter) |


---

## 14. Отклонения от карты / открытые решения (не блокируют этап D)

1. **Горизонтальные внутренние отступы Hero = 20 px (desktop/tablet) и 16 px (mobile)**, хотя §4.1 FINAL-карты указывал `leftPadding/rightPadding = 0`. Причина: legacy-контент `.yk-city-page` имеет `padding: 8px 20px 56px`, поэтому текст секций начинается на x=120. С нулевым padding новый Hero начинал бы текст на x=100 и не совпадал с заголовками секций ниже. При 20 px левый край текста Hero = **120** (совпадает). Владелец может поставить 0 в UI, если захочет «во всю ширину».
2. **Eyebrow-пилюля не добавлена.** В legacy была строка «Партнёрский проект · Москва». По плану B eyebrow был опциональным, а статический «Москва» в общем шаблоне запрещён; динамический вариант (`singlebtn` + `post|post_title` + иконка-пин) в карте помечен **PROPOSED**. Итог: строка в Hero сейчас отсутствует. Кандидат на этап E — после подтверждения владельцем формулировки (например «Партнёрский проект · {город}» или пилюля «{город}», как в 2.0).
3. **H1 62 px → 3 строки на 1440** («Работа курьером в / Яндекс Еде — / Москва») в колонке 617 px; ранее при 58 px было 2 строки. Размер 62 px — из карты и approved-прототипа; при желании владелец меняет размер H1 одним полем в инспекторе.
4. **Изображение Hero — по-прежнему `14.webp` (вложение 75)** — это текущее значение ACF Москвы; вопрос выбора ассета (`2.webp` / `hero.png` / `14.webp`) из `ASTRA_M5_2_ASSET_AUDIT_REPORT.md` остаётся на решении владельца. Механика (ACF → Dynamic Image) уже работает, замена ассета сведётся к смене значения поля.
5. **Промежуток 88/52/52** — по целевым ориентирам этапа; напоминание: остальные legacy-секции остаются на 32 px до этапа E.
6. **Прочие 19 городов** не подключены: у них нет `city_hero_image` и `h1_title`, а условия Element по-прежнему `ids [13]`. Массовое подключение — только после этапа H/I по плану FINAL.

---

## 15. Процедура отката (не потребовалась)

Резервная копия этапа A (`_backup_astra_m5_2_a_element128_20261224_082206\element-128.json`) цела, SHA256SUMS 6/6.
Если потребуется вернуть исходное состояние Hero:

1. Убедиться, что Element 128 не редактируется другими (`wp post get 128 --fields=post_status,post_modified_gmt`).
2. Через WP-CLI (или REST с авторизацией администратора) взять `post_content` из `element-128.post_content.html` (47 517 Б, `sha256 b843c909…`) и записать его в `wp_posts.post_content` для ID 128, сохранив `post_status = publish` (метаданные и условия не трогать).
3. Проверить: `post_content` совпал по SHA256, `wp post meta list 128` — 9 строк, условия `[13]`, HTTP Москвы 200, на странице снова 10 детей `.yk-city-page` (Hero + 9 секций), скриншоты 1440/768/390.
4. При сомнениях — остановиться и не экспериментировать с рабочей БД (по инструкции этапа).

---

## 16. Итог

**Статус этапа D: PASS.**

- Hero перенесён в опубликованный Element 128 нативным Kadence Row Layout (54/46, 1240, gutter 62/36/18, padding 43/36/28, фон paper, Onest, ink).
- Dynamic ACF подключён без жёстких ID и без `source="13"`: H1 `post|post_title` + `before`, `city_intro` через Dynamic HTML (пусто → ничего), изображение `acf_meta|city_hero_image` через Dynamic Image + нормализатор p11 (вложение 75, `ajax-loader` отсутствует).
- Breadcrumbs (shortcode) и кнопки с настоящими якорями `#calc` / `#steps` сохранены; дублей ID нет.
- Промежуток Hero → Calculator: 88 / 52 / 52 px (целевые ориентиры) — без CSS, одним полем отступов Hero; фон однородный.
- Legacy-секции (Calculator … Final CTA) не изменены — разметка побайтово идентична; защищённые объекты (страница 137, Москва 13 и её ACF, условия Element, копия этапа A, PHP/CSS/JS, медиатека) — без изменений.
- Редактор: 231 блок, 0 невалидных, сохранение 200, Dynamic Content переживает повторное открытие, параметры Hero редактируются из инспектора.

**Этап E не начинался. Другие города не подключались.** Ожидается проверка владельца и отдельное разрешение.

