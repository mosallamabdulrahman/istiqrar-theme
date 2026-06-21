<?php
/**
 * FAQ custom post type, topics and admin ordering page.
 *
 * @package istiqrar
 */
if (!defined('ABSPATH')) exit;

function istiqrar_faq_default_groups() {
    return [
        'استقرار' => [
            ['ما هي شركة استقرار؟', 'استقرار مؤسسة متخصصة في دراسات الجدوى والحلول الاستشارية الاستثمارية والتسويقية والقانونية لدعم رواد الأعمال والمستثمرين.'],
            ['لمن تناسب خدمات شركة استقرار؟', 'تناسب خدماتنا رواد الأعمال والمستثمرين والشركات الصغيرة والمتوسطة والكبيرة وكل من يسعى لبناء مشروع أو تطوير استثماره.'],
            ['كيف يمكن التواصل مع فريق استقرار؟', 'يمكنك التواصل معنا عبر نموذج التواصل أو الهاتف أو البريد الإلكتروني، وسيقوم الفريق بالرد عليك في أقرب وقت.'],
        ],
        'دراسات الجدوى' => [
            ['ما هي دراسة الجدوى؟', 'دراسة الجدوى تحليل شامل يقيم المشروع من النواحي المالية والتسويقية والفنية والقانونية لتحديد فرص نجاحه وتقليل المخاطر.'],
            ['لماذا يحتاج رائد الأعمال لدراسة جدوى؟', 'تساعد دراسة الجدوى رائد الأعمال على اتخاذ قرار استثماري مبني على بيانات واضحة وتقدير التكاليف والعوائد المتوقعة.'],
            ['ما مدة تنفيذ دراسة الجدوى؟', 'تختلف المدة حسب طبيعة المشروع وحجم البيانات المطلوبة، ونحرص على التسليم في وقت مناسب مع الحفاظ على جودة التحليل.'],
        ],
        'فرص الاستثمار في مصر' => [
            ['ما أهم القطاعات الاستثمارية في مصر؟', 'توجد فرص واعدة في الطاقة المتجددة والتكنولوجيا والزراعة الحديثة والصناعة والسياحة والخدمات.'],
            ['هل توجد تسهيلات للمستثمرين الأجانب؟', 'تتوفر تسهيلات وحوافز متعددة حسب النشاط والمنطقة الاستثمارية، ويحتاج الأمر إلى دراسة قانونية وتنظيمية دقيقة.'],
        ],
        'فرص الاستثمار في السعودية' => [
            ['ما مزايا الاستثمار في السوق السعودي؟', 'يتميز السوق السعودي باقتصاد قوي وبنية تحتية متطورة وقطاعات واعدة مدعومة برؤية 2030.'],
            ['هل السوق السعودي مناسب للشركات الناشئة؟', 'نعم، يشهد السوق نمواً في منظومة ريادة الأعمال مع دعم حكومي وحاضنات ومسرعات أعمال وفرص تمويلية.'],
        ],
        'الحصول على تمويل' => [
            ['ما أفضل مصادر التمويل المتاحة؟', 'تشمل المصادر التمويل الذاتي والقروض البنكية والاستثمار الملائكي ورأس المال الجريء والشراكات التمويلية.'],
            ['هل تساعد دراسة الجدوى في الحصول على تمويل؟', 'نعم، الدراسة الجيدة تعرض المشروع وأرقامه ومخاطره بوضوح، مما يعزز فرص قبول التمويل.'],
        ],
        'تأسيس الشركات والإجراءات القانونية' => [
            ['ما أهم خطوات تأسيس شركة؟', 'تشمل اختيار الشكل القانوني، تجهيز المستندات، التسجيل الرسمي، فتح الملفات الضريبية والحصول على التراخيص اللازمة.'],
            ['هل تختلف الإجراءات حسب الدولة؟', 'نعم، تختلف الإجراءات والتراخيص والالتزامات حسب الدولة والنشاط وطبيعة الملكية.'],
        ],
        'خدمات المستثمرين والشراكات' => [
            ['ما دور خدمات المستثمرين؟', 'تساعد المستثمر في فهم السوق والفرص والشركاء المحتملين والإجراءات التنظيمية قبل اتخاذ القرار.'],
            ['ما أنواع الشراكات الممكنة؟', 'تشمل شراكات استراتيجية وتمويلية وتسويقية وتشغيلية وتقنية حسب احتياج المشروع.'],
        ],
    ];
}

