# ASTRA M5.2 — E6-C. AUDIENCE: МИГРАЦИЯ В НАТИВНЫЕ KADENCE BLOCKS — ОТЧЁТ

- **Дата:** 2026-12-26 (локальное 10:45–11:3x; UTC 07:45–08:3x)
- **Объект:** секция Audience в Kadence Element 128; новый `assets/css/city-audience.css`; подключение в `inc/assets.php`
- **Основание:** задание E6-C; `ASTRA_M5_2_CITY_COMPONENT_MAP_FINAL.md` §4.8; отчёты E6.0, E6-A, E6-B, E5-E; `audience.php`; `inc/acf-schema.php`; Skills проекта (активированы в этой сессии на E5-A)

---

## 1. Итоговый вердикт

**PASS.** Секция Audience переведена на нативную Kadence-композицию **Astra Bento** (вариант B, FINAL §4.8): две широкие карточки mint/peach + три стандартные + список ограничений, пять иллюстраций из Media Library (вложения 68–72), управление существующим `section_audience` (`is_true` на внешней секции), текст 19/19 совпадает с исходным. Остальные секции Element 128 (Hero, E1–E5, Local, FAQ, Final CTA) — побайтово без изменений; Element по-прежнему применяется только к Москве (ID 13); PHP Audience 19 городов не изменялся.

---

## 2. Новая структура Kadence-блоков

Уникальные ID — `128_e6a101-01…70` (35 шт., все уникальны), класс секции `yk-city-audience`.

```
kadence/rowlayout { uniqueID:128_e6a101-01, className:"yk-city-audience", columns:1, colLayout:"equal",
                    maxWidth:1240, inheritMaxWidth:false, bgColor:"#faf9f5", padding 0, margin 88/52/52,
                    kadenceConditional: acf_meta|section_audience is_true }              ← условие на ВСЕЙ секции
└── kadence/column { 128_e6a101-02, kbVersion:2 }
    ├── kadence/advancedheading (level:2, …-03, 46/31/31, #1d211f)  «Кому может подойти работа курьером»
    ├── kadence/advancedheading (htmlTag:p, …-04, 18/16/16, #525752, 1.55)  лид
    ├── kadence/advancedheading (level:3, …-05, 24/20/20)  «Подработка для студентов и совмещение с учёбой»
    ├── kadence/rowlayout { …-10, columns:2, colLayout:"equal", columnsInnerHeight:true,
    │        gutter/collapse custom 16/14/14 + device, tabletLayout:"two-grid", mobileLayout:"row", margin-top 16 }
    │   ├── kadence/column { …-11, background:"#d9f2e6", radius 26, padding 26/18 (t/m), verticalAlignment:"middle" }
    │   │   └── kadence/rowlayout { …-12, columns:2, columnsUnlocked, first 65 / second 35, colLayout:"equal",
    │   │            gutter custom 16/12/12 + device, collapse custom 0/16/16, verticalAlignment:"middle", mobileLayout:"row" }
    │   │       ├── kadence/column (…-13) → H4 «Ищете подработку во время учёбы?» (…-14) + p (…-15)
    │   │       └── kadence/column (…-16, verticalAlignment:"middle") → kadence/image id 68 (…-17)
    │   └── kadence/column { …-21, background:"#ffe5d5", … }
    │       └── …-22 (65/35) → H4 «Нужна подработка к основной работе?» (…-24) + p (…-25) | kadence/image id 69 (…-27)
    ├── kadence/advancedheading (level:3, …-30)  «Другие ситуации»
    ├── kadence/rowlayout { …-40, columns:3, columnsInnerHeight:true, gutter 16/14/14, tabletLayout:"two-grid",
    │        mobileLayout:"row", margin-top 16 }
    │   ├── kadence/column { …-41, background:"#f2f1e9", radius 26, padding 26/18, verticalAlignment:"top" }
    │   │      → H4 «Нет опыта в доставке?» (…-42) + p (…-43) + kadence/image id 70 (…-44)
    │   ├── kadence/column { …-51, … } → H4 «Есть автомобиль?» (…-52) + p (…-53) + kadence/image id 71 (…-54)
    │   └── kadence/column { …-61, … } → H4 «Ищете основную занятость?» (…-62) + p (…-63) + kadence/image id 72 (…-64)
    ├── kadence/advancedheading (level:3, …-70)  «Скорее не подойдёт, если…»
    └── core/list → core/list-item ×4
```

