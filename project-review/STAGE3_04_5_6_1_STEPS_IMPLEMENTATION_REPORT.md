# STAGE3_04_5_6_1_STEPS_IMPLEMENTATION_REPORT.md — реализация partial `steps.php`

- **Этап:** 3-04.5.6.1
- **Дата/время:** 18.12.2026, ~21:25 (локальное)
- **Изменённый файл:** `wp-content/themes/kadence-child/template-parts/city/steps.php` (единственный)
- **Итог:** секция №6 «Как начать» реализована. PHP lint — без ошибок; изолированные stub-тесты: **main 64/64 PASS**, **no_fn (функция проверки секций отсутствует) 4/4 PASS**. Реальный рендер в WordPress не выполнялся (partial не подключён к шаблону/реестру).

---

## 1. Исходное состояние

- `template-parts/city/steps.php` — заглушка: **225 Б, 12 строк**, mtime 16.12.2026 21:27:58 (PHPDoc + `if ( ! defined( 'ABSPATH' ) ) { exit; }`). Резервная копия: `%TEMP%\yk3561_steps_before.php` (вне проекта).
- `inc/sections.php:56` — `steps`: order 6, partial `steps`, toggle `section_steps`, `has_data = null` (статическая секция).
- `inc/acf-schema.php:181–192` — `section_steps` (`true_false`, default 1).
- `functions.php:32–36` — `inc/sections.php` **не подключён**; `yk_city_section_is_enabled()` в рантайме отсутствует.
- `conditions.php:53–56, 84–86` — уже использует `yk_city_section_is_enabled('conditions'|'steps', $city)` (условия/отсылка).
- `hero.php:70, 107–108` — ссылка `#steps` при доступной секции → нужен ровно один `id="steps"`.
- `calculator.php:47–53` — образец безопасного вызова `[yk_cta_button]` (использован как эталон).
- `calculator.php:123–127` — образец списка `.yk-list.yk-list--bullets` + `.yk-list__item` (использован как эталон).
- `assets/css/main.css` — компонентных классов `.yk-step*` пока нет (это CSS-этап).

---

## 2. Точный список изменений

| Файл | До | После |
|---|---|---|
| `template-parts/city/steps.php` | 225 Б, 12 строк, 16.12.2026 21:27:58 | **10 108 Б, 166 строк**, 18.12.2026 21:19:09 |

Изменён только этот файл. По mtime за последние 60 минут в теме изменён только `steps.php`; плагин `kurier-calculator` — без изменений. `functions.php`, `inc/*`, другие partial'ы, CSS/JS, шаблоны, ACF/БД/настройки — не менялись (подробно §9).

Структура добавленного кода:
1. PHPDoc (этап, контракт, правила масштабирования, ограничения).
2. `defined( 'ABSPATH' ) || exit;`
3. Контракт `$args['post']` → `$city` (`WP_Post`, `post_type === 'yc_city'`, иначе `return`).
4. `$is_moscow = ( 'moskva' === $city->post_name );`
5. `$conditions_available = function_exists( 'yk_city_section_is_enabled' ) && yk_city_section_is_enabled( 'conditions', $city );`
6. Заголовок H2 и интро: московские / общие.
7. Массив `$steps`: шаг 1, шаг 2, (Москва) шаг «КИС «АРТ»» с 6 пунктами, шаг «Слоты и первые доставки» (московский/общий текст).
8. Callout.
9. Безопасный вызов `[yk_cta_button]` (как в `calculator.php`).
10. Разметка: `section.yk-section.yk-steps-section#steps` → `.yk-container` → `.yk-section-head` → `ol.yk-steps` → `li.yk-step` (`span.yk-step__num`, `h3.yk-step__title`, `p.yk-step__text`, при наличии пунктов — `ul.yk-list.yk-list--bullets > li.yk-list__item`) → `.yk-callout` (`p.yk-callout__text`) → `.yk-cta` (вывод шорткода).

---

## 3. Полный перечень редакционных формулировок (дословно)

