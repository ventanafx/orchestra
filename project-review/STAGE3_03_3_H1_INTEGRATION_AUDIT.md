# STAGE3_03_3_H1_INTEGRATION_AUDIT.md — аудит текущего вывода H1 на страницах городов

**ЭТАП 3-03.3. Редакция 1.0. Дата: 17.12.2026.**

**Объект:** фактический вывод H1 на городской странице (`/rabota-kurerom/moskva/`, контрольный город — `/rabota-kurerom/kazan/`).

**Режим:** только исследование (чтение файлов, `wp-load`/`WP_Query`, HTTP `curl`, grep). Никакие файлы, БД, ACF-значения и настройки не изменялись. Создан только этот документ.

**Обозначения:** **[Ф]** — подтверждено фактической проверкой; **[Р]** — рекомендация.

---

## 1. Фактическая цепочка формирования страницы города

1. Запрос `/rabota-kurerom/moskva/` → WP находит запись `yc_city` (ID 13) [Ф].
2. Иерархия шаблонов: WP выбирает **`single-yc_city.php`** дочерней темы. Подтверждено: `get_single_template()` в контексте запроса к `yc_city` (ID 13) возвращает `…/themes/kadence-child/single-yc_city.php`; `is_singular('yc_city')` → `yes`; фильтров `single_template` и `template_include` нет (`none`) [Ф].
3. `single-yc_city.php` (11 строк, 252 Б):
   - строки 9–11: `if ( ! defined( 'ABSPATH' ) ) exit;` → `require get_stylesheet_directory() . '/page-templates/page-city.php';`
4. `page-templates/page-city.php` (252 строки, 16 633 Б) — фактический рендер:
   - стр. 9 — `get_header();`
   - стр. 11–12 — `<main class="site-main" id="primary">`, `<article class="post-<?php the_ID(); ?> yc-city-page" …>`
   - стр. 15–17 — `yk_city_breadcrumbs()` (если функция существует)
   - стр. 20–28 — `<header class="entry-header">` → `<h1 …>` → подзаголовок из post meta `yk_city_subtitle`
   - стр. 30–247 — `<div class="entry-content">`: секции hero (`h2`, стр. 34–36), калькулятор (`h2`, 67–72), тарифы (75–99), требования (102–144), шаги (147–171), FAQ (173–211), перелинковка (214–226), финальный CTA (229–238), `the_content()` (241), `wp_link_pages()` (242–245)
   - стр. 252 — `get_footer();`
5. `template-parts/city/*` **не участвуют**: вызовов `get_template_part()` в дочерней теме нет (0 вхождений) [Ф]; `inc/sections.php` не подключён.
6. Из `functions.php` в теме подключены: `inc/post-types.php`, `inc/assets.php`, `inc/acf-schema.php`, `inc/affiliate.php`, `inc/template-tags.php` (строка 36 — этап 3-03.2), `includes/content-pages.php` [Ф].

**Вывод:** страница города рендерится legacy-шаблоном `page-templates/page-city.php` через `single-yc_city.php`; нового каркаса секций (`inc/sections.php` + `template-parts/city/*`) в потоке нет.

---

## 2. Файл и строка, формирующие H1

**Файл:** `wp-content/themes/kadence-child/page-templates/page-city.php`  
**Строка:** **21**

```php
        <header class="entry-header">
            <h1 class="entry-title"><?php the_title(); ?></h1>
            <?php
            $subtitle = get_post_meta( get_the_ID(), 'yk_city_subtitle', true );
            if ( $subtitle ) :
                ?>
                <p class="yc-subtitle"><?php echo esc_html( $subtitle ); ?></p>
            <?php endif; ?>
        </header>
```

- В PHP-исходнике шаблона **один** `<h1` (подсчёт по файлу: `<h1` = 1, `<h2` = 8) [Ф].
- Других мест формирования `<h1>` в цепочке нет: `single-yc_city.php` только подключает шаблон; `functions.php` H1 не выводит (там только фильтр `<title>` `pre_get_document_title` → `yk_city_wp_title`, строка 185).
- В `page-templates/page-calculator.php` есть `<h1 class="entry-title"><?php the_title(); ?></h1>` (стр. 15), но это шаблон страниц (`page`), не `yc_city`; к городам не применяется [Ф].

---

## 3. Источник текста текущего H1

