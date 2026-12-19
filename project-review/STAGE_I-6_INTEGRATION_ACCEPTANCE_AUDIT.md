# STAGE I-6 — INTEGRATION ACCEPTANCE AUDIT (READ-ONLY)

**Дата:** 19.12.2026. **Режим:** строго READ-ONLY — PHP/CSS/JS/шаблоны/partials/ACF/БД/плагины/настройки/SEO не изменялись. Все проверки — чтение файлов, HTTP, SELECT через $wpdb, headless Chrome (dump-dom, CDP). Временные файлы и профили Chrome — в `%TEMP%` (вне проекта).

---

## 1. Методика

- **HTTP-проверки:** `curl.exe -sk` (5 городов + регрессия: главная, архив, 4 обычные страницы).
- **Структурный разбор HTML:** PowerShell/regex (H1, `<main>`, `.yk-scope`, порядок/состав секций, legacy-маркеры, пустые секции, дубли ID, якоря, SEO-теги, ресурсы).
- **Данные городов:** PHP CLI (php-8.5.12 + php.ini сайта), `get_posts` + `get_post_meta` — только чтение.
- **Калькулятор:** headless Chrome `--dump-dom` (live-страницы), инъекция тест-скрипта во временную копию HTML (клик по дропдауну → выбор «Казань»), CDP (`websockets` Python) с `Emulation.setDeviceMetricsOverride` для 390/768/1440 + сбор `Runtime.exceptionThrown`, `Runtime.consoleAPICalled`, `Network.loadingFailed`, HTTP ≥400.
- **Регрессия:** сравнение HTML с захватами этапа I-5 (`%TEMP%\yk_i5a_*_after.html`).

---

## 2. Проверяемая архитектура — PASS

| Звено | Факт |
|---|---|
| `single-yc_city.php` | `require … '/page-templates/page-city-sections.php';` (стр. 11) |
| `page-city-sections.php` | `$yk_city_post = get_post()`; guard `WP_Post` + `yc_city`; `get_header()` → `<div id="primary" class="site-main">` → `yk_city_breadcrumbs()` → `.yk-scope` → `yk_render_city_sections( $yk_city_post )` → `get_footer()` |
| `inc/sections.php` | подключён в `functions.php:37`; реестр 11 секций: `hero(1) → calculator(2) → formats(3) → how_work(4) → conditions(5) → steps(6) → content_zone(7) → audience(8) → local(9) → faq(10) → final_cta(11)`; `yk_render_city_sections()` проверяет тип записи и передаёт `$post` в `get_template_part(..., ['post' => $post])` |
| `template-parts/city/*` | все 11 partials на месте |

Проверено: `yk_render_city_sections()` получает именно объект города (ID совпадает с URL), порядок вывода в HTML совпадает с реестром.

---

## 3. Проверенные города

| Город | ID | Данные ACF | Секций | Local | Доход калькулятора (JS) |
|---|---|---|---|---|---|
| Москва | 13 | `city_local_requirements` (8A) + 9 toggles = 1 | **10** | есть | 173 440 ₽ |
| Казань | 19 | пусто (toggles отсутствуют → default ON) | **9** | нет | 146 752 ₽ |
| Санкт-Петербург | 14 | пусто | **9** | нет | 163 440 ₽ |
| Новосибирск | 17 | пусто | **9** | нет | 123 752 ₽ |
| Краснодар | 15 | пусто | **9** | нет | 130 440 ₽ |

**Ограничение данных:** ACF-поля заполнены только у Москвы; у остальных 19 городов — пусто (одинаковая конфигурация). Поэтому разные комбинации секций проверить нельзя — 3 доп. города дают разные ставки/регионы, но не разные наборы секций. `content_zone` скрыт у всех (`post_content` пуст). Сценарий «секция выключена ACF-toggle = 0» — **NOT TESTED** (таких данных нет; БД не изменялась).

---

## 4. HTML и структура — все пункты PASS