| Элемент | Кому | Текст |
|---|---|---|
| H2 | Москва | «Как начать работать курьером в Москве» (черновик 1.2, стр. 306) |
| H2 | остальные | «Как начать работать курьером» (решение Q1) |
| Интро | Москва | «Путь состоит из заявки, оформления по правилам сервиса и — в Москве — регистрации в городской системе КИС «АРТ». Сроки и детали уточняйте в приложении и на портале.» (черновик 308) |
| Интро | остальные | «Начните с заявки, пройдите необходимые этапы оформления и дождитесь, когда в приложении станут доступны дальнейшие действия. Порядок и детали оформления зависят от условий сервиса и выбранного способа сотрудничества» (решение Q1; без КИС «АРТ» и «портала») |
| Шаг 1, заголовок | все | «Оставьте заявку» |
| Шаг 1, текст | все | «Оставьте заявку через партнёрскую программу и дождитесь дальнейших инструкций» (решение Q6; без утверждения о «кнопке») |
| Шаг 2, заголовок | все | «Оформление по правилам сервиса» (черновик 313) |
| Шаг 2, текст | все | «Сервис проверяет данные и проводит короткое обучение: на официальной странице упоминается быстрый старт — «анкета, короткое обучение — и вы готовы к доставкам». Порядок зависит от формата сотрудничества.» (черновик 314) |
| Шаг 3 (только Москва), заголовок | Москва | «Москва: регистрация в КИС «АРТ»» (черновик 316) |
| Шаг 3, вводная фраза | Москва | «По информации Единого транспортного портала Москвы и базы знаний сервиса:» (черновик 318) |
| Шаг 3, пункт 1 | Москва | «Курьеры всех сервисов доставки в Москве должны быть зарегистрированы в КИС «АРТ» и подтвердить профиль. Это касается и пеших курьеров, и курьеров с иностранным паспортом.» (M04; черновик 320) |
| Шаг 3, пункт 2 | Москва | «Регистрация проходит через ЕСИА (Госуслуги) или mos.ru. КИС «АРТ» — модуль информационной системы Таксомотор («Аналитика работы такси»).» (M03; черновик 321) |
| Шаг 3, пункт 3 | Москва | «Документы: электронная почта, паспорт (для иностранного паспорта — нотариальный перевод и миграционная карта), СНИЛС, ИНН, подтверждённая учётная запись на Госуслугах или mos.ru. Свидетельство об отсутствии судимости и водительское удостоверение прикреплять не нужно.» (M09; черновик 322) |
| Шаг 3, пункт 4 | Москва | «После проверки данных присваивается цифровой ID, затем нужно подтвердить профиль.» (M06; черновик 323) |
| Шаг 3, пункт 5 | Москва | «В личном кабинете КИС «АРТ» проходят обязательный обучающий курс и тестирование: в курсе — правила безопасного вождения в городе и стандарты работы курьера. Не прошедшие тестирование к работе не допускаются.» (M11; черновик 324) |
| Шаг 3, пункт 6 | Москва | «К работе допускаются курьеры, получившие цифровой ID и статус «Активный».» (M07; черновик 325) |
| Шаг 4/3, заголовок | все | «Слоты и первые доставки» (черновик 327) |
| Шаг 4, текст (conditions доступна) | Москва | «После допуска выбирайте слоты в приложении и выходите на доставки. Виды слотов и лимиты — в разделе «Условия и требования».» (черновик 328 + Q5) |
| Шаг 4, текст (conditions недоступна) | Москва | «После допуска выбирайте слоты в приложении и выходите на доставки.» (Q5 — без отсылки) |
| Шаг 3, текст | остальные | «Когда в приложении станут доступны слоты, выберите подходящее время и переходите к первым заказам» (решение Q3) |
| Callout | все | «Регистрация через партнёрскую программу не гарантирует трудоустройство: решение принимает сервис и партнёр.» (черновик 330) |
| CTA | все | `[yk_cta_button text="Оставить заявку" size="large"]` (черновик 332; вызов через шорткод по образцу `calculator.php:47–53`) |

