# ASTRA M5.2 — ЭТАП E4. CONDITIONS: МИГРАЦИЯ НА KADENCE + ACF — ОТЧЁТ

- **Дата:** 25.12.2026
- **Объект:** Kadence Element ID **128** (секция «Условия и требования»), `inc/acf-schema.php`, метаданные Москвы ID 13
- **Пилот:** Москва (`yc_city` ID 13, `/rabota-kurerom/moskva/`)
- **Основание:** `ASTRA_M5_2_CITY_COMPONENT_MAP_FINAL.md` §4.5; `ASTRA_M5_2_E3_E4_CURRENT_STATE_AUDIT.md`; Skills `ya-kurier-kadence`, `kadence-block-composition`, `kadence-responsive`, `kadence-dynamic-acf`, `kadence-theme-system`, `ya-kurier-design-system`

---

## 1. Итоговый вердикт

**PASS** — секция переведена на нативную Kadence-композицию, городские дополнения вынесены в 5 новых ACF-полей, пустые значения скрываются, E1–E3 и остальные секции не изменены.

---

## 2. Какие блоки изменены

| Объект | Изменение |
|---|---|
| **Element 128 — секция Conditions** | `core/group.yk-city-section.yk-city-conditions` (2 589→7 130 симв., 5 × `core/details`) заменена на `kadence/rowlayout` с anchor `conditions` (2 колонки 43/57 → аккордеон + callout, левая — H2, лид, иллюстрация) |
| **`inc/acf-schema.php`** | +5 полей (WYSIWYG) в существующую группу `group_yk_city_local` «Город: Локальная информация»; diff **+65 / −0** строк |
| **Метаданные Москвы (ID 13)** | записаны 4 значения + 4 ссылки на ключи полей; `city_conditions_schedule_extra` оставлено пустым |

`post_content` Element 128: 83 864 Б / `c8ad86552acab80b36daf7074df60cf4e2b2036e2925a1dc7d0c7e2b922ed4bd`
→ **91 837 Б** / **`ddda41665ea9f13c8d1383a4ae3cd2862a01689fc2d5a9c3123d342ea62d9936`**, `post_modified_gmt 2026-12-25 08:18:25`.
Блоков: 255 → **267**, невалидных **0**.

Структура секции (итог):

```
kadence/rowlayout { uniqueID:"128_e4a101-22", columns:2, colLayout:"equal", columnsUnlocked:true, anchor:"conditions",
    firstColumnWidth:43, secondColumnWidth:57, columnGutter:"custom" 48/28/16, rowGutter 48/28/16,
    tabletLayout:"inherit", mobileLayout:"row", maxWidth:1240, inheritMaxWidth:false, verticalAlignment:"top",
    bgColor:"#faf9f5", padding 0, margin 88/0/88/0 · tablet 52 · mobile 52 }
├── kadence/column (левая)  ── advancedheading H2 «Условия и требования» (46/31/31, ink, mb 24)
│                            ── advancedheading p — лид (18/16, #525752, lh 1.5)
│                            ── kadence/rowlayout { vsmobile:true, margin-top 24 } → column → kadence/image { id:67 }
└── kadence/column (правая, id:2)
    ├── kadence/accordion { uniqueID:"128_e4a101-11", paneCount:5, showIcon, iconStyle:"basic", iconSide:"right",
    │        startCollapsed:true, openPane:0, linkPaneCollapse:true, titleAlignment:"left",
    │        titleBorder: bottom ["#d9dbd3","solid","1"], titleStyles: 18px / 1.35em / ls −0.015 / Onest 700 / ink,
    │        background #faf9f5, hover #f2f1e9, active #faf9f5 + colorActive ink, padding 16/0/16/0,
    │        contentBgColor:"transparent", contentPadding 0/0/12/0 }
    │   └── kadence/pane × 5 { title, titleTag:"h3" }
    │         ├── core/list (общие пункты)
    │         ├── kadence/dynamichtml (acf_meta|city_conditions_*_extra)
    │         └── core/paragraph с ссылкой «Подробнее →»
    └── kadence/column (callout) { background:#f2f1e9, radius 20, padding 22/24, topMargin 24 }
          ├── advancedheading h4 «Перед стартом» (17 px)
          └── advancedheading p — текст (16 px, 1.55, #525752)
```

---

## 3. Добавленные ACF-поля

Группа: **`group_yk_city_local`** «Город: Локальная информация» (существующая, без создания новых групп), `location: post_type == yc_city`, `required: 0`, `tabs: all`, `toolbar: full`, `media_upload: 0`.