function istiqrar_register_faq_content_types() {
    register_post_type('faq_question', [
        'labels' => [
            'name'               => __('الأسئلة الشائعة', 'istiqrar'),
            'singular_name'      => __('سؤال شائع', 'istiqrar'),
            'menu_name'          => __('الأسئلة الشائعة', 'istiqrar'),
            'add_new'            => __('إضافة سؤال', 'istiqrar'),
            'add_new_item'       => __('إضافة سؤال جديد', 'istiqrar'),
            'edit_item'          => __('تعديل السؤال', 'istiqrar'),
            'new_item'           => __('سؤال جديد', 'istiqrar'),
            'view_item'          => __('عرض السؤال', 'istiqrar'),
            'search_items'       => __('البحث في الأسئلة', 'istiqrar'),
            'not_found'          => __('لا توجد أسئلة', 'istiqrar'),
            'not_found_in_trash' => __('لا توجد أسئلة في سلة المهملات', 'istiqrar'),
            'all_items'          => __('كل الأسئلة', 'istiqrar'),
        ],
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_icon'           => 'dashicons-editor-help',
        'supports'            => ['title', 'editor', 'revisions', 'page-attributes'],
        'show_in_rest'        => false,
        'menu_position'       => 7,
        'exclude_from_search' => true,
        'publicly_queryable'  => false,
    ]);

    register_taxonomy('faq_topic', ['faq_question'], [
        'labels' => [
            'name'              => __('مواضيع الأسئلة', 'istiqrar'),
            'singular_name'     => __('موضوع أسئلة', 'istiqrar'),
            'search_items'      => __('البحث في المواضيع', 'istiqrar'),
            'all_items'         => __('كل المواضيع', 'istiqrar'),
            'edit_item'         => __('تعديل الموضوع', 'istiqrar'),
            'update_item'       => __('تحديث الموضوع', 'istiqrar'),
            'add_new_item'      => __('إضافة موضوع جديد', 'istiqrar'),
            'new_item_name'     => __('اسم الموضوع الجديد', 'istiqrar'),
            'menu_name'         => __('مواضيع الأسئلة', 'istiqrar'),
        ],
        'hierarchical'      => true,
        'public'            => false,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => false,
    ]);
}
add_action('init', 'istiqrar_register_faq_content_types');

function istiqrar_faq_classic_editor($use_block_editor, $post_type) {
    return 'faq_question' === $post_type ? false : $use_block_editor;
}
add_filter('use_block_editor_for_post_type', 'istiqrar_faq_classic_editor', 10, 2);

function istiqrar_faq_title_placeholder($placeholder, $post) {
    return $post instanceof WP_Post && 'faq_question' === $post->post_type ? __('اكتب السؤال هنا', 'istiqrar') : $placeholder;
}
add_filter('enter_title_here', 'istiqrar_faq_title_placeholder', 10, 2);

function istiqrar_faq_admin_menu() {
    add_submenu_page(
        'edit.php?post_type=faq_question',
        __('تنظيم الأسئلة الشائعة', 'istiqrar'),
        __('تنظيم الأسئلة', 'istiqrar'),
        'edit_posts',
        'faq-organizer',
        'istiqrar_faq_organizer_page'
    );
}
add_action('admin_menu', 'istiqrar_faq_admin_menu');

