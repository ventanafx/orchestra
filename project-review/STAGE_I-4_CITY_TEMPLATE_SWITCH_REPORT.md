# STAGE I-4 — CITY TEMPLATE SWITCH — REPORT

**Дата:** 19.12.2026. **Режим:** переключение шаблона + `.yk-scope` + фон `--yk-bg`. Изменены только 3 разрешённых файла: `single-yc_city.php`, `page-templates/page-city-sections.php`, `assets/css/main.css`. Legacy `page-city.php` сохранён без изменений.

---

## 1. READ-ONLY проверки (до изменений)

| Объект | Факт |
|---|---|
| `single-yc_city.php` | 252 Б, `require … '/page-templates/page-city.php';` (стр. 11) — цепочка: WP single → `single-yc_city.php` → legacy `page-city.php` |
| `page-city-sections.php` (I-3) | 1 220 Б, без `.yk-scope`, без `Template Name`/`Template Post Type` |
| `page-city.php` | 16 711 Б, SHA `6397EAD8…` — legacy на месте (резерв отката) |
| `main.css` | 49 548 Б; токен `--yk-bg: #FDF7EC` (стр. 70); блок `.yk-scope` (стр. 176–183) **без** `background`; `var(--yk-bg)` использовался 0 раз |
| `DESIGN_SYSTEM_SPEC.md` | `--yk-bg` — «Основной фон страницы (кремовый)» (стр. 154); `.yk-scope` — общая обёртка вокруг вывода секций (стр. 339, 356) |
| `.yk-scope` в PHP | отсутствовал (только упоминание в docblock шаблона) |
| Итоги I-1a/b/c, I-2, I-3 | учтены: JobPosting отключён; ARIA в steps/how-work/conditions; гейт `$local_available` в formats; `inc/sections.php` подключён (стр. 37 `functions.php`); шаблон создан и не подключён |
| Противоречия | нет |

---

## 2. Точные изменения

### 2.1. `single-yc_city.php` — переключение на новый шаблон
```diff
-require get_stylesheet_directory() . '/page-templates/page-city.php';
+require get_stylesheet_directory() . '/page-templates/page-city-sections.php';
```
(1 строка; legacy-файл не тронут).

### 2.2. `page-templates/page-city-sections.php` — обёртка `.yk-scope`
```diff
- * Not connected yet: single-yc_city.php still delegates to the legacy
- * page-templates/page-city.php. Switching is a separate stage (I-4), which will
- * also add the .yk-scope wrapper around the rendered sections.
+ * Connected in Stage I-4: single-yc_city.php delegates to this template and the
+ * rendered sections are wrapped in a single .yk-scope container (legacy
+ * page-templates/page-city.php is kept on disk as a rollback fallback).
@@
 	if ( function_exists( 'yk_city_breadcrumbs' ) ) {
 		yk_city_breadcrumbs();
 	}
+	?>
 
-	if ( function_exists( 'yk_render_city_sections' ) ) {
-		yk_render_city_sections( $yk_city_post );
-	}
-	?>
+	<?php if ( function_exists( 'yk_render_city_sections' ) ) : ?>
+		<div class="yk-scope">
+			<?php yk_render_city_sections( $yk_city_post ); ?>
+		</div>
+	<?php endif; ?>
 </div>
```
Итоговая структура: `#primary.site-main → yk_city_breadcrumbs() (вне scope) → .yk-scope → yk_render_city_sections() → /div → get_footer()`.
*(При правке `php -l` сразу поймал незакрытый PHP-режим перед `if` — Parse error; исправлено добавлением `?>` до каких-либо HTTP-проверок; итоговый lint чистый.)*

