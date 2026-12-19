# STAGE3_04_5_2_4_CALCULATOR_IMPLEMENTATION_REPORT.md — реализация partial калькулятора

**Этап:** 3-04.5.2.4 — реализация `template-parts/city/calculator.php`.
**Дата:** 18.12.2026.
**Изменённый файл:** `wp-content/themes/kadence-child/template-parts/city/calculator.php` (заглушка 227 Б → 8 583 Б).
**Созданный файл:** этот отчёт.
Другие файлы (включая `hero.php`, `inc/sections.php`, `inc/template-tags.php`, `inc/affiliate.php`, плагин калькулятора, CSS/JS, ACF, БД, настройки WordPress) **не изменялись**; partial к реестру/шаблонам не подключался.

---

## 1. Что реализовано

Полноценный partial секции «Калькулятор» по согласованным решениям `STAGE3_04_5_2_2_CALCULATOR_EDITORIAL_DECISIONS.md` (D-CALC-01…D-CALC-08), `STAGE3_04_5_2_0` (§8–§9), `STAGE3_04_5_2_1` (тексты/формула), `STAGE3_04_5_2_3` (READY) и `DESIGN_SYSTEM_SPEC.md` §7.3/§7.13/§7.16/§7.1:

- PHP-часть: контракт `$args['post']` + guard'ы, проверка шорткода `yandex_calc`, один вызов `do_shortcode`, защита от пустого/сырого вывода, внешний мобильный CTA через `[yk_cta_button]`, H2 с fallback, согласованные тексты;
- разметка: `section#calc.yk-section.yk-calc-section` → `.yk-container.yk-container--wide` → `.yk-section-head` (`h2.yk-section-head__title`, `p.yk-section-head__lead`) → `.yk-calc-shell` → предупреждение (`.yk-callout.yk-callout--warn > .yk-callout__text`) → виджет → `.yk-cta.yk-calc-mobile-cta` → «Как читать результат» → методика (4 подраздела) → `.yk-calc-note`.

## 2. Полный путь к файлу

`C:\Users\user\Local Sites\ya-kurier\app\public\wp-content\themes\kadence-child\template-parts\city\calculator.php`
Размер 8 583 Б, 157 строк, mtime 18.12.2026 17:11:08.

## 3. Использованные функции и механизмы проекта

