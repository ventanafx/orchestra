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

/* --- Headings (Q1): Moscow wording verbatim from the draft; common otherwise */

$heading = $is_moscow
    ? 'Как начать работать курьером в Москве'
    : 'Как начать работать курьером';

$lead = $is_moscow
    ? 'Путь состоит из заявки, оформления по правилам сервиса и — в Москве — регистрации в городской системе КИС «АРТ». Сроки и детали уточняйте в приложении и на портале.'
    : 'Начните с заявки, пройдите необходимые этапы оформления и дождитесь, когда в приложении станут доступны дальнейшие действия. Порядок и детали оформления зависят от условий сервиса и выбранного способа сотрудничества.';

/* --- Steps (built in output order; numbers are generated in the template) -- */

$steps = array();

$steps[] = array(
    'title' => 'Оставьте заявку',
    'text'  => 'Оставьте заявку через партнёрскую программу и дождитесь дальнейших инструкций.',
    'items' => array(),
);

$steps[] = array(
    'title' => 'Оформление по правилам сервиса',
    'text'  => 'Сервис проверяет данные и проводит короткое обучение: на официальной странице упоминается быстрый старт — «анкета, короткое обучение — и вы готовы к доставкам». Порядок зависит от формата сотрудничества.',
    'items' => array(),
);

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
    if ( $conditions_available ) {
        $slots_text      = '';
        $slots_text_html = esc_html( 'После допуска выбирайте слоты в приложении и выходите на доставки. Виды слотов и лимиты — в разделе ' )
            . '<a href="' . esc_url( '#conditions' ) . '">' . esc_html( 'Условия и требования' ) . '</a>'
            . esc_html( '.' );
    } else {
        $slots_text      = 'После допуска выбирайте слоты в приложении и выходите на доставки.';
        $slots_text_html = '';
    }
} else {
    $slots_text      = 'Когда в приложении станут доступны слоты, выберите подходящее время и переходите к первым заказам.';
    $slots_text_html = '';
}

$steps[] = array(
    'title'     => 'Слоты и первые доставки',
    'text'      => $slots_text,
    'text_html' => $slots_text_html,
    'items'     => array(),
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
<section class="yk-astra-city-section" id="steps">
    <div class="yk-astra-wrap">
        <div class="yk-astra-city-panel yk-astra-city-begin">

            <h2 class="yk-astra-city-h2"><?php echo esc_html( $heading ); ?></h2>
            <p class="yk-astra-city-lead"><?php echo esc_html( $lead ); ?></p>

            <ol class="yk-astra-city-steps yk-astra-city-steps--begin" role="list">
                <?php $step_num = 0; ?>
                <?php foreach ( $steps as $step ) : ?>
                    <?php $step_num++; ?>
                    <li class="yk-astra-city-step">
                        <strong class="yk-astra-city-step__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $step_num ) ); ?></strong>
                        <h3 class="yk-astra-city-h3"><?php echo esc_html( $step['title'] ); ?></h3>
                        <p class="yk-astra-city-step__text"><?php echo ! empty( $step['text_html'] ) ? $step['text_html'] : esc_html( $step['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- text_html is built in this file from esc_html()/esc_url() parts; plain text is escaped by esc_html(). ?></p>
                        <?php if ( ! empty( $step['items'] ) ) : ?>
                            <ul class="yk-astra-city-list yk-astra-city-list--bullets">
                                <?php foreach ( $step['items'] as $item ) : ?>
                                    <li><?php echo esc_html( $item ); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ol>

            <div class="yk-astra-city-callout yk-astra-city-begin__callout">
                <p class="yk-astra-city-callout__text"><?php echo esc_html( $callout ); ?></p>
            </div>

            <?php if ( '' !== $cta_html ) : ?>
                <div class="yk-astra-city-cta yk-astra-city-begin__cta">
                    <?php echo $cta_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup is built and escaped by [yk_cta_button]. ?>
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>


