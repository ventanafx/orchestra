# ASTRA M5.2 — ЭТАП E1. ПЕРЕСБОРКА СЕКЦИИ CALCULATOR — ОТЧЁТ

- **Дата:** 24.12.2026
- **Объект:** Kadence Element ID **128** «Городская страница — основной шаблон» (`publish`), первая секция внутри корневой `core/group.yk-city-page`
- **Пилот:** Москва (`yc_city` ID 13, `/rabota-kurerom/moskva/`)
- **Основание:** `ASTRA_M5_2_CITY_COMPONENT_MAP_FINAL.md` §4.2; `ASTRA_M5_2_D_HERO_TRANSFER_REPORT.md`; `element-128-post-content-after-D.html`
- **Статус этапа:** **PASS** — композиция и функциональность проверены; остаточные визуальные отличия перечислены в §14

---

## 1. Резюме

Секция Calculator переведена на нативную Kadence-композицию, сам калькулятор остался **единым компонентом** `[yk_city_calc]` → `[yandex_calc]` (плагин `kurier-calculator.php`), без изменений PHP-логики, JavaScript, формул, данных и XLSX-источников.

Что сделано:

1. **Element 128**: `core/group.yk-city-section.yk-city-calc` заменена на `kadence/rowlayout` (anchor `calc`) → `kadence/column` → `{ H2 (Dynamic), лид, панель-`kadence/rowlayout` → `kadence/column` (белая панель) → `core/shortcode`, method-`kadence/rowlayout` (maxWidth 920) → `kadence/column` → 13 существующих блоков }`.
   Тексты, списки, абзацы и shortcode перенесены **без изменений** (13 блоков method-части и лид — это исходные объекты блоков).
2. **Плагин** (`kurier-calculator.php`, активная WordPress-ветка): добавлен только **CSS** (37 строк, включая комментарий) — перевёрнута внутренняя сетка (параметры слева, результат справа), результат стал жёлтой панелью `#ffda31` с радиусом 24 и CTA-кнопкой цвета ink `#1d211f`; на мобильном порядок «параметры → результат» и CTA виден. Правила **скоуплены** на `.yk-city-page .kb-row-layout-wrap #calc-yandex-eda` — на главной, на «Зарплате» и в legacy-шаблонах городов ничего не изменилось (§12).
3. `post_content` Element 128: 50 963 Б → **53 482 Б**, `sha256 = d7930143dbad7870e7aa4a8433042d6721175674192768a8c0b1adfd08e95200`.
4. Восемь остальных секций и Hero — **побайтово без изменений** (§11).

---

## 2. Предварительная фиксация (до изменений)

| Показатель | Значение |
|---|---|
| Element 128 `post_content` | 50 963 Б, `sha256 e381e9d3f88d96f7ad680ebbcf6efdc5374950a2e2e303569e9a883f8e03244f` ✓ совпал с состоянием после D |
| Верхний уровень | 2 блока: `kadence/rowlayout` (Hero) + `core/group.yk-city-page` ✓ |
| Первый ребёнок `.yk-city-page` | `core/group` `yk-city-section yk-city-calc`, `anchor: calc` ✓; внутренних блоков 16 |
| Последующие секции | formats, how, conditions(`conditions`), steps(`steps`), audience, local (`kadence/rowlayout`), faq(`faq`), cta — 8 шт., порядок прежний ✓ |
| Условия Element | `[{"rule":"singular|yc_city","select":"ids","ids":[13]}]`, hook `replace_single_content` / 10 |
| Метаданные Element | 9 строк |
| Страница 137 | `draft`, 26 716 Б, 2026-12-23 22:08:58 |
| Москва 13 | `publish`, 2026-12-17 14:31:54, 73 мета-строки |
| Плагин `kurier-calculator.php` | 108 123 Б, `sha256 8baa739ab14563da6ba6ea5fc886ae5553575c85e30c1332999bffff78d18d53`, mtime 2026-12-21 16:36:35 |
| HTTP Москвы | 200 |

**Исходная геометрия калькулятора (замер, 1440):**

