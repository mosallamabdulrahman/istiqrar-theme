<?php
/**
 * Istiqrar Consulting Theme — functions.php
 * @package istiqrar
 */
if (!defined('ABSPATH')) exit;

define('ISTIQRAR_VER', '2.0.0');
define('ISTIQRAR_DIR', get_template_directory());
define('ISTIQRAR_URI', get_template_directory_uri());
define('ISTIQRAR_INC', ISTIQRAR_DIR . '/inc/');

/* ════════════════════════════════
   THEME SETUP
   ════════════════════════════════ */
function istiqrar_setup() {
    load_theme_textdomain('istiqrar', ISTIQRAR_DIR . '/languages');
    add_theme_support('automatic-feed-links');
    add_theme_support('title-tag');
    
    // Dynamic Block Registration
    $blocks_dir = ISTIQRAR_DIR . '/blocks';
    if (is_dir($blocks_dir)) {
        $blocks = glob($blocks_dir . '/*/block.json');
        foreach ($blocks as $block) {
            register_block_type($block);
        }
    }

    // Custom Block Category
    add_filter('block_categories_all', function($categories) {
        return array_merge($categories, [[
            'slug'  => 'istiqrar-theme-blocks',
            'title' => 'Istiqrar Theme Blocks',
            'icon'  => 'admin-appearance',
        ]]);
    });

    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
    add_theme_support('wp-block-styles');
    add_theme_support('align-wide');
    add_theme_support('html5', ['search-form','comment-form','comment-list','gallery','caption','style','script']);
    add_theme_support('custom-logo', ['height'=>80,'width'=>200,'flex-height'=>true,'flex-width'=>true]);
    add_image_size('istiqrar-card',    640, 420, true);
    add_image_size('istiqrar-thumb',   420, 280, true);
    add_image_size('istiqrar-hero',   1920, 800, true);
    add_image_size('istiqrar-square',  300, 300, true);
    register_nav_menus([
        'primary-ar'      => __('القائمة الرئيسية – عربي', 'istiqrar'),
        'footer-col1'      => __('تذييل – روابط سريعة',       'istiqrar'),
        'footer-important' => __('تذييل – روابط هامة',         'istiqrar'),
        'footer-about'     => __('تذييل – عن استقرار',         'istiqrar'),
    ]);
}
add_action('after_setup_theme', 'istiqrar_setup');

function istiqrar_content_width() { $GLOBALS['content_width'] = 1200; }
add_action('after_setup_theme', 'istiqrar_content_width', 0);

/* ════════════════════════════════
   ENQUEUE ASSETS
   ════════════════════════════════ */
