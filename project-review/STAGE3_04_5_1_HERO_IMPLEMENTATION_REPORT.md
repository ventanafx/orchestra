# STAGE3_04_5_1_HERO_IMPLEMENTATION_REPORT.md — реализация partial Hero

**Этап:** 3-04.5.1 — первый partial новой архитектуры (`template-parts/city/hero.php`).
**Дата:** 18.12.2026.
**Изменённый файл:** `wp-content/themes/kadence-child/template-parts/city/hero.php` (заглушка 217 Б → 5 630 Б).
**Созданный файл:** этот отчёт.
Реестр не подключался; `functions.php`, `inc/sections.php`, `inc/template-tags.php`, `inc/acf-schema.php`, `single-yc_city.php`, `page-templates/page-city.php`, CSS/JS, ACF-значения, БД и настройки WordPress **не изменялись**.

---

## 1. Изученные документы и файлы

| Объект | Что взято |
|---|---|
| `ARCHITECTURE_SPEC.md` (ред. 2.1) | §5 (структура темы), §6.1 (порядок), §6.2 п. 4 (hero: H1, лид, изображение, дата), §6.3 (матрица ответственности), §9 (Kadence/CTA), §10 (CSS) |
| `DESIGN_SYSTEM_SPEC.md` | §6.1 (разделы CSS), §7.1 (`.yk-btn`: `--primary/--dark/--outline/--link`, `--sm/--md/--lg`), §7.2 (`.yk-hero` структура), §7.15 (`.yk-chip`), §7.17 (`.yk-media` / `.yk-media__img`), §7.19 (матрица компонентов) |
| `STAGE3_04_4_2_ARCHITECTURE_DECISIONS_FINAL.md` | D-2 (якоря), D-3 (контракт partial), D-4 (имена API), D-5 (КИС — не hero) |
| `PROTOTYPE_IMPLEMENTATION_MAP.md` | §10 (таблица блоков), §11 (ограничения) |
| `MOSCOW_PAGE_DRAFT.md` (ред. 1.2) | §4 Блок 1 (стр. 94–122): надзаголовок, лид, чипы, кнопки, медиа, факты/статусы |
| `inc/sections.php` | реестр (11 секций), `yk_city_section_is_enabled()`, `has_data`-логика |
| `inc/template-tags.php` | `yk_city_get_h1()`, `yk_city_field()`, `yk_city_field_html()`, `yk_city_lines()` и др. |
| `inc/acf-schema.php` | `city_intro` (textarea), `city_hero_image` (image, `return_format=array`), `h1_title`, `city_name_prepositional`, `city_data_verified` |
| `template-parts/city/hero.php` | прежняя заглушка (PHPDoc + `ABSPATH`-guard) |
| `assets/css/main.css` | фактически есть: `:root`-токены, `.yk-scope`, `.yk-container`, `.yk-container--wide`, `.yk-section`, `.yk-grid`, `.yk-stack`, `.yk-visually-hidden` (компонентов/секций пока нет) |
| `design-preview/design-system-preview.html` | примеры: `<span class="yk-chip">…</span>` (стр. 516–519), `.yk-btn` (`--primary/--secondary/--outline/--link`, `--lg`) |
| `conversion.css` | не используется (legacy-классы `.yc-*` не переносились) |

---

## 2. Карта соответствия элементов Hero источникам

| Элемент Hero | Источник данных | Правило реализации |
|---|---|---|
| Контейнер секции | статика | `<section class="yk-hero yk-hero--city">` → `.yk-container` → `.yk-hero__grid` → `__body` + `__media` (DESIGN_SYSTEM_SPEC §7.2) |
| Надзаголовок | название города (`$city->post_title`) | «Партнёрский проект · {Город}»; `esc_html()`; при пустом названии — «Партнёрский проект» |
| **H1** | `yk_city_get_h1( $city )` (внутри — `h1_title` / `city_name_prepositional` / `post_title`) | **единственный** `<h1 class="yk-hero__title">`, `esc_html()`; `the_title()` не используется |
| Вводный текст (лид) | ACF `city_intro` через `yk_city_field( 'city_intro', $city->ID )` | выводится только при непустом значении; `nl2br( esc_html() )`; пусто → блок не выводится |
| Изображение | ACF `city_hero_image` (`return_format = array`) через `yk_city_field()` | `url` → `esc_url()`, `alt` → `esc_attr()` (пусто → название города), `width/height` — если числовые; иначе — заглушка `.yk-media.yk-media--hero` |
| Ссылка на калькулятор | состояние секции `calculator` | `yk_city_section_is_enabled( 'calculator', $city )` (через `function_exists`) → `<a href="#calc">` иначе ссылки нет |
| Ссылка на шаги | состояние секции `steps` | `yk_city_section_is_enabled( 'steps', $city )` (через `function_exists`) → `<a href="#steps">` иначе ссылки нет |
| Чипы | статика (черновик 1.2, блок 1) | 4 подписи из черновика; `<span class="yk-chip">`; `esc_html()` |
| Дата проверки (`city_data_verified`) | — | **не выводится** (N-19; C5 решений 3-04.4.2); `.yk-hero__meta` не используется |