### 2.3. `assets/css/main.css` — фон `.yk-scope`
```diff
 .yk-scope {
   font-family: var(--yk-font);
   font-size: var(--yk-fs-body);
   line-height: var(--yk-lh-body);
   font-weight: var(--yk-fw-regular);
   color: var(--yk-ink);
+  background: var(--yk-bg);
   -webkit-font-smoothing: antialiased;
 }
```
Новое правило не создавалось — добавлено свойство в существующий блок `.yk-scope`; `var(--yk-bg)` теперь используется **ровно 1 раз** (только в `.yk-scope`); на `body`/`:root`/сайт фон не назначался; других стилей и токенов не менялось.

---

## 3. Подтверждение использования нового шаблона и структура HTML

- В live-HTML Москвы/Казани legacy-маркеры отсутствуют (`class="yc-hero"`=0, `yc-city-page`=0, `yc-tariff*`=0) → работает `page-city-sections.php`.
- Структура (обе страницы): `#primary.site-main` → `nav.yk-breadcrumbs` → `<div class="yk-scope">` → секции → `</div>` → `</main>` (Kadence `#inner-wrap`).
- Порядок позиций: `breadcrumbs < .yk-scope < первая секция` — ✓; секций вне `.yk-scope` — 0; `class="yk-scope"` в HTML — ровно 1.
- После последнего `</section>`: `</div></div></main><!-- #inner-wrap --><footer id="colophon">` — обёртки закрываются корректно.

---

## 4. Проверки Москвы и Казани (live, после переключения)

| # | Проверка | Москва | Казань |
|---|---|---|---|
| 1 | HTTP | **200** | **200** |
| 2 | Новый шаблон (legacy-маркеры) | 0 / 0 / 0 ✓ | 0 / 0 / 0 ✓ |
| 3 | Breadcrumbs вне `.yk-scope` | 1, позиция до scope ✓ | 1 ✓ |
| 4 | Единственная `.yk-scope`, секции внутри | 1 / вне scope 0 ✓ | 1 / вне scope 0 ✓ |
| 5 | Порядок секций | 10: hero → calc → formats → how-work → conditions → steps → audience → local → faq → final ✓ | 9: то же без local ✓ |
| 6 | H1 | **1** ✓ | **1** ✓ |
| 7 | Вложенные `<main>` | `<main>`=1 (только Kadence) ✓ | 1 ✓ |
| 8 | Local | секция есть, московских текстов 6 ✓ | секции нет, текстов 0 ✓ |
| 9 | `content_zone` (пустой `post_content`) | отсутствует ✓ | отсутствует ✓ |
| 10 | Калькулятор | `#calc-yandex-eda`=1, `id="calc"`=1 ✓ | 1 / 1 ✓ |
| 11 | Якоря | `#calc`×2, `#steps`×1, `#conditions`×1; цели `id=calc/steps/conditions` существуют ✓ | `#calc`×2, `#steps`×1; цели существуют ✓ (`#conditions`-ссылок нет — гейт steps)  |
| 12 | `--yk-bg` только в `.yk-scope` | `var(--yk-bg)` в CSS — 1 (в `.yk-scope`) ✓ | — |
| 13 | Главная / архив | 200, HTML **идентичен** до/после, `yk-scope`=0 ✓ | архив 200, идентичен ✓ |
| 14 | PHP error log | новых ошибок/предупреждений нет ✓ | — |

Дополнительно: все внутренние якоря страниц имеют цели (`#calc`, `#steps`, `#conditions`); единственный без цели — `#main` (skip-link Kadence — известная особенность темы, ранее зафиксирована в аудите P2-4, к этапу не относится).

## 5. CSS-проверки

- `main.css` по HTTP: **200**, 49 577 Б; `.yk-scope`-блок = `… color: var(--yk-ink); background: var(--yk-bg); -webkit-font-smoothing…`.
- Node-проверка: баланс фигурных скобок = 0; `!important` = 0; `@import` = 0; внешних `url(http…)` = 0; `var(--yk-bg)` = 1.
- Диff back-up ↔ current: только строка `background: var(--yk-bg);`.
- CSS не влияет на главную/архив/другие страницы: `.yk-scope` отсутствует в их HTML (0 вхождений), их HTML побайтно идентичен «до».
- Пиксельная проверка скриншотов: фон внутри `.yk-scope` — ровно **rgb(253,247,236) = `#FDF7EC`** (Москва и Казань); вне scope — цвета Kadence.