- Текст H1 = `the_title()` → WordPress: `get_the_title()` + фильтр `the_title` [Ф].
- Зарегистрированные колбэки `the_title` в текущей загрузке: `wptexturize` (10), `convert_chars` (10), `trim` (10), `capital_P_dangit` (11) — только ядро WP; вызовов темы/плагинов нет [Ф].
- Проверка значений: `get_the_title(13)` = «Москва», `apply_filters('the_title', …)` = «Москва» (same=YES); `get_the_title(19)` = «Казань», фильтр = «Казань» (same=YES) [Ф].
- То есть H1 = `post_title` записи без изменений; ACF-поля H1 (`h1_title`, `city_name_prepositional`) в текущем шаблоне **не используются**.
- Отдельно: блок Kadence `entry-title` не подключается (см. §4), заголовок в HTML — именно из строки 21 `page-city.php`.

---

## 4. Использование механизмов Kadence

- Родительская тема `kadence` активна (1.6.0.2), дочерняя `kadence-child` — активный stylesheet.
- В родительской теме существуют хуки заголовка: `inc/template-hooks.php:117–118` — `add_action( 'kadence_entry_header', 'Kadence\\kadence_entry_header', 10, 2 )` и `kadence_entry_hero`. Они срабатывают только если шаблон вызывает `do_action( 'kadence_entry_header' )`/`kadence_entry_hero` (шаблоны Kadence).
- Наш шаблон `page-templates/page-city.php` этих действий **не вызывает**; слова «kadence» в файле встречаются только в docblock `@package Kadence_Child` (стр. 6) и в text domain `'kadence-child'` (стр. 243) — Kadence-функций/хуков заголовка нет [Ф].
- `get_header()` / `get_footer()` (Kadence) выводят только шапку/подвал — без H1 [Ф].
- Итог: **H1 выводится только нашим шаблоном**; второго H1 от Kadence нет (подтверждено HTML — §5).

---

## 5. Сравнение Москвы и контрольного города (Казань)

| Показатель | Москва (`/rabota-kurerom/moskva/`) | Казань (`/rabota-kurerom/kazan/`) |
|---|---|---|
| HTTP | **200** | **200** |
| Размер HTML | 150 282 символа | 150 258 символов |
| Кол-во `<h1>` | **1** | **1** |
| H1 | `<h1 class="entry-title">Москва</h1>` | `<h1 class="entry-title">Казань</h1>` |
| Окружение H1 | `<nav class="yk-breadcrumbs">… <span>Москва</span></nav>` → `<header class="entry-header">` → `<h1 …>` → `<p class="yc-subtitle">…</p>` → `</header>` → `<div class="entry-content">` → `<section class="yc-hero">` | то же; в крошках ссылка `/region/privolzhskij/` (у Москвы — `/region/czentralnyj/`) |
| `<p class="yc-subtitle">` | «Работа курьером в Яндекс Еде в городе Москва: ставки, требования, как устроиться» (из `yk_city_subtitle`) | «…в городе Казань…» (из `yk_city_subtitle`) |
| `<title>` | «Работа курьером в Яндекс Еде — Москва — заработок от 445 ₽/час: зарплата, устройство, требования» | «…— Казань — заработок от 362 ₽/час: …» |

**Фрагмент HTML (Москва, вокруг `<h1>`, idx=79432):**
```html
<a href="https://ya-kurier.local">Главная</a> &nbsp;/&nbsp;<a href="https://ya-kurier.local/region/czentralnyj/">Центральный</a> &nbsp;/&nbsp;<span>Москва</span> </nav>
        <header class="entry-header">
            <h1 class="entry-title">Москва</h1>
            <p class="yc-subtitle">Работа курьером в Яндекс Еде в городе Москва: ставки, требования, как устроиться</p>
        </header>
        <div class="entry-content">
            <section class="yc-hero">
```

**Вывод:** механизм H1 одинаков для обоих городов (один и тот же шаблон, строка 21); отличается только `post_title`, подзаголовок (мета `yk_city_subtitle`) и `<title>` (через `yk_city_wp_title()`).

---

## 6. Текущие значения ACF

| Поле | Москва (ID 13) | Казань (ID 19) |
|---|---|---|
| `h1_title` | `''` (пустая строка) | `NULL` |
| `city_name_prepositional` | `''` (пустая строка) | `NULL` |

[Ф] `get_field('h1_title', …)`, `get_field('city_name_prepositional', …)`; значения не изменялись (запись в БД не выполнялась). `city_intro` и пр. — вне рамок этого аудита.

**Следствие:** ни у Москвы, ни у Казани сейчас не заполнен ни один из двух источников приоритета 1–2, поэтому helper для обоих возвращает fallback (см. §7). Для получения «Работа курьером в Яндекс Еде в Москве» необходимо заполнить `city_name_prepositional` = «Москве» (отдельная задача данных, не входит в этот этап).

---

## 7. Результаты `yk_city_get_h1()` для проверенных городов

