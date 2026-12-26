<?php
/**
 * Template tags / helpers module.
 *
 * Responsibility: reusable template helpers (city prepositional name,
 * textarea-to-list parser, rates helper, FAQ helpers, placeholders, etc.).
 *
 * Stage 3-03.1: yk_city_get_h1() implemented.
 * Stage 3-03.2: the module is connected in functions.php (require_once).
 * Stage 3-04.3: data helpers added for the city sections system (ACF-safe reads,
 *   bool helpers, WYSIWYG HTML, line parser, FAQ getters, data availability checks).
 *   Existing yk_city_get_h1() behaviour is unchanged.
 *
 * @package Kadence_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'yk_city_get_h1' ) ) {
    /**
     * Return the H1 text for a city post (plain text; HTML is escaped by caller).
     *
     * Priority:
     * 1) ACF field `h1_title` (when filled);
     * 2) «Работа курьером в Яндекс Еде в {city_name_prepositional}»;
     * 3) «Работа курьером в Яндекс Еде — {post title}».
     *
     * ACF-safe: if ACF (get_field) is unavailable, the fallback based on the
     * post title is returned. No automatic declension is applied.
     *
     * @param int|WP_Post|null $post City post. Defaults to the current post.
     * @return string
     */
    function yk_city_get_h1( $post = null ) {
        $post = get_post( $post );
        if ( ! $post ) {
            return '';
        }

        if ( function_exists( 'get_field' ) ) {
            $custom = get_field( 'h1_title', $post->ID );
            if ( is_string( $custom ) ) {
                $custom = trim( $custom );
                if ( '' !== $custom ) {
                    return $custom;
                }
            }

            $prepositional = get_field( 'city_name_prepositional', $post->ID );
            if ( is_string( $prepositional ) ) {
                $prepositional = trim( $prepositional );
                if ( '' !== $prepositional ) {
                    return 'Работа курьером в Яндекс Еде в ' . $prepositional;
                }
            }
        }

        $city_name = get_the_title( $post );
        $city_name = is_string( $city_name ) ? trim( $city_name ) : '';

        if ( '' === $city_name ) {
            return 'Работа курьером в Яндекс Еде';
        }

        return 'Работа курьером в Яндекс Еде — ' . $city_name;
    }
}

/* ============================================================================
   DATA HELPERS (Stage 3-04.3)
   ACF-safe data access for the future city sections system
   (see STAGE3_04_2_ARCHITECTURE_DECISIONS.md §7, §10).
   Helpers never echo anything; escaping is done by the caller.
   ============================================================================ */

if ( ! function_exists( 'yk_city_post_id' ) ) {
    /**
     * Resolve a post argument (ID | WP_Post | null) to a positive post ID.
     *
     * Internal helper for the data functions below. `null` resolves to the
     * current global post via get_post(); any invalid input resolves to 0.
     *
     * @param int|WP_Post|null $post Post argument.
     * @return int Post ID or 0.
     */
    function yk_city_post_id( $post = null ) {
        $post = get_post( $post );
        return ( $post instanceof WP_Post ) ? (int) $post->ID : 0;
    }
}

if ( ! function_exists( 'yk_city_field' ) ) {
    /**
     * ACF-safe read of a scalar field value for a city post.
     *
     * Behaviour:
     * - ACF unavailable (get_field() missing), invalid post, missing field or
     *   `null`/`false` value -> $default;
     * - strings are trimmed; an empty string -> $default;
     * - an empty array -> $default;
     * - otherwise the stored value is returned as-is (type is not converted).
     *
     * For `true_false` fields use yk_city_field_bool(); for WYSIWYG HTML use
     * yk_city_field_html(). No HTML is produced or escaped here.
     *
     * @param string           $name    ACF field name.
     * @param int|WP_Post|null $post    City post. Defaults to the current post.
     * @param mixed            $default Value returned when there is no value.
     * @return mixed
     */
    function yk_city_field( $name, $post = null, $default = '' ) {
        if ( ! is_string( $name ) || '' === $name ) {
            return $default;
        }

        $post_id = yk_city_post_id( $post );
        if ( ! $post_id || ! function_exists( 'get_field' ) ) {
            return $default;
        }

        $value = get_field( $name, $post_id );

        if ( null === $value || false === $value ) {
            return $default;
        }

        if ( is_string( $value ) ) {
            $value = trim( $value );
            if ( '' === $value ) {
                return $default;
            }
        } elseif ( is_array( $value ) && empty( $value ) ) {
            return $default;
        }

        return $value;
    }
}