function istiqrar_faq_get_admin_groups() {
    $terms = get_terms([
        'taxonomy'   => 'faq_topic',
        'hide_empty' => false,
        'meta_key'   => '_faq_topic_order',
        'orderby'    => 'meta_value_num',
        'order'      => 'ASC',
    ]);

    if (is_wp_error($terms)) {
        return [];
    }

    $groups = [];
    foreach ($terms as $term) {
        $questions = get_posts([
            'post_type'      => 'faq_question',
            'post_status'    => ['publish', 'draft'],
            'posts_per_page' => -1,
            'orderby'        => ['menu_order' => 'ASC', 'date' => 'ASC'],
            'tax_query'      => [[
                'taxonomy' => 'faq_topic',
                'field'    => 'term_id',
                'terms'    => [$term->term_id],
            ]],
        ]);

        $items = [];
        foreach ($questions as $question) {
            $items[] = [
                'id'       => $question->ID,
                'question' => $question->post_title,
                'answer'   => $question->post_content,
                'status'   => $question->post_status,
            ];
        }

        $groups[] = [
            'term_id' => $term->term_id,
            'name'    => $term->name,
            'items'   => $items,
        ];
    }

    return $groups;
}

function istiqrar_faq_repeater_question_row($topic_index, $question_index, $item = []) {
    ?>
    <div class="service-repeater-row faq-question-row" draggable="false" data-faq-question-row>
        <div class="service-row-controls">
            <button class="service-drag-handle" type="button" data-drag-handle aria-label="<?php esc_attr_e('اسحب لتغيير الترتيب', 'istiqrar'); ?>">⋮⋮</button>
            <button class="service-move-btn up" type="button" title="<?php esc_attr_e('تحريك لأعلى', 'istiqrar'); ?>">▲</button>
            <button class="service-move-btn down" type="button" title="<?php esc_attr_e('تحريك لأسفل', 'istiqrar'); ?>">▼</button>
        </div>
        <div class="service-repeater-fields">
            <input type="hidden" data-faq-field="id" name="faq_topics[<?php echo esc_attr($topic_index); ?>][questions][<?php echo esc_attr($question_index); ?>][id]" value="<?php echo esc_attr(absint($item['id'] ?? 0)); ?>">
            <label class="service-admin-field">
                <span><?php esc_html_e('السؤال', 'istiqrar'); ?></span>
                <input data-faq-field="question" type="text" name="faq_topics[<?php echo esc_attr($topic_index); ?>][questions][<?php echo esc_attr($question_index); ?>][question]" value="<?php echo esc_attr($item['question'] ?? ''); ?>" maxlength="240">
            </label>
            <label class="service-admin-field">
                <span><?php esc_html_e('الحالة', 'istiqrar'); ?></span>
                <select data-faq-field="status" name="faq_topics[<?php echo esc_attr($topic_index); ?>][questions][<?php echo esc_attr($question_index); ?>][status]">
                    <?php $status = $item['status'] ?? 'publish'; ?>
                    <option value="publish" <?php selected($status, 'publish'); ?>><?php esc_html_e('منشور', 'istiqrar'); ?></option>
                    <option value="draft" <?php selected($status, 'draft'); ?>><?php esc_html_e('مسودة', 'istiqrar'); ?></option>
                </select>
            </label>
            <label class="service-admin-field service-admin-field-wide">
                <span><?php esc_html_e('الإجابة', 'istiqrar'); ?></span>
                <textarea data-faq-field="answer" name="faq_topics[<?php echo esc_attr($topic_index); ?>][questions][<?php echo esc_attr($question_index); ?>][answer]" rows="5" maxlength="5000"><?php echo esc_textarea($item['answer'] ?? ''); ?></textarea>
            </label>
        </div>
        <button class="service-remove-row" type="button" data-remove-row><?php esc_html_e('حذف', 'istiqrar'); ?></button>
    </div>
    <?php
}

