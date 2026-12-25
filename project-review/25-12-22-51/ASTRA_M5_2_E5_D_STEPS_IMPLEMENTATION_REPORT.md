# ASTRA M5.2 — ЭТАП E5-D. РЕАЛИЗАЦИЯ STEPS В ELEMENT 128 — ОТЧЁТ

- **Дата:** 25.12.2026 (резерв 21:32 → правка CSS/assets 21:36 → первая сборка секции 21:48 → правка цветов Dynamic HTML 22:01 → изолированный тест 22:0x → проверка редактора 22:1x; местное время)
- **Объект:** Kadence Element ID **128** (секция Steps), `assets/css/city-steps.css` (новый), `inc/assets.php`
- **Основание:** задание E5-D; `ASTRA_M5_2_CITY_COMPONENT_MAP_FINAL.md` §4.6; `ASTRA_M5_2_E5_0_STEPS_ARCHITECTURE_AUDIT.md`; отчёты E5-A / E5-B / E5-C; Skills `ya-kurier-kadence`, `kadence-block-composition`, `kadence-responsive`, `kadence-dynamic-acf`, `kadence-theme-system`, `ya-kurier-design-system`
- **Версии:** Kadence Blocks 3.9.5, Blocks Pro 2.9.5, ACF Free 6.8.13.1

---

## 1. Итоговый вердикт

**PASS.** Секция Steps в Element 128 переведена на нативную Kadence-композицию (тёмная панель FINAL §4.6): один общий шаблон, автоматическая нумерация 01–03 / 01–04 через Conditional Display, городские тексты из ACF, адаптивная сетка (4/3 карточки на 1440, 2+2 / 2+1 на 768, стек на 390), callout, неактивная CTA. E1–E4, Hero и остальные секции — побайтово без изменений. Element 128 по-прежнему применяется только к Москве (ID 13).

---

## 2. Структура новых Kadence-блоков

Секция занимает прежнее место в `post_content` (между E4 Conditions и Audience), якорь `#steps` — на внешнем Row Layout.

```
kadence/rowlayout  { uniqueID:128_e5d101-01, className:"yk-city-steps", anchor:"steps", columns:1, colLayout:"equal",
                     maxWidth:1240, inheritMaxWidth:false, bgColor:"#faf9f5", padding:0, margin:88/52/52 }
└── kadence/column { uniqueID:128_e5d101-02, background:"#1d211f", borderRadius:["34"×4],
                     padding 56 / tablet 38 / mobile 24-19-24-19 }                       ← тёмная панель
    ├── kadence/advancedheading (level:2, 128_e5d101-03)  «Как начать работать курьером» (46/31/31, #fff)
    ├── kadence/dynamichtml (128_e5d101-04)               acf_meta|city_steps_intro  (городское вступление)
    ├── kadence/advancedheading (htmlTag:p, 128_e5d101-05) общий лид (18/16/16, #ccd0cb) + условие is_empty
    ├── kadence/rowlayout { uniqueID:128_e5d101-10, className:"yk-city-steps-grid", columns:4, colLayout:"equal",
    │                        tabletLayout:"two-grid", gutter custom 24/24/16, row-gutter 24/24/20,
    │                        margin-top 32/32/24 }
    │   ├── kadence/column (128_e5d101-11)   шаг 01: «01» (38/30/30, #ffda31, 700)
    │   │                                    + level:3 «Оставьте заявку» (24/21/21, #fff)
    │   │                                    + p текст (16/16/16, #ccd0cb, 1.55)
    │   ├── kadence/column (128_e5d101-21)   шаг 02 (та же структура; 22/23/24)
    │   ├── kadence/column (128_e5d101-31)   городской шаг 03 + kadenceConditional not_empty(city_steps_extra_title):
    │   │                                    p «03» (…-32) + level:3 Dynamic ACF city_steps_extra_title (…-33)
    │   │                                    + kadence/dynamichtml (…-34) acf_meta|city_steps_extra_content
    │   └── kadence/column (128_e5d101-41)   последний шаг: «03» (…-42, is_empty) и «04» (…-43, not_empty)
    │                                        + level:3 «Слоты и первые доставки» (…-44)
    │                                        + kadence/dynamichtml (…-50) acf_meta|city_steps_last_text
    │                                        + p общий текст (…-45) + is_empty(city_steps_last_text)
    ├── kadence/rowlayout (…-60, columns:1, margin-top 28/28/24)
    │   └── kadence/column (…-61, background:"#2f332f", radius 20, padding 22/24, mobile 18/16)
    │       └── kadence/advancedheading p (…-62, 16/1.55, #e3e6e2) — callout
    └── core/group { className:"yk-city-steps-cta" }
        └── core/shortcode  [yk_cta_button text="Оставить заявку" size="large"]
```

