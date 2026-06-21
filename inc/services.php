<?php
/**
 * Service post type helpers, fields and admin UI.
 *
 * @package istiqrar
 */
if (!defined('ABSPATH')) exit;

function istiqrar_service_allowed_svg_html() {
    return [
        'svg' => [
            'class' => true, 'xmlns' => true, 'viewbox' => true, 'viewBox' => true,
            'fill' => true, 'stroke' => true, 'stroke-width' => true,
            'stroke-linecap' => true, 'stroke-linejoin' => true,
            'aria-hidden' => true, 'role' => true, 'focusable' => true,
        ],
        'path' => [
            'd' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true,
            'stroke-linecap' => true, 'stroke-linejoin' => true,
        ],
        'circle' => ['cx' => true, 'cy' => true, 'r' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true],
        'rect' => ['x' => true, 'y' => true, 'width' => true, 'height' => true, 'rx' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true],
        'line' => ['x1' => true, 'y1' => true, 'x2' => true, 'y2' => true, 'stroke' => true, 'stroke-width' => true],
        'polyline' => ['points' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true, 'stroke-linecap' => true, 'stroke-linejoin' => true],
        'polygon' => ['points' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true],
        'g' => ['fill' => true, 'stroke' => true, 'transform' => true],
        'title' => [],
    ];
}

function istiqrar_sanitize_service_svg($svg) {
    $svg = trim((string) $svg);
    if (!$svg || stripos($svg, '<svg') === false) {
        return '';
    }
    return wp_kses($svg, istiqrar_service_allowed_svg_html());
}

function istiqrar_service_default_svg($type = 'chart') {
    $icons = [
        'chart' => '<svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 54h46M14 49V28h9v21M28 49V17h9v32M42 49V9h9v40"/><path d="m14 22 13-9 11 5 13-10"/></svg>',
        'idea' => '<svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 43h20M24 49h16M28 55h8"/><path d="M19 30a13 13 0 1 1 26 0c0 7-5 9-7 13H26c-2-4-7-6-7-13Z"/><path d="M32 3v5M10 12l4 4M54 12l-4 4M5 31h6M53 31h6"/></svg>',
        'document' => '<svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 7h27l11 11v39H13z"/><path d="M40 7v13h11M21 29h22M21 38h15"/><circle cx="42" cy="43" r="8"/><path d="m48 49 6 6"/></svg>',
        'money' => '<svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22h40v30H12zM18 16h28M23 10h18"/><circle cx="32" cy="37" r="8"/><path d="M32 31v12M28 34c1-2 7-2 8 0 1 3-8 3-8 6 1 2 7 2 8 0"/></svg>',
        'presentation' => '<svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 11h44v34H10zM6 7h52M32 45v12M24 57h16"/><path d="M18 36V25M27 36V18M36 36V29M45 36V21"/></svg>',
        'analysis' => '<svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 52h46M14 45l10-12 9 7 16-22"/><path d="M41 18h8v8"/><circle cx="19" cy="17" r="8"/><path d="m25 23 7 7"/></svg>',
    ];
    return $icons[$type] ?? $icons['chart'];
}

