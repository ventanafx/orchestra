<?php
/**
 * City page section: Conditions and requirements.
 *
 * Stage 3-04.5.5.1 — implementation per STAGE3_04_5_5_0_CONDITIONS_IMPLEMENTATION_READINESS.md
 * and the approved editorial decisions for section #5 (hero → calculator → formats →
 * how_work → conditions → steps → content_zone → audience → local → faq → final_cta).
 *
 * Output (DESIGN_SYSTEM_SPEC.md §7.5, §7.13, §7.16): section.yk-section.yk-conditions →
 * .yk-container → .yk-section-head → .yk-conditions__grid → five .yk-cond-panel
 * (h3.yk-cond-panel__title + ul.yk-cond-panel__list) → .yk-callout (__title, __text).
 * No accent modifier is applied (the key panel is not designated by the spec/owner).
 * The list marker «✓» is drawn by CSS; the symbol is not inserted into the text.
 *
 * Contract (D-3, STAGE3_04_4_2): the city comes only from `$args['post']`
 * (WP_Post, post_type = yc_city); no global $post; no DB queries; no ACF reads;
 * no new functions, hooks, shortcodes or dependencies.
 *
 * Conditional logic (approved, Q1–Q3):
 * - Moscow is detected strictly by post_name === 'moskva';
 * - «Возраст — с 18 лет…» — Moscow only;
 * - R1 (formats of cooperation) — Moscow only AND `content_zone` available (else the item is hidden);
 * - R2 (КИС «АРТ») — Moscow only; the pointer to «Как начать» is shown only when `steps`
 *   is available; the requirement itself is never hidden because of `steps`;
 * - R3/R4 (термосумка; внешний вид и транспорт) — Moscow only AND `local` available
 *   (else the item is hidden);
 * - «Стабильный доход» — Moscow only.
 * Section availability is checked only via
 * `function_exists( 'yk_city_section_is_enabled' ) && yk_city_section_is_enabled( $key, $city )`;
 * a missing function means the target section is not available.
 *
 * Texts: approved wording of stage 3-04.5.5.1 (verbatim). No numeric income promises,
 * no 16+ age, no НДФЛ 13 %, no statement that a medical book is required or not required.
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

$is_moscow = ( 'moskva' === $city->post_name );

/* --- Availability of the target sections (D-2 style; missing function = not available) - */

$content_zone_available = function_exists( 'yk_city_section_is_enabled' ) && yk_city_section_is_enabled( 'content_zone', $city );
$steps_available        = function_exists( 'yk_city_section_is_enabled' ) && yk_city_section_is_enabled( 'steps', $city );
$local_available        = function_exists( 'yk_city_section_is_enabled' ) && yk_city_section_is_enabled( 'local', $city );

/* --- Approved texts (stage 3-04.5.5.1) ------------------------------------ */

$heading = 'Условия и требования';
$lead    = 'Ниже — что указано в официальных материалах сервиса и базе знаний. Условия могут меняться: перед подачей заявки сверьтесь с правилами сервиса.';

/* Panel 1: Кто может */
$who = array();
if ( $is_moscow ) {
    $who[] = 'Возраст — с 18 лет (по официальной странице сервиса).';
}
$who[] = 'Самозанятым партнёром могут стать граждане РФ, а также граждане Беларуси, Казахстана и Кыргызстана.';
$who[] = 'Граждане Армении: в перечне документов они есть (см. «Документы»), а в перечне для самозанятых не названы — возможность работы уточняйте у сервиса.';
$who[] = 'Курьерские службы принимают граждан РФ — по трудовому договору или на условиях гражданско-правового договора.';
$who[] = 'Парковыми курьерами могут стать граждане РФ.';
if ( $is_moscow && $content_zone_available ) {
    $who[] = 'Подробнее о форматах сотрудничества — в блоке «Самозанятость, курьерская служба или парк».';
}