function istiqrar_scripts() {
    $aos_style = ISTIQRAR_DIR . '/assets/vendor/aos/aos.css';
    $aos_script = ISTIQRAR_DIR . '/assets/vendor/aos/aos.js';
    wp_enqueue_style(
        'istiqrar-aos',
        ISTIQRAR_URI . '/assets/vendor/aos/aos.css',
        [],
        file_exists($aos_style) ? filemtime($aos_style) : '2.3.4'
    );
    $main_style = ISTIQRAR_DIR . '/assets/css/istiqrar-tailwind.css';
    wp_enqueue_style(
        'istiqrar-tailwind',
        ISTIQRAR_URI . '/assets/css/istiqrar-tailwind.css',
        ['istiqrar-aos'],
        file_exists($main_style) ? filemtime($main_style) : ISTIQRAR_VER
    );
    wp_enqueue_script(
        'istiqrar-aos',
        ISTIQRAR_URI . '/assets/vendor/aos/aos.js',
        [],
        file_exists($aos_script) ? filemtime($aos_script) : '2.3.4',
        true
    );
    $main_script = ISTIQRAR_DIR . '/assets/js/main.js';
    wp_enqueue_script('istiqrar-main', ISTIQRAR_URI.'/assets/js/main.js', ['istiqrar-aos'], filemtime($main_script), true);
    wp_script_add_data('istiqrar-aos', 'strategy', 'defer');
    wp_script_add_data('istiqrar-main', 'strategy', 'defer');
    if (is_page_template('templates/page/faq.php')) {
        $faq_script = ISTIQRAR_DIR . '/assets/js/faq.js';
        wp_enqueue_script('istiqrar-faq', ISTIQRAR_URI.'/assets/js/faq.js', [], file_exists($faq_script) ? filemtime($faq_script) : ISTIQRAR_VER, true);
        wp_script_add_data('istiqrar-faq', 'strategy', 'defer');
    }
    if (
        is_post_type_archive('feasibility-study')
        || is_tax('feasibility-category')
        || is_singular('feasibility-study')
        || is_singular('post')
        || is_page_template('templates/page/feasibility.php')
    ) {
        $feasibility_script = ISTIQRAR_DIR . '/assets/js/feasibility.js';
        wp_enqueue_script(
            'istiqrar-feasibility',
            ISTIQRAR_URI . '/assets/js/feasibility.js',
            [],
            file_exists($feasibility_script) ? filemtime($feasibility_script) : ISTIQRAR_VER,
            true
        );
        wp_script_add_data('istiqrar-feasibility', 'strategy', 'defer');
        wp_localize_script('istiqrar-feasibility', 'istiqrarFeasibility', [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('istiqrar_feasibility_nonce'),
            'i18n'    => [
                'more'    => __('المزيد', 'istiqrar'),
                'loading' => __('جاري التحميل...', 'istiqrar'),
                'error'   => __('تعذر تحميل المزيد، حاول مرة أخرى', 'istiqrar'),
            ],
        ]);
    }
    wp_localize_script('istiqrar-main', 'istiqrar', [
        'ajaxUrl'  => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('istiqrar_nonce'),
        'lang'     => istiqrar_lang(),
        'isRTL'    => true,
        'waPhone'  => get_theme_mod('istiqrar_wa_phone', '966501234567'),
        'i18n'     => [
            'sending' => __('جاري الإرسال...','istiqrar'),
            'success' => __('تم الإرسال بنجاح!','istiqrar'),
            'error'   => __('حدث خطأ، حاول مجدداً','istiqrar'),
            'required'=> __('هذا الحقل مطلوب','istiqrar'),
        ],
    ]);
    if (is_singular() && comments_open()) wp_enqueue_script('comment-reply');
}
add_action('wp_enqueue_scripts', 'istiqrar_scripts');

/* ════════════════════════════════
   LANGUAGE DETECTION
   ════════════════════════════════ */
function istiqrar_lang() {
    return 'ar';
}

function istiqrar_limit_text($text, $length) {
    $text = (string) $text;
    $length = absint($length);

    if (!$length) {
        return '';
    }

    return function_exists('mb_substr') ? mb_substr($text, 0, $length) : substr($text, 0, $length);
}

function istiqrar_body_classes($classes) {
    $classes[] = 'lang-ar';
    $classes[] = 'rtl';
    return $classes;
}
add_filter('body_class', 'istiqrar_body_classes');

function istiqrar_html_attrs() {
    echo ' lang="ar" dir="rtl"';
}

/* ════════════════════════════════
   CUSTOM POST TYPES
   ════════════════════════════════ */
