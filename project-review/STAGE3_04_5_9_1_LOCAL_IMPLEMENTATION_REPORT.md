# STAGE 3-04.5.9.1 — Отчёт о реализации partial `local.php`

Дата: 2026-12-19.
Основание: задание этапа 3-04.5.9.1; `STAGE3_04_5_9_0_LOCAL_IMPLEMENTATION_READINESS.md`; согласованные решения Q1–Q10.

## 1. Изменённые файлы

| Файл | До | После | Примечание |
|---|---|---|---|
| `wp-content/themes/kadence-child/template-parts/city/local.php` | 223 Б, 10 строк (заглушка) | 4501 Б, 106 строк | единственный изменённый PHP-файл |
| `Референс/STAGE3_04_5_9_1_LOCAL_IMPLEMENTATION_REPORT.md` | — | создан | этот отчёт |

Подтверждение, что больше ничего не менялось:
- самый свежий файл в `inc/` — `sections.php` (2026-12-18 10:31), в `plugins/` — `kurier-calculator/kurier-calculator.php` (2026-12-16 23:15) — оба не изменялись в этом этапе;
- `formats.php`, `conditions.php`, `audience.php`, `content-zone.php`, `steps.php`, `functions.php`, `inc/*`, CSS/JS не изменялись;
- ACF-схема и значения ACF, БД, настройки WordPress — не изменялись (никаких записей, SQL-операций, обновлений через админку).

## 2. Контракт partial (сохранён)

```php
defined( 'ABSPATH' ) || exit;

$city = null;
if ( isset( $args ) && is_array( $args ) && isset( $args['post'] ) && $args['post'] instanceof WP_Post ) {
    $city = $args['post'];
}
if ( ! $city || ! isset( $city->post_type ) || 'yc_city' !== $city->post_type ) {
    return;
}
```

- единственный источник города — `$args['post']`;
- глобальный `$post` не используется;
- запросов к БД нет; прямых вызовов ACF нет (только helpers темы);
- новых функций, хуков, фильтров, якорей нет;
- нарушение контракта → пустой вывод (без HTML и предупреждений).

## 3. Реализация 8A и 8B

### 8A — `city_local_requirements`

```php
$local_html = function_exists( 'yk_city_field_html' ) ? yk_city_field_html( 'city_local_requirements', $city->ID ) : '';
$has_html   = is_string( $local_html ) && '' !== trim( $local_html );
```

- HTML поступает только через существующий helper `yk_city_field_html()` (внутри — `wp_kses_post()`);
- выводится без повторного экранирования (строка помечена `phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped` с пояснением);
- собственный H2 для 8A не добавляется — H2/H3 находятся внутри HTML поля (Q2=A);
- отсутствующий helper трактуется как «8A пусто».

### 8B — четыре списка

```php
$list_fields = array(
    'city_features'      => 'Особенности города',
    'popular_areas'      => 'Популярные районы',
    'transport_features' => 'Особенности транспорта',
    'local_examples'     => 'Местные примеры',
);
```

- порядок зафиксирован: как в ACF-схеме (`group_yk_city_local`), в `yk_city_has_local_data()` и в DS §7.8;
- H3 — метка поля ACF;
- чтение: `yk_city_lines( yk_city_field( $field_name, $city->ID ) )`;
- пустые строки отбрасываются helper'ом `yk_city_lines()`; содержимое пунктов не переписывается;
- каждый пункт экранируется `esc_html()`;
- разметка списка — `ul.yk-list.yk-list--bullets` / `li.yk-list__item` (как в `audience.php` и `calculator.php`);
- пустое поле → блок (H3 + список) не выводится;
- при отсутствии `yk_city_field` или `yk_city_lines` 8B считается пустым (без ошибок).

## 4. Три сценария отображения

| Сценарий | Условие | Вывод |
|---|---|---|
| A | 8A не пусто | `section.yk-section.yk-local` → `.yk-container` → HTML 8A (собственный H2 не добавляется) → затем непустые блоки 8B |
| B | 8A пусто, есть 8B | тот же каркас → `h2` «Особенности работы курьером в вашем городе» (один раз) → непустые блоки 8B |
| C | 8A пусто и все четыре списка пусты | `return` до разметки: полностью пустой вывод (нет `<section>`, H2, контейнера, списков) |