Состав: **29 блоков** — `kadence/rowlayout` ×3, `kadence/column` ×6, `kadence/advancedheading` ×15, `kadence/dynamichtml` ×3, `core/group` ×1, `core/shortcode` ×1. Уникальные ID: `128_e5d101-01…62` (27 уникальных, префикс `128_`, не пересекаются с `d1a101/e1c002/e2a101/e3a101/e4a101/a65213`).

---

## 3. Состав трёх- и четырёхшагового сценариев

| Элемент | Обычный город (поля пустые) | Москва (поля заполнены) |
|---|---|---|
| H2 | «Как начать работать курьером» | «Как начать работать курьером» (общий, без города — решение §3.2 задания) |
| Вступление | общий лид из `steps.php` (advancedheading 05) | «Путь состоит из заявки… КИС «АРТ»…» (ACF, dynamichtml 04) |
| Шаг 01 | «Оставьте заявку» + текст | то же |
| Шаг 02 | «Оформление по правилам сервиса» + текст | то же |
| Шаг 03 | — (колонка `…-31` отсутствует в HTML) | «Москва: регистрация в КИС «АРТ»» + вводная строка + 6 пунктов |
| Последний шаг | номер **03**, «Слоты и первые доставки», общий текст | номер **04**, тот же заголовок, текст из ACF со ссылкой `#conditions` |
| Callout | общий | общий |
| CTA | `[yk_cta_button text="Оставить заявку" size="large"]` (неактивна, `yk_workle_url` пуст) | то же |

Тексты шагов 01/02, общего лида, общего текста последнего шага и callout перенесены из `steps.php` дословно.

---

## 4. Использование четырёх ACF-полей (E5-C, без изменений)

| Поле | Где используется в секции | Механизм |
|---|---|---|
| `city_steps_extra_title` | заголовок городского шага (H3) + условие показа колонки + условие номеров 03/04 | Advanced Text **Replacement** (`para: acf_meta\|city_steps_extra_title`), `shouldReplace:1`; `kadenceConditional` на колонке и на двух номерах |
| `city_steps_extra_content` | содержимое городского шага | `kadence/dynamichtml` (`metaField: acf_meta\|city_steps_extra_content`) |
| `city_steps_intro` | вступление под H2 | `kadence/dynamichtml` (`acf_meta\|city_steps_intro`) + `is_empty` на общем лиде |
| `city_steps_last_text` | текст последнего шага (Москва — со ссылкой) | `kadence/dynamichtml` (`acf_meta\|city_steps_last_text`) + `is_empty` на общем тексте |

Схема и значения E5-C в E5-D не менялись: `inc/acf-schema.php` — `sha256 e7b38d95…537758930`, 34 поля; значения Москвы — те же (§15). `city_name_prepositional` остался пустым (по решению задания).

Блокам `dynamichtml` заданы штатные атрибуты цвета/типографики (без них текст наследовал тёмный цвет страницы и был невидим на панели): `textColor:"#ccd0cb"`, `linkColor:"#ffda31"`, `linkHoverColor:"#fff1b8"`, `textTypography:[{size:["18","16","16"] (лид) / ["16","16","16"], sizeType:"px", lineHeight:["1.55","",""], lineType:"em"}]`.

---

## 5. Правила Conditional Display (проверено в E5-B, применено в E5-D)

