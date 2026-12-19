# STAGE3_04_5_6_1_P4_FINAL_TEXT_CORRECTION_REPORT.md — финальная редакционная корректировка ссылки

- **Этап:** 3-04.5.6.1-P4
- **Дата/время:** 18.12.2026, ~22:10 (локальное)
- **Изменённый файл:** `wp-content/themes/kadence-child/template-parts/city/steps.php` (единственный) — 10 661 Б → **10 657 Б**; 174 строки; mtime 22:07:44.
- **Итог:** убраны кавычки-ёлочки вокруг текста ссылки в московском предложении; текст ссылки — `Условия и требования`; `esc_url()` / `esc_html()`, условие доступности `conditions`, все прочие тексты, структура, классы, ID, CTA и логика — без изменений. PHP lint — OK; stub-тесты: **main 31/31 PASS**, **no_fn 4/4 PASS**.

---

## 1. Точный diff

Файл `steps.php`, строки 101–103 (единственный изменённый участок):

```diff
-101:         $slots_text_html = esc_html( 'После допуска выбирайте слоты в приложении и выходите на доставки. Виды слотов и лимиты — в разделе «' )
+101:         $slots_text_html = esc_html( 'После допуска выбирайте слоты в приложении и выходите на доставки. Виды слотов и лимиты — в разделе ' )
 102:             . '<a href="' . esc_url( '#conditions' ) . '">' . esc_html( 'Условия и требования' ) . '</a>'
-103:             . esc_html( '».' );
+103:             . esc_html( '.' );
```

- Удалены только символы `«` и `»` (по одному в строках 101 и 103). Размер уменьшился на 4 байта (2 символа × 2 байта UTF-8).
- Строка 102 (сборка ссылки с `esc_url( '#conditions' )` и `esc_html( 'Условия и требования' )`) **не изменялась**.
- Проверка «старый файл + ровно эти две замены == фактический файл»: `expected_equals_actual=True`; число строк до/после — 174/174. Иных изменений нет.

---

## 2. Фактический вывод (stub-рендер, Москва + `conditions` доступна)

```
После допуска выбирайте слоты в приложении и выходите на доставки. Виды слотов и лимиты — в разделе <a href="#conditions">Условия и требования</a>.
```

- ссылка ровно одна: `<a href="#conditions">`;
- текст ссылки — `Условия и требования` (без кавычек);
- кавычек-ёлочек вокруг ссылки нет; предложение завершается точкой после `</a>`;
- двойного экранирования нет (`&lt;a`, `&quot;` — 0 вхождений).

---

## 3. Результаты проверок

### 3.1 PHP lint
```
No syntax errors detected in C:\Users\user\Local Sites\ya-kurier\app\public\wp-content\themes\kadence-child\template-parts\city\steps.php
```

### 3.2 Stub-тесты (без WordPress; БД/ACF не затрагивались)
Метод: `%TEMP%\yk3561p4_t.php` — `ABSPATH`, заглушки `WP_Post`, `esc_html/esc_attr/esc_url`, `shortcode_exists`, `do_shortcode` → `CTA-STUB`, карта `yk_city_section_is_enabled`; второй прогон `no_fn` — функция не определена.
Итог: **main 31/31 PASS; no_fn 4/4 PASS.**

| № (задание) | Проверка | Результат |
|---|---|---|
| 1 | PHP lint | ✔ |
| 2 | Москва + `conditions` включена | ✔ — `<a ` ×1; `<a href="#conditions">`; текст ссылки `Условия и требования`; фраза `Виды слотов и лимиты — в разделе <a href="#conditions">Условия и требования</a>.`; `«<a`, `</a>»`, `«Условия и требования»` — 0; «После допуска…» и остальной текст на месте |
| 3 | Москва + `conditions` выключена | ✔ — `<a `/`href=` — 0; «Условия и требования»/«Виды слотов» — 0; «После допуска выбирайте слоты в приложении и выходите на доставки.» сохранено |
| 4 | Другие города (Казань) | ✔ — `<a ` — 0; «Условия и требования»/«Виды слотов»/«КИС»/«Москв»/«допуск» — 0; общий текст слота с точкой; вывод при `conditions` вкл./выкл. идентичен |
| 5 | Прочие участки совпадают с версией до правки | ✔ — `expected_equals_actual=True`; 174 строки; изменены только 2 символа (`«`, `»`) |
| Доп. | Регрессии | ✔ — 4/3 шага, один `id="steps"`, 6 пунктов КИС-списка, callout (`yk-callout` без модификаторов и иконки), CTA (`CTA-STUB`), порядок шагов, три завершающие точки; нет `16+`, `13%`, `₽`, `<h1>` |

### 3.3 Лог MAIN (31/31)
```
--- 1: Moscow, conditions ON ---
PASS  1 steps=4
PASS  1 one <a> only
PASS  1 href=#conditions
PASS  1 link text exact
PASS  1 phrase without guillemets
PASS  1 no guillemets around link
PASS  1 rest of sentence intact
PASS  1 no double escaping
PASS  1 id steps once
PASS  1 KIS + 6 items
PASS  1 callout + CTA
--- 2: Moscow, conditions OFF ---
PASS  2 no link
PASS  2 no reference
PASS  2 short text kept
PASS  2 steps=4
--- 3: Kazan ---
PASS  3 steps=3
PASS  3 no link
PASS  3 no Moscow phrase
PASS  3 common slots text
PASS  3 dots intact
PASS  4 Kazan OFF identical
--- 5: invalid contract ---
PASS  5 no args -> empty
PASS  5 empty array -> empty
PASS  5 stdClass -> empty
PASS  5 WP_Post page -> empty
--- 6: regressions ---
PASS  6 no h1
PASS  6 only one id attribute
PASS  6 link only Moscow+conditions
PASS  6 callout base only
PASS  6 no 16+/13%/ruble
PASS  6 steps order preserved
SUMMARY pass=31 fail=0
```

### 3.4 Лог NO_FN (4/4)
```
--- NO_FN ---
PASS  no_fn Moscow steps=4
PASS  no_fn no link
PASS  no_fn no reference
PASS  no_fn dopusk kept
SUMMARY pass=4 fail=0
```

---

## 4. Перечень изменённых файлов

| Файл | Статус |
|---|---|
| `wp-content/themes/kadence-child/template-parts/city/steps.php` | − `«` / `»` вокруг ссылки (строки 101, 103); 10 661 → 10 657 Б |
| `Референс/STAGE3_04_5_6_1_P4_FINAL_TEXT_CORRECTION_REPORT.md` | создан (этот отчёт) |

Иные файлы не изменялись: `conditions.php` (14 279 Б, mtime 21:49:25 — этап P2, якорь `id="conditions"` на строке 148 на месте), `inc/*`, `functions.php`, другие partials, CSS/JS, плагин, ACF/БД, настройки WordPress — без изменений. Реестр не подключался, интеграция шаблона не выполнялась. Временные файлы стаба удалены; резервная копия «до» — `%TEMP%\yk3561p4_steps_before.php`.

---

## 5. Ограничения (не проверено)
Реальный рендер WordPress (partial не подключён; реестр не подключён), реальный `yk_city_section_is_enabled()` в WP, реальный вывод `[yk_cta_button]` (в стабе подменён), визуальное отображение (CSS `.yk-step*` и др. ещё не перенесены). Stub-тесты не являются WordPress-рендером.

**Останавливаюсь.**
