<?php
/**
 * City page shortcode wrappers (ASTRA-M5.0A pilot; kept for the future M5).
 *
 * - [yk_city_breadcrumbs] — outputs the existing yk_city_breadcrumbs() markup;
 * - [yk_city_calc]        — outputs the existing [yandex_calc] for the current
 *                           yc_city post (city/page_city = post title).
 *
 * The wrappers do not duplicate or modify existing functions/shortcodes and
 * do not affect the legacy city template unless the shortcodes are used.
 *
 * @package Kadence_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'yk_city_breadcrumbs_shortcode' ) ) {
    /**
     * [yk_city_breadcrumbs] — existing city breadcrumbs markup.
     *
     * @return string
     */
    function yk_city_breadcrumbs_shortcode() {
        if ( ! function_exists( 'yk_city_breadcrumbs' ) ) {
            return '';
        }

        ob_start();
        yk_city_breadcrumbs();
        return (string) ob_get_clean();
    }
}
add_shortcode( 'yk_city_breadcrumbs', 'yk_city_breadcrumbs_shortcode' );

if ( ! function_exists( 'yk_city_calc_shortcode' ) ) {
    /**
     * [yk_city_calc] — existing [yandex_calc] for the current city post.
     *
     * The calculator plugin, its data and JS are not modified; the city is
     * taken from the current yc_city post title (same as the city partial).
     *
     * @return string
     */
    function yk_city_calc_shortcode() {
        if ( ! function_exists( 'shortcode_exists' ) || ! shortcode_exists( 'yandex_calc' ) || ! function_exists( 'do_shortcode' ) ) {
            return '';
        }

        $post = get_post();
        if ( ! ( $post instanceof WP_Post ) || 'yc_city' !== $post->post_type ) {
            $post = get_queried_object();
        }
        if ( ! ( $post instanceof WP_Post ) || 'yc_city' !== $post->post_type ) {
            return '';
        }

        $city = isset( $post->post_title ) ? trim( (string) $post->post_title ) : '';
        if ( '' === $city ) {
            return '';
        }

        $calc_html = do_shortcode( '[yandex_calc city="' . esc_attr( $city ) . '" page_city="' . esc_attr( $city ) . '"]' );

        if ( ! is_string( $calc_html ) || '' === trim( $calc_html ) || false !== strpos( $calc_html, '[yandex_calc' ) ) {
            return '';
        }

        return $calc_html;
    }
}
add_shortcode( 'yk_city_calc', 'yk_city_calc_shortcode' );
