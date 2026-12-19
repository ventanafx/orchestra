# STAGE 3-04.5.10.3 — Отчёт о реализации секции FAQ

**Дата:** 19.12.2026. **Основание:** `STAGE3_04_5_10_1_FAQ_EDITORIAL_FINALIZATION.md` (P1/P2), `STAGE3_04_5_10_2_FAQ_IMPLEMENTATION_READINESS.md`, `STAGE3_04_5_10_2_1_FAQ_TECHNICAL_DECISIONS.md` (RD-1…RD-6).

---

## 1. Изменённые файлы и размеры до/после

| Файл | До | После | Изменение |
|---|---|---|---|
| `inc/template-tags.php` | 395 строк / 14 133 Б | **403 строки / 18 596 Б** | +8 строк, +4 463 Б; git numstat: **+14 / −6** |
| `template-parts/city/faq.php` | 12 строк / 216 Б (заглушка) | **116 строк / 4 458 Б** | +104 строки, +4 242 Б; git numstat: **+108 / −4** |

Другие файлы не изменялись (см. §9).

---

## 2. Точные изменения в каждом файле

### 2.1. `inc/template-tags.php` — только `yk_city_common_faq()`

- **Строки 278–292 (докблок функции):** устаревший комментарий («the set stays EMPTY on purpose», ссылки на C8/O-1) заменён на актуальный: состав утверждён (3-04.5.10.1 / P1 / P2), 7 вопросов Q1–Q7, московский Q8 намеренно не входит (RD-1), массив одинаков для всех 186 городов.
- **Строки 293–303 (тело функции):** `return array();` заменён на `return array( …7 пар… );`.
- Сигнатура `function yk_city_common_faq()` (строка 293) **не изменилась**.
- Соседние helper'ы не затронуты: `yk_city_local_faq()` теперь на строке 317, `yk_city_has_faq()` — на 399 (сдвиг на +8 строк из-за нового тела; код не менялся).
- Обоснование правки докблока: он входил в разрешённый объём (§3.5 документа технических решений: «заменить тело … обновить докблок»); оставлять комментарий «EMPTY on purpose» после наполнения было бы недостоверно.

### 2.2. `template-parts/city/faq.php` — заглушка заменена реализацией

Структура нового файла (116 строк):

| Строки | Содержимое |
|---|---|
| 1–36 | Шапка-докблок: назначение, источники/порядок, HTML-контракт (§7.9), RD-2/RD-3/RD-5, контракт D-3, статус «не подключено к фронтенду» |
| 38–46 | `defined( 'ABSPATH' ) || exit;`; guard по `$args['post']`: `WP_Post` + `post_type === 'yc_city'`, иначе `return` |
| 48–66 | Сбор Q1–Q7 из `yk_city_common_faq()` (через `function_exists`), фильтр: `q`/`a` — непустые строки (`trim`) |
| 68–74 | Q8: условие `isset( $city->post_name ) && 'moskva' === $city->post_name`; пара дословно из утверждённого документа |
| 76–90 | Локальные пары из `yk_city_local_faq( $city )` (через `function_exists`), тот же фильтр |
| 92–94 | `if ( empty( $items ) ) { return; }` — без HTML при отсутствии пар |
| 96 | `$heading = 'Частые вопросы';` |
| 98–115 | Разметка: `section.yk-section.yk-faq-section` → `.yk-container` → `.yk-section-head` (`h2.yk-section-head__title`) → `div.yk-faq` → `details.yk-faq__item` → `summary.yk-faq__q` (`<span>`) → `div.yk-faq__a > p`; вывод через `esc_html()` и `nl2br( esc_html() )` |

- Дедупликация не выполняется (RD-3); `section_faq` внутри partial не проверяется (RD-5); SVG/иконки/`id`/ссылки/CTA отсутствуют (RD-2 и контракт).

---

## 3. Реализация Q1–Q7 и Q8

- **Q1–Q7** внесены в `yk_city_common_faq()` дословно из §9 редакционного документа (проверено машинно: `common_matches_doc=yes`, `common_count=7`). Порядок: официальный сайт → смартфон → вес заказа → отчёты → бонус → страхование → заработок.
- **Q8** — в `faq.php` (строки 69–74), выводится только при `post_name === 'moskva'`:
  - вопрос: `С какого возраста можно стать курьером в Москве?`
  - ответ: `По официальной странице сервиса — с 18 лет.`
  - в `yk_city_common_faq()` Q8 не входит.
- Локальные пары — только через `yk_city_local_faq( $city )`; пустая половина пары отбрасывается helper'ом, дополнительный фильтр в partial страхует общий массив (и любые нестроковые/пустые значения).

