# STAGE 3-04.5.11.1 — Отчёт о реализации секции `final_cta`

**Дата:** 19.12.2026. **Основание:** `STAGE3_04_5_11_0_FINAL_CTA_IMPLEMENTATION_READINESS.md`, утверждённые редакционные решения GD-1…GD-4.

---

## 1. Изменённые файлы

| Файл | Действие |
|---|---|
| `template-parts/city/final-cta.php` | заглушка (222 Б) → реализация (4 222 Б) |
| `Референс/STAGE3_04_5_11_1_FINAL_CTA_IMPLEMENTATION_REPORT.md` | создан (этот отчёт) |

Другие файлы не изменялись (подтверждение — §7).

---

## 2. Размер и количество строк итогового partial

| | До | После | Изменение |
|---|---|---|---|
| Байт | 222 | **4 222** | +4 000 |
| Строк | 11–12 | **82** | — |
| git numstat | — | **+74 / −4** | — |

`php -l template-parts/city/final-cta.php` → **No syntax errors detected**.

---

## 3. Итоговый код partial (82 строки)

```php
<?php
/**
 * City page section: Final CTA (final_cta).
 *
 * Stage 3-04.5.11.1 — implementation per
 * STAGE3_04_5_11_0_FINAL_CTA_IMPLEMENTATION_READINESS.md and approved
 * editorial decisions GD-1…GD-4.
 *
 * Section #11 of the fixed order: … local → faq → **final_cta**.
 *
 * Approved content (verbatim, do not paraphrase):
 * - H2: «Рассматриваете работу курьером в вашем городе?»;
 * - lead: «Если вы рассматриваете такую работу, можете ознакомиться с условиями
 *   сотрудничества и оставить заявку. Решение о подключении курьера принимается
 *   сервисом и партнёром.»;
 * - button: [yk_cta_button text="Оставить заявку" size="large"] inside <div class="yk-cta">;
 * - disclaimer: «Мы — независимый партнёрский проект. …» (see $disclaimer below).
 *
 * Output (DESIGN_SYSTEM_SPEC.md §7.10):
 * section.yk-section.yk-final → .yk-container → .yk-final__panel →
 *   h2 → p.yk-final__lead → div.yk-cta ([yk_cta_button]) → p.yk-final__disclaimer.
 *
 * D-1: this partial never checks `section_final_cta` and never checks the
 * affiliate URL for visibility — the registry decides (toggle). When
 * `yk_workle_url` is empty, [yk_cta_button] renders an inactive <span>
 * without <a>/href; no fake URLs, no `#`, no `YOUR_AFFILIATE_LINK`.
 *
 * Contract (D-3): the city comes only from `$args['post']` (WP_Post,
 * post_type = yc_city); no DB queries; no direct ACF calls; no new
 * functions/hooks/filters; the global `$post` is not touched.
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

/* --- Approved texts (GD-1…GD-3; verbatim) --------------------------------- */

$heading    = 'Рассматриваете работу курьером в вашем городе?';
$lead       = 'Если вы рассматриваете такую работу, можете ознакомиться с условиями сотрудничества и оставить заявку. Решение о подключении курьера принимается сервисом и партнёром.';
$disclaimer = 'Мы — независимый партнёрский проект. Переход осуществляется по партнёрской ссылке; решение о сотрудничестве принимает сервис. Расчёт в калькуляторе ориентировочный и не является офертой.';

/* --- CTA via the project shortcode (single call; safe when URL is empty) -- */

$cta_html = '';
if ( function_exists( 'shortcode_exists' ) && shortcode_exists( 'yk_cta_button' ) ) {
    $cta_html = do_shortcode( '[yk_cta_button text="Оставить заявку" size="large"]' );
}
if ( ! is_string( $cta_html ) || '' === trim( $cta_html ) || false !== strpos( $cta_html, '[yk_cta_button' ) ) {
    $cta_html = '';
}
?>
<section class="yk-section yk-final">
    <div class="yk-container">

        <div class="yk-final__panel">
            <h2><?php echo esc_html( $heading ); ?></h2>
            <p class="yk-final__lead"><?php echo esc_html( $lead ); ?></p>

            <?php if ( '' !== $cta_html ) : ?>
                <div class="yk-cta">
                    <?php echo $cta_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup is built and escaped by [yk_cta_button]. ?>
                </div>
            <?php endif; ?>

            <p class="yk-final__disclaimer"><?php echo esc_html( $disclaimer ); ?></p>
        </div>

    </div>