Дополнительно:
- при наличии обоих источников порядок — сначала 8A, потом 8B;
- второй H2 не создаётся;
- `local_faq_*` (Q4=A), `city_data_verified` (Q10=A), `.yk-local__fact` (Q5=A) не выводятся;
- собственных `id`/якорей нет (Q6=A); ссылок, CTA, иконок нет;
- `.yk-local__grid`, `.yk-local__block`, `.yk-local__fact`, `.yk-local-faq` не используются.

## 5. Итоговая HTML-структура

```html
<section class="yk-section yk-local">
    <div class="yk-container">

        <!-- сценарий A: HTML 8A как есть (с H2/H3 из поля)
             сценарий B: <h2>Особенности работы курьером в вашем городе</h2> -->

        <h3>Особенности города</h3>
        <ul class="yk-list yk-list--bullets">
            <li class="yk-list__item">…</li>
        </ul>

        <!-- аналогично для остальных непустых из четырёх полей -->

    </div>
</section>

## 6. Проверки

### 6.1. PHP lint

```
No syntax errors detected in …\template-parts\city\local.php
```

### 6.2. Изолированные stub-тесты (временный скрипт вне проекта, удалён)

Режим `full` — **37 PASS / 0 FAIL**:

| Блок | Проверки |
|---|---|
| Контракт | C1 нет `$args`; C2 пустой массив; C3 `post` не объект; C4 `stdClass` вместо `WP_Post`; C5 неверный `post_type` — во всех случаях вывод пустой |
| Сценарий C | C6 всё пусто → пустой вывод; C7 список только из пробелов/табуляции → пустой вывод |
| Сценарий A | A1 `section.yk-section.yk-local` + `.yk-container`; A2 HTML 8A выведен как есть (его H2 сохранён); A3 ровно один H2; A4 без 8B нет H3; A5 собственного заголовка «в вашем городе» нет |
| Сценарий A+B | AB1 один H2; AB2 два H3; AB3 8A раньше блоков 8B; AB4/AB5 метки «Особенности города» / «Местные примеры»; AB6 пустые поля не выводятся; AB7 разметка списка/пунктов корректна |
| Сценарий B | B1 собственный H2 ровно один раз; B2 четыре H3; B3 порядок меток (4 поля); B4 пять пунктов списка |
| Пустые строки | E1 `"A\n\n   \n\r\nB\n"` → два пункта A и B |
| Экранирование | X1 `<script>alert("x")</script> & test` → `&lt;script&gt;alert(&quot;x&quot;)&lt;/script&gt; &amp; test`, сырого `<script>` нет |
| Запрещённое | F1 нет `href`; F2 нет ` id="`; F3 нет `local_faq`; F4 нет `city_data_verified`; F5 нет `yk-local__`; F6 нет `yk-local-faq`; F7 нет `<a `, `<img`, `yk-cta`; F8 нет `<h1` |
| Вызовы helpers | K1 `yk_city_field_html('city_local_requirements', 13)`; K2 поля запрошены строго в порядке `city_features → popular_areas → transport_features → local_examples`; K3 все обращения идут с ID города из `$args['post']` |
| Немосковский город | N1 Казань (ID 19) обрабатывается тем же кодом, ID берётся из `$args['post']` |

Режимы отсутствующих helpers (отдельные запуски):

| Режим | Результат |
|---|---|
| `no_helpers` (нет `yk_city_field_html`, `yk_city_field`, `yk_city_lines`) | M1: пустой вывод, без ошибок |
| `no_html_helper` (нет только `yk_city_field_html`) | M2: сценарий B — 8B + собственный H2 |
| `no_lines_helper` (нет только `yk_city_lines`) | M3: сценарий A — только 8A, H3 нет |

### 6.3. Реальный рендер WordPress (read-only, через `wp-load.php` + runtime `php.ini` Local)

