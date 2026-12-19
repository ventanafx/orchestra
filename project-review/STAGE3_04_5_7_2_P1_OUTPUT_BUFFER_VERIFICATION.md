# STAGE3_04_5_7_2_P1_OUTPUT_BUFFER_VERIFICATION.md — проверка и корректировка output buffering в `content-zone.php`

- **Этап:** 3-04.5.7.2-P1
- **Дата/время:** 18.12.2026, ~23:10 (локальное)
- **Изменённый файл:** `wp-content/themes/kadence-child/template-parts/city/content-zone.php` (единственный) — 4 587 Б / 131 строка → **7 501 Б / 185 строк** (mtime 23:03:50).
- **Итог:** буферизация переписана так, чтобы корректно обрабатывать вложенные буферы, оставленные открытыми во время `the_content()`; собственный буфер идентифицируется по уровню + уникальному маркеру; чужие буферы (в т.ч. открытые до входа) не закрываются. PHP lint — OK; stub-тесты: **48/48 PASS**.
- **Прочее не менялось** (см. §6): контракт `$args['post']`, snapshot/restore 10 глобальных, отсутствие `wp_reset_postdata()`, HTML-структура, другие файлы.

---

## 1. Точная проблема

До корректировки код был таким (фрагмент, строки 90–98 старой версии):

```php
if ( $setup_ok && function_exists( 'the_content' ) ) {
    ob_start();
    the_content();
    $content_html = ob_get_clean();
    if ( ! is_string( $content_html ) ) {
        $content_html = '';
    }
    $has_content = ( '' !== trim( $content_html ) );
}
```

`ob_start()`/`ob_get_clean()` работают **только с верхним (последним открытым) буфером** стека. Если во время `the_content()` сторонний фильтр открывает свой буфер и не закрывает его, то:

1. `ob_get_clean()` закрывает **не наш**, а верхний вложенный буфер → `$content_html` содержит только содержимое вложенного буфера (потеря части HTML — содержимое нашего буфера остаётся ниже);
2. наш буфер остаётся открытым после выхода из partial → утечка буфера (весь последующий вывод шаблона попадает в него);
3. `$has_content` может стать `true` по фрагменту, и секция выведется с неполным содержимым;
4. при нескольких вложенных буферах — то же самое, многократно;
5. при исключении старый `while ( ob_get_level() > $buffer_level ) ob_end_clean();` мог зациклиться на не-удаляемом (non-removable) буфере.

---

## 2. Фактические изменения

Изменены два участка `content-zone.php` (полный diff — §3):

1. **PHPDoc (строки 26–37):** добавлено описание политики буферизации и ограничений PHP API (вместо строки «only output buffers created inside this partial are cleaned»).
2. **Блок вывода `the_content()` (строки 91–132) и `catch` (строки 134–149):**
   - до `ob_start()` зафиксирован `$buffer_level = ob_get_level()` (был и раньше, строка 81);
   - после `ob_start()`: `$own_level = ob_get_level()` (ожидается `$buffer_level + 1`) и уникальный **marker** `<!--yk-content-zone-{uniqid}-->`, записанный в собственный буфер;
   - после `the_content()`: вложенные буферы (уровень > `$own_level`) **сбрасываются (flush) в наш буфер** в порядке LIFO → содержимое попадает в наш буфер в исходном порядке (A + B + C); перед каждым `ob_end_flush()` проверяются флаги верхнего буфера (`PHP_OUTPUT_HANDLER_REMOVABLE | PHP_OUTPUT_HANDLER_FLUSHABLE`); при не-удаляемом буфере — цикл прерывается, чужие буферы не трогаются;
   - содержимое собственного буфера берётся через `ob_get_contents()` и **подтверждается маркером** (строка начинается с marker); только после этого вызывается `ob_end_clean()` (закрывается именно свой буфер), marker отрезается `substr()`, `$has_content` вычисляется по оставшемуся HTML;
   - если собственный буфер был закрыт/заменён вызываемым кодом (уровень не совпал, либо содержимое верхнего буфера не начинается с marker) — **ни один буфер не закрывается**, `$content_html` остаётся пустым, секция не выводится;
   - в `catch`: закрытие буферов выше `$buffer_level` выполняется только при наличии флагов `REMOVABLE | CLEANABLE`; при неудаче — `break` (без бесконечного цикла); исключение пробрасывается (`throw $e;`);
   - `finally` (восстановление 10 глобальных) — **без изменений**.

Не менялись: `$GLOBALS['post']`-логика и снимок 9 глобальных, проверки контракта `$args['post']`, ранний `return` при пустом `post_content`, проверка `setup_postdata()`, HTML-разметка секции, отсутствие `wp_reset_postdata()`.

---

## 3. Точный diff

