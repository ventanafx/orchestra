# STAGE3_04_5_5_1_CONDITIONS_IMPLEMENTATION_REPORT.md — реализация partial `conditions.php`

- **Этап:** 3-04.5.5.1
- **Дата/время:** 18.12.2026, ~20:25 (локальное)
- **Изменённый файл:** `wp-content/themes/kadence-child/template-parts/city/conditions.php` (единственный)
- **Итог:** секция №5 «Условия и требования» реализована; PHP lint — без ошибок; изолированные stub-тесты: **main 49/49 PASS**, **C (функция отсутствует) 10/10 PASS**. Реальный рендер в WordPress не выполнялся (partial не подключён к шаблону/реестру).

---

## 1. Что проверено до изменения (только чтение)

| Файл | Размер | Изменён | Что проверялось |
|---|---|---|---|
| `template-parts/city/conditions.php` | **240 Б, 12 строк** | 16.12.2026 21:27:24 | заглушка: PHPDoc + `if ( ! defined( 'ABSPATH' ) ) { exit; }` |
| `inc/sections.php` | 11 810 Б | 18.12.2026 10:31 | запись `conditions` (строка 55): order 5, partial `conditions`, toggle `section_conditions`, `has_data = null`; `yk_city_section_is_enabled()` 170–193; `yk_render_city_sections()` 230–288 |
| `inc/acf-schema.php` | 23 389 Б | 17.12.2026 21:51 | `section_conditions` (169–180, `true_false`, default 1) |
| `inc/template-tags.php` | 14 133 Б | 18.12.2026 00:52 | helper'ы (в partial не используются) |
| `functions.php` | 13 068 Б | 17.12.2026 23:15 | подключения: `post-types`, `assets`, `acf-schema`, `affiliate`, `template-tags`; **`sections.php` не подключён** |
| `template-parts/city/hero.php`, `calculator.php`, `formats.php`, `how-work.php` | — | — | образцы контракта D-3 и условных проверок (`function_exists` + `yk_city_section_is_enabled`) |
| `assets/css/main.css` | 9 032 Б | 17.12.2026 00:01 | компонентных классов `.yk-conditions*`/`.yk-cond-panel*`/`.yk-callout*` ещё нет (только TOKENS/BASE/LAYOUT) |
| `Референс/STAGE3_04_5_5_0_CONDITIONS_IMPLEMENTATION_READINESS.md` | 65 847 Б | 18.12.2026 19:50 | архитектура, классы, правила |
| `Референс/DESIGN_SYSTEM_SPEC.md` (§7.5, §7.13, §7.16), `MOSCOW_PAGE_DRAFT.md` ред. 1.2 (блок 5, строки 234–298) | — | — | структура, тексты-источники |

Перед изменением исходный файл скопирован во временную папку: `%TEMP%\yk3551_conditions_before.php` (вне проекта; используется только для сверки).

Активная тема: `kadence-child` (в `wp-content/themes/` также присутствуют `kadence` (родитель) и неактивная `ipsum`).

---

## 2. Изменённые файлы (до/после)

| Файл | До | После |
|---|---|---|
| `template-parts/city/conditions.php` | 240 Б, 12 строк, mtime 16.12.2026 21:27:24 | **14 263 Б, 180 строк**, mtime 18.12.2026 20:21:30 |

Проверка по mtime: за последние 60 минут в теме изменён **только** `conditions.php`; плагин `kurier-calculator`, `functions.php`, `inc/*`, другие partial, CSS/JS — без изменений. В папке `Референс` изменений за последние 60 минут нет (кроме этого отчёта, создаваемого сейчас).

---

## 3. Реализованные условные правила

