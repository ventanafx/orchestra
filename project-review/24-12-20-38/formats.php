<?php
/**
 * City page section: Delivery formats.
 *
 * Stage 3-04.5.3.1 — implementation per STAGE3_04_5_3_0_FORMATS_IMPLEMENTATION_READINESS.md
 * (section #3 of the fixed order: hero → calculator → formats → …).
 *
 * Output (DESIGN_SYSTEM_SPEC.md §7.4): section.yk-section.yk-formats →
 * .yk-container → .yk-section-head → .yk-formats__grid → three .yk-format-card
 * (--walk / --bike / --car) with title, description and two lists → discounts
 * paragraph → conditional link to #calc (.yk-btn.yk-btn--link).
 *
 * Contract (D-3, STAGE3_04_4_2): the city comes only from `$args['post']`
 * (WP_Post, post_type = yc_city); no global $post; no DB queries; no id="calc"
 * here (it belongs to calculator.php).
 *
 * Editorial limits (audit 3-04.5.3.0): no numeric rates (N-13, D14 [ПР]);
 * no .yk-format-card__rate / __icon; E03–E05 statements are attributed to the
 * Moscow transport portal information; discounts E02 keep the "уточняйте у
 * партнёров" caveat; no income/speed/success promises.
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

$is_moscow = 'moskva' === $city->post_name;

/* --- Availability of the local section (D-7; missing function = not available) - */

$local_available = function_exists( 'yk_city_section_is_enabled' ) && yk_city_section_is_enabled( 'local', $city );

/* --- Approved texts (audit 3-04.5.3.0, §9) -------------------------------- */

$heading = 'Форматы доставки: пеший, велосипед или самокат, автомобиль';
$lead    = 'Формат — это то, как вы передвигаетесь по городу. От него зависят и ставка, и расходы, которые появятся.';

$cards = array(
    array(
        'modifier'    => 'walk',
        'title'       => 'Пеший курьер',
        'description' => 'Самый простой старт: собственный транспорт не нужен.',
        'needs'       => array(
            'Телефон с приложением сервиса.',
        ),
        'limits'      => array(
            'Скорость передвижения ограничена, время и радиус доставки зависят от расстояния и погоды.',
        ),
    ),
    array(
        'modifier'    => 'bike',
        'title'       => 'Велосипед или самокат',
        'description' => 'Вариант, если велосипед или самокат уже есть.',
        'needs'       => array(
            'Велосипед или самокат.',
        ),
        'limits'      => array(
            'Зависит от погоды и сезона.',
        ),
    ),
    array(
        'modifier'    => 'car',
        'title'       => 'Автокурьер',
        'description' => 'Вариант, если у вас уже есть автомобиль и вы готовы учитывать расходы на топливо и парковку.',
        'needs'       => array(
            'Автомобиль.',
        ),
        'limits'      => array(
            'Расходы на топливо и парковку.',
        ),
    ),
);

/* --- Moscow-only requirements: shown on the Moscow page only (E03–E05, M13) */

if ( $is_moscow && $local_available ) {
    $cards[0]['needs'][]  = 'Требования к термосумке в Москве — в разделе «Особенности работы в Москве».';
    $cards[1]['needs'][]  = 'Требования к велосипедам и СИМ в Москве — в разделе «Особенности работы в Москве» (по информации Единого транспортного портала Москвы).';
    $cards[1]['limits'][] = 'Требования и ограничения по скорости в Москве описаны в разделе «Особенности работы в Москве» (по информации Единого транспортного портала Москвы).';
    $cards[2]['needs'][]  = 'Предсменный осмотр автомобиля в Москве — в разделе «Особенности работы в Москве» (по информации Единого транспортного портала Москвы).';
    $cards[2]['limits'][] = 'Требования к автомобилю — в разделе «Особенности работы в Москве».';
}

$discounts = 'У курьеров есть скидки до 40% на покупку и ремонт велосипедов и самокатов у партнёров сервиса, а также специальная цена на аренду транспорта у партнёров. Условия и актуальность акций уточняйте у партнёров.';

$calc_note = 'В калькуляторе для каждого формата предусмотрено отдельное значение ставки. Выберите пешую доставку, велосипед или автомобиль, чтобы посмотреть ориентировочный расчёт.';

/* --- Link to the calculator (D-2): only when the calculator is enabled ---- */

$calc_enabled = function_exists( 'yk_city_section_is_enabled' ) && yk_city_section_is_enabled( 'calculator', $city );

/* --- Astra illustrations for the three formats (ASSET_MANIFEST.md) -------- */

$format_images = array(
    'walk' => 3,
    'bike' => 4,
    'car'  => 5,
);
?>
<section class="yk-astra-city-section yk-astra-city-formats">
    <div class="yk-astra-wrap">

        <h2 class="yk-astra-city-h2"><?php echo esc_html( $heading ); ?></h2>
        <p class="yk-astra-city-lead"><?php echo esc_html( $lead ); ?></p>

        <div class="yk-astra-city-formats__grid">
            <?php foreach ( $cards as $card ) : ?>
                <article class="yk-astra-city-mode yk-astra-city-mode--<?php echo esc_attr( $card['modifier'] ); ?>">
                    <div class="yk-astra-city-mode__art">
                        <?php
                        $yk_img_id = isset( $format_images[ $card['modifier'] ] ) ? (int) $format_images[ $card['modifier'] ] : 3;
                        echo function_exists( 'yk_astra_city_img' ) ? yk_astra_city_img( $yk_img_id, '', 'yk-astra-city-mode__img' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup is built and escaped in yk_astra_city_img().
                        ?>
                    </div>

                    <div class="yk-astra-city-mode__body">
                        <h3 class="yk-astra-city-h3"><?php echo esc_html( $card['title'] ); ?></h3>
                        <p class="yk-astra-city-mode__desc"><?php echo esc_html( $card['description'] ); ?></p>

                        <h4 class="yk-astra-city-mode__sub">Что нужно</h4>
                        <ul class="yk-astra-city-mode__list">
                            <?php foreach ( $card['needs'] as $item ) : ?>
                                <li><?php echo esc_html( $item ); ?></li>
                            <?php endforeach; ?>
                        </ul>

                        <h4 class="yk-astra-city-mode__sub">Ограничения</h4>
                        <ul class="yk-astra-city-mode__list">
                            <?php foreach ( $card['limits'] as $item ) : ?>
                                <li><?php echo esc_html( $item ); ?></li>
                            <?php endforeach; ?>
                        </ul>

                        <?php if ( $calc_enabled ) : ?>
                            <a class="yk-astra-city-mode__btn" href="<?php echo esc_url( '#calc' ); ?>">Выбрать для расчёта</a>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <p class="yk-astra-city-formats__note"><?php echo esc_html( $discounts ); ?></p>

        <?php if ( $calc_enabled ) : ?>
            <p class="yk-astra-city-formats__calc-note"><?php echo esc_html( $calc_note ); ?></p>
            <p><a class="yk-astra-city-btn yk-astra-city-btn--secondary" href="<?php echo esc_url( '#calc' ); ?>">Посчитать доход в калькуляторе</a></p>
        <?php endif; ?>

    </div>
</section>