Запуск: `php -c <Local runtime php.ini> script` (CLI-PHP без `ini` не имеет `mysqli`, поэтому использован конфиг сайта; WordPress не изменялся).

Вывод скрипта:

```
theme=kadence-child
acf=yes
helpers html=yes field=yes lines=yes
post13=yc_city:moskva
MOSKVA len=6796 h2=1 h3=6 section=yes href=0 yklocalclass=0
post19=yc_city:kazan
KAZAN len=0
```

Дополнительная сверка вывода Москвы:

```
field_len=6657 out_len=6796 field_inside_out=yes
prefix=<section class="yk-section yk-local">
    <div class="yk-container">

                    <h2>Особенности
```

Интерпретация:
- фактически активна тема `kadence-child`, ACF и helpers темы загружены;
- **Москва (ID 13):** вывод 6796 Б = обёртка (139 Б) + полный HTML поля 8A (6657 Б, `strpos` подтверждает точное вхождение); H2 — ровно один (из поля 8A), H3 — 6 (из HTML 8A: КИС «АРТ», «Внешний вид и экипировка», «Велосипед и СИМ», «Автомобиль», «Кто проверяет…», «Курьерский центр и помощь»); ссылок (`href`) — 0; классов `yk-local__` — 0;
- **Казань (ID 19):** вывод пустой (0 Б) — сценарий C (8A и 8B пусты, пустых обёрток нет).

В логе nginx (`…\Local\run\…\nginx\logs\error.log`) ошибок нет; записей с `local.php` в логах PHP не найдено.

### 6.4. Ограничения тестирования

- stub-тесты используют упрощённые заменители helpers (`esc_html`, `yk_city_field*`, `yk_city_lines`) — это не WordPress-рендер; реальный рендер выполнен отдельно (п. 6.3).
- реальный рендер проверен точечно: Москва (сценарий A с фактическим контентом) и Казань (сценарий C); сценарий B (8B-only) на реальных данных не проверяем — поля 8B у всех городов пусты (N-04, Q9), проверен только stub-тестами.
- интерактивная/визуальная проверка в браузере не выполнялась: секция ещё не подключена к шаблону (реестр секций не подключён в `functions.php`, `single-yc_city.php` по-прежнему рендерит legacy `page-templates/page-city.php`).
- тест рендера выполнялся из CLI (`wp-load.php`), а не HTTP-запросом; это не полный цикл `the_content`/шаблона.

## 7. CSS

CSS в этом этапе не изменялся. В `assets/css/main.css` селекторов `.yk-local`, `.yk-list*`, `.yk-section*`-компонентов нет (по аудиту 3-04.5.9.0: `yk-local` — 0 совпадений). Требуемые для отдельного CSS-этапа селекторы: `.yk-local`, `.yk-list`, `.yk-list--bullets`, `.yk-list__item`, `.yk-section`, `.yk-container` (последние два — из каркаса дизайн-системы).

## 8. Итог

- Изменён только `template-parts/city/local.php` (223 → 4501 Б, 106 строк); создан этот отчёт.
- 8A выводится через `yk_city_field_html()`, 8B — через `yk_city_field()` + `yk_city_lines()`; контракт `$args['post']` соблюдён; новых функций/хуков нет.
- Сценарии A/B/C реализованы; сценарий C — полный `return` без разметки.
- PHP lint — без ошибок; 37 stub-тестов + 3 режима без helpers — все PASS; реальный WP-рендер: Москва — 1 H2 / 6 H3 из поля 8A, 0 `href`, 0 `yk-local__`; Казань — 0 Б.
- `formats.php`, `conditions.php`, `audience.php`, `content-zone.php`, `steps.php`, `inc/*`, `functions.php`, CSS/JS, ACF-схема и значения, БД и настройки WP не изменялись.
- Временные тестовые файлы в `%TEMP%` удалены.

Работа остановлена. Следующие шаги (CSS, подключение реестра секций и шаблона, редактура 8A, faq/final_cta) — только после отдельного согласования.