| Правило | Условие | Поведение |
|---|---|---|
| Определение Москвы | `$is_moscow = ( 'moskva' === $city->post_name );` | строго по `post_name`, не по названию/ID |
| Возраст 18+ | `$is_moscow` | пункт «Возраст — с 18 лет (по официальной странице сервиса).» только в Москве; о 16+ ничего не выводится |
| R1 — форматы сотрудничества | `$is_moscow && $content_zone_available` | пункт «Подробнее о форматах сотрудничества — …» выводится только при доступной `content_zone`; иначе скрывается целиком |
| R2 — КИС «АРТ» | `$is_moscow`; внутри: `$steps_available` | пункт выводится только в Москве; при доступной `steps` — с «…: шаги и список документов — в разделе «Как начать».», иначе — короткая версия «В Москве дополнительно понадобится регистрация в КИС «АРТ».»; само требование не скрывается |
| R3 — термосумка | `$is_moscow && $local_available` | пункт выводится только при доступной `local`; иначе скрывается целиком |
| R4 — внешний вид и транспорт | `$is_moscow && $local_available` | то же условие, что R3; иначе скрывается целиком |
| «Стабильный доход» | `$is_moscow` | пункт выводится только в Москве |
| Пункт о получении формы и экипировки | — | не реализован (исключён редакционным решением) |
| Callout «Перед стартом» | всегда | выводится на всех городах |

Проверка доступности секций (только существующий контракт):
```php
$content_zone_available = function_exists( 'yk_city_section_is_enabled' ) && yk_city_section_is_enabled( 'content_zone', $city );
$steps_available        = function_exists( 'yk_city_section_is_enabled' ) && yk_city_section_is_enabled( 'steps', $city );
$local_available        = function_exists( 'yk_city_section_is_enabled' ) && yk_city_section_is_enabled( 'local', $city );
```
Отсутствие функции → соответствующая секция считается недоступной (короткое замыкание `&&`).

