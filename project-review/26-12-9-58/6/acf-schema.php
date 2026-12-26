<?php
/**
 * ACF schema module: city field groups.
 *
 * Registers four local field groups for CPT `yc_city` via acf_add_local_field_group():
 * - «Город: Основное» (group_yk_city_main)
 * - «Город: Переключатели секций» (group_yk_city_sections)
 * - «Город: Локальная информация» (group_yk_city_local)
 * - «Город: SEO» (group_yk_city_seo)
 *
 * ACF Free only (no Repeater / Flexible Content). Frontend output is not changed here.
 * Safe when ACF is inactive: hooked to `acf/init` and guarded.
 *
 * @package Kadence_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'yk_register_city_acf_field_groups' ) ) {
    /**
     * Register local ACF field groups for city pages.
     */
    function yk_register_city_acf_field_groups() {

        if ( ! function_exists( 'acf_add_local_field_group' ) ) {
            return;
        }

        static $registered = false;
        if ( $registered ) {
            return;
        }
        $registered = true;

        $city_location = array(
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'yc_city',
                ),
            ),
        );

        // ====================================================================
        // 1. Основная информация — Main.
        // ====================================================================
        acf_add_local_field_group(
            array(
                'key'                   => 'group_yk_city_main',
                'title'                 => 'Город: Основное',
                'menu_order'            => 10,
                'position'              => 'normal',
                'style'                 => 'default',
                'label_placement'       => 'top',
                'instruction_placement' => 'label',
                'hide_on_screen'        => '',
                'active'                => true,
                'description'           => '',
                'location'              => $city_location,
                'fields'                => array(
                    array(
                        'key'           => 'field_yk_city_prepositional',
                        'label'         => 'Название города в предложном падеже',
                        'name'          => 'city_name_prepositional',
                        'type'          => 'text',
                        'instructions'  => 'Например: «Москве», «Нижнем Новгороде». Используется в заголовках и фразах вида «работа в …».',
                        'required'      => 0,
                        'maxlength'     => '',
                        'placeholder'   => '',
                        'default_value' => '',
                    ),
                    array(
                        'key'           => 'field_yk_city_intro',
                        'label'         => 'Краткое вступление',
                        'name'          => 'city_intro',
                        'type'          => 'textarea',
                        'instructions'  => 'Короткий вводный текст для hero-секции. Если пусто — будет использован текст шаблона.',
                        'required'      => 0,
                        'default_value' => '',
                        'maxlength'     => '',
                        'placeholder'   => '',
                        'rows'          => 3,
                        'new_lines'     => '',
                    ),
                    array(
                        'key'           => 'field_yk_city_hero_image',
                        'label'         => 'Изображение Hero',
                        'name'          => 'city_hero_image',
                        'type'          => 'image',
                        'instructions'  => 'Изображение для hero-секции. Если не выбрано — будет использована CSS-заглушка.',
                        'required'      => 0,
                        'return_format' => 'array',
                        'preview_size'  => 'medium',
                        'library'       => 'all',
                        'mime_types'    => 'jpg,jpeg,webp,png',
                    ),
                    array(
                        'key'           => 'field_yk_city_data_verified',
                        'label'         => 'Локальные данные проверены',
                        'name'          => 'city_data_verified',
                        'type'          => 'true_false',
                        'instructions'  => 'Отметьте, если локальные данные и условия по городу проверены.',
                        'required'      => 0,
                        'default_value' => 0,
                        'ui'            => 1,
                        'ui_on_text'    => 'Да',
                        'ui_off_text'   => 'Нет',
                    ),
                ),
            )
        );

        // ====================================================================
        // 2. Переключатели секций — Sections.
        // ====================================================================
        acf_add_local_field_group(
            array(
                'key'                   => 'group_yk_city_sections',
                'title'                 => 'Город: Переключатели секций',
                'menu_order'            => 20,
                'position'              => 'normal',
                'style'                 => 'default',
                'label_placement'       => 'top',
                'instruction_placement' => 'label',
                'hide_on_screen'        => '',
                'active'                => true,
                'description'           => '',
                'location'              => $city_location,
                'fields'                => array(
                    array(
                        'key'           => 'field_yk_section_calculator',
                        'label'         => 'Показывать калькулятор',
                        'name'          => 'section_calculator',
                        'type'          => 'true_false',
                        'instructions'  => 'Показывать секцию калькулятора на странице города.',
                        'required'      => 0,
                        'default_value' => 1,
                        'ui'            => 1,
                        'ui_on_text'    => 'Да',
                        'ui_off_text'   => 'Нет',
                    ),
                    array(
                        'key'           => 'field_yk_section_formats',
                        'label'         => 'Показывать форматы доставки',
                        'name'          => 'section_formats',
                        'type'          => 'true_false',
                        'instructions'  => 'Показывать секцию форматов доставки (пеший, вело, авто).',
                        'required'      => 0,
                        'default_value' => 1,
                        'ui'            => 1,
                        'ui_on_text'    => 'Да',
                        'ui_off_text'   => 'Нет',
                    ),
                    array(
                        'key'           => 'field_yk_section_how_work',
                        'label'         => 'Показывать описание работы',
                        'name'          => 'section_how_work',
                        'type'          => 'true_false',
                        'instructions'  => 'Показывать секцию «Как устроена работа».',
                        'required'      => 0,
                        'default_value' => 1,
                        'ui'            => 1,
                        'ui_on_text'    => 'Да',
                        'ui_off_text'   => 'Нет',
                    ),
                    array(
                        'key'           => 'field_yk_section_conditions',
                        'label'         => 'Показывать условия',
                        'name'          => 'section_conditions',
                        'type'          => 'true_false',
                        'instructions'  => 'Показывать секцию условий и требований.',
                        'required'      => 0,
                        'default_value' => 1,
                        'ui'            => 1,
                        'ui_on_text'    => 'Да',
                        'ui_off_text'   => 'Нет',
                    ),
                    array(
                        'key'           => 'field_yk_section_steps',
                        'label'         => 'Показывать этапы устройства',
                        'name'          => 'section_steps',
                        'type'          => 'true_false',
                        'instructions'  => 'Показывать секцию «Как начать работу».',
                        'required'      => 0,
                        'default_value' => 1,
                        'ui'            => 1,
                        'ui_on_text'    => 'Да',
                        'ui_off_text'   => 'Нет',
                    ),
                    array(
                        'key'           => 'field_yk_section_audience',
                        'label'         => 'Показывать информацию для разных категорий курьеров',
                        'name'          => 'section_audience',
                        'type'          => 'true_false',
                        'instructions'  => 'Показывать секцию «Кому подойдёт работа».',
                        'required'      => 0,
                        'default_value' => 1,
                        'ui'            => 1,
                        'ui_on_text'    => 'Да',
                        'ui_off_text'   => 'Нет',
                    ),
                    array(
                        'key'           => 'field_yk_section_local',
                        'label'         => 'Показывать местную информацию',
                        'name'          => 'section_local',
                        'type'          => 'true_false',
                        'instructions'  => 'Показывать секцию локальных особенностей города (если заполнены поля группы «Локальная информация»).',
                        'required'      => 0,
                        'default_value' => 1,
                        'ui'            => 1,
                        'ui_on_text'    => 'Да',
                        'ui_off_text'   => 'Нет',
                    ),
                    array(
                        'key'           => 'field_yk_section_faq',
                        'label'         => 'Показывать FAQ',
                        'name'          => 'section_faq',
                        'type'          => 'true_false',
                        'instructions'  => 'Показывать секцию часто задаваемых вопросов.',
                        'required'      => 0,
                        'default_value' => 1,
                        'ui'            => 1,
                        'ui_on_text'    => 'Да',
                        'ui_off_text'   => 'Нет',
                    ),
                    array(
                        'key'           => 'field_yk_section_final_cta',
                        'label'         => 'Показывать финальный CTA',
                        'name'          => 'section_final_cta',
                        'type'          => 'true_false',
                        'instructions'  => 'Показывать финальный призыв к действию.',
                        'required'      => 0,
                        'default_value' => 1,
                        'ui'            => 1,
                        'ui_on_text'    => 'Да',
                        'ui_off_text'   => 'Нет',
                    ),
                ),
            )
        );

        // ====================================================================
        // 3. Локальная информация — Local.
        // ====================================================================
        acf_add_local_field_group(
            array(
                'key'                   => 'group_yk_city_local',
                'title'                 => 'Город: Локальная информация',
                'menu_order'            => 30,
                'position'              => 'normal',
                'style'                 => 'default',
                'label_placement'       => 'top',
                'instruction_placement' => 'label',
                'hide_on_screen'        => '',
                'active'                => true,
                'description'           => '',
                'location'              => $city_location,
                'fields'                => array(
                    array(
                        'key'           => 'field_yk_city_local_requirements',
                        'label'         => 'Локальные требования и особенности',
                        'name'          => 'city_local_requirements',
                        'type'          => 'wysiwyg',
                        'instructions'  => 'Редакционный HTML-блок 8A: локальная информация о требованиях и особенностях работы курьером в этом городе. Заголовки H2/H3, абзацы, списки. Не используйте H1. Если поле пустое — блок не выводится.',
                        'required'      => 0,
                        'default_value' => '',
                        'tabs'          => 'all',
                        'toolbar'       => 'full',
                        'media_upload'  => 0,
                        'delay'         => 0,
                    ),
                    array(
                        'key'           => 'field_yk_city_features',
                        'label'         => 'Особенности города',
                        'name'          => 'city_features',
                        'type'          => 'textarea',
                        'instructions'  => 'Один пункт — одна строка. Если поле пустое, блок не выводится.',
                        'required'      => 0,
                        'default_value' => '',
                        'rows'          => 4,
                        'new_lines'     => '',
                    ),
                    array(
                        'key'           => 'field_yk_popular_areas',
                        'label'         => 'Популярные районы',
                        'name'          => 'popular_areas',
                        'type'          => 'textarea',
                        'instructions'  => 'Один пункт — одна строка. Указывайте только подтверждённые районы; пустое поле — блок не выводится.',
                        'required'      => 0,
                        'default_value' => '',
                        'rows'          => 4,
                        'new_lines'     => '',
                    ),
                    array(
                        'key'           => 'field_yk_transport_features',
                        'label'         => 'Особенности транспорта',
                        'name'          => 'transport_features',
                        'type'          => 'textarea',
                        'instructions'  => 'Один пункт — одна строка. Если поле пустое, блок не выводится.',
                        'required'      => 0,
                        'default_value' => '',
                        'rows'          => 4,
                        'new_lines'     => '',
                    ),
                    array(
                        'key'           => 'field_yk_local_examples',
                        'label'         => 'Местные примеры',
                        'name'          => 'local_examples',
                        'type'          => 'textarea',
                        'instructions'  => 'Один пункт — одна строка (или короткий абзац на строку). Если поле пустое, блок не выводится.',
                        'required'      => 0,
                        'default_value' => '',
                        'rows'          => 4,
                        'new_lines'     => '',
                    ),
                    array(
                        'key'           => 'field_yk_city_local_image',
                        'label'         => 'Изображение местной информации',
                        'name'          => 'city_local_image',
                        'type'          => 'image',
                        'instructions'  => 'Необязательно. Иллюстрация для секции локальных особенностей города (Media Library). Само по себе изображение не включает секцию: она показывается только при заполненных текстовых полях Local.',
                        'required'      => 0,
                        'return_format' => 'id',
                        'preview_size'  => 'medium',
                        'library'       => 'all',
                        'mime_types'    => '',
                    ),
                    array(
                        'key'           => 'field_yk_local_faq_question_1',
                        'label'         => 'Вопрос 1',
                        'name'          => 'local_faq_question_1',
                        'type'          => 'text',
                        'instructions'  => 'Необязательно. Будет добавлен к общему FAQ города.',
                        'required'      => 0,
                        'default_value' => '',
                    ),
                    array(
                        'key'           => 'field_yk_local_faq_answer_1',
                        'label'         => 'Ответ 1',
                        'name'          => 'local_faq_answer_1',
                        'type'          => 'textarea',
                        'instructions'  => 'Необязательно. Ответ для локального вопроса.',
                        'required'      => 0,
                        'default_value' => '',
                        'rows'          => 3,
                        'new_lines'     => '',
                    ),
                    array(
                        'key'           => 'field_yk_local_faq_question_2',
                        'label'         => 'Вопрос 2',
                        'name'          => 'local_faq_question_2',
                        'type'          => 'text',
                        'instructions'  => 'Необязательно. Будет добавлен к общему FAQ города.',
                        'required'      => 0,
                        'default_value' => '',
                    ),
                    array(
                        'key'           => 'field_yk_local_faq_answer_2',
                        'label'         => 'Ответ 2',
                        'name'          => 'local_faq_answer_2',
                        'type'          => 'textarea',
                        'instructions'  => 'Необязательно. Ответ для локального вопроса.',
                        'required'      => 0,
                        'default_value' => '',
                        'rows'          => 3,
                        'new_lines'     => '',
                    ),
                    array(
                        'key'           => 'field_yk_local_faq_question_3',
                        'label'         => 'Вопрос 3',
                        'name'          => 'local_faq_question_3',
                        'type'          => 'text',
                        'instructions'  => 'Необязательно. Будет добавлен к общему FAQ города.',
                        'required'      => 0,
                        'default_value' => '',
                    ),
                    array(
                        'key'           => 'field_yk_local_faq_answer_3',
                        'label'         => 'Ответ 3',
                        'name'          => 'local_faq_answer_3',
                        'type'          => 'textarea',
                        'instructions'  => 'Необязательно. Ответ для локального вопроса.',
                        'required'      => 0,
                        'default_value' => '',
                        'rows'          => 3,
                        'new_lines'     => '',
                    ),
                    array(
                        'key'           => 'field_yk_city_conditions_who_extra',
                        'label'         => 'Условия: дополнение — Кто может',
                        'name'          => 'city_conditions_who_extra',
                        'type'          => 'wysiwyg',
                        'instructions'  => 'Необязательно. Городские пункты, которые добавляются к общему списку панели «Кто может» в секции «Условия и требования». Формат: маркированный список (&lt;ul&gt;&lt;li&gt;…&lt;/li&gt;&lt;/ul&gt;). Если поле пустое — ничего не выводится.',
                        'required'      => 0,
                        'default_value' => '',
                        'tabs'          => 'all',
                        'toolbar'       => 'full',
                        'media_upload'  => 0,
                        'delay'         => 0,
                    ),
                    array(
                        'key'           => 'field_yk_city_conditions_docs_extra',
                        'label'         => 'Условия: дополнение — Документы',
                        'name'          => 'city_conditions_docs_extra',
                        'type'          => 'wysiwyg',
                        'instructions'  => 'Необязательно. Городские пункты, которые добавляются к общему списку панели «Документы» в секции «Условия и требования». Формат: маркированный список (&lt;ul&gt;&lt;li&gt;…&lt;/li&gt;&lt;/ul&gt;). Если поле пустое — ничего не выводится.',
                        'required'      => 0,
                        'default_value' => '',
                        'tabs'          => 'all',
                        'toolbar'       => 'full',
                        'media_upload'  => 0,
                        'delay'         => 0,
                    ),
                    array(
                        'key'           => 'field_yk_city_conditions_schedule_extra',
                        'label'         => 'Условия: дополнение — График и совмещение',
                        'name'          => 'city_conditions_schedule_extra',
                        'type'          => 'wysiwyg',
                        'instructions'  => 'Необязательно. Городские особенности графика, которые добавляются к общему списку панели «График и совмещение». Формат: маркированный список (&lt;ul&gt;&lt;li&gt;…&lt;/li&gt;&lt;/ul&gt;). Если поле пустое — ничего не выводится.',
                        'required'      => 0,
                        'default_value' => '',
                        'tabs'          => 'all',
                        'toolbar'       => 'full',
                        'media_upload'  => 0,
                        'delay'         => 0,
                    ),
                    array(
                        'key'           => 'field_yk_city_conditions_payments_extra',
                        'label'         => 'Условия: дополнение — Выплаты',
                        'name'          => 'city_conditions_payments_extra',
                        'type'          => 'wysiwyg',
                        'instructions'  => 'Необязательно. Городские условия выплат, которые добавляются к общему списку панели «Выплаты». Формат: маркированный список (&lt;ul&gt;&lt;li&gt;…&lt;/li&gt;&lt;/ul&gt;). Если поле пустое — ничего не выводится.',
                        'required'      => 0,
                        'default_value' => '',
                        'tabs'          => 'all',
                        'toolbar'       => 'full',
                        'media_upload'  => 0,
                        'delay'         => 0,
                    ),
                    array(
                        'key'           => 'field_yk_city_conditions_gear_extra',
                        'label'         => 'Условия: дополнение — Экипировка и что иметь',
                        'name'          => 'city_conditions_gear_extra',
                        'type'          => 'wysiwyg',
                        'instructions'  => 'Необязательно. Городские требования к экипировке, которые добавляются к общему списку панели «Экипировка и что иметь». Формат: маркированный список (&lt;ul&gt;&lt;li&gt;…&lt;/li&gt;&lt;/ul&gt;). Если поле пустое — ничего не выводится.',
                        'required'      => 0,
                        'default_value' => '',
                        'tabs'          => 'all',
                        'toolbar'       => 'full',
                        'media_upload'  => 0,
                        'delay'         => 0,
                    ),
                    array(
                        'key'           => 'field_yk_city_steps_extra_title',
                        'label'         => 'Шаги: заголовок городского шага',
                        'name'          => 'city_steps_extra_title',
                        'type'          => 'text',
                        'instructions'  => 'Необязательно. Заголовок дополнительного городского шага в секции «Как начать работать курьером» (например: Москва: регистрация в КИС «АРТ»). Если поле заполнено — в секции появляется дополнительный шаг с номером 03, а последний общий шаг получает номер 04. Если поле пустое — дополнительный шаг не выводится, общие шаги нумеруются 01–03.',
                        'required'      => 0,
                        'maxlength'     => '',
                        'placeholder'   => '',
                        'default_value' => '',
                    ),
                    array(
                        'key'           => 'field_yk_city_steps_extra_content',
                        'label'         => 'Шаги: содержание городского шага',
                        'name'          => 'city_steps_extra_content',
                        'type'          => 'wysiwyg',
                        'instructions'  => 'Необязательно. Вводная строка и пункты дополнительного городского шага. Формат: абзац-вступление и маркированный список. Выводится только вместе с заголовком городского шага; если поле пустое, в шаге остаётся только заголовок.',
                        'required'      => 0,
                        'default_value' => '',
                        'tabs'          => 'all',
                        'toolbar'       => 'full',
                        'media_upload'  => 0,
                        'delay'         => 0,
                    ),
                    array(
                        'key'           => 'field_yk_city_steps_intro',
                        'label'         => 'Шаги: городское вступление',
                        'name'          => 'city_steps_intro',
                        'type'          => 'textarea',
                        'instructions'  => 'Необязательно. Вариант вступительного абзаца под заголовком секции «Как начать работать курьером» для этого города. Если поле пустое — выводится общее вступление.',
                        'required'      => 0,
                        'default_value' => '',
                        'maxlength'     => '',
                        'placeholder'   => '',
                        'rows'          => 3,
                        'new_lines'     => '',
                    ),
                    array(
                        'key'           => 'field_yk_city_steps_last_text',
                        'label'         => 'Шаги: текст последнего шага',
                        'name'          => 'city_steps_last_text',
                        'type'          => 'wysiwyg',
                        'instructions'  => 'Необязательно. Городской текст последнего общего шага «Слоты и первые доставки». Можно добавить ссылку, например на раздел «Условия и требования» (#conditions). Если поле пустое — выводится общий текст шага.',
                        'required'      => 0,
                        'default_value' => '',
                        'tabs'          => 'all',
                        'toolbar'       => 'full',
                        'media_upload'  => 0,
                        'delay'         => 0,
                    ),

                ),
            )
        );

        // ====================================================================
        // 4. SEO — SEO.
        // ====================================================================
        acf_add_local_field_group(
            array(
                'key'                   => 'group_yk_city_seo',
                'title'                 => 'Город: SEO',
                'menu_order'            => 40,
                'position'              => 'normal',
                'style'                 => 'default',
                'label_placement'       => 'top',
                'instruction_placement' => 'label',
                'hide_on_screen'        => '',
                'active'                => true,
                'description'           => '',
                'location'              => $city_location,
                'fields'                => array(
                    array(
                        'key'           => 'field_yk_h1_title',
                        'label'         => 'Пользовательский H1',
                        'name'          => 'h1_title',
                        'type'          => 'text',
                        'instructions'  => 'Необязательный пользовательский H1. Если заполнено — используется он. Если пусто — H1 формируется шаблоном по названию города (стандартный заголовок записи автоматически не подставляется).',
                        'required'      => 0,
                        'maxlength'     => '',
                        'placeholder'   => '',
                        'default_value' => '',
                    ),
                ),
            )
        );
    }
}

add_action( 'acf/init', 'yk_register_city_acf_field_groups' );


