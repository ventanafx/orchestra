# ASTRA M5.2 — E7-D. LOCAL: МИГРАЦИЯ В НАТИВНЫЕ KADENCE BLOCKS — ОТЧЁТ

- **Дата:** 2026-12-26 (локальное 19:31–20:2x; UTC 16:31–17:2x)
- **Объект:** секция Local в Element 128 (только Москва, ID 13) + новый `assets/css/city-local.css`, подключение CSS, PHP-рендерер четырёх textarea
- **Основание:** `ASTRA_M5_2_CITY_COMPONENT_MAP_FINAL.md` §4.9; `ASTRA_M5_2_E7_0_LOCAL_ARCHITECTURE_AUDIT.md`; отчёты E7-A, E7-B, E7-C; `local.php`; `template-tags.php`; `acf-schema.php`; `assets.php`; нормализатор; CSS; все шесть Skills (активированы в этой сессии)
- **Резерв:** `_backup_astra_m5_2_e7d_20261226_193140\` (снят до изменений; E7-A/B/C не перезаписывались)

---

## 1. Итоговый вердикт

**PASS.** Секция Local в Element 128 переведена на нативную Kadence-композицию (19 новых блоков; блоков в Element 277 → 296, **0 невалидных**). Работают: двухуровневый Conditional Display (`section_local is_true` → AND; 5 текстовых полей → OR), скрытие пустой оболочки через `:has()`, WYSIWYG `city_local_requirements` без дубля H2, fallback H2, 4 условных списка (реальный `<ul><li>` через `core/shortcode` + PHP-рендерер), динамическая иллюстрация `city_local_image` (нативный `kadence/image` + существующий нормализатор, без его изменения), общее уведомление (иконка `fe_info` + текст). Все 10 сценарных тестов пройдены; адаптивность 1440/768/390 — overflow 0, стыки 88/52/52; Element 128 по-прежнему применяется только к ID 13; префикс/суффикс Local побайтово идентичны резерву.

---

## 2. Новая структура Kadence-блоков (Element 128, Local)

```
kadence/rowlayout  uid 128_e7d101-01  className="yk-city-section yk-city-local"
   columns:1, colLayout:"equal", maxWidth:1240, inheritMaxWidth:false, bgColor:"#faf9f5",
   padding 0, margin [88,0,88,0] / tablet 52 / mobile 52,
   kadenceConditional: AND [ acf_meta|section_local is_true ]              ← переключатель секции
