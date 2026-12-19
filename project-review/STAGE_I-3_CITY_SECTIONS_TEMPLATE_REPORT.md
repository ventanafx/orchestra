# STAGE I-3 — CITY SECTIONS TEMPLATE — REPORT

**Дата:** 19.12.2026. **Режим:** создан только новый файл `page-templates/page-city-sections.php`. Шаблоны не переключались; `single-yc_city.php`, `page-city.php`, `functions.php`, `inc/sections.php`, partials, CSS/JS, ACF, БД, настройки, SEO — без изменений.

---

## 1. READ-ONLY проверка (до создания)

| Объект | Факт |
|---|---|
| `single-yc_city.php` | 252 Б, SHA `3D4AD868…56892452`: `require get_stylesheet_directory() . '/page-templates/page-city.php';` (строка 11) |
| `page-templates/page-city.php` | 16 711 Б, SHA `6397EAD8…26FB9499`: `get_header()` → `<main class="site-main" id="primary">` → `<article … yc-city-page>` → `yk_city_breadcrumbs()` → `.entry-header` (H1) → `.entry-content` (legacy `.yc-*` + `the_content()` + `wp_link_pages()`) → `get_footer()` |
| `inc/sections.php` | 11 810 Б, SHA `861894711…00748647`; 11 секций; подключён в `functions.php:37` (этап I-2) |
| `functions.php` | 13 465 Б, SHA `9E7FF9C1…DB233E`; `yk_city_breadcrumbs()` — стр. 198–210 (печатает `nav.yk-breadcrumbs` при `is_singular('yc_city')`) |
| `template-parts/city/` | все 11 partials на месте: audience, calculator, conditions, content-zone, faq, final-cta, formats, hero, how-work, local, steps |
| `page-city-sections.php` | отсутствовал |
| Расхождения с аудитом `STAGE3_04_6_4_0` | **нет**; решения D-1…D-9 и результаты I-1a/I-1b/I-1c/I-2 учтены (`.yk-scope` — этап I-4, поэтому здесь не добавлялся) |

---

## 2. Код нового шаблона (`page-templates/page-city-sections.php`)

```php
<?php
/**
 * City page template — section-based architecture (Stage I-3).
 *
 * Thin template: renders the city sections through the registry entry point
 * yk_render_city_sections() (inc/sections.php, connected in functions.php).
 * Breadcrumbs stay outside the section renderer (existing yk_city_breadcrumbs()).
 *
 * Not connected yet: single-yc_city.php still delegates to the legacy
 * page-templates/page-city.php. Switching is a separate stage (I-4), which will
 * also add the .yk-scope wrapper around the rendered sections.
 *
 * Intentionally no Template Name / Template Post Type headers: the template is
 * not meant to be selected for individual posts via the editor dropdown.
 *
 * @package Kadence_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$yk_city_post = get_post();

if ( ! ( $yk_city_post instanceof WP_Post ) || 'yc_city' !== $yk_city_post->post_type ) {
	return;
}

get_header();
?>

<div id="primary" class="site-main">
	<?php
	if ( function_exists( 'yk_city_breadcrumbs' ) ) {
		yk_city_breadcrumbs();
	}

	if ( function_exists( 'yk_render_city_sections' ) ) {
		yk_render_city_sections( $yk_city_post );
	}
	?>
</div>

<?php
get_footer();
```

**Обоснование структуры:**
- `get_post()` + проверка `WP_Post`/`yc_city` — берётся именно текущий объект города; при несоответствии шаблон ничего не выводит.
- Нет заголовков `Template Name`/`Template Post Type` — шаблон нельзя случайно назначить записи через админку до I-4.
- `<div id="primary" class="site-main">` вместо `<main>` — внешний `<main id="inner-wrap">` даёт Kadence; вложенного `<main>` не возникает; id/класс сохранены для совместимости.
- Хлебные крошки — существующий `yk_city_breadcrumbs()`, **вне** секционного рендерера (до вызова `yk_render_city_sections()`).
- `yk_render_city_sections( $yk_city_post )` — единственный вывод содержимого; в `function_exists()` для безопасности; без `.yk-scope` (I-4), без `the_content()`/`wp_link_pages()`/`.yc-*`/`.entry-content`/второго H1.
- `get_header()`/`get_footer()` — как в legacy-шаблоне.

---

## 3. PHP lint и SHA-256