| Элемент | Значение |
|---|---|
| Секция | 1200 @ x=120 |
| Обёртка `.yk-city-panel` (legacy) | 1200, фон `#fff`, radius 34, padding 51.84 |
| `#calc-yandex-eda` | 920 по центру (x=260), `max-width: 920px` |
| `.calculator__wrapper` | колонки 454/454, gap 12, области `"income btns" "income sliders" "income ref"` → **результат слева** |
| Панель результата | фон `#F5F0EB`, radius 48, padding 72/32, цифра 90px |
| CTA | `.calc-btn` → `<span class="calc-btn calc-btn--disabled">стать курьером</span>` (партнёрская ссылка не задана), фон `#FFDE40` |

---

## 3. Исходная структура секции (было)

```
core/group { className:"yk-city-section yk-city-calc", anchor:"calc" }   ← 16 детей
├── core/heading (h2)  «Калькулятор дохода курьера в городе Москва»   (статический текст)
├── core/paragraph     «Выберите формат, дни и часы — …»
├── core/group .yk-city-panel
│   └── core/shortcode [yk_city_calc]
├── core/heading (h3)  «Как читать результат» + core/list (3)
├── core/heading (h3)  «Как рассчитывается результат» + core/paragraph ×2
├── core/heading (h3)  «Что не входит в расчёт» + core/list (5)
├── core/heading (h3)  «От чего зависит результат» + core/list (4) + core/paragraph
└── core/heading (h3)  «Какие данные используются» + core/paragraph ×2
```

---

## 4. Новая структура секции (дерево Kadence-блоков)

```
kadence/rowlayout  { uniqueID:"128_e1c002-01", kbVersion:2, columns:1, colLayout:"equal", anchor:"calc",
                     maxWidth:1240, maxWidthUnit:"px", inheritMaxWidth:false, bgColor:"#faf9f5",
                     padding:[0,0,0,0], tabletPadding:["0","0","0","0"], mobilePadding:["0","0","0","0"], paddingUnit:"px",
                     margin:[8,0,32,0], tabletMargin:["8","0","32","0"], mobileMargin:["8","0","32","0"], marginUnit:"px" }
└── kadence/column { uniqueID:"128_e1c002-02", kbVersion:2 }
    ├── kadence/advancedheading { level:2, uniqueID:"128_e1c001-03",
    │        fontSize:[46,31,31], fontHeight:[1.1,null,null], letterSpacing:-0.047 em, typography:"Onest Variable",
    │        fontWeight:"700", color:"#1d211f", margin:[0,"",24,""], maxWidth:["","",""],
    │        kadenceDynamic.content:{ enable:true, source:"", field:"post|post_title",
    │        before:"Калькулятор дохода курьера в городе ", shouldReplace:1 } }
    ├── core/paragraph                        (лид — исходный блок, текст без изменений)
    ├── kadence/rowlayout  (панель) { uniqueID:"128_e1c002-04", kbVersion:2, columns:1, colLayout:"equal",
    │        maxWidth:1240, inheritMaxWidth:false,
    │        padding:[0,0,0,0], tabletPadding:["0","0","0","0"], mobilePadding:["0","0","0","0"],
    │        margin:[28,0,0,0], tabletMargin:["28","0","0","0"], mobileMargin:["24","0","0","0"] }
    │   └── kadence/column { uniqueID:"128_e1c002-05", kbVersion:2,
    │           background:"#ffffff", backgroundOpacity:1,
    │           borderStyle:[{ top/right/bottom/left:["#e3e4dc","solid","1"], unit:"px" }],
    │           borderRadius:["34","34","34","34"], tabletBorderRadius:["34"×4], mobileBorderRadius:["24"×4],
    │           padding:["24","24","24","24"], tabletPadding:["16"×4], mobilePadding:["12"×4] }
    │       └── core/shortcode                → [yk_city_calc]   (единственный экземпляр)
    └── kadence/rowlayout  (method) { uniqueID:"128_e1c002-06", kbVersion:2, columns:1, colLayout:"equal",
            maxWidth:920, inheritMaxWidth:false,
            padding:[0,0,0,0], …, margin:[36,0,0,0], tabletMargin:["36","0","0","0"], mobileMargin:["28","0","0","0"] }
        └── kadence/column { uniqueID:"128_e1c002-07", kbVersion:2 }
            └── 13 исходных блоков без изменений:
                core/heading h3 + core/list(3) · core/heading h3 + core/paragraph ×2
                · core/heading h3 + core/list(5) · core/heading h3 + core/list(4) + core/paragraph
                · core/heading h3 + core/paragraph ×2
```

