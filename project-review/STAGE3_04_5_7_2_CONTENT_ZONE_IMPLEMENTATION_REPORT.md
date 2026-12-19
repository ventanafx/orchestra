# STAGE3_04_5_7_2_CONTENT_ZONE_IMPLEMENTATION_REPORT.md — реализация partial `content-zone.php`

- **Этап:** 3-04.5.7.2
- **Дата/время:** 18.12.2026, ~22:55 (локальное)
- **Изменённый файл:** `wp-content/themes/kadence-child/template-parts/city/content-zone.php` (единственный) — **создан** (ранее отсутствовал).
- **Размер:** 4 587 Б, 131 строка, mtime 18.12.2026 22:48:51.
- **Итог:** секция №7 `content_zone` реализована по варианту B (snapshot/restore, try/finally, без `wp_reset_postdata()`); PHP lint — OK; stub-тесты: **main 40/40 PASS**, **no_fn 3/3 PASS**. Реальный рендер в WordPress не выполнялся (реестр не подключён; контент `post_content` пуст).

---

## 1. Исходное состояние

- `template-parts/city/content-zone.php` **отсутствовал** (в каталоге было 10 файлов: audience, calculator, conditions, faq, final-cta, formats, hero, how-work, local, steps).
- Реестр `inc/sections.php:57`: `content_zone` — order 7, partial `content-zone`, `toggle = null`, `has_data = 'yk_city_has_content'`; `yk_render_city_sections()` безопасно пропускает отсутствующий файл (`locate_template`, 271–277).
- `post_content` пуст у всех 20 городов (факт из аудита 3-04.5.7.0); реестр не подключён (`functions.php:32–36`).
- Решения: аудит 3-04.5.7.0 (валид Q1: `<section class="yk-section yk-content-zone">` + `.yk-container` + `.yk-content`) и исследование 3-04.5.7.1 (вариант B).

---

## 2. Точный diff

Файл **новый** (создан с нуля) — diff = добавление файла (131 строка). Полный код:

```php
<?php
/**
 * City page section: content zone (post_content, Gutenberg / Kadence Blocks).
 *
 * Stage 3-04.5.7.2 — implementation per STAGE3_04_5_7_0_CONTENT_ZONE_IMPLEMENTATION_READINESS.md
 * and STAGE3_04_5_7_1_GLOBAL_POST_RESTORATION_ANALYSIS.md (option B).
 *
 * Section #7 of the fixed order: hero → calculator → formats → how_work → conditions →
 * steps → **content_zone** → audience → local → faq → final_cta.
 *
 * Output (DESIGN_SYSTEM_SPEC §6.4): section.yk-section.yk-content-zone →
 * .yk-container → .yk-content → the_content(). No own heading, H1, CTA, id or
 * extra wrappers: the content itself provides H2/H3 and optional [yk_cta_button].
 *
 * Contract (D-3, STAGE3_04_4_2): the city comes only from `$args['post']`
 * (WP_Post, post_type = yc_city); no DB queries; no ACF; no new functions, hooks,
 * filters or includes; the global `$post` is never used as a data source.
 *
 * Global state (D-3 п.7, option B): before calling the_content() the partial
 * snapshots `$GLOBALS['post']` and the nine globals changed by
 * WP_Query::setup_postdata() (WP 7.2, class-wp-query.php:4902 —
 * $id, $authordata, $currentday, $currentmonth, $page, $pages, $multipage, $more,
 * $numpages), including whether each key existed. After rendering, every value is
 * restored exactly (unset() for keys that did not exist). wp_reset_postdata() is
 * NOT called: it restores to `$wp_query->post`, not to the previous context.
 * Restoration runs in `finally` (also on exceptions); only output buffers created
 * inside this partial are cleaned.
 *
 * NOTE: snapshot/restore covers the listed globals only. It is not a transaction
 * for all WordPress side effects (e.g. hooks fired by setup_postdata() /
 * the_content() run as usual and are not rolled back).
 *
 * Not connected to the frontend yet (the sections registry is not wired in
 * functions.php; single-yc_city.php still renders the legacy template).
 *
 * @package Kadence_Child
 */

defined( 'ABSPATH' ) || exit;

$city = null;
if ( isset( $args ) && is_array( $args ) && isset( $args['post'] ) && $args['post'] instanceof WP_Post ) {
    $city = $args['post'];
}
if ( ! $city || ! isset( $city->post_type ) || 'yc_city' !== $city->post_type ) {
    return;
}

/* Residual guard: the registry already checks yk_city_has_content(), but the
   partial must not output anything for empty content on its own. */
if ( '' === trim( (string) $city->post_content ) ) {
    return;
}

/* --- Snapshot of the global state (D-3 п.7 / option B) -------------------- */

$postdata_keys = array(
    'id',
    'authordata',
    'currentday',
    'currentmonth',
    'page',
    'pages',
    'multipage',
    'more',
    'numpages',
);

$had_post  = array_key_exists( 'post', $GLOBALS );
$prev_post = $had_post ? $GLOBALS['post'] : null;

$saved_globals = array();
foreach ( $postdata_keys as $key ) {
    $exists                 = array_key_exists( $key, $GLOBALS );
    $saved_globals[ $key ]  = array(
        'exists' => $exists,
        'value'  => $exists ? $GLOBALS[ $key ] : null,
    );
}

$buffer_level = ob_get_level();
$content_html = '';
$has_content  = false;

try {
    $GLOBALS['post'] = $city;

    $setup_ok = function_exists( 'setup_postdata' ) && ( true === setup_postdata( $city ) );

    if ( $setup_ok && function_exists( 'the_content' ) ) {
        ob_start();
        the_content();
        $content_html = ob_get_clean();
        if ( ! is_string( $content_html ) ) {
            $content_html = '';
        }
        $has_content = ( '' !== trim( $content_html ) );
    }
} catch ( \Throwable $e ) {
    /* Clean only the buffers opened inside this partial (caller's buffer stays open). */
    while ( ob_get_level() > $buffer_level ) {
        ob_end_clean();
    }
    throw $e;
} finally {
    foreach ( $saved_globals as $key => $state ) {
        if ( $state['exists'] ) {
            $GLOBALS[ $key ] = $state['value'];
        } else {
            unset( $GLOBALS[ $key ] );
        }
    }

    if ( $had_post ) {
        $GLOBALS['post'] = $prev_post;
    } else {
        unset( $GLOBALS['post'] );
    }
}

if ( ! $has_content ) {
    return;
}
?>
<section class="yk-section yk-content-zone">
    <div class="yk-container">
        <div class="yk-content">
            <?php echo $content_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- filtered the_content() output. ?>
        </div>
    </div>
</section>
```

