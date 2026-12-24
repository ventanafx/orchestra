<?php
/**
 * City page section: Calculator.
 *
 * Stage 3-04.5.2.4 — implementation per STAGE3_04_5_2_2_CALCULATOR_EDITORIAL_DECISIONS.md.
 *
 * Output (DESIGN_SYSTEM_SPEC.md §7.3):
 * section#calc.yk-section.yk-calc-section → .yk-container--wide → .yk-section-head →
 * .yk-calc-shell → warning (before widget) → [yandex_calc city="{post_title}" page_city="{post_title}"] →
 * mobile CTA (.yk-cta.yk-calc-mobile-cta) → explanation → methodology → .yk-calc-note.
 *
 * Contract (D-3, STAGE3_04_4_2): the city comes only from `$args['post']`
 * (WP_Post, post_type = yc_city); ACF is read with the explicit city ID;
 * the plugin shortcode and the affiliate CTA shortcode are used as-is.
 *
 * Not connected to the frontend yet: the sections registry is not wired in
 * functions.php, and single-yc_city.php still renders the legacy template.
 *
 * @package Kadence_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$city = ( isset( $args['post'] ) && ( $args['post'] instanceof WP_Post ) ) ? $args['post'] : null;
if ( ! $city || ! isset( $city->post_type ) || 'yc_city' !== $city->post_type ) {
    return;
}

$city_name = isset( $city->post_title ) ? trim( (string) $city->post_title ) : '';
if ( '' === $city_name ) {
    return; // An empty title would make the plugin silently fall back to Moscow.
}

if ( ! function_exists( 'shortcode_exists' ) || ! shortcode_exists( 'yandex_calc' ) || ! function_exists( 'do_shortcode' ) ) {
    return; // Do not output the section or raw shortcode text when the calculator is unavailable.
}

$calc_html = do_shortcode( '[yandex_calc city="' . esc_attr( $city_name ) . '" page_city="' . esc_attr( $city_name ) . '"]' );
if ( ! is_string( $calc_html ) || '' === trim( $calc_html ) || false !== strpos( $calc_html, '[yandex_calc' ) ) {
    return;
}

/* --- Mobile duplicate CTA (the plugin hides .calc-btn at <=820px, DS §7.3) - */

$cta_html = '';
if ( function_exists( 'shortcode_exists' ) && shortcode_exists( 'yk_cta_button' ) ) {
    $cta_html = do_shortcode( '[yk_cta_button text="Оставить заявку"]' );
}
if ( ! is_string( $cta_html ) || '' === trim( $cta_html ) || false !== strpos( $cta_html, '[yk_cta_button' ) ) {
    $cta_html = '';
}

/* --- Heading (D-CALC-01): prepositional ACF value, otherwise safe fallback - */

$prepositional = function_exists( 'yk_city_field' ) ? yk_city_field( 'city_name_prepositional', $city->ID ) : '';
$prepositional = is_string( $prepositional ) ? trim( $prepositional ) : '';

$heading = ( '' !== $prepositional )
    ? sprintf( 'Калькулятор дохода курьера в %s', $prepositional )
    : sprintf( 'Калькулятор дохода курьера в городе %s', $city_name );

/* --- Approved texts (D-CALC-02 … D-CALC-06) ------------------------------ */

$lead = 'Выберите формат, дни и часы — калькулятор покажет ориентировочный расчёт за условные 4 недели (28 дней) по данным партнёрской программы. Это ориентир, а не обещание заработка.';

$warning = 'Калькулятор показывает ориентировочную оплату за доставки за условные 4 недели (28 дней). Реферальный бонус выводится отдельно.';

$read_items = array(
    'Базовая часть рассчитывается за условные четыре недели (28 дней), а не за календарный месяц.',
    'Реферальный бонус показывается отдельно и в основной результат не входит.',
    'Количество приглашённых по умолчанию — 0; его можно изменить кнопками «+» и «−».',
);

$calc_result_1 = 'Калькулятор считает ориентировочный результат за условные 4 недели. Он зависит от выбранного формата, количества часов в день и дней в неделю. Этот период не равен календарному месяцу.';
$calc_result_2 = 'Реферальный бонус рассчитывается отдельно от оплаты за доставки.';

$excluded_items = array(
    'чаевые;',
    'разовые надбавки и акции, не заложенные в ставку;',
    'налоги;',
    'время простоя;',
    'расходы на топливо и парковку (для автомобиля).',
);

$depends_items = array(
    'формат: у пешего, вело- и автокурьера разные ставки;',
    'количество часов в день и дней в неделю;',
    'город;',
    'число приглашённых (для реферальной надбавки).',
);

$depends_note = 'На реальный доход также влияет фактическая загруженность смены и другие факторы, которые калькулятор не учитывает.';

$data_note = 'Ставки — из данных партнёрской программы (это не официально опубликованные тарифы сервиса).';

$disclaimer = 'Расчёт не является гарантией фактического заработка или офертой. Ставки и условия могут меняться — сверяйтесь с действующими правилами сервиса и партнёрской программы.';
?>
<section class="yk-astra-city-section yk-astra-city-calc" id="calc">
    <div class="yk-astra-wrap">

        <h2 class="yk-astra-city-h2"><?php echo esc_html( $heading ); ?></h2>
        <p class="yk-astra-city-lead"><?php echo esc_html( $lead ); ?></p>

        <div class="yk-astra-city-panel yk-astra-city-calc__panel">

            <div class="yk-astra-city-calc__warning">
                <?php echo esc_html( $warning ); ?>
            </div>

            <div class="yk-astra-city-calc__embed">
                <?php echo $calc_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- output of the existing [yandex_calc] shortcode. ?>
            </div>

            <?php if ( '' !== $cta_html ) : ?>
                <div class="yk-astra-city-cta yk-astra-city-calc__cta">
                    <?php echo $cta_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup is built and escaped by [yk_cta_button]. ?>
                </div>
            <?php endif; ?>

        </div>

        <div class="yk-astra-city-calc__method">
            <h3 class="yk-astra-city-h3">Как читать результат</h3>
            <ul class="yk-astra-city-list yk-astra-city-list--bullets">
                <?php foreach ( $read_items as $item ) : ?>
                    <li><?php echo esc_html( $item ); ?></li>
                <?php endforeach; ?>
            </ul>

            <h3 class="yk-astra-city-h3">Как рассчитывается результат</h3>
            <p><?php echo esc_html( $calc_result_1 ); ?></p>
            <p><?php echo esc_html( $calc_result_2 ); ?></p>

            <h3 class="yk-astra-city-h3">Что не входит в расчёт</h3>
            <ul class="yk-astra-city-list yk-astra-city-list--bullets">
                <?php foreach ( $excluded_items as $item ) : ?>
                    <li><?php echo esc_html( $item ); ?></li>
                <?php endforeach; ?>
            </ul>

            <h3 class="yk-astra-city-h3">От чего зависит результат</h3>
            <ul class="yk-astra-city-list yk-astra-city-list--bullets">
                <?php foreach ( $depends_items as $item ) : ?>
                    <li><?php echo esc_html( $item ); ?></li>
                <?php endforeach; ?>
            </ul>
            <p><?php echo esc_html( $depends_note ); ?></p>

            <h3 class="yk-astra-city-h3">Какие данные используются</h3>
            <p><?php echo esc_html( $data_note ); ?></p>

            <p class="yk-astra-city-calc__note"><?php echo esc_html( $disclaimer ); ?></p>
        </div>

    </div>
</section>