function istiqrar_register_cpts() {
    register_post_type('feasibility-study', [
        'labels' => [
            'name'               => __('دراسات الجدوى', 'istiqrar'),
            'singular_name'      => __('دراسة جدوى', 'istiqrar'),
            'menu_name'          => __('دراسات الجدوى', 'istiqrar'),
            'add_new'            => __('إضافة دراسة', 'istiqrar'),
            'add_new_item'       => __('إضافة دراسة جدوى جديدة', 'istiqrar'),
            'edit_item'          => __('تعديل دراسة الجدوى', 'istiqrar'),
            'new_item'           => __('دراسة جدوى جديدة', 'istiqrar'),
            'view_item'          => __('عرض دراسة الجدوى', 'istiqrar'),
            'search_items'       => __('البحث في دراسات الجدوى', 'istiqrar'),
            'not_found'          => __('لا توجد دراسات جدوى', 'istiqrar'),
            'not_found_in_trash' => __('لا توجد دراسات في سلة المهملات', 'istiqrar'),
            'all_items'          => __('كل دراسات الجدوى', 'istiqrar'),
        ],
        'public'             => true,
        'has_archive'        => 'feasibility-studies',
        'rewrite'            => ['slug' => 'feasibility-studies', 'with_front' => false],
        'menu_icon'          => 'dashicons-chart-area',
        'supports'           => ['title', 'editor', 'thumbnail', 'excerpt', 'revisions', 'page-attributes'],
        'show_in_rest'       => true,
        'menu_position'      => 5,
        'publicly_queryable' => true,
    ]);

    register_post_type('service', [
        'labels' => [
            'name'               => __('الخدمات', 'istiqrar'),
            'singular_name'      => __('خدمة', 'istiqrar'),
            'menu_name'          => __('الخدمات', 'istiqrar'),
            'add_new'            => __('إضافة خدمة', 'istiqrar'),
            'add_new_item'       => __('إضافة خدمة جديدة', 'istiqrar'),
            'edit_item'          => __('تعديل الخدمة', 'istiqrar'),
            'new_item'           => __('خدمة جديدة', 'istiqrar'),
            'view_item'          => __('عرض الخدمة', 'istiqrar'),
            'search_items'       => __('البحث في الخدمات', 'istiqrar'),
            'not_found'          => __('لا توجد خدمات', 'istiqrar'),
            'not_found_in_trash' => __('لا توجد خدمات في سلة المهملات', 'istiqrar'),
            'all_items'          => __('كل الخدمات', 'istiqrar'),
        ],
        'public'             => true,
        'has_archive'        => false,
        'rewrite'            => ['slug' => 'service', 'with_front' => false],
        'menu_icon'          => 'dashicons-awards',
        'supports'           => ['title', 'editor', 'revisions', 'page-attributes'],
        'show_in_rest'       => false,
        'menu_position'      => 6,
        'publicly_queryable' => true,
    ]);

}
add_action('init', 'istiqrar_register_cpts');

function istiqrar_service_classic_editor($use_block_editor, $post_type) {
    return 'service' === $post_type ? false : $use_block_editor;
}
add_filter('use_block_editor_for_post_type', 'istiqrar_service_classic_editor', 10, 2);

function istiqrar_service_title_placeholder($placeholder, $post) {
    return $post instanceof WP_Post && 'service' === $post->post_type
        ? __('اسم الخدمة', 'istiqrar')
        : $placeholder;
}
add_filter('enter_title_here', 'istiqrar_service_title_placeholder', 10, 2);

/* ════════════════════════════════
   TAXONOMIES
   ════════════════════════════════ */
function istiqrar_register_taxonomies() {
    register_taxonomy('feasibility-category', ['feasibility-study'], [
        'labels' => [
            'name'              => __('تصنيفات دراسات الجدوى', 'istiqrar'),
            'singular_name'     => __('تصنيف دراسة', 'istiqrar'),
            'search_items'      => __('البحث في التصنيفات', 'istiqrar'),
            'all_items'         => __('كل التصنيفات', 'istiqrar'),
            'parent_item'       => __('التصنيف الأب', 'istiqrar'),
            'parent_item_colon' => __('التصنيف الأب:', 'istiqrar'),
            'edit_item'         => __('تعديل التصنيف', 'istiqrar'),
            'update_item'       => __('تحديث التصنيف', 'istiqrar'),
            'add_new_item'      => __('إضافة تصنيف جديد', 'istiqrar'),
            'new_item_name'     => __('اسم التصنيف الجديد', 'istiqrar'),
            'menu_name'         => __('تصنيفات الدراسات', 'istiqrar'),
        ],
        'hierarchical'      => true,
        'public'            => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => ['slug' => 'feasibility-category', 'with_front' => false],
    ]);

}
add_action('init', 'istiqrar_register_taxonomies');

/* ════════════════════════════════
   WIDGET AREAS
   ════════════════════════════════ */
function istiqrar_widgets_init() {
    $sidebars = [
        ['sidebar-blog',    __('شريط المدونة','istiqrar')],
        ['sidebar-feasibility', __('شريط دراسات الجدوى','istiqrar')],
        ['footer-1',        __('تذييل 1','istiqrar')],
        ['footer-2',        __('تذييل 2','istiqrar')],
        ['footer-3',        __('تذييل 3','istiqrar')],
        ['footer-4',        __('تذييل 4','istiqrar')],
    ];
    foreach ($sidebars as $s) {
        $is_feasibility = 'sidebar-feasibility' === $s[0];
        register_sidebar([
            'id'            => $s[0],
            'name'          => $s[1],
            'before_widget' => $is_feasibility ? '<section id="%1$s" class="feasibility-widget %2$s">' : '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => $is_feasibility ? '</section>' : '</div>',
            'before_title'  => $is_feasibility ? '<h2 class="feasibility-widget-heading">' : '<h4 class="widget-title">',
            'after_title'   => $is_feasibility ? '</h2>' : '</h4>',
        ]);
    }
}
add_action('widgets_init', 'istiqrar_widgets_init');