function istiqrar_service_default_components() {
    return [
        ['title' => 'ملخص تنفيذي', 'description' => 'تقديم عرض موجز للفكرة الاستثمارية يشمل المهمة والرؤية والأهداف الرئيسية للمشروع، لتقديم صورة مختصرة وسريعة وشاملة للمستثمرين.', 'icon' => istiqrar_service_default_svg('chart')],
        ['title' => 'مشكلة وحل', 'description' => 'توضيح المشكلة الرئيسية التي يعالجها المشروع، مع تقديم الحلول المقترحة بوضوح لإبراز القيمة الحقيقية المضافة للمستفيدين.', 'icon' => istiqrar_service_default_svg('idea')],
        ['title' => 'نموذج العمل', 'description' => 'شرح تفصيلي لآلية تحقيق الإيرادات والعملاء المستهدفين والقيمة المقدمة واستراتيجية المشروع لضمان الربحية والاستدامة الاقتصادية.', 'icon' => istiqrar_service_default_svg('document')],
        ['title' => 'السوق والمنافسة', 'description' => 'تحليل شامل للسوق وحجم الطلب والمنافسين واحتياجات العملاء المستهدفين والفرص المحتملة للتميز والنمو داخل القطاع.', 'icon' => istiqrar_service_default_svg('analysis')],
        ['title' => 'الخطط المالية', 'description' => 'عرض البيانات المالية الأساسية والإيرادات المتوقعة والنفقات والتكاليف والأرباح المحتملة لإظهار الاستدامة والجدوى الاقتصادية.', 'icon' => istiqrar_service_default_svg('money')],
        ['title' => 'الفريق والخطة التنفيذية', 'description' => 'تقديم أعضاء الفريق المؤسس وخبراتهم، مع الخطة الزمنية الدقيقة للمراحل الأساسية لضمان تنفيذ المشروع بدقة وكفاءة عالية.', 'icon' => istiqrar_service_default_svg('presentation')],
    ];
}

function istiqrar_service_default_steps() {
    return [
        ['title' => 'استلام متطلبات المشروع', 'description' => 'نجمع بيانات المشروع وأهدافه والمتطلبات الأساسية ونراجع نطاق العمل مع العميل.'],
        ['title' => 'تحليل الفكرة والسوق', 'description' => "• تحليل الفكرة الاستثمارية.\n• دراسة السوق المستهدف وحجم الطلب.\n• تحديد المنافسين وتحليل استراتيجياتهم.\n• تحديد نقاط القوة والفرص للتميز."],
        ['title' => 'بناء هيكل العمل', 'description' => 'نرتب محاور الخدمة ومخرجاتها ونحدد تسلسل العمل المناسب للمشروع.'],
        ['title' => 'صياغة المحتوى', 'description' => 'نعد المحتوى المتخصص بصياغة واضحة ومقنعة ومتوافقة مع أهداف المشروع.'],
        ['title' => 'إعداد البيانات المالية', 'description' => 'نراجع البيانات المالية ونجهز التقديرات والمؤشرات المطلوبة عند الحاجة.'],
        ['title' => 'التصميم البصري', 'description' => 'نقدم المخرجات في قالب بصري احترافي ومتناسق مع هوية المشروع.'],
        ['title' => 'المراجعة والتدقيق', 'description' => 'نراجع المحتوى والبيانات والتصميم للتأكد من الدقة والجودة قبل التسليم.'],
        ['title' => 'التسليم النهائي والمتابعة', 'description' => 'نسلم الملفات النهائية ونقدم الدعم اللازم للإجابة عن الملاحظات والاستفسارات.'],
    ];
}

function istiqrar_service_meta_boxes() {
    add_meta_box('istiqrar_service_card', __('بيانات بطاقة الخدمة', 'istiqrar'), 'istiqrar_service_card_meta_cb', 'service', 'normal', 'high');
    add_meta_box('istiqrar_service_components', __('مكونات الخدمة', 'istiqrar'), 'istiqrar_service_components_meta_cb', 'service', 'normal', 'high');
}
add_action('add_meta_boxes_service', 'istiqrar_service_meta_boxes');

function istiqrar_service_card_meta_cb($post) {
    wp_nonce_field('istiqrar_service_meta_nonce', 'service_meta_nonce');
    $short = get_post_meta($post->ID, '_service_short_description', true);
    $icon = get_post_meta($post->ID, '_service_icon_svg', true) ?: istiqrar_service_default_svg('chart');
    ?>
    <div class="service-admin-grid">
        <label class="service-admin-field">
            <span><?php esc_html_e('الوصف المختصر في صفحة خدماتنا', 'istiqrar'); ?></span>
            <textarea name="_service_short_description" rows="5" maxlength="500"><?php echo esc_textarea($short); ?></textarea>
        </label>
        <label class="service-admin-field">
            <span><?php esc_html_e('أيقونة الخدمة SVG', 'istiqrar'); ?></span>
            <textarea name="_service_icon_svg" rows="8" dir="ltr"><?php echo esc_textarea($icon); ?></textarea>
            <small><?php esc_html_e('الصق كود SVG فقط. يتم تنظيفه أمنيًا قبل الحفظ والعرض.', 'istiqrar'); ?></small>
        </label>
    </div>
    <p class="service-admin-note"><?php esc_html_e('اكتب وصف صفحة التفاصيل الكامل في المحرر الكلاسيكي الموجود أعلى هذه الحقول.', 'istiqrar'); ?></p>
    <?php
}