if ( ! function_exists( 'yk_city_field_bool' ) ) {
    /**
     * ACF-safe boolean read (true_false fields, e.g. section toggles).
     *
     * Behaviour:
     * - ACF unavailable or `null` value -> (bool) $default. Default is TRUE so
     *   section toggles stay enabled when ACF is switched off;
     * - explicit `false` / 0 / '0' / 'false' / 'no' / 'off' / '' -> false
     *   (a stored "off" is never replaced by the default);
     * - `true` / 1 / '1' / 'true' / 'yes' / 'on' -> true.
     *
     * @param string           $name    ACF field name.
     * @param int|WP_Post|null $post    City post. Defaults to the current post.
     * @param bool             $default Fallback for "ACF unavailable / null".
     * @return bool
     */
    function yk_city_field_bool( $name, $post = null, $default = true ) {
        if ( ! is_string( $name ) || '' === $name ) {
            return (bool) $default;
        }

        $post_id = yk_city_post_id( $post );
        if ( ! $post_id || ! function_exists( 'get_field' ) ) {
            return (bool) $default;
        }

        $value = get_field( $name, $post_id );

        if ( null === $value ) {
            return (bool) $default;
        }

        if ( is_string( $value ) ) {
            $value = strtolower( trim( $value ) );
            if ( in_array( $value, array( '', '0', 'false', 'no', 'off' ), true ) ) {
                return false;
            }
            if ( in_array( $value, array( '1', 'true', 'yes', 'on' ), true ) ) {
                return true;
            }
        }

        return (bool) $value;
    }
}


if ( ! function_exists( 'yk_city_field_html' ) ) {
    /**
     * ACF-safe read of an HTML field (WYSIWYG) with sanitising.
     *
     * Only fields explicitly allowed to hold HTML (by default the WYSIWYG
     * field `city_local_requirements`) are processed; any other field name
     * returns an empty string, so plain text fields can never be output as
     * HTML by mistake. The value is passed through wp_kses_post().
     *
     * The returned string is safe to echo without additional escaping
     * (it is already filtered). Returns '' when ACF is unavailable, the field
     * is not allowed or the content is empty.
     *
     * @param string           $name ACF field name.
     * @param int|WP_Post|null $post City post. Defaults to the current post.
     * @return string Sanitised HTML or ''.
     */
    function yk_city_field_html( $name, $post = null ) {
        if ( ! is_string( $name ) || '' === $name ) {
            return '';
        }

        /**
         * Allow-list of ACF fields whose value may be treated as HTML.
         *
         * @param string[] $fields Field names.
         */
        $allowed = apply_filters( 'yk_city_html_fields', array( 'city_local_requirements' ) );
        if ( ! is_array( $allowed ) || ! in_array( $name, $allowed, true ) ) {
            return '';
        }

        $post_id = yk_city_post_id( $post );
        if ( ! $post_id || ! function_exists( 'get_field' ) || ! function_exists( 'wp_kses_post' ) ) {
            return '';
        }

        $value = get_field( $name, $post_id );
        if ( ! is_string( $value ) ) {
            return '';
        }

        $value = trim( $value );
        if ( '' === $value ) {
            return '';
        }

        return wp_kses_post( $value );
    }
}

if ( ! function_exists( 'yk_city_lines' ) ) {
    /**
     * Parse a line-based list into an array of non-empty items.
     *
     * The ACF schema stores city lists in `textarea` fields with one item per
     * line (`new_lines` = ''), i.e. plain strings. For robustness an array of
     * scalars is also accepted. Empty lines/items are dropped; item content is
     * only trimmed and otherwise kept as is (no HTML output, no rewriting).
     *
     * @param mixed $text String with lines, array of scalars, or anything else.
     * @return string[] List of non-empty items; empty array for invalid input.
     */
    function yk_city_lines( $text ) {
        if ( is_string( $text ) ) {
            $text  = str_replace( array( "\r\n", "\r" ), "\n", $text );
            $items = explode( "\n", $text );
        } elseif ( is_array( $text ) ) {
            $items = $text;
        } else {
            return array();
        }

        $lines = array();
        foreach ( $items as $item ) {
            if ( ! is_string( $item ) && ! is_numeric( $item ) ) {
                continue;
            }
            $item = trim( (string) $item );
            if ( '' !== $item ) {
                $lines[] = $item;
            }
        }

        return $lines;
    }
}