| Блок | Поле | Сравнение | Смысл |
|---|---|---|---|
| `kadence/column` `128_e5d101-31` | `acf_meta\|city_steps_extra_title` | `not_empty` | вся колонка городского шага; при пустом поле отсутствует в HTML |
| `kadence/advancedheading` `…-42` («03») | `acf_meta\|city_steps_extra_title` | `is_empty` | номер последнего шага без городского шага |
| `kadence/advancedheading` `…-43` («04») | `acf_meta\|city_steps_extra_title` | `not_empty` | номер последнего шага при наличии городского шага |
| `kadence/advancedheading` `…-05` (общий лид) | `acf_meta\|city_steps_intro` | `is_empty` | общий лид, когда городского вступления нет |
| `kadence/advancedheading` `…-45` (общий текст последнего шага) | `acf_meta\|city_steps_last_text` | `is_empty` | общий текст, когда городского нет |

Итого 5 условий (`not_empty` ×2, `is_empty` ×3). Парные блоки `dynamichtml` (`…-04`, `…-34`, `…-50`) при пустом значении **не выводят ничего** (проверено в E5-B) — пустых оболочек нет. Кастомного PHP/JS для условий и нумерации нет.

---

## 6. Механика нумерации 03/04

В карточке последнего шага (`128_e5d101-41`) стоят два `kadence/advancedheading` (`htmlTag:"p"`, 38/30/30, `#ffda31`): `…-42` «03» (`is_empty`) и `…-43` «04» (`not_empty`). Скрытие серверное (`render_block`): в DOM остаётся ровно один номер.

- Москва: в HTML `…-43` = «04», блок `…-42` отсутствует.
- Трёхшаговый сценарий: `…-42` = «03», блок `…-43` отсутствует.
- Номера 01/02/03 городского шага — статичные подписи (01, 02, 03).

Итог: **обычный город 01 → 02 → 03**, **Москва 01 → 02 → 03 (КИС «АРТ») → 04**.


---

## 7. Реализация CSS-сетки

Файл `assets/css/city-steps.css` (2 807 Б, `sha256 447ff43f0c6afee8693ed255e8e794ce7a04ea52ee66274c30b5122b3a2d3bc0`). Всё в скоупе `.yk-city-steps`:

```css
@media (min-width: 1025px) {
    .yk-city-steps .yk-city-steps-grid > .kt-row-column-wrap {
        grid-template-columns: none;
        grid-auto-flow: column;
        grid-auto-columns: minmax(0, 1fr);
    }
}
```

Зачем: Kadence строит `grid-template-columns: repeat(4, minmax(0,1fr))` из **атрибута** `columns`, поэтому при скрытии городской колонки остаётся пустой 4-й трек (доказано в E5-B: 183 px на 1440). Правило формирует число колонок по фактически выведенным карточкам (3 → 3 равных, 4 → 4 равных) и действует только на desktop; tablet/mobile — нативная сетка Kadence (`tabletLayout:"two-grid"` и `mobileLayout` по умолчанию = `row`).

Проверено на реальном фронтенде (не только по аналогии с E5-B):

| Ширина | 4 шага (Москва) | 3 шага (тест 191) |
|---|---|---|
| 1440 | `254px 254px 254px 254px`, 1 ряд, `grid-auto-flow: column`, незанятое место **0** | `220px 220px 220px`, 1 ряд, **0** |
| 768 | `290px 290px`, 2 ряда (2+2), overflow 0 | `303px 303px`, 2 ряда (2+1), overflow 0 |
| 390 | `272px`, 4 ряда (стек), overflow 0 | `316px`, 3 ряда (стек), overflow 0 |

---

## 8. Подключение CSS

`inc/assets.php` (10 260 → **11 102 Б**, `sha256 f8f114e4… → afd677d1…`): внутри существующего блока `if ( is_singular( 'yc_city' ) )` добавлено подключение `yk-city-steps-css`:

```php
$yk_city_steps_css = get_stylesheet_directory() . '/assets/css/city-steps.css';
if ( file_exists( $yk_city_steps_css ) ) {
    $yk_city_steps_ver = (string) filemtime( $yk_city_steps_css );
    wp_enqueue_style( 'yk-city-steps-css',
        add_query_arg( 'ykv', $yk_city_steps_ver, get_stylesheet_directory_uri() . '/assets/css/city-steps.css' ),
        array( 'yk-astra-shell-css' ), $yk_city_steps_ver );
}
```