Проверка структуры в редакторе: `.yk-city-page` → дети: `kadence/rowlayout|calc` (первый), затем 8 прежних секций; всего блоков **235**, невалидных **0**.

### Почему белая панель — на `kadence/column`, а не на `kadence/rowlayout`

Внутри `.yk-city-page` действует legacy-правило `astra-city-blocks.css`:
`.yk-city-page .kb-row-layout-wrap { background: transparent; border: none; }` (специфичность 0,2,0).
Оно перекрывает `background`/`border` Row Layout (`.kb-row-layout-id{uid}`, 0,1,0): первый вариант (панель на Row Layout) отрендерился **без фона и рамки** — замер показал `rgb(0,0,0,0)` и `0px none`.
Изменить `astra-city-blocks.css` на этапе E1 запрещено, поэтому фон/рамка/радиус/отступы панели перенесены на вложенный `kadence/column` (`.kadence-column{uid} > .kt-inside-inner-col`), который legacy-правилом не затрагивается. Замер после правки: `background rgb(255,255,255)`, `border 1px solid rgb(227,228,220)`, `radius 34px`, `padding 24px`. Всё остаётся настройкой Kadence UI (Column → Фон / Границы / Радиус / Отступы).


---

## 5. Настройки Kadence UI (что менять владельцу)

| Параметр | Где в UI | Значение (desktop / tablet / mobile) |
|---|---|---|
| Ширина секции | Row Layout (секция) → доп. | `1240 px` (внутри `.yk-city-page` фактически 1200) |
| Внешние отступы секции | Row Layout (секция) → Отступы | `8 / 0 / 32 / 0` на всех брейкпоинтах (верх — сохранение прежнего разрыва от Hero 88/52/52, низ — прежние 32 px до Formats) |
| Внутренние отступы секции | Row Layout (секция) → Отступы | `0` (иначе Kadence подставляет пресет «sm» = 24 px и контент съезжает) |
| Заголовок | Advanced Heading (H2) | `46 / 31 / 31 px`, line-height 1.1, трекинг −0.047 em, вес 700, ink `#1d211f`, margin-top 0, margin-bottom 24, `max-width` пусто; текст динамический: `post|post_title` + «Калькулятор дохода курьера в городе » |
| Поясняющий текст (лид) | Paragraph | исходный блок (17 px, ink, margin-bottom 16) |
| Панель: внешний отступ | Row Layout (панель) → Отступы | margin-top `28` / `28` / `24` |
| Панель: фон, рамка, радиус, padding | Column (внутри панели) → Цвет / Границы / Отступы | `#ffffff`; border `1px solid #e3e4dc`; radius `34` / `34` / `24`; padding `24` / `16` / `12` |
| Область калькулятора | Column (внутри панели) | заполняет всю ширину панели (`max-width:100%` задано в CSS плагина для этой области) |
| Method-блок | Row Layout (method) → доп./Отступы | `max-width: 920`, margin-top `36` / `36` / `28`; внутренние padding 0 |

Тексты и списки method-блока — обычные блоки Gutenberg (Heading/List/Paragraph), редактируются штатно.

---

## 6. Изменения плагина `kurier-calculator.php` (только CSS)

**Что изменено:** в активной WordPress-ветке `render_shortcode()` в конец блока `<style>` (перед `</style>`, строка 871) добавлены правила (строки 871–917). PHP-логика, разметка, JavaScript, формулы, данные, XLSX-источники, названия опций — **не менялись**. `handle_export()` и его стили/скрипты не затронуты.

