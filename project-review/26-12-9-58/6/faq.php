<?php
/**
 * City page section: FAQ (faq).
 *
 * Stage 3-04.5.10.3 — implementation per
 * STAGE3_04_5_10_1_FAQ_EDITORIAL_FINALIZATION.md (P1/P2),
 * STAGE3_04_5_10_2_FAQ_IMPLEMENTATION_READINESS.md and
 * STAGE3_04_5_10_2_1_FAQ_TECHNICAL_DECISIONS.md (RD-1…RD-6).
 *
 * Section #10 of the fixed order: … local → faq → final_cta.
 *
 * Sources / output order:
 * 1) Q1–Q7 — yk_city_common_faq() (approved common set, same for all cities);
 * 2) Q8 «С какого возраста можно стать курьером в Москве?» — only when
 *    `post_name === 'moskva'` (RD-1); the pair lives in this file;
 * 3) local pairs — yk_city_local_faq( $city ) (both fields must be filled).
 *
 * Output (DESIGN_SYSTEM_SPEC §7.9; RD-2/RD-4):
 * section.yk-section.yk-faq-section → .yk-container → .yk-section-head
 * (h2.yk-section-head__title «Частые вопросы») → div.yk-faq →
 * details.yk-faq__item → summary.yk-faq__q (first child; text in <span>) →
 * div.yk-faq__a > <p>.
 *
 * RD-2: the open/close marker is a CSS pseudo-element — no SVG/icons here.
 * RD-3: no automatic de-duplication (duplicate control is editorial).
 * RD-5: `section_faq` is checked by the sections registry, not here.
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

/* --- Collect items: common Q1–Q7 → Q8 (Moscow only) → local pairs -------- */

$items = array();

if ( function_exists( 'yk_city_common_faq' ) ) {
    foreach ( (array) yk_city_common_faq() as $item ) {
        if ( ! is_array( $item ) || ! isset( $item['q'], $item['a'] ) || ! is_string( $item['q'] ) || ! is_string( $item['a'] ) ) {
            continue;
        }
        $question = trim( $item['q'] );
        $answer   = trim( $item['a'] );
        if ( '' !== $question && '' !== $answer ) {
            $items[] = array(
                'q' => $question,
                'a' => $answer,
            );
        }
    }
}

/* Q8 — Moscow only (RD-1); wording verbatim from the approved document. */
if ( isset( $city->post_name ) && 'moskva' === $city->post_name ) {
    $items[] = array(
        'q' => 'С какого возраста можно стать курьером в Москве?',
        'a' => 'По официальной странице сервиса — с 18 лет.',
    );
}

if ( function_exists( 'yk_city_local_faq' ) ) {
    foreach ( (array) yk_city_local_faq( $city ) as $item ) {
        if ( ! is_array( $item ) || ! isset( $item['q'], $item['a'] ) || ! is_string( $item['q'] ) || ! is_string( $item['a'] ) ) {
            continue;
        }
        $question = trim( $item['q'] );
        $answer   = trim( $item['a'] );
        if ( '' !== $question && '' !== $answer ) {
            $items[] = array(
                'q' => $question,
                'a' => $answer,
            );
        }
    }
}

if ( empty( $items ) ) {
    return;
}

$heading = 'Частые вопросы';
?>
<section class="yk-astra-city-section yk-astra-city-faq" id="faq">
    <div class="yk-astra-wrap">

        <div class="yk-astra-city-questions yk-astra-city-questions--faq">
            <div class="yk-astra-city-questions__intro">
                <h2 class="yk-astra-city-h2"><?php echo esc_html( $heading ); ?></h2>
                <div class="yk-astra-city-questions__art">
                    <?php echo function_exists( 'yk_astra_city_img' ) ? yk_astra_city_img( 12, '', 'yk-astra-city-questions__img' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup is built and escaped in yk_astra_city_img(). ?>
                </div>
            </div>

            <div class="yk-astra-city-accordion">
                <?php foreach ( $items as $item ) : ?>
                    <details class="yk-astra-city-acc">
                        <summary class="yk-astra-city-acc__summary"><span><?php echo esc_html( $item['q'] ); ?></span></summary>
                        <div class="yk-astra-city-acc__body"><p><?php echo nl2br( esc_html( $item['a'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- esc_html() is applied first; nl2br() only adds <br /> tags. ?></p></div>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</section>