- Подключается на всех одиночных `yc_city` (не только Москва) — готово к будущему расширению шаблона; на остальных страницах не грузится. Проверено: на Москве `city-steps.css` в HTML присутствует, на главной — нет.
- Схема версионирования и зависимости — как у соседних файлов (`filemtime` + `ykv`).
- Селекторы ограничены `.yk-city-steps`, `.yk-city-steps-grid`, `.yk-city-steps-cta`; `.yk-city-page`, `.yk-astra-city`, `.yk-scope` не используются. Старые CSS (E1–E4, `astra-city.css`, `astra-city-blocks.css`, `conversion.css`) не изменялись. `php -l inc/assets.php` — без ошибок.

---

## 9. Оформление callout и CTA

**Callout** — отдельная `kadence/column` (`128_e5d101-61`) с фоном `#2f332f` (hex-приближение `rgba(255,255,255,.08)` из FINAL §4.6), радиус 20, padding 22/24 (mobile 18/16), текст 16/1.55 `#e3e6e2`. Замер: `rgb(47,51,47)`, radius 20, padding 22/24. Текст предупреждения — дословно: «Регистрация через партнёрскую программу не гарантирует трудоустройство: решение принимает сервис и партнёр.»

**CTA** — `core/shortcode` внутри `core/group.yk-city-steps-cta`; shortcode не менялся, `yk_workle_url` пуст. Фактический HTML: `<div class="yk-cta-wrap yk-cta-large"><span class="yk-cta-btn yk-cta-primary yk-cta-btn--disabled" aria-disabled="true">…</span><div class="yk-cta-note">…</div></div>` (`<a>`/`href` отсутствуют — 0).

Локальные стили неактивного состояния (только внутри `.yk-city-steps-cta`, `conversion.css` не тронут):

| Свойство | Значение (замер) |
|---|---|
| background | `rgba(255,255,255,0.08)` |
| color | `rgba(227,230,226,0.72)` |
| box-shadow / transform | `none` |
| cursor / pointer-events | `default` / `none` (hover-эффект отключён) |
| `.yk-cta-note` | `rgb(169,174,168)`, 14 px |
| радиус/паддинги | из `conversion.css` (8 px, 16/32, 18 px/700) |

Визуально кнопка стала приглушённой (не выглядит как активная жёлтая), hover-эффекта нет, пояснение читаемо на тёмной панели.


---

## 10. Результаты по разрешениям (Playwright, 1440×900 / 768×1024 / 390×844)

**Москва (4 шага)** — `measure-moscow.json`:

| Показатель | 1440 | 768 | 390 |
|---|---|---|---|
| Секция-панель | 1200 px, `#1d211f`, r34, p56 | 680 px, p38 | 310 px, p24/19 |
| Сетка | `254×4`, 1 ряд, flow column | `290×2`, 2 ряда (2+2) | `272×1`, 4 ряда |
| Незанятое место | 0 | 0 | 0 |
| H2 | 46 px, `#fff` | 31 px | 31 px |
| Номер шага | 38 px, `#ffda31`, 700 | 30 px | 30 px |
| H3 шага | 24 px, `#fff` | 21 px | 21 px |
| Текст шага | 16 px, `#ccd0cb`, lh 24.8 | 16 px | 16 px |
| Callout | `rgb(47,51,47)`, r20, p22/24 | p22/24 | p18/16 |
| CTA | `span` disabled, anchors 0 | то же | то же |
| Overflow X / JS-ошибки | 0 / 0 | 0 / 0 | 0 / 0 |
| Якорей `#steps` | 1 | 1 | 1 |

**Изолированный трёхшаговый тест (запись 191)** и **четырёхшаговый (192)** — `measure-test3.json` / `measure-test4.json`:

| Ширина | 3 шага | 4 шага |
|---|---|---|
| 1440 | `220×3`, 1 ряд, трейлинг 0, номера `01, 02, 03` | `159×4`, 1 ряд, трейлинг 0, номера `01, 02, 03, 04` |
| 768 | `303×2`, 2 ряда (2+1), overflow 0 | `303×2`, 2 ряда (2+2) |
| 390 | `316×1`, 3 ряда | `316×1`, 4 ряда |
| Колонка `…-31` | **отсутствует** | присутствует (6 пунктов) |
| Ссылка `#conditions` | нет (общий текст) | есть |

Временные записи созданы на тех же ACF-полях и том же макете секции (взятом из Element 128), с реальным `city-steps.css`; после теста удалены (§12).

---

## 11. Проверки редактируемости

Открывался **редактор Element 128** (Gutenberg, вход под администратором), без нажатия «Сохранить»:

| Проверка | Результат |
|---|---|
| Невалидные блоки | **0** (`.block-editor-warning` — 0) |
| Всего блоков в редакторе | **264** (совпадает с БД) |
| Секция в редакторе | `kadence/rowlayout`, `className: yk-city-steps`, `anchor: steps`; в canvas — `.yk-city-steps-grid` (`kt-has-4-columns`) и 4 карточки |
| Выбор блока | клик по H2 → выбран `kadence/advancedheading` (`uniqueID 128_e5d101-03`), инспектор предлагает 8 панелей настроек |
| Изменение текста | ввод в H2 работает («Как начать работать курьером **ТЕСТ**»), Ctrl+Z вернул исходный текст |
| Настройки Row Layout / колонок / отступов | доступны (блоки — обычные Kadence-блоки, инспектор открывается) |
| Карточки, callout, CTA | отдельные блоки (column/advancedheading/group/shortcode), выбираются и редактируются |
| ACF-поля Москвы | не трогались; остаются редактируемыми в записи города (проверено в E5-C) |
| Сохранение | **не выполнялось** — `post_content` Element 128 после сессии редактора не изменился (`sha256 dd4dec53…`, `post_modified_gmt 19:01:38`) |

**Нюанс редактора:** Conditional Display — серверный (`render_block`), поэтому в канвасе редактора одновременно видны и городская колонка, и оба номера (`03`/`04`). На фронтенде выводится ровно один вариант (проверено). Это ожидаемое поведение Pro-условий, не ошибка.

---

## 12. Тесты Москвы и изолированного трёхшагового сценария

**Москва `/rabota-kurerom/moskva/` — HTTP 200:**
- 4 шага в порядке 01 → 02 → 03 → 04; номера: `…-12`=01, `…-22`=02, `…-32`=03, `…-43`=04; блок `…-42` («03» без города) отсутствует;
- городской шаг: H3 «Москва: регистрация в КИС «АРТ»» (Dynamic ACF), вводная строка + **6 пунктов** (`<li>` = 6);
- вступление — московское из ACF (общий лид скрыт условием);
- последний шаг: текст из ACF, ссылка `href="#conditions"` (ведёт к секции E4, `id="conditions"` в HTML — 1);
- callout присутствует; CTA — неактивный `<span>` без `<a>`; `id="steps"` — 1; `<h1>` — 1; overflow 0; JS-ошибок 0.

**Изолированный тест** (временные `yc_city` 191 «E5D-TEST 3 шага» и 192 «E5D-TEST 4 шага», контент = секция из Element 128, CSS — реальный `city-steps.css`):
- 191 (поля пустые): колонка `…-31` **отсутствует в HTML**, номера 01/02/03, последняя карточка на месте 3-й, сетка без пустого трека (220 px ×3);
- 192 (значения Москвы): 4 шага, 01–04, 6 пунктов, ссылка `#conditions`;
- после проверки обе записи удалены (`wp_delete_post(..., true)`): остатков нет — `e5d-test-%` = 0, метаданных 191/192 = 0, ревизий = 0; `yc_city` = 20; каталог `/rabota-kurerom/` — 200, упоминаний `e5d-test` нет.


---

## 13. Неизменность E1–E4 и остальных секций

`post_content` Element 128 разделён на три части относительно новой секции Steps; **префикс и суффикс побайтово совпадают** с состоянием до E5-D:

| Часть | Байт | SHA-256 | Статус |
|---|---:|---|---|
| Префикс (Hero → E1 → E2 → E3 → E4) | 72 704 | `85ce405b9eff2d5d6c7b86fda8404be6b83ca3b6c926969f126e05839bafd30d` | **без изменений** |
| Секция Steps | 13 676 | `9e749c29938e2d9bda2ceac1560463350efe5f2230638c5f3d50b7b824e2d325` | заменена (было 6 289 Б / 32 блока → 29 блоков) |
| Суффикс (Audience → Local → FAQ → Final CTA) | 12 844 | `32813181b616d436fe4eb38bb83bf33d7aca89f311afeb75a01f56e7927ab4b6` | **без изменений** |

Итог по Element 128: 91 837 → **99 224 Б**, блоков 267 → **264**, `sha256 ddda4166… → dd4dec53…`.

Маркеры секций в живом контенте (все на месте): Hero H1 `128_d1a101-01`, E1 `128_e1c002-04` + `[yk_city_calc]`, E2 `128_e2a101-10`, E3 `128_e3a101-22` + сетка `128_e3a101-01`, E4 `128_e4a101-22` + аккордеон `128_e4a101-11`, Audience, Local `128_a65213-eb`, FAQ, Final CTA; `anchor:"conditions"` — 1, `anchor:"steps"` — 1.

Регрессии на живом фронте (Москва): E1/E2/E3/E4-разметка присутствует, аккордеон E4 — 5 панелей, FAQ `core/details` — 19, `id="conditions"` — 1, `id="steps"` — 1, ссылка Hero `href="#steps"` — 1, `id="conditions"` из шага 04 — 1, `<h1>` — 1, overflow 0, JS-ошибок 0. HTTP: Москва 200, Казань 200, Новосибирск 200, каталог 200, главная 200. Казань рендерит прежний PHP-партиал (`yk-astra-city-begin` — 3), `steps.php` не изменялся. `logs/php/error.log` — только прежние CLI-предупреждения (`php_imagick.dll`, «Module mysqli is already loaded»), новых ошибок нет.

---

## 14. Изменённые файлы и объекты

| Объект | Изменение |
|---|---|
| `wp_posts` ID 128 (`post_content`) | секция Steps заменена (2 сохранения: сборка 21:48, правка цветов `dynamichtml` 22:01); `post_modified_gmt 2026-12-25 19:01:38` |
| `assets/css/city-steps.css` | **новый файл** (2 807 Б, `sha256 447ff43f0c6afee8693ed255e8e794ce7a04ea52ee66274c30b5122b3a2d3bc0`) |
| `inc/assets.php` | +подключение `yk-city-steps-css` на `is_singular('yc_city')`; 10 260 → 11 102 Б; `sha256 f8f114e4… → afd677d1…`; `php -l` — без ошибок |
| `wp_postmeta` ID 128 | состав без изменений (9 строк); `_edit_lock` обновлён сессиями редактора; `_kad_element_show_conditionals` — `ids:[13]` без изменений |
| `wp_posts` — ревизии | +2 ревизии Element 128 (от двух сохранений); **автосохранение №182 удалено самим WordPress** (см. §18) |
| `inc/acf-schema.php`, значения ACF Москвы, `city_name_prepositional` | не изменялись |
| `template-parts/city/steps.php`, маршрутизация, E1–E4 CSS/блоки, `conversion.css` | не изменялись |
| Артефакты | `_backup_astra_m5_2_e5d_20261225_213239/` (+`.zip`), `_screenshots_astra_m5_2_e5d_20261225/`, `Референс/element-128-post-content-after-E5-D.html`, данный отчёт |

---

## 15. Резервная копия и SHA-256