| Механизм | Использование |
|---|---|
| `do_shortcode()` / `shortcode_exists()` (WP) | один вызов `[yandex_calc city="{post_title}"]`; один вызов `[yk_cta_button text="Оставить заявку"]`; проверки существования шорткодов |
| Плагин `kurier-calculator` | не изменялся; используется только шорткод `yandex_calc` (его HTML/CSS/JS выводятся как есть) |
| `inc/affiliate.php` | не изменялся; `[yk_cta_button text="Оставить заявку"]` — активная `<a>` при валидном `yk_workle_url`, иначе неактивный `<span class="yk-cta-btn … yk-cta-btn--disabled" aria-disabled="true">` (без `<a>`/`href`) |
| `yk_city_field( 'city_name_prepositional', $city->ID )` (`inc/template-tags.php:113`) | получение предложного падежа для H2 (с fallback при пустом значении / отсутствии helper'а) |
| `esc_html()`, `esc_attr()` | экранирование: все тексты — `esc_html`; атрибут `city` — `esc_attr`. Собственных URL в partial нет (`esc_url()` не вызывается): ссылки формируют плагин калькулятора и `inc/affiliate.php` |
| Контракт D-3 (`STAGE3_04_4_2`) | `$args['post']` — единственный источник; глобальный `$post` не используется |

*Примечание:* динамические значения: `$city_name` (в `esc_attr` шорткода и в H2 через `esc_html`), `$prepositional` (в H2 через `esc_html`), строки текстов (`esc_html`), выводы шорткодов — доверенный HTML плагина/affiliate (без повторного экранирования).

## 4. Guards и проверка наличия шорткода

```php
if ( ! defined( 'ABSPATH' ) ) { exit; }

$city = ( isset( $args['post'] ) && ( $args['post'] instanceof WP_Post ) ) ? $args['post'] : null;
if ( ! $city || ! isset( $city->post_type ) || 'yc_city' !== $city->post_type ) { return; }

$city_name = isset( $city->post_title ) ? trim( (string) $city->post_title ) : '';
if ( '' === $city_name ) { return; }

if ( ! function_exists( 'shortcode_exists' ) || ! shortcode_exists( 'yandex_calc' ) || ! function_exists( 'do_shortcode' ) ) { return; }

$calc_html = do_shortcode( '[yandex_calc city="' . esc_attr( $city_name ) . '"]' );
if ( ! is_string( $calc_html ) || '' === trim( $calc_html ) || false !== strpos( $calc_html, '[yandex_calc' ) ) { return; }
```
- `ABSPATH`, `WP_Post`, `yc_city`, непустой `post_title` — иначе `return` (пустой тайтл привёл бы к молчаливой подстановке «Москвы» плагином, стр. 670–672/1064);
- нет `shortcode_exists('yandex_calc')` → секция не выводится, `do_shortcode` не вызывается (текст `[yandex_calc]` не появится);
- результат шорткода пустой/не строка/содержит `[yandex_calc` (страховка) → `return` (пустая оболочка не выводится);
- реестр (`inc/sections.php:52`, `207–209`) дополнительно проверяет `shortcode_exists('yandex_calc')` в `has_data` — двойная защита;
- CTA-шорткод проверяется отдельно: если `[yk_cta_button]` не зарегистрирован или вернул пусто/сырой текст — блок `.yk-cta.yk-calc-mobile-cta` не выводится, остальная секция остаётся.

---

## 5. H2, предупреждение, CTA и методика

### H2 (D-CALC-01)
```php
$prepositional = function_exists( 'yk_city_field' ) ? yk_city_field( 'city_name_prepositional', $city->ID ) : '';
$prepositional = is_string( $prepositional ) ? trim( $prepositional ) : '';

$heading = ( '' !== $prepositional )
    ? sprintf( 'Калькулятор дохода курьера в %s', $prepositional )
    : sprintf( 'Калькулятор дохода курьера в городе %s', $city_name );
```
- заполнено `city_name_prepositional` → «Калькулятор дохода курьера в Москве»;
- пусто → «Калькулятор дохода курьера в городе Москва»;
- выводится через `esc_html()` в `<h2 class="yk-section-head__title">`; склонение не выполняется.

### Предупреждение (D-CALC-03, уточнённая формулировка)
> В городах, где в калькуляторе задана реферальная надбавка, итоговая сумма по умолчанию включает её расчёт за одного приглашённого. Поэтому результат не равен исключительно оплате за выполненные доставки. Количество приглашений можно изменить в калькуляторе.

Размещено **до** вывода шорткода: `<div class="yk-callout yk-callout--warn"><div class="yk-callout__text">…</div></div>`; выводится через `esc_html()`.

### CTA (O-9, DS §7.3)
- внешний блок: `<div class="yk-cta yk-calc-mobile-cta">` с `do_shortcode( '[yk_cta_button text="Оставить заявку"]' )` — под виджетом, перед пояснением;
- состояние кнопки определяет `inc/affiliate.php`: при настроенном `yk_workle_url` — `<a … rel="nofollow sponsored noopener" target="_blank">`, при пустом — `<span class="yk-cta-btn … yk-cta-btn--disabled" aria-disabled="true">` без `<a>`/`href`;
- при отсутствии шорткода `yk_cta_button` (или пустом/сыром выводе) блок CTA не выводится — секция остаётся;
- внутренний CTA плагина (`calc-btn`) не изменялся.

### Методика и тексты (D-CALC-02/04/05/06)
- `.yk-section-head__lead` — D-CALC-02 (дословно);
- `<h3>Как читать результат</h3>` + список из 3 пунктов (D-CALC-04, формулировки по заданию этапа);
- `<h3>Как рассчитывается результат</h3>` — два абзаца (D-CALC-05.1; во втором — «в городах, где в калькуляторе задана такая надбавка», согласовано с уточнённым D-CALC-03);
- `<h3>Что не входит в расчёт</h3>` — 5 пунктов (D-CALC-05.2);
- `<h3>От чего зависит результат</h3>` — 4 пункта + отдельная строка про фактическую загруженность смены и другие факторы вне расчёта (D-CALC-05.3);
- `<h3>Какие данные используются</h3>` — «Ставки — из данных партнёрской программы (это не официально опубликованные тарифы сервиса).» (D-CALC-05.4);
- `<p class="yk-calc-note">` — D-CALC-06 (дословно); плагиновый `.note-text` не дублируется;
- списки — `<ul class="yk-list yk-list--bullets">` / `<li class="yk-list__item">`; все тексты через `esc_html()`.

---

## 6. Результаты проверок

| № | Проверка | Результат |
|---|---|---|
| 1 | `php -l template-parts/city/calculator.php` | **No syntax errors detected** |
| 2 | Контракт `$args['post']` (stub) | `no_args=0`, `post_missing=0`, `stdClass=0`, `page=0`, `empty_title=0` байт вывода |
| 3 | Guard'ы | при невалидном входе — тихий `return`; при пустом `post_title` — `return` |
| 4 | Один `id="calc"` | в файле `id="calc"` — **1**; в выводе stub: `id_calc=1` |
| 5 | Один вызов `[yandex_calc]` | в файле один `do_shortcode` с `[yandex_calc …]` (второй `do_shortcode` — только `[yk_cta_button …]`); в выводе stub виджет (`calc-yandex-eda`) — **1**; зафиксированные вызовы: `call0: [yandex_calc city="…"]`, `call1: [yk_cta_button text="Оставить заявку"]` |
| 6 | Порядок элементов | stub: `warning_before_widget=yes`; порядок: H2 → lead → warning → виджет → CTA → «Как читать результат» → 4 подраздела методики → дисклеймер; `<h3>` — 5, пунктов списков — 12 (3 + 5 + 4) |
| 7 | Классы дизайн-системы | 17 классов: `yk-section`, `yk-calc-section`, `yk-container`, `yk-container--wide`, `yk-section-head`, `yk-section-head__title`, `yk-section-head__lead`, `yk-calc-shell`, `yk-callout`, `yk-callout--warn`, `yk-callout__text`, `yk-cta`, `yk-calc-mobile-cta`, `yk-list`, `yk-list--bullets`, `yk-list__item`, `yk-calc-note` — все из DS (spec §7.1/§7.3/§7.13/§7.16; preview — `.yk-list*`); новых классов нет |
| 8 | Экранирование | stub `bad_title` (`post_title = <b>Москва</b>`): H2 = `…в городе &lt;b&gt;Москва&lt;/b&gt;`, сырого `<b>` нет; тексты — `esc_html()`, атрибут `city` — `esc_attr()` |
| 9 | Запрещённые формулировки/числа | «в месяц» — 0, «за месяц» — 0, «зарплат» — 0, «средн» — 0, «₽» — 0, чисел 695/556/445/133 440/173 440/40 000/90 000/215 000 — 0. Разрешённые: «тарифы сервиса» (1, в «не официально опубликованные тарифы сервиса»), «загруженность» (1, как фактор вне расчёта) |
| 10 | Отсутствие шорткода | stub `no_shortcode`: вывод **0 байт**, сырого `[yandex_calc` нет; `calc_empty` → 0 байт (пустая оболочка не создаётся) |
| 11 | CTA при пустом URL | stub `cta_disabled`: блок `.yk-cta.yk-calc-mobile-cta` есть, `<a>` внутри нет, есть `aria-disabled`; stub `cta_missing` (шорткода нет): блок CTA не выводится, секция рендерится; `href="#"`/пустых href в partial нет |
| 12 | Defensive-проверка `strpos($calc_html, '[yandex_calc')` | реальный вывод плагина не содержит литерал `[yandex_calc` (в плагине — только шапка-комментарий (4), `add_shortcode` (47), `shortcode_atts` (670)) → ложных срабатываний нет |
| 13 | H2 fallback/предложный | stub `ok` (пусто) → «…в городе Москва»; `prep_on` («Москве») → «…в Москве» |
| 14 | Прочие файлы | не изменялись (см. §8–§9) |


---

## 7. Что не удалось проверить (Local остановлен)

Сервисы Local (MySQL/nginx) остановлены: `wp-load.php` и HTTP недоступны. **Не выполнялись** реальные проверки WordPress:
- рендер partial с реальными `do_shortcode` (плагин калькулятора + `[yk_cta_button]`), реальным `yk_city_field()` и ACF-значениями городов;
- HTTP 200 для Москвы/Казани и сравнение HTML «до/после» (partial не подключён — по статике вывод сайта не меняется);
- фактическое состояние CTA при пустом `yk_workle_url` на живой странице (проверено только stub-эмуляцией вывода affiliate-шорткода);
- проверка логов PHP после рендера.

Вместо этого выполнены статические проверки и изолированные stub-тесты (см. §6); они **не заменяют** полноценную проверку WordPress. После запуска Local рекомендуется: рендер partial для Москвы/Казани с реальными шорткодами, проверка `id="calc"`/порядка/CTA в HTML, HTTP 200, логи.

---

## 8. Точный список изменённых файлов

| Файл | Изменение | Размер | Время изменения |
|---|---|---|---|
| `wp-content/themes/kadence-child/template-parts/city/calculator.php` | заглушка заменена реализацией partial | 227 → **8 583 Б** (157 строк) | 18.12.2026 17:11:08 |
| `Референс/STAGE3_04_5_2_4_CALCULATOR_IMPLEMENTATION_REPORT.md` | этот отчёт (новый файл) | — | 18.12.2026 |

---

## 9. Подтверждение, что остальные файлы не изменялись

- `template-parts/city/hero.php` — 5 449 Б, mtime 18.12.2026 15:12:28 (без изменений);
- `inc/sections.php` — 11 810 Б, 10:31:37; `inc/template-tags.php` — 14 133 Б, 0:52:32; `inc/affiliate.php`, `functions.php` — без изменений;
- плагин `kurier-calculator.php` — 100 177 Б, mtime 16.12.2026 23:15:49 (без изменений);
- `single-yc_city.php`, `page-templates/*`, CSS/JS, ACF-схема/значения, БД, настройки WordPress — не изменялись;
- partial **не подключён** к реестру/шаблонам: `functions.php` без `require inc/sections.php`, `yk_render_city_sections()` не вызывается; другие partials не тронуты.

---

**Статус:** этап 3-04.5.2.4 выполнен. Останавливаюсь и жду согласования следующего этапа.