Состав секции: **40 блоков** — `kadence/rowlayout` 5, `kadence/column` 10, `kadence/advancedheading` 15, `kadence/image` 5, `core/list` 1, `core/list-item` 4. Секция: 17 883 Б (было 4 766 Б), `sha256 00dd5c25…6e22a4`.

---

## 3. Состав и порядок пяти карточек

| № | Группа | Карточка (H4) | Фон | Формат | Картинка |
|---|---|---|---|---|---|
| 1 | Подработка для студентов и совмещение с учёбой | «Ищете подработку во время учёбы?» | `#d9f2e6` mint | широкая (65/35, текст слева, арт справа) | id 68 (7.webp) |
| 2 | то же | «Нужна подработка к основной работе?» | `#ffe5d5` peach | широкая (65/35) | id 69 (8.webp) |
| 3 | Другие ситуации | «Нет опыта в доставке?» | `#f2f1e9` | стандартная (арт под текстом) | id 70 (9.webp) |
| 4 | то же | «Есть автомобиль?» | `#f2f1e9` | стандартная | id 71 (10.webp) |
| 5 | то же | «Ищете основную занятость?» | `#f2f1e9` | стандартная | id 72 (11.webp) |

Порядок 1 → 2 → 3 → 4 → 5 сохранён (на 1440: 2 + 3; на 768: 2 широкие + (2 + 1); на 390: стек 1→5).

---

## 4. Результаты сверки текстов

Автосверка «старая секция Element 128 (из резерва E6-C) ↔ новая разметка»: 19 текстовых узлов (h2 1, h3 3, h4 5, p 6, li 4) — **19/19 совпадают дословно и в том же порядке** (`texts_identical_order = YES`).

- H2: «Кому может подойти работа курьером»
- Лид: «Это не тест на пригодность — просто вопросы, которые помогают понять, стоит ли пробовать.»
- H3: «Подработка для студентов и совмещение с учёбой» / «Другие ситуации» / «Скорее не подойдёт, если…»
- 5 заголовков H4 и 5 текстов — дословно (в т. ч. «…на официальной странице сервиса упоминаются короткое обучение и быстрый старт.»)
- 4 пункта ограничений: «нужен гарантированный доход;», «не готовы к работе на улице и к физической нагрузке, в том числе в плохую погоду;», «мало времени на оформление: регистрация, проверка данных, обучение;», «не подходит зависимость дохода от загруженности смены.»

---

## 5. Маппинг изображений 68–72

| Сценарий | Attachment ID | Файл | alt в блоке |
|---|---:|---|---|
| Учёба | 68 | `uploads/2026/12/7.webp` (600×600) | «Иллюстрация: рюкзак и книги» |
| Совмещение | 69 | `8.webp` | «Иллюстрация: будильник» |
| Нет опыта | 70 | `9.webp` | «Иллюстрация: карта с меткой» |
| Автомобиль | 71 | `10.webp` | «Иллюстрация: ключи от автомобиля» |
| Основная занятость | 72 | `11.webp` | «Иллюстрация: календарь и портфель» |

- Используется нативный `kadence/image` (`id`, `sizeSlug:"full"`, `align:"center"`, `imgMaxWidth:118`, `imgMaxWidthTablet:88`, `imgMaxWidthMobile:75`, `alt`).
- `yk_astra_city_img()` и прямые URL файлов темы **не используются**.
- **Alt** задан атрибутом блока (`globalAlt` не включён) — медиатека не изменялась (у вложений `_wp_attachment_image_alt` остался пустым).
- Вложения и их файлы не изменялись (SHA-256 — в резерве E6-C).

---

## 6. Реализация `section_audience`

- Условие `kadenceConditional` (`compare: "is_true"`, `para: "acf_meta|section_audience"`) стоит **на внешнем `kadence/rowlayout`** секции (`128_e6a101-01`) — скрывается вся секция целиком.
- Новых ACF-полей нет; `section_audience = 1` у всех 20 городов (после E6-B) — не менялось.
- Проверка на временном объекте (ID 209, `e6c-test-audience-off`; в `post_content` — новая разметка Audience между маркерами E6C-TEST-BEFORE / AFTER):
  - `section_audience = 0` → HTTP 200, маркеры на месте, а секции **нет**: `div`-обёрток `128_e6a101-01` — 0, колонок/заголовков/изображений Audience — 0 (в HTML; в inline-CSS Kadence правила присутствуют — это норма, CSS генерируется по блокам контента), пустых Row Layout/отступов нет;
  - `section_audience = 1` → секция на месте (обёртка 1, H2 1, H4 5, изображений 5).
  - Временная запись удалена навсегда: остатков 0, `yc_city` = 20, URL → 404.
