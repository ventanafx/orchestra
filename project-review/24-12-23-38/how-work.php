<?php
/**
 * City page section: How work is organized.
 *
 * Stage 3-04.5.4.1 — implementation per STAGE3_04_5_4_0_HOW_WORK_IMPLEMENTATION_READINESS.md.
 * Section #4 of the fixed order (hero → calculator → formats → how_work → …).
 *
 * Output (DESIGN_SYSTEM_SPEC.md §7.6): section.yk-section.yk-how-work →
 * .yk-container → .yk-section-head → ol.yk-steps (4 li.yk-step with
 * span.yk-step__num, h3.yk-step__title, p.yk-step__text) → closing paragraph.
 *
 * Contract (D-3, STAGE3_04_4_2): the city comes only from `$args['post']`
 * (WP_Post, post_type = yc_city); no global $post; no DB queries; no ACF,
 * no shortcodes; no id; no links.
 *
 * Texts: MOSCOW_PAGE_DRAFT.md rev 1.2, block 4 (verbatim). The only conditional
 * is the parenthetical reference to the «Условия и требования» section: it is
 * shown only when the `conditions` section is enabled.
 *
 * Not connected to the frontend yet (the sections registry is not wired in
 * functions.php; single-yc_city.php still renders the legacy template).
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

/* --- Conditional reference to the «Условия и требования» section (D-2 style) - */

$conditions_enabled = function_exists( 'yk_city_section_is_enabled' ) && yk_city_section_is_enabled( 'conditions', $city );

/* --- Approved texts (MOSCOW_PAGE_DRAFT.md rev 1.2, block 4) --------------- */

$heading = 'Как устроена работа курьера';
$lead    = 'Если коротко: вы выходите на смену, выполняете заказы и получаете вознаграждение по правилам сервиса. Порядок и детали зависят от сервиса и формата сотрудничества.';

$step4_base = 'Получаете оплату по правилам сервиса; периодичность зависит от формата сотрудничества';
$step4_text = $conditions_enabled
    ? $step4_base . ' (подробнее — в разделе «Условия и требования»).'
    : $step4_base . '.';

$steps = array(
    array(
        'num'   => '1',
        'title' => 'Смена в приложении',
        'text'  => 'Слот — это промежуток времени, в который вы планируете принимать заказы. Вы выбираете доступный слот и выходите на смену в приложении сервиса.',
    ),
    array(
        'num'   => '2',
        'title' => 'Заказ',
        'text'  => 'Получаете заказ и забираете его.',
    ),
    array(
        'num'   => '3',
        'title' => 'Доставка',
        'text'  => 'Доставляете заказ клиенту и передаёте его.',
    ),
    array(
        'num'   => '4',
        'title' => 'Вознаграждение',
        'text'  => $step4_text,
    ),
);

$note = 'Часть факторов от вас не зависит: загруженность смены, погода, дорожная ситуация. Они влияют на количество заказов и время в пути.';

/* --- Astra Process icons (Smartphone, PackageCheck, Navigation, Wallet) --- */

$step_icons = array( 'smartphone', 'package-check', 'navigation', 'wallet' );
?>
<section class="yk-astra-city-section">
    <div class="yk-astra-wrap">
        <div class="yk-astra-city-panel yk-astra-city-process">

            <h2 class="yk-astra-city-h2"><?php echo esc_html( $heading ); ?></h2>
            <p class="yk-astra-city-lead"><?php echo esc_html( $lead ); ?></p>

            <div class="yk-astra-city-steps">
                <?php foreach ( array_values( $steps ) as $index => $step ) : ?>
                    <div class="yk-astra-city-step">
                        <i class="yk-astra-city-step__icon" aria-hidden="true">
                            <?php echo function_exists( 'yk_astra_city_icon' ) ? yk_astra_city_icon( isset( $step_icons[ $index ] ) ? $step_icons[ $index ] : 'smartphone' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static inline SVG. ?>
                        </i>
                        <h3 class="yk-astra-city-h3"><?php echo esc_html( $step['title'] ); ?></h3>
                        <p class="yk-astra-city-step__text"><?php echo esc_html( $step['text'] ); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>

            <p class="yk-astra-city-process__note"><?php echo esc_html( $note ); ?></p>

        </div>
    </div>
</section>