```diff
@@ -24,6 +24,16 @@
  * restored exactly (unset() for keys that did not exist). wp_reset_postdata() is
  * NOT called: it restores to `$wp_query->post`, not to the previous context.
- * Restoration runs in `finally` (also on exceptions); only output buffers created
- * inside this partial are cleaned.
+ * Restoration runs in `finally` (also on exceptions).
+ *
+ * Output buffering: PHP exposes no buffer identifiers. The own buffer is tracked by
+ * its level ($buffer_level + 1) and confirmed by a unique content marker.
+ * Nested buffers left open by code called during the_content() are flushed into the
+ * own buffer (output order preserved, no content loss); nested buffers closed by the
+ * called code are fine. Buffers that existed before this partial (level <= entry
+ * level) are never closed or changed. If the own buffer was closed/replaced by the
+ * called code, or a non-removable nested buffer remains on top, no foreign buffer is
+ * closed: the partial emits nothing and leaves the stack as the called code left it
+ * (PHP API limitation). On exceptions only buffers opened above the entry level are
+ * cleaned, then the exception is re-thrown.
  *
  * NOTE: snapshot/restore covers the listed globals only. It is not a transaction
@@ -89,16 +99,60 @@ try {
 
     if ( $setup_ok && function_exists( 'the_content' ) ) {
-        ob_start();
-        the_content();
-        $content_html = ob_get_clean();
-        if ( ! is_string( $content_html ) ) {
-            $content_html = '';
+        /* PHP has no buffer identifiers. The own buffer is tracked by its level
+           ($buffer_level + 1) and confirmed by a content marker. Nested buffers
+           left open during the_content() are flushed into ours (output order kept);
+           buffers that existed below our entry level are never touched. */
+        $render_ready = false;
+
+        if ( ob_start() ) {
+            $own_level     = ob_get_level();
+            $buffer_marker = '<!--yk-content-zone-' . uniqid( '', true ) . '-->';
+            echo $buffer_marker; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- internal marker, stripped from the final HTML.
+            $render_ready = true;
+        }
+
+        if ( $render_ready ) {
+            the_content();
+
+            $own_ok = ( ( $buffer_level + 1 ) === $own_level );
+
+            /* Flush nested buffers left open by the called code into our own buffer. */
+            while ( $own_ok && ob_get_level() > $own_level ) {
+                $status = ob_get_status();
+                $flags  = ( is_array( $status ) && isset( $status['flags'] ) ) ? (int) $status['flags'] : 0;
+
+                if ( 0 === ( $flags & PHP_OUTPUT_HANDLER_REMOVABLE ) || 0 === ( $flags & PHP_OUTPUT_HANDLER_FLUSHABLE ) ) {
+                    $own_ok = false;
+                    break;
+                }
+                if ( ! ob_end_flush() ) {
+                    $own_ok = false;
+                    break;
+                }
+            }
+
+            if ( $own_ok && ob_get_level() === $own_level ) {
+                $raw = ob_get_contents();
+                if ( is_string( $raw ) && 0 === strpos( $raw, $buffer_marker ) ) {
+                    ob_end_clean(); // closes only our own buffer (confirmed by the marker)
+                    $content_html = substr( $raw, strlen( $buffer_marker ) );
+                    $has_content  = ( '' !== trim( $content_html ) );
+                }
+            }
         }
-        $has_content = ( '' !== trim( $content_html ) );
     }
 } catch ( \Throwable $e ) {
-    /* Clean only the buffers opened inside this partial (caller's buffer stays open). */
+    /* Clean only buffers opened inside this partial (the caller's buffer stays open).
+       Buffers that are not removable/cleanable cannot be closed: stop and rethrow. */
     while ( ob_get_level() > $buffer_level ) {
-        ob_end_clean();
+        $status = ob_get_status();
+        $flags  = ( is_array( $status ) && isset( $status['flags'] ) ) ? (int) $status['flags'] : 0;
+
+        if ( 0 === ( $flags & PHP_OUTPUT_HANDLER_REMOVABLE ) || 0 === ( $flags & PHP_OUTPUT_HANDLER_CLEANABLE ) ) {
+            break;
+        }
+        if ( ! ob_end_clean() ) {
+            break;
+        }
     }
     throw $e;
```

PHP lint: `No syntax errors detected in …content-zone.php` (PHP 8.5.12).

---

## 4. Результаты stub-тестов (без WordPress)

Метод: `%TEMP%\yk3572p1_t.php` — без загрузки WordPress; заглушки `WP_Post`, `setup_postdata()` (эмуляция 9 глобальных), `the_content()` (режимы: plain / nested1 / nested2 / nested_closed / own_closed / own_replaced / throw_nested / throw), `wp_reset_postdata()` (счётчик). Снимок — 10 переменных (`post` + 9) с учётом существования ключей. В каждом тесте открывался «буфер вызывающего» (`ob_start()`), кроме T8. БД/ACF не затрагивались.