---

## 3. Фактически использованные ACF-поля

| Поле | Тип (схема) | Использование в `hero.php` |
|---|---|---|
| `city_intro` | `textarea` | через `yk_city_field( 'city_intro', $city->ID )` — лид (если не пусто) |
| `city_hero_image` | `image` (`return_format=array`) | через `yk_city_field( 'city_hero_image', $city->ID )` — массив (`url`, `alt`, `width`, `height`); валидация и fallback |
| `h1_title`, `city_name_prepositional` | `text` | не читаются напрямую — используются внутри `yk_city_get_h1( $city )` |
| `city_data_verified` | `true_false` | не используется (дата не выводится, N-19) |

Прямых обращений к `get_field()`/ACF API в partial нет — только через helper'ы (контракт D-3). Явная передача ID города подтверждена логом stub-теста: вызовы `city_intro:13`, `city_hero_image:13`.

---

## 4. Контракт `$args['post']` (D-3)

В начале `hero.php`:
```php
if ( ! defined( 'ABSPATH' ) ) { exit; }

$city = ( isset( $args['post'] ) && ( $args['post'] instanceof WP_Post ) ) ? $args['post'] : null;
if ( ! $city || ! isset( $city->post_type ) || 'yc_city' !== $city->post_type ) {
    return;
}
```
- город берётся **только** из `$args['post']`;
- глобальный `$post`, `get_the_ID()`, `the_title()` не используются;
- при отсутствии `$args`/`post`, неверном типе объекта или `post_type !== 'yc_city'` — тихий `return` (без вывода и без предупреждений).

Проверено (stub): `no_args=0`, `post_missing=0`, `stdClass=0`, `page` (ID 8, `post_type=page`)=0 байт вывода.

---

## 5. H1 и якоря

### H1
```php
$hero_title = function_exists( 'yk_city_get_h1' ) ? yk_city_get_h1( $city ) : '';
$hero_title = is_string( $hero_title ) ? trim( $hero_title ) : '';
...
<?php if ( '' !== $hero_title ) : ?>
    <h1 class="yk-hero__title"><?php echo esc_html( $hero_title ); ?></h1>
<?php endif; ?>
```
- единственный `<h1>` в partial; `the_title()` не используется;
- если helper отсутствует/вернул пусто — H1 не выводится (без «пустого» тега);
- при реальном WordPress helper присутствует (`template-tags.php` подключён в `functions.php`).

### Якоря (D-2)
```php
$calc_enabled  = function_exists( 'yk_city_section_is_enabled' ) && yk_city_section_is_enabled( 'calculator', $city );
$steps_enabled = function_exists( 'yk_city_section_is_enabled' ) && yk_city_section_is_enabled( 'steps', $city );
```
- `.yk-hero__actions` выводится, только если доступна хотя бы одна цель;
- primary `Рассчитать доход` → `<a … href="#calc">` только при `$calc_enabled`;
- secondary `Как стать курьером` → `<a … href="#steps">` только при `$steps_enabled`;
- иных ссылок/альтернативных якорей нет;
- **важно:** `yk_city_section_is_enabled()` находится в `inc/sections.php`, который пока **не подключён** в `functions.php`. Пока реестр не подключён, `$calc_enabled`/`$steps_enabled` = `false` → якорные кнопки не выводятся (ожидаемое поведение по D-2: «функция отсутствует → ссылку не выводить»). Кнопки появятся после подключения `sections.php`.

---

## 6. Использованные CSS-классы и подтверждение

