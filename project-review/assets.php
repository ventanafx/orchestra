<?php
/**
 * Assets module: central styles/scripts enqueue.
 *
 * Current responsibilities (Stage 2):
 * - preserves legacy assets behavior unchanged: conversion.css, calculator.js;
 * - enqueues new central skeleton files: assets/css/main.css, assets/js/main.js.
 *
 * @package Kadence_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function yk_enqueue_assets() {
    // Legacy assets kept for compatibility (same handles/versions as before Stage 2).
    wp_enqueue_style(
        'yk-conversion-css',
        get_stylesheet_directory_uri() . '/assets/css/conversion.css',
        array(),
        '1.0.0'
    );

    // New central stylesheet (skeleton, empty of rules for now).
    wp_enqueue_style(
        'yk-main-css',
        get_stylesheet_directory_uri() . '/assets/css/main.css',
        array( 'yk-conversion-css' ),
        '0.1.1'
    );

    // Astra foundation: design tokens and local Onest @font-face only (ASTRA-WP-01).
    // Cache-busting by filemtime; no global element rules are declared here yet.
    $yk_astra_foundation = get_stylesheet_directory() . '/assets/css/astra-foundation.css';

    if ( file_exists( $yk_astra_foundation ) ) {
        wp_enqueue_style(
            'yk-astra-foundation-css',
            get_stylesheet_directory_uri() . '/assets/css/astra-foundation.css',
            array( 'yk-main-css' ),
            (string) filemtime( $yk_astra_foundation )
        );
    }

    // Astra shell: public header, dialogs and footer (ASTRA-WP-02).
    // Child Theme Configurator rewrites the `ver` argument to the theme Version,
    // so a separate `ykv` query arg (filemtime) is used as the real cache buster.
    $yk_astra_shell_css = get_stylesheet_directory() . '/assets/css/astra-shell.css';

    if ( file_exists( $yk_astra_shell_css ) ) {
        $yk_astra_shell_css_ver = (string) filemtime( $yk_astra_shell_css );
        wp_enqueue_style(
            'yk-astra-shell-css',
            add_query_arg( 'ykv', $yk_astra_shell_css_ver, get_stylesheet_directory_uri() . '/assets/css/astra-shell.css' ),
            array( 'yk-astra-foundation-css' ),
            $yk_astra_shell_css_ver
        );
    }

    // Kadence-first chrome (ASTRA-M2): maps native Kadence Header/Footer Builder
    // markup to the Astra look; loaded after the shell styles (reuses its classes).
    $yk_kadence_chrome_css = get_stylesheet_directory() . '/assets/css/kadence-chrome.css';

    if ( file_exists( $yk_kadence_chrome_css ) ) {
        $yk_kadence_chrome_css_ver = (string) filemtime( $yk_kadence_chrome_css );
        wp_enqueue_style(
            'yk-kadence-chrome-css',
            add_query_arg( 'ykv', $yk_kadence_chrome_css_ver, get_stylesheet_directory_uri() . '/assets/css/kadence-chrome.css' ),
            array( 'yk-astra-shell-css' ),
            $yk_kadence_chrome_css_ver
        );
    }

    wp_enqueue_script(
        'yk-calculator-js',
        get_stylesheet_directory_uri() . '/assets/js/calculator.js',
        array(),
        '1.0.0',
        true
    );

    // New central JS (skeleton, no behavior yet).
    wp_enqueue_script(
        'yk-main-js',
        get_stylesheet_directory_uri() . '/assets/js/main.js',
        array(),
        '0.1.0',
        true
    );

    // Astra shell behaviour: native dialogs and city filter (ASTRA-WP-02).
    // Same `ykv` cache-busting argument as the shell stylesheet.
    $yk_astra_shell_js = get_stylesheet_directory() . '/assets/js/astra-shell.js';

    if ( file_exists( $yk_astra_shell_js ) ) {
        $yk_astra_shell_js_ver = (string) filemtime( $yk_astra_shell_js );
        wp_enqueue_script(
            'yk-astra-shell-js',
            add_query_arg( 'ykv', $yk_astra_shell_js_ver, get_stylesheet_directory_uri() . '/assets/js/astra-shell.js' ),
            array(),
            $yk_astra_shell_js_ver,
            true
        );
    }

    // Astra homepage (ASTRA-WP-03; CSS switched to the block layer in ASTRA-M4):
    // styles and behaviour for the front page only. The block-based homepage uses
    // assets/css/astra-home-blocks.css (core Gutenberg / Kadence blocks); the
    // previous astra-home.css is kept in the theme for reference and rollback.
    if ( function_exists( 'is_front_page' ) && is_front_page() ) {
        $yk_astra_home_css = get_stylesheet_directory() . '/assets/css/astra-home-blocks.css';

        if ( file_exists( $yk_astra_home_css ) ) {
            $yk_astra_home_css_ver = (string) filemtime( $yk_astra_home_css );
            wp_enqueue_style(
                'yk-astra-home-blocks-css',
                add_query_arg( 'ykv', $yk_astra_home_css_ver, get_stylesheet_directory_uri() . '/assets/css/astra-home-blocks.css' ),
                array( 'yk-astra-shell-css' ),
                $yk_astra_home_css_ver
            );
        }

        $yk_astra_home_js = get_stylesheet_directory() . '/assets/js/astra-home.js';

        if ( file_exists( $yk_astra_home_js ) ) {
            $yk_astra_home_js_ver = (string) filemtime( $yk_astra_home_js );
            wp_enqueue_script(
                'yk-astra-home-js',
                add_query_arg( 'ykv', $yk_astra_home_js_ver, get_stylesheet_directory_uri() . '/assets/js/astra-home.js' ),
                array(),
                $yk_astra_home_js_ver,
                true
            );
        }
    }

    // Astra city pages (ASTRA-WP-04): styles only on single yc_city pages.
    if ( function_exists( 'is_singular' ) && is_singular( 'yc_city' ) ) {
        $yk_astra_city_css = get_stylesheet_directory() . '/assets/css/astra-city.css';

        if ( file_exists( $yk_astra_city_css ) ) {
            $yk_astra_city_css_ver = (string) filemtime( $yk_astra_city_css );
            wp_enqueue_style(
                'yk-astra-city-css',
                add_query_arg( 'ykv', $yk_astra_city_css_ver, get_stylesheet_directory_uri() . '/assets/css/astra-city.css' ),
                array( 'yk-astra-shell-css' ),
                $yk_astra_city_css_ver
            );
        }

        // Astra-M5.1: block template styles (scoped to .yk-city-page, only present in the Kadence Element).
        // Only for the city migrated to the Element (Moscow, ID 13); other cities keep the legacy markup.
        if ( 13 === (int) get_queried_object_id() ) {
            $yk_astra_city_blocks_css = get_stylesheet_directory() . '/assets/css/astra-city-blocks.css';

            if ( file_exists( $yk_astra_city_blocks_css ) ) {
                $yk_astra_city_blocks_ver = (string) filemtime( $yk_astra_city_blocks_css );
                wp_enqueue_style(
                    'yk-astra-city-blocks-css',
                    add_query_arg( 'ykv', $yk_astra_city_blocks_ver, get_stylesheet_directory_uri() . '/assets/css/astra-city-blocks.css' ),
                    array( 'yk-astra-shell-css' ),
                    $yk_astra_city_blocks_ver
                );
            }
        }
    }

    // Astra city catalog (ASTRA-WP-05): /rabota-kurerom/ archive only.
    if ( function_exists( 'is_post_type_archive' ) && is_post_type_archive( 'yc_city' ) ) {
        $yk_astra_catalog_css = get_stylesheet_directory() . '/assets/css/astra-catalog.css';

        if ( file_exists( $yk_astra_catalog_css ) ) {
            $yk_astra_catalog_css_ver = (string) filemtime( $yk_astra_catalog_css );
            wp_enqueue_style(
                'yk-astra-catalog-css',
                add_query_arg( 'ykv', $yk_astra_catalog_css_ver, get_stylesheet_directory_uri() . '/assets/css/astra-catalog.css' ),
                array( 'yk-astra-shell-css' ),
                $yk_astra_catalog_css_ver
            );
        }

        $yk_astra_catalog_js = get_stylesheet_directory() . '/assets/js/astra-catalog.js';

        if ( file_exists( $yk_astra_catalog_js ) ) {
            $yk_astra_catalog_js_ver = (string) filemtime( $yk_astra_catalog_js );
            wp_enqueue_script(
                'yk-astra-catalog-js',
                add_query_arg( 'ykv', $yk_astra_catalog_js_ver, get_stylesheet_directory_uri() . '/assets/js/astra-catalog.js' ),
                array(),
                $yk_astra_catalog_js_ver,
                true
            );
        }
    }

    // Astra information pages (ASTRA-WP-06): /kak-ustroit-sya/, /dokumenty/,
    // /transport/, /zarplata/, /about/, /contacts/, /privacy-policy/.
    if ( function_exists( 'is_page' ) && is_page() && function_exists( 'yk_astra_info_is_info_page' ) && yk_astra_info_is_info_page() ) {
        $yk_astra_info_css = get_stylesheet_directory() . '/assets/css/astra-info.css';

        if ( file_exists( $yk_astra_info_css ) ) {
            $yk_astra_info_css_ver = (string) filemtime( $yk_astra_info_css );
            wp_enqueue_style(
                'yk-astra-info-css',
                add_query_arg( 'ykv', $yk_astra_info_css_ver, get_stylesheet_directory_uri() . '/assets/css/astra-info.css' ),
                array( 'yk-astra-shell-css' ),
                $yk_astra_info_css_ver
            );
        }
    }

    // Info pages migrated to Gutenberg/Kadence blocks (ASTRA-M3): layout-only styles.
    if ( function_exists( 'is_page' ) && is_page() ) {
        $yk_blocks_info_slug = get_post_field( 'post_name', get_queried_object_id() );
        if ( in_array( $yk_blocks_info_slug, array( 'kak-ustroit-sya', 'dokumenty', 'transport', 'zarplata' ), true ) ) {
            $yk_astra_info_blocks_css = get_stylesheet_directory() . '/assets/css/astra-info-blocks.css';

            if ( file_exists( $yk_astra_info_blocks_css ) ) {
                $yk_astra_info_blocks_css_ver = (string) filemtime( $yk_astra_info_blocks_css );
                wp_enqueue_style(
                    'yk-astra-info-blocks-css',
                    add_query_arg( 'ykv', $yk_astra_info_blocks_css_ver, get_stylesheet_directory_uri() . '/assets/css/astra-info-blocks.css' ),
                    array( 'yk-astra-shell-css' ),
                    $yk_astra_info_blocks_css_ver
                );
            }
        }
    }
}
add_action( 'wp_enqueue_scripts', 'yk_enqueue_assets' );