**Итог: 48/48 PASS.**

| Тест | Сценарий | Результат |
|---|---|---|
| **T1** | обычный `the_content()` без вложенных буферов | нет исключения; уровень после include == уровню вызывающего (нет утечки); вывод — секция + контент; **marker не попал в HTML**; состояние 10 глобальных совпало; `wp_reset_postdata` не вызывался |
| **T2** | один вложенный буфер оставлен открытым | уровень == вызывающему (вложенный закрыт, утечки нет); присутствуют `CONTENT_A` и `CONTENT_B`; порядок **A < B**; секция ровно 1; marker отсутствует; состояние совпало |
| **T3** | несколько вложенных буферов (2) | уровень == вызывающему; `CONTENT_A`, `CONTENT_B`, `CONTENT_C`; порядок **A < B < C**; marker отсутствует; состояние совпало |
| **T4** | вложенный буфер закрыт самим вызываемым кодом (`ob_end_flush`) | уровень == вызывающему; A, B, C в порядке; состояние совпало |
| **T5** | собственный буфер закрыт вызываемым кодом (`ob_end_clean`) | нет исключения; уровень == вызывающему; секция **не выведена** (HTML нет); `AFTER_CLOSE` (вывод после закрытия нашего буфера) ушёл в буфер вызывающего — ожидаемо; marker не утёк; состояние совпало |
| **T6** | собственный буфер закрыт и заменён чужим буфером на том же уровне | **чужой буфер НЕ закрыт партиалом** (уровень = caller+1, содержимое `FOREIGN` на месте); секция не выведена; состояние совпало |
| **T7** | исключение при открытом вложенном буфере | исключение проброшено; собственный + вложенный буферы очищены (уровень == вызывающему); буфер вызывающего пуст (ничего не утекло); состояние совпало |
| **T8** | вызывающего буфера нет (уровень == BASE), обычный контент | старт на BASE; после include уровень == BASE (утечки нет). *Вывод намеренно ушёл в stdout тестового лога — это ожидаемое следствие отсутствия буфера вызывающего* |
| **T9** | `setup_postdata() === false` | вывод пуст; уровень == вызывающему (собственный буфер вообще не создавался); состояние совпало |
| **T10** | `$GLOBALS['post']` отсутствует + 2 вложенных буфера | вывод содержит A и C; состояние «до» == «после» (`post` остался отсутствующим); уровень == вызывающему |
| **ALL** | — | после всех тестов `ob_get_level() === BASE` (буферов не осталось) |

### 4.1 Лог
```
--- T1 plain ---
PASS  T1 no exception
PASS  T1 level == caller (no leak)
PASS  T1 output has section + content
PASS  T1 no marker in output
PASS  T1 state identical
PASS  T1 wp_reset_postdata not called
--- T2 one nested buffer left open ---
PASS  T2 no exception
PASS  T2 level == caller (nested closed, no leak)
PASS  T2 both parts present
PASS  T2 order A < B
PASS  T2 wrapper present once
PASS  T2 no marker
PASS  T2 state identical
--- T3 several nested buffers ---
PASS  T3 no exception
PASS  T3 level == caller (no leak)
PASS  T3 all parts present
PASS  T3 order A < B < C
PASS  T3 no marker
PASS  T3 state identical
--- T4 nested buffer closed by called code ---
PASS  T4 no exception
PASS  T4 level == caller
PASS  T4 all parts present
PASS  T4 order A < B < C
PASS  T4 state identical
--- T5 own buffer closed by called code ---
PASS  T5 no exception
PASS  T5 level == caller
PASS  T5 no section markup emitted
PASS  T5 post-close echo went to caller (expected)
PASS  T5 no marker leaked
PASS  T5 state identical
--- T6 own buffer replaced by foreign ---
PASS  T6 no exception
PASS  T6 foreign buffer NOT closed by partial
PASS  T6 foreign buffer content intact
PASS  T6 no section markup emitted
PASS  T6 state identical
--- T7 exception with nested buffer ---
PASS  T7 exception propagated
PASS  T7 own+nested buffers cleaned (level == caller)
PASS  T7 caller buffer empty, nothing leaked
PASS  T7 state identical
PASS  T8 start level == BASE
<section class="yk-section yk-content-zone"> … T8-PLAIN … </section>
PASS  T8 no buffer leak without caller buffer
--- T9 setup_postdata false ---
PASS  T9 no output
PASS  T9 level == caller
PASS  T9 state identical
--- T10 post absent + two nested buffers ---
PASS  T10 output present
PASS  T10 state identical (post stays absent)
PASS  T10 level == caller
PASS  ALL buffers closed at the end (no leak)
SUMMARY pass=48 fail=0
```