- После обычной загрузки WordPress: `function_exists('yk_city_get_h1')` → **YES** [Ф].
- `yk_city_get_h1(13)` → **`Работа курьером в Яндекс Еде — Москва`** (fallback, оба ACF-поля пусты).
- `yk_city_get_h1(19)` → **`Работа курьером в Яндекс Еде — Казань`** (fallback, оба поля `NULL`).
- Текущий H1 в HTML — «Москва» / «Казань» (строка 21, `the_title()`). То есть **после замены** источника H1 тексты на обеих страницах изменятся на формулу/fallback helper'а.

**Ожидаемые значения `yk_city_get_h1()`:**
| Условие | Москва | Казань |
|---|---|---|
| как сейчас (оба поля пусты) | «Работа курьером в Яндекс Еде — Москва» | «Работа курьером в Яндекс Еде — Казань» |
| после заполнения `city_name_prepositional` («Москве» / «Казани») | «Работа курьером в Яндекс Еде в Москве» | «Работа курьером в Яндекс Еде в Казани» |
| при заполненном `h1_title` | значение `h1_title` (приоритет 1) | значение `h1_title` |

---

## 8. Рекомендуемый способ интеграции

**Предпочтительный вариант (A, минимальный):** заменить источник текста **только в строке 21** файла `page-templates/page-city.php` — `the_title()` → `yk_city_get_h1()` с экранированием и защитой `function_exists()`.

- **Файл:** `wp-content/themes/kadence-child/page-templates/page-city.php` (единственный).
- **Участок:** `<header class="entry-header">`, строка 21 — единственный H1 в шаблоне.
- **Замена:** `<?php the_title(); ?>` → `<?php echo esc_html( yk_city_get_h1() ); ?>` (безопасный вариант — с проверкой `function_exists`).
- **Escaping:** обязателен `esc_html()` — helper возвращает «сырую» строку без HTML (по контракту 3-03.1).
- **Двойной H1:** исключается — в шаблоне один `<h1>`; helper только возвращает строку (не echo); `get_header()`/`get_footer()` Kadence H1 не выводят; заголовки Kadence (`kadence_entry_header`) в этом шаблоне не вызываются. Дополнительные H1 не добавлять.

**Сравнение вариантов:**

| Вариант | Суть | Оценка |
|---|---|---|
| **A. Правка строки 21 в `page-city.php`** | Явная замена `the_title()` внутри `<h1>` | ✅ **Рекомендую**: 1 строка, минимальный риск, один H1, все 20 городов получают helper; откат — одна строка |
| B. Фильтр `the_title` | Подменить заголовок фильтром | ❌ Не годится: `get_the_title()` используется в шаблоне ещё в 6 местах (стр. 35, 47, 69, 70, 77, 104 — hero, CTA, калькулятор, тарифы, требования); фильтр изменит и их; усложнение логики |
| C. Новый `single` + `template-parts` (3-04/3-05) | H1 в `hero.php` через helper | ⏳ Правильная цель на будущее, но это отдельный крупный этап; сейчас не требуется |
| D. Хуки Kadence (`kadence_entry_header`) | Использовать механизм темы | ❌ Наш шаблон этих хуков не вызывает; перестраивать шаблон ради этого избыточно |
| E. Фильтр `pre_get_document_title` / `document_title` | Влияет на `<title>`, не на H1 | ❌ Не решает задачу; `yk_city_wp_title()` не трогаем (этап 5) |

---

## 9. Конкретный будущий diff (только предложение, НЕ применён)

```diff
--- a/wp-content/themes/kadence-child/page-templates/page-city.php
+++ b/wp-content/themes/kadence-child/page-templates/page-city.php
@@ -18,7 +18,7 @@
 
         <header class="entry-header">
-            <h1 class="entry-title"><?php the_title(); ?></h1>
+            <h1 class="entry-title"><?php echo esc_html( function_exists( 'yk_city_get_h1' ) ? yk_city_get_h1() : get_the_title() ); ?></h1>
             <?php
             $subtitle = get_post_meta( get_the_ID(), 'yk_city_subtitle', true );
             if ( $subtitle ) :
```

- Простой вариант без guard: `<?php echo esc_html( yk_city_get_h1() ); ?>` (модуль уже подключён в `functions.php`, строка 36); вариант с `function_exists` безопаснее при отключении модуля и рекомендован.
- Изменение НЕ выполнялось; перед применением — заполнить `city_name_prepositional` (минимум для Москвы: «Москве»), иначе H1 всех городов станет fallback-формулой «Работа курьером в Яндекс Еде — {город}».

---

## 10. Риски и способы их исключения