/* ════════════════════════════════
   SCHEMA MARKUP
   ════════════════════════════════ */
function istiqrar_schema() {
    if (!is_front_page() && !is_singular()) return;
    $schema = [
        '@context'    => 'https://schema.org',
        '@type'       => 'ProfessionalService',
        'name'        => 'استقرار للاستشارات',
        'alternateName'=> 'Istiqrar Consulting',
        'url'         => home_url(),
        'description' => __('شركة استشارات أعمال متخصصة في دراسات الجدوى والاستشارات الاقتصادية','istiqrar'),
        'telephone'   => get_theme_mod('istiqrar_phone','+966501234567'),
        'email'       => get_theme_mod('istiqrar_email','info@istiqrar.sa'),
        'address'     => ['@type'=>'PostalAddress','addressLocality'=>'جيزان','addressCountry'=>'SA'],
        'areaServed'  => ['SA','AE','EG','KW','QA','BH','OM'],
        'serviceType' => ['دراسات الجدوى','استشارات مالية','تخطيط استراتيجي','أبحاث السوق'],
    ];
    echo '<script type="application/ld+json">'.wp_json_encode($schema, JSON_UNESCAPED_UNICODE).'</script>'."\n";
}
add_action('wp_head', 'istiqrar_schema');

/* ════════════════════════════════
   SEO META FALLBACK
   ════════════════════════════════ */
function istiqrar_has_seo_plugin() {
    return defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || class_exists('WPSEO_Frontend') || class_exists('RankMath');
}

function istiqrar_seo_meta() {
    if (istiqrar_has_seo_plugin()) return;

    $title = wp_get_document_title();
    $desc = '';
    $url = home_url(add_query_arg([], $GLOBALS['wp']->request ?? ''));
    $type = 'website';

    if (is_singular()) {
        $desc = wp_trim_words(get_the_excerpt(), 25);
        $title = get_the_title();
        $url = get_permalink();
        $type = 'article';
    } elseif (is_post_type_archive('feasibility-study') || is_tax('feasibility-category')) {
        $desc = is_tax() ? term_description() : __('دراسات جدوى احترافية لمختلف القطاعات تساعدك على اتخاذ قرارات استثمارية مدروسة.', 'istiqrar');
        $desc = wp_trim_words(wp_strip_all_tags($desc), 25);
    } elseif (is_archive()) {
        $desc = wp_trim_words(wp_strip_all_tags(get_the_archive_description()), 25);
    } elseif (is_search()) {
        $desc = sprintf(__('نتائج البحث في موقع استقرار عن %s', 'istiqrar'), get_search_query());
    } else {
        $desc = get_bloginfo('description') ?: __('استقرار للاستشارات الاقتصادية ودراسات الجدوى والتحليل المالي ودعم رواد الأعمال.', 'istiqrar');
    }

    if (!$desc) {
        $desc = __('استقرار للاستشارات الاقتصادية ودراسات الجدوى والتحليل المالي ودعم رواد الأعمال.', 'istiqrar');
    }

    echo '<meta name="description" content="' . esc_attr($desc) . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($desc) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
    echo '<meta property="og:type" content="' . esc_attr($type) . '">' . "\n";
    echo '<meta property="og:site_name" content="' . esc_attr(get_bloginfo('name')) . '">' . "\n";
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    if (is_singular() && has_post_thumbnail()) {
        echo '<meta property="og:image" content="' . esc_url(get_the_post_thumbnail_url(null, 'large')) . '">' . "\n";
    }
}
add_action('wp_head', 'istiqrar_seo_meta');

/* ════════════════════════════════
   SECURITY
   ════════════════════════════════ */
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'rsd_link');

/* ════════════════════════════════
   HELPERS
   ════════════════════════════════ */
