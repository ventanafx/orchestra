# STAGE3_04_5_6_1_P3_STEPS_ANCHOR_LINK_REPORT.md — завершение Q5: ссылка на `#conditions`

- **Этап:** 3-04.5.6.1-P3
- **Дата/время:** 18.12.2026, ~22:05 (локальное)
- **Изменённый файл:** `wp-content/themes/kadence-child/template-parts/city/steps.php` (единственный) — 10 111 Б → **10 661 Б**; 166 → 174 строки; mtime 21:56:18.
- **Итог:** Q5 закрыт. В московской версии при доступной секции `conditions` отсылка выводится как ссылка `<a href="#conditions">Условия и требования</a>`; при недоступной секции фраза отсутствует; у остальных городов — прежний общий текст. PHP lint — OK; stub-тесты: **main 37/37 PASS**, **no_fn 4/4 PASS**.

---

## 1. Фактическое состояние до правки

| Объект | Состояние |
|---|---|
| `conditions.php:148` | `<section class="yk-section yk-conditions" id="conditions">` — якорь `conditions` присутствует (добавлен на этапе P2) |
| Документ P2 | `STAGE3_04_5_6_1_P2_CONDITIONS_ANCHOR_DECISION.md` |
| `steps.php:96–110` | Московский текст слота — плоский текст: `$slots_text = $conditions_available ? 'После допуска … Виды слотов и лимиты — в разделе «Условия и требования».' : 'После допуска … доставки.';` |
| `steps.php:141` | `<p class="yk-step__text"><?php echo esc_html( $step['text'] ); ?></p>` |
| Прочие шаги | «Оставьте заявку», «Оформление по правилам сервиса», «Москва: регистрация в КИС «АРТ»» (6 пунктов), «Слоты и первые доставки» — не менялись |

---

## 2. Точный diff

Файл `steps.php`, изменены **два участка** (сравнение «старый + эти две замены» с фактическим файлом дало полное совпадение — `expected_matches_actual=True`).

### 2.1 Блок формирования текста слота (строки 98–118)

```diff
 if ( $is_moscow ) {
-    $slots_text = $conditions_available
-        ? 'После допуска выбирайте слоты в приложении и выходите на доставки. Виды слотов и лимиты — в разделе «Условия и требования».'
-        : 'После допуска выбирайте слоты в приложении и выходите на доставки.';
+    if ( $conditions_available ) {
+        $slots_text      = '';
+        $slots_text_html = esc_html( 'После допуска выбирайте слоты в приложении и выходите на доставки. Виды слотов и лимиты — в разделе «' )
+            . '<a href="' . esc_url( '#conditions' ) . '">' . esc_html( 'Условия и требования' ) . '</a>'
+            . esc_html( '».' );
+    } else {
+        $slots_text      = 'После допуска выбирайте слоты в приложении и выходите на доставки.';
+        $slots_text_html = '';
+    }
 } else {
-    $slots_text = 'Когда в приложении станут доступны слоты, выберите подходящее время и переходите к первым заказам.';
+    $slots_text      = 'Когда в приложении станут доступны слоты, выберите подходящее время и переходите к первым заказам.';
+    $slots_text_html = '';
 }
 
 $steps[] = array(
-    'title' => 'Слоты и первые доставки',
-    'text'  => $slots_text,
-    'items' => array(),
+    'title'     => 'Слоты и первые доставки',
+    'text'      => $slots_text,
+    'text_html' => $slots_text_html,
+    'items'     => array(),
 );
```

### 2.2 Вывод текста шага (строка 149, бывшая 141)

```diff
-<p class="yk-step__text"><?php echo esc_html( $step['text'] ); ?></p>
+<p class="yk-step__text"><?php echo ! empty( $step['text_html'] ) ? $step['text_html'] : esc_html( $step['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- text_html is built in this file from esc_html()/esc_url() parts; plain text is escaped by esc_html(). ?></p>
```

Иные строки файла не изменялись.

---

## 3. Реализация (как устроена ссылка)