if ( ! function_exists( 'yk_city_common_faq' ) ) {
    /**
     * Return the common (city-independent) FAQ set.
     *
     * Shape: array of pairs `array( 'q' => string, 'a' => string )`.
     * Items are plain text (HTML is escaped by the caller).
     *
     * Composition approved (stages 3-04.5.10.1 / P1 / P2): seven questions
     * Q1–Q7 from STAGE3_04_5_10_1_FAQ_EDITORIAL_FINALIZATION.md §9.
     * The Moscow-only question Q8 is intentionally NOT part of this set: it is
     * added in the FAQ partial when `post_name === 'moskva'` (RD-1, stage
     * 3-04.5.10.2.1). This array is the same for all 186 cities.
     *
     * @return array<int, array{q: string, a: string}>
     */
    function yk_city_common_faq() {
        return array(
            array( 'q' => 'Это официальный сайт Яндекса?', 'a' => 'Нет. Это независимый информационный проект о работе курьером: мы не являемся официальным сайтом Яндекса и не оформляем приём на работу. Если читатель регистрируется по партнёрской ссылке, проект получает партнёрское вознаграждение; сама регистрация проходит на стороне партнёрской программы.' ),
            array( 'q' => 'Какие требования к смартфону?', 'a' => 'На официальной странице сервиса приведена инструкция для доставок со смартфоном на iOS: нужно скачать приложение Яндекс Про из App Store и следовать инструкции. Минимальные версии ОС и требования к устройствам в проверенных материалах не указаны — уточняйте их в правилах сервиса и при оформлении.' ),
            array( 'q' => 'Сколько весит заказ?', 'a' => 'По стандартам сервиса для курьеров 18+ на пешем формате, велосипеде или электровелосипеде действуют нормы нагрузки: женщинам — до 10 кг, мужчинам — до 15 кг. Для автокурьеров в стандартах сервиса указаны отдельные нормы.' ),
            array( 'q' => 'Где посмотреть отчёты о доходе?', 'a' => 'Ежедневный отчёт по слотам — в приложении Яндекс Про: Главная → Деньги → Доход. Ежемесячный краткий отчёт приходит только самозанятым курьерам-партнёрам на e-mail.' ),
            array( 'q' => 'Есть ли бонус за приглашение новичков?', 'a' => 'Да, на официальной странице сервиса указано, что можно получать денежные бонусы за приглашение новичков. Размер и условия в этом материале не приведены — смотрите их на странице программы. В калькуляторе реферальная составляющая учитывается отдельно от базового расчёта: расчёт ориентировочный и не означает, что бонус будет начислен.' ),
            array( 'q' => 'Есть ли страхование на слотах?', 'a' => 'Да: по официальной странице сервиса и статье базы знаний возмещение можно получить при серьёзных травмах, полученных во время слота (тяжкий вред здоровью, переломы). Не покрываются травмы в состоянии опьянения и нанесённые себе самому. Для выплаты нужны справка о травме и обращение в поддержку; решение обычно принимается в течение 2 недель после получения всех документов. Точный список документов и детали условий — у страховой организации.' ),
            array( 'q' => 'Сколько можно заработать курьером?', 'a' => 'Одной суммы «для всех» нет: доход зависит от формата, количества часов и других условий работы. Прикинуть порядок суммы можно в калькуляторе на этой странице — он считает по выбранным параметрам. Усреднённые цифры мы не публикуем: результат расчёта не гарантирует фактический доход.' ),
        );
    }
}

if ( ! function_exists( 'yk_city_local_faq' ) ) {
    /**
     * Return local FAQ pairs of a city (ACF `local_faq_question_N` / `local_faq_answer_N`).
     *
     * The ACF schema contains three fixed pairs (N = 1..3, `text` + `textarea`).
     * A pair is included only when both the question and the answer are
     * non-empty. Common FAQ items are never mixed in here.
     *
     * @param int|WP_Post|null $post City post. Defaults to the current post.
     * @return array<int, array{q: string, a: string}> Plain-text pairs; [] if none.
     */
    function yk_city_local_faq( $post = null ) {
        $post_id = yk_city_post_id( $post );
        if ( ! $post_id || ! function_exists( 'get_field' ) ) {
            return array();
        }

        $faq = array();

        // Field pairs defined in inc/acf-schema.php (group_yk_city_local).
        for ( $i = 1; $i <= 3; $i++ ) {
            $question = yk_city_field( 'local_faq_question_' . $i, $post_id );
            $answer   = yk_city_field( 'local_faq_answer_' . $i, $post_id );

            if ( is_string( $question ) && '' !== $question && is_string( $answer ) && '' !== $answer ) {
                $faq[] = array(
                    'q' => $question,
                    'a' => $answer,
                );
            }
        }

        return $faq;
    }
}

