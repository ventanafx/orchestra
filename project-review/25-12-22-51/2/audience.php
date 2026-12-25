<?php
/**
 * City page section: Who this job suits (audience).
 *
 * Stage 3-04.5.8.1 — implementation per STAGE3_04_5_8_0_AUDIENCE_IMPLEMENTATION_READINESS.md
 * and approved decisions Q1–Q10.
 *
 * Section #8 of the fixed order: … content_zone → audience → local → faq → final_cta.
 *
 * Output (DESIGN_SYSTEM_SPEC §7.7): section.yk-section.yk-audience → .yk-container →
 * .yk-section-head → h3 (group) → .yk-audience__grid → .yk-aud-tile
 * (h4.yk-aud-tile__title + p.yk-aud-tile__text) ×5 → h3 «Скорее не подойдёт, если…» →
 * ul.yk-list.yk-list--bullets → li.yk-list__item ×4.
 * No icons (__icon is not used), no H1, no CTA/links, no ids.
 *
 * Contract (D-3, STAGE3_04_4_2): the city comes only from `$args['post']`
 * (WP_Post, post_type = yc_city); no DB queries; no ACF; no new functions/hooks;
 * the city value is not used in the output (the texts are static).
 *
 * Texts: MOSCOW_PAGE_DRAFT.md block 7 (lines 408–441, rev. 1.2) with two approved
 * editorial corrections:
 * - Q1: «в Москве» → «в вашем городе» (scenario 1) — the general city wording;
 * - Q6: the explicit section reference «в разделе «Форматы доставки»» is replaced by
 *   a neutral wording (scenario 5), because the formats section may be switched off.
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

/* --- Approved texts (block 7, rev. 1.2; Q1/Q6 corrections) ------------------ */

$heading = 'Кому может подойти работа курьером';
$lead    = 'Это не тест на пригодность — просто вопросы, которые помогают понять, стоит ли пробовать.';

$groups = array(
    array(
        'heading'   => 'Подработка для студентов и совмещение с учёбой',
        'scenarios' => array(
            array(
                'q'    => 'Ищете подработку во время учёбы?',
                'text' => 'Оцените, как несколько рабочих часов могут повлиять на расчёт дохода; возможность совмещения уточните в правилах сервиса.',
            ),
            array(
                'q'    => 'Нужна подработка к основной работе?',
                'text' => 'Оцените, сколько часов в неделю реально готовы выделить, и посмотрите, как это отражается в расчёте; доступность слотов проверьте у сервиса.',
            ),
        ),
    ),
    array(
        'heading'   => 'Другие ситуации',
        'scenarios' => array(
            array(
                'q'    => 'Нет опыта в доставке?',
                'text' => 'Уточните в правилах сервиса, есть ли требования к опыту и предусмотрено ли обучение: на официальной странице сервиса упоминаются короткое обучение и быстрый старт.',
            ),
            array(
                'q'    => 'Ищете основную занятость?',
                'text' => 'При оценке дохода учитывайте условный период в 4 недели и выбранное количество часов; условия и доступность слотов уточняйте по правилам сервиса.',
            ),
            array(
                'q'    => 'Есть автомобиль?',
                'text' => 'Сравните формат «авто» с другими форматами и учитывайте, что расчёт дохода зависит от выбранных параметров.',
            ),
        ),
    ),
);

$limits_heading = 'Скорее не подойдёт, если…';
$limits         = array(
    'нужен гарантированный доход;',
    'не готовы к работе на улице и к физической нагрузке, в том числе в плохую погоду;',
    'мало времени на оформление: регистрация, проверка данных, обучение;',
    'не подходит зависимость дохода от загруженности смены.',
);

/* --- Astra Bento: five scenarios in Astra order with images 7–11.webp ------ */

$bento = array(
    array(
        'label' => isset( $groups[0]['heading'] ) ? $groups[0]['heading'] : '',
        'wide'  => true,
        'cards' => array(
            array( 'item' => isset( $groups[0]['scenarios'][0] ) ? $groups[0]['scenarios'][0] : null, 'img' => 7,  'tone' => 'mint' ),
            array( 'item' => isset( $groups[0]['scenarios'][1] ) ? $groups[0]['scenarios'][1] : null, 'img' => 8,  'tone' => 'peach' ),
        ),
    ),
    array(
        'label' => isset( $groups[1]['heading'] ) ? $groups[1]['heading'] : '',
        'wide'  => false,
        'cards' => array(
            array( 'item' => isset( $groups[1]['scenarios'][0] ) ? $groups[1]['scenarios'][0] : null, 'img' => 9,  'tone' => '' ),
            array( 'item' => isset( $groups[1]['scenarios'][2] ) ? $groups[1]['scenarios'][2] : null, 'img' => 10, 'tone' => '' ),
            array( 'item' => isset( $groups[1]['scenarios'][1] ) ? $groups[1]['scenarios'][1] : null, 'img' => 11, 'tone' => '' ),
        ),
    ),
);
?>
<section class="yk-astra-city-section yk-astra-city-audience">
    <div class="yk-astra-wrap">

        <h2 class="yk-astra-city-h2"><?php echo esc_html( $heading ); ?></h2>
        <p class="yk-astra-city-lead"><?php echo esc_html( $lead ); ?></p>

        <div class="yk-astra-city-bento">
            <?php foreach ( $bento as $row ) : ?>
                <?php if ( '' !== $row['label'] ) : ?>
                    <h3 class="yk-astra-city-h3 yk-astra-city-bento__label"><?php echo esc_html( $row['label'] ); ?></h3>
                <?php endif; ?>
                <?php foreach ( $row['cards'] as $card ) : ?>
                    <?php if ( empty( $card['item'] ) ) : ?>
                        <?php continue; ?>
                    <?php endif; ?>
                    <article class="yk-astra-city-bento__card<?php echo $row['wide'] ? ' yk-astra-city-bento__card--wide' : ''; ?><?php echo '' !== $card['tone'] ? ' yk-astra-city-bento__card--' . esc_attr( $card['tone'] ) : ''; ?>">
                        <div class="yk-astra-city-bento__body">
                            <h4 class="yk-astra-city-bento__title"><?php echo esc_html( $card['item']['q'] ); ?></h4>
                            <p class="yk-astra-city-bento__text"><?php echo esc_html( $card['item']['text'] ); ?></p>
                        </div>
                        <?php echo function_exists( 'yk_astra_city_img' ) ? yk_astra_city_img( (int) $card['img'], '', 'yk-astra-city-bento__art' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup is built and escaped in yk_astra_city_img(). ?>
                    </article>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </div>

        <h3 class="yk-astra-city-h3 yk-astra-city-audience__limits-title"><?php echo esc_html( $limits_heading ); ?></h3>
        <ul class="yk-astra-city-list yk-astra-city-list--bullets">
            <?php foreach ( $limits as $item ) : ?>
                <li><?php echo esc_html( $item ); ?></li>
            <?php endforeach; ?>
        </ul>

    </div>
</section>