**Примечание:** в трёх утверждённых формулировках (общее интро, текст шага 1, общий текст слота) в задании **нет завершающей точки** — они перенесены дословно, без добавления знаков. Если нужна точка в конце — это правка одной строки на формулировку (самостоятельно не вносил).

---

## 4. Реализация: московская и общая версии

| Аспект | Москва (`post_name === 'moskva'`) | Остальные 19 городов |
|---|---|---|
| H2 | «Как начать работать курьером в Москве» | «Как начать работать курьером» |
| Интро | московское (с КИС «АРТ» и «порталом») | общее (без КИС/портала) |
| Кол-во шагов | **4** | **3** |
| Нумерация | 1, 2, 3 (КИС), 4 — присваивается по порядку в цикле | 1, 2, 3 — по порядку в цикле |
| Шаг КИС | есть (заголовок, вводная фраза, `<ul class="yk-list yk-list--bullets">` c 6 `li.yk-list__item`) | отсутствует |
| Текст слота «допуск» | «После допуска выбирайте слоты…» | «Когда в приложении станут доступны слоты…» (без «допуска») |
| Отсылка к «Условиям» | только при `yk_city_section_is_enabled('conditions', $city)` (иначе фраза отброшена) | нет отсылки в утверждённом тексте |
| Callout | одинаковый | одинаковый |
| CTA | одинаковый (`[yk_cta_button]`) | одинаковый |
| `id="steps"` | 1 (на `<section>`) | 1 (на `<section>`) |

Нумерация реализована динамически:
```php
<ol class="yk-steps">
    <?php $step_num = 0; ?>
    <?php foreach ( $steps as $step ) : ?>
        <?php $step_num++; ?>
        <li class="yk-step">
            <span class="yk-step__num"><?php echo esc_html( (string) $step_num ); ?></span>
            …
```
— номера не жёстко зашиты в данные шагов; при смене состава массива последовательность пересчитается.

Условие Москвы — точное: `$is_moscow = ( 'moskva' === $city->post_name );` (не по названию/ID).

Условие отсылки к `conditions`:
```php
$conditions_available = function_exists( 'yk_city_section_is_enabled' ) && yk_city_section_is_enabled( 'conditions', $city );
```
(тот же API, что в `how-work.php:37` и `conditions.php:56`; новый helper не создавался).

---

## 5. Технический контракт

| Требование | Реализация |
|---|---|
| `ABSPATH`-guard | `defined( 'ABSPATH' ) || exit;` (строка 41) |
| Источник города | только `$args['post']` (43–49); `is_array($args)`, `isset($args['post'])`, `instanceof WP_Post` |
| Тип записи | `'yc_city' !== $city->post_type` → `return` (47–49) |
| Некорректный контракт | пустой вывод (проверено тестом 5) |
| Глобальный `$post` | не используется и не изменяется |
| Запросы к БД | отсутствуют (`get_posts`, `WP_Query`, `get_post_meta`, `get_field` — нет) |
| ACF | не используется (секция статическая) |
| hooks/filters/функции/подключения | не добавлялись |
| CTA | через существующий шорткод `[yk_cta_button]` с проверками `shortcode_exists`, пустого вывода и «сырого» шорткода (118–124) — 1:1 образец `calculator.php:47–53` |
| Экранирование | весь текст — `esc_html()`; динамических атрибутов/URL нет. Вывод шорткода — `echo $cta_html` с `phpcs:ignore` (разметка строится и экранируется самим `[yk_cta_button]`; см. `inc/affiliate.php:210–251`); `wp_kses_post` сознательно не применяется, чтобы не удалить `data-event="affiliate_click"` (строка 234 affiliate.php) |
| Семантика | один `<h2>`; `ol.yk-steps` → `li.yk-step`; вложенный `ul.yk-list.yk-list--bullets > li.yk-list__item` только в московском шаге; `<h1>` отсутствует |
| Якорь | `id="steps"` ровно один — на `<section>` (строка 126) |