| # | Пункт | Москва | Казань | СПб | Новосибирск | Краснодар | Метод |
|---|---|---|---|---|---|---|---|
| 1 | HTTP 200 | 200 | 200 | 200 | 200 | 200 | curl |
| 2 | Ровно один H1 | 1 | 1 | 1 | 1 | 1 | regex |
| 3 | Нет вложенных `<main>` | 1 (Kadence `#inner-wrap`) | 1 | 1 | 1 | 1 | regex |
| 4 | Ровно одна `.yk-scope` | 1 | 1 | 1 | 1 | 1 | regex |
| 5 | Breadcrumbs вне `.yk-scope` | ✓ (`nav.yk-breadcrumbs` < scope) | ✓ | ✓ | ✓ | ✓ | индексы |
| 6 | Все секции внутри scope | вне scope — 0; внутри — 10/9/9/9/9 | ✓ | ✓ | ✓ | ✓ | индексы |
| 7 | Порядок = реестр | hero→calc→formats→how-work→conditions→steps→audience→[local]→faq→final | то же без local | то же | то же | то же | regex |
| 8 | Неактивные отсутствуют | `content_zone` нет; local есть | `content_zone`, `local` нет | нет local | нет local | нет local | regex |
| 9 | Нет legacy `.yc-*` | 0 | 0 | 0 | 0 | 0 | regex |
| 10 | Нет пустых секций | 0 пустых; текст min 149 зн. (hero), max 32 052 (calc) | 0 пустых | — | — | — | regex + strip tags |
| 11 | Нет дублей ID | дублей нет | нет | нет | нет | нет | group |
| 12 | Якоря имеют цели | `#calc`, `#steps`, `#conditions` — цели есть; `#main` — нет (skip-link Kadence, P2) | `#calc`, `#steps` — цели есть; `#main` — нет | то же | то же | то же | regex |

H1 (текст): «Работа курьером в Яндекс Еде — Москва / Казань / Санкт-Петербург / Новосибирск / Краснодар». После последней секции разметка корректно закрывается: `</section></div></div></main><!-- #inner-wrap --><footer id="colophon">`.

---

## 5. Калькулятор — PASS

| Проверка | Результат | Метод |
|---|---|---|
| Ровно один экземпляр | `id="calc-yandex-eda"` = **1** на Москве и Казани | regex |
| Корректный ID | `#calc-yandex-eda` присутствует, один | regex |
| Нет дублирования JS | inline-скрипт калькулятора — **1** (29 415 знаков, содержит `function setCity`, `initialCity`); `<script>` всего 10, внешних 3 | regex |
| JS работает | `--dump-dom` live: `#income` пересчитан из `215 000 ₽` → **173 440 ₽** (Москва), **146 752 ₽** (Казань) | headless Chrome |
| Переключение города | временная копия страницы (клик по `#dropdown-city-input` → опции `186` → клик «Казань»): `before 173 440 ₽ → after 146 752 ₽`, поле = «Казань» | headless Chrome, инъекция скрипта |
| JS-ошибки | CDP (9 прогонов, 390/768/1440): `exceptions=0`, `console_errors=0`; stderr Chrome — `CONSOLE`-строк 0 | CDP/Python |
| Города по умолчанию | `initialCity` = город страницы у всех 5 (`#income` соответствует ставке города) | dump-dom/CDP |

Замечание (P2): вместе с калькулятором по-прежнему подключается legacy-скрипт темы `calculator.js?ver=1.0.0` (`yk-calculator-js`, 2 557 Б) — он не используется новой разметкой (ошибок не даёт). Кандидат на чистку (ранее зафиксировано P2-5).

---

## 6. SEO и технические метаданные — PASS

| Проверка | Москва | Казань | СПб | Новосибирск | Краснодар |
|---|---|---|---|---|---|
| Один `<title>` в `<head>` | 1 | 1 | 1 | 1 | 1 |
| Title (формат) | «Работа курьером в Яндекс Еде — {город} — заработок от {ставка} ₽/час: зарплата, устройство, требования» | ✓ | ✓ | ✓ | ✓ |
| canonical | 1, `https://ya-kurier.local/rabota-kurerom/{slug}/` | ✓ | ✓ | ✓ | ✓ |
| meta description | 1 (152–157 зн.) | 1 | 1 | 1 | 1 |
| robots | 1, `index, follow, max-snippet:-1, max-video-preview:-1, max-image-preview:large` | ✓ | ✓ | ✓ | ✓ |
| og:title / twitter:card | 1 / 1 | 1 / 1 | 1 / 1 | 1 / 1 | 1 / 1 |
| JobPosting JSON-LD | **0** | 0 | 0 | 0 | 0 |
| `YOUR_AFFILIATE_LINK` | 0 | 0 | 0 | 0 | 0 |
| ld+json всего | 0 | 0 | 0 | 0 | 0 |
| Дубли SEO-тегов | нет | нет | нет | нет | нет |

