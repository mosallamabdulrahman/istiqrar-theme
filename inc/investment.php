<?php
/**
 * Investment Opportunities — Custom Post Type, Taxonomy, Meta Boxes & AJAX
 * @package istiqrar
 */
if (!defined('ABSPATH')) exit;

/* ════════════════════════════════
   CUSTOM POST TYPE: investment-opportunity
   ════════════════════════════════ */
function istiqrar_register_investment_cpt() {
    register_post_type('investment-opp', [
        'labels' => [
            'name'               => __('الفرص الاستثمارية', 'istiqrar'),
            'singular_name'      => __('فرصة استثمارية', 'istiqrar'),
            'menu_name'          => __('الفرص الاستثمارية', 'istiqrar'),
            'add_new'            => __('إضافة فرصة', 'istiqrar'),
            'add_new_item'       => __('إضافة فرصة استثمارية جديدة', 'istiqrar'),
            'edit_item'          => __('تعديل الفرصة الاستثمارية', 'istiqrar'),
            'new_item'           => __('فرصة استثمارية جديدة', 'istiqrar'),
            'view_item'          => __('عرض الفرصة الاستثمارية', 'istiqrar'),
            'search_items'       => __('البحث في الفرص الاستثمارية', 'istiqrar'),
            'not_found'          => __('لا توجد فرص استثمارية', 'istiqrar'),
            'not_found_in_trash' => __('لا توجد فرص في سلة المهملات', 'istiqrar'),
            'all_items'          => __('كل الفرص الاستثمارية', 'istiqrar'),
        ],
        'public'             => false,
        'publicly_queryable' => false,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'show_in_rest'       => true,
        'menu_icon'          => 'dashicons-chart-line',
        'menu_position'      => 7,
        'supports'           => ['title', 'thumbnail'],
        'has_archive'        => false,
        'rewrite'            => false,
    ]);
}
add_action('init', 'istiqrar_register_investment_cpt');

/* ════════════════════════════════
   TAXONOMY: investment-sector (for investment-opp)
   ════════════════════════════════ */
function istiqrar_register_investment_taxonomy() {
    register_taxonomy('investment-sector', ['investment-opp'], [
        'labels' => [
            'name'          => __('القطاعات الاستثمارية', 'istiqrar'),
            'singular_name' => __('قطاع استثماري', 'istiqrar'),
            'add_new_item'  => __('إضافة قطاع جديد', 'istiqrar'),
            'edit_item'     => __('تعديل القطاع', 'istiqrar'),
            'all_items'     => __('جميع القطاعات', 'istiqrar'),
        ],
        'hierarchical'      => false,
        'public'            => false,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => false,
    ]);
}
add_action('init', 'istiqrar_register_investment_taxonomy');

/**
 * Seed investment sectors if they do not exist
 */
function istiqrar_seed_investment_sectors() {
    if (!taxonomy_exists('investment-sector')) {
        return;
    }

    $sectors = [
        __('القطاع الرقمي', 'istiqrar'),
        __('القطاع التجاري', 'istiqrar'),
        __('القطاع الترفيهي', 'istiqrar'),
        __('القطاع الطبي', 'istiqrar'),
        __('القطاع العام', 'istiqrar'),
    ];

    foreach ($sectors as $sector) {
        if (!term_exists($sector, 'investment-sector')) {
            wp_insert_term($sector, 'investment-sector');
        }
    }
}
add_action('init', 'istiqrar_seed_investment_sectors', 15);

/* ════════════════════════════════
   META BOXES
   ════════════════════════════════ */