---

## 3. PHP lint

```
No syntax errors detected in C:\Users\user\Local Sites\ya-kurier\app\public\wp-content\themes\kadence-child\template-parts\city\content-zone.php
```
PHP 8.5.12 (LocalWP).

---

## 4. Результаты stub-тестов (без WordPress)

Метод: `%TEMP%\yk3572_t.php` — без загрузки WordPress; определены `ABSPATH`, `WP_Post` (ID, post_type, post_content), заглушки `setup_postdata()` (эмулирует установку 9 глобальных; возврат можно переключить на `false`), `the_content()` (эмитит `post_content` или бросает `RuntimeException`), `wp_reset_postdata()` (счётчик вызовов). Снимок состояния — 10 переменных (`post` + 9) с учётом факта существования. Второй прогон `no_fn` — `setup_postdata` не определена. БД/ACF не затрагивались.

**Итог: main 40/40 PASS; no_fn 3/3 PASS.**

| Блок | Сценарий | Результат |
|---|---|---|
| **A** | `$GLOBALS['post']` отсутствует, 9 глобальных отсутствуют | состояние «до» == «после» (все остались UNSET); вывод содержит контент; `setup_postdata` ×1; `the_content` ×1; `wp_reset_postdata` ×0 |
| **B** | `$post` = другая запись (#19) с её postdata | состояние «до» == «после»; `$GLOBALS['post']` снова #19, `id=19`; вывод корректен |
| **C** | `$post` уже город (#13) | состояние «до» == «после»; вывод корректен |
| **D** | `$wp_query->post` = #19, `$GLOBALS['post']` = #13 | состояние «до» == «после»; `$wp_query->post` не изменён; `wp_reset_postdata` ×0 |
| **E** | `$wp_query->post` = null | состояние «до» == «после»; вывод корректен |
| **F** | `post_content` = '' и = «пробелы/переводы строк» | вывод пустой; состояние не изменилось; `setup_postdata` и `the_content` не вызывались |
| **G** | `setup_postdata()` вернула `false` | вывод пустой; состояние «до» == «после»; `setup_postdata` ×1, `the_content` ×0 |
| **H** | исключение внутри `the_content()` | исключение проброшено наружу; состояние «до» == «после»; буфер partial очищен; буфер вызывающего жив и пуст |
| **I** | некорректный контракт (нет `$args`; пустой массив; `stdClass`; `WP_Post` с `post_type=page`) | вывод пустой во всех 4 случаях; состояние не изменилось |
| **J** | HTML-структура (сценарий A) | `class="yk-section yk-content-zone"` ×1; `class="yk-container"` ×1; `class="yk-content"` ×1; `<h1` ×0; `<h2` ×1 (из контента); ` id="` ×0; CTA/`.yk-cta`/`.yk-btn` от partial отсутствуют; HTML не экранирован (`&lt;h2` — 0) |
| **K** | варианты контента | Kadence-разметка (`<div class="kb-row-layout-wrap kb-row-layout-id1"><h2>Блок</h2>…`) проходит без изменений; для обычного текста partial не добавляет ни одного `h1/h2/h3`; обёртка `.yk-content` присутствует |
| **no_fn** | `setup_postdata` не определена | вывод пустой; состояние не изменилось; `the_content` не вызывался |

### 4.1 Лог MAIN (40/40)
```
--- A: post absent ---
PASS  A state identical (absent stays absent)
PASS  A post still absent
PASS  A output has content
PASS  A setup called once
PASS  A wp_reset_postdata not called
--- B: post=other #19 ---
PASS  B state identical
PASS  B post is #19 again
PASS  B output ok
--- C: post already city ---
PASS  C state identical
PASS  C output ok
--- D: wp_query->post differs ---
PASS  D state identical
PASS  D wp_query unchanged
PASS  D wp_reset_postdata not called
PASS  D output ok
--- E: wp_query->post null ---
PASS  E state identical
PASS  E output ok
--- F: empty / whitespace content ---
PASS  F empty output
PASS  F state identical
PASS  F setup/the_content not called
--- G: setup_postdata() -> false ---
PASS  G output empty
PASS  G state identical
PASS  G setup called, the_content not called
--- H: exception in the_content ---
PASS  H exception propagated
PASS  H state identical after exception
PASS  H partial buffer cleaned
PASS  H caller buffer kept open and clean
--- I: invalid contract ---
PASS  I output empty (4 cases)
PASS  I state identical
--- J: HTML structure ---
PASS  J one section
PASS  J one container
PASS  J one yk-content
PASS  J no own h1
PASS  J content h2 kept (1), no extra heading
PASS  J no id attributes
PASS  J no CTA from partial
PASS  J html not escaped
--- K: content variants ---
PASS  K Kadence markup preserved
PASS  K plain: no headings from partial
PASS  K plain text present
PASS  K plain still wrapped
SUMMARY pass=40 fail=0
```

### 4.2 Лог NO_FN (3/3)
```
--- NO_FN (setup_postdata отсутствует) ---
PASS  no_fn output empty
PASS  no_fn state unchanged
PASS  no_fn the_content not called
SUMMARY pass=3 fail=0
```

---

## 5. Сценарии восстановления глобальных переменных

Сравнивались 10 переменных: `$GLOBALS['post']`, `$id`, `$authordata`, `$currentday`, `$currentmonth`, `$page`, `$pages`, `$multipage`, `$more`, `$numpages` — с учётом факта существования ключа (`array_key_exists`).

| Сценарий (задание §7) | До входа | После выхода | Итог |
|---|---|---|---|
| **A.** `$GLOBALS['post']` отсутствует | `post` UNSET, все 9 UNSET | `post` UNSET, все 9 UNSET | ✔ (`unset` для отсутствовавших) |
| **B.** `$post` = другая запись (#19) + её postdata | `post=#19`, `id=19`, `pages=[other]`, … | `post=#19`, `id=19`, `pages=[other]`, … | ✔ (точное восстановление) |
| **C.** `$post` уже город (#13) | `post=#13`, `id=13`, … | `post=#13`, `id=13`, … | ✔ (идемпотентно) |
| **D.** `$wp_query->post` (#19) ≠ `$GLOBALS['post']` (#13) | `post=#13`, `id=13`, `wp_query->post=#19` | то же; `wp_query->post` не изменён | ✔ (`wp_reset_postdata` не вызывался) |
| **E.** `$wp_query->post` = null | `post` UNSET, 9 UNSET | `post` UNSET, 9 UNSET | ✔ |
| **F.** `post_content` пуст / только пробелы | состояние X | состояние X (ранний `return` до снимка) | ✔ |

- `wp_reset_postdata()` **не вызывается** (в тестах счётчик вызовов = 0 во всех сценариях; см. также §6 отчёта 3-04.5.7.1 — он восстанавливает к `$wp_query->post`, а не к прежнему состоянию).
- Снимок/восстановление выполняется для перечисленных 10 переменных. **Это не транзакция для всех действий WordPress:** хуки, срабатывающие внутри `setup_postdata()` (`the_post`) и `the_content()` (фильтры, шорткоды, блоки), выполняются как обычно и не откатываются; побочные эффекты сторонних хуков partial не отменяет и не пытается отменять. Это зафиксировано в PHPDoc файла.

---

## 6. Поведение при исключениях

- Код обёрнут в `try { … } catch ( \Throwable $e ) { … throw $e; } finally { … }`.
- При исключении внутри `the_content()`:
  1. `catch` очищает **только** буферы, открытые внутри partial: `while ( ob_get_level() > $buffer_level ) { ob_end_clean(); }` (`$buffer_level = ob_get_level()` снят до `try`), затем **пробрасывает** исключение (`throw $e;`) — ошибка не скрывается;
  2. `finally` восстанавливает 9 глобальных и `$GLOBALS['post']` (значения или `unset`);
  3. разметка секции не выводится (исключение прерывает выполнение до HTML).
- Тест **H**: исключение проброшено (`H exception propagated`), состояние «до» == «после» (`H state identical after exception`), буфер partial закрыт, буфер вызывающего шаблона остался открытым и пустым (`H partial buffer cleaned`, `H caller buffer kept open and clean`).

---

## 7. Проверка output buffer

| Проверка | Результат |
|---|---|
| Уровень буфера до входа (`$buffer_level = ob_get_level()`) | фиксируется до `try` |
| Собственный буфер | `ob_start()` → `the_content()` → `ob_get_clean()` (в `try`) |
| При исключении | `while ( ob_get_level() > $buffer_level ) ob_end_clean();` — закрываются только буферы, открытые внутри partial; буферы вызывающего не затрагиваются |
| Тест H (буфер вызывающего открыт до include) | `ob_get_level()` после исключения == уровню вызывающего; `ob_get_clean()` вызывающего вернул пустую строку — вывод partial в него не попал |
| Нормальный сценарий (A–E) | уровень буфера после include равен исходному (`ob_start`/`ob_get_clean` сбалансированы); `render()` в тесте вернул весь HTML секции |
| `setup_postdata() === false` (G) | `ob_start()` не вызывался (буфер не создаётся вовсе) |

---

## 8. Ограничения stub-тестирования (что НЕ проверено)

1. **Реальный WordPress-рендер не выполнялся.** Секция не подключена к реестру (`functions.php:32–36` — `inc/sections.php` не подключён; `single-yc_city.php` → legacy `page-templates/page-city.php`); `post_content` пуст у всех 20 городов. Проверка — только изолированный stub (не WordPress-рендер).
2. **Реальные `setup_postdata()` / `the_content()` / `wp_reset_postdata()` не вызывались** — в stub они подменены (эмуляция установки 9 глобальных, эмиссия `post_content`, счётчик reset). Поведение ядра WP 7.2 (9 глобальных, отсутствие установки `$GLOBALS['post']`, `reset_postdata`) изучено по исходникам и эмпирически на этапе 3-04.5.7.1, но не проверялось в связке с самим partial на реальной странице.
3. **Хуки `the_post` / фильтры `the_content` (do_blocks, do_shortcode, wpautop и т.д.)** в stub не выполняются → реальная разметка Kadence Blocks и обработка `[yk_cta_button]` не проверены.
4. **`authordata = false`** (автор отсутствует) — эмулировалось только значение `false` в stub; реальные `WP_User`/`false` в связке не проверялись.
5. **Исключения из реальных фильтров** не воспроизводились — проверено только искусственное `RuntimeException` из заглушки `the_content()`.
6. **`ob_*` в реальном окружении** (Kadence/плагины, буферизация PHP-FPM) не проверялись.
7. **Визуальное отображение** не проверялось: CSS `.yk-content-zone`/`.yk-content` в `main.css` отсутствуют (CSS-этап отдельно).

---

## 9. Подтверждение: изменён только разрешённый PHP-файл и отчёт

- **Создан 1 PHP-файл:** `template-parts/city/content-zone.php` (4 587 Б, 131 строка, mtime 22:48:51).
- Проверка по mtime за 30 минут: в `kadence-child` изменён только `content-zone.php`; `functions.php`, `inc/*`, другие partials, `assets/*`, `style.css`, `page-templates/*` — без изменений; плагин `kurier-calculator` — без изменений.
- `inc/sections.php`, `inc/acf-schema.php`, `inc/template-tags.php`, `functions.php` — не изменялись; реестр не подключался; partial к шаблону не подключался.
- БД, ACF, настройки WordPress, контент — не изменялись (stub-тесты WordPress не загружали; SQL не выполнялся).
- Создан отчёт: `Референс\STAGE3_04_5_7_2_CONTENT_ZONE_IMPLEMENTATION_REPORT.md`.
- Временные файлы (`%TEMP%\yk3572_t.php`, логи) удалены.

---

## 10. Изменённые файлы

| Файл | Статус |
|---|---|
| `wp-content/themes/kadence-child/template-parts/city/content-zone.php` | создан — 4 587 Б, 131 строка |
| `Референс\STAGE3_04_5_7_2_CONTENT_ZONE_IMPLEMENTATION_REPORT.md` | создан (этот отчёт) |

**Останавливаюсь.** Partial не подключён к шаблону/реестру; наполнение `post_content` не выполнялось; следующий этап — по отдельному заданию.