| Имя поля | Ключ | Тип | Назначение |
|---|---|---|---|
| `city_conditions_who_extra` | `field_yk_city_conditions_who_extra` | `wysiwyg` | Дополнительные пункты панели «Кто может» |
| `city_conditions_docs_extra` | `field_yk_city_conditions_docs_extra` | `wysiwyg` | Дополнительные пункты панели «Документы» |
| `city_conditions_schedule_extra` | `field_yk_city_conditions_schedule_extra` | `wysiwyg` | Городские особенности графика |
| `city_conditions_payments_extra` | `field_yk_city_conditions_payments_extra` | `wysiwyg` | Дополнительные условия выплат |
| `city_conditions_gear_extra` | `field_yk_city_conditions_gear_extra` | `wysiwyg` | Дополнительные требования к экипировке |

Проверка: `acf_get_fields('group_yk_city_local')` — 16 полей (11 прежних + 5 новых), конфликтов имён нет; новые поля видны в экране редактирования города (скриншот `editor_moscow_acf_conditions_fields.png`). ACF Pro-поля (Repeater/Flexible) не использовались. `php -l` — ошибок нет.

## 4. Перенесённые московские значения (ID 13)

| Поле | Значение (HTML) | Пунктов |
|---|---|---:|
| `city_conditions_who_extra` | `<ul><li>Возраст — с 18 лет (по официальной странице сервиса).</li></ul>` | 1 |
| `city_conditions_docs_extra` | `<ul><li>В Москве дополнительно понадобится регистрация в КИС «АРТ»: шаги и список документов — в разделе «Как начать».</li></ul>` | 1 |
| `city_conditions_schedule_extra` | *(пусто)* | 0 |
| `city_conditions_payments_extra` | `<ul><li>«Стабильный доход». Отдельная программа: выплаты раз в две недели (подробнее — в блоке о форматах сотрудничества).</li></ul>` | 1 |
| `city_conditions_gear_extra` | `<ul><li>Термосумка — требования к ней в Москве описаны в разделе «Особенности работы в Москве».</li><li>Требования к внешнему виду и транспорту в Москве — в том же разделе.</li></ul>` | 2 |

Формулировки взяты дословно из актуального Element 128 (совпадают с `conditions.php`). Пункт про форматы сотрудничества (R1, зависит от `content_zone`) **не переносился** — его нет в актуальном московском Element, `content_zone` недоступен. Ссылка на `#steps` не добавлялась: в исходной формулировке её нет (текст «…в разделе «Как начать».» — без ссылки).

Метаданные Москвы: 73 → **81** строк (4 значения + 4 `_field`reference). У 19 остальных городов строк с этими ключами — **0**.

---

## 5. Как реализовано скрытие пустых значений

- В каждой из 5 панелей после общего списка стоит **`kadence/dynamichtml`** с привязкой `field: post|post_custom_field`, `metaField: acf_meta|city_conditions_<панель>_extra`, источник — текущая запись (Element применяется к запросу города).
- По Skill `kadence-dynamic-acf` (§4, проверено ранее в M5.1 на `city_local_requirements`) **Dynamic HTML при пустом значении не выводит блок целиком** — ни пустого списка, ни заголовка, ни отступа.
- Проверено фактически: после очистки `city_conditions_payments_extra` панель «Выплаты» показала 6 пунктов, «Стабильный доход» исчез, пустых `<ul>` — 0; после восстановления — 7 пунктов.
- `post|post_content` не использовался (запрет из-за рекурсии `the_content`), `city_conditions_schedule_extra` пуст → в панели «График и совмещение» ничего не добавляется.
- PHP/JS-обходы не потребовались; технических блокеров нет.

## 6. Как устроены пять аккордеонов