```css
/* M5.2 E1 — композиция калькулятора как в макете Astra (шаблон города).
   Область действия ограничена калькулятором внутри нового Kadence-контейнера
   (.yk-city-page .kb-row-layout-wrap): на главной, на «Зарплате» и в legacy-шаблонах городов
   правила не применяются. */
.yk-city-page .kb-row-layout-wrap #calc-yandex-eda { max-width: 100%; margin: 0; }
.yk-city-page .kb-row-layout-wrap #calc-yandex-eda .calculator__wrapper {
  grid-template-areas: "btns income" "sliders income" "ref income"; gap: 30px; align-items: stretch; }
.yk-city-page .kb-row-layout-wrap #calc-yandex-eda .calculator__top { flex-direction: column; flex-wrap: nowrap; }
.yk-city-page .kb-row-layout-wrap #calc-yandex-eda .calculator__top > .dropdown,
.yk-city-page .kb-row-layout-wrap #calc-yandex-eda .calculator__top > .transport-buttons { flex: 0 0 auto; width: 100%; }
.yk-city-page .kb-row-layout-wrap #calc-yandex-eda .income_text_container {
  background: #ffda31; border-radius: 24px; padding: clamp(22px, 2.8vw, 40px); }
.yk-city-page .kb-row-layout-wrap #calc-yandex-eda .income_text_container .calc-btn {
  margin-top: 24px; background: #1d211f; color: #ffffff; }
@media (max-width: 820px) {
  .yk-city-page .kb-row-layout-wrap #calc-yandex-eda .calculator__wrapper {
    grid-template: auto / 1fr; grid-template-areas: "btns" "sliders" "ref" "income"; gap: 14px; }
  .yk-city-page .kb-row-layout-wrap #calc-yandex-eda .income_text_container { padding: 28px 24px; border-radius: 24px; }
  .yk-city-page .kb-row-layout-wrap #calc-yandex-eda .income_text_container .calc-btn { display: inline-flex; }
}
```

Обоснование каждого пункта:

| Правило | Зачем |
|---|---|
| `max-width: 100%` | Снять жёсткие 920 px: шириной области теперь управляет Kadence-панель (в макете Astra панель тянется на всю ширину контейнера) |
| `grid-template-areas` (btns/sliders/ref слева, income справа) | Главное требование макета: **параметры слева, результат справа** (было наоборот) |
| `gap: 30px; align-items: stretch` | Зазор как в Astra (`.calc { gap:30 }`), результат тянется на всю высоту панели |
| `.calculator__top { flex-direction: column }` + `width:100%` | Город и переключатель транспорта — двумя строками, как в Astra (при ширине 560 px иначе встали бы в одну строку) |
| `income_text_container` → `#ffda31`, radius 24, padding `clamp(22px, 2.8vw, 40px)` | «Результат выделен жёлтой панелью»: токен DS `--yellow`, радиус/отступы как у `.result` в прототипе |
| `.calc-btn` → `#1d211f` + `#fff` | На жёлтой панели жёлтая кнопка не читалась; в Astra CTA тёмная |
| Media ≤820 px: порядок «параметры → результат», gap 14, padding 28/24 | Мобильный макет Astra: сначала параметры, затем результат |
| Media ≤820 px: `.calc-btn { display:inline-flex }` | В исходном CSS кнопка на мобильном скрывалась; в макете Astra CTA внутри результата присутствует и на мобильном |

Проверка: `php -l` — без ошибок.


---

## 7. Сравнение «текущий WordPress (до)» и Astra