---

## 6. Полный PHP-код `steps.php` (166 строк, 10 108 Б)

```php
<?php
/**
 * City page section: How to start (steps).
 *
 * Stage 3-04.5.6.1 — implementation per STAGE3_04_5_6_0_STEPS_IMPLEMENTATION_READINESS.md
 * and the approved editorial decisions (Q1–Q6) for section #6.
 *
 * Section order: hero → calculator → formats → how_work → conditions → **steps** →
 * content_zone → audience → local → faq → final_cta.
 *
 * Output (DESIGN_SYSTEM_SPEC.md §7.6, §7.13, §7.16): section.yk-section.yk-steps-section
 * (with the single `id="steps"` anchor required by D-2 and hero.php) → .yk-container →
 * .yk-section-head → ol.yk-steps → li.yk-step (span.yk-step__num, h3.yk-step__title,
 * p.yk-step__text; the Moscow step additionally has .yk-list.yk-list--bullets) →
 * .yk-callout → .yk-cta ([yk_cta_button]).
 *
 * Contract (D-3, STAGE3_04_4_2): the city comes only from `$args['post']`
 * (WP_Post, post_type = yc_city); no global $post; no DB queries; no ACF reads;
 * no new functions, hooks, filters or includes; no changes to $post.
 *
 * Scaling (approved, variant B):
 * - common sequence for all cities: 1) Оставьте заявку → 2) Оформление по правилам
 *   сервиса → 3) Слоты и первые доставки;
 * - Moscow only (`'moskva' === $city->post_name`): between step 2 and step 3 the
 *   Moscow step «Москва: регистрация в КИС «АРТ»» is inserted (4 steps total);
 * - step numbers are generated from the actual output order (never hard-coded);
 * - Moscow-only wording (H2, lead, KIS step, «После допуска») is never shown to
 *   other cities; the non-Moscow wording is used instead;
 * - the reference to «Условия и требования» (Moscow step) is shown only when the
 *   `conditions` section is available; otherwise the phrase is dropped.
 *
 * Editorial limits: M05, M10, M18, M17, B04/B05/B08 are not used; no terms of
 * registration/check/admission, no guarantee of employment, no normal-act links.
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

$is_moscow = ( 'moskva' === $city->post_name );

$conditions_available = function_exists( 'yk_city_section_is_enabled' ) && yk_city_section_is_enabled( 'conditions', $city );
```

```php
/* --- Headings (Q1): Moscow wording verbatim from the draft; common otherwise */

$heading = $is_moscow
    ? 'Как начать работать курьером в Москве'
    : 'Как начать работать курьером';

$lead = $is_moscow
    ? 'Путь состоит из заявки, оформления по правилам сервиса и — в Москве — регистрации в городской системе КИС «АРТ». Сроки и детали уточняйте в приложении и на портале.'
    : 'Начните с заявки, пройдите необходимые этапы оформления и дождитесь, когда в приложении станут доступны дальнейшие действия. Порядок и детали оформления зависят от условий сервиса и выбранного способа сотрудничества';

/* --- Steps (built in output order; numbers are generated in the template) -- */

$steps = array();

$steps[] = array(
    'title' => 'Оставьте заявку',
    'text'  => 'Оставьте заявку через партнёрскую программу и дождитесь дальнейших инструкций',
    'items' => array(),
);

$steps[] = array(
    'title' => 'Оформление по правилам сервиса',
    'text'  => 'Сервис проверяет данные и проводит короткое обучение: на официальной странице упоминается быстрый старт — «анкета, короткое обучение — и вы готовы к доставкам». Порядок зависит от формата сотрудничества.',
    'items' => array(),
);
```