- Второе вхождение строки `<title` в HTML — **SVG-иконка меню Kadence** `<title>Открыть меню</title>` (в `<head>` — ровно один `<title>`). Не дубль SEO.
- **Граф Rank Math:** на городских страницах JSON-LD (граф `Person/WebSite/Organization`) **не выводится** — так было и до отключения JobPosting (зафиксировано в I-1a/аудите), не регрессия. На главной и архиве граф сохранён: `ld+json=1`, содержит `#person`/`#website`.
- SEO-фильтры (`yk_city_wp_title`, `pre_get_document_title`) и настройки Rank Math не менялись.

---

## 7. CSS и JS — PASS

| Проверка | Результат | Метод |
|---|---|---|
| `main.css?ver=1.6.0.1797702949` | ✓ на всех 5 городах и всех регрессионных страницах | regex |
| style.css / conversion.css ver | `?ver=1.6.0.1797702949` (тема) | regex |
| JS-версии | `calculator.js?ver=1.0.0`, `main.js?ver=0.1.0`, `navigation.min.js?ver=1.6.0.2` — без изменений | regex |
| HTTP 200 всех ресурсов | 13/13 на Москве и Казани, non-200 = **0** | curl |
| 404 / failed requests | CDP: `failed_req=[]`, `bad_status=[]` во всех 9 прогонах | CDP |
| Новые PHP-ошибки | нет: `logs/php/error.log` — только известный `PHP Startup: php_imagick.dll` (CLI, 18:07:45 UTC) | log |
| Шрифты | внешних не загружается (`fonts.googleapis`/`gstatic`=0, `@font-face`=0); `--yk-font: "Golos Text", "Inter", …system` → fallback-стек (решение Q-CSS-9) | HTML/CSS |
| Изображения | `<img>` в HTML = **0** (hero — CSS-заглушка `.yk-media`, логотип — inline SVG); сетевых ошибок нет | regex/CDP |
| Горизонтальное переполнение | CDP `scrollWidth - clientWidth` = **0** на 390 (все 5 городов), 768 и 1440 (Москва, Казань) | CDP |


---

## 8. Регрессия других страниц — PASS

| Страница | HTTP | HTML vs I-5 | `.yk-scope` | legacy `yc-hero` | main.css ver |
|---|---|---|---|---|---|
| Главная `/` | 200 | **идентичен** | 0 | 0 | ✓ |
| Архив `/rabota-kurerom/` | 200 | **идентичен** | 0 | 0 | ✓ |
| `/zarplata/` | 200 | **идентичен** | 0 | 1 (legacy) | ✓ |
| `/dokumenty/` | 200 | **идентичен** | 0 | 1 | ✓ |
| `/transport/` | 200 | **идентичен** | 0 | 1 | ✓ |
| `/kak-ustroit-sya/` | 200 | **идентичен** | 0 | 1 | ✓ |

Новый шаблон и `.yk-scope` на эти страницы не влияют; их HTML побайтно совпадает с захватами I-5.

---

## 9. Выявленные замечания

### P0 — блокирует работу
**Нет.**

### P1 — серьёзная проблема
**Нет.**

### P2 — исправление желательно