| Признак | WordPress до E1 | Astra-референс | После E1 |
|---|---|---|---|
| Внешняя панель | `.yk-city-panel`: белая, radius 34, padding **51.84** | `.calc`: белая, border 1px `#e3e4dc`, radius 34, padding **24** | белая, border 1px `#e3e4dc`, radius 34, padding **24** ✓ |
| Ширина калькулятора | 920 по центру, панель 1200 | панель на всю ширину контейнера | панель 1200, калькулятор 1150 (внутри padding 24) ✓ |
| Колонки | 454 / 454, gap 12 | `1fr 1fr`, gap 30 | 560 / 560, gap 30 ✓ |
| Порядок | результат **слева**, параметры справа | параметры слева, результат справа | параметры слева, результат справа ✓ |
| Панель результата | `#F5F0EB`, radius 48, padding 72/32 | `#ffda31`, radius 24, padding `clamp(22px,2.8vw,40px)` | `#ffda31`, radius 24, padding 40 ✓ |
| CTA | в панели результата, жёлтая `#FFDE40` | в панели результата, тёмная (`ink`) | в панели результата, `#1d211f` + белый текст ✓ |
| Город + транспорт | в одну строку (обёртка) | двумя строками | двумя строками ✓ |
| Method-блок | на всю ширину 1200, слева | `max-width: 920`, `margin: 36px auto` | 920 по центру (x=260), margin-top 36 ✓ |
| Мобильный порядок | результат → параметры | параметры → результат | параметры → результат ✓ |
| CTA на мобильном | скрыт | виден | виден ✓ |
| H2 | theme 44 px, статический текст «…в городе Москва» | — | Kadence 46/31/31, динамический (`post|post_title`) ✓ |

---

## 8. Функциональная регрессия (одинаковые входные данные, до и после)

Сценарий Playwright (Москва): переключение транспорта → сдвиг «дней» на 35 % → «часов» на 55 % → реферал +2 → реферал −1 → выбор Казани → возврат Москвы → перезагрузка страницы.

| Шаг | До E1 | После E1 | Совпало |
|---|---|---|---|
| initial (авто, 6 дн., 8 ч) | 133 440 ₽, ref 0 / +0 ₽ | 133 440 ₽, ref 0 / +0 ₽ | ✓ |
| транспорт «пеший» | 85 440 ₽ | 85 440 ₽ | ✓ |
| транспорт «вело» | 106 752 ₽ | 106 752 ₽ | ✓ |
| транспорт «авто» | 133 440 ₽ | 133 440 ₽ | ✓ |
| дней 35 % → 3 дня | 66 720 ₽ | 66 720 ₽ | ✓ |
| часов 55 % → 7 часов | 58 380 ₽ | 58 380 ₽ | ✓ |
| реферал +2 | ref 2 / +80 000 ₽ | ref 2 / +80 000 ₽ | ✓ |
| реферал −1 | ref 1 / +40 000 ₽ | ref 1 / +40 000 ₽ | ✓ |
| город «Казань» | 46 704 ₽ + сообщение «Расчёт для Казани. Вы сейчас на странице Москвы.» + ссылка «Перейти к материалам о Казани» → `/rabota-kurerom/kazan/` | то же | ✓ |
| возврат «Москва» | 58 380 ₽, сообщение скрыто | то же | ✓ |
| перезагрузка страницы | сброс к 133 440 ₽ / 6 / 8 / ref 0 | то же | ✓ |

Ошибок JS (pageerror/console.error) — 0; HTTP 200; битых изображений 0; горизонтальной прокрутки 0.
Калькулятор работает с текущей записью Москвы (ACF и городские данные не менялись).
`calcBtn` в обоих прогонах — `<span class="calc-btn calc-btn--disabled">стать курьером</span>` (партнёрская ссылка не задана — поведение сохранено).

---

## 9. Адаптивность (замеры после E1)