| Класс | Где подтверждён |
|---|---|
| `yk-hero`, `yk-hero--city` | `DESIGN_SYSTEM_SPEC.md` §7.2 (стр. 390–391: `.yk-hero > .yk-container > .yk-hero__grid`, вариант `--city`) |
| `yk-container` | `main.css` (стр. 230), `DESIGN_SYSTEM_SPEC.md` §6.1 |
| `yk-hero__grid`, `yk-hero__body`, `yk-hero__eyebrow`, `yk-hero__title`, `yk-hero__lead`, `yk-hero__chips`, `yk-hero__actions`, `yk-hero__media` | `DESIGN_SYSTEM_SPEC.md` §7.2 (стр. 390) |
| `yk-chip` | `DESIGN_SYSTEM_SPEC.md` §7.15 (стр. 458–460); `design-preview` (стр. 516–519: `<span class="yk-chip">`) |
| `yk-btn`, `yk-btn--primary`, `yk-btn--outline`, `yk-btn--lg` | `DESIGN_SYSTEM_SPEC.md` §7.1 (стр. 374–384: `--primary/--dark/--outline/--link`, размеры `--sm/--md/--lg`); `design-preview` (стр. 367–370) |
| `yk-media`, `yk-media--hero`, `yk-media__img` | `DESIGN_SYSTEM_SPEC.md` §7.17 (стр. 466–468) |

- новые классы не придумывались; CSS не изменялся;
- **компонентные/секционные стили ещё не перенесены в `main.css`** (там только TOKENS/BASE/LAYOUT) — перенос `.yk-hero*`, `.yk-btn*`, `.yk-chip`, `.yk-media*` — отдельные шаги (3-06/3-07). Сейчас разметка hero без оформления;
- `conversion.css` (legacy `.yc-hero*`, `.yk-trigger` и др.) не использовался.

---

## 7. Проведённые проверки и результаты

| № | Проверка | Результат |
|---|---|---|
| 1 | `php -l template-parts/city/hero.php` | **No syntax errors detected** |
| 2 | Контракт `$args['post']` (stub) | `no_args=0`, `post_missing=0`, `stdClass=0`, `page` (ID 8)=0 байт; корректный `WP_Post yc_city` — рендер |
| 3 | H1 (stub) | ровно 1 `<h1>`; «Работа курьером в Яндекс Еде — Москва» (stub-helper); fallback-логика — внутри helper'а |
| 4 | ACF (stub) | явный ID: `city_intro:13`, `city_hero_image:13`; пустой `city_intro` → `.yk-hero__lead` нет; `null`/строка/битый URL → заглушка, `<img>` нет |
| 5 | Якоря (stub) | `ok` → `#calc`+`#steps`; `calc_off` → только `#steps`; `steps_off` → только `#calc`; `both_off` → `.yk-hero__actions` нет |
| 6 | Экранирование (stub) | H1 `<b>H1</b> & "x"` → `&lt;b&gt;H1&lt;/b&gt; &amp; &quot;x&quot;`; лид с `<b>` и переносом → `&lt;b&gt;…&lt;/b&gt;` + `<br>`; `img`: `src="…?a=1&amp;b=2"`, `alt="Фото &quot;города&quot;"`; `javascript:`-URL отброшен `esc_url` → заглушка |
| 7 | Изображение (stub) | `image_ok` → `<img class="yk-media__img" src="…?a=1&amp;b=2" alt="Фото &quot;города&quot;" width="1200" height="750">`; `image_bad` (`javascript:…`) → заглушка; `image_weird` (строка) → заглушка |
| 8 | Без helper-функций (stub, `E_ALL`) | fatal/warnings нет; eyebrow, 4 чипа, заглушка; H1 нет, якорей нет |
| 9 | Статическая проверка подключения | `hero.php` нигде не подключается: единственные упоминания `template-parts/city` — в `inc/sections.php` (не подключён) |
| 10 | Неизменность прочих файлов | mtime: `inc/sections.php` 10:31, `template-tags.php` 0:52, `page-city.php` 17.12 23:39, `functions.php` 17.12 23:15 — без изменений; изменён только `hero.php` |

---

## 8. Проверки, которые не удалось провести (ограничение среды)

Во время этапа **локальный сайт недоступен**: сервисы Local (MySQL/nginx) не запущены — `curl https://ya-kurier.local/rabota-kurerom/moskva/` → `HTTP 000`, `wp-load.php` → «Ошибка установки соединения с базой данных». Не выполнены:

- HTTP 200 для Москвы и Казани;
- снятие/сравнение HTML «до/после»;
- проверки с реальными ACF-значениями и реальными `yk_city_get_h1()`/`yk_city_field()`/`esc_url()`;
- проверка логов PHP.

Вместо них — изолированные stub-тесты (п. 7). Косвенное подтверждение неизменности frontend: `hero.php` нигде не подключается, `sections.php` не подключён, шаблоны не менялись. После запуска Local рекомендуется повторить: HTTP 200 (Москва, Казань), сравнение HTML, рендер `hero.php` с реальными данными.


---

## 9. Точный список изменённых файлов

| Файл | Изменение |
|---|---|
| `wp-content/themes/kadence-child/template-parts/city/hero.php` | заглушка заменена на реализацию Hero (217 Б → 5 630 Б) |
| `Референс/STAGE3_04_5_1_HERO_IMPLEMENTATION_REPORT.md` | этот отчёт (новый файл) |

---

## 10. Подтверждение: реестр не подключён, рендер не изменён

- `functions.php` не изменялся: `require_once` для `inc/sections.php` отсутствует;
- `single-yc_city.php` не изменялся: по-прежнему `require page-templates/page-city.php` (legacy);
- `page-templates/page-city.php` не изменялся;
- `yk_render_city_sections()` нигде не вызывается; `get_template_part()` в теме не используется (кроме неподключённого `inc/sections.php`);
- CSS/JS, ACF-схема/значения, БД, настройки WordPress, плагины — не изменялись; другие partials не тронуты (остались заглушками).

---

## 11. Обнаруженные расхождения и вопросы, требующие отдельного решения

| ID | Расхождение / вопрос | Комментарий |
|---|---|---|
| V-1 | **Лид при пустом `city_intro`:** `ARCHITECTURE_SPEC.md` §6.2 п. 4 (стр. 201) — «лид = `city_intro` или дефолт»; задание этапа 3-04.5.1 — «пустое поле → не выводить пустой контейнер/заглушку/придуманный текст» | Реализовано по заданию: пуст → `.yk-hero__lead` не выводится. У Москвы и Казани `city_intro` пуст (проверено ранее) → лида сейчас не будет. Нужно решение: заполнить `city_intro` (шаг данных, ранее Q2) или согласовать дефолтный лид в шаблоне |
| V-2 | **H1 Москвы:** черновик — «Работа курьером в Яндекс Еде **в Москве**», фактически helper вернёт «…— Москва», т.к. `city_name_prepositional` пуст | Требуется заполнение ACF `city_name_prepositional` = «Москве» (шаг данных, отдельно). Код не менялся |
| V-3 | **Чип «Расчёт — за 4 недели (28 дней)»** (черновик, блок 1) против фактического калькулятора: подпись результата «ваш доход в месяц» + реферальная надбавка (C-02/7.2.6.1) | Взят текст черновика 1.2; при обновлении калькулятора/чипов согласовать формулировку отдельно |
| V-4 | **Имя модификатора secondary-кнопки:** `DESIGN_SYSTEM_SPEC` §7.1 — `--outline` (и `--dark/--link`), `design-preview` — `--secondary` | Использован `--outline` (по спецификации). При переносе CSS (3-06) класс нужно реализовать/учесть |
| V-5 | **`.yk-hero__meta`** указан в §7.2, но не определён по содержанию; дата проверки не выводится (N-19) | Класс не используется; при появлении утверждённой меты — добавить |
| V-6 | **Подпись медиа-заглушки** «Изображение города» — текст-плейсхолдер (в spec есть «подпись по центру», текста нет) | При переносе CSS/контента согласовать подпись или скрыть её |
| V-7 | **Зависимость якорей от подключения реестра:** `yk_city_section_is_enabled()` появится только после `require` `inc/sections.php` в `functions.php` | До подключения якорные кнопки не выводятся (D-2). Учесть на этапе подключения (3-04.5.x) |
| V-8 | **Стили hero не перенесены** в `main.css` (только токены/base/layout) | Разметка готова, визуально не оформлена до этапов 3-06/3-07 |

---

**Статус:** partial `hero.php` реализован; реестр не подключался; текущий рендер страницы не изменялся; другие partials не трогались. Проверки с БД/HTTP не выполнены из-за остановленных сервисов Local (см. §8).