| ID | Проблема | Факт / файл | Последствие | Рекомендация |
|---|---|---|---|---|
| P2-1 | Skip-link Kadence ведёт на `#main`, цели нет | в HTML всех 5 городов `href="#main"` без `id="main"`; унаследовано от темы (ранее INFO/P2-4 аудита) | ссылка «к содержанию» не перемещает фокус | решить на уровне Kadence/CA (не эта интеграция) |
| P2-2 | Legacy JS темы `calculator.js?ver=1.0.0` подключается, но не используется новым шаблоном | `<script id="yk-calculator-js-js">` на всех страницах (2 557 Б), ошибок не даёт | лишний запрос/150 КБ лишних? нет — 2.5 КБ | вывести из обихода в этапе чистки (ранее P2-5) |
| P2-3 | На городских страницах нет Schema JSON-LD (граф Rank Math не выводится; JobPosting отключён решением D-2) | `ld+json=0` на 5 городах; на главной/архиве граф есть | нет структурированных данных для гео-страниц | отдельный SEO-этап: корректная разметка (после проверки требований) |
| P2-4 | Стык палитр: шапка белая, полоса крошек `#F7FAFC`, `.yk-scope` `#FDF7EC`, футер `#F7FAFC` | визуально (I-4/I-6) | лёгкая неоднородность фона | настройка палитры Kadence (Customizer) |
| P2-5 | `city_intro` пуст у Москвы (и у всех) | hero без лида (только H1, чипы, CTA) | меньше текста в первом экране | контентный этап |

### INFO — наблюдения

- ACF-данные есть только у Москвы; у 19 городов все `section_*` отсутствуют → default ON, Local скрыт (has_data = false).
- `content_zone` скрыт у всех 20 городов (`post_content` пуст) — ожидаемо.
- Калькулятор: 186 городов, `#income` для Москвы 173 440 ₽, Казани 146 752 ₽, СПб 163 440 ₽, Новосибирска 123 752 ₽, Краснодара 130 440 ₽; переключение города работает (`setCity` через выбор опции, `field` = «Казань»).
- Шрифт Golos Text не подключён — используется fallback-стек (решение Q-CSS-9).
- На обычных страницах (`/zarplata/`, `/dokumenty/`, `/transport/`, `/kak-ustroit-sya/`) по-прежнему legacy-разметка `.yc-hero` — это не городской шаблон, интеграция их не касается.
- В HTML городских страниц `<title>` встречается 2 раза: SEO-title в `<head>` и SVG-title иконки меню — не дубль SEO.

---

## 10. NOT TESTED

- Секции с выключенным ACF-toggle (`section_* = 0`): нет городов с такими данными; БД не изменялась. Проверено только скрытие по `has_data` (`content_zone`, `local`).
- Автоматическое сравнение скриншотов «до/после» на этом этапе не выполнялось (скриншоты I-4 сохранены: `_screenshots_i4_20261219\`); вместо этого — измерение overflow через CDP.
- Поведение при заполненном `post_content` (content_zone) и при заполненных ACF-полях других городов — вне доступных данных.

---

## 11. Проверенные файлы

`single-yc_city.php`, `page-templates/page-city-sections.php`, `inc/sections.php`, `functions.php`, `inc/assets.php`, `inc/affiliate.php`, 11 partials `template-parts/city/*.php`, `assets/css/main.css`, `assets/css/conversion.css`, `style.css`, `assets/js/calculator.js`, `assets/js/main.js`, `plugins/kurier-calculator/kurier-calculator.php` (только чтение/HTML-вывод), `wp-includes/general-template.php:4221` (артефакт CLI), логи `logs/php/error.log`.

## 12. Подтверждение READ-ONLY

- Ни один файл проекта не изменялся; БД/ACF/настройки не трогались. Изменён/создан только этот отчёт.
- Временные артефакты (`%TEMP%\yk_i6_*`, профили Chrome) — вне проекта. Тестовый Chrome остановлен.

## 13. Итоговый вердикт

**PASS.** Техническая приёмка PHP-интеграции пройдена: цепочка `single-yc_city.php → page-city-sections.php → yk_render_city_sections() → template-parts/city/*` работает на 5 проверенных городах; структура HTML (1 H1, один `<main>`, одна `.yk-scope`, крошки вне scope, порядок секций, отсутствие legacy/пустых секций/дублей ID) корректна; калькулятор один, без JS-ошибок, с работающим переключением города; SEO-теги корректны, JobPosting отсутствует, граф Rank Math на главной/архиве сохранён; CSS/JS 200, overflow 0 на 390/768/1440; регрессия других страниц — без изменений. Блокирующих (P0) и серьёзных (P1) проблем нет; замечания P2/INFO носят рекомендательный характер.