/* ----------------------------------------------------------------------------
   Data availability checks for the future sections registry (has_data callbacks).
   ---------------------------------------------------------------------------- */

if ( ! function_exists( 'yk_city_has_content' ) ) {
    /**
     * Whether the city has non-empty `post_content` (content zone 6b).
     *
     * @param int|WP_Post|null $post City post.
     * @return bool
     */
    function yk_city_has_content( $post = null ) {
        $post = get_post( $post );
        return ( $post instanceof WP_Post ) && '' !== trim( (string) $post->post_content );
    }
}

if ( ! function_exists( 'yk_city_has_local_data' ) ) {
    /**
     * Whether the city has any data for the `local` section:
     * 8A HTML (`city_local_requirements`) or at least one non-empty 8B list
     * (`city_features`, `popular_areas`, `transport_features`, `local_examples`).
     *
     * Local FAQ pairs belong to the FAQ section and are not counted here.
     *
     * @param int|WP_Post|null $post City post.
     * @return bool
     */
    function yk_city_has_local_data( $post = null ) {
        $post_id = yk_city_post_id( $post );
        if ( ! $post_id ) {
            return false;
        }

        if ( '' !== yk_city_field_html( 'city_local_requirements', $post_id ) ) {
            return true;
        }

        $list_fields = array( 'city_features', 'popular_areas', 'transport_features', 'local_examples' );
        foreach ( $list_fields as $field ) {
            if ( ! empty( yk_city_lines( yk_city_field( $field, $post_id ) ) ) ) {
                return true;
            }
        }

        return false;
    }
}

if ( ! function_exists( 'yk_city_has_faq' ) ) {
    /**
     * Whether the FAQ section has at least one item: a common question or a
     * local FAQ pair.
     *
     * @param int|WP_Post|null $post City post.
     * @return bool
     */
    function yk_city_has_faq( $post = null ) {
        return ! empty( yk_city_common_faq() ) || ! empty( yk_city_local_faq( $post ) );
    }
}



/* ----------------------------------------------------------------------------
   ASTRA-M5.2 / E7-D — Local lists renderer (Element 128).
   Единственная ответственность: превратить textarea-поле Local (один пункт —
   одна строка) в семантический <ul><li> с экранированием. Никакой геометрии,
   разметки секции, JS или чтения чужих записей.
   ---------------------------------------------------------------------------- */

if ( ! function_exists( 'yk_city_local_list_shortcode' ) ) {
    /**
     * [yk_city_local_list field="city_features"] — <ul><li> для одного из четырёх
     * разрешённых textarea-полей Local текущей записи yc_city.
     *
     * @param array $atts Shortcode attributes (field).
     * @return string
     */
    function yk_city_local_list_shortcode( $atts ) {
        $allowed = array( 'city_features', 'popular_areas', 'transport_features', 'local_examples' );

        $atts  = shortcode_atts( array( 'field' => '' ), $atts, 'yk_city_local_list' );
        $field = isset( $atts['field'] ) ? (string) $atts['field'] : '';

        if ( ! in_array( $field, $allowed, true ) ) {
            return '';
        }

        if ( ! function_exists( 'yk_city_field' ) || ! function_exists( 'yk_city_lines' ) ) {
            return '';
        }

        $post = get_post();
        if ( ! ( $post instanceof WP_Post ) || 'yc_city' !== $post->post_type ) {
            $post = get_queried_object();
        }
        if ( ! ( $post instanceof WP_Post ) || 'yc_city' !== $post->post_type ) {
            return '';
        }

        $items = yk_city_lines( yk_city_field( $field, $post->ID ) );
        if ( empty( $items ) ) {
            return '';
        }

        $html = '<ul class="yk-city-local__list">';
        foreach ( $items as $item ) {
            $html .= '<li>' . esc_html( $item ) . '</li>';
        }
        $html .= '</ul>';

        return $html;
    }
}
add_shortcode( 'yk_city_local_list', 'yk_city_local_list_shortcode' );