```php
if ( $is_moscow ) {
    $steps[] = array(
        'title' => 'Москва: регистрация в КИС «АРТ»',
        'text'  => 'По информации Единого транспортного портала Москвы и базы знаний сервиса:',
        'items' => array(
            'Курьеры всех сервисов доставки в Москве должны быть зарегистрированы в КИС «АРТ» и подтвердить профиль. Это касается и пеших курьеров, и курьеров с иностранным паспортом.',
            'Регистрация проходит через ЕСИА (Госуслуги) или mos.ru. КИС «АРТ» — модуль информационной системы Таксомотор («Аналитика работы такси»).',
            'Документы: электронная почта, паспорт (для иностранного паспорта — нотариальный перевод и миграционная карта), СНИЛС, ИНН, подтверждённая учётная запись на Госуслугах или mos.ru. Свидетельство об отсутствии судимости и водительское удостоверение прикреплять не нужно.',
            'После проверки данных присваивается цифровой ID, затем нужно подтвердить профиль.',
            'В личном кабинете КИС «АРТ» проходят обязательный обучающий курс и тестирование: в курсе — правила безопасного вождения в городе и стандарты работы курьера. Не прошедшие тестирование к работе не допускаются.',
            'К работе допускаются курьеры, получившие цифровой ID и статус «Активный».',
        ),
    );
}

/* --- Slots step (Q3, Q5): Moscow wording / common wording ----------------- */

if ( $is_moscow ) {
    $slots_text = $conditions_available
        ? 'После допуска выбирайте слоты в приложении и выходите на доставки. Виды слотов и лимиты — в разделе «Условия и требования».'
        : 'После допуска выбирайте слоты в приложении и выходите на доставки.';
} else {
    $slots_text = 'Когда в приложении станут доступны слоты, выберите подходящее время и переходите к первым заказам';
}

$steps[] = array(
    'title' => 'Слоты и первые доставки',
    'text'  => $slots_text,
    'items' => array(),
);

/* --- Callout (approved, no modifier, no icon) ------------------------------ */

$callout = 'Регистрация через партнёрскую программу не гарантирует трудоустройство: решение принимает сервис и партнёр.';

/* --- CTA via the project shortcode (safe call, same pattern as calculator) - */

$cta_html = '';
if ( function_exists( 'shortcode_exists' ) && shortcode_exists( 'yk_cta_button' ) ) {
    $cta_html = do_shortcode( '[yk_cta_button text="Оставить заявку" size="large"]' );
}
if ( ! is_string( $cta_html ) || '' === trim( $cta_html ) || false !== strpos( $cta_html, '[yk_cta_button' ) ) {
    $cta_html = '';
}
?>
```
```php
<section class="yk-section yk-steps-section" id="steps">
    <div class="yk-container">

        <div class="yk-section-head">
            <h2 class="yk-section-head__title"><?php echo esc_html( $heading ); ?></h2>
            <p class="yk-section-head__lead"><?php echo esc_html( $lead ); ?></p>
        </div>

        <ol class="yk-steps">
            <?php $step_num = 0; ?>
            <?php foreach ( $steps as $step ) : ?>
                <?php $step_num++; ?>
                <li class="yk-step">
                    <span class="yk-step__num"><?php echo esc_html( (string) $step_num ); ?></span>
                    <h3 class="yk-step__title"><?php echo esc_html( $step['title'] ); ?></h3>
                    <p class="yk-step__text"><?php echo esc_html( $step['text'] ); ?></p>
                    <?php if ( ! empty( $step['items'] ) ) : ?>
                        <ul class="yk-list yk-list--bullets">
                            <?php foreach ( $step['items'] as $item ) : ?>
                                <li class="yk-list__item"><?php echo esc_html( $item ); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ol>

        <div class="yk-callout">
            <p class="yk-callout__text"><?php echo esc_html( $callout ); ?></p>
        </div>

        <?php if ( '' !== $cta_html ) : ?>
            <div class="yk-cta">
                <?php echo $cta_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup is built and escaped by [yk_cta_button]. ?>
            </div>
        <?php endif; ?>

    </div>
</section>
```
---

## 7. Результаты проверок