## 4. HTML-контракт

Фактическая разметка (совпадает с §3.3 документа технических решений):

```html
<section class="yk-section yk-faq-section">
    <div class="yk-container">
        <div class="yk-section-head">
            <h2 class="yk-section-head__title">Частые вопросы</h2>
        </div>
        <div class="yk-faq">
            <details class="yk-faq__item">
                <summary class="yk-faq__q"><span>Текст вопроса</span></summary>
                <div class="yk-faq__a"><p>Текст ответа</p></div>
            </details>
        </div>
    </div>
</section>
```

Проверено в реальном рендере: `<h2>` — 1; `<h1>` — 0; `<h3>` — 0; `<svg>` — 0; `href` — 0; ` id="` — 0; `<summary class="yk-faq__q"><span>` — по числу элементов; у ответа — `nl2br( esc_html() )`.

---

## 5. Результаты тестов

### 5.1. `php -l`

- `inc/template-tags.php` — No syntax errors detected.
- `template-parts/city/faq.php` — No syntax errors detected.

### 5.2. Изолированные stub-тесты (без WordPress) — **27 PASS / 0 FAIL**

| Блок | Проверки |
|---|---|
| Документ | `doc qa=16` — из редакционного документа извлечены 16 строк вопрос/ответ (8 пар), из них взяты Q8-вопрос и Q8-ответ для сверки |
| Контракт (C1–C5) | нет `$args`; пустой массив; `post` — строка; `stdClass`; `WP_Post` с `post_type='page'` → пустой вывод |
| Пустые источники (E1–E2) | Казань: общие/local пусты → `''`; Москва: общие/local пусты → 1 элемент (только Q8 — по RD-1) |
| Общие, Казань (K1–K9) | 2 `<details>`; вопросы/ответы совпадают; 1 `<h2>`; нет `<svg>`; нет `href`/`id=`/`<h1>`/`<h3>`; структура `section`→`container`→`section-head`→`yk-faq`; разметка `summary>span` и `yk-faq__a>p` |
| Москва: общие + Q8 (M1–M3) | 3 `<details>`; порядок `[CQ1, CQ2, Q8]`; ответы `[CA1, CA2, Q8]` |
| Локальные пары (L1–L2) | пара с пустым ответом пропущена; выводится только полная |
| Порядок C → Q8 → L (O1) | Москва: `[CQ1, Q8, LQ1]` |
| Фильтр общего массива (P1) | элемент с пустым `a` пропущен |
| Экранирование (X1–X2) | `<script>…</script>` → `&lt;script&gt;…`; `A & B\nC` → `A &amp; B<br />…C` |
| Пустая локальная пара (Z1) | `q=''`, `a=''` → пропущена |

> Примечание: первый прогон дал 26/27 из-за ошибочного ожидания в самом тесте (`E2`: для Москвы ожидалась пустая строка). По контракту RD-1 Q8 в `faq.php` добавляется всегда для `moskva`, поэтому при пустых общих/локальных выводится один элемент (Q8). Ожидание исправлено, прогон — 27/27.

### 5.3. Реальный рендер WordPress (read-only, `wp-load.php` + runtime `php.ini` Local)

Фактический вывод:

```
doc_pairs=7 doc_qa=16
common_count=7
common_matches_doc=yes
has_faq_true=20 of 20
moskva: details=8 h2=1 h1=0 h3=0 svg=0 href=0 idattr=0 spans=8 qmatch=yes amatch=yes
  section=yes container=yes head=yes faqdiv=yes summary_span=8
kazan: details=7 h2=1 h1=0 h3=0 svg=0 href=0 idattr=0 spans=7 qmatch=yes amatch=yes
  section=yes container=yes head=yes faqdiv=yes summary_span=7
```

- `yk_city_common_faq()` — ровно 7 пар, дословно совпадают с §9 документа (`common_matches_doc=yes`);
- Москва (ID 13): 8 `<details>` (7 общих + Q8), тексты вопросов и ответов совпадают с документом (включая Q8);
- Казань (ID 19): 7 `<details>`, Q8 отсутствует, тексты совпадают;
- структура и атрибуты соответствуют контракту; PHP warnings/notices от кода темы в выводе нет (единственная строка — штатное предупреждение окружения Local о `php_imagick.dll` при старте CLI-PHP).

---

## 6. Проверка `yk_city_has_faq()` для 20 городов

- `has_faq_true=20 of 20` — после наполнения `yk_city_common_faq()` функция возвращает `true` для всех 20 городов (ID 13–32), локальные пары при этом пусты.
- Соответствие контракту `yk_city_has_faq()` сохранено: строка проверки не менялась, `! empty( common )` срабатывает для любого `$post`.