function istiqrar_investment_meta_boxes() {
    add_meta_box(
        'istiqrar_investment_details',
        __('تفاصيل الفرصة الاستثمارية', 'istiqrar'),
        'istiqrar_investment_meta_cb',
        'investment-opp',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'istiqrar_investment_meta_boxes');

function istiqrar_investment_meta_cb($post) {
    wp_nonce_field('istiqrar_investment_meta_nonce', 'investment_meta_nonce');
    $price     = get_post_meta($post->ID, '_investment_price', true);
    $desc      = get_post_meta($post->ID, '_investment_description', true);
    $min_price = (int) get_post_meta($post->ID, '_investment_price_min', true);
    $max_price = (int) get_post_meta($post->ID, '_investment_price_max', true);
    ?>
    <table class="form-table" role="presentation">
        <tbody>
            <tr>
                <th scope="row">
                    <label for="investment-price"><?php esc_html_e('السعر التقديري (ريال سعودي)', 'istiqrar'); ?></label>
                </th>
                <td>
                    <input
                        type="number"
                        id="investment-price"
                        name="_investment_price"
                        value="<?php echo esc_attr($price); ?>"
                        min="0"
                        step="1000"
                        style="width:100%;max-width:300px;"
                        placeholder="مثال: 500000"
                    >
                    <p class="description"><?php esc_html_e('أدخل السعر التقديري للمشروع بالريال السعودي.', 'istiqrar'); ?></p>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label><?php esc_html_e('نطاق السعر (للفلترة التلقائية)', 'istiqrar'); ?></label>
                </th>
                <td>
                    <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;">
                        <div>
                            <label for="investment-price-min" style="display:block;margin-bottom:4px;font-size:12px;"><?php esc_html_e('من (ريال)', 'istiqrar'); ?></label>
                            <input type="number" id="investment-price-min" name="_investment_price_min" value="<?php echo esc_attr($min_price); ?>" min="0" step="1000" style="width:160px;" placeholder="0">
                        </div>
                        <div>
                            <label for="investment-price-max" style="display:block;margin-bottom:4px;font-size:12px;"><?php esc_html_e('إلى (ريال)', 'istiqrar'); ?></label>
                            <input type="number" id="investment-price-max" name="_investment_price_max" value="<?php echo esc_attr($max_price); ?>" min="0" step="1000" style="width:160px;" placeholder="1000000">
                        </div>
                    </div>
                    <p class="description"><?php esc_html_e('يُستخدم لفلترة المشاريع حسب الميزانية التي يحددها المستخدم.', 'istiqrar'); ?></p>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="investment-description"><?php esc_html_e('وصف موجز للمشروع', 'istiqrar'); ?></label>
                </th>
                <td>
                    <textarea
                        id="investment-description"
                        name="_investment_description"
                        rows="4"
                        style="width:100%;"
                        maxlength="500"
                        placeholder="اكتب وصفاً مختصراً لهذا المشروع الاستثماري..."
                    ><?php echo esc_textarea($desc); ?></textarea>
                    <p class="description"><?php esc_html_e('يظهر أسفل اسم المشروع في بطاقة العرض (أقصى 500 حرف).', 'istiqrar'); ?></p>
                </td>
            </tr>
        </tbody>
    </table>
    <p style="margin-top:16px;padding:10px 14px;background:#f0f8f4;border-radius:6px;border-right:4px solid #0F8A43;color:#333;font-size:13px;">
        <strong><?php esc_html_e('💡 ملاحظة:', 'istiqrar'); ?></strong>
        <?php esc_html_e(' لا تنسَ تعيين القطاع الاستثماري من خانة "القطاعات الاستثمارية" في العمود الجانبي، وإضافة صورة مميزة من خانة "الصورة المميزة".', 'istiqrar'); ?>
    </p>
    <?php
}

/* ════════════════════════════════
   SAVE META
   ════════════════════════════════ */
function istiqrar_save_investment_meta($post_id) {
    if (
        !isset($_POST['investment_meta_nonce']) ||
        !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['investment_meta_nonce'])), 'istiqrar_investment_meta_nonce')
    ) {
        return;
    }
    if ((defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || wp_is_post_revision($post_id)) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Price (numeric)
    if (isset($_POST['_investment_price'])) {
        update_post_meta($post_id, '_investment_price', absint($_POST['_investment_price']));
    }
    if (isset($_POST['_investment_price_min'])) {
        update_post_meta($post_id, '_investment_price_min', absint($_POST['_investment_price_min']));
    }
    if (isset($_POST['_investment_price_max'])) {
        update_post_meta($post_id, '_investment_price_max', absint($_POST['_investment_price_max']));
    }

    // Description (textarea)
    if (isset($_POST['_investment_description'])) {
        update_post_meta(
            $post_id,
            '_investment_description',
            istiqrar_limit_text(sanitize_textarea_field(wp_unslash($_POST['_investment_description'])), 500)
        );
    }
}
add_action('save_post_investment-opp', 'istiqrar_save_investment_meta');

/* ════════════════════════════════
   AJAX: Search investment opportunities
   ════════════════════════════════ */