### 7.1 PHP lint
```
No syntax errors detected in C:\Users\user\Local Sites\ya-kurier\app\public\wp-content\themes\kadence-child\template-parts\city\steps.php
```
PHP 8.5.12 (LocalWP).

### 7.2 Статический контроль
| Показатель | Значение |
|---|---|
| `гарантир…` в файле | 1 вхождение — только в callout «**не** гарантирует трудоустройство» |
| `esc_html(` | 7 вызовов (H2, lead, номер шага, title, text, callout, пункты списка) |
| сырой `echo $…` | 1 — `echo $cta_html` (разметка шорткода; `phpcs:ignore`, см. §5) |
| `id="steps"` в файле | 2 раза: в PHPDoc-комментарии и в разметке; **в выводе — 1 раз** (тесты 1/2/3) |
| Классы в разметке | `yk-section yk-steps-section`, `yk-container`, `yk-section-head`, `yk-section-head__title`, `yk-section-head__lead`, `yk-steps`, `yk-step`, `yk-step__num`, `yk-step__title`, `yk-step__text`, `yk-list yk-list--bullets`, `yk-list__item`, `yk-callout`, `yk-callout__text`, `yk-cta` — все из дизайн-системы, новых нет |

### 7.3 Stub-тесты (без WordPress)
Метод: `%TEMP%\yk3561_t.php`, без загрузки WordPress; определены `ABSPATH`, класс-заглушка `WP_Post`, `esc_html/esc_attr/esc_url`, заглушки `shortcode_exists`/`do_shortcode` (возвращают `<div class="yk-cta-wrap">…CTA-STUB…</div>` или «сырой» шорткод) и `yk_city_section_is_enabled` (карта доступности). Второй прогон (`php yk3561_t.php no_fn`) — функция **не определена**. БД, ACF, опции не затрагивались.

Итог:
```
=== MAIN ===            SUMMARY pass=64 fail=0
=== NO_FN (helper отсутствует) ===  SUMMARY pass=4 fail=0
```

Соответствие требованиям §5 задания:
| № | Проверка | Тест | Результат |
|---|---|---|---|
| 1 | PHP lint | §7.1 | ✔ |
| 2 | Контракт `$args['post']` | 5 | ✔ (no args / пустой массив / stdClass / `WP_Post` page → пустой вывод) |
| 3 | Точное условие Москвы | 1, 3 | ✔ (H2 и шаги московские только у `moskva`) |
| 4 | Количество шагов | 1, 3 | ✔ (Москва 4; Казань 3) |
| 5 | Динамическая нумерация | 1, 3, 6 | ✔ (1–4 / 1–3; порядок шагов проверен `strpos`) |
| 6 | Ровно один `id="steps"` | 1, 2, 3 | ✔ (`occ('id="steps"') === 1`; единственный `id` в выводах) |
| 7 | Условная ссылка на `conditions` | 1 (вкл.) vs 2 (выкл.) vs no_fn | ✔ (фраза «Виды слотов и лимиты — в разделе «Условия и требования».» только при доступной; «После допуска…» остаётся) |
| 8 | Нет КИС/Москвы в не-московской версии | 3 | ✔ («КИС» 0, «Москв» 0, «допуск» 0, «портал» 0, «Московской области» 0) |
| 9 | Шесть пунктов московского списка | 1, 2 | ✔ (`yk-list__item` ×6, `yk-list--bullets` ×1) |
| 10 | Нет M05, M10, M18, M17, сроков | 6 | ✔ («Московской области», «рабочих дн», «24 час», «сентября», «14.05.2026», «курьерский центр», «Автозаводская» — 0) |
| 11 | Нет утверждений о гарантированном трудоустройстве | §7.2 + callout | ✔ («гарантир» — только в «не гарантирует трудоустройство») |
| 12 | Корректный вывод CTA через shortcode | 1, 3, 7, 8 | ✔ (шорткод есть → выводится; шорткода нет → блока `.yk-cta` нет; «сырой» шорткод → подавлен) |
| 13 | Экранирование и семантика | §7.2, 6 | ✔ (1 H2, нет H1, `ol.yk-steps` ×1, `li.yk-step` ×4/×3, вложенный список только в московском шаге, `<a>` в разметке partial нет, `yk-callout` без модификаторов и без `__icon`, `yk-step__time` отсутствует, `<svg>` нет) |
| 14 | Stub-сценарии | 1–5, 8, no_fn | ✔ (Москва/conditions on; Москва/conditions off; Казань/on; Казань/off — вывод совпадает; некорректный контракт; нет функции-хелпера) |