- Ссылка формируется **только** для Москвы и только при доступной секции `conditions` (`$conditions_available = function_exists( 'yk_city_section_is_enabled' ) && yk_city_section_is_enabled( 'conditions', $city );` — без изменений с прошлых этапов).
- HTML собирается из экранированных частей: статический текст — `esc_html(...)`, URL — `esc_url( '#conditions' )`, текст ссылки — `esc_html( 'Условия и требования' )`; HTML-ссылка целиком через `esc_html()` **не** прогоняется.
- Шаги без ссылки используют прежний путь `esc_html( $step['text'] )`; ветка выбирается по непустому `$step['text_html']`.
- Новые функции/хуки/фильтры не добавлялись; использованы только `esc_html()` и `esc_url()`.
- Фактический HTML московского предложения (из stub-рендера):

```
После допуска выбирайте слоты в приложении и выходите на доставки. Виды слотов и лимиты — в разделе «<a href="#conditions">Условия и требования</a>».
```

Кавычки «…» сохранены как в утверждённом тексте; ссылкой является только название раздела — «Условия и требования» (без кавычек и без точки).

---

## 4. Результаты проверок

### 4.1 PHP lint
```
No syntax errors detected in C:\Users\user\Local Sites\ya-kurier\app\public\wp-content\themes\kadence-child\template-parts\city\steps.php
```

### 4.2 Stub-тесты (без WordPress)
Метод: `%TEMP%\yk3561p3_t.php` — `ABSPATH`, заглушки `WP_Post`, `esc_html/esc_attr/esc_url`, `shortcode_exists`, `do_shortcode` → `CTA-STUB`, карта `yk_city_section_is_enabled`; отдельный прогон `no_fn` (функция не определена). БД/ACF не затрагивались.
Итог: **main 37/37 PASS; no_fn 4/4 PASS.**

| № (задание §5) | Проверка | Результат |
|---|---|---|
| 1 | PHP lint | ✔ |
| 2 | Москва, conditions вкл.: ссылка ровно одна; `href="#conditions"`; текст ссылки «Условия и требования»; остальной текст предложения | ✔ — `<a ` ×1; `<a href="#conditions">`; `>Условия и требования</a>`; вся строка «После допуска … Виды слотов и лимиты — в разделе «<a href="#conditions">Условия и требования</a>».»; двойного экранирования нет (`&lt;a`, `&quot;` — 0) |
| 3 | Москва, conditions выкл.: ссылки нет; фраза об условиях/лимитах отсутствует; «После допуска…» сохранено | ✔ — `<a `/`href=` — 0; «Условия и требования»/«Виды слотов»/«в разделе» — 0; «После допуска выбирайте слоты в приложении и выходите на доставки.» есть |
| 4 | Казань: ссылки нет; московских формулировок нет; общий текст слота не изменён | ✔ — `<a ` — 0; «Условия и требования»/«Виды слотов» — 0; «КИС»/«Москв»/«допуск»/«портал» — 0; общий текст с точкой на месте (вывод при `conditions` вкл. и выкл. идентичен) |
| 5 | Регрессии: шаги 4/3; динамическая нумерация; один `id="steps"`; 6 пунктов московского списка; CTA и callout без изменений | ✔ — `<li class="yk-step">` 4 / 3; `yk-step__num` 1–4 / 1–3; `id="steps"` ×1; `yk-list__item` ×6; `CTA-STUB` и callout на месте, `yk-callout` без модификаторов/иконки; порядок шагов сохранён (`strpos`); три завершающие точки на месте |
| 6 | Якорь `conditions` в фактическом `conditions.php` | ✔ — `conditions.php:148`: `<section class="yk-section yk-conditions" id="conditions">` |