| Показатель | 1440 | 768 | 390 |
|---|---|---|---|
| Секция | 1200 @ x=120, padding 0 | 680 @ 44 | 310 @ 40 |
| H2 | 46 px, 1 строка (50.6) | 31 px, 1 строка | 31 px, 3 строки (102.3) |
| Лид | 17 px, 1200, mb 16 | 17 px, 680 | 17 px, 310 |
| Панель (column) | 1200, `#fff`, radius **34**, border 1px `#e3e4dc`, padding **24**, margin-top 28 | 680, radius 34, padding **16** | 310, radius **24**, padding **12**, margin-top 24 |
| `#calc-yandex-eda` | 1150 @ 145 | 646 @ 61 | 284 @ 53 |
| Сетка | 560 / 560, gap 30, areas `"btns income"…` | 1 колонка 646, gap 14, areas `"btns" "sliders" "ref" "income"` | 1 колонка 284, то же |
| Панель результата | 560 × 448, `#ffda31`, radius 24, padding 40 (внизу, справа) | 646 × 243.6, radius 24, padding 28/24 (под параметрами) | 284 × 331.2, radius 24, padding 28/24 |
| CTA | виден, `#1d211f` / белый | виден | виден |
| Method-блок | 920 @ 260, margin-top 36 | 680, margin-top 36 | 310, margin-top 28 |
| Разрыв до следующей секции (Formats) | 32 | 32 | 32 (как до E1) |
| Горизонтальная прокрутка | 0 | 0 | 0 |
| Битых изображений | 0 | 0 | 0 |


---

## 10. Доказательства самостоятельного редактирования (через атрибуты блоков = поля инспектора)

Изменения выполнялись в редакторе Element 128, сохранялись (`POST /wp/v2/kadence_element/128` → 200) и проверялись на фронте; затем возвращены.

| # | Что меняли (поле UI) | Было | Стало | Замер на фронте | Возврат |
|---|---|---|---|---|---|
| 1 | Column (панель) → Отступы (padding) | 24 | 40 | `panelPad 40px`, `calcRoot x 145→161, w 1150→1118` | 24 ✓ |
| 2 | Advanced Heading H2 → Размер шрифта | 46 | 40 | `h2 fontSize 40px` | 46 ✓ |
| 3 | Row Layout (секция) → Макс. ширина | 1240 | 1100 | `панель x 120→170, w 1200→1100` | 1240 ✓ |

После возврата `post_content` совпал с состоянием после сборки: `sha256 d7930143…` (побайтово).
Инспектор Row Layout / Column / Advanced Heading доступен владельцу; скриншоты редактора: `editor_128_after_replace.png`, `editor_128_saved.png`.

Повторное открытие элемента: 235 блоков, невалидных 0; Dynamic Content H2 сохраняется (`field: post|post_title`, `source: ""`, `before: "Калькулятор дохода курьера в городе "`).

---

## 11. Сохранность восьми секций и защищённых объектов

Побайтовое сравнение `post_content` (до E1 → после E1):

| Фрагмент | Результат |
|---|---|
| Hero + открытие `.yk-city-page` (6 220 симв.) | **IDENTICAL** ✓ |
| Formats → Final CTA (29 339 симв., 8 секций) | **IDENTICAL** ✓ |
| Изменился только блок Calculator (6 083 симв. нового содержимого) | ✓ |

| Объект | До | После | Изменился |
|---|---|---|---|
| Element 128 `post_status` | publish | publish | нет |
| Element 128 `post_content` | 50 963 Б / `e381e9d3…` | 53 482 Б / `d7930143…` | да — по плану E1 |
| Метаданные Element | 9 строк | 9 строк | нет |
| Условия Element | `singular|yc_city` ids `[13]` | то же | нет |
| Hook / priority | replace_single_content / 10 | то же | нет |
| Страница 137 | draft, 26 716 Б, 2026-12-23 22:08:58 | то же | нет |
| Москва 13 | publish, 2026-12-17 14:31:54, 73 мета-строки | то же | нет |
| Страниц / городов / элементов | 9 / 20 / 3 | 9 / 20 / 3 | нет |
| `astra-city.css`, `astra-city-blocks.css`, `assets.php` | — | не изменялись | нет |
| Прочие плагины, тема, маршрутизация, настройки WP | — | не изменялись | нет |
| Медиатека / ACF | — | не изменялись | нет |
| HTTP Москвы | 200 | 200 | нет |
| PHP-лог | только прежние CLI-предупреждения `php_imagick.dll` | без новых WP-ошибок | нет |

---

## 12. Проверка других страниц (скоуп CSS плагина)