/**
 * إضافة صفحة إعدادات مراحل الخدمة تحت قائمة الخدمات
 */
function istiqrar_service_admin_menu() {
    add_submenu_page(
        'edit.php?post_type=service',
        __('مراحل سير الخدمة', 'istiqrar'),
        __('مراحل سير الخدمة', 'istiqrar'),
        'manage_options',
        'service-steps',
        'istiqrar_service_steps_settings_page'
    );
}
add_action('admin_menu', 'istiqrar_service_admin_menu');

/**
 * عرض صفحة التحكم في مراحل سير الخدمة
 */
function istiqrar_service_steps_settings_page() {
    if (isset($_POST['istiqrar_save_global_steps'])) {
        check_admin_referer('istiqrar_global_steps_nonce', 'global_steps_nonce');
        $steps = istiqrar_sanitize_service_repeater(wp_unslash($_POST['_service_steps'] ?? []));
        update_option('istiqrar_global_service_steps', $steps);
        echo '<div class="updated"><p>' . esc_html__('تم حفظ مراحل سير الخدمة بنجاح.', 'istiqrar') . '</p></div>';
    }

    $steps = get_option('istiqrar_global_service_steps', istiqrar_service_default_steps());
    ?>
    <div class="wrap istiqrar-admin-page">
        <h1 class="wp-heading-inline"><?php echo esc_html__('مراحل سير الخدمة في استقرار', 'istiqrar'); ?></h1>
        <hr class="wp-header-end">

        <form method="post" action="">
            <?php wp_nonce_field('istiqrar_global_steps_nonce', 'global_steps_nonce'); ?>
            
            <div id="poststuff">
                <div id="post-body" class="metabox-holder columns-1">
                    <div id="postbox-container-1" class="postbox-container">
                        <div class="postbox">
                            <div class="postbox-header"><h2 class="hndle"><span><?php esc_html_e('ترتيب ومحتوى مراحل العمل', 'istiqrar'); ?></span></h2></div>
                            <div class="inside">
                                <div class="service-repeater" data-service-repeater data-type="steps">
                                    <div class="service-repeater-list" data-repeater-list>
                                        <?php foreach ($steps as $index => $item) istiqrar_service_repeater_row('steps', $index, $item); ?>
                                    </div>
                                    <button class="service-add-row" type="button" data-add-row>+ <?php echo esc_html__('إضافة مرحلة جديدة', 'istiqrar'); ?></button>
                                    
                                    <template data-row-template>
                                        <?php istiqrar_service_repeater_row('steps', '__INDEX__', ['title' => '', 'description' => '']); ?>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="submit-wrapper" style="margin-top: 20px;">
                    <input type="submit" name="istiqrar_save_global_steps" class="button button-primary button-large" value="<?php esc_attr_e('حفظ كافة التغييرات', 'istiqrar'); ?>">
                </div>
            </div>
        </form>
    </div>
    <?php
}

