<?php
/**
 * Feasibility sidebar widgets.
 *
 * @package istiqrar
 */
if (!defined('ABSPATH')) exit;

class Istiqrar_Feasibility_Categories_Widget extends WP_Widget {
    public function __construct() {
        parent::__construct(
            'istiqrar_feasibility_categories',
            __('استقرار: تصنيفات دراسات الجدوى', 'istiqrar'),
            ['description' => __('يعرض تصنيفات دراسات الجدوى تلقائياً.', 'istiqrar')]
        );
    }

    public function widget($args, $instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('دراسات الجدوى', 'istiqrar');
        echo $args['before_widget'];
        istiqrar_feasibility_categories_widget_content($title);
        echo $args['after_widget'];
    }

    public function form($instance) {
        $title = $instance['title'] ?? __('دراسات الجدوى', 'istiqrar');
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('العنوان:', 'istiqrar'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>">
        </p>
        <?php
    }

    public function update($new_instance, $old_instance) {
        return ['title' => sanitize_text_field($new_instance['title'] ?? '')];
    }
}

class Istiqrar_Feasibility_Contact_Widget extends WP_Widget {
    public function __construct() {
        parent::__construct(
            'istiqrar_feasibility_contact',
            __('استقرار: نموذج طلب دراسة', 'istiqrar'),
            ['description' => __('نموذج طلب خدمة متصل بنظام الإرسال في الثيم.', 'istiqrar')]
        );
    }

    public function widget($args, $instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('اطلب خدماتنا الآن', 'istiqrar');
        echo $args['before_widget'];
        echo '<h2 class="feasibility-widget-heading">' . esc_html($title) . '</h2><div class="p-5">';
        istiqrar_feasibility_contact_form();
        echo '</div>';
        echo $args['after_widget'];
    }

    public function form($instance) {
        $title = $instance['title'] ?? __('اطلب خدماتنا الآن', 'istiqrar');
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('العنوان:', 'istiqrar'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>">
        </p>
        <?php
    }

    public function update($new_instance, $old_instance) {
        return ['title' => sanitize_text_field($new_instance['title'] ?? '')];
    }
}

class Istiqrar_Feasibility_Promo_Widget extends WP_Widget {
    public function __construct() {
        parent::__construct(
            'istiqrar_feasibility_promo',
            __('استقرار: بطاقة ترويجية للدراسات', 'istiqrar'),
            ['description' => __('بطاقة ترويجية قابلة للتكرار بنمط فاتح أو أخضر.', 'istiqrar')]
        );
    }

    public function widget($args, $instance) {
        $style = 'discover' === ($instance['style'] ?? '') ? 'discover' : 'light';
        $title = $instance['title'] ?? '';
        $text = $instance['text'] ?? '';
        $button_text = $instance['button_text'] ?? '';
        $button_url = $instance['button_url'] ?? '';
        $classes = 'discover' === $style
            ? 'feasibility-discover-widget overflow-hidden bg-istiqrar-green text-white'
            : 'overflow-hidden bg-istiqrar-greenPale text-center';

        echo str_replace('feasibility-widget', 'feasibility-widget ' . esc_attr($classes), $args['before_widget']);
        echo '<div class="relative z-10 p-6 text-center">';
        if ($title) {
            $title_class = 'discover' === $style
                ? 'mt-5 text-xl font-bold leading-8'
                : 'text-2xl font-bold leading-9 text-istiqrar-green';
            echo '<h2 class="' . esc_attr($title_class) . '">' . esc_html($title) . '</h2>';
        }
        if ('discover' === $style) {
            echo '<div class="feasibility-discover-art">';
            echo '<img src="' . esc_url(ISTIQRAR_URI . '/assets/images/decover.png') . '" alt="" loading="lazy">';
            echo '</div>';
        }
        if ($text) {
            $text_class = 'discover' === $style ? 'text-white/85' : 'text-slate-600';
            echo '<p class="mt-4 text-xs leading-6 ' . esc_attr($text_class) . '">' . esc_html($text) . '</p>';
        }
        if ($button_text && $button_url) {
            $button_class = 'discover' === $style
                ? 'bg-white text-istiqrar-green hover:bg-istiqrar-greenPale'
                : 'bg-istiqrar-green text-white hover:bg-istiqrar-greenDark';
            echo '<a class="mt-5 inline-flex rounded px-5 py-3 text-xs font-bold ' . esc_attr($button_class) . '" href="' . esc_url($button_url) . '">' . esc_html($button_text) . '</a>';
        }
        echo '</div>';
        echo $args['after_widget'];
    }