function istiqrar_faq_repeater_topic_row($topic_index, $group = []) {
    $questions = $group['items'] ?? [];
    ?>
    <section class="faq-topic-admin-row" data-faq-topic-row>
        <div class="faq-topic-admin-header">
            <div class="service-row-controls">
                <button class="service-drag-handle" type="button" data-drag-handle aria-label="<?php esc_attr_e('اسحب لتغيير ترتيب الموضوع', 'istiqrar'); ?>">⋮⋮</button>
                <button class="service-move-btn up" type="button" title="<?php esc_attr_e('تحريك لأعلى', 'istiqrar'); ?>">▲</button>
                <button class="service-move-btn down" type="button" title="<?php esc_attr_e('تحريك لأسفل', 'istiqrar'); ?>">▼</button>
            </div>
            <div class="faq-topic-admin-title">
                <input type="hidden" data-faq-topic-field="term_id" name="faq_topics[<?php echo esc_attr($topic_index); ?>][term_id]" value="<?php echo esc_attr(absint($group['term_id'] ?? 0)); ?>">
                <label class="service-admin-field">
                    <span><?php esc_html_e('اسم الموضوع', 'istiqrar'); ?></span>
                    <input data-faq-topic-field="name" type="text" name="faq_topics[<?php echo esc_attr($topic_index); ?>][name]" value="<?php echo esc_attr($group['name'] ?? ''); ?>" maxlength="160">
                </label>
            </div>
            <button class="service-remove-row" type="button" data-remove-topic><?php esc_html_e('حذف الموضوع', 'istiqrar'); ?></button>
        </div>

        <div class="faq-question-list" data-faq-question-list>
            <?php foreach ($questions as $question_index => $item) istiqrar_faq_repeater_question_row($topic_index, $question_index, $item); ?>
        </div>

        <button class="service-add-row" type="button" data-add-question>+ <?php esc_html_e('إضافة سؤال', 'istiqrar'); ?></button>
    </section>
    <?php
}

function istiqrar_faq_organizer_page() {
    if (isset($_POST['istiqrar_save_faq'])) {
        check_admin_referer('istiqrar_faq_organizer_nonce', 'faq_organizer_nonce');
        if (!current_user_can('edit_posts')) {
            wp_die(esc_html__('لا تملك صلاحية تعديل الأسئلة.', 'istiqrar'));
        }
        istiqrar_faq_save_organized_data(wp_unslash($_POST['faq_topics'] ?? []));
        echo '<div class="updated"><p>' . esc_html__('تم حفظ الأسئلة الشائعة بنجاح.', 'istiqrar') . '</p></div>';
    }

    $groups = istiqrar_faq_get_admin_groups();
    ?>
    <div class="wrap istiqrar-admin-page faq-admin-page">
        <h1 class="wp-heading-inline"><?php esc_html_e('تنظيم الأسئلة الشائعة', 'istiqrar'); ?></h1>
        <p class="description"><?php esc_html_e('أضف مواضيع الأسئلة ورتب الأسئلة داخل كل موضوع. المواضيع تظهر يمين صفحة الأسئلة الشائعة، والأسئلة تظهر في منتصف الصفحة.', 'istiqrar'); ?></p>
        <hr class="wp-header-end">

        <form method="post" action="">
            <?php wp_nonce_field('istiqrar_faq_organizer_nonce', 'faq_organizer_nonce'); ?>
            <div class="faq-topic-list" data-faq-topic-list>
                <?php foreach ($groups as $topic_index => $group) istiqrar_faq_repeater_topic_row($topic_index, $group); ?>
            </div>

            <button class="service-add-row" type="button" data-add-topic>+ <?php esc_html_e('إضافة موضوع جديد', 'istiqrar'); ?></button>

            <template data-topic-template>
                <?php istiqrar_faq_repeater_topic_row('__TOPIC_INDEX__', ['term_id' => 0, 'name' => '', 'items' => []]); ?>
            </template>
            <template data-question-template>
                <?php istiqrar_faq_repeater_question_row('__TOPIC_INDEX__', '__QUESTION_INDEX__', ['id' => 0, 'question' => '', 'answer' => '', 'status' => 'publish']); ?>
            </template>

            <p class="submit">
                <input type="submit" name="istiqrar_save_faq" class="button button-primary button-large" value="<?php esc_attr_e('حفظ كل التغييرات', 'istiqrar'); ?>">
            </p>
        </form>
    </div>
    <?php
}