- Скриншот «выключенного» состояния: `_screenshots_astra_m5_2_e6c_20261226/audience_off_section_absent_1440.png`.
- PHP-условий по названию/ID города нет.

---

## 7. Результаты адаптивности 1440 / 768 / 390

| Показатель | 1440×900 | 768×1024 | 390×844 |
|---|---|---|---|
| Секция (w×h) | 1200 × 1019 | 680 × 1363 | 310 × 2159 |
| Ряд 2 широких карточек | `592px 592px` (2 кол., gap 16) | `333px 333px` | 1 колонка (310) |
| Ряд 3 стандартных | `389.3px ×3` (gap 16) | `333px 333px` (3 карточки → 2 + 1) | 1 колонка |
| Вложенная пара текст/арт | 65 % / 35 % | 65 / 35 | стек: текст → арт |
| Изображения | 118×118 | 88×88 | 75×75 |
| overflow-x (страница) | **0** | **0** | **0** |
| Внутренний overflow секции | 0 | 0 | 0 |
| Разрыв со Steps / с Local | 88 / 88 | 52 / 53 | 52 / 52 |
| JS-ошибки | 0 | 0 | 0 |

Порядок на 390: 01 → 02 → 03 → 04 → 05, список ограничений читаем (16 px, 1.55), текст не уменьшался ради колонок.

---

## 8. Результаты редактируемости

Редактор Element 128 (Gutenberg, администратор), без сохранения:

| Проверка | Результат |
|---|---|
| Невалидные блоки | **0** |
| Всего блоков | **277** (совпадает с БД) |
| Блок секции в хранилище | `kadence/rowlayout`, `uniqueID 128_e6a101-01`, `className yk-city-audience`, `kadenceConditional` присутствует |
| Canvas | `.yk-city-audience` — 1, H2, 3×H3, 5×H4, 5 изображений, 4 пункта списка |
| Выбор блока | клик по H2 → выбран `kadence/advancedheading (128_e6a101-03)`, инспектор Kadence «Text (Adv)» (цвет, размер 46px, высота строки 1.1 EM и т. д.) |
| Изменение текста | ввод в H2 работает, Ctrl+Z вернул исходный текст |
| Изображение | `kadence/image`, `id 68`, `alt` и `imgMaxWidth 118` видны в атрибутах (замена — штатная кнопка «Заменить изображение» → медиатека) |
| H3/H4, лид, список ограничений | отдельные `advancedheading` / `core/list` — редактируются и переставляются |
| Колонки/отступы/адаптив | Row Layout / Column (UI Kadence): `columns`, `tabletLayout`, `mobileLayout`, `tabletPadding`, `imgMaxWidthTablet/Mobile` |
| Сохранение | **не выполнялось**; `post_content` после сессии не изменился (`sha256 38974386…`) |

Скриншоты: `editor_element128_audience_h2_selected.png` (canvas + инспектор Kadence), `editor_element128_list_view.png` (вид «Просмотр списком»).


---

## 9. Проверки Москвы, Казани, Новосибирска и каталога

| Страница | HTTP | Что проверено |
|---|---|---|
| Москва `/rabota-kurerom/moskva/` | 200 | новая секция: `.yk-city-audience` 1, колонки 2+3, H4 5, изображений 5 (68–72), 4 пункта списка; `section_audience` действует; overflow 0; JS-ошибок 0 |
| Казань `/rabota-kurerom/kazan/` | 200 | прежний PHP Audience без изменений: `.yk-astra-city-audience` 2, `.yk-astra-city-bento*` 32, маркеров Element (`128_e6a101`) — **0**; `city-audience.css` подключается, но вне скоупа `.yk-city-audience` на PHP-разметку не влияет |
| Новосибирск `/rabota-kurerom/novosibirsk/` | 200 | то же (PHP-маршрут не затронут) |
| Каталог `/rabota-kurerom/` | 200 | без изменений, тестовых городов нет |
| Главная `/` | 200 | без изменений |