Каталог: `C:\Users\user\Local Sites\ya-kurier\_backup_astra_m5_2_e5d_20261225_213239\` (вне webroot и Git); архив `.zip` — 95 759 Б, `sha256 8af1725668bdeac347c84fe2163956132fb55c86d98dd5ba654961324ae749d8`.

| Файл | Байт | SHA-256 |
|---|---:|---|
| `element-128.json` (полный объект до E5-D) | 225 175 | `78dcc948f90f33681664a80efec09c2599bf22644b54c63414e3afb4ce74b113` |
| `element-128.post_content.html` | 91 837 | `ddda41665ea9f13c8d1383a4ae3cd2862a01689fc2d5a9c3123d342ea62d9936` |
| `steps-old.html` | 6 289 | `475599baf128ec7765c260621251d9f9d4274634f18e2fe9b3890fb019955c64` |
| `element-128-split.json` | 114 430 | `7bdb0600718bcfba8f44c44f35cf104a7a16b4ea1f2edc41004ea830eed20387` |
| `acf-schema.php` | 33 297 | `e7b38d95669b5b3c88c89a47361be502d6c692e09a067f94e68b66b537758930` |
| `assets.php` (до E5-D) | 10 260 | `f8f114e42459fdc60b4e748a70cfdcab866a78d8d14b565e8b9f609fc6939ded` |
| `moscow-13-acf-values.json` | 2 823 | `4d96ee75d96536c0d11c6128979b3316261cb0ec5b01989f282c7242ee574853` |
| `moscow-13-postmeta.json` (89 строк) | 29 507 | `31c79ed052722635b18a43dc805b9917c406da794a4b02d332073ffd85034313` |
| `RESTORE.md` | 4 393 | `0867cc06d8a220c57878ee188ff7ee55603462b48008ea9c183fbc09ecb4cabc` |
| `SHA256SUMS.txt` | 766 | — |

Значения ACF Москвы до/после E5-D совпадают: `city_steps_extra_title` — 57 Б (`a26db3d4…`), `city_steps_extra_content` — 1 926 Б (`56b7ce0b…`), `city_steps_intro` — 300 Б (`88c2a398…`), `city_steps_last_text` — 255 Б (`376cd163…`), `city_name_prepositional` — пусто.


---

## 16. Скриншоты (1440 / 768 / 390, обе версии)

Каталог `_screenshots_astra_m5_2_e5d_20261225/` — **20 файлов** (Playwright 1.66.1, chromium, анонимный контекст):

| Файлы | Что на них |
|---|---|
| `moscow_{1440,768,390}_panel.png` | Москва: тёмная панель Steps целиком (4 шага, callout, CTA) |
| `moscow_{1440,768,390}_grid.png` | Москва: только сетка шагов |
| `test3_{1440,768,390}_panel.png` / `_grid.png` | изолированный трёхшаговый сценарий (общий лид, 3 карточки, общий текст последнего шага) |
| `test4_{1440,768,390}_panel.png` / `_grid.png` | изолированный четырёхшаговый сценарий (значения Москвы) |
| `editor_element128_steps_h2_selected.png` | редактор Element 128: выбран H2 секции Steps, инспектор Kadence |
| `editor_element128_steps_h2_edit_test.png` | редактор: тест ввода текста в H2 (до отмены) |

Временные записи 191/192 и объекты редактора на скриншотах `test3_*`/`test4_*` удалены после съёмки.

---

## 17. Свежая выгрузка Element 128

`Референс/element-128-post-content-after-E5-D.html` — **99 224 Б**, `sha256 dd4dec536ca38bc629ef5cae3c1da7ad544a06e04f28c95d0ed268e1cfb4f45e` (идентично `post_content` в БД, `post_modified_gmt 2026-12-25 19:01:38`, `publish`, 264 блока, 9 мета-строк, условие применения `[{"rule":"singular|yc_city","select":"ids","ids":[13]}]` — без изменений).

---

## 18. Ограничения, отклонения и наблюдения

1. **Автосохранение Element 128 №182** (`128-autosave-v1`, создано ранее вне E5-D) **удалено самим WordPress**: при проверке редактируемости редактор выполнил автосохранение, и `wp_create_post_autosave()` (ядро WP) удаляет автосохранение, если его содержимое совпадает с записью. Вручную не удалялось и не восстанавливалось; живой контент из него никогда не брался.
2. **`city_name_prepositional` не заполнялось** (решение §3.2): H2 — общий «Как начать работать курьером» для всех городов; Москва в H2 город не упоминает (в прежней московской реализации было «…в Москве»). Это следствие принятого решения; при необходимости возврата — отдельная задача (см. отчёт E5-C §5).
3. **В редакторе Gutenberg видны все варианты условий** (городская колонка и оба номера 03/04) — Conditional Display работает на сервере (`render_block`); на фронтенде выводится ровно один вариант. Не ошибка.
4. **CTA-иконки**: неактивная кнопка сохраняет эмодзи 🚀 и стрелку → из разметки shortcode (текст/механика не менялись); визуально кнопка приглушена, некликабельна (`pointer-events: none`), hover отключён. Убрать иконки — изменение shortcode (вне объёма E5-D).
5. **Планшет, 3 шага:** `tabletLayout:"two-grid"` даёт 2 + 1 (третья карточка одна во втором ряду, 303 px; незанятое место 327 px во втором ряду). Это штатное поведение 2-колоночной сетки; альтернатива `three-grid` не применялась (по заданию — не вмешиваться в нативную адаптивную сетку).
6. **Высота карточек разная** (Москва: шаг 03 существенно выше из-за 6 пунктов КИС «АРТ»; `verticalAlignment: "top"`). Выравнивание по высоте (`columnsInnerHeight`) не включалось — контент разной длины; при желании включается в UI.
7. **Правка цветов Dynamic HTML**: при первой сборке текст `dynamichtml` унаследовал тёмный цвет страницы и был невидим на панели; исправлено штатными атрибутами блока (`textColor`, `linkColor`, `linkHoverColor`, `textTypography`), без CSS. Ссылка в московском шаге — `#ffda31` (жёлтый акцент DS), hover `#fff1b8`.
8. **Сохранение из Gutenberg не выполнялось** (проверка редактируемости — без сохранения): редактор пересохраняет атрибуты всех блоков, что изменило бы байты остальных секций. Все изменения Element 128 внесены точечно (замена только секции Steps + правка трёх `dynamichtml`), префикс/суффикс — побайтово идентичны.
9. **Element 128 применяется только к Москве (ID 13)**; 19 городов остаются на PHP-партиале `steps.php` (не изменялся). Новый CSS `city-steps.css` грузится на всех одиночных `yc_city` (готовность к расширению), но на PHP-страницах других городов его селекторы ни на что не влияют.
10. **Фактчекинг текстов** (КИС «АРТ» и др.) остаётся отдельным этапом — формулировки перенесены без изменений.
11. **Посторонняя активность в БД (не от E5-D).** Во время этапа (21:57–22:39 местного) в базе появились не создававшиеся E5-D объекты: **черновик страницы ID 186** `dlya-eksperimentov` (44 838 Б, 6 ревизий: 187/188/189/193/195/197/198) и вложение ID 194 `hero` (родитель — 186). Ни один скрипт E5-D не создавал страниц и вложений (в E5-D создавались только `yc_city` 191/192, уже удалённые); вероятнее всего — параллельная работа в редакторе другой сессии. Объекты **не изменялись и не удалялись**; на фронтенд не влияют (черновик). Element 128 при этом не затронут: `sha256 dd4dec53…`, `post_modified_gmt 19:01:38`.

---

## 19. Заключение

**E5-D выполнен: PASS.** Секция Steps в Element 128 — единая нативная Kadence-композиция для всех городов: тёмная панель `#1d211f` (r34, p56/38/24), H2, вступление (общее / ACF), 4 колонки шагов с автоматической нумерацией 01–03 / 01–04 через Conditional Display, городской шаг и тексты из четырёх ACF-полей E5-C, callout `#2f332f`, неактивная CTA из существующего shortcode. Сетка перераспределяется (4→254 px, 3→220 px на 1440) новым файлом `assets/css/city-steps.css`, подключённым в `inc/assets.php` для одиночных `yc_city`. Остальные секции Element 128, ACF-схема и значения, маршрутизация и `steps.php` не изменялись; временные тестовые объекты удалены.

**E5-E (функциональная и визуальная проверка) не начат — требуется отдельное разрешение.**