function istiqrar_wa_url($msg = '') {
    $phone = preg_replace('/[^0-9]/', '', get_theme_mod('istiqrar_wa_phone','966501234567'));
    return 'https://wa.me/'.$phone.($msg ? '?text='.urlencode($msg) : '');
}
function istiqrar_section_header($badge_text, $title_text, $desc_text = '', $args = []) {
    $defaults = [
        'wrapper_class'       => 'mx-auto mb-12 max-w-2xl text-center',
        'badge_type'          => 'dot',
        'badge_class'         => 'w-fit mb-5 mx-auto rounded-[20px] border border-istiqrar-greenPale bg-istiqrar-greenPale px-4 py-1 flex items-center justify-center gap-1',
        'badge_dot_class'     => 'inline-flex h-2 w-2 rounded-full bg-istiqrar-green',
        'badge_text_class'    => 'text-[14px] font-bold leading-none text-istiqrar-green',
        'heading_tag'         => 'h2',
        'heading_class'       => 'mb-6 text-3xl font-bold leading-tight text-istiqrar-green md:text-4xl',
        'show_line'           => true,
        'line_class'          => 'mx-auto mb-4 h-1 w-20 bg-istiqrar-green',
        'description_class'   => 'mx-auto max-w-2xl text-base leading-8 text-slate-700',
    ];
    $args = wp_parse_args($args, $defaults);

    $heading_tag = in_array($args['heading_tag'], ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'], true)
        ? $args['heading_tag']
        : 'h2';

    $html = '<div class="' . esc_attr($args['wrapper_class']) . '">';

    if ($badge_text !== '') {
        if ($args['badge_type'] === 'pill') {
            $html .= '<span class="' . esc_attr($args['badge_class']) . '">' . esc_html($badge_text) . '</span>';
        } else {
            $html .= '<div class="' . esc_attr($args['badge_class']) . '">';
            $html .= '<span class="' . esc_attr($args['badge_dot_class']) . '"></span>';
            $html .= '<span class="' . esc_attr($args['badge_text_class']) . '">' . esc_html($badge_text) . '</span>';
            $html .= '</div>';
        }
    }

    $html .= '<' . $heading_tag . ' class="' . esc_attr($args['heading_class']) . '">';
    $html .= wp_kses_post($title_text);
    $html .= '</' . $heading_tag . '>';

    if ($args['show_line']) {
        $html .= '<div class="' . esc_attr($args['line_class']) . '"></div>';
    }

    if (trim($desc_text) !== '') {
        $html .= '<p class="' . esc_attr($args['description_class']) . '">' . esc_html($desc_text) . '</p>';
    }

    $html .= '</div>';

    return $html;
}
function istiqrar_breadcrumbs() {
    if (function_exists('yoast_breadcrumb')) { yoast_breadcrumb('<nav class="breadcrumb">','</nav>'); return; }
    $sep = '<span class="sep">›</span>';
    echo '<nav class="breadcrumb">';
    echo '<a href="'.home_url().'">'.(__('الرئيسية','istiqrar')).'</a>'.$sep;
    if (is_singular()) echo '<span class="current">'.get_the_title().'</span>';
    elseif (is_tax() || is_category() || is_tag()) echo '<span class="current">'.get_queried_object()->name.'</span>';
    elseif (is_post_type_archive()) echo '<span class="current">'.post_type_archive_title('',false).'</span>';
    echo '</nav>';
}
function istiqrar_svg($name, $class = 'h-5 w-5') {
    $icons = [
        'phone' => '<svg class="'.$class.'" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M351.8 25c7.8-18.8 28.4-28.9 48.1-23.5l5.5 1.5c64.6 17.6 119.8 80.2 103.7 156.4-37.1 175-174.8 312.7-349.8 349.8-76.3 16.2-138.8-39.1-156.4-103.7l-1.5-5.5c-5.4-19.7 4.7-40.3 23.5-48.1l97.3-40.5c16.5-6.9 35.6-2.1 47 11.8l38.6 47.2c70.3-34.9 126.8-93.3 159.3-164.9l-44.1-36.1c-13.9-11.3-18.6-30.4-11.8-47L351.8 25z"/></svg>',
        'phone-call' => '<svg class="'.$class.'" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path fill="currentColor" d="M7.50488 4.34277c0.55229 0 1 0.44772 1 1v6.50493c0 0.5522 -0.44771 1 -1 1h-0.85547c0.00882 0.5768 0.12481 1.1472 0.34571 1.6806 0.22991 0.5552 0.56729 1.0595 0.99218 1.4844 0.42491 0.4249 0.92922 0.7623 1.48438 0.9922 0.24345 0.1008 0.49507 0.178 0.75102 0.2353V16.5c0 -0.5522 0.4478 -0.9998 1 -1h6.5048c0.5523 0 1 0.4477 1 1v3.7119c0 1.0046 -0.399 1.9684 -1.1093 2.6787 -0.7103 0.7101 -1.6734 1.1093 -2.6778 1.1094h-1.8125c-3.48171 0 -6.82121 -1.3837 -9.28317 -3.8457C1.38305 17.6924 0.0000786672 14.3535 0 10.8721V8.13086c0 -1.00464 0.398987 -1.96832 1.10938 -2.67871 0.71038 -0.71039 1.67407 -1.10938 2.67871 -1.10938zm-3.71679 2c-0.47421 0 -0.92934 0.18813 -1.26465 0.52344C2.18812 7.20153 2 7.65665 2 8.13086v2.74124c0.00008 2.9512 1.17293 5.7813 3.25977 7.8681C7.34664 20.8271 10.1767 22 13.1279 22h1.8125c0.4739 -0.0001 0.9285 -0.1884 1.2637 -0.5234 0.3353 -0.3353 0.5234 -0.7905 0.5234 -1.2647V17.5h-4.5048v0.8525c0 0.5521 -0.4471 0.9997 -0.9991 1 -0.8636 0.0002 -1.71962 -0.1695 -2.51755 -0.5 -0.79776 -0.3304 -1.52222 -0.8152 -2.13281 -1.4257 -0.61068 -0.6107 -1.09535 -1.3359 -1.42578 -2.1338 -0.33035 -0.7979 -0.50015 -1.6531 -0.5 -2.5166v-0.9287c0.00006 -0.5523 0.44776 -1 1 -1h0.85742V6.34277zM11 8c1.3261 0 2.5975 0.52716 3.5352 1.46484C15.4728 10.4025 16 11.6739 16 13h-2c0 -0.7956 -0.3163 -1.5585 -0.8789 -2.1211S11.7956 10 11 10zm0 -4c2.3869 0 4.6764 0.94792 6.3643 2.63574C19.0521 8.32357 20 10.6131 20 13h-2c0 -1.8565 -0.7371 -3.63744 -2.0498 -4.9502C14.6374 6.73705 12.8565 6 11 6zm0 -4c3.4478 0 6.7544 1.36964 9.1924 3.80762C22.6304 6.24559 24 9.55219 24 13h-2c0 -2.9174 -1.1588 -5.71542 -3.2217 -7.77832S13.9174 2 11 2z" stroke-width="1"></path></svg>',
        'mail' => '<svg class="'.$class.'" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M48 64c-26.5 0-48 21.5-48 48 0 15.1 7.1 29.3 19.2 38.4l208 156c17.1 12.8 40.5 12.8 57.6 0l208-156c12.1-9.1 19.2-23.3 19.2-38.4 0-26.5-21.5-48-48-48L48 64zM0 196L0 384c0 35.3 28.7 64 64 64l384 0c35.3 0 64-28.7 64-64l0-188-198.4 148.8c-34.1 25.6-81.1 25.6-115.2 0L0 196z"/></svg>',
        'menu' => '<svg class="'.$class.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>',
        'x' => '<svg class="'.$class.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>',
        'facebook' => '<svg class="'.$class.'" viewBox="0 0 24 24" fill="currentColor"><path d="M15.12 8.32H17V5.14A25.9 25.9 0 0 0 14.26 5c-2.72 0-4.58 1.66-4.58 4.69v2.62H6.61v3.56h3.07V24h3.68v-8.13h3.05l.49-3.56h-3.54V10.04c0-1.03.28-1.72 1.76-1.72Z"/></svg>',
        'x-social' => '<svg class="'.$class.'" viewBox="0 0 24 24" fill="currentColor"><path d="M18.9 2h3.06l-6.68 7.63L23.14 20h-6.15l-4.82-6.3L6.66 20H3.6l7.14-8.16L3.2 2h6.31l4.35 5.75L18.9 2Zm-1.07 16.17h1.7L8.59 3.73H6.77l11.06 14.44Z"/></svg>',
        'instagram' => '<svg class="'.$class.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.4" cy="6.6" r="1.1" fill="currentColor" stroke="none"/></svg>',
        'linkedin' => '<svg class="'.$class.'" viewBox="0 0 24 24" fill="currentColor"><path d="M6.94 8.98H3.35V20h3.59V8.98ZM5.15 4a2.08 2.08 0 1 0 0 4.16A2.08 2.08 0 0 0 5.15 4ZM20.65 13.69c0-3.19-1.7-4.67-3.96-4.67a3.42 3.42 0 0 0-3.09 1.7h-.05V8.98h-3.44V20h3.59v-5.45c0-1.44.27-2.83 2.05-2.83 1.76 0 1.79 1.64 1.79 2.92V20h3.59l-.48-6.31Z"/></svg>',
        'arrow' => '<svg class="'.$class.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>',
        'chart' => '<svg class="'.$class.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19V5"/><path d="M4 19h16"/><path d="M8 16v-5"/><path d="M12 16V8"/><path d="M16 16v-9"/></svg>',
        'users' => '<svg class="'.$class.'" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="32" cy="18" r="8"/><circle cx="14" cy="22" r="6"/><circle cx="50" cy="22" r="6"/><path d="M18 50v-7c0-8 6.3-14 14-14s14 6 14 14v7H18Z"/><path d="M4 49v-5c0-6.3 4.7-11 11-11 2.6 0 5 .9 6.8 2.4M60 49v-5c0-6.3-4.7-11-11-11-2.6 0-5 .9-6.8 2.4"/><path d="M10 50h44"/></svg>',
        'globe' => '<svg class="'.$class.'" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="32" cy="32" r="25"/><path d="M7 32h50M32 7c8 7 12 15.3 12 25S40 50 32 57M32 7c-8 7-12 15.3-12 25S24 50 32 57M12 18h40M12 46h40M32 7v50"/></svg>',
        'user-circle' => '<svg class="'.$class.'" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="32" cy="32" r="25"/><circle cx="32" cy="23" r="8"/><path d="M17 49c2.7-8 8-12 15-12s12.3 4 15 12"/></svg>',
        'calendar' => '<svg class="'.$class.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>',
        'doc' => '<svg class="'.$class.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M7 3h7l5 5v13H7z"/><path d="M14 3v6h5"/><path d="M10 13h6M10 17h6"/></svg>',
        'target' => '<svg class="'.$class.'" fill="currentColor" viewBox="0 0 56 56" xmlns="http://www.w3.org/2000/svg" stroke="currentColor" aria-hidden="true"><path d="M 32.7812 52.5508 C 34.4687 52.5508 35.6640 51.0977 36.5312 48.8477 L 51.8829 8.7461 C 52.3048 7.6679 52.5626 6.7070 52.5626 5.9101 C 52.5626 4.3867 51.6016 3.4492 50.0781 3.4492 C 49.2813 3.4492 48.3203 3.6836 47.2423 4.1055 L 6.9296 19.5508 C 4.9609 20.3008 3.4374 21.4961 3.4374 23.2070 C 3.4374 25.3633 5.0780 26.0898 7.3280 26.7695 L 24.2499 31.7383 L 29.1718 48.4492 C 29.8749 50.8164 30.6015 52.5508 32.7812 52.5508 Z M 25.3046 28.1758 L 9.1328 23.2305 C 8.7577 23.1133 8.6406 23.0195 8.6406 22.8555 C 8.6406 22.6914 8.7343 22.5742 9.0859 22.4336 L 40.7733 10.4336 C 42.6484 9.7305 44.4531 8.7930 46.1874 7.9961 C 44.6406 9.2617 42.7187 10.7617 41.4296 12.0508 Z M 33.1562 47.3945 C 32.9687 47.3945 32.8749 47.2305 32.7577 46.8555 L 27.8124 30.6836 L 43.9374 14.5586 C 45.2031 13.2930 46.7733 11.3242 48.0155 9.7305 C 47.2187 11.5117 46.2812 13.3164 45.5546 15.2148 L 33.5546 46.9023 C 33.4140 47.2539 33.3202 47.3945 33.1562 47.3945 Z"></path></svg>',
        'shield' => '<svg class="'.$class.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-5"/></svg>',
        'eye' => '<svg class="'.$class.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>',
        'whatsapp' => '<svg class="'.$class.'" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2a9.86 9.86 0 0 0-8.43 14.98L2.43 22l5.16-1.14A9.9 9.9 0 1 0 12.04 2Zm5.76 14.01c-.24.67-1.4 1.25-1.95 1.33-.5.08-1.12.11-1.8-.11-.42-.13-.95-.31-1.64-.61-2.88-1.24-4.76-4.13-4.9-4.32-.15-.19-1.17-1.55-1.17-2.96 0-1.41.74-2.1 1-2.39.26-.29.57-.36.76-.36h.55c.17.01.42-.06.65.5.24.58.82 2 .89 2.14.07.15.12.32.02.51-.1.2-.15.32-.29.49-.15.17-.31.38-.44.51-.15.14-.3.3-.13.59.17.29.74 1.22 1.59 1.97 1.09.97 2.01 1.28 2.3 1.43.29.14.46.12.63-.08.17-.19.72-.84.91-1.13.19-.29.39-.24.65-.14.27.1 1.7.8 1.99.94.29.15.48.22.55.34.07.12.07.68-.17 1.35Z"/></svg>',
    ];
    echo $icons[$name] ?? '';
}

function istiqrar_logo($class = 'w-auto h-12', $logo_num = '01') {
    $logo_name = 'itsiqrar-logo-' . $logo_num . '.png';
    echo '<img src="'.get_template_directory_uri().'/assets/images/'.esc_attr($logo_name).'" alt="istiqrar" class="'.esc_attr($class).' max-w-full">';
}

/* ════════════════════════════════
   FLUSH REWRITE ON SWITCH
   ════════════════════════════════ */
function istiqrar_activate() {
    istiqrar_register_cpts();
    istiqrar_register_taxonomies();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'istiqrar_activate');

function istiqrar_maybe_flush_feasibility_rewrites() {
    $rewrite_version = '3';
    if (get_option('istiqrar_feasibility_rewrite_version') === $rewrite_version) {
        return;
    }

    flush_rewrite_rules(false);
    update_option('istiqrar_feasibility_rewrite_version', $rewrite_version);
}
add_action('init', 'istiqrar_maybe_flush_feasibility_rewrites', 99);

/* ════════════════════════════════
   EXCERPT LENGTH
   ════════════════════════════════ */
add_filter('excerpt_length', fn() => 22);
add_filter('excerpt_more',   fn() => '...');

/* ════════════════════════════════
   SEARCH CPTs
   ════════════════════════════════ */
add_action('pre_get_posts', function($q) {
    if (is_admin() || !$q->is_main_query()) {
        return;
    }

    if ($q->is_search()) {
        $q->set('post_type', ['post','page','feasibility-study','service']);
    }

    if ($q->is_post_type_archive('feasibility-study') || $q->is_tax('feasibility-category')) {
        $q->set('posts_per_page', 14);
        $q->set('orderby', ['menu_order' => 'ASC', 'date' => 'DESC']);
    }
});

/* ════════════════════════════════
   INCLUDE FILES
   ════════════════════════════════ */
foreach (['meta-boxes.php','services.php','feasibility.php','feasibility-widgets.php','faq.php','forms.php','ajax-handlers.php', 'customize.php', 'investment.php'] as $file) {
    $path = ISTIQRAR_INC . $file;
    if (file_exists($path)) require_once $path;
}

/* ════════════════════════════════
   INCLUDE FILES
   ════════════════════════════════ */
   add_filter('theme_page_templates', function($post_templates) {
    $path = get_template_directory() . '/templates/page/*.php';
    $files = glob($path);

    foreach ($files as $file) {
        $content = file_get_contents($file);
        if (preg_match('|Template Name:(.*)|i', $content, $matches)) {
            $name = trim($matches[1]);
            $relative_path = 'templates/page/' . basename($file);
            $post_templates[$relative_path] = $name;
        }
    }
    return $post_templates;
});

add_filter('template_include', function($template) {
    $template_name = get_page_template_slug();
    if ($template_name && strpos($template_name, 'templates/page/') === 0) {
        $file_path = get_template_directory() . '/' . $template_name;
        if (file_exists($file_path)) {
            return $file_path;
        }
    }
    return $template;
});