### 7.4 Лог MAIN (64/64 PASS)
```
--- 1: Moscow, conditions ON ---
PASS  1 h2=1
PASS  1 h2 Moscow text
PASS  1 steps=4
PASS  1 nums 1-4
PASS  1 id steps once
PASS  1 KIS title
PASS  1 list items=6
PASS  1 bullets ul=1
PASS  1 conditions reference
PASS  1 After dopuska
PASS  1 callout
PASS  1 CTA stub
PASS  1 no common lead
PASS  1 no common slots text
--- 2: Moscow, conditions OFF ---
PASS  2 steps=4
PASS  2 no reference
PASS  2 dopusk kept
PASS  2 id steps once
PASS  2 list items=6
--- 3: Kazan, conditions ON ---
PASS  3 h2=1
PASS  3 h2 common
PASS  3 steps=3
PASS  3 nums 1-3
PASS  3 no KIS
PASS  3 no Moskva
PASS  3 no dopusk
PASS  3 no portal
PASS  3 common lead
PASS  3 common slots text
PASS  3 no list items
PASS  3 no bullets ul
PASS  3 callout
PASS  3 CTA stub
PASS  3 id steps once
PASS  3 no MPO
--- 4: Kazan, conditions OFF ---
PASS  4 identical to conditions ON
PASS  4 steps=3
--- 5: invalid contract ---
PASS  5 no args -> empty
PASS  5 empty array -> empty
PASS  5 stdClass -> empty
PASS  5 WP_Post page -> empty
--- 6: restrictions and structure ---
PASS  6 no h1
PASS  6 only one id attribute
PASS  6 no <a> markup
PASS  6 no 16+
PASS  6 no 13%
PASS  6 no ruble sign
PASS  6 no working days
PASS  6 no 24 hours
PASS  6 no september
PASS  6 no prikaz date
PASS  6 no M17 center
PASS  6 no right-to-work phrase
PASS  6 no parks/services
PASS  6 section class
PASS  6 ol yk-steps once
PASS  6 callout base only
PASS  6 no svg
PASS  6 no time element class
PASS  6 Moscow order 1<2<KIS<slots
PASS  6 Kazan order 1<2<slots
--- 7: CTA shortcode missing ---
PASS  7 no CTA markup
PASS  7 rest of section present
--- 8: raw shortcode output ---
PASS  8 raw shortcode suppressed
SUMMARY pass=64 fail=0
```

### 7.5 Лог NO_FN (4/4 PASS)
```
--- NO_FN mode (section helper missing) ---
PASS  no_fn Moscow steps=4
PASS  no_fn Moscow no conditions reference
PASS  no_fn Moscow slots phrase kept
PASS  no_fn Kazan steps=3
SUMMARY pass=4 fail=0
```

---

## 8. Ограничения stub-тестирования (что НЕ проверено)