function istiqrar_service_repeater_row($type, $index, $item) {
    $is_component = 'components' === $type;
    ?>
    <div class="service-repeater-row" draggable="false" data-repeater-row>
        <div class="service-row-controls">
            <button class="service-drag-handle" type="button" data-drag-handle aria-label="<?php esc_attr_e('اسحب لتغيير الترتيب', 'istiqrar'); ?>">⋮⋮</button>
            <button class="service-move-btn up" type="button" title="<?php esc_attr_e('تحريك لأعلى', 'istiqrar'); ?>">▲</button>
            <button class="service-move-btn down" type="button" title="<?php esc_attr_e('تحريك لأسفل', 'istiqrar'); ?>">▼</button>
        </div>
        <div class="service-repeater-fields">
            <label class="service-admin-field">
                <span><?php echo $is_component ? esc_html__('اسم المكون', 'istiqrar') : esc_html__('اسم المرحلة', 'istiqrar'); ?></span>
                <input type="text" name="_service_<?php echo esc_attr($type); ?>[<?php echo esc_attr($index); ?>][title]" value="<?php echo esc_attr($item['title'] ?? ''); ?>" maxlength="180">
            </label>
            <label class="service-admin-field">
                <span><?php esc_html_e('الوصف', 'istiqrar'); ?></span>
                <textarea name="_service_<?php echo esc_attr($type); ?>[<?php echo esc_attr($index); ?>][description]" rows="4" maxlength="1500"><?php echo esc_textarea($item['description'] ?? ''); ?></textarea>
            </label>
            <?php if ($is_component) : ?>
                <label class="service-admin-field service-admin-field-wide">
                    <span><?php esc_html_e('أيقونة SVG', 'istiqrar'); ?></span>
                    <textarea name="_service_components[<?php echo esc_attr($index); ?>][icon]" rows="6" dir="ltr"><?php echo esc_textarea($item['icon'] ?? ''); ?></textarea>
                </label>
            <?php endif; ?>
        </div>
        <button class="service-remove-row" type="button" data-remove-row><?php esc_html_e('حذف', 'istiqrar'); ?></button>
    </div>
    <?php
}

function istiqrar_service_repeater($post, $type, $defaults) {
    $items = get_post_meta($post->ID, '_service_' . $type, true);
    $items = is_array($items) && $items ? $items : $defaults;
    ?>
    <div class="service-repeater" data-service-repeater data-type="<?php echo esc_attr($type); ?>">
        <div class="service-repeater-list" data-repeater-list>
            <?php foreach ($items as $index => $item) istiqrar_service_repeater_row($type, $index, $item); ?>
        </div>
        <button class="service-add-row" type="button" data-add-row>
            + <?php echo 'components' === $type ? esc_html__('إضافة مكون', 'istiqrar') : esc_html__('إضافة مرحلة', 'istiqrar'); ?>
        </button>
        <template data-row-template>
            <?php istiqrar_service_repeater_row($type, '__INDEX__', 'components' === $type ? ['title' => '', 'description' => '', 'icon' => istiqrar_service_default_svg('chart')] : ['title' => '', 'description' => '']); ?>
        </template>
    </div>
    <?php
}

function istiqrar_service_components_meta_cb($post) {
    istiqrar_service_repeater($post, 'components', istiqrar_service_default_components());
}

function istiqrar_service_steps_meta_cb($post) {
    istiqrar_service_repeater($post, 'steps', istiqrar_service_default_steps());
}

function istiqrar_sanitize_service_repeater($items, $with_icon = false) {
    if (!is_array($items)) return [];
    $clean = [];
    foreach (array_slice($items, 0, 30) as $item) {
        if (!is_array($item)) continue;
        $title = istiqrar_limit_text(sanitize_text_field($item['title'] ?? ''), 180);
        $description = istiqrar_limit_text(sanitize_textarea_field($item['description'] ?? ''), 1500);
        if (!$title && !$description) continue;
        $row = ['title' => $title, 'description' => $description];
        if ($with_icon) {
            $row['icon'] = istiqrar_sanitize_service_svg($item['icon'] ?? '');
        }
        $clean[] = $row;
    }
    return $clean;
}