- Нативный **`kadence/accordion`** (`paneCount: 5`, `iconStyle: "basic"`, `iconSide: "right"`, `showIcon: true`, **`startCollapsed: true`**, `openPane: 0`, `linkPaneCollapse: true`), внутри — 5 блоков **`kadence/pane`** с `titleTag: "h3"`.
- Заголовки (порядок сохранён): «Кто может», «Документы», «График и совмещение», «Выплаты», «Экипировка и что иметь».
- Все панели **свёрнуты по умолчанию** (проверено: `kt-accordion-panel-active` = 0 из 5 на всех ширинах).
- Содержимое каждой панели: `core/list` с общими пунктами (4 / 4 / 7 / 6 / 1 = **22 пункта**), `kadence/dynamichtml` (городские дополнения), `core/paragraph` со ссылкой «Подробнее →».
- Разделители: `titleBorder` → `border-bottom: 1px solid #d9dbd3` у заголовков; активная/наведённая панель не заливается тёмным — заданы `background #faf9f5`, hover `#f2f1e9`, active `#faf9f5` и `colorActive #1d211f` (иначе Kadence подставлял свою тёмную `--global-palette5`, что разрушало дизайн).
- Содержимое панели: `contentBgColor: transparent`, `contentPadding 0/0/12/0`.
- Редактируемость: заголовки панелей, пункты списков, ACF-дополнения и ссылки правятся в Gutenberg/Kadence и в записи города.

## 7. Ссылки «Подробнее →»

Добавлены в конец содержимого каждой панели как обычные редактируемые ссылки в `core/paragraph` (пермалинки взяты из WordPress, все отвечают **200**):

| Панель | URL |
|---|---|
| Кто может | `https://ya-kurier.local/kak-ustroit-sya/` |
| Документы | `https://ya-kurier.local/dokumenty/` |
| График и совмещение | `https://ya-kurier.local/kak-ustroit-sya/` |
| Выплаты | `https://ya-kurier.local/zarplata/` |
| Экипировка и что иметь | `https://ya-kurier.local/transport/` |

## 8. Статус иллюстрации

- `yk_astra_city_img(6)` → функция `yk_astra_home_img(6)` → изображение № 6 → **attachment 67 «6.webp»** (`uploads/2026/12/6.webp`, 600 × 600, метаданные есть). Совпадает с FINAL §4.5 (`id:67`).
- Использован нативный **`kadence/image`** (id 67, `url` задан, `sizeSlug: "large"`, `imgMaxWidth 320/280/260`), без PHP и без импорта новых файлов; заменяется в редакторе.
- На мобильном (390) иллюстрация скрыта: обёрнута в `kadence/rowlayout` c `vsmobile: true` (по FINAL §4.5). На 390 блок имеет нулевой размер (проверено), на 768 — 278 × 278.

---

## 9. Результаты проверок

### 9.1 Структура
- Element 128 содержит новую секцию E4: `kadence/rowlayout` (anchor `conditions`) → 2 колонки → аккордеон (5 pane) + callout. Нативные блоки: `rowlayout ×2`, `column ×4`, `accordion ×1`, `pane ×5`, `advancedheading ×6`, `image ×1`, `dynamichtml ×5`, `core/list ×5`, `core/list-item ×22`, `core/paragraph ×5`.
- Якорь `#conditions`: 1 в контенте и 1 на фронте.
- Все 5 панелей редактируемы; в каждом аккордеоне есть «Подробнее →» (5 шт.).
- Callout «Перед стартом» сохранён (фон `#f2f1e9`, radius 20, padding 22/24 — замер совпал).

### 9.2 Данные (Москва)
- Пять панелей: **5 / 5 / 7 / 7 / 3 = 27 пунктов** (22 общих из Element + 5 из ACF) — как до E4.
- Все пять городских дополнений отображаются; `city_conditions_schedule_extra` пуст → «График и совмещение» = 7 пунктов.
- Общие тексты в ACF не дублируются (в полях только городские дополнения).
- Остальные 19 городов: новых значений нет (0 строк), страницы отвечают 200 (проверены Казань, Новосибирск), рендер прежний — PHP-партиал (`yk-astra-city-conditions` = 1, Element-классов = 0).

### 9.3 Редактируемость (5 проверок)

| # | Проверка | Результат |
|---|---|---|
| 1 | Заголовок панели «Кто может» → «Кто может (тест E4)» | на фронте появился новый заголовок; возвращено ✓ |
| 2 | Общий пункт списка (первый в панели 1) + «(тест E4)» | на фронте текст изменился; возвращено ✓ |
| 3 | ACF-дополнение `who_extra` + «ТЕСТ E4» | на фронте появилось; возвращено ✓ |
| 4 | Очистка `city_conditions_payments_extra` | «Стабильный доход» исчез, панель 6 пунктов, пустых `<ul>` 0; восстановлено ✓ |
| 5 | Восстановление исходных значений | `post_content` вернулся к `sha256 ddda4166…`; ACF-значения восстановлены; счёт 5/5/7/7/3 ✓ |