Примечания:
- проверки выполняются для любого города (3 вызова), это безопасно; в тесте A зафиксирован ровно порядок вызовов `content_zone`, `steps`, `local`;
- якорей/`id`/`<a>` секция не создаёт; `--accent` не применён (акцентная панель не назначена ни спецификацией, ни владельцем); модификатор callout не применён (не назначен);
- заголовок callout `.yk-callout__title` = «Перед стартом» — взят из черновика (строка 290, название callout'а) и структуры §7.13 (`__title`, `__text`); в утверждённом блоке текста указан только текст callout — при необходимости заголовок удаляется одной строкой.

---

## 4. Полный PHP-код `conditions.php` (180 строк, 14 263 Б)

```php
<?php
/**
 * City page section: Conditions and requirements.
 *
 * Stage 3-04.5.5.1 — implementation per STAGE3_04_5_5_0_CONDITIONS_IMPLEMENTATION_READINESS.md
 * and the approved editorial decisions for section #5 (hero → calculator → formats →
 * how_work → conditions → steps → content_zone → audience → local → faq → final_cta).
 *
 * Output (DESIGN_SYSTEM_SPEC.md §7.5, §7.13, §7.16): section.yk-section.yk-conditions →
 * .yk-container → .yk-section-head → .yk-conditions__grid → five .yk-cond-panel
 * (h3.yk-cond-panel__title + ul.yk-cond-panel__list) → .yk-callout (__title, __text).
 * No accent modifier is applied (the key panel is not designated by the spec/owner).
 * The list marker «✓» is drawn by CSS; the symbol is not inserted into the text.
 *
 * Contract (D-3, STAGE3_04_4_2): the city comes only from `$args['post']`
 * (WP_Post, post_type = yc_city); no global $post; no DB queries; no ACF reads;
 * no new functions, hooks, shortcodes or dependencies.
 *
 * Conditional logic (approved, Q1–Q3):
 * - Moscow is detected strictly by post_name === 'moskva';
 * - «Возраст — с 18 лет…» — Moscow only;
 * - R1 (formats of cooperation) — Moscow only AND `content_zone` available (else the item is hidden);
 * - R2 (КИС «АРТ») — Moscow only; the pointer to «Как начать» is shown only when `steps`
 *   is available; the requirement itself is never hidden because of `steps`;
 * - R3/R4 (термосумка; внешний вид и транспорт) — Moscow only AND `local` available
 *   (else the item is hidden);
 * - «Стабильный доход» — Moscow only.
 * Section availability is checked only via
 * `function_exists( 'yk_city_section_is_enabled' ) && yk_city_section_is_enabled( $key, $city )`;
 * a missing function means the target section is not available.
 *
 * Texts: approved wording of stage 3-04.5.5.1 (verbatim). No numeric income promises,
 * no 16+ age, no НДФЛ 13 %, no statement that a medical book is required or not required.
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

/* --- Availability of the target sections (D-2 style; missing function = not available) - */

$content_zone_available = function_exists( 'yk_city_section_is_enabled' ) && yk_city_section_is_enabled( 'content_zone', $city );
$steps_available        = function_exists( 'yk_city_section_is_enabled' ) && yk_city_section_is_enabled( 'steps', $city );
$local_available        = function_exists( 'yk_city_section_is_enabled' ) && yk_city_section_is_enabled( 'local', $city );

/* --- Approved texts (stage 3-04.5.5.1) ------------------------------------ */

$heading = 'Условия и требования';
$lead    = 'Ниже — что указано в официальных материалах сервиса и базе знаний. Условия могут меняться: перед подачей заявки сверьтесь с правилами сервиса.';
```

```php
/* Panel 1: Кто может */
$who = array();
if ( $is_moscow ) {
    $who[] = 'Возраст — с 18 лет (по официальной странице сервиса).';
}
$who[] = 'Самозанятым партнёром могут стать граждане РФ, а также граждане Беларуси, Казахстана и Кыргызстана.';
$who[] = 'Граждане Армении: в перечне документов они есть (см. «Документы»), а в перечне для самозанятых не названы — возможность работы уточняйте у сервиса.';
$who[] = 'Курьерские службы принимают граждан РФ — по трудовому договору или на условиях гражданско-правового договора.';
$who[] = 'Парковыми курьерами могут стать граждане РФ.';
if ( $is_moscow && $content_zone_available ) {
    $who[] = 'Подробнее о форматах сотрудничества — в блоке «Самозанятость, курьерская служба или парк».';
}

/* Panel 2: Документы */
$docs = array();
$docs[] = 'Гражданам РФ: паспорт с пропиской.';
$docs[] = 'Гражданам Киргизии, Казахстана, Белоруссии и Армении: паспорт, регистрация, миграционная карта с целью въезда «Работа» (кроме граждан Белоруссии), СНИЛС, ИНН, ДМС (медицинская страховка).';
$docs[] = 'Гражданам других стран: паспорт, регистрация, миграционная карта с целью въезда «Работа», СНИЛС, ИНН, ДМС, а также ВНЖ, патент с чеками или РВП для города, в котором вы хотите работать.';
$docs[] = 'Медкнижка: в официальном перечне документов для курьеров 18+ она не указана; однозначного ответа в открытых материалах нет — уточняйте в правилах сервиса и при оформлении.';
if ( $is_moscow ) {
    $docs[] = $steps_available
        ? 'В Москве дополнительно понадобится регистрация в КИС «АРТ»: шаги и список документов — в разделе «Как начать».'
        : 'В Москве дополнительно понадобится регистрация в КИС «АРТ».';
}

/* Panel 3: График и совмещение */
$schedule   = array();
$schedule[] = 'Слоты бывают двух видов — свободные и плановые.';
$schedule[] = 'Свободный слот: можно начать в любое время и в любом месте, длительность — любая. Важно: он не должен быть короче 1 часа и нужно выполнить хотя бы один заказ, иначе система не учтёт его как активность.';
$schedule[] = 'Плановый слот начинается в определённом месте и в определённое время: к точке старта нужно прибыть за 10 минут.';
$schedule[] = 'Один слот может длиться от 1 до 12 часов. За день можно взять несколько, главное — чтобы суммарно получалось не более 12 часов.';
$schedule[] = 'Свободный слот доступен не всегда и не везде: условия выполнения заказов смотрите в приложении.';
$schedule[] = 'Если сотрудничаете с курьерской службой, в выборе времени и районов возможны небольшие ограничения.';
$schedule[] = 'Ранний уход с планового слота или невыход могут повлиять на доступ к заказам и выплаты. В базе знаний сервиса среди примеров корректировок указаны ранний уход и невыход на плановый слот. Их размеры в открытых материалах не указаны — уточняйте информацию в приложении и правилах сервиса.';
```

```php
/* Panel 4: Выплаты */
$payments   = array();
$payments[] = 'Самозанятые (прямое сотрудничество). Ежедневные выплаты предусмотрены для прямых курьеров-партнёров в статусе самозанятых. С картой Про деньги приходят в течение 5 минут после выполнения заказа, начисления бонуса или получения чаевых.';
$payments[] = 'Самозанятые. Если выплаты идут на карту Альфа-Банка, СберБанка, Т-Банка, ВТБ или Точка Банка — деньги приходят ежедневно, включая выходные. На карты других банков — ежедневно, кроме субботы и воскресенья; выплаты за пятницу–воскресенье приходят в понедельник.';
$payments[] = 'Самозанятые-нерезиденты. Выплаты приходят с понедельника по четверг; за пятницу–воскресенье — в понедельник.';
$payments[] = 'Курьерские службы. Выплаты от службы — еженедельно, со среды по пятницу; как правило, первая выплата приходит на следующей неделе после начала доставок.';

if ( $is_moscow ) {
    $payments[] = '«Стабильный доход». Отдельная программа: выплаты раз в две недели (подробнее — в блоке о форматах сотрудничества).';
}
$payments[] = 'Чаевые. Сервис не берёт с них комиссию. Налоговые удержания зависят от формата сотрудничества — подробнее об этом сказано в пункте «Налоги».';
$payments[] = 'Налоги. По материалам базы знаний Яндекс Про, для прямых и парковых самозанятых резидентов РФ, работающих через Яндекс Про, применяется налог на профессиональный доход: 4% с заказов физических лиц и 6% с заказов юридических лиц. Налог удерживается со всех доходов, включая бонусы. Для курьеров, сотрудничающих с курьерскими службами по трудовому или гражданско-правовому договору, НДФЛ удерживает и перечисляет служба. Это справочная информация о конкретных форматах сотрудничества, а не универсальная налоговая консультация. Условия и налоговые обязательства следует сверять с действующим законодательством и своим договором.';

/* Panel 5: Экипировка и что иметь */
$gear   = array();
$gear[] = 'Смартфон с приложением сервиса.';
if ( $is_moscow && $local_available ) {
    $gear[] = 'Термосумка — требования к ней в Москве описаны в разделе «Особенности работы в Москве».';
    $gear[] = 'Требования к внешнему виду и транспорту в Москве — в том же разделе.';
}

/* --- Panels and callout ---------------------------------------------------- */

$panels = array(
    array(
        'title' => 'Кто может',
        'items' => $who,
    ),
    array(
        'title' => 'Документы',
        'items' => $docs,
    ),
    array(
        'title' => 'График и совмещение',
        'items' => $schedule,
    ),
    array(
        'title' => 'Выплаты',
        'items' => $payments,
    ),
    array(
        'title' => 'Экипировка и что иметь',
        'items' => $gear,
    ),
);

$callout_title = 'Перед стартом';
$callout_text  = 'Условия сервиса и городские требования меняются. Перед подачей заявки откройте правила сервиса и базу знаний и сверьте условия на текущую дату.';
?>
```
```php
<section class="yk-section yk-conditions">
    <div class="yk-container">

        <div class="yk-section-head">
            <h2 class="yk-section-head__title"><?php echo esc_html( $heading ); ?></h2>
            <p class="yk-section-head__lead"><?php echo esc_html( $lead ); ?></p>
        </div>

        <div class="yk-conditions__grid">
            <?php foreach ( $panels as $panel ) : ?>
                <?php if ( empty( $panel['items'] ) ) : ?>
                    <?php continue; ?>
                <?php endif; ?>
                <section class="yk-cond-panel">
                    <h3 class="yk-cond-panel__title"><?php echo esc_html( $panel['title'] ); ?></h3>
                    <ul class="yk-cond-panel__list">
                        <?php foreach ( $panel['items'] as $item ) : ?>
                            <li><?php echo esc_html( $item ); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </section>
            <?php endforeach; ?>
        </div>

        <div class="yk-callout">
            <p class="yk-callout__title"><?php echo esc_html( $callout_title ); ?></p>
            <p class="yk-callout__text"><?php echo esc_html( $callout_text ); ?></p>
        </div>

    </div>
</section>
```
---

## 5. Результат PHP lint

```
> php -l conditions.php
No syntax errors detected in C:\Users\user\Local Sites\ya-kurier\app\public\wp-content\themes\kadence-child\template-parts\city\conditions.php
```

PHP: `C:\Users\user\AppData\Roaming\Local\lightning-services\php-8.5.12+0\bin\win64\php.exe` (8.5.12).

---

## 6. Результаты изолированных stub-тестов

Метод: отдельный PHP-скрипт в `%TEMP%` (`yk3551_t.php`), **без загрузки WordPress**; определены только `ABSPATH`, класс-заглушка `WP_Post` и `esc_html()`. БД, ACF, опции и записи не затрагивались. Функция `yk_city_section_is_enabled()` подменялась картой доступности; в отдельном процессе (`php yk3551_t.php c`) функция **не определялась** (тест C).

Итог:
```
=== MAIN (A, B, D, E, ограничения) ===
SUMMARY pass=49 fail=0
=== C (функция проверки секций отсутствует) ===
SUMMARY pass=10 fail=0
```

### Тест A — Москва, все целевые секции доступны (`content_zone=true, steps=true, local=true`)
```
PASS  A panels=5
PASS  A h2=1
PASS  A h3=5 h1=0
PASS  A age 18+
PASS  A R1 formats
PASS  A KIS with pointer
PASS  A R3 termobag
PASS  A R4 appearance
PASS  A Stable income
PASS  A no form item
PASS  A callout
PASS  A li=28
PASS  A keys called
```
Вывод: 5 панелей, 1 H2, 5 H3, H1 нет; «Возраст — с 18 лет…», R1, КИС «АРТ» с отсылкой, R3, R4, «Стабильный доход» — присутствуют; пункта о получении формы нет; 28 пунктов; вызовы функции проверки — ровно `content_zone`, `steps`, `local`.

### Тест B — Москва, целевые секции недоступны (`content_zone=false, steps=false, local=false`)
```
PASS  B panels=5
PASS  B age 18+
PASS  B R1 absent
PASS  B KIS short
PASS  B KIS no pointer
PASS  B R3 absent
PASS  B R4 absent
PASS  B Stable income
PASS  B li=25
```
Вывод: возраст 18+ есть; R1 отсутствует; КИС «АРТ» остаётся в короткой формулировке «В Москве дополнительно понадобится регистрация в КИС «АРТ».» (без «шаги и список документов» / «в разделе «Как начать»»); R3 и R4 отсутствуют; «Стабильный доход» есть; 25 пунктов.

### Тест C — Москва, функция проверки секций отсутствует
```
PASS  C panels=5
PASS  C age 18+
PASS  C R1 absent
PASS  C KIS short present
PASS  C KIS pointer absent
PASS  C R3 absent
PASS  C R4 absent
PASS  C Stable income present
PASS  C li=25
PASS  C h3=5 h1=0
```
Поведение совпадает с тестом B.

### Тест D — Казань (`post_name = kazan`), все целевые секции доступны
```
PASS  D panels=5
PASS  D no age
PASS  D no R1
PASS  D no KIS
PASS  D no R3/R4
PASS  D no Stable income
PASS  D no Moskva word
PASS  D common items
PASS  D li=22
```
Подтверждено: нет «Возраст», R1, КИС, термосумки/внешнего вида, «Стабильного дохода»; подстрока «Москв» отсутствует во всём выводе; общие пункты на месте; 22 пункта (4+4+7+6+1).

### Тест E — некорректный контракт
```
PASS  E1 no args -> empty
PASS  E2 empty array -> empty
PASS  E3 stdClass -> empty
PASS  E4 WP_Post page -> empty
```
Во всех случаях вывод пустой (0 байт).

### Дополнительные проверки в том же прогоне
```
PASS  no <a / href
PASS  no id attribute
PASS  no style attribute
PASS  no svg
PASS  no checkmark symbol
PASS  no 16+
PASS  no 13%
PASS  no ne nuzhna
PASS  no form item
PASS  no ruble sign
PASS  single ul level A
PASS  single ul level B
PASS  single ul level D
PASS  no h1 in A/B/D
```

---

## 7. Проверки HTML-структуры и ограничений

| Проверка | Результат |
|---|---|
| Ровно один H2 | ✔ (1 `<h2>` в каждом выводе) |
| Пять тематических панелей | ✔ (`class="yk-cond-panel"` ×5: «Кто может», «Документы», «График и совмещение», «Выплаты», «Экипировка и что иметь») |
| H3 — заголовки панелей | ✔ (5 `<h3>`, H4 нет) |
| H1 отсутствует | ✔ |
| Вложенные списки | ✔ отсутствуют (`<ul` = `</ul>` = 5 в каждом выводе; пункты — строки внутри `<li>`) |
| Ссылки `<a>` | ✔ отсутствуют (`<a ` и `href` — 0 вхождений) |
| Новые HTML ID | ✔ отсутствуют (` id=` — 0) |
| Inline-стили | ✔ отсутствуют (`style=` — 0) |
| SVG/иконки/эмодзи | ✔ отсутствуют (`<svg` — 0; символ «✓» в текст не вставлялся) |
| Новые CSS-классы | ✔ не добавлены; используются только: `yk-section`, `yk-conditions`, `yk-container`, `yk-section-head`, `yk-section-head__title`, `yk-section-head__lead`, `yk-conditions__grid`, `yk-cond-panel`, `yk-cond-panel__title`, `yk-cond-panel__list`, `yk-callout`, `yk-callout__title`, `yk-callout__text` |
| Числовые обещания дохода | ✔ отсутствуют (знак `₽` — 0 вхождений) |
| Упоминания возраста 16+ | ✔ отсутствуют (`16+` — 0) |
| Ставка НДФЛ 13 % | ✔ отсутствует (`13%` — 0) |
| Утверждение «медкнижка обязательна / не нужна» | ✔ отсутствует (текст черновика осторожный; подстрока «не нужна» — 0) |
| Пункт о получении формы и экипировки | ✔ отсутствует |
| Московские требования в выводе для Казани | ✔ отсутствуют (ни «Возраст», ни КИС, ни термосумка/внешний вид, ни «Стабильный доход»; подстрока «Москв» — 0) |
| Экранирование | ✔ весь текст через `esc_html()`; динамических атрибутов нет |
| `--accent` | ✔ не применён (акцентная панель никем не назначена) |
| Модификатор callout | ✔ не применён (не назначен) |

---

## 8. Подтверждение, что БД, ACF и другие файлы не менялись

- **Изменён ровно один файл:** `wp-content/themes/kadence-child/template-parts/city/conditions.php` (240 Б → 14 263 Б; 12 → 180 строк; mtime 18.12.2026 20:21:30).
- Проверка по mtime за последние 60 минут: в теме изменений больше нет; `functions.php`, `inc/*`, другие partial, `assets/*`, `style.css` — без изменений; плагин `kurier-calculator` — без изменений.
- **База данных, ACF (схема и значения), опции WordPress, записи/страницы** — не изменялись: stub-тесты WordPress не загружали (только `ABSPATH`-константа, класс-заглушка `WP_Post` и `esc_html()`); `wp-load.php` не подключался; SQL/`update_option`/`update_post_meta` не выполнялись.
- HTTP-проверка (LocalWP запущен): `https://ya-kurier.local/` → 200, `/rabota-kurerom/moskva/` → 200, `/rabota-kurerom/kazan/` → 200. Это страницы legacy-шаблона; partial в них не участвует, поэтому код 200 подтверждает лишь отсутствие поломки сайта.
- Временные файлы стаба и резервная копия исходника находятся в `%TEMP%` (вне проекта) и в проект не входят.

---

## 9. Что осталось непроверенным

1. **Реальный рендер в WordPress.** `conditions.php` **не подключён** ни к `inc/sections.php` (реестр не подключён в `functions.php`), ни к `page-templates/page-city.php` (legacy-шаблон). Фактический вывод partial на городской странице в WordPress не проверялся; stub-тесты — изолированная эмуляция.
2. **Реальный результат `yk_city_section_is_enabled()` в WordPress.** Сейчас функции нет (см. `functions.php` строки 32–36 — подключены `post-types`, `assets`, `acf-schema`, `affiliate`, `template-tags`, без `sections.php`). В текущем состоянии вывод всегда соответствует тесту B/C (отсылки скрыты) — это ожидаемо до подключения реестра.
3. **Визуальное отображение.** В `assets/css/main.css` (9 032 Б) пока нет компонентных правил `.yk-conditions*`, `.yk-cond-panel*`, `.yk-callout*`, `.yk-section-head*` — стили ещё не перенесены; внешний вид на реальной странице не оценивался.
4. **Совместимость с `local`/`steps`/`content_zone` partial'ами** в реальной странице не проверялась, поскольку ни один из этих partial'ов (кроме `hero`, `calculator`, `formats`, `how-work`) не реализован, реестр не подключён.
5. **Rank Math / schema / canonical** — не затрагивались и в рамках этапа не проверялись.

---

## 10. Примечания и решения, требующие подтверждения

1. **Заголовок callout** `.yk-callout__title` = «Перед стартом»: взят из `MOSCOW_PAGE_DRAFT.md` строка 290 (название callout) и соответствует структуре §7.13 (`__title`, `__text`). В утверждённом наборе текстов был указан только текст callout. Если заголовок не нужен — удаляется одна строка (`<p class="yk-callout__title">…</p>`).
2. **Пустая панель** обработана защитой `if ( empty( $panel['items'] ) ) continue;` — фактически панели никогда не пусты (минимум 1 пункт), это страховка.
3. **Проверки доступности** `content_zone`/`steps`/`local` выполняются для всех городов (3 вызова на строку вывода); для не-Москвы их результаты не влияют на вывод (все московские элементы уже скрыты по `$is_moscow`).
4. **Акцентная панель** не назначена: ни спецификация, ни владелец не определили ключевую панель — `yk-cond-panel--accent` не используется.
5. **Резервная копия исходного файла**: `%TEMP%\yk3551_conditions_before.php` (если нужно восстановить заглушку — достаточно вернуть этот файл).

---

## Изменённые файлы

| Файл | Статус |
|---|---|
| `wp-content/themes/kadence-child/template-parts/city/conditions.php` | реализован (240 Б → 14 263 Б) |
| `Референс/STAGE3_04_5_5_1_CONDITIONS_IMPLEMENTATION_REPORT.md` | создан (этот отчёт) |

Иные файлы не изменялись. **Останавливаюсь. Следующая секция не начата, реестр секций не подключён, миграции/импорт не запускались.**