| Страница | `max-width` | `grid-template-areas` | Фон результата | `flex-direction` `.calculator__top` | Внутри `.yk-city-page` / Row Layout |
|---|---|---|---|---|---|
| Главная (`/`, page 8) | 920 px | `"income btns" "income sliders" "income ref"` | `#F5F0EB` | row | нет / нет |
| Зарплата (`/zarplata/`, page 12) | 920 px | то же | `#F5F0EB` | row | нет / нет |
| Казань (`/rabota-kurerom/kazan/`, legacy) | 920 px | то же | `#F5F0EB` | row | нет / нет |
| Москва (`/rabota-kurerom/moskva/`, Element 128) | **100 %** | **`"btns income" …`** | **`#ffda31`** | **column** | да / да |

Скриншоты: `other_home_calc.png`, `other_zarplata_calc.png`, `other_kazan_calc.png`.
Вывод: изменения CSS действуют **только** в новой композиции Element 128; остальные страницы визуально не изменились.

---

## 13. Резервные копии и способ отката

Каталог: `c:\Users\user\Local Sites\ya-kurier\_backup_astra_m5_2_e1_20261224_185756\` (вне webroot и вне Git; существующие копии не перезаписаны).

| Файл | Содержимое | SHA256 |
|---|---|---|
| `element-128.json` | полный объект Element 128 (все колонки `wp_posts`, 9 строк `wp_postmeta`, таксономии, `post_content_b64`) | `bb1db336d89831c790d22f143242ead9ae64dd2098cda8a78b6bb9a051934ae4` |
| `element-128.post_content.html` | `post_content` до E1 (50 963 Б) | `e381e9d3f88d96f7ad680ebbcf6efdc5374950a2e2e303569e9a883f8e03244f` |
| `kurier-calculator.php` | плагин до E1 (108 123 Б) | `8baa739ab14563da6ba6ea5fc886ae5553575c85e30c1332999bffff78d18d53` |
| `SHA256SUMS.txt` | контрольные суммы | — |
| `RESTORE.md` | процедура отката | — |

**Порядок отката** (не потребовался, но описан в `RESTORE.md`): вернуть файл плагина из копии → вернуть `post_content` Element 128 из `element-128.post_content.html` (WP-CLI `wp post update 128 <file>` или REST с авторизацией администратора), статус `publish`, метаданные и условия не трогать → проверить SHA256, HTTP 200, работу калькулятора и наличие 8 секций.

Скриншоты этапа: `c:\Users\user\Local Sites\ya-kurier\_screenshots_astra_m5_2_e1_20261224\` — `before_*` (до), `after_*` / `after2_*` (после), `other_*` (главная/Зарплата/Казань), `editor_*` (редактор Element 128).

Плагин после E1: 110 513 Б, `sha256 52c288436219607ce62640376fe2a51c6afa0efe7e0690c9cb58f94e0ea5327c`; diff к копии — **+47 строк, −0 строк** (только добавленный CSS-блок).


---

## 14. Остаточные отличия и открытые вопросы

1. **Белая панель — на `kadence/column`, не на `kadence/rowlayout`** (см. §4): внутри `.yk-city-page` legacy-правило гасит `background`/`border` Row Layout. Когда корневая обёртка `.yk-city-page` будет снята (этап E / финальная сборка), панель можно перенести обратно на Row Layout — одно действие в редакторе.
2. **CSS плагина скоуплен на `.yk-city-page .kb-row-layout-wrap`**. После удаления `.yk-city-page` (будущий этап) селекторы нужно перепривязать (например, на `.kb-row-layout-wrap #calc-yandex-eda` или на класс нового контейнера) — это одна правка в плагине, зафиксирована как технический долг.
3. **Типографика лида и method-H3 не менялась** (лид — `core/paragraph` 17 px ink; H3 — `core/heading` 26 px), тогда как карта §4.2 предлагала `advancedheading`-p 18/16 `#525752` maxWidth 780 и H3 20 px. Оставлено как есть, чтобы: (а) сохранить существующие тексты/блоки без переверстки, (б) не расходиться с типографикой остальных 8 legacy-секций. При желании меняется в редакторе (размер/цвет/ширина блока).
4. **`maxWidth: 960` у H2 снят**: с ним заголовок переносился на 2 строки, тогда как до E1 и в Astra он в одну строку. Значение пустое, при необходимости возвращается одним полем.
5. **CTA — это `<span class="calc-btn calc-btn--disabled">`**: партнёрская ссылка не задана (как и до E1). Кнопка визуально тёмная, но не кликабельна — это состояние данных, а не вёрстки.
6. **Обнаружен дефект этапа D (не исправлялся — Hero на E1 запрещено менять):** у кнопки Hero «Как стать курьером» рамка фактически `0px`. Причина: в `kadence/singlebtn` тройка `borderStyle` ожидается в порядке `[color, style, width]`, а при переносе было записано `["#dbded5","1","solid"]` → `border-width: solid`, `border-style: 1`. Исправление — одна строка в атрибуте `borderStyle` кнопки (`['#dbded5','solid','1']`) + пересохранение Hero. Требуется решение владельца (отдельный мини-этап).
7. **Внутренние «карточки» калькулятора** (`#FFFAF5` у селектора города, слайдеров и реферального блока, radius 20) сохранены как в плагине — в макете Astra они на белом фоне с тонкими разделителями. Это осознанно не менялось: перекраска внутренностей потребовала бы больше правил и меняла бы облик блока на всех страницах либо сильно усложняла скоуп.
8. **Ширина калькулятора = ширина панели** (1150 при панели 1200). В прототипе Astra панель занимает всю ширину контейнера — совпадает.