</section>
```

**Существенный diff (относительно заглушки):** удалены 4 строки заглушки (`placeholder`-докблок и `if ( ! defined( 'ABSPATH' ) ) exit;`), добавлены докблок секции, guard, тексты GD-1…GD-3, вызов шорткода и разметка §7.10.

## 4. Результаты проверок

### 4.1. `php -l`
`template-parts/city/final-cta.php` — **No syntax errors detected**.

### 4.2. Изолированные stub-тесты (без WordPress, `%TEMP%`, удалены) — **33 PASS / 0 FAIL**

| Блок | Проверки |
|---|---|
| Контракт (C1–C5) | нет `$args`; пустой массив; `post` — строка; `stdClass`; `WP_Post` с `post_type='page'` → пустой вывод |
| Рендер (V1–V16) | 1 `<h2>`; точный текст H2; точный лид; точный дисклеймер; `section.yk-section.yk-final` + `.yk-container` + `.yk-final__panel`; ровно 1 `.yk-cta`; ровно 1 `.yk-cta-wrap`; `do_shortcode` вызван 1 раз; разметка шорткода внутри `.yk-cta`; нет `<a>`; нет `href`; нет `<h1>`/`<svg>`/` id="`; нет legacy-классов (`yc-final`, `lc-spoiler`); неактивный `<span>` (`yk-cta-btn--disabled`, `aria-disabled="true"`); нет `YOUR_AFFILIATE_LINK`/`href="#"`; вывод одинаков для «Москвы» и «Казани» |
| Шорткод недоступен (S1–S4) | `.yk-cta` не выводится; заголовок/лид/дисклеймер остаются; нет сырого `[yk_cta_button`; `do_shortcode` не вызывается |
| Нераскрытый шорткод (U1) | результат `[yk_cta_button …]` трактуется как пустой → `.yk-cta` не выводится, текст шорткода в HTML не попадает |
| Исходник (SRC1–SRC7, проверка по коду без комментариев через `token_get_all`) | `esc_html()` применён к `$heading`, `$lead`, `$disclaimer`; ровно один вызов `do_shortcode(`; один шорткод-литерал `[yk_cta_button text="Оставить заявку" size="large"]`; нет `section_final_cta`/`yk_workle_url`/`yk_get_affiliate_url`/`yk_is_affiliate_ready`; нет `get_field(`, `$wpdb`, `WP_Query`, `GLOBALS`, `global $post`; нет `YOUR_AFFILIATE_LINK`/`YK_AFFILIATE_LINK`/`href="#"`; новых функций нет |

> Примечание: первый прогон дал 31/33 — два FAIL были ложными: строки `section_final_cta`, `yk_workle_url`, `YOUR_AFFILIATE_LINK` встречались только в докблоке-комментарии (описание контракта). Тест уточнён: проверка исходника выполняется по коду без комментариев (`token_get_all`), после чего — 33/33.

### 4.3. Проверки по заданию

| Проверка | Результат |
|---|---|
| `php -l` | OK |
| Контракт `$args['post']` | выполнен: только `$args['post']`, `WP_Post`, `post_type === 'yc_city'`, иначе `return` (строки 40–46) |
| Невалидный аргумент | C1–C5 — пустой вывод |
| Тексты совпадают с утверждёнными | V2–V4 — точное совпадение H2, лида, дисклеймера (посимвольно) |
| Ровно один вызов шорткода | V8/SRC2/SRC3 — один `do_shortcode` и один литерал `[yk_cta_button …]` |
| При пустом URL нет `<a>` и `href` | V10, V11, V14, V15 (stub с разметкой неактивного `<span>`) |
| Нет фиктивных ссылок | V15, SRC6 (`YOUR_AFFILIATE_LINK`, `href="#"`, `#` — отсутствуют) |
| Побочные изменения | §7 — других изменений нет |

---

## 5. Рендеринг Москвы (ID 13) и Казани (ID 19)

**Ограничение среды:** на момент выполнения этапа локальный MySQL (Local) **остановлен** (`mysqld=False`); `wp-load.php` возвращает «Ошибка установки соединения с базой данных». Поэтому **реальный WordPress-рендер для ID 13 / 19 в этом прогоне не выполнен** — вместо него:
- выполнены изолированные stub-тесты (§4.2), в т. ч. «город-независимость» (V16: вывод для `moskva` и `kazan` идентичен);
- использованы ранее подтверждённые `[WP]`-данные из аудита 3-04.5.11.0 (тот же день, до остановки БД): `get_post(13)` → `yc_city:moskva`, `get_post(19)` → `yc_city:kazan`; `section_final_cta` = 1 у обоих; `yk_workle_url=''`, `yk_get_affiliate_url()=''`, `yk_is_affiliate_ready()=no`; вывод `[yk_cta_button text="Оставить заявку" size="large"]` → 479 Б, `has_a=no`, `has_span=yes`, `disabled=yes`, `href=no`.

**Что нужно перепроверить после запуска Local (MySQL):** read-only рендер partial для `get_post(13)` и `get_post(19)` (команда — та же, что в §12 отчёта 3-04.5.11.0): 1 `<h2>`, 1 `.yk-final__panel`, 1 `.yk-cta`, 1 `.yk-cta-wrap`, неактивный `<span>` без `<a>`/`href`. Ожидаемый результат — идентичен stub-прогону, так как partial не зависит от БД/города, кроме guard.