- `php -l` (PHP 8.5.12): **No syntax errors detected**.
- Размер: **1 220 Б**; SHA-256: **`C258660292E71BF127490ACBBA5BBAD19BAD5C3311BC5D15D207885D34C4004C`**.

---

## 4. Изолированные тесты (без изменения БД/назначения шаблонов)

Временный скрипт в `%TEMP%` (вне проекта): in-memory `WP_Query(['p'=>ID,'post_type'=>'yc_city'])` → `the_post()` → `include page-templates/page-city-sections.php` (полный рендер с `get_header()/get_footer()`), вывод в файл. `SERVER_NAME/PORT/REQUEST_METHOD` заданы как в веб-запросе.

| Проверка | Москва (ID 13) | Казань (ID 19) |
|---|---|---|
| Секций отрендерено | **10** | **9** |
| Порядок | hero → calc (`id="calc"`) → formats → how-work → conditions (`id="conditions"`) → steps (`id="steps"`) → audience → local → faq → final | то же без **local** |
| `content_zone` | отсутствует (`post_content` пуст) ✓ | отсутствует ✓ |
| Local-блок | 1 секция `.yk-local`; московских текстов «Особенности работы в Москве» — **6** | секции нет; московских текстов — **0** ✓ |
| H1 | **1** ✓ | **1** ✓ |
| `<main>` | **1** (только Kadence `#inner-wrap`) ✓ вложенного нет | **1** ✓ |
| `div#primary` | 1; позиция `primary < breadcrumbs < first section` ✓ | то же ✓ |
| `nav.yk-breadcrumbs` | 1 (вне секционного рендерера) ✓ | 1 ✓ |
| `.yk-scope` | 0 (ожидаемо, этап I-4) ✓ | 0 ✓ |
| legacy-классы `.yc-*` / `yc-city-page` / `lc-spoiler` / `page-links` | 0 / 0 / 0 / 0 ✓ | 0 / 0 / 0 / 0 ✓ |
| `entry-content` в разметке | 0 (встречается только в inline-CSS Kadence) | 0 |

Порядок и состав секций полностью совпадают с результатом `yk_city_section_is_enabled()` из I-2 (для Москвы — 10 активных секций без `content_zone`). Ошибок PHP в рендере нет.

**Замечание по стенду:** первый прогон дал 2 warning'а ядра WP `Undefined array key "SERVER_NAME"` (`wp-includes/general-template.php:4221`, `wp_resource_hints`) — артефакт CLI-эмуляции (в веб-запросе `SERVER_NAME` всегда есть). После добавления `SERVER_NAME`/`SERVER_PORT`/`REQUEST_METHOD` в стенд повторный прогон дал тот же HTML и **ни одного** нового предупреждения (только известный `php_imagick.dll` startup warning). К шаблону отношения не имеет.

---

## 5. Действующие страницы не изменились

| URL | HTTP | Размер | HTML до/после | Признаки |
|---|---|---|---|---|
| `/rabota-kurerom/moskva/` | 200 | 153 162 Б | **побайтно идентичен** | legacy `class="yc-hero"`=1, `yk-scope`=0 → шаблон не переключён ✓ |
| `/rabota-kurerom/kazan/` | 200 | 153 138 Б | **побайтно идентичен** | legacy `class="yc-hero"`=1 ✓ |

`single-yc_city.php` (SHA `3D4AD868…`), `page-city.php` (SHA `6397EAD8…`), `inc/sections.php` (SHA `861894711…`) и `functions.php` (SHA `9E7FF9C1…`) — SHA-256 совпадают с состоянием до этапа. Новый шаблон ниоткуда не подключается.

---

## 6. Изменённые/созданные файлы

- **Создан:** `app/public/wp-content/themes/kadence-child/page-templates/page-city-sections.php` (1 220 Б).
- Создан отчёт `Референс/STAGE_I-3_CITY_SECTIONS_TEMPLATE_REPORT.md`; временные `%TEMP%\yk_i3_*` (вне проекта).
- **Не изменялись:** `single-yc_city.php`, `page-city.php`, `functions.php`, `inc/sections.php`, все partials, CSS/JS, плагин `kurier-calculator`, ACF, Rank Math/SEO-фильтры, БД, настройки WordPress. В `logs/php/error.log` — только известный Startup warning `php_imagick.dll` от CLI-прогонов.

## 7. Вердикт

**ВЫПОЛНЕНО** в разрешённом объёме (создан только новый шаблон, не подключён). Остановка: этап I-4 не начинался.