## 7. Ограничения тестирования и что пока не проверено

1. **Реестр не подключён** (`functions.php` без `inc/sections.php`; `single-yc_city.php` → legacy `page-city.php`) — HTTP-страницы не проверялись: `faq.php` вызывался напрямую через `get_template_part()` в CLI-скрипте (read-only). Значит, не проверено «в бою»: вывод секции в составе страницы, работа `section_faq` через `yk_city_section_is_enabled()`, порядок секций, влияние на HTTP-вывод 20 страниц — это интеграционный этап (RD-6).
2. **Локальные FAQ пусты в БД** (0 пар у всех 20 городов) — сценарии «локальные заполнены / частично заполнены» проверены только stub-тестами (подмена `yk_city_local_faq()`); на реальных данных не проверялись.
3. **Рендер выполнялся в CLI** (`wp-load.php`), не HTTP-запросом; полный цикл шаблона (header/footer, стили) не проверялся.
4. **CSS отсутствует** (`.yk-faq*`, `.yk-section-head` не перенесены) — визуальное оформление не проверялось; вёрстка без стилей (нативный `<details>`).
5. **Legacy-FAQ** (`page-city.php:172…`) продолжает отображаться на городских страницах — до интеграционного этапа (RD-6).
6. Дубли «общий ↔ локальный» не тестировались как «отфильтрованные» — по RD-3 они не фильтруются (проверено, что при дублях выводятся оба элемента — ожидаемое поведение).

---

## 8. Подтверждение соблюдения RD-1…RD-6

| ID | Решение | Как выполнено |
|---|---|---|
| **RD-1** | Q8 — в `faq.php`, только при `post_name === 'moskva'`; `yk_city_common_faq()` — только Q1–Q7 | `faq.php:69–74` (условие и пара дословно); `template-tags.php:294–302` (7 пар, Q8 отсутствует). Реальный рендер: Москва 8 / Казань 7, `common_matches_doc=yes` |
| **RD-2** | Маркер — CSS-псевдоэлемент; SVG не добавлять | В partial нет `<svg>` (`svg=0`), нет иконок; маркер не в разметке |
| **RD-3** | Без автоматической дедупликации; локальные пары — по правилам `yk_city_local_faq()` | Кода дедупликации нет; локальные пары берутся только из helper'а (`faq.php:76–90`) |
| **RD-4** | `<span>` внутри `<summary>` | `<summary class="yk-faq__q"><span>…</span></summary>` (`faq.php:108`), `summary_span` = числу `<details>` |
| **RD-5** | `faq.php` не проверяет `section_faq` | В partial нет обращения к `section_faq`/`yk_city_section_is_enabled()` |
| **RD-6** | Интеграция (реестр, `single-yc_city.php`, legacy-FAQ) — отдельно, сейчас не менять | `functions.php`, `single-yc_city.php`, `page-city.php` не изменялись; `inc/sections.php` не подключался |

---

## 9. Подтверждение отсутствия изменений за пределами двух файлов

- **Изменены только:** `inc/template-tags.php` и `template-parts/city/faq.php` (newest mtime в теме: `faq.php` 01:55:44, `inc/template-tags.php` 01:55:18; предыдущий — `local.php` 00:11:07).
- **Не изменялись:** `functions.php` (подключения те же, `inc/sections.php` не подключён), `inc/sections.php`, `inc/acf-schema.php`, `inc/affiliate.php`, `inc/assets.php`, `inc/post-types.php`, все другие partials (`local.php`, `audience.php`, `conditions.php`, `steps.php`, `content-zone.php`, `calculator.php`, `formats.php`, `hero.php`, `how-work.php`, `final-cta.php`), `single-yc_city.php`, `page-templates/page-city.php`, `assets/css/*`, `assets/js/*`, `style.css`.
- **ACF, БД, настройки WordPress не изменялись** — запись не выполнялась; использовались только read-only проверки через `wp-load.php`.
- **Временные файлы** (`%TEMP%`: резервные копии двух файлов, stub-скрипт, wp-load-скрипт) удалены.

---

## Итог

Секция FAQ реализована в разрешённом объёме: 7 общих пар в `yk_city_common_faq()`, partial `template-parts/city/faq.php` по контракту; Q8 — только Москва; порядок Q1–Q7 → Q8 → локальные; без дедупликации и без проверки `section_faq` (RD-3, RD-5). Тесты: `php -l` — чисто; stub — 27/27; реальный рендер — Москва 8 / Казань 7 `<details>`, `has_faq` = 20/20. Реестр не подключался; интеграция и CSS — отдельные этапы (RD-6).

Работа остановлена. Интеграция не начата.