function istiqrar_save_service_meta($post_id) {
    if (!isset($_POST['service_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['service_meta_nonce'])), 'istiqrar_service_meta_nonce')) return;
    if ((defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || wp_is_post_revision($post_id) || !current_user_can('edit_post', $post_id)) return;

    $short = istiqrar_limit_text(sanitize_textarea_field(wp_unslash($_POST['_service_short_description'] ?? '')), 500);
    $icon = istiqrar_sanitize_service_svg(wp_unslash($_POST['_service_icon_svg'] ?? ''));
    $components = istiqrar_sanitize_service_repeater(wp_unslash($_POST['_service_components'] ?? []), true);

    update_post_meta($post_id, '_service_short_description', $short);
    update_post_meta($post_id, '_service_icon_svg', $icon);
    update_post_meta($post_id, '_service_components', $components);
}
add_action('save_post_service', 'istiqrar_save_service_meta');

function istiqrar_service_admin_assets($hook) {
    $screen = get_current_screen();
    
    $is_service_edit = in_array($hook, ['post.php', 'post-new.php'], true) && $screen && 'service' === $screen->post_type;
    $is_steps_page = 'service_page_service-steps' === $hook;

    if (!$is_service_edit && !$is_steps_page) return;

    $css = ISTIQRAR_DIR . '/assets/css/admin-service.css';
    $js = ISTIQRAR_DIR . '/assets/js/admin-service.js';
    wp_enqueue_style('istiqrar-admin-service', ISTIQRAR_URI . '/assets/css/admin-service.css', [], file_exists($css) ? filemtime($css) : ISTIQRAR_VER);
    wp_enqueue_script('istiqrar-admin-service', ISTIQRAR_URI . '/assets/js/admin-service.js', [], file_exists($js) ? filemtime($js) : ISTIQRAR_VER, true);

    // إضافة استايلات التحكم في الترتيب بشكل عام لتشمل الميتا بوكس وصفحة الإعدادات
    wp_add_inline_style('istiqrar-admin-service', "
        .service-row-controls { display: flex; flex-direction: column; gap: 2px; padding: 10px 5px; background: #f6f7f7; border-left: 1px solid #dcdcde; align-items: center; justify-content: center; }
        .service-move-btn { background: #fff; border: 1px solid #c3c4c7; cursor: pointer; border-radius: 3px; font-size: 10px; width: 22px; height: 20px; display: flex; align-items: center; justify-content: center; color: #50575e; padding: 0; line-height: 1; }
        .service-move-btn:hover { background: #f0f0f1; color: #2271b1; border-color: #2271b1; }
        .service-drag-handle { cursor: move; font-size: 18px; color: #a7aaad; margin-bottom: 2px; line-height: 1; background: none; border: none; padding: 0; box-shadow: none; }
        /* تعديل للميتا بوكس ليتناسب مع الجريد الجديد */
        .postbox .service-repeater-row { grid-template-columns: 42px minmax(0, 1fr) auto; padding: 0; overflow: hidden; }
        .postbox .service-repeater-fields { padding: 15px; }
    ");
}
add_action('admin_enqueue_scripts', 'istiqrar_service_admin_assets');

function istiqrar_service_front_assets() {
    if (!is_singular('service')) return;
    $script = ISTIQRAR_DIR . '/assets/js/service.js';
    wp_enqueue_script('istiqrar-service', ISTIQRAR_URI . '/assets/js/service.js', [], file_exists($script) ? filemtime($script) : ISTIQRAR_VER, true);
    wp_script_add_data('istiqrar-service', 'strategy', 'defer');
}
add_action('wp_enqueue_scripts', 'istiqrar_service_front_assets', 20);

function istiqrar_service_short_description($post_id) {
    $short = get_post_meta($post_id, '_service_short_description', true);
    return $short ?: wp_trim_words(wp_strip_all_tags(get_post_field('post_content', $post_id)), 24);
}

function istiqrar_service_icon($post_id, $class = 'h-8 w-8') {
    $svg = get_post_meta($post_id, '_service_icon_svg', true) ?: istiqrar_service_default_svg('chart');
    $svg = preg_replace('/\sclass=(["\']).*?\1/i', '', $svg, 1);
    $svg = preg_replace('/<svg\b/', '<svg class="' . esc_attr($class) . '"', $svg, 1);
    echo wp_kses($svg, istiqrar_service_allowed_svg_html());
}

function istiqrar_service_components($post_id) {
    $items = get_post_meta($post_id, '_service_components', true);
    return is_array($items) && $items ? $items : istiqrar_service_default_components();
}

function istiqrar_service_steps($post_id) {
    $global_steps = get_option('istiqrar_global_service_steps');
    return is_array($global_steps) && !empty($global_steps) ? $global_steps : istiqrar_service_default_steps();
}

function istiqrar_seed_services() {
    if (get_option('istiqrar_services_seed_version') === '2') return;

    $services = [
        ['دراسات الجدوى الاقتصادية', 'نقدم دراسات جدوى شاملة ومفصلة لكل جوانب المشروع السوقية والمالية والفنية.', 'chart'],
        ['مخطط نموذج العمل التجاري', 'نصمم نموذج عمل يوضح آلية تقديم القيمة وتحقيق الإيرادات والأنشطة الأساسية.', 'document'],
        ['خدمة عرض Pitch Deck', 'نعد عرضًا احترافيًا يجذب المستثمرين ويبرز أهم نقاط المشروع بوضوح.', 'idea'],
        ['دراسة المخاطر وتحليل الحساسية', 'نحلل المخاطر ونقيس أثر تغير العوامل الاقتصادية على المشروع.', 'analysis'],
        ['تجهيز وإعداد ملفات التمويل والاستثمار', 'نعد ملفات تمويلية واستثمارية قوية وفق أفضل الممارسات.', 'money'],
        ['خدمات الأبحاث والتقارير', 'نوفر تقارير وتحليلات دقيقة مبنية على مصادر موثوقة.', 'document'],
        ['تشغيل وإدارة الشركات', 'نقدم حلول تشغيل متكاملة لإدارة الشركات الناشئة والقائمة.', 'presentation'],
        ['إعادة هيكلة الشركات المتعثرة', 'نحلل وضع الشركة ونعيد تصميم الهيكل الإداري والمالي.', 'analysis'],
        ['التحليل المالي وتقييم الأداء', 'نحلل البيانات المالية لقياس كفاءة الأداء واكتشاف نقاط القوة والضعف.', 'chart'],
        ['إعداد القوائم المالية والمستندية', 'نعد ميزانيات وتقارير مالية دقيقة وفق المعايير المهنية.', 'money'],
        ['تصميم الهوية البصرية للشركات', 'نبتكر هوية متكاملة تشمل الشعار والألوان وصورة العلامة.', 'presentation'],
        ['كتابة وتصميم الملف التعريفي للشركات', 'نعد ملفًا تعريفيًا احترافيًا يبرز قدرات الشركة وخدماتها.', 'document'],
        ['تصميم وبرمجة المواقع والمتاجر الإلكترونية', 'ننشئ مواقع ومتاجر إلكترونية سريعة وسهلة الاستخدام.', 'chart'],
        ['إعداد الخطط التسويقية', 'نضع خططًا تسويقية مدروسة لتحسين الوصول وتحقيق النمو.', 'idea'],
    ];

    foreach ($services as $index => $service) {
        $existing = get_posts([
            'post_type'      => 'service',
            'post_status'    => 'any',
            'posts_per_page' => 1,
            'title'          => $service[0],
            'fields'         => 'ids',
        ]);
        if ($existing) continue;

        $post_id = wp_insert_post([
            'post_type'    => 'service',
            'post_status'  => 'publish',
            'post_title'   => $service[0],
            'post_content' => $service[1],
            'menu_order'   => $index,
        ], true);
        if (is_wp_error($post_id)) continue;
        update_post_meta($post_id, '_service_short_description', $service[1]);
        update_post_meta($post_id, '_service_icon_svg', istiqrar_service_default_svg($service[2]));
        update_post_meta($post_id, '_service_components', istiqrar_service_default_components());
        update_post_meta($post_id, '_service_steps', istiqrar_service_default_steps());
    }

    update_option('istiqrar_services_seed_version', '2');
    flush_rewrite_rules(false);
}
add_action('admin_init', 'istiqrar_seed_services');