function istiqrar_faq_save_organized_data($topics) {
    if (!is_array($topics)) {
        return;
    }

    $kept_terms = [];
    $kept_posts = [];

    foreach (array_values($topics) as $topic_order => $topic) {
        if (!is_array($topic)) {
            continue;
        }

        $name = istiqrar_limit_text(sanitize_text_field($topic['name'] ?? ''), 160);
        if ($name === '') {
            continue;
        }

        $term_id = absint($topic['term_id'] ?? 0);
        if ($term_id && term_exists($term_id, 'faq_topic')) {
            $result = wp_update_term($term_id, 'faq_topic', ['name' => $name]);
        } else {
            $result = wp_insert_term($name, 'faq_topic');
        }

        if (is_wp_error($result)) {
            continue;
        }

        $term_id = absint($result['term_id'] ?? $term_id);
        update_term_meta($term_id, '_faq_topic_order', $topic_order);
        $kept_terms[] = $term_id;

        $questions = is_array($topic['questions'] ?? null) ? array_values($topic['questions']) : [];
        foreach ($questions as $question_order => $question) {
            if (!is_array($question)) {
                continue;
            }

            $title = istiqrar_limit_text(sanitize_text_field($question['question'] ?? ''), 240);
            $answer = wp_kses_post($question['answer'] ?? '');
            if ($title === '' && trim(wp_strip_all_tags($answer)) === '') {
                continue;
            }

            $status = sanitize_key($question['status'] ?? 'publish');
            $status = in_array($status, ['publish', 'draft'], true) ? $status : 'publish';
            $post_id = absint($question['id'] ?? 0);
            $post_data = [
                'post_type'    => 'faq_question',
                'post_status'  => $status,
                'post_title'   => $title ?: __('سؤال بدون عنوان', 'istiqrar'),
                'post_content' => $answer,
                'menu_order'   => $question_order,
            ];

            if ($post_id && get_post_type($post_id) === 'faq_question') {
                $post_data['ID'] = $post_id;
                $saved_id = wp_update_post($post_data, true);
            } else {
                $saved_id = wp_insert_post($post_data, true);
            }

            if (is_wp_error($saved_id)) {
                continue;
            }

            $saved_id = absint($saved_id);
            wp_set_object_terms($saved_id, [$term_id], 'faq_topic', false);
            $kept_posts[] = $saved_id;
        }
    }

    $existing_posts = get_posts([
        'post_type'      => 'faq_question',
        'post_status'    => ['publish', 'draft', 'trash'],
        'posts_per_page' => -1,
        'fields'         => 'ids',
    ]);
    foreach ($existing_posts as $post_id) {
        if (!in_array((int) $post_id, $kept_posts, true)) {
            wp_trash_post($post_id);
        }
    }

    $existing_terms = get_terms(['taxonomy' => 'faq_topic', 'hide_empty' => false, 'fields' => 'ids']);
    if (!is_wp_error($existing_terms)) {
        foreach ($existing_terms as $term_id) {
            if (!in_array((int) $term_id, $kept_terms, true)) {
                wp_delete_term((int) $term_id, 'faq_topic');
            }
        }
    }
}

function istiqrar_faq_frontend_groups() {
    $terms = get_terms([
        'taxonomy'   => 'faq_topic',
        'hide_empty' => true,
        'meta_key'   => '_faq_topic_order',
        'orderby'    => 'meta_value_num',
        'order'      => 'ASC',
    ]);

    if (is_wp_error($terms) || !$terms) {
        return [];
    }

    $groups = [];
    foreach ($terms as $term) {
        $query = new WP_Query([
            'post_type'      => 'faq_question',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'orderby'        => ['menu_order' => 'ASC', 'date' => 'ASC'],
            'tax_query'      => [[
                'taxonomy' => 'faq_topic',
                'field'    => 'term_id',
                'terms'    => [$term->term_id],
            ]],
        ]);

        if (!$query->have_posts()) {
            continue;
        }

        $items = [];
        while ($query->have_posts()) {
            $query->the_post();
            $items[] = [
                'question' => get_the_title(),
                'answer'   => apply_filters('the_content', get_the_content()),
            ];
        }
        wp_reset_postdata();

        $groups[] = [
            'id'    => 'faq-topic-' . $term->term_id,
            'name'  => $term->name,
            'items' => $items,
        ];
    }

    return $groups;
}