└─ kadence/column  uid 128_e7d101-02  className="yk-city-local__content"  ← белая панель + «есть данные»
      background:#ffffff, borderStyle 1px #e3e4dc (4 стороны), borderRadius [34×4] / tablet 34 / mobile 24,
      padding [56×4] / tablet 38 / mobile [24,19,24,19],
      kadenceConditional: OR [ city_local_requirements, city_features, popular_areas,
                                transport_features, local_examples → not_empty ]
   ├─ kadence/image  uid 128_e7d101-03  className="yk-city-local__img"
   │     sizeSlug:"full", align:"center", borderRadius [26×4], marginBottom 28/24/20,
   │     kadenceDynamic.url: acf_meta|city_local_image (return: id), enable:true;
   │     kadenceConditional: AND [ acf_meta|city_local_image is_true ]     ← пустая картинка скрыта
   ├─ kadence/rowlayout  uid 128_e7d101-04  className="yk-city-local__notice"
   │     columns:2 (5% / 95%), bgColor:#e2edff, radius 16, padding 18/22 (T 16/20, M 14/16),
   │     verticalAlignment:top, tabletLayout/mobileLayout:"inherit"
   │  ├─ kadence/column 128_e7d101-05 → kadence/icon 128_e7d101-06 (fe_info, size 22, #246852)
   │  └─ kadence/column 128_e7d101-07 → kadence/advancedheading 128_e7d101-08 (p, 16/1.5, #1d211f) — текст уведомления
   ├─ kadence/advancedheading  uid 128_e7d101-09  (H2, 46/31/31, #1d211f, Onest 700) — fallback
   │     kadenceConditional: AND [ acf_meta|city_local_requirements is_empty ]
   ├─ kadence/dynamichtml  uid 128_e7d101-10  className="yk-city-local__html"
   │     field:"post|post_custom_field", metaField:"acf_meta|city_local_requirements"
   └─ kadence/rowlayout  uid 128_e7d101-11  (columns:1) — контейнер списков
         kadenceConditional: OR [ city_features, popular_areas, transport_features, local_examples → not_empty ]
      ├─ kadence/column 128_e7d101-12 (cond: city_features not_empty) → H3 128_e7d101-13 «Особенности города» + core/shortcode [yk_city_local_list field="city_features"]
      ├─ kadence/column 128_e7d101-14 (cond: popular_areas not_empty) → H3 128_e7d101-15 «Популярные районы» + шорткод
      ├─ kadence/column 128_e7d101-16 (cond: transport_features not_empty) → H3 128_e7d101-17 «Особенности транспорта» + шорткод
      └─ kadence/column 128_e7d101-18 (cond: local_examples not_empty) → H3 128_e7d101-19 «Местные примеры» + шорткод
```

Дефект старого Local (Row Layout без `columns`/`colLayout`, пустая вторая колонка, отсутствие `kbVersion`) устранён: одна колонка-панель во всю ширину контейнера 1240; у всех Row Layout заданы `columns`+`colLayout`, у Row Layout/Column — `kbVersion:2`.

---

## 3. Двухуровневый Conditional Display

| Уровень | Блок | Условие |
|---|---|---|
| 1 (переключатель) | внешний `kadence/rowlayout` `.yk-city-local` | `logic:"AND"`, `acf_meta\|section_local` · `is_true` |
| 2 («есть данные») | `kadence/column` `.yk-city-local__content` | `logic:"OR"`, 5 условий `not_empty`: `city_local_requirements`, `city_features`, `popular_areas`, `transport_features`, `local_examples` |
| 3 (частные) | `kadence/image` | `acf_meta\|city_local_image` · `is_true` (НЕ `not_empty` — запрет Skill соблюдён) |
| 3 | fallback H2 | `acf_meta\|city_local_requirements` · `is_empty` |
| 3 | контейнер списков | `logic:"OR"`, 4 поля `not_empty` |
| 3 | каждая пара H3+список | своя `kadence/column` с условием `not_empty` по своему полю |

Подтверждено на фронте (Москва): внешний блок и панель отрисованы; условные блоки ведут себя по матрице (§10).

---

## 4. Скрытие пустой секции (`:has()`)

`assets/css/city-local.css`:

```css
.yk-city-local:not(:has(.yk-city-local__content)) { display: none !important; }
```

- Сценарий «`section_local=1`, все 5 текстовых пустых, изображение есть» даёт в серверном HTML только оболочку внешнего Row Layout (1 773 Б) **без** `.yk-city-local__content` → правило скрывает её целиком, без панели и отступа.
- Проверка правила в браузере (Chrome, синтетические узлы в DOM страницы): пустой `.yk-city-local` → `display:none`; `.yk-city-local` с `.yk-city-local__content` → `display:block`.
- На реальной Москве секция видима, пустой оболочки нет.

---

## 5. `city_local_requirements` (WYSIWYG)

- Используется существующий `kadence/dynamichtml` (`field:"post|post_custom_field"`, `metaField:"acf_meta|city_local_requirements"`, `className:"yk-city-local__html"`); текст не переносился в Gutenberg и не переписывался.
- Москва (фронт): в `.yk-city-local__html` — **H2 ×1, H3 ×6, LI ×18** (совпадает с E7.0), fallback H2 **не выводится** (условие `is_empty` ложно).
- Второго H2 нет; `city_name_prepositional` и `post|post_content` не используются.

---

## 6. Четыре списка и PHP-рендерер

**Рендерер** — `inc/template-tags.php` (+68 строк, `if ( ! function_exists() )` как в проекте), шорткод `[yk_city_local_list field="..."]`:

- проверяет, что текущая запись — `yc_city` (`get_post()`, фолбэк `get_queried_object()`);
- принимает **только** 4 разрешённых имени (`city_features`, `popular_areas`, `transport_features`, `local_examples`);
- значение берёт через `yk_city_field()`, разбивает через существующую `yk_city_lines()` (LF/CRLF, пустые строки отбрасываются);
- выводит `<ul class="yk-city-local__list"><li>…</li></ul>`, каждый пункт — `esc_html()`;
- никакой геометрии/секционной разметки/JS/чужих записей; при пустом значении возвращает `''`.

**В Element**: `core/shortcode` внутри условной колонки (пара «H3 + шорткод»). Шорткоды в Element выполняет `do_shortcode` в цепочке `the_content` (как уже работающие `[yk_city_breadcrumbs]`, `[yk_city_calc]`).

---

## 7. Подключение `city_local_image` через Dynamic Image normalizer

- Проверен `inc/m51-dynamic-image-normalizer.php`: он **универсален** — нормализует любой `kadence/image` с `kadenceDynamic.url.enable` на `is_singular('yc_city')`, без привязки к имени поля. **Изменений не потребовалось** (обработка Hero не затронута).
- `kadence/image` в Local: `kadenceDynamic.url = { enable:true, field:"post|post_custom_field", para:"acf_meta|city_local_image" }`, поле возвращает attachment ID.
- Факт на фронте Москвы: `<img … src="…/uploads/2026/12/14.webp" width="960" height="960" class="kb-img wp-image-75" srcset="…14.webp 960w, …14-300x300.webp 300w, …14-150x150.webp 150w, …14-768x768.webp 768w">` — корректный URL (attachment 75), размеры, srcset, `alt=""` (вложение без alt). Плейсхолдера `ajax-loader.gif` нет.
- CSS Local: `.yk-city-local__img img { aspect-ratio: 3.4; object-fit: cover; object-position: center 60% }` (≤860 — 1.65), `.kb-img { mix-blend-mode: multiply }`, радиус 26 — атрибутом блока.

---

## 8. Пустое изображение (`city_local_image = ''`)

- Проверено изолированно (сценарий 9): при заполненном WYSIWYG и пустом изображении блок `kadence/image` полностью скрывается условием `is_true` (в HTML нет ни `yk-city-local__img`, ни `<img>`); остальная композиция (панель, уведомление, WYSIWYG) отображается корректно.
- Блокера нет: `not_empty` на Image-поле **не** применялся, PHP/JS-обходы не потребовались.

---

## 9. Уведомление

- Точный текст: «Условия сервиса и городские требования меняются. Перед подачей заявки откройте правила сервиса и базу знаний и сверьте условия на текущую дату.» — редактируется в Element 128 как обычный `kadence/advancedheading` (p, 16/1.5, `#1d211f`).
- Иконка — нативный `kadence/icon` (`fe_info`, size 22, `#246852`, без фона/рамки); сетка 5%/95%; фон `#e2edff`, радиус 16, padding 18/22 (T 16/20, M 14/16).
- **Особенность:** проектное правило `.yk-city-page .kb-row-layout-wrap { background: transparent }` (`astra-city-blocks.css:264`) гасило фон Row Layout → в `city-local.css` добавлено узкое правило в скоупе Local: `.yk-city-local .yk-city-local__notice { background-color: var(--yk-astra-blue, #e2edff); }`. После этого computed background уведомления — `rgb(226, 237, 255)`, radius 16.
- Уведомление находится внутри условной панели → при скрытой секции не выводится. ACF-поле для текста не создавалось.


---

## 10. Результаты 10 тестовых сценариев

Изолированный CLI-тест: `do_blocks()` по реальной разметке Local из Element 128 + `do_shortcode()` (эмуляция прохода `the_content`), контекст — запись 13, значения ACF подменялись в памяти через `acf/load_value` (БД не менялась).

| № | Сценарий | Серверный HTML | Итог |
|---|---|---|---|
| 1 | `section_local=0`, все поля заполнены | **0 Б** — секции нет | ✓ |
| 2 | `section_local=1`, 5 полей пусты, изображение есть | 1 773 Б: только оболочка `.yk-city-local` без `.yk-city-local__content`, без img/notice | ✓ (скрывается CSS `:has()`) |
| 3 | Только `city_local_requirements` (реальная Москва) | 22 546 Б: content ✓, image ✓, notice ✓, WYSIWYG ✓ (H2×1, H3×6, LI 18), fallback H2 — **нет**, списков 0 | ✓ |
| 4 | WYSIWYG пуст, только `city_features` | fallback H2 ✓, H3 «Особенности города» ✓, 1 список / 2 LI; прочих H3/списков нет | ✓ |
| 5 | Только `popular_areas` | fallback H2 ✓, H3 «Популярные районы» ✓, 1 список / 2 LI | ✓ |
| 6 | Только `transport_features` | fallback H2 ✓, H3 «Особенности транспорта» ✓, 1 список / 2 LI | ✓ |
| 7 | Только `local_examples` | fallback H2 ✓, H3 «Местные примеры» ✓, 1 список / 2 LI | ✓ |
| 8 | Все пять полей заполнены | 32 613 Б: WYSIWYG ✓ (fallback H2 нет), 4 H3 ✓, **4 списка / 8 LI** | ✓ |
| 9 | Текст есть, `city_local_image` пуст | 20 647 Б: content ✓, notice ✓, WYSIWYG ✓; **img/`<img>` — нет** | ✓ |
| 10 | Изображение есть, все текстовые пусты | 1 773 Б — как сценарий 2 (секция скрыта) | ✓ |

Пустых `<ul>`/заголовков от пустых списков не возникает ни в одном сценарии; пустой оболочки в видимом виде нет (правило `:has()`).

---

## 11. Адаптивность 1440 / 768 / 390 (Москва, фронт)

| Показатель | 1440×900 | 768×1024 | 390×844 |
|---|---|---|---|
| Горизонтальный overflow (`scrollWidth - innerWidth`) | **0** | **0** | **0** |
| Секция (w×h) | 1200 × 2279 | 680 × 2829 | 310 × 5088 |
| Панель `.kt-inside-inner-col` (панель на колонке) | radius **34**, padding **56**, `#fff`, рамка `1px #e3e4dc` | radius **34**, padding **38** | radius **24**, padding **24 / 19** |
| Иллюстрация: `img.complete` / `naturalWidth` / размер | true / 960 / 960×282 (пропорция 3.4) | true / 768 / 602×365 (1.65) | true / 390 / 270×164 (1.65) |
| Уведомление | фон `rgb(226,237,255)`, radius 16, высота 84, иконка ✓ | ✓ | ✓ |
| WYSIWYG | H2 ×1, H3 ×6, LI ×18 | то же | то же |
| Стык Audience → Local | **88** | **52** | **52** |
| Стык Local → FAQ | **88** | **52** | **52** |
| JS-ошибки страницы | 0 | 0 | 0 |

Скриншоты: `_screenshots_astra_m5_2_e7d_20261226/local_1440.png`, `local_768.png`, `local_390.png`, `local_notice_1440.png`.

---

## 12. Редактируемость

| Что проверено | Результат |
|---|---|
| Element 128 в Gutenberg (повторное открытие) | 296 блоков, **0 невалидных**; блоки `128_e7d101-*` — 19 шт.; структура собирается/переставляется мышью |
| Общая композиция | создана в Gutenberg через штатные Kadence-блоки (`wp.blocks.createBlock`), панель/отступы/радиусы/фон — атрибутами блоков (редактируются в панелях) |
| Общее уведомление | редактируется как `kadence/advancedheading` (текст) + `kadence/icon` |
| Расположение изображения | `kadence/image` внутри панели, порядок блоков меняется в редакторе |
| Списки | пары «H3 + core/shortcode» в отдельных условных колонках — структура управляется блоками (`core/shortcode` текст шорткода редактируем) |
| ACF записи 13 | 5 текстовых полей и `city_local_image` не изменялись; метаданных 20 городов — 304 строки (без изменений E7-D); `city_local_image` 75/80/81/74 сохранены |
| Сохранения Element 128 | 2 сохранения из Gutenberg + 2 записи `wp_update_post` (восстановление префикса) → ревизий 40 → **44**, `post_modified_gmt` = `2026-12-26 17:09:44` |

*Gutenberg-редактор Element 128 при сохранении пере-сериализует часть ранних блоков: опускает атрибуты, равные default (например, `inheritMaxWidth:false` в Steps, −501 Б). Функционально это no-op; префикс и суффикс восстановлены побайтово из резерва E7-D.*


---

## 13. Регрессии

| Проверка | Результат |
|---|---|
| Москва `/rabota-kurerom/moskva/` | HTTP **200**, 494 656 Б (E7-C: 465 856 — прирост за счёт новой разметки Local и ссылки CSS) |
| Казань `/rabota-kurerom/kazan/` | HTTP **200**, 217 312 Б (E7-C: 217 117; +195 — только `<link>` city-local.css), секций Local — 0 |
| Новосибирск `/rabota-kurerom/novosibirsk/` | HTTP **200**, 217 539 Б (E7-C: 217 344; +195), секций Local — 0 |
| Каталог `/rabota-kurerom/` | HTTP **200** |
| Hero, навигация, шапка/подвал | отрисованы; `[yk_city_breadcrumbs]`/`[yk_city_calc]` работают |
| E1–E6 (Hero, Calculator, Formats, How it works, Conditions, Steps, Audience, FAQ, Final CTA) | **не изменены** — префикс (104 267 Б) и суффикс (7 111 Б) побайтово равны резерву |
| Старая PHP-секция Local (19 городов) | без изменений: `local.php` sha `e3f5e054…`; `.yk-astra-city-local` — 0 у всех 20; `has_data = YES` только у Москвы |
| Overflow 1440/768/390 | 0 / 0 / 0 |
| Битые изображения | нет (`img.complete = true`, `naturalWidth` 960/768/390) |
| JS-ошибки (Playwright, 3 ширины) | 0 |
| PHP-логи | только штатные CLI-предупреждения (`php_imagick.dll`, `DB_HOST already defined`); веб-ошибок нет |
| Невалидные Gutenberg-блоки | 0 (296 блоков) |
| Element 128 — область применения | `[{"rule":"singular|yc_city","select":"ids","ids":[13]}]` (не менялась) |

---

## 14. Перечень изменённых файлов и объектов

| Объект | Изменение |
|---|---|
| `wp-content/themes/kadence-child/assets/css/city-local.css` | **новый файл** (3 905 Б, `sha256 b565826e94b676d90f1581bfa28c690530d0604577049825e5b2e96bc788ccf8`): `:has()`-скрытие пустой оболочки, типографика HTML из ACF (h2/h3/p/ul, маркеры), пропорции/`multiply` иллюстрации, стили списков, возврат фона уведомления |
| `inc/assets.php` | 11 836 → **12 689 Б** (`sha256 2da8646f… → 07ad46e830b5b6aaf225861bee7580a6eac3c67244eaf5a546b482992bab1091`): подключение `yk-city-local-css` на `is_singular('yc_city')` (по схеме `filemtime` + `ykv`) |
| `inc/template-tags.php` | 18 596 → **20 820 Б** (`sha256 095f3660… → 42430fe099ff281f702d722ed42627619e78e8c6ac5344bf297ccd7bb394debb`): шорткод-рендерер `[yk_city_local_list field="…"]` |
| `wp_posts` ID 128 | `post_content` 112 341 → **122 904 Б**, `post_modified_gmt` `2026-12-26 08:10:33` → **`2026-12-26 17:09:44`**; блоков 277 → **296**; ревизий 40 → **44** (2 сохранения в Gutenberg + 2 записи `wp_update_post` при восстановлении префикса); 9 мета-строк и условие `ids:[13]` — без изменений |
| **Не изменялись** | `inc/acf-schema.php` (`38d8b852…`), `inc/m51-dynamic-image-normalizer.php` (`175485e9…`), `assets/css/astra-city-blocks.css` (`77c2f669…`), `assets/css/astra-city.css`, `city-audience.css` (`6cfef120…`), `city-steps.css`, `template-parts/city/local.php` (`e3f5e054…`), `inc/sections.php`, `inc/astra-city.php`, маршрутизация, медиатека, метаданные 20 городов (304 строки: `section_local`, `city_local_image`, пять контентных полей и др.) |

---

## 15. Резервная копия E7-D

- Каталог: `C:\Users\user\Local Sites\ya-kurier\_backup_astra_m5_2_e7d_20261226_193140\` (14 файлов), вне webroot и Git; резервы E7-A/B/C не перезаписывались.
- ZIP: `_backup_astra_m5_2_e7d_20261226_193140.zip` — **121 899 Б**, `sha256 c9f025389b80f29282da8972434f624a8f34e1a883f9b99930592d3d73c6c562`.
- Проверка: каталог — **13 / 13 сумм OK**; ZIP распакован — 14 файлов, **13 / 13 OK**.
- Состав: `element-128.json` (полный объект до E7-D), `element-128.post_content.html` (112 341 Б), `element-128-local.html` (старая Local, 963 Б, `6dca16ba…`), `element-128-split.json` (префикс/суффикс base64 + sha), `yc-city-postmeta.json` (304 строки), копии `acf-schema.php`, `assets.php`, `template-tags.php`, `m51-dynamic-image-normalizer.php`, `astra-city.css`, `astra-city-blocks.css`, `files-manifest.json`, `RESTORE.md`, `SHA256SUMS.txt`.


---

## 16. Свежая выгрузка Element 128 и SHA-256

| Объект | Байт | SHA-256 |
|---|---:|---|
| Element 128 `post_content` (после E7-D) | **122 904** | `87d5e0b04390aa664a4aeb10fe543caf3a93a8606926ff8bf7bfe4c6a465694a` |
| Префикс (до Local) | 104 267 | `06421f8eda490e9d6a6dc6bddfcee6f77059fbe666bcd12d7f53e9b05d401e71` — = резерву E7-D |
| Суффикс (после Local) | 7 111 | `3fb2df6fe37df77694906fa47f390cfaac6a770a089d376ba1ece07ca6f44683` — = резерву E7-D |
| Новая секция Local (сырой фрагмент) | 11 526 | `12692549fa21c62ed4ac1532d768653ff8b259a01feae730ae900230340975ce` |
| Новая секция Local (parse → serialize) | 11 601 | `2e9608fcd35e570392e7e2f00698762818fdd83af1e17a947f31c8bcbb2412c6` |

Файлы выгрузки: `_tmp_e7d/element-128-after-e7d.html` (полный `post_content`), `_tmp_e7d/element-128-local-after-e7d.html` (секция). Метаданные Element 128 — 9 строк, условия `ids:[13]`, `post_status = publish`.

---

## 17. Скриншоты после E7-D (`_screenshots_astra_m5_2_e7d_20261226/`)

| Файл | Байт | SHA-256 |
|---|---:|---|
| `local_1440.png` | 456 925 | `37f704fe80c051cbaedc20ad3489a2972757a150bfeabb8f6f85f04f9055873b` |
| `local_768.png` | 301 100 | `06955fe46dc3f15a11fb907301d02fc26fc0a4ce4e1751afbeefd8ef60d92684` |
| `local_390.png` | 84 893 | `39dadfd273263ae5ca2dd24dd3da0981e5c04885a28c03f6c6f95f6103292c0f` |
| `local_notice_1440.png` | 4 242 | `390f0165e74a4f7b75b65002792dc4a772c9aa0ac7e1e59042ebade2233dddb6` |
| `editor_element128_local_selected.png` | 66 950 | `d2ea710f003095969d023c5006ffda380975aa85c1481e244b171835365b8355` |

---

## 18. Ограничения и отклонения

1. **Пере-сериализация Element 128 в Gutenberg.** При каждом сохранении редактор опускает атрибуты, равные default (например, `inheritMaxWidth:false` в секции Steps — −501 Б). Это no-op; после каждого сохранения префикс и суффикс восстанавливались побайтово из резерва E7-D (`wp_update_post`, `kses_remove_filters`). Учесть: следующее сохранение Element 128 через Gutenberg снова даст такую нормализацию (функционально безопасно).
2. **Шорткоды в Element.** `core/shortcode` рендерит `wpautop()`, а сами шорткоды выполняет `do_shortcode` в `the_content` — поэтому в CLI `do_blocks()` текст шорткода остаётся литералом. Сценарные тесты эмулировали проход `do_shortcode()`; на реальном фронте шорткоды работают (подтверждено уже работающими `[yk_city_breadcrumbs]`, `[yk_city_calc]`).
3. **Фон уведомления.** Проектное правило `.yk-city-page .kb-row-layout-wrap { background: transparent }` (`astra-city-blocks.css:264`) гасит фон Row Layout → в `city-local.css` добавлено узкое правило для `.yk-city-local__notice` (скоуп Local; `astra-city-blocks.css` не менялся). Проверено: `rgb(226,237,255)`.
4. **`city_local_image`.** `not_empty` на Image-поле не применялся (запрет Skill) — используется `is_true` (значение — attachment ID); проверено: пустое значение скрывает блок целиком, без `<img>` и пустой рамки, блокера нет.
5. **Изменения Element 128.** `post_modified_gmt` обновлён (4 записи: 2 сохранения из редактора + 2 восстановления префикса), ревизий 40 → 44 (существующие ревизии и автосохранения не удалялись и не восстанавливались). Gutenberg не предлагал восстановление старого контента (подтверждений не принималось).
6. **Адаптация.** `aspect-ratio` иллюстрации (3.4 / ≤860 — 1.65), `object-position` и `mix-blend-mode` не выражаются атрибутами `kadence/image` → реализованы в `city-local.css` в скоупе Local (как в старой `.yk-astra-city-local__img`).
7. **Данные.** Московские списки 8B не отображаются, т.к. все четыре textarea пусты у всех 20 городов (заполнение в E7-D не входило). `local_faq_*` и `city_data_verified` в композицию не включались.
8. **Пределы применения.** Element 128 по-прежнему только для Москвы (ID 13); 19 городов — прежний PHP-путь (`local.php` не менялся).
9. **Служебная сессия.** Для работы в Gutenberg создавалась временная админ-сессия (`WP_Session_Tokens`); после работы уничтожена, `usermeta session_tokens` — 4 (как до E7-D), cookie-файлы удалены.
10. **Значения ACF** не менялись: 20 городов — 304 мета-строки; `section_local = 1` ×20; `city_local_image` 75/80/81/74.

---

**E7-D завершён. E7-E не начинался. Применение Element 128 на другие города не расширялось.**