Внутренние ссылки на странице Москвы: 15 уникальных — все **200**. Якоря `#calc`, `#conditions`, `#steps`, `#faq` — по одному (не затронуты, префикс контента не менялся). `logs/php/error.log` — только прежние CLI-предупреждения; веб-ошибок нет.

---

## 10. Перечень изменённых файлов и объектов

| Объект | Изменение |
|---|---|
| `wp_posts` ID 128 (`post_content`) | секция Audience заменена (2 сохранения: сборка секции и добавление `className:"yk-city-audience"`) |
| `assets/css/city-audience.css` | **новый файл** (1 700 Б, `sha256 6cfef120022c93357c764b85d1f1124245ba0816b0c87d70a939948bac797019`): `mix-blend-mode: multiply` для иллюстраций, снятие `z-index` у обёрток ряда/колонок внутри секции (иначе multiply не видит фон карточки), зелёные маркеры списка |
| `inc/assets.php` | + подключение `yk-city-audience-css` на `is_singular('yc_city')` (по схеме `filemtime` + `ykv`); 11 102 → **11 836 Б**, `sha256 afd677d1… → 2da8646f36cfd9ce41b5da567d500ae1cab48d6142d2d6f76fd13a06ab3c923c`; `php -l` — без ошибок |
| `wp_postmeta` ID 128 | без изменений (9 строк; `_edit_lock` обновлён сессией редактора) |
| Прочие файлы (`acf-schema.php`, `city-steps.css`, `astra-city.css`, `audience.php`, маршрутизация, `inc/sections.php`) | **не изменялись** |
| Метаданные городов, `section_audience` | не изменялись (20 × `1`) |
| Медиатека (68–72) | не изменялась (файлы и `alt` — как были) |
| Артефакты | `_backup_astra_m5_2_e6c_20261226_105506/` (+`.zip`), `_screenshots_astra_m5_2_e6c_20261226/`, `Референс/element-128-post-content-after-E6-C.html`, данный отчёт |

---

## 11. Контрольные суммы до / после

| Объект | До E6-C | После E6-C |
|---|---|---|
| Element 128 `post_content` | 99 224 Б, `dd4dec536ca38bc629ef5cae3c1da7ad544a06e04f28c95d0ed268e1cfb4f45e` | **112 341 Б**, `38974386316026643c43ff5eb2cbc60b06c1ed852e9576daf360a0d5db8ce529` |
| Element 128 блоков | 264 | **277** |
| Секция Audience | 4 766 Б, `d77845b8…a7996a` (27 блоков) | **17 883 Б**, `00dd5c25…6e22a4` (40 блоков) |
| Префикс (Hero → Steps) | `de8e6f38…d5b1f5` | `de8e6f38…d5b1f5` — **без изменений** |
| Суффикс (Local → Final CTA) | `2613dcea…28d491` | `2613dcea…28d491` — **без изменений** |
| `inc/acf-schema.php` | `e7b38d95…537758930` | без изменений |
| `inc/assets.php` | 11 102 Б, `afd677d1…45107ff7` | 11 836 Б, `2da8646f…3c923c` |
| `assets/css/city-steps.css` | `447ff43f…2d3bc0` | без изменений |
| `assets/css/city-audience.css` | — | **новый**, `6cfef120…797019` |
| `assets/css/astra-city.css` | `8e9fe598…20b88b4` | без изменений |
| `template-parts/city/audience.php` | `d3fd32ac…1bd796c` | без изменений |
| Условия применения Element | `ids:[13]` | `ids:[13]` — без изменений |
| `section_audience` | `1` × 20 | `1` × 20 — без изменений |
| `yc_city` (publish) | 20 | 20 |

Маркеры остальных секций в контенте (по 1): Hero H1 `128_d1a101-01`, E1 `128_e1c002-04` + `[yk_city_calc]`, E2 `128_e2a101-10`, E3 `128_e3a101-22`, E4 `128_e4a101-22` + аккордеон, E5 `128_e5d101-01` + `yk-city-steps-grid`, Local `128_a65213-eb`; `anchor:"steps"` — 1, `anchor:"conditions"` — 1.

---

## 12. Резервная копия E6-C

