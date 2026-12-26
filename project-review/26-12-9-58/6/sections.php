<?php
/**
 * City page sections module: registry, availability checks and render entry point.
 *
 * Stage 3-04.4: sections registry implemented (fixed order, ACF toggle checks,
 * data availability callbacks, partial paths, render entry point).
 *
 * IMPORTANT: the module is NOT connected in functions.php and yk_render_city_sections()
 * is NOT called from any template yet; the current city rendering remains in
 * page-templates/page-city.php (legacy) via single-yc_city.php.
 *
 * Fixed section order (ARCHITECTURE_SPEC.md §6.1):
 * hero -> calculator -> formats -> how_work -> conditions -> steps ->
 * content_zone -> audience -> local -> faq -> final_cta.
 *
 * Availability rule: toggle (ACF true_false, default ON) AND data check.
 * Helpers are optional: missing helper functions never cause fatal errors.
 *
 * @package Kadence_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'yk_city_get_sections' ) ) {
    /**
     * Return the fixed registry of city page sections.
     *
     * Array is keyed by a stable section identifier and ordered by the `order`
     * field. Order is fixed by architecture and is never editable (no ACF
     * `sections_order` field exists).
     *
     * Entry keys:
     * - order    (int)         Position in the output (1..11).
     * - label    (string)      Human-readable name (reports / debug).
     * - partial  (string)      File name in template-parts/city/ (without .php).
     * - toggle   (string|null) ACF true_false field name; null = no toggle (always on).
     * - has_data (string|null) Data check callback name; null = static section
     *                          (content lives in the partial/PHP and always exists).
     *
     * @return array<string, array{order:int,label:string,partial:string,toggle:?string,has_data:?string}>
     */
    function yk_city_get_sections() {
        static $sections = null;
        if ( null !== $sections ) {
            return $sections;
        }

        $sections = array(
            'hero'         => array( 'order' => 1,  'label' => 'Hero',                  'partial' => 'hero',         'toggle' => null,                'has_data' => null ),
            'calculator'   => array( 'order' => 2,  'label' => 'Калькулятор',          'partial' => 'calculator',   'toggle' => 'section_calculator', 'has_data' => 'yk_city_section_has_calculator' ),
            'formats'      => array( 'order' => 3,  'label' => 'Форматы доставки',      'partial' => 'formats',      'toggle' => 'section_formats',    'has_data' => null ),
            'how_work'     => array( 'order' => 4,  'label' => 'Как устроена работа',   'partial' => 'how-work',     'toggle' => 'section_how_work',   'has_data' => null ),
            'conditions'   => array( 'order' => 5,  'label' => 'Условия и требования',  'partial' => 'conditions',   'toggle' => 'section_conditions', 'has_data' => null ),
            'steps'        => array( 'order' => 6,  'label' => 'Как начать',            'partial' => 'steps',        'toggle' => 'section_steps',      'has_data' => null ),
            'content_zone' => array( 'order' => 7,  'label' => 'Контент-зона',          'partial' => 'content-zone', 'toggle' => null,                'has_data' => 'yk_city_has_content' ),
            'audience'     => array( 'order' => 8,  'label' => 'Кому подойдёт',         'partial' => 'audience',     'toggle' => 'section_audience',   'has_data' => null ),
            'local'        => array( 'order' => 9,  'label' => 'Локальные особенности', 'partial' => 'local',        'toggle' => 'section_local',      'has_data' => 'yk_city_has_local_data' ),
            'faq'          => array( 'order' => 10, 'label' => 'FAQ',                    'partial' => 'faq',          'toggle' => 'section_faq',        'has_data' => 'yk_city_has_faq' ),
            'final_cta'    => array( 'order' => 11, 'label' => 'Финальный CTA',         'partial' => 'final-cta',    'toggle' => 'section_final_cta',  'has_data' => null ),
        );

        uasort(
            $sections,
            function ( $a, $b ) {
                return $a['order'] <=> $b['order'];
            }
        );

        return $sections;
    }
}

if ( ! function_exists( 'yk_city_get_section' ) ) {
    /**
     * Return a single section definition from the registry.
     *
     * @param string $key Stable section identifier.
     * @return array|null Section definition or null when the key is unknown.
     */
    function yk_city_get_section( $key ) {
        if ( ! is_string( $key ) || '' === $key ) {
            return null;
        }
        $sections = yk_city_get_sections();
        return isset( $sections[ $key ] ) ? $sections[ $key ] : null;
    }
}

if ( ! function_exists( 'yk_city_section_toggle_is_on' ) ) {
    /**
     * Check a section ACF toggle (true_false) safely.
     *
     * - no toggle (null/'') -> true;
     * - `yk_city_field_bool()` is used when available (ACF-safe, default ON);
     * - if the helper is missing, falls back to raw get_field() with the same
     *   "missing value / ACF unavailable = ON" rule;
     * - if ACF is unavailable -> true (sections stay enabled by default).
     *
     * @param string|null      $toggle ACF field name or null.
     * @param int|WP_Post|null $post   City post.
     * @return bool
     */
    function yk_city_section_toggle_is_on( $toggle, $post = null ) {
        if ( ! is_string( $toggle ) || '' === $toggle ) {
            return true;
        }

        if ( function_exists( 'yk_city_field_bool' ) ) {
            return yk_city_field_bool( $toggle, $post, true );
        }

        if ( function_exists( 'get_field' ) ) {
            $post_id = 0;
            if ( is_object( $post ) && isset( $post->ID ) ) {
                $post_id = (int) $post->ID;
            } elseif ( is_numeric( $post ) ) {
                $post_id = (int) $post;
            } elseif ( function_exists( 'get_post' ) ) {
                $current = get_post();
                if ( $current ) {
                    $post_id = (int) $current->ID;
                }
            }

            if ( ! $post_id ) {
                return true;
            }

            $value = get_field( $toggle, $post_id );
            return ( null === $value ) ? true : (bool) $value;
        }

        return true;
    }
}