### 4.3 Лог MAIN (37/37)
```
--- 1: Moscow, conditions ON ---
PASS  1 steps=4
PASS  1 nums 1-4
PASS  1 one <a> only
PASS  1 href=#conditions
PASS  1 link text
PASS  1 full phrase with link
PASS  1 rest of sentence
PASS  1 no double escaping
PASS  1 id steps once
PASS  1 KIS title + 6 items
PASS  1 callout + CTA
--- 2: Moscow, conditions OFF ---
PASS  2 no link
PASS  2 no reference phrase
PASS  2 dopusk kept
PASS  2 steps=4
--- 3: Kazan, conditions ON ---
PASS  3 steps=3
PASS  3 no link
PASS  3 no reference
PASS  3 no Moscow wording
PASS  3 common slots unchanged
PASS  3 dots intact
PASS  3 id steps once
--- 4: Kazan, conditions OFF ---
PASS  4 identical to ON
--- 5: invalid contract ---
PASS  5 no args -> empty
PASS  5 empty array -> empty
PASS  5 stdClass -> empty
PASS  5 WP_Post page -> empty
--- 6: regressions ---
PASS  6 no h1
PASS  6 only one id attribute
PASS  6 no 16+ / 13% / ruble
PASS  6 no terms/dates/M17
PASS  6 callout base only
PASS  6 callout text intact
PASS  6 link only in Moscow+conditions
PASS  6 Moscow phrase without link when off
PASS  6 dots in Moscow too
PASS  6 steps order preserved
SUMMARY pass=37 fail=0
```

### 4.4 Лог NO_FN (4/4)
```
--- NO_FN ---
PASS  no_fn Moscow steps=4
PASS  no_fn no link
PASS  no_fn no reference
PASS  no_fn dopusk kept
SUMMARY pass=4 fail=0
```

---

## 5. Подтверждение: изменён только `steps.php`

- **Изменён один файл:** `template-parts/city/steps.php` (10 111 → 10 661 Б; 166 → 174 строки; 2 участка — §2).
- `conditions.php` **не изменялся** (14 279 Б, mtime 21:49:25 — этап P2; якорь на месте).
- Проверка по mtime: в окне этапа в `kadence-child` изменён только `steps.php`; `functions.php`, `inc/*`, другие partial'ы, `assets/*` — без изменений; плагин `kurier-calculator` — без изменений.
- БД, ACF (схема и значения), опции WordPress, записи — не изменялись (stub-рендер WordPress не загружал).
- Реестр не подключался; шаблоны не менялись; миграции не запускались.
- Временные файлы (`%TEMP%\yk3561p3_t.php`, `yk3561p3_dump.php`, логи) удалены; резервная копия «до» (`%TEMP%\yk3561p3_steps_before.php`) оставлена.

---

## 6. Оставшиеся ограничения реального рендеринга

1. **WordPress не запускался:** `steps.php` не подключён ни к `inc/sections.php` (реестр не подключён в `functions.php:32–36`), ни к `single-yc_city.php`/`page-templates/page-city.php` (legacy-шаблон). Фактический вывод секции на странице города не проверялся — только изолированный stub-рендер (не является WordPress-рендером).
2. **`yk_city_section_is_enabled()` в WordPress** пока отсутствует (реестр не подключён) → реально секция сейчас рендерится только legacy-шаблоном; при подключении реестра ссылка появится при доступной `conditions`.
3. **`[yk_cta_button]`** в стабе подменён (CTA-STUB); реальный вывод шорткода (активный `<a>` при заполненном `yk_workle_url` / `<span aria-disabled>` при пустом — сейчас URL пуст) не проверялся.
4. **Визуальное отображение** недоступно: CSS для `.yk-steps*`, `.yk-step*`, `.yk-list*`, `.yk-callout*` в `main.css` ещё нет (CSS-этап отдельно).
5. **Реальный клик по ссылке** (переход к секции `conditions`) проверится после сборки страницы с реестром; якорь в разметке `conditions.php` присутствует.

---

## Изменённые файлы

| Файл | Статус |
|---|---|
| `wp-content/themes/kadence-child/template-parts/city/steps.php` | Q5: ссылка `#conditions` + ветка `text_html` (10 111 → 10 661 Б; 166 → 174 строки) |
| `Референс/STAGE3_04_5_6_1_P3_STEPS_ANCHOR_LINK_REPORT.md` | создан (этот отчёт) |

**Q5 закрыт. Останавливаюсь; реестр не подключался, другие файлы не менялись.**