1. **Реальный рендер в WordPress не выполнялся.** `steps.php` не подключён ни к `inc/sections.php` (реестр не подключён в `functions.php:32–36`), ни к `single-yc_city.php`/`page-templates/page-city.php` (legacy-шаблон). Фактический вывод на городской странице WordPress не проверялся.
2. **Реальный `yk_city_section_is_enabled()` в WordPress** — функции пока нет; в текущем состоянии вывод будет соответствовать тесту 2 / NO_FN (отсылка к «Условиям» скрыта). Это ожидаемо до подключения реестра.
3. **Реальный `[yk_cta_button]`** не вызывался: в stub подменён (возвращает фиксированную разметку). Фактический вид/классы `.yk-cta-wrap`, `.yk-cta-btn`, `yk-cta-btn--disabled` (при пустом `yk_workle_url`) не проверялись; проверено только поведение partial при наличии/отсутствии шорткода и «сыром» ответе.
4. **Визуальное отображение** невозможно: в `assets/css/main.css` нет `.yk-step*`, `.yk-list*`, `.yk-callout*`, `.yk-section-head*`; стили — отдельный CSS-этап (в preview `.yk-step*` тоже отсутствует, `.yk-callout`/`.yk-list` есть только в preview).
5. **Соседние секции** (`calculator`, `formats`, `conditions`, `local`, `faq`, `final_cta` и др.) на реальной странице не собирались; порядок вывода проверен только по реестру.
6. **HTTP-проверка сайта** (LocalWP запущен): `/` → 200, `/rabota-kurerom/moskva/` → 200, `/rabota-kurerom/kazan/` → 200 — но это legacy-страницы, partial в них не участвует.
7. Stub не заменяет проверку WordPress: `WP_Post` и функции — упрощённые заглушки.

---

## 9. Подтверждение, что другие файлы не изменялись

- **Изменён ровно один файл:** `template-parts/city/steps.php` (225 Б → 10 108 Б; 12 → 166 строк).
- Проверка по mtime за последние 60 минут: в `kadence-child` изменён только `steps.php`; `functions.php`, `inc/*`, `hero.php`, `calculator.php`, `formats.php`, `how-work.php`, `conditions.php`, `assets/*`, `style.css` — без изменений.
- Плагин `kurier-calculator` — без изменений.
- **БД, ACF (схема и значения), опции WordPress, записи/страницы** — не изменялись: stub-тесты WordPress не загружали (`wp-load.php` не подключался), SQL/`update_option`/`update_post_meta` не выполнялись. Чтение данных WordPress в этом этапе не требовалось.
- Реестр секций не подключался, шаблоны не менялись, миграции/импорт не запускались.
- Временные файлы (`%TEMP%\yk3561_t.php`, `yk3561_steps_before.php`, логи) — вне проекта; резервная копия исходной заглушки сохранена.

---

## 10. Оставшиеся задачи (вне этого этапа)

1. **Подключение реестра** (`inc/sections.php` в `functions.php`) и перевод `single-yc_city.php` на `yk_render_city_sections()` — отдельный согласованный этап; после него станет доступна реальная проверка секции и ссылки `#steps` из hero.
2. **CSS-этап:** перенести/написать стили `.yk-steps-section`, `.yk-steps`, `.yk-step`, `.yk-step__num`, `.yk-step__title`, `.yk-step__text`, `.yk-list*`, `.yk-callout*`, `.yk-section-head*`, `.yk-cta`; решить вопрос сетки «3 колонки при 4 шагах» (Q8 из аудита 3-04.5.6.0) и визуально проверить вложенный `.yk-list` в московском шаге.
3. **Заполнение `yk_workle_url`** — после появления реальной ссылки Workle CTA в шаге станет активной (`<a target="_blank" rel="nofollow sponsored noopener">`); до этого — неактивный `<span aria-disabled="true">`.
4. **Реальная проверка на WordPress** (после подключения реестра): `#steps` единственный, 4/3 шага, отсылка к «Условиям» появляется/исчезает по переключателю `section_conditions`, отсутствуют новые PHP-ошибки.
5. **Интеграционная проверка соседних секций** (hero `#steps`, conditions R2) на собранной странице.

---

## Изменённые файлы

| Файл | Статус |
|---|---|
| `wp-content/themes/kadence-child/template-parts/city/steps.php` | реализован (225 Б → 10 108 Б) |
| `Референс/STAGE3_04_5_6_1_STEPS_IMPLEMENTATION_REPORT.md` | создан (этот отчёт) |

Иные файлы не изменялись. **Останавливаюсь. Следующая секция не начата, реестр не подключён, интеграция шаблона не выполнялась.**