/* Panel 2: Документы */
$docs = array();
$docs[] = 'Гражданам РФ: паспорт с пропиской.';
$docs[] = 'Гражданам Киргизии, Казахстана, Белоруссии и Армении: паспорт, регистрация, миграционная карта с целью въезда «Работа» (кроме граждан Белоруссии), СНИЛС, ИНН, ДМС (медицинская страховка).';
$docs[] = 'Гражданам других стран: паспорт, регистрация, миграционная карта с целью въезда «Работа», СНИЛС, ИНН, ДМС, а также ВНЖ, патент с чеками или РВП для города, в котором вы хотите работать.';
$docs[] = 'Медкнижка: в официальном перечне документов для курьеров 18+ она не указана; однозначного ответа в открытых материалах нет — уточняйте в правилах сервиса и при оформлении.';
if ( $is_moscow ) {
    $docs[] = $steps_available
        ? 'В Москве дополнительно понадобится регистрация в КИС «АРТ»: шаги и список документов — в разделе «Как начать».'
        : 'В Москве дополнительно понадобится регистрация в КИС «АРТ».';
}

/* Panel 3: График и совмещение */
$schedule   = array();
$schedule[] = 'Слоты бывают двух видов — свободные и плановые.';
$schedule[] = 'Свободный слот: можно начать в любое время и в любом месте, длительность — любая. Важно: он не должен быть короче 1 часа и нужно выполнить хотя бы один заказ, иначе система не учтёт его как активность.';
$schedule[] = 'Плановый слот начинается в определённом месте и в определённое время: к точке старта нужно прибыть за 10 минут.';
$schedule[] = 'Один слот может длиться от 1 до 12 часов. За день можно взять несколько, главное — чтобы суммарно получалось не более 12 часов.';
$schedule[] = 'Свободный слот доступен не всегда и не везде: условия выполнения заказов смотрите в приложении.';
$schedule[] = 'Если сотрудничаете с курьерской службой, в выборе времени и районов возможны небольшие ограничения.';
$schedule[] = 'Ранний уход с планового слота или невыход могут повлиять на доступ к заказам и выплаты. В базе знаний сервиса среди примеров корректировок указаны ранний уход и невыход на плановый слот. Их размеры в открытых материалах не указаны — уточняйте информацию в приложении и правилах сервиса.';

/* Panel 4: Выплаты */
$payments   = array();
$payments[] = 'Самозанятые (прямое сотрудничество). Ежедневные выплаты предусмотрены для прямых курьеров-партнёров в статусе самозанятых. С картой Про деньги приходят в течение 5 минут после выполнения заказа, начисления бонуса или получения чаевых.';
$payments[] = 'Самозанятые. Если выплаты идут на карту Альфа-Банка, СберБанка, Т-Банка, ВТБ или Точка Банка — деньги приходят ежедневно, включая выходные. На карты других банков — ежедневно, кроме субботы и воскресенья; выплаты за пятницу–воскресенье приходят в понедельник.';
$payments[] = 'Самозанятые-нерезиденты. Выплаты приходят с понедельника по четверг; за пятницу–воскресенье — в понедельник.';
$payments[] = 'Курьерские службы. Выплаты от службы — еженедельно, со среды по пятницу; как правило, первая выплата приходит на следующей неделе после начала доставок.';

if ( $is_moscow ) {
    $payments[] = '«Стабильный доход». Отдельная программа: выплаты раз в две недели (подробнее — в блоке о форматах сотрудничества).';
}
$payments[] = 'Чаевые. Сервис не берёт с них комиссию. Налоговые удержания зависят от формата сотрудничества — подробнее об этом сказано в пункте «Налоги».';
$payments[] = 'Налоги. По материалам базы знаний Яндекс Про, для прямых и парковых самозанятых резидентов РФ, работающих через Яндекс Про, применяется налог на профессиональный доход: 4% с заказов физических лиц и 6% с заказов юридических лиц. Налог удерживается со всех доходов, включая бонусы. Для курьеров, сотрудничающих с курьерскими службами по трудовому или гражданско-правовому договору, НДФЛ удерживает и перечисляет служба. Это справочная информация о конкретных форматах сотрудничества, а не универсальная налоговая консультация. Условия и налоговые обязательства следует сверять с действующим законодательством и своим договором.';