## 6. Визуальные проверки (скриншоты)

Сохранены (вне webroot): `C:\Users\user\Local Sites\ya-kurier\_screenshots_i4_20261219\`
- `moskva_desktop_1440.png` (1440×12000, 380 108 Б)
- `moskva_mobile_390.png` (390×14000, 271 804 Б)
- `kazan_desktop_1440.png` (1440×11000, 295 141 Б)
- `kazan_mobile_390.png` (390×13000, 221 445 Б)

Метод: Chrome headless (`--headless=new --window-size=… --ignore-certificate-errors`).

**Наблюдения (НЕ исправлялись, для следующего этапа):**
1. Визуально порядок и вёрстка секций корректны на desktop и mobile (одна колонка на 390 px, сетки 2/3 колонок на 1440 px, FAQ `details/summary`, тёмная финальная панель).
2. Смена палитры на границе: шапка Kadence белая, полоса хлебных крошек — `#F7FAFC` (Kadence), контент `.yk-scope` — кремовый `#FDF7EC`, футер Kadence — `#F7FAFC`. Мягкий стык; гармонизация палитры — отдельное решение (DS D1 / Customizer).
3. `moskva_desktop_1440.png` обрезан по высоте 12 000 px (страница Москвы выше) — ограничение съёмки, не дефект; Kazan попал целиком с футером.
4. Горизонтального переполнения на mobile-скриншотах не обнаружено.

## 7. PHP error log

`logs/php/error.log`: после переключения новых записей нет. Последние не-imagick записи — `SERVER_NAME`-warnings от CLI-стенда I-3 (16:45 UTC), к этапу I-4 отношения не имеют. Веб-запросы Москвы/Казани/главной/архива предупреждений не добавили.

## 8. SHA-256 изменённых файлов

| Файл | До | После |
|---|---|---|
| `single-yc_city.php` | 252 Б / `3D4AD868D94ABBC30331B2CDFDE4A8D6B48A9B1968137EB3B421E0BC56892452` | 261 Б / `964A1A12A86D51EAA4825D626573B52212DC2D8E8D76666BF21BDEEC3022D92C` |
| `page-templates/page-city-sections.php` | 1 220 Б / `C258660292E71BF127490ACBBA5BBAD19BAD5C3311BC5D15D207885D34C4004C` | 1 300 Б / `790FCDE06DD8B309A8D8859C166F8AF42998E0C307C3F16505B1949ABCDF81C7` |
| `assets/css/main.css` | 49 548 Б / `6AA5380654914E64A00FD7CCA2BE0C5D386834069CA88E43DA1A5606DBC2E43E` | 49 577 Б / `90B2B34A80130DD08D4170487979A6DF23620FFCF55E5AD00BF53D5578571DB9` |

Резервные копии: `_backup_stage_i4_20261219\` (`single-yc_city.php.bak`, `page-city-sections.php.bak`, `main.css.bak`).

## 9. Неизменность запрещённых файлов/настроек

- `page-templates/page-city.php`, `inc/sections.php`, `functions.php`, все partials, JS, плагин `kurier-calculator`, ACF, Rank Math/SEO-фильтры, БД, настройки WordPress — **не изменялись** (mtime-контроль: изменены только 3 файла выше; `logs/php/error.log` — только известные CLI-записи).
- Версия `yk-main-css` в `inc/assets.php` не менялась (этап I-5).
- Тексты секций, порядок и данные не трогались.

## 10. Вердикт

**ВЫПОЛНЕНО** в разрешённом объёме. Городские страницы перешли на `page-city-sections.php` с единственной обёрткой `.yk-scope` и кремовым фоном `--yk-bg`; legacy-шаблон сохранён для откатa. Все проверки зелёные. Остановка: этап I-5 не начинался.