### 9.4 Регрессии
- Москва — HTTP **200**; Казань — 200; Новосибирск — 200; 4 информационные страницы — 200.
- Горизонтальная прокрутка: 0 (1440/768/390); битых изображений: 0; ошибок JS: 0.
- Редактор: 267 блоков, невалидных **0** (после переоткрытия — 0).
- PHP-лог: только прежние CLI-предупреждения `php_imagick.dll`, новых ошибок нет.

### 9.5 Замеры геометрии

| Показатель | 1440 | 768 | 390 |
|---|---|---|---|
| Секция | 1200 @ 120, h 499.6 | 680 @ 44 | 310 @ 40 |
| Колонки | 492 / 660 (43/57), gap 48 | 278.4 / 373.6, gap 28 | 1 колонка, gap 16 |
| Аккордеон: кол-во панелей / открытых | 5 / 0 | 5 / 0 | 5 / 0 |
| Иллюстрация | 320 × 320 | 278 × 278 | скрыта |
| Callout | 660 × 123.7, `#f2f1e9`, r20, p22/24 | 373.6 × 173.3 | 310 × 198.1 |


---

## 10. Подтверждение неизменности E1, E2, E3 и остальных секций

Сравнение `post_content` до E4 (копия этапа) и после:

| Фрагмент | Результат |
|---|---|
| Hero + Calculator (E1) + Formats (E2) + How it works (E3) — 50 605 симв. | **IDENTICAL** ✓ |
| Steps → Audience → Local → FAQ → Final CTA — 14 242 симв. | **IDENTICAL** ✓ |
| Изменена только секция Conditions (7 132 → 15 409 симв.) | ✓ |

- В жёлтой панели E3 (`128_e3a101-*`) ничего не изменилось (входит в идентичный префикс).
- Корневой `core/group.yk-city-page` не тронут; порядок 9 секций сохранён.
- Условия применения Element: `[{"rule":"singular|yc_city","select":"ids","ids":[13]}]` — без изменений (на другие города Element не расширялся).
- Метаданные Element: 9 строк, hook `replace_single_content` / 10 — без изменений.
- Страница 137 — `draft`, 26 716 Б, 2026-12-23 22:08:58; Москва 13: `post_content` 0 Б, `post_modified_gmt` 2026-12-17 14:31:54 (кроме 8 новых строк метаданных), статус `publish`.
- `conditions.php`, `single-yc_city.php`, `page-city-sections.php`, `inc/sections.php`, `inc/m51-moscow-routing.php` — не изменялись (mtime прежние: 22.12, 19.12, 22.12, 18.12, 23.12).
- CSS/JS/глобальные настройки/Header/Footer/калькулятор — не изменялись.

## 11. Файлы, которые изменились

| Файл / объект | Изменение |
|---|---|
| `wp_posts` ID 128 (`post_content`) | заменена секция Conditions (через редактор Gutenberg, `POST /wp/v2/kadence_element/128` → 200) |
| `wp_postmeta` ID 13 | +4 значения и +4 `_field`-ссылки новых ACF-полей |
| `wp-content/themes/kadence-child/inc/acf-schema.php` | +5 описаний полей (diff +65/−0 строк; 20 828 → 25 356 симв., `sha256 f0060898861eb02066e4f10c541f288291c3d0750d43f0a2c443d68d7a6d1fda`) |
| `Референс/ASTRA_M5_2_E4_CONDITIONS_IMPLEMENTATION_REPORT.md` | данный отчёт |
| `Референс/element-128-post-content-after-E4.html` | свежая выгрузка `post_content` (91 837 Б, `sha256 ddda4166…`) |
| `_screenshots_astra_m5_2_e4_20261225/` | скриншоты и снимки редактора |
| `_backup_astra_m5_2_e4_20261225_104250/` | резервная копия |

## 12. Резервная копия