/* Panel 5: Экипировка и что иметь */
$gear   = array();
$gear[] = 'Смартфон с приложением сервиса.';
if ( $is_moscow && $local_available ) {
    $gear[] = 'Термосумка — требования к ней в Москве описаны в разделе «Особенности работы в Москве».';
    $gear[] = 'Требования к внешнему виду и транспорту в Москве — в том же разделе.';
}

/* --- Panels and callout ---------------------------------------------------- */

$panels = array(
    array(
        'title' => 'Кто может',
        'items' => $who,
    ),
    array(
        'title' => 'Документы',
        'items' => $docs,
    ),
    array(
        'title' => 'График и совмещение',
        'items' => $schedule,
    ),
    array(
        'title' => 'Выплаты',
        'items' => $payments,
    ),
    array(
        'title' => 'Экипировка и что иметь',
        'items' => $gear,
    ),
);

$callout_title = 'Перед стартом';
$callout_text  = 'Условия сервиса и городские требования меняются. Перед подачей заявки откройте правила сервиса и базу знаний и сверьте условия на текущую дату.';

/* --- «Подробнее →» links to the published information pages -------------- */

$panel_links = array(
    'Кто может'              => 'kak-ustroit-sya',
    'Документы'              => 'dokumenty',
    'График и совмещение'    => 'kak-ustroit-sya',
    'Выплаты'                => 'zarplata',
    'Экипировка и что иметь' => 'transport',
);
?>
<section class="yk-astra-city-section yk-astra-city-conditions" id="conditions">
    <div class="yk-astra-wrap">

        <div class="yk-astra-city-questions">
            <div class="yk-astra-city-questions__intro">
                <h2 class="yk-astra-city-h2"><?php echo esc_html( $heading ); ?></h2>
                <p class="yk-astra-city-lead"><?php echo esc_html( $lead ); ?></p>
                <div class="yk-astra-city-questions__art">
                    <?php echo function_exists( 'yk_astra_city_img' ) ? yk_astra_city_img( 6, '', 'yk-astra-city-questions__img' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup is built and escaped in yk_astra_city_img(). ?>
                </div>
            </div>

            <div class="yk-astra-city-accordion">
                <?php foreach ( $panels as $panel ) : ?>
                    <?php if ( empty( $panel['items'] ) ) : ?>
                        <?php continue; ?>
                    <?php endif; ?>
                    <details class="yk-astra-city-acc">
                        <summary class="yk-astra-city-acc__summary">
                            <span><?php echo esc_html( $panel['title'] ); ?></span>
                            <span class="yk-astra-city-acc__icon" aria-hidden="true"><?php echo function_exists( 'yk_astra_city_icon' ) ? yk_astra_city_icon( 'plus' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static inline SVG. ?></span>
                        </summary>
                        <div class="yk-astra-city-acc__body">
                            <ul class="yk-astra-city-list yk-astra-city-list--bullets">
                                <?php foreach ( $panel['items'] as $item ) : ?>
                                    <li><?php echo esc_html( $item ); ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <?php
                            $yk_link_slug = isset( $panel_links[ $panel['title'] ] ) ? $panel_links[ $panel['title'] ] : '';
                            $yk_link_url  = ( '' !== $yk_link_slug && function_exists( 'yk_astra_shell_page_url' ) ) ? yk_astra_shell_page_url( $yk_link_slug ) : '';
                            ?>
                            <?php if ( '' !== $yk_link_url ) : ?>
                                <a class="yk-astra-city-inline" href="<?php echo esc_url( $yk_link_url ); ?>">Подробнее →</a>
                            <?php endif; ?>
                        </div>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="yk-astra-city-callout">
            <p class="yk-astra-city-callout__title"><?php echo esc_html( $callout_title ); ?></p>
            <p class="yk-astra-city-callout__text"><?php echo esc_html( $callout_text ); ?></p>
        </div>

    </div>
</section>