    public function form($instance) {
        $defaults = [
            'style'       => 'light',
            'title'       => __('استثمر بثقة قرارك بذكاء', 'istiqrar'),
            'text'        => __('نحوّل فكرتك إلى دراسة واضحة تساعدك على اتخاذ قرار استثماري مدروس.', 'istiqrar'),
            'button_text' => __('اطلب استشارتك الآن', 'istiqrar'),
            'button_url'  => home_url('/contact/'),
        ];
        $instance = wp_parse_args($instance, $defaults);
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('style')); ?>"><?php esc_html_e('التصميم:', 'istiqrar'); ?></label>
            <select class="widefat" id="<?php echo esc_attr($this->get_field_id('style')); ?>" name="<?php echo esc_attr($this->get_field_name('style')); ?>">
                <option value="light" <?php selected($instance['style'], 'light'); ?>><?php esc_html_e('فاتح', 'istiqrar'); ?></option>
                <option value="discover" <?php selected($instance['style'], 'discover'); ?>><?php esc_html_e('أخضر مع الرسم', 'istiqrar'); ?></option>
            </select>
        </p>
        <?php foreach ([
            'title'       => __('العنوان:', 'istiqrar'),
            'text'        => __('الوصف:', 'istiqrar'),
            'button_text' => __('نص الزر:', 'istiqrar'),
            'button_url'  => __('رابط الزر:', 'istiqrar'),
        ] as $key => $label) : ?>
            <p>
                <label for="<?php echo esc_attr($this->get_field_id($key)); ?>"><?php echo esc_html($label); ?></label>
                <?php if ('text' === $key) : ?>
                    <textarea class="widefat" rows="4" id="<?php echo esc_attr($this->get_field_id($key)); ?>" name="<?php echo esc_attr($this->get_field_name($key)); ?>"><?php echo esc_textarea($instance[$key]); ?></textarea>
                <?php else : ?>
                    <input class="widefat" id="<?php echo esc_attr($this->get_field_id($key)); ?>" name="<?php echo esc_attr($this->get_field_name($key)); ?>" type="<?php echo 'button_url' === $key ? 'url' : 'text'; ?>" value="<?php echo esc_attr($instance[$key]); ?>">
                <?php endif; ?>
            </p>
        <?php endforeach;
    }

    public function update($new_instance, $old_instance) {
        return [
            'style'       => 'discover' === ($new_instance['style'] ?? '') ? 'discover' : 'light',
            'title'       => sanitize_text_field($new_instance['title'] ?? ''),
            'text'        => sanitize_textarea_field($new_instance['text'] ?? ''),
            'button_text' => sanitize_text_field($new_instance['button_text'] ?? ''),
            'button_url'  => esc_url_raw($new_instance['button_url'] ?? ''),
        ];
    }
}

class Istiqrar_Feasibility_About_Widget extends WP_Widget {
    public function __construct() {
        parent::__construct(
            'istiqrar_feasibility_about',
            __('استقرار: نبذة دراسات الجدوى', 'istiqrar'),
            ['description' => __('نبذة مختصرة مع أرقام الخبرة والمشروعات.', 'istiqrar')]
        );
    }

    public function widget($args, $instance) {
        $title = $instance['title'] ?? __('عن استقرار', 'istiqrar');
        $text = $instance['text'] ?? '';
        echo str_replace('feasibility-widget', 'feasibility-widget feasibility-about-widget', $args['before_widget']);
        istiqrar_feasibility_about_widget_content($title, $text);
        echo $args['after_widget'];
    }

    public function form($instance) {
        $title = $instance['title'] ?? __('عن استقرار', 'istiqrar');
        $text = $instance['text'] ?? __('شركة استشارات اقتصادية متخصصة في دراسات الجدوى والتحليل المالي، نساعد رواد الأعمال على تحويل الأفكار إلى مشروعات قابلة للنمو.', 'istiqrar');
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('العنوان:', 'istiqrar'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('text')); ?>"><?php esc_html_e('الوصف:', 'istiqrar'); ?></label>
            <textarea class="widefat" rows="5" id="<?php echo esc_attr($this->get_field_id('text')); ?>" name="<?php echo esc_attr($this->get_field_name('text')); ?>"><?php echo esc_textarea($text); ?></textarea>
        </p>
        <?php
    }

    public function update($new_instance, $old_instance) {
        return [
            'title' => sanitize_text_field($new_instance['title'] ?? ''),
            'text'  => sanitize_textarea_field($new_instance['text'] ?? ''),
        ];
    }
}

class Istiqrar_Feasibility_Certificates_Widget extends WP_Widget {
    public function __construct() {
        parent::__construct(
            'istiqrar_feasibility_certificates',
            __('استقرار: اعتمادات دراسات الجدوى', 'istiqrar'),
            ['description' => __('يعرض شعارات الاعتمادات المحلية الموجودة في الثيم.', 'istiqrar')]
        );
    }