function istiqrar_seed_faq_content() {
    if (get_option('istiqrar_faq_seed_version') === '1') {
        return;
    }

    $default_groups = istiqrar_faq_default_groups();
    foreach ($default_groups as $topic_order => $questions) {
        $topic_name = (string) $topic_order;
        $term = wp_insert_term($topic_name, 'faq_topic');
        if (is_wp_error($term)) {
            $existing = get_term_by('name', $topic_name, 'faq_topic');
            $term_id = $existing ? (int) $existing->term_id : 0;
        } else {
            $term_id = (int) $term['term_id'];
        }

        if (!$term_id) {
            continue;
        }

        update_term_meta($term_id, '_faq_topic_order', array_search($topic_name, array_keys($default_groups), true));

        foreach ($questions as $question_order => $item) {
            $existing = get_posts([
                'post_type'      => 'faq_question',
                'post_status'    => 'any',
                'posts_per_page' => 1,
                'title'          => $item[0],
                'fields'         => 'ids',
            ]);
            if ($existing) {
                continue;
            }

            $post_id = wp_insert_post([
                'post_type'    => 'faq_question',
                'post_status'  => 'publish',
                'post_title'   => $item[0],
                'post_content' => $item[1],
                'menu_order'   => $question_order,
            ], true);

            if (!is_wp_error($post_id)) {
                wp_set_object_terms((int) $post_id, [$term_id], 'faq_topic', false);
            }
        }
    }

    update_option('istiqrar_faq_seed_version', '1');
    flush_rewrite_rules(false);
}
add_action('admin_init', 'istiqrar_seed_faq_content');

function istiqrar_faq_admin_assets($hook) {
    if ($hook !== 'faq_question_page_faq-organizer') {
        return;
    }

    $css = ISTIQRAR_DIR . '/assets/css/admin-service.css';
    $js = ISTIQRAR_DIR . '/assets/js/admin-faq.js';
    wp_enqueue_style('istiqrar-admin-service', ISTIQRAR_URI . '/assets/css/admin-service.css', [], file_exists($css) ? filemtime($css) : ISTIQRAR_VER);
    wp_enqueue_script('istiqrar-admin-faq', ISTIQRAR_URI . '/assets/js/admin-faq.js', [], file_exists($js) ? filemtime($js) : ISTIQRAR_VER, true);

    wp_add_inline_style('istiqrar-admin-service', '
        .faq-admin-page { max-width: 1180px; }
        .faq-topic-list { display: grid; gap: 18px; margin-top: 20px; }
        .faq-topic-admin-row { border: 1px solid #dcdcde; border-radius: 14px; background: #fff; overflow: hidden; box-shadow: 0 10px 30px rgba(15, 23, 42, .06); }
        .faq-topic-admin-row.is-dragging { opacity: .65; border-color: #10b981; }
        .faq-topic-admin-header { display: grid; grid-template-columns: 42px minmax(0,1fr) auto; gap: 14px; align-items: center; padding: 16px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
        .faq-topic-admin-title { min-width: 0; }
        .faq-question-list { display: grid; gap: 14px; padding: 16px; }
        .faq-topic-admin-row > .service-add-row { margin: 0 16px 16px; }
        .service-row-controls { display: flex; flex-direction: column; gap: 2px; align-items: center; justify-content: center; }
        .service-move-btn { background: #fff; border: 1px solid #c3c4c7; cursor: pointer; border-radius: 3px; font-size: 10px; width: 22px; height: 20px; display: flex; align-items: center; justify-content: center; color: #50575e; padding: 0; line-height: 1; }
        .service-move-btn:hover { background: #f0f0f1; color: #2271b1; border-color: #2271b1; }
        .service-admin-field select { width: 100%; border-radius: .5rem; border: 1px solid #cbd5e1; background-color: #fff; padding: .75rem 1rem; max-width: none; }
        @media (max-width: 782px) { .faq-topic-admin-header, .service-repeater-row { grid-template-columns: 1fr; } .service-row-controls { flex-direction: row; justify-content: flex-start; } }
    ');
}
add_action('admin_enqueue_scripts', 'istiqrar_faq_admin_assets');