| ID | Риск | Исключение |
|---|---|---|
| R-01 | `yk_city_get_h1()` недоступна (модуль убрали/переименовали) → fatal при замене | `function_exists( 'yk_city_get_h1' )` + fallback `get_the_title()`; `inc/template-tags.php` подключён в `functions.php` (стр. 36) |
| R-02 | `city_name_prepositional` пусто у всех городов → после замены H1 станет «Работа курьером в Яндекс Еде — Москва» (fallback) вместо «…в Москве» | До/вместе с интеграцией заполнить `city_name_prepositional` (минимум Москва — «Москве»); проверить 20 городов после замены |
| R-03 | XSS/битая разметка, если в `h1_title` попадут `<`/`&` | Вывод строго через `esc_html()`; helper возвращает строку без HTML |
| R-04 | Расхождение H1 и `<title>` (в `<title>` остаётся «заработок от 445 ₽/час») | Не менять `yk_city_wp_title()` в этой задаче; согласование Title — ЭТАП 5 |
| R-05 | Двойной H1 при будущих partials | Сейчас — ровно 1 `<h1>` (стр. 21); при 3-04/3-05 следить, чтобы H1 был только в `hero.php`, а `page-city.php` выводился вместо нового шаблона, а не вместе с ним |
| R-06 | Исчезновение фильтров `the_title` (wptexturize и др.) для H1 | Для «Москва»/«Казань» разницы нет (проверено: `apply_filters('the_title', …)` совпадает с `get_the_title()`); helper возвращает текст как есть |
| R-07 | Правка legacy-шаблона — временная (заменится в 3-04/3-05) | Правка в одну строку, легко откатывается; при переходе на `hero.php` перенести вызов `esc_html( yk_city_get_h1() )` туда |
| R-08 | Изменится H1 всех 20 городов одновременно | После изменения — проверка 20 URL: HTTP 200, `count(<h1>) === 1`, значение = helper; откат — вернуть строку |

---

## 11. Контрольные проверки

| № | Проверка | Результат | Подтверждение |
|---|---|---|---|
| 1 | `functions.php` и шаблоны не изменены | ✅ | mtime/размеры: `functions.php` 13 068 Б / 2026-12-17 23:15:48 (из 3-03.2, не в этом этапе); `single-yc_city.php` 252 Б / 16.12 15:04:40; `page-templates/page-city.php` 16 633 Б / 16.12 17:46:03; `inc/template-tags.php` 2 287 Б / 22:57:47; `inc/acf-schema.php` 23 389 Б / 21:51:14; `inc/sections.php` 446 Б / 16.12 21:26:09. Файлов в `wp-content` новее 23:15:48 нет |
| 2 | Значения ACF не изменились | ✅ | Прочитано: Москва `h1_title=''`, `city_name_prepositional=''`; Казань — `NULL`/`NULL`. Функции записи (`update_field`, `update_post_meta`) не вызывались |
| 3 | HTTP 200 (Москва, Казань) | ✅ | `200 | /rabota-kurerom/moskva/`; `200 | /rabota-kurerom/kazan/` |
| 4 | Текущий H1 не изменился | ✅ | по 1 `<h1>`: `<h1 class="entry-title">Москва</h1>` и `<h1 class="entry-title">Казань</h1>` |
| 5 | `yk_city_get_h1()` доступна после `wp-load` | ✅ | `function_exists('yk_city_get_h1')` → YES |
| 6 | Новых ошибок PHP нет | ✅ | в `logs/php/error.log` после 23:15:48 — 2 строки, обе `PHP Startup: php_imagick.dll` (CLI Local); ошибок темы/ACF нет; `debug.log` отсутствует |

Дополнительно для достоверности вывода: `get_single_template()` → `single-yc_city.php`; `is_singular('yc_city')` → yes; фильтров `single_template`/`template_include` нет; `the_title`-фильтры — только ядро (`wptexturize`, `convert_chars`, `trim`, `capital_P_dangit`).

---

## 12. Перечень файлов, которые были изменены

- **Файлы проекта не изменялись** (ни PHP, ни шаблоны, ни CSS/JS, ни ACF, ни БД, ни настройки, ни документы).
- Создан только новый отчёт: `Референс/STAGE3_03_3_H1_INTEGRATION_AUDIT.md`.
- Временные файлы аудита (`%TEMP%\yk333_*`) удалены после проверки.

---

**Статус:** исследование выполнено (ред. 1.0). Интеграция `yk_city_get_h1()` в шаблон НЕ выполнялась — будущий diff приведён только как предложение (§9). Работа остановлена; к реализации не перехожу без отдельного разрешения.