---

## 5. Ограничения PHP output buffering (и как они учтены)

Проверено на локальном PHP 8.5.12; API `ob_*` одинаково ведёт себя и в PHP 7.2+.

1. **Нет идентификаторов буферов.** PHP не предоставляет handle/ID буфера: доступны только `ob_get_level()`, `ob_get_status()` (метаданные: `name`, `type`, `flags`, `level`, `chunk_size`, `buffer_size`, `buffer_used`), а закрыть/прочитать можно **только верхний** буфер (`ob_get_contents()`, `ob_end_clean()`, `ob_end_flush()`). «Наш» буфер поэтому идентифицируется комбинированно: уровень (`$buffer_level + 1`) **+** уникальный маркер в начале содержимого (`<!--yk-content-zone-…-->`), который потом отрезается. Это не криптографическая гарантия, но надёжно отличает наш буфер от чужого, открытого на том же уровне.
2. **Нельзя читать буфер «под» вложенными.** Пока сверху лежат чужие буферы, `ob_get_contents()` вернёт содержимое верхнего, а не нашего. Единственный корректный путь — **flush** вложенных буферов в наш (`ob_end_flush()` в цикле) — это закрывает буферы, открытые во время `the_content()` (внутри partial), но сохраняет их вывод в правильном порядке. Буферы, существовавшие до входа (уровень ≤ `$buffer_level`), не затрагиваются.
3. **Флаги буфера.** `ob_end_flush()`/`ob_end_clean()` работают только для буферов с флагами `PHP_OUTPUT_HANDLER_REMOVABLE` (+`FLUSHABLE`/`CLEANABLE`). Некоторые обработчики создают non-removable буфер — тогда его нельзя закрыть. Код проверяет `ob_get_status()['flags']` до вызова и **прерывает** цикл (нет бесконечного цикла и нет попытки закрыть чужой буфер). В таком патологическом случае наш буфер остаётся под ним (PHP API не позволяет до него добраться, не трогая чужой) — partial ничего не выводит; это документировано в PHPDoc.
4. **Собственный буфер может быть закрыт вызываемым кодом.** Тогда его содержимое потеряно или ушло в поток вызывающего; partial не пытается ничего восстановить и **не выводит секцию** (T5). Если вызываемый код закрыл наш буфер и открыл свой на том же уровне — маркер не совпадёт, и мы **не закрываем чужой буфер** (T6).
5. **Исключения.** `catch` очищает только буферы выше `$buffer_level` (с проверкой флагов) и пробрасывает исключение; `finally` восстанавливает 10 глобальных. Буферы вызывающего шаблона не закрываются (T7, T8).
6. **Маркер.** В нормальном сценарии в итоговый HTML не попадает (T1–T4, T10 — проверено). Если сторонний код сам «сливает» наш буфер (закрывает его `ob_end_flush`), маркер может попасть в его вывод — это следствие действий стороннего кода, а не partial (в T1–T4, где вложенные буферы сбрасываются корректно, маркер отрезается до вывода).

> Оговорка: stub-тесты не являются WordPress-рендером. Реальные фильтры `the_content()` (do_blocks, do_shortcode и др.) и их поведение с буферами не проверялись; реальный рендер — после подключения реестра и наполнения `post_content`.

---

## 6. Подтверждение: изменён только `content-zone.php`

- **Изменён 1 файл:** `template-parts/city/content-zone.php` (4 587 Б / 131 строка → 7 501 Б / 185 строк; изменены docblock и блок буферизации; логика контракта, snapshot/restore, HTML не менялись).
- `conditions.php`, `steps.php`, другие partials, `inc/*`, `functions.php`, `assets/*`, шаблоны — без изменений (проверка по mtime); плагин `kurier-calculator` — без изменений.
- Реестр не подключался, partial к шаблону не подключался; ACF, БД, `post_content`, настройки WordPress — не изменялись.
- Создан отчёт: `Референс\STAGE3_04_5_7_2_P1_OUTPUT_BUFFER_VERIFICATION.md`.
- Временные файлы (`%TEMP%\yk3572p1_t.php`, лог, diff) удалены; резервная копия версии «до» (`%TEMP%\yk3572p1_before.php`) оставлена (вне проекта).

---

## 7. Изменённые файлы

| Файл | Статус |
|---|---|
| `wp-content/themes/kadence-child/template-parts/city/content-zone.php` | изменён — буферизация + docblock; 131 → 185 строк |
| `Референс\STAGE3_04_5_7_2_P1_OUTPUT_BUFFER_VERIFICATION.md` | создан (этот отчёт) |

**Останавливаюсь.** Следующие этапы не начинались; жду проверки.