if ( ! function_exists( 'yk_city_section_has_data' ) ) {
    /**
     * Check whether a section has the data required for output.
     *
     * - `has_data` = null  -> static section (texts live in the partial): data present;
     * - helper callback missing -> false (cannot confirm data, section is not admitted);
     * - callback result cast to bool (empty arrays/strings are not data).
     *
     * @param string           $key  Section identifier.
     * @param int|WP_Post|null $post City post.
     * @return bool
     */
    function yk_city_section_has_data( $key, $post = null ) {
        $section = yk_city_get_section( $key );
        if ( null === $section ) {
            return false;
        }

        $callback = isset( $section['has_data'] ) ? $section['has_data'] : null;
        if ( ! is_string( $callback ) || '' === $callback ) {
            return true;
        }

        if ( ! function_exists( $callback ) ) {
            return false;
        }

        return (bool) call_user_func( $callback, $post );
    }
}

if ( ! function_exists( 'yk_city_section_is_enabled' ) ) {
    /**
     * Whether a section is allowed to render: toggle ON AND data available.
     *
     * A disabled toggle always blocks output; an enabled toggle does not
     * guarantee output when the section has no data.
     *
     * @param string           $key  Section identifier.
     * @param int|WP_Post|null $post City post.
     * @return bool
     */
    function yk_city_section_is_enabled( $key, $post = null ) {
        $section = yk_city_get_section( $key );
        if ( null === $section ) {
            return false;
        }

        $toggle = isset( $section['toggle'] ) ? $section['toggle'] : null;
        if ( ! yk_city_section_toggle_is_on( $toggle, $post ) ) {
            return false;
        }

        return yk_city_section_has_data( $key, $post );
    }
}



if ( ! function_exists( 'yk_city_section_has_calculator' ) ) {
    /**
     * Data callback for the `calculator` section: the `[yandex_calc]` shortcode
     * must be registered (calculator plugin active). The plugin itself and the
     * shortcode are not modified.
     *
     * @param int|WP_Post|null $post City post (unused).
     * @return bool
     */
    function yk_city_section_has_calculator( $post = null ) {
        return function_exists( 'shortcode_exists' ) && shortcode_exists( 'yandex_calc' );
    }
}

if ( ! function_exists( 'yk_city_section_has_final_cta' ) ) {
    /**
     * Data callback for the `final_cta` section: a real partner URL must be
     * configured (`yk_workle_url` via `yk_get_affiliate_url()`). An inactive
     * button is not considered a complete CTA. No fallback sources are used.
     *
     * @param int|WP_Post|null $post City post (unused).
     * @return bool
     */
    function yk_city_section_has_final_cta( $post = null ) {
        if ( ! function_exists( 'yk_get_affiliate_url' ) ) {
            return false;
        }
        $url = yk_get_affiliate_url();
        return is_string( $url ) && '' !== $url;
    }
}

if ( ! function_exists( 'yk_render_city_sections' ) ) {
    /**
     * Render city sections in the fixed registry order (entry point for the
     * future thin `single-yc_city.php`; NOT called from templates yet).
     *
     * For each enabled section the matching partial is included via
     * get_template_part() with `array( 'post' => WP_Post )` as `$args`.
     * Missing partial files are skipped safely (no output, no warnings).
     *
     * @param int|WP_Post|null $post City post. Defaults to the current post.
     * @return void
     */
    function yk_render_city_sections( $post = null ) {
        if ( function_exists( 'get_post' ) ) {
            $resolved = get_post( $post );
            if ( ! $resolved ) {
                return;
            }
            if ( isset( $resolved->post_type ) && 'yc_city' !== $resolved->post_type ) {
                return;
            }
            $post = $resolved;
        }

        $sections = yk_city_get_sections();
        if ( empty( $sections ) ) {
            return;
        }

        foreach ( $sections as $key => $section ) {
            if ( ! yk_city_section_is_enabled( $key, $post ) ) {
                continue;
            }

            $partial = isset( $section['partial'] ) ? (string) $section['partial'] : '';
            if ( '' === $partial ) {
                continue;
            }

            $relative = 'template-parts/city/' . $partial . '.php';

            if ( function_exists( 'locate_template' ) ) {
                $template = locate_template( $relative, false, false );
                if ( '' === $template ) {
                    // Partial file does not exist yet: skip safely.
                    continue;
                }
            }

            if ( function_exists( 'get_template_part' ) ) {
                get_template_part(
                    'template-parts/city/' . $partial,
                    null,
                    array( 'post' => $post )
                );
            }
        }
    }
}