function istiqrar_ajax_investment_search() {
    // Security: verify nonce
    if (!isset($_POST['nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'istiqrar_investment_nonce')) {
        wp_send_json_error(['message' => __('طلب غير صالح', 'istiqrar')], 403);
    }

    // Sanitize inputs
    $sector = sanitize_text_field(wp_unslash($_POST['sector'] ?? ''));
    $budget = sanitize_text_field(wp_unslash($_POST['budget'] ?? ''));

    // Map budget slug => [min, max] in SAR
    $budget_ranges = [
        'under-500k'   => [0,       500000],
        '500k-1m'      => [500000,  1000000],
        '1m-5m'        => [1000000, 5000000],
        '5m-20m'       => [5000000, 20000000],
        'over-20m'     => [20000000, PHP_INT_MAX],
    ];

    // Build query args
    $args = [
        'post_type'      => 'investment-opp',
        'post_status'    => 'publish',
        'posts_per_page' => 12,
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    ];

    // Sector filter
    if ($sector && $sector !== 'all') {
        $args['tax_query'] = [
            [
                'taxonomy' => 'investment-sector',
                'field'    => 'slug',
                'terms'    => $sector,
            ],
        ];
    }

    // Budget filter via meta_query
    if ($budget && isset($budget_ranges[$budget])) {
        [$min, $max] = $budget_ranges[$budget];
        $meta_query_clauses = [
            'relation' => 'AND',
            [
                'key'     => '_investment_price_min',
                'value'   => $max,
                'type'    => 'NUMERIC',
                'compare' => '<=',
            ],
        ];
        if ($max < PHP_INT_MAX) {
            $meta_query_clauses[] = [
                'key'     => '_investment_price_max',
                'value'   => $min,
                'type'    => 'NUMERIC',
                'compare' => '>=',
            ];
        }
        $args['meta_query'] = $meta_query_clauses;
    }

    $query = new WP_Query($args);

    if (!$query->have_posts()) {
        wp_send_json_success(['html' => '', 'count' => 0]);
    }

    $wa_phone = preg_replace('/[^0-9]/', '', get_theme_mod('istiqrar_wa_phone', '966501234567'));

    $results = [];
    while ($query->have_posts()) {
        $query->the_post();
        $id          = get_the_ID();
        $title       = get_the_title();
        $desc        = get_post_meta($id, '_investment_description', true);
        $price       = (int) get_post_meta($id, '_investment_price', true);
        $thumb_id    = get_post_thumbnail_id($id);
        $thumb_url   = $thumb_id ? wp_get_attachment_image_url($thumb_id, 'istiqrar-card') : '';
        $thumb_srcset = $thumb_id ? wp_get_attachment_image_srcset($thumb_id, 'istiqrar-card') : '';

        // Format price
        $price_formatted = $price ? number_format($price, 0, '.', ',') . ' ر.س' : '';

        // Sector terms
        $terms       = get_the_terms($id, 'investment-sector');
        $sector_name = ($terms && !is_wp_error($terms)) ? $terms[0]->name : '';

        // WhatsApp message
        $wa_msg = sprintf(
            'مرحباً، أريد الاستفسار عن الفرصة الاستثمارية: %s',
            $title
        );
        $wa_url = 'https://wa.me/' . $wa_phone . '?text=' . rawurlencode($wa_msg);

        $results[] = [
            'id'         => $id,
            'title'      => esc_html($title),
            'desc'       => esc_html($desc),
            'price'      => esc_html($price_formatted),
            'sector'     => esc_html($sector_name),
            'thumb'      => esc_url($thumb_url),
            'thumbSrcset'=> $thumb_srcset ? esc_attr($thumb_srcset) : '',
            'waUrl'      => esc_url($wa_url),
        ];
    }
    wp_reset_postdata();

    wp_send_json_success(['results' => $results, 'count' => count($results)]);
}
add_action('wp_ajax_istiqrar_investment_search', 'istiqrar_ajax_investment_search');
add_action('wp_ajax_nopriv_istiqrar_investment_search', 'istiqrar_ajax_investment_search');

/* ════════════════════════════════
   ENQUEUE: Investment JS (only on template)
   ════════════════════════════════ */
function istiqrar_investment_scripts() {
    if (!is_page_template('templates/page/investment.php')) {
        return;
    }

    $script_path = ISTIQRAR_DIR . '/assets/js/investment.js';
    wp_enqueue_script(
        'istiqrar-investment',
        ISTIQRAR_URI . '/assets/js/investment.js',
        ['istiqrar-main'],
        file_exists($script_path) ? filemtime($script_path) : ISTIQRAR_VER,
        true
    );
    wp_script_add_data('istiqrar-investment', 'strategy', 'defer');

    // Get all sectors for the select
    $sectors = get_terms([
        'taxonomy'   => 'investment-sector',
        'hide_empty' => false,
        'orderby'    => 'name',
        'order'      => 'ASC',
    ]);

    $sectors_data = [];
    if (!is_wp_error($sectors)) {
        foreach ($sectors as $term) {
            $sectors_data[] = [
                'slug'  => $term->slug,
                'name'  => $term->name,
                'count' => (int) $term->count,
            ];
        }
    }

    wp_localize_script('istiqrar-investment', 'istiqrarInvestment', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('istiqrar_investment_nonce'),
        'sectors' => $sectors_data,
        'waPhone' => preg_replace('/[^0-9]/', '', get_theme_mod('istiqrar_wa_phone', '966501234567')),
        'i18n'    => [
            'all_sectors'  => __('جميع القطاعات', 'istiqrar'),
            'select_sector'=> __('اختر القطاع', 'istiqrar'),
            'select_budget'=> __('اختر الميزانية', 'istiqrar'),
            'loading'      => __('جاري البحث...', 'istiqrar'),
            'no_results'   => __('لم نجد فرصاً تناسب معاييرك، جرب تعديل الفلاتر.', 'istiqrar'),
            'results_found'=> __('فرصة استثمارية', 'istiqrar'),
            'contact_wa'   => __('تواصل معنا عبر واتساب', 'istiqrar'),
            'error'        => __('حدث خطأ، يرجى المحاولة مجدداً.', 'istiqrar'),
        ],
    ]);
}
add_action('wp_enqueue_scripts', 'istiqrar_investment_scripts');