---

## 15. Скриншоты

Каталог `c:\Users\user\Local Sites\ya-kurier\_screenshots_astra_m5_2_e1_20261224\`:

| Файл | Что показывает |
|---|---|
| `before_section_1440.png`, `before_section_768.png`, `before_section_390.png` | Секция Calculator до E1 (результат слева, бежевая панель) |
| `before_calc_*.png` | Только блок `#calc-yandex-eda` до E1 |
| `after_section_1440.png`, `after_section_768.png`, `after_section_390.png` | После пересборки (первый прогон, H2 в 2 строки, панель на Row Layout — без фона) |
| `after2_section_1440.png`, `after2_section_768.png`, `after2_section_390.png` | **Финальное состояние** (белая панель, жёлтый результат справа, H2 в одну строку) |
| `after2_calc_*.png` | Блок `#calc-yandex-eda` финально |
| `other_home_calc.png`, `other_zarplata_calc.png`, `other_kazan_calc.png` | Калькулятор на других страницах — без изменений |
| `editor_128_after_replace.png`, `editor_128_saved.png` | Редактор Element 128 после замены секции |

---

## 16. Итог

**Статус этапа E1: PASS.**

- Секция Calculator в Element 128 — нативная Kadence-композиция (`rowlayout` с anchor `calc` → `column` → H2 + лид + панель + method-блок), первая внутри `.yk-city-page`; координаты и вертикальные интервалы сохранены (разрыв от Hero 88/52/52 и до Formats 32 px не менялись).
- Калькулятор остался единым компонентом `[yk_city_calc]` (один экземпляр, дублей ID нет); PHP-логика, JS, формулы, данные и XLSX-источники не менялись — все 11 контрольных шагов расчёта совпали до/после.
- Композиция приведена к Astra: параметры слева, результат справа, результат — жёлтая панель `#ffda31` (radius 24) с тёмной CTA; на мобильном «параметры → результат», CTA видна; панель белая, radius 34, border 1px `#e3e4dc`, padding 24/16/12; method-блок 920 по центру.
- Восемь остальных секций и Hero не изменились (побайтово), защищённые объекты (страница 137, Москва 13, ACF, условия Element, метаданные) — без изменений; на главной, «Зарплате» и в legacy-городах вид калькулятора прежний.
- Резервная копия Element 128 и плагина создана до изменений; откат описан.

**Этап E2 не начинался. Другие города не подключались.** Ожидается проверка владельца.