---

## 6. Поведение кнопки при пустом URL

- `yk_workle_url` = `''` → `yk_get_affiliate_url()` = `''` → `[yk_cta_button]` выводит неактивный `<span class="yk-cta-btn yk-cta-primary yk-cta-btn--disabled" aria-disabled="true">` — **без `<a>`, без `href`** (подтверждено `[WP]` в 3-04.5.11.0; код шорткода не менялся).
- Partial выводит результат шорткода **как есть** внутри `<div class="yk-cta">` (строки 71–75), ничего не подменяет и ссылок не формирует.
- Секция при этом **не скрывается** (D-1): выводятся заголовок, лид, неактивная кнопка и дисклеймер; проверка `section_final_cta`/URL в partial отсутствует.
- Нет `href="#"`, пустых ссылок, `YOUR_AFFILIATE_LINK`, `YK_AFFILIATE_LINK`.
- Если шорткод недоступен или вернул нераскрытый текст — `.yk-cta` не выводится целиком, остальные элементы секции остаются (S1–S4, U1).

## 7. Подтверждение отсутствия изменений других файлов, ACF и БД

- **Изменён только один рабочий файл** — `template-parts/city/final-cta.php` (newest mtime в теме: 19.12.2026 09:43:14; предыдущий — `faq.php` 01:55:44, `template-tags.php` 01:55:18, `local.php` 00:11:07 — без изменений).
- **Не изменялись:** `functions.php` (`inc/sections.php` не подключён — `sections_required=0`), `inc/sections.php`, `inc/affiliate.php`, `inc/template-tags.php`, `inc/acf-schema.php`, `inc/assets.php`, `inc/post-types.php`, остальные 10 partials, `single-yc_city.php`, `page-templates/page-city.php`, `assets/css/*`, `assets/js/*`, `style.css`.
- **ACF и БД не изменялись** — записи не выполнялись; `wp-load` в этом прогоне даже не выполнялся (MySQL остановлен) → записи невозможны в принципе.
- **Настройки WordPress не изменялись**; GD-5 (🚀/`.yk-cta-note`) и GD-6 (`data-event`) не трогались.
- Временные файлы в `%TEMP%` (бэкап заглушки, stub-тест, ping-скрипт, wp-тест) удалены.

---

## 8. Ограничения проверки

1. **Реальный WordPress-рендер (ID 13 / 19) не выполнен** — локальная БД (Local MySQL) остановлена на момент этапа (`mysqld=False`, wp-load → ошибка соединения с БД). Проверка выполнена изолированно (stub, 33/33) + опора на `[WP]`-данные из аудита 3-04.5.11.0. Требуется повторный read-only прогон после запуска Local.
2. **Реестр не подключён** — секция в составе страницы не проверялась (вне этапа; RD-6).
3. **CSS `.yk-final*`/`.yk-cta` отсутствует** — визуально секция не проверялась (CSS-этап 3-07).
4. **Шорткод**: в stub-тесте использован заменитель разметки неактивной кнопки; поведение реального `[yk_cta_button]` при пустом URL подтверждено `[WP]` ранее (3-04.5.11.0) и не менялось.
5. **`section_final_cta` = 0 (выключенная секция)** — не проверялось: это логика реестра (`sections.php:188–190`), не partial; в runtime реестр не загружен.

---

## 9. Итоговый статус

**Реализовано.** `template-parts/city/final-cta.php` — 82 строки, 4 222 Б:
- контракт D-3 (`ABSPATH`, `$args['post']`, `WP_Post`, `yc_city`, без SQL/ACF/глобального `$post`, без новых функций);
- утверждённые тексты GD-1…GD-3 дословно (H2 «Рассматриваете работу курьером в вашем городе?»; лид; дисклеймер), `esc_html()` для всех трёх;
- ровно один вызов `[yk_cta_button text="Оставить заявку" size="large"]` внутри `<div class="yk-cta">`;
- разметка §7.10: `.yk-section.yk-final` → `.yk-container` → `.yk-final__panel` → `h2` → `.yk-final__lead` → `.yk-cta` → `.yk-final__disclaimer`;
- D-1: секция не скрывается при пустом URL, неактивная кнопка без `<a>`/`href`, `section_final_cta` в partial не проверяется;
- `php -l` — OK; stub-тесты — **33/33 PASS**; других изменений нет.

**Ограничение:** реальный рендер через WordPress (Москва/Казань) не выполнен из-за остановленной локальной БД — перепроверить после запуска Local.

Работа остановлена. CSS и интеграция секций не начаты.

---

## Изменённые/созданные файлы (этот этап)

| Файл | Действие |
|---|---|
| `wp-content/themes/kadence-child/template-parts/city/final-cta.php` | заглушка → реализация (222 → 4 222 Б) |
| `Референс/STAGE3_04_5_11_1_FINAL_CTA_IMPLEMENTATION_REPORT.md` | создан (этот отчёт) |