Каталог: `c:\Users\user\Local Sites\ya-kurier\_backup_astra_m5_2_e4_20261225_104250\` (вне webroot и Git).

| Файл | Содержимое | SHA256 |
|---|---|---|
| `element-128.json` | полный объект Element 128 до E4 | `d8055fb386d64d56c60b2168ab03f5127ace5ff1e494164b8bc831ba49cc6a3f` |
| `element-128.post_content.html` | `post_content` до E4 (83 864 Б) | `c8ad86552acab80b36daf7074df60cf4e2b2036e2925a1dc7d0c7e2b922ed4bd` |
| `acf-schema.php` | файл ACF-схемы до E4 | `5ca7dca2e922c929301ec18b5414b5c62ef6bcf7614dbc5cd1ecb00207ce2954` |
| `moscow-13-postmeta.json` | все 73 строки метаданных Москвы до E4 | `1c44956a5ceedd1ad0ba3d96b884e37d368937ebf4319d902d321d73189672be` |
| `conditions-before.html` | снимок секции Conditions до E4 | `e5ec0cf96703a28deb9b161037658dd2585a2a430470627c1840445c24260410` |
| `SHA256SUMS.txt` | контрольные суммы | — |

**Откат:** вернуть `acf-schema.php` из копии; вернуть `post_content` Element 128 из `element-128.post_content.html`; удалить 8 новых строк метаданных Москвы (или восстановить из `moscow-13-postmeta.json`); проверить `sha256` и HTTP 200.

## 13. Артефакты

- **Выгрузка `post_content` после E4:** `Референс/element-128-post-content-after-E4.html` — **91 837 Б**, **`sha256 ddda41665ea9f13c8d1383a4ae3cd2862a01689fc2d5a9c3123d342ea62d9936`**.
- Скриншоты `_screenshots_astra_m5_2_e4_20261225/`:
  - `after_conditions_1440.png` (свёрнутое состояние, 1440);
  - `after_conditions_1440_expanded.png` (раскрытая панель, 1440);
  - `after_conditions_768.png`; `after_conditions_390.png`;
  - `editor_element_conditions_structure.png` и `editor_element_conditions_canvas.png` — редактор Element 128 с выделенным аккордеоном (инспектор: «Открыта только одна панель», «Начать со свёрнутых панелей»);
  - `editor_moscow_acf_conditions_fields.png` — экран записи Москвы с новыми ACF-полями;
  - `editor_conditions_after.png` — состояние редактора сразу после замены.


## 14. Известные отклонения и ограничения

1. **Порядок городских дополнений.** Из-за модели «общие пункты + ACF-дополнение» дополнения выводятся **после** общего списка. В исходном московском Element «Возраст — с 18 лет…» стоял первым в «Кто может», а «Стабильный доход» — пятым в «Выплаты»; теперь они в конце соответствующих панелей. Тексты и количество (27) сохранены.
2. **Два списка в панели.** Общие пункты и дополнение — отдельные `<ul>` (второй приходит из Dynamic HTML), между ними возможен увеличенный на ~8 px интервал. Без изменения CSS не устраняется.
3. **Ссылки «Подробнее →» — абсолютные URL** (`https://ya-kurier.local/...`), т.к. вставлены в содержимое Gutenberg. При смене домена (в проекте есть следы миграции URL) их нужно обновить; в PHP-версии использовался `yk_astra_shell_page_url()`.
4. **Вес заголовков аккордеона — 700** (в FINAL указано 610 — такого значения в наборе Kadence нет).
5. **Тёмная заливка активной панели Kadence** перекрыта настройками блока (фон `#faf9f5`, hover `#f2f1e9`, active `#faf9f5` с ink-текстом) — без этого заголовок активной панели становился белым на тёмном.
6. **Ритм:** секция получила margin 88/52/52 (как E3); у legacy-соседей (Steps) остались свои отступы, поэтому до будущей нормализации ритм страницы смешанный.
7. **`city_conditions_schedule_extra`** зарегистрировано и пустое — «График и совмещение» пока без городских пунктов.
8. **Пункт R1** («Подробнее о форматах сотрудничества…») не добавлялся: `content_zone` недоступен.
9. **Уведомление в редакторе Москвы** «Существует более поздняя версия…» — от старого автосохранения (ID 57 от 22.12.2026), не от E4; восстанавливать его не нужно.
10. **ACF UI:** поля добавлены в существующую группу «Город: Локальная информация» (внизу списка), отдельная группа не создавалась.

---

## 15. Итог

**Статус E4: PASS.**

Секция «Условия и требования» переведена на нативную Kadence-композицию (Row Layout 43/57 → H2, лид, иллюстрация | аккордеон из 5 панелей + callout «Перед стартом»). Общие 22 пункта остались в Element 128, 5 московских дополнений вынесены в новые ACF-поля (`city_conditions_*_extra`) и выводятся через Dynamic HTML с автоматическим скрытием пустых значений. Ссылки «Подробнее →» восстановлены по 5 панелям, иллюстрация — attachment 67 (`6.webp`). E1, E2, E3, Hero и остальные секции — побайтово без изменений; 19 городов работают по-прежнему через PHP.

**Этап E5 не начинался, применение Element 128 на другие города не расширялось.** Ожидается проверка владельца.