    public function widget($args, $instance) {
        $title = $instance['title'] ?? __('معتمدون لدى', 'istiqrar');
        $certificates = [
            ['NGMA', 'ngma.webp'],
            ['ISPIM', 'ispim.webp'],
            ['ESRA', 'esra.webp'],
            ['ISO', 'ISO.png'],
        ];
        echo $args['before_widget'];
        echo '<div class="p-5"><h2 class="feasibility-widget-simple-title">' . esc_html($title) . '</h2><div class="mt-5 grid grid-cols-2 gap-4">';
        foreach ($certificates as $certificate) {
            echo '<div class="grid min-h-16 place-items-center rounded border border-slate-100 bg-white p-2">';
            echo '<img class="max-h-10 w-auto max-w-full" src="' . esc_url(ISTIQRAR_URI . '/assets/images/certificates/' . $certificate[1]) . '" alt="' . esc_attr($certificate[0]) . '" loading="lazy">';
            echo '</div>';
        }
        echo '</div></div>';
        echo $args['after_widget'];
    }

    public function form($instance) {
        $title = $instance['title'] ?? __('معتمدون لدى', 'istiqrar');
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('العنوان:', 'istiqrar'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>">
        </p>
        <?php
    }

    public function update($new_instance, $old_instance) {
        return ['title' => sanitize_text_field($new_instance['title'] ?? '')];
    }
}

class Istiqrar_Feasibility_Testimonials_Widget extends WP_Widget {
    public function __construct() {
        parent::__construct(
            'istiqrar_feasibility_testimonials',
            __('استقرار: آراء عملاء دراسات الجدوى', 'istiqrar'),
            ['description' => __('يعرض آراء العملاء مع أزرار انتقال يميناً ويساراً.', 'istiqrar')]
        );
    }

    public function widget($args, $instance) {
        $title = $instance['title'] ?? __('آراء عملائنا', 'istiqrar');
        istiqrar_feasibility_testimonials($title);
    }

    public function form($instance) {
        $title = $instance['title'] ?? __('آراء عملائنا', 'istiqrar');
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('العنوان:', 'istiqrar'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>">
        </p>
        <?php
    }

    public function update($new_instance, $old_instance) {
        return ['title' => sanitize_text_field($new_instance['title'] ?? '')];
    }
}

class Istiqrar_Feasibility_Video_Widget extends WP_Widget {
    public function __construct() {
        parent::__construct(
            'istiqrar_feasibility_video',
            __('استقرار: فيديو عميل للدراسات', 'istiqrar'),
            ['description' => __('يعرض فيديو من رابط YouTube أو Vimeo.', 'istiqrar')]
        );
    }

    public function widget($args, $instance) {
        $url = $instance['url'] ?? '';
        if (!$url) {
            return;
        }
        $embed = wp_oembed_get($url, ['width' => 600]);
        if (!$embed) {
            return;
        }
        $title = $instance['title'] ?? __('تجارب العملاء', 'istiqrar');
        echo $args['before_widget'];
        echo '<div class="p-5"><h2 class="feasibility-widget-simple-title">' . esc_html($title) . '</h2>';
        echo '<div class="feasibility-video mt-5 overflow-hidden rounded bg-black">' . wp_kses($embed, [
            'iframe' => [
                'src'             => true,
                'width'           => true,
                'height'          => true,
                'frameborder'     => true,
                'allow'           => true,
                'allowfullscreen' => true,
                'title'           => true,
                'loading'         => true,
            ],
        ]) . '</div></div>';
        echo $args['after_widget'];
    }

    public function form($instance) {
        $title = $instance['title'] ?? __('تجارب العملاء', 'istiqrar');
        $url = $instance['url'] ?? '';
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('العنوان:', 'istiqrar'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('url')); ?>"><?php esc_html_e('رابط الفيديو:', 'istiqrar'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('url')); ?>" name="<?php echo esc_attr($this->get_field_name('url')); ?>" type="url" value="<?php echo esc_attr($url); ?>">
        </p>
        <?php
    }

    public function update($new_instance, $old_instance) {
        return [
            'title' => sanitize_text_field($new_instance['title'] ?? ''),
            'url'   => esc_url_raw($new_instance['url'] ?? ''),
        ];
    }
}

function istiqrar_register_feasibility_widgets() {
    register_widget('Istiqrar_Feasibility_Categories_Widget');
    register_widget('Istiqrar_Feasibility_Contact_Widget');
    register_widget('Istiqrar_Feasibility_Promo_Widget');
    register_widget('Istiqrar_Feasibility_About_Widget');
    register_widget('Istiqrar_Feasibility_Certificates_Widget');
    register_widget('Istiqrar_Feasibility_Testimonials_Widget');
    register_widget('Istiqrar_Feasibility_Video_Widget');
}
add_action('widgets_init', 'istiqrar_register_feasibility_widgets');