Каталог: `C:\Users\user\Local Sites\ya-kurier\_backup_astra_m5_2_e6c_20261226_105506\` (вне webroot и Git; резервы E6-A и E6-B не перезаписывались).
Архив: `_backup_astra_m5_2_e6c_20261226_105506.zip` — 98 129 Б, `sha256 dbba419be5b691e1da2c613bd9bb6c3694f86f3bc7d250bcd377014965f40b56`.

Содержимое (11 файлов): `element-128.json` (до E6-C), `element-128.post_content.html` (99 224 Б), `element-128-audience-old.html` (старая секция), `element-128-split.json`, `acf-schema.php`, `assets.php` (до), `astra-city.css`, `city-steps.css`, `attachments-68-72.json`, `cities-section-audience.json`, `RESTORE.md`, `SHA256SUMS.txt`. Проверка: сумма каталога — 11/11 OK; ZIP распакован, сверка — 11/11 OK.



---

## 13. Скриншоты

Каталог `_screenshots_astra_m5_2_e6c_20261226/`:

| Файл | Что на нём |
|---|---|
| `audience_1440.png`, `audience_768.png`, `audience_390.png` | секция Audience после миграции |
| `editor_element128_audience_h2_selected.png` | редактор: Audience в canvas, выбран H2, инспектор Kadence «Text (Adv)» |
| `editor_element128_list_view.png` | редактор: вид «Просмотр списком» |
| `audience_off_section_absent_1440.png` | временный город с `section_audience = 0`: между маркерами секции нет |
| `audience_1440_check.png`, `audience_1440_decoded.png`, `editor_element128_audience_after_edit_undo.png` | контрольные кадры в ходе проверки |

---

## 14. Отклонения, риски и примечания

1. **Alt изображений — в атрибуте блока, не в медиатеке.** У вложений 68–72 `_wp_attachment_image_alt` остался пустым (медиатеку менять запрещено); `alt` задан в `kadence/image` («Иллюстрация: …»), `globalAlt` не включён. При замене изображения alt нужно поправить вручную.
2. **Минимальный CSS (2 визуальные детали + техническая).** `assets/css/city-audience.css` (1 700 Б, скоуп `.yk-city-audience`): `mix-blend-mode: multiply` для иллюстраций (иначе видны белые квадраты на цветных карточках — в Astra bento использовался multiply), зелёные маркеры списка (`#246852`), а также `z-index: auto` для `.kt-row-column-wrap` и его колонок внутри секции — grid-элементы/обёртка ряда создают stacking context, из-за которого multiply не взаимодействует с фоном карточки. Вне секции правила не действуют; на PHP-страницы 19 городов не влияют.
3. **В редакторе Gutenberg** белые фоны иллюстраций видны (файл `city-audience.css` подключается только на фронтенде). На фронте — корректно; при желании стиль можно подключить и в редакторе отдельным согласованным изменением.
4. **Планшет 768:** ряд из трёх карточек при `tabletLayout:"two-grid"` даёт 2 + 1. Соответствует принятому в FINAL ограничению; карточки не сжаты (333 px), overflow 0.
5. **Горизонтальные карточки на ≤760** не воспроизводятся (арт под текстом) — принятое отличие от Astra (FINAL §4.8).
6. **Типографика:** 46/31/31, 24/20/20, 18/16/16, 16/1.5; трекинг (−0.03/−0.04em из Astra CSS) не задавался — при необходимости добавляется в UI.
7. **Inline-CSS Kadence** для блоков Audience присутствует в HTML и при `section_audience = 0` (Kadence генерирует CSS по контенту, не по видимости) — это не разметка; HTML-элементов секции нет.
8. Element 128 по-прежнему применяется только к Москве (ID 13); 19 городов — старая PHP-реализация `audience.php` без изменений.
9. Посторонние объекты (черновик 186, вложение 194) не затрагивались.

---

## 15. Заключение

**E6-C выполнен: PASS.** Audience в Element 128 — нативная Kadence-композиция Astra Bento (FINAL §4.8): 2 широкие карточки mint/peach + 3 стандартные + список ограничений, 5 иллюстраций из Media Library (68–72) через `kadence/image`, условие `section_audience is_true` на внешней секции, все тексты перенесены дословно (19/19). Добавлен минимальный `city-audience.css` (скоуп `.yk-city-audience`) и его подключение в `inc/assets.php`. Остальные секции Element 128 — побайтово без изменений; ACF-схема, значения, медиатека, `audience.php` и маршрутизация не менялись.

**E6-D не начат.**
