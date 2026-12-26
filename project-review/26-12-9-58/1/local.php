<?php
/**
 * City page section: Local information (local).
 *
 * Stage 3-04.5.9.1 — implementation per STAGE3_04_5_9_0_LOCAL_IMPLEMENTATION_READINESS.md
 * and approved decisions Q1–Q10.
 *
 * Section #9 of the fixed order: … content_zone → audience → local → faq → final_cta.
 *
 * Data sources (ACF Free, read only through theme helpers; no direct ACF calls):
 * - 8A: WYSIWYG `city_local_requirements` — editorial HTML with its own H2/H3 inside
 *   the field, read through yk_city_field_html() (sanitised with wp_kses_post());
 * - 8B: four textarea lists (`city_features`, `popular_areas`, `transport_features`,
 *   `local_examples`), one item per line — yk_city_field() + yk_city_lines().
 *
 * Output (DESIGN_SYSTEM_SPEC §7.8; Q2/Q3/Q5/Q6/Q10):
 * section.yk-section.yk-local → .yk-container →
 *   (8A HTML | h2 «Особенности работы курьером в вашем городе» when 8A is empty) →
 *   per non-empty 8B field: h3 (ACF field label) → ul.yk-list.yk-list--bullets →
 *   li.yk-list__item (esc_html()).
 * 8A H2 is never duplicated (it lives inside the field). When 8A and all four lists
 * are empty the partial prints nothing (no empty section markup).
 *
 * Intentionally NOT used: `.yk-local__grid`, `.yk-local__block`, `.yk-local__fact`,
 * `.yk-local-faq` (CSS is not implemented yet; Q5 — no fact data; Q4 — local FAQ
 * pairs belong to faq.php). Not output: local_faq_*, city_data_verified (Q10=A),
 * ids/anchors (Q6=A), CTA, links, icons.
 *
 * Contract (D-3, STAGE3_04_4_2): the city comes only from `$args['post']`
 * (WP_Post, post_type = yc_city); no DB queries; no new functions/hooks/filters.
 * Helpers are optional: a missing helper means "no data".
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

/* --- 8A: editorial HTML block (its H2/H3 are inside the field) ------------- */

$local_html = function_exists( 'yk_city_field_html' ) ? yk_city_field_html( 'city_local_requirements', $city->ID ) : '';
$has_html   = is_string( $local_html ) && '' !== trim( $local_html );

/* --- 8B: four line-based lists, fixed order (ACF labels as H3) ------------ */

$list_fields = array(
    'city_features'      => 'Особенности города',
    'popular_areas'      => 'Популярные районы',
    'transport_features' => 'Особенности транспорта',
    'local_examples'     => 'Местные примеры',
);

$blocks = array();
if ( function_exists( 'yk_city_field' ) && function_exists( 'yk_city_lines' ) ) {
    foreach ( $list_fields as $field_name => $field_label ) {
        $items = yk_city_lines( yk_city_field( $field_name, $city->ID ) );
        if ( ! empty( $items ) ) {
            $blocks[] = array(
                'label' => $field_label,
                'items' => $items,
            );
        }
    }
}

/* --- Scenario C: nothing to show — no empty section markup ---------------- */

if ( ! $has_html && empty( $blocks ) ) {
    return;
}

/* --- Scenario B heading (only when there is no 8A H2 from the field) ------ */

$heading = 'Особенности работы курьером в вашем городе';

/* --- Astra Local: illustration + notice + editorial HTML -------------------- */

$local_image_id = function_exists( 'yk_astra_city_local_image_id' ) ? yk_astra_city_local_image_id( $city ) : 13;
$local_notice   = 'Условия сервиса и городские требования меняются. Перед подачей заявки откройте правила сервиса и базу знаний и сверьте условия на текущую дату.';
?>
<section class="yk-astra-city-section yk-astra-city-local">
    <div class="yk-astra-wrap">

        <div class="yk-astra-city-local__art">
            <?php echo function_exists( 'yk_astra_city_img' ) ? yk_astra_city_img( $local_image_id, '', 'yk-astra-city-local__img' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup is built and escaped in yk_astra_city_img(). ?>
        </div>

        <div class="yk-astra-city-notice">
            <?php echo function_exists( 'yk_astra_city_icon' ) ? yk_astra_city_icon( 'info' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static inline SVG. ?>
            <div><?php echo esc_html( $local_notice ); ?></div>
        </div>

        <?php if ( $has_html ) : ?>
            <div class="yk-astra-city-local__html">
                <?php echo $local_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 8A HTML from yk_city_field_html() is sanitised with wp_kses_post(). ?>
            </div>
        <?php else : ?>
            <h2 class="yk-astra-city-h2"><?php echo esc_html( $heading ); ?></h2>
        <?php endif; ?>

        <?php foreach ( $blocks as $block ) : ?>
            <h3 class="yk-astra-city-h3"><?php echo esc_html( $block['label'] ); ?></h3>
            <ul class="yk-astra-city-list yk-astra-city-list--bullets">
                <?php foreach ( $block['items'] as $item ) : ?>
                    <li><?php echo esc_html( $item ); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endforeach; ?>

    </div>
</section>

