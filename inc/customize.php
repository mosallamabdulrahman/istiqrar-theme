<?php
/**
 * Theme Customizer settings.
 *
 * @package istiqrar
 */
if (!defined('ABSPATH')) exit;

function istiqrar_customizer_sanitize_url_path($value) {
    $value = trim((string) $value);
    if ($value === '' || (strpos($value, '#') === 0)) {
        return sanitize_text_field($value);
    }

    // توافقية مع روابط الموقع الداخلية
    if (strpos($value, '/') === 0) {
        return esc_url_raw(home_url($value));
    }

    return esc_url_raw($value);
}

function istiqrar_customizer_sanitize_json_rows($value, $keys) {
    $rows = json_decode((string) $value, true);
    if (!is_array($rows)) {
        return '[]';
    }

    $clean = [];
    foreach ($rows as $row) {
        if (!is_array($row)) {
            continue;
        }

        $item = [];
        foreach ($keys as $key => $type) {
            $raw = $row[$key] ?? '';
            if ($type === 'url') {
                $item[$key] = esc_url_raw($raw);
            } elseif ($type === 'textarea') {
                $item[$key] = sanitize_textarea_field($raw);
            } else {
                $item[$key] = sanitize_text_field($raw);
            }
        }
        $clean[] = $item;
    }

    return wp_json_encode($clean, JSON_UNESCAPED_UNICODE);
}

function istiqrar_customizer_sanitize_partners($value) {
    return istiqrar_customizer_sanitize_json_rows($value, ['name' => 'text', 'img' => 'url']);
}

function istiqrar_customizer_sanitize_home_services($value) {
    return istiqrar_customizer_sanitize_json_rows($value, ['title' => 'text', 'desc' => 'textarea', 'icon' => 'text', 'bullets' => 'textarea', 'link' => 'text']);
}

function istiqrar_customizer_sanitize_contact_services($value) {
    return istiqrar_customizer_sanitize_json_rows($value, ['label' => 'text']);
}

function istiqrar_customizer_link_url($value) {
    $value = trim((string) $value);
    if ($value === '') return '';

    $prefixes = ['#', 'mailto:', 'tel:'];
    $is_special = false;
    foreach ($prefixes as $prefix) {
        if (strpos($value, $prefix) === 0) {
            $is_special = true;
            break;
        }
    }

    if ($is_special) {
        return $value;
    }

    return (0 === strpos($value, '/')) ? home_url($value) : $value;
}

function istiqrar_customizer_add_text_control($wp_customize, $section, $id, $label, $default = '', $type = 'text', $sanitize = '') {
    if ($sanitize === '') {
        if ($type === 'textarea') {
            $sanitize = 'sanitize_textarea_field';
        } elseif ($type === 'email') {
            $sanitize = 'sanitize_email';
        } elseif ($type === 'url') {
            $sanitize = 'esc_url_raw';
        } else {
            $sanitize = 'sanitize_text_field';
        }
    }

    $wp_customize->add_setting($id, [
        'default'           => $default,
        'sanitize_callback' => $sanitize,
        'transport'         => 'refresh',
    ]);

    $wp_customize->add_control($id, [
        'label'   => $label,
        'section' => $section,
        'type'    => $type,
    ]);
}

function istiqrar_customizer_add_image_control($wp_customize, $section, $id, $label, $default = '') {
    $wp_customize->add_setting($id, [
        'default'           => $default,
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'refresh',
    ]);

    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, $id, [
        'label'   => $label,
        'section' => $section,
    ]));
}

if (class_exists('WP_Customize_Control')) {
    class Istiqrar_JSON_Repeater_Control extends WP_Customize_Control {
        public $type = 'istiqrar_json_repeater';
        public $fields = [];
        public $button_label = '';

        public function render_content() {
            $values = json_decode($this->value(), true);
            if (!is_array($values)) {
                $values = [];
            }

            $control_id = 'istiqrar-repeater-' . esc_attr($this->id);
            ?>
            <span class="customize-control-title"><?php echo esc_html($this->label); ?></span>
            <?php if (!empty($this->description)): ?>
                <span class="description customize-control-description"><?php echo esc_html($this->description); ?></span>
            <?php endif; ?>

            <div id="<?php echo esc_attr($control_id); ?>" class="istiqrar-repeater-control">
                <div class="istiqrar-repeater-list">
                    <?php foreach ($values as $row): ?>
                        <?php $this->render_item($row); ?>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="button button-primary istiqrar-repeater-add" style="width:100%; margin-top:10px;">
                    <?php echo esc_html($this->button_label ?: __('إضافة عنصر', 'istiqrar')); ?>
                </button>
                <input type="hidden" <?php $this->link(); ?> class="istiqrar-repeater-value" value="<?php echo esc_attr($this->value()); ?>">
            </div>

            <script>
            jQuery(() => {
                const container = jQuery('#<?php echo esc_js($control_id); ?>');
                const fields = <?php echo wp_json_encode($this->fields); ?>;

                const escapeHtml = (value) => jQuery('<div>').text(value || '').html();

                const renderField = (field, value = '') => {
                    const safeValue = escapeHtml(value);
                    if (field.type === 'image') {
                        const preview = value ? `<img src="${safeValue}" style="max-height:54px; display:block; margin:6px 0;">` : '';
                        return `<div style="margin-bottom:8px;">
                            <label style="display:block; font-size:12px; margin-bottom:4px;">${escapeHtml(field.label)}</label>
                            <input type="hidden" class="istiqrar-repeater-field" data-key="${escapeHtml(field.key)}" data-type="image" value="${safeValue}">
                            <div class="istiqrar-repeater-preview">${preview}</div>
                            <button type="button" class="button button-small istiqrar-repeater-image"><?php echo esc_js(__('اختيار صورة', 'istiqrar')); ?></button>
                        </div>`;
                    }

                    if (field.type === 'textarea') {
                        return `<div style="margin-bottom:8px;">
                            <label style="display:block; font-size:12px; margin-bottom:4px;">${escapeHtml(field.label)}</label>
                            <textarea class="istiqrar-repeater-field" data-key="${escapeHtml(field.key)}" style="width:100%;" rows="3">${safeValue}</textarea>
                        </div>`;
                    }

                    return `<div style="margin-bottom:8px;">
                        <label style="display:block; font-size:12px; margin-bottom:4px;">${escapeHtml(field.label)}</label>
                        <input type="text" class="istiqrar-repeater-field" data-key="${escapeHtml(field.key)}" value="${safeValue}" style="width:100%;">
                    </div>`;
                };

                const renderItem = (row = {}) => {
                    const controls = fields.map((field) => renderField(field, row[field.key] || '')).join('');
                    return `<div class="istiqrar-repeater-item" style="position:relative; border:1px solid #dcdcde; padding:12px; margin-bottom:10px; background:#fff;">
                        <button type="button" class="button-link-delete istiqrar-repeater-remove" style="position:absolute; left:10px; top:8px;"><?php echo esc_js(__('حذف', 'istiqrar')); ?></button>
                        ${controls}
                    </div>`;
                };

                const updateValue = () => {
                    const data = [];
                    container.find('.istiqrar-repeater-item').each(function() {
                        const row = {};
                        jQuery(this).find('.istiqrar-repeater-field').each(function() {
                            row[jQuery(this).data('key')] = jQuery(this).val();
                        });
                        data.push(row);
                    });
                    container.find('.istiqrar-repeater-value').val(JSON.stringify(data)).trigger('change');
                };

                container.on('click', '.istiqrar-repeater-add', () => {
                    container.find('.istiqrar-repeater-list').append(renderItem());
                    updateValue();
                });

                container.on('click', '.istiqrar-repeater-remove', function() {
                    jQuery(this).closest('.istiqrar-repeater-item').remove();
                    updateValue();
                });

                container.on('input', '.istiqrar-repeater-field', updateValue);

                container.on('click', '.istiqrar-repeater-image', function(event) {
                    event.preventDefault();
                    const button = jQuery(this);
                    const input = button.siblings('.istiqrar-repeater-field');
                    const preview = button.siblings('.istiqrar-repeater-preview');
                    const frame = wp.media({
                        title: '<?php echo esc_js(__('اختيار صورة', 'istiqrar')); ?>',
                        button: { text: '<?php echo esc_js(__('استخدام الصورة', 'istiqrar')); ?>' },
                        multiple: false
                    });

                    frame.on('select', () => {
                        const attachment = frame.state().get('selection').first().toJSON();
                        input.val(attachment.url);
                        preview.html(`<img src="${attachment.url}" style="max-height:54px; display:block; margin:6px 0;">`);
                        updateValue();
                    });

                    frame.open();
                });
            });
            </script>
            <?php
        }

        private function render_item($row) {
            ?>
            <div class="istiqrar-repeater-item" style="position:relative; border:1px solid #dcdcde; padding:12px; margin-bottom:10px; background:#fff;">
                <button type="button" class="button-link-delete istiqrar-repeater-remove" style="position:absolute; left:10px; top:8px;"><?php esc_html_e('حذف', 'istiqrar'); ?></button>
                <?php foreach ($this->fields as $field): ?>
                    <?php
                    $key = $field['key'] ?? '';
                    $label = $field['label'] ?? $key;
                    $type = $field['type'] ?? 'text';
                    $value = $row[$key] ?? '';
                    ?>
                    <div style="margin-bottom:8px;">
                        <label style="display:block; font-size:12px; margin-bottom:4px;"><?php echo esc_html($label); ?></label>
                        <?php if ($type === 'image'): ?>
                            <input type="hidden" class="istiqrar-repeater-field" data-key="<?php echo esc_attr($key); ?>" data-type="image" value="<?php echo esc_attr($value); ?>">
                            <div class="istiqrar-repeater-preview">
                                <?php if ($value): ?>
                                    <img src="<?php echo esc_url($value); ?>" style="max-height:54px; display:block; margin:6px 0;" alt="">
                                <?php endif; ?>
                            </div>
                            <button type="button" class="button button-small istiqrar-repeater-image"><?php esc_html_e('اختيار صورة', 'istiqrar'); ?></button>
                        <?php else: ?>
                            <?php if ($type === 'textarea'): ?>
                                <textarea class="istiqrar-repeater-field" data-key="<?php echo esc_attr($key); ?>" style="width:100%;" rows="3"><?php echo esc_textarea($value); ?></textarea>
                            <?php else: ?>
                            <input type="text" class="istiqrar-repeater-field" data-key="<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($value); ?>" style="width:100%;">
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php
        }
    }
}

function istiqrar_customizer($wp_customize) {
    // 1. لوحة الصفحة الرئيسية
    $wp_customize->add_panel('istiqrar_home_panel', [
        'title'    => __('تخصيص: الصفحة الرئيسية', 'istiqrar'),
        'priority' => 10,
    ]);

    // 2. لوحة صفحة من نحن
    $wp_customize->add_panel('istiqrar_about_panel', [
        'title'    => __('تخصيص: صفحة من نحن', 'istiqrar'),
        'priority' => 20,
    ]);

    // 3. لوحة صفحة تواصل معنا
    $wp_customize->add_panel('istiqrar_contact_panel', [
        'title'    => __('تخصيص: صفحة تواصل معنا', 'istiqrar'),
        'priority' => 30,
    ]);

    $wp_customize->add_section('istiqrar_company', [
        'title' => __('معلومات الشركة', 'istiqrar'),
        'panel' => 'istiqrar_home_panel',
    ]);

    $company_fields = [
        ['istiqrar_phone', __('الهاتف', 'istiqrar'), '+201066555232', 'text', 'sanitize_text_field'],
        ['istiqrar_email', __('البريد الإلكتروني', 'istiqrar'), 'info@istiqrar.sa', 'email', 'sanitize_email'],
        ['istiqrar_wa_phone', __('واتساب - أرقام فقط', 'istiqrar'), '966501234567', 'text', 'sanitize_text_field'],
        ['istiqrar_facebook', __('فيسبوك', 'istiqrar'), '#', 'text', 'istiqrar_customizer_sanitize_url_path'],
        ['istiqrar_twitter', __('تويتر/X', 'istiqrar'), '#', 'text', 'istiqrar_customizer_sanitize_url_path'],
        ['istiqrar_linkedin', __('لينكدإن', 'istiqrar'), '#', 'text', 'istiqrar_customizer_sanitize_url_path'],
        ['istiqrar_instagram', __('إنستغرام', 'istiqrar'), '#', 'text', 'istiqrar_customizer_sanitize_url_path'],
        ['istiqrar_youtube', __('يوتيوب', 'istiqrar'), '#', 'text', 'istiqrar_customizer_sanitize_url_path'],
        ['istiqrar_years_exp', __('سنوات الخبرة', 'istiqrar'), '15+', 'text', 'sanitize_text_field'],
        ['istiqrar_projects', __('عدد المشاريع', 'istiqrar'), '500+', 'text', 'sanitize_text_field'],
        ['istiqrar_clients', __('عدد العملاء', 'istiqrar'), '300+', 'text', 'sanitize_text_field'],
        ['istiqrar_success', __('نسبة النجاح', 'istiqrar'), '98%', 'text', 'sanitize_text_field'],
    ];
    istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_company', 'istiqrar_address', __('العنوان', 'istiqrar'), 'جيزان، المملكة العربية السعودية', 'text', 'sanitize_text_field');

    foreach ($company_fields as $field) {
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_company', $field[0], $field[1], $field[2], $field[3], $field[4]);
    }

    $wp_customize->add_section('istiqrar_hero_section', [
        'title' => __('الرئيسية - الهيرو', 'istiqrar'),
        'panel' => 'istiqrar_home_panel',
    ]);

    $hero_fields = [
        ['istiqrar_hero_badge', __('البادج', 'istiqrar'), 'الخبير الأول في دراسات الجدوى', 'text'],
        ['istiqrar_hero_title_1', __('العنوان - الجزء الأول', 'istiqrar'), 'لا تخاطر ', 'text'],
        ['istiqrar_hero_title_alt', __('الكلمة الملونة', 'istiqrar'), 'بأموالك', 'text'],
        ['istiqrar_hero_title_2', __('العنوان - الجزء الثاني', 'istiqrar'), '.. دعنا', 'text'],
        ['istiqrar_hero_title_3', __('العنوان - الجزء الثالث', 'istiqrar'), ' ندرس مشروعك وفكرتك أولاً', 'text'],
        ['istiqrar_hero_desc', __('الوصف', 'istiqrar'), 'اكتشف مع استقرار كيف يمكن لدراسة الجدوى المهنية أن تضمن لك نجاح مشروعك وتحقق عوائد استثمارية مميزة بينما تتجنب المخاطر غير المحسوبة.', 'textarea'],
        ['istiqrar_hero_btn1_text', __('نص الزر الأول', 'istiqrar'), 'طلب دراسة الآن', 'text'],
        ['istiqrar_hero_btn1_url', __('رابط الزر الأول', 'istiqrar'), '/تواصل-معنا/', 'text', 'istiqrar_customizer_sanitize_url_path'],
        ['istiqrar_hero_btn2_text', __('نص الزر الثاني', 'istiqrar'), 'استكشف خدماتنا', 'text'],
        ['istiqrar_hero_btn2_url', __('رابط الزر الثاني', 'istiqrar'), '/خدماتنا/', 'text', 'istiqrar_customizer_sanitize_url_path'],
        ['istiqrar_hero_form_title', __('عنوان نموذج الهيرو', 'istiqrar'), 'تواصل معنا', 'text'],
        ['istiqrar_hero_form_subtitle', __('وصف نموذج الهيرو', 'istiqrar'), 'أخبرنا عن فكرتك وسنتواصل معك في أقرب وقت ممكن', 'textarea'],
        ['istiqrar_hero_form_btn', __('نص زر النموذج', 'istiqrar'), 'إرسال الطلب', 'text'],
    ];

    foreach ($hero_fields as $field) {
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_hero_section', $field[0], $field[1], $field[2], $field[3], $field[4] ?? '');
    }

    $wp_customize->add_section('istiqrar_home_services_section', [
        'title' => __('الرئيسية - خدماتنا المتميزة', 'istiqrar'),
        'panel' => 'istiqrar_home_panel',
    ]);

    foreach ([
        ['istiqrar_home_services_badge', __('البادج', 'istiqrar'), 'خدماتنا المتميزة', 'text'],
        ['istiqrar_home_services_title', __('العنوان الرئيسي', 'istiqrar'), 'حلول متكاملة لنجاح مشروعك الاستثماري', 'text'],
        ['istiqrar_home_services_desc', __('الوصف', 'istiqrar'), 'نقدم مجموعة متكاملة ومتطورة من دراسات الجدوى والاستشارات الاقتصادية والتشغيلية المبتكرة المصممة خصيصاً لتلبية احتياجات أعمالك والوصول لأعلى معايير الربحية والأمان الاستثماري.', 'textarea'],
    ] as $field) {
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_home_services_section', $field[0], $field[1], $field[2], $field[3]);
    }

    $default_services_list = [
        [
            'title' => 'دراسات الجدوى الاقتصادية والمالية',
            'desc' => 'إعداد دراسات جدوى احترافية تتضمن التحليل السوقي والمالي والفني والتشغيلي وفقاً لأحدث المعايير الاقتصادية مما يساعدك في اتخاذ القرارات الاستراتيجية بثقة تضمن نجاح مشروعك واستمراره.',
            'icon' => 'doc',
            'bullets' => "تحليل السوق والمنافسين\nتقدير التكاليف والإيرادات\nتقييم مدى جدوى الاستثمار\nتحديد الفرص والتحديات"
        ],
        [
            'title' => 'تحليل المخاطر وإدارة الجدوى',
            'desc' => 'دراسة وتحليل التحديات المحتملة لأي مشروع والتنبؤ بالمخاطر والصعوبات المستقبلية التي يمكن أن تؤثر على سير العمل، ووضع سيناريوهات واقعية وإستراتيجيات للتعامل معها والتقليل من أثرها.',
            'icon' => 'shield',
            'bullets' => "تحديد المخاطر والتهديدات\nتقييم الأثر على المشروع\nوضع استراتيجيات مدروسة\nتطوير حلول مستقبلية مبتكرة"
        ],
        [
            'title' => 'الاستشارات الاقتصادية والمالية',
            'desc' => 'تقديم خطط وحلول استراتيجية من أجل إعادة الهيكلة والتنظيم الإداري والمالي لأي مشروع مع إعداد خطط الأعمال والسياسات والإجراءات لتحسين الأداء وزيادة الربحية وتوجيه الاستثمار بالشكل الأمثل.',
            'icon' => 'target',
            'bullets' => "تحليلات اقتصادية معمقة\nتقييم شامل للأداء المالي\nوضع خطط للأعمال\nحلول استراتيجية مبتكرة"
        ],
        [
            'title' => 'دراسات السوق والتحليل التنافسي',
            'desc' => 'تحليل معمق لحجم السوق واتجاهاته الاقتصادية مع تقييم سلوك العملاء والتعرف على حجم المنافسة وحركة المنافسين لمساعدة العميل على اتخاذ قرارات استثمارية مدروسة تساعده في النمو والتوسع.',
            'icon' => 'chart',
            'bullets' => "دراسة السوق واتجاهاته\nتحديد العملاء المستهدفين\nتقييم المنافسين وخططهم\nوضع استراتيجيات تسويقية"
        ],
        [
            'title' => 'إعداد الخطط الاستثمارية وخطط العمل',
            'desc' => 'تصميم خطط إستثمار متكاملة قابلة للتنفيذ تشمل مراحل النمو والتمويل والحوكمة مع تطوير حلول وبدائل إستراتيجية ذكية ووفقاً لأحدث التوجيهات الاقتصادية لجذب الفرص وتحقيق النمو بثقة وأمان.',
            'icon' => 'doc',
            'bullets' => "تحديد أهداف الاستثمار\nتقييم العوامل الاقتصادية\nتصميم خطط عمل عملية\nتحديد استراتيجيات بديلة"
        ],
        [
            'title' => 'إعداد الملفات التمويلية للبنوك والمستثمرين',
            'desc' => 'تجهيز ملفات تمويلية قوية ومتكاملة تلبي متطلبات البنوك وجهات التمويل، وتظهر مدى جدوى المشروع وقوته لتشمل بيانات دقيقة عن العوائد المحتملة وتوضيح كيفية مواجهة المخاطر الغير متوقعة.',
            'icon' => 'chart',
            'bullets' => "عرض بيانات مالية شاملة\nخطط مدروسة لسير العمل\nاستشارات تسويقية دقيقة\nالوفاء بمتطلبات التمويل"
        ]
    ];

    $wp_customize->add_setting('istiqrar_home_services_list', [
        'default'           => wp_json_encode($default_services_list, JSON_UNESCAPED_UNICODE),
        'sanitize_callback' => 'istiqrar_customizer_sanitize_home_services',
        'transport'         => 'refresh',
    ]);

    $wp_customize->add_control(new Istiqrar_JSON_Repeater_Control($wp_customize, 'istiqrar_home_services_list', [
        'label'        => __('إدارة كروت الخدمات', 'istiqrar'),
        'description'  => __('أضف الخدمات واكتب كل نقطة في سطر مستقل داخل حقل النقاط.', 'istiqrar'),
        'section'      => 'istiqrar_home_services_section',
        'button_label' => __('إضافة خدمة جديدة', 'istiqrar'),
        'fields'       => [
            [
                'key'   => 'title',
                'label' => __('عنوان الخدمة', 'istiqrar'),
                'type'  => 'text'
            ],
            [
                'key'   => 'desc',
                'label' => __('وصف الخدمة', 'istiqrar'),
                'type'  => 'textarea'
            ],
            [
                'key'   => 'icon',
                'label' => __('الأيقونة (doc, shield, target, chart)', 'istiqrar'),
                'type'  => 'text'
            ],
            [
                'key'   => 'bullets',
                'label' => __('نقاط الخدمة (كل نقطة في سطر)', 'istiqrar'),
                'type'  => 'textarea'
            ],
            [
                'key'   => 'link',
                'label' => __('رابط الزر (اطلب الخدمة)', 'istiqrar'),
                'type'  => 'text'
            ],
        ],
    ]));

    $wp_customize->add_section('istiqrar_certs_section', [
        'title' => __('الرئيسية - الاعتمادات والشهادات', 'istiqrar'),
        'panel' => 'istiqrar_home_panel',
    ]);

    foreach ([
        ['istiqrar_certs_badge', __('البادج', 'istiqrar'), 'الاعتمادات والشهادات', 'text'],
        ['istiqrar_certs_title', __('العنوان', 'istiqrar'), 'يثقون في استقرار', 'text'],
        ['istiqrar_certs_desc', __('الوصف', 'istiqrar'), '', 'textarea'],
    ] as $field) {
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_certs_section', $field[0], $field[1], $field[2], $field[3]);
    }

    $default_certs = [
        ['NGMA', 'ngma.webp'],
        ['ISPIM', 'ispim.webp'],
        ['ESRA', 'esra.webp'],
        ['ISO', 'ISO.png'],
        ['ICC Saudi Arabia', 'ioc-2.jpeg'],
        ['Maroof', 'maroof.webp'],
    ];

    for ($i = 1; $i <= 12; $i++) {
        $idx = $i - 1;
        $def_img = isset($default_certs[$idx]) ? ISTIQRAR_URI . '/assets/images/certificates/' . $default_certs[$idx][1] : '';
        $def_name = $default_certs[$idx][0] ?? '';
        istiqrar_customizer_add_image_control($wp_customize, 'istiqrar_certs_section', "istiqrar_cert_img_$i", sprintf(__('شعار الجهة %d', 'istiqrar'), $i), $def_img);
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_certs_section', "istiqrar_cert_name_$i", sprintf(__('اسم الجهة %d', 'istiqrar'), $i), $def_name);
    }

    $wp_customize->add_section('istiqrar_about_section', [
        'title' => __('الرئيسية - من نحن', 'istiqrar'),
        'panel' => 'istiqrar_home_panel',
    ]);

    $about_home_fields = [
        ['istiqrar_about_badge', __('البادج', 'istiqrar'), 'من نحن', 'text'],
        ['istiqrar_about_title', __('العنوان الرئيسي', 'istiqrar'), 'تقدم لك حلول استشارية مرنة واحترافية', 'text'],
        ['istiqrar_about_desc', __('الوصف العلوي', 'istiqrar'), 'بخبرة تزيد عن الـ 15 عامًا نتخصص في إعداد دراسات الجدوى والاستشارات الاقتصادية المبتكرة لدعم قراراتك الاستثمارية وتحقيق أهدافك بذكاء', 'textarea'],
        ['istiqrar_about_subtitle', __('العنوان الجانبي', 'istiqrar'), 'قصة نجاح متواصلة', 'text'],
        ['istiqrar_about_content', __('المحتوى النصي', 'istiqrar'), 'انطلقت استقرار بقيادة خبراء بارعين في تحويل الأفكار إلى مشاريع ناجحة عبر دراسات جدوى دقيقة واستشارات اقتصادية متميزة تمكن المستثمرين من اتخاذ قرارات مدروسة تحقق أعلى معدلات النجاح. نعتز بكوننا اليوم أحد الرواد ذوي البصمة الاستثنائية في مجال الدراسات والاستشارات الاقتصادية والمالية، فنحن نرافقك في كل خطوة وندعمك لتنمية استثماراتك بثقة وضمان استدامتها في سوق دائم التغير.', 'textarea'],
        ['istiqrar_about_stat1_t1', __('إحصائية 1 - النص الأول', 'istiqrar'), 'خبرة تزيد عن', 'text'],
        ['istiqrar_about_stat1_t2', __('إحصائية 1 - النص الثاني', 'istiqrar'), '15 عاماً', 'text'],
        ['istiqrar_about_stat2_t1', __('إحصائية 2 - النص الأول', 'istiqrar'), 'خبراء التسويق', 'text'],
        ['istiqrar_about_stat2_t2', __('إحصائية 2 - النص الثاني', 'istiqrar'), '50+', 'text'],
        ['istiqrar_about_btn_text', __('نص زر التواصل', 'istiqrar'), 'تواصل مع فريقنا', 'text', 'sanitize_text_field'],
        ['istiqrar_about_btn_url', __('رابط زر التواصل', 'istiqrar'), '', 'text', 'istiqrar_customizer_sanitize_url_path'],
    ];

    foreach ($about_home_fields as $field) {
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_about_section', $field[0], $field[1], $field[2], $field[3], $field[4] ?? '');
    }
    istiqrar_customizer_add_image_control($wp_customize, 'istiqrar_about_section', 'istiqrar_about_img', __('صورة السيكشن', 'istiqrar'), ISTIQRAR_URI . '/assets/images/about.png');

    $home_feature_defaults = [
        ['خبرة متعددة القطاعات', 'فريقنا يضم خبراء من مختلف القطاعات لتقديم حلول متخصصة لكل مشروع.', '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M12 3l8 4v5c0 5-3.5 9-8 10-4.5-1-8-5-8-10V7l8-4z"/></svg>'],
        ['حلول عملية وقابلة للتطبيق', 'نقدم توصيات قابلة للتنفيذ الفعلي تواكب تطورات السوق المتغيرة.', '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 19h16M8 17V9m4 8V5m4 12v-6"/></svg>'],
        ['رؤية استثمارية مستقبلية', 'نقيم الفرص والبدائل الاستثمارية ونحدد أفضل مسارات النمو.', '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>'],
        ['دعم شامل للعملاء', 'نرافق العملاء من الفكرة وحتى بعد التنفيذ بدعم مستمر.', '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>'],
    ];

    for ($i = 1; $i <= 4; $i++) {
        $def = $home_feature_defaults[$i - 1];
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_about_section', "istiqrar_about_feat_title_$i", sprintf(__('ميزة %d - العنوان', 'istiqrar'), $i), $def[0]);
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_about_section', "istiqrar_about_feat_desc_$i", sprintf(__('ميزة %d - الوصف', 'istiqrar'), $i), $def[1], 'textarea');
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_about_section', "istiqrar_about_feat_icon_$i", sprintf(__('ميزة %d - SVG', 'istiqrar'), $i), $def[2], 'textarea', 'istiqrar_sanitize_service_svg');
    }

    $wp_customize->add_section('istiqrar_vision_mission_section', [
        'title' => __('الرئيسية - الرؤية والرسالة', 'istiqrar'),
        'panel' => 'istiqrar_home_panel',
    ]);

    foreach ([
        ['istiqrar_vision_title', __('عنوان الرؤية', 'istiqrar'), 'رؤيتنا', 'text'],
        ['istiqrar_vision_desc', __('وصف الرؤية', 'istiqrar'), 'أن نكون الشريك الاستراتيجي الأول للمستثمرين في الوطن العربي، والمصدر الأكثر موثوقية لدراسات الجدوى والاستشارات الاقتصادية، عبر تقديم حلول ذكية تدعم قرارات الاستثمار وتحقق النمو المستدام.', 'textarea'],
        ['istiqrar_mission_title', __('عنوان الرسالة', 'istiqrar'), 'رسالتنا', 'text'],
        ['istiqrar_mission_desc', __('وصف الرسالة', 'istiqrar'), 'تمكين المستثمرين في الخليج والمنطقة العربية من اتخاذ قرارات استثمارية ناجحة، من خلال تقديم خدمات استشارية عالية الجودة مبنية على التحليل الدقيق، الفهم العميق للأسواق، والرؤية المستقبلية للمشروعات.', 'textarea'],
    ] as $field) {
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_vision_mission_section', $field[0], $field[1], $field[2], $field[3]);
    }

    $wp_customize->add_section('istiqrar_why_us_section', [
        'title' => __('الرئيسية - لماذا نحن؟', 'istiqrar'),
        'panel' => 'istiqrar_home_panel',
    ]);

    foreach ([
        ['istiqrar_why_badge', __('البادج', 'istiqrar'), 'لماذا نحن؟', 'text'],
        ['istiqrar_why_title', __('العنوان الرئيسي', 'istiqrar'), 'ما يجعلنا استثنائيين؟', 'text'],
        ['istiqrar_why_desc', __('الوصف العلوي', 'istiqrar'), 'نحن نترجم أفكارك إلى فرص استثمارية حقيقية، وبفضل خبرتنا العميقة في الأسواق والاستشارات الاقتصادية، نقدم لك دراسات جدوى دقيقة تُرشدك لاتخاذ قرارات مالية ذكية وناجحة', 'textarea'],
        ['istiqrar_why_list_title', __('عنوان قائمة المزايا', 'istiqrar'), 'مزايا تجعلنا الخيار الأفضل', 'text'],
        ['istiqrar_why_stat1_val', __('إحصائية 1 - الرقم', 'istiqrar'), '95%', 'text'],
        ['istiqrar_why_stat1_label', __('إحصائية 1 - النص', 'istiqrar'), 'دقة التوقعات', 'text'],
        ['istiqrar_why_stat2_val', __('إحصائية 2 - الرقم', 'istiqrar'), '97%', 'text'],
        ['istiqrar_why_stat2_label', __('إحصائية 2 - النص', 'istiqrar'), 'نسبة رضا العملاء', 'text'],
    ] as $field) {
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_why_us_section', $field[0], $field[1], $field[2], $field[3]);
    }
    istiqrar_customizer_add_image_control($wp_customize, 'istiqrar_why_us_section', 'istiqrar_why_img', __('صورة السيكشن', 'istiqrar'), ISTIQRAR_URI . '/assets/images/why-us.png');

    $why_defaults = [
        ['خبرة واسعة في السوق المحلي والإقليمي', 'نمتلك خبرة عملية تمتد لأكثر من 15 عامًا في دراسة الأسواق المحلية والإقليمية.', '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5-8-8 3-8-3v7c0 5 3.5 9 8 10 4.5-1 8-5 8-10V4z"/></svg>'],
        ['فريق متعدد التخصصات', 'يضم فريقنا نخبة من الخبراء والمتخصصين في مجالات مالية وتسويقية وقانونية وتقنية.', '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 0 0-5-2.2M9 20H4v-2a3 3 0 0 1 5-2.2M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8z"/></svg>'],
        ['منهجية علمية مثبتة', 'نتبع منهجية دقيقة تستند إلى معايير عالمية ونماذج مالية متطورة.', '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 19V5m0 14h16M8 16v-5m4 5V8m4 8V6"/></svg>'],
        ['حلول عملية قابلة للتنفيذ', 'نقدم خطة عمل واضحة وتوصيات عملية قابلة للتنفيذ.', '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1-2 2-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.5V21h-3v-.1a1.7 1.7 0 0 0-1-1.5 1.7 1.7 0 0 0-1.9.3l-.1.1-2-2 .1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.5-1H4v-3h.1a1.7 1.7 0 0 0 1.5-1 1.7 1.7 0 0 0-.3-1.9l-.1-.1 2-2 .1.1a1.7 1.7 0 0 0 1.9.3 1.7 1.7 0 0 0 1-1.5V3h3v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.9-.3l.1-.1 2 2-.1.1a1.7 1.7 0 0 0-.3 1.9 1.7 1.7 0 0 0 1.5 1h.1v3h-.1a1.7 1.7 0 0 0-1.5 1z"/></svg>'],
    ];

    for ($i = 1; $i <= 4; $i++) {
        $def = $why_defaults[$i - 1];
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_why_us_section', "istiqrar_why_reason_title_$i", sprintf(__('سبب %d - العنوان', 'istiqrar'), $i), $def[0]);
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_why_us_section', "istiqrar_why_reason_desc_$i", sprintf(__('سبب %d - الوصف', 'istiqrar'), $i), $def[1], 'textarea');
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_why_us_section', "istiqrar_why_reason_icon_$i", sprintf(__('سبب %d - SVG', 'istiqrar'), $i), $def[2], 'textarea', 'istiqrar_sanitize_service_svg');
    }

    $wp_customize->add_section('istiqrar_testimonials_section', [
        'title' => __('الرئيسية - آراء العملاء', 'istiqrar'),
        'panel' => 'istiqrar_home_panel',
    ]);

    istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_testimonials_section', 'istiqrar_testi_title', __('العنوان الرئيسي', 'istiqrar'), 'ماذا يقول عملاؤنا عنا');
    istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_testimonials_section', 'istiqrar_testi_desc', __('الوصف', 'istiqrar'), 'آراء بعض عملائنا الذين استفادوا من خدماتنا في دراسات الجدوى', 'textarea');

    $testi_defaults = [
        ['أ/ محمد الشناوي', 'جمهورية مصر العربية', 'بشكر شركة استقرار على مجهودهم الرائع في إعداد دراسة جدوى دقيقة وشاملة.', 'egypt'],
        ['أ/ فهد الحربي', 'المملكة العربية السعودية', 'الفريق كان متعاونًا وشرحوا كل التفاصيل المالية والتسويقية بوضوح.', 'saudi'],
        ['أ/ هند المهيري', 'الإمارات العربية المتحدة', 'الفريق كان صريحًا ومفصلًا وقدم خطوات التشغيل والتسويق بطريقة سهلة.', 'uae'],
    ];

    for ($i = 1; $i <= 3; $i++) {
        $def = $testi_defaults[$i - 1];
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_testimonials_section', "istiqrar_testi_name_$i", sprintf(__('اسم العميل %d', 'istiqrar'), $i), $def[0]);
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_testimonials_section', "istiqrar_testi_country_$i", sprintf(__('بلد العميل %d', 'istiqrar'), $i), $def[1]);
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_testimonials_section', "istiqrar_testi_opinion_$i", sprintf(__('رأي العميل %d', 'istiqrar'), $i), $def[2], 'textarea');

        $wp_customize->add_setting("istiqrar_testi_flag_$i", [
            'default'           => $def[3],
            'sanitize_callback' => 'sanitize_key',
            'transport'         => 'refresh',
        ]);
        $wp_customize->add_control("istiqrar_testi_flag_$i", [
            'label'   => sprintf(__('علم العميل %d', 'istiqrar'), $i),
            'section' => 'istiqrar_testimonials_section',
            'type'    => 'select',
            'choices' => ['egypt' => 'مصر', 'saudi' => 'السعودية', 'uae' => 'الإمارات'],
        ]);
    }

    $wp_customize->add_section('istiqrar_cta_section', [
        'title' => __('الرئيسية - CTA', 'istiqrar'),
        'panel' => 'istiqrar_home_panel',
    ]);

    foreach ([
        ['istiqrar_cta_title', __('العنوان', 'istiqrar'), 'ترغب في الانطلاق نحو دراسة استثمارية واعدة؟', 'text'],
        ['istiqrar_cta_desc', __('الوصف', 'istiqrar'), 'تواصل معنا الآن واحصل على استشارة تساعدك في تحديد الخطوة التالية لمشروعك.', 'textarea'],
        ['istiqrar_cta_btn1_text', __('نص الزر الأول', 'istiqrar'), 'تواصل معنا', 'text'],
        ['istiqrar_cta_btn1_url', __('رابط الزر الأول', 'istiqrar'), '/تواصل-معنا/', 'text', 'istiqrar_customizer_sanitize_url_path'],
        ['istiqrar_cta_btn2_text', __('نص الزر الثاني', 'istiqrar'), 'تعرف علي خدماتنا', 'text'],
        ['istiqrar_cta_btn2_url', __('رابط الزر الثاني', 'istiqrar'), '/خدماتنا/', 'text', 'istiqrar_customizer_sanitize_url_path'],
    ] as $field) {
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_cta_section', $field[0], $field[1], $field[2], $field[3], $field[4] ?? '');
    }

    $wp_customize->add_section('istiqrar_partners_section', [
        'title' => __('الرئيسية - شركاء النجاح', 'istiqrar'),
        'panel' => 'istiqrar_home_panel',
    ]);

    foreach ([
        ['istiqrar_partners_badge', __('البادج', 'istiqrar'), ' شركاء النجاح', 'text'],
        ['istiqrar_partners_title', __('العنوان', 'istiqrar'), 'نفخر بشركائنا الاستراتيجيين', 'text'],
        ['istiqrar_partners_desc', __('الوصف', 'istiqrar'), 'نتعاون مع نخبة من الشركات والمؤسسات الرائدة في مختلف القطاعات لتقديم خدمات استثنائية تضمن نجاح مشاريعكم', 'textarea'],
    ] as $field) {
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_partners_section', $field[0], $field[1], $field[2], $field[3]);
    }

    $default_partners = [
        ['name' => 'شركة بناء للاستشارات الاقتصادية', 'img' => ISTIQRAR_URI . '/assets/images/partners/drasa.png'],
        ['name' => 'إنشاء.كوم', 'img' => ISTIQRAR_URI . '/assets/images/partners/ensha.png'],
        ['name' => 'ارتقاء', 'img' => ISTIQRAR_URI . '/assets/images/partners/ertikaa.png'],
        ['name' => 'دار الخليج للاستشارات', 'img' => ISTIQRAR_URI . '/assets/images/partners/gadwa.png'],
        ['name' => 'مشروعك لإدارة المشاريع', 'img' => ISTIQRAR_URI . '/assets/images/partners/mashroak.png'],
        ['name' => 'بلانز', 'img' => ISTIQRAR_URI . '/assets/images/partners/plans.png'],
    ];

    $wp_customize->add_setting('istiqrar_partners_list', [
        'default'           => wp_json_encode($default_partners, JSON_UNESCAPED_UNICODE),
        'sanitize_callback' => 'istiqrar_customizer_sanitize_partners',
        'transport'         => 'refresh',
    ]);
    $wp_customize->add_control(new Istiqrar_JSON_Repeater_Control($wp_customize, 'istiqrar_partners_list', [
        'label'        => __('إدارة شركاء النجاح', 'istiqrar'),
        'section'      => 'istiqrar_partners_section',
        'button_label' => __('إضافة شريك', 'istiqrar'),
        'fields'       => [
            ['key' => 'name', 'label' => __('اسم الشريك', 'istiqrar'), 'type' => 'text'],
            ['key' => 'img', 'label' => __('شعار الشريك', 'istiqrar'), 'type' => 'image'],
        ],
    ]));

    $wp_customize->add_section('istiqrar_about_page_intro_section', [
        'title' => __('من نحن - المقدمة', 'istiqrar'),
        'panel' => 'istiqrar_about_panel',
    ]);

    foreach ([
        ['istiqrar_about_page_badge', __('البادج', 'istiqrar'), 'عن إستقرار', 'text'],
        ['istiqrar_about_page_title', __('العنوان', 'istiqrar'), 'نقدم لك حلول استشارية مرنة واحترافية', 'text'],
        ['istiqrar_about_page_desc', __('الوصف', 'istiqrar'), 'بيزنس سبايك هي مؤسسة إقليمية متخصصة في الاستشارات الاقتصادية ودراسات الجدوى والتحليل المالي وإدارة المخاطر، تأسست منذ أكثر من 15 عامًا وتعمل في مصر والسعودية والإمارات. تقدم حلول استشارية متكاملة تستند إلى تحليلات علمية وخبرة عميقة لدعم المستثمرين ورواد الأعمال.', 'textarea'],
        ['istiqrar_about_page_img_alt', __('Alt للصورة', 'istiqrar'), 'خبراء استقرار', 'text', 'sanitize_text_field'],
    ] as $field) {
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_about_page_intro_section', $field[0], $field[1], $field[2], $field[3]);
    }
    istiqrar_customizer_add_image_control($wp_customize, 'istiqrar_about_page_intro_section', 'istiqrar_about_page_img', __('صورة المقدمة', 'istiqrar'), ISTIQRAR_URI . '/assets/images/about.png');

    for ($i = 1; $i <= 4; $i++) {
        $defaults = [
            ['+150', 'مشروع ودراسة جدوى ناجحة', 'cog'],
            ['+15', 'سنة خبرة في الاستشارات الاقتصادية', 'document'],
            ['98%', 'نسب رضا عالية وثقة مستمرة من شركائنا', 'shield'],
            ['+5000', 'عملاء في عدة دول عربية', 'users'],
        ][$i - 1];
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_about_page_intro_section', "istiqrar_about_page_stat_{$i}_number", sprintf(__('إحصائية %d - الرقم', 'istiqrar'), $i), $defaults[0], 'text');
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_about_page_intro_section', "istiqrar_about_page_stat_{$i}_title", sprintf(__('إحصائية %d - النص', 'istiqrar'), $i), $defaults[1], 'text');
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_about_page_intro_section', "istiqrar_about_page_stat_{$i}_icon", sprintf(__('إحصائية %d - الأيقونة', 'istiqrar'), $i), $defaults[2], 'text');
    }

    $wp_customize->add_section('istiqrar_about_page_values_section', [
        'title' => __('من نحن - التاريخ والرؤية والرسالة', 'istiqrar'),
        'panel' => 'istiqrar_about_panel',
    ]);

    $value_cards = [
        ['history', 'تاريخنا', 'انطلقت بيزنس سبيك منذ أكثر من 15 عامًا كمؤسسة متخصصة في الاستشارات الاقتصادية والتحليل المالي. خلال هذه الرحلة، نجحنا في تنفيذ أكثر من 150 دراسة واستشارة في قطاعات متنوعة داخل مصر والسعودية والإمارات.', 'doc'],
        ['vision', 'رؤيتنا', 'أن نكون الشريك الاستراتيجي الأول للمستثمرين في الوطن العربي، والمصدر الأكثر موثوقية لدراسات الجدوى والاستشارات الاقتصادية، عبر تقديم حلول ذكية تدعم قرارات الاستثمار وتحقق النمو المستدام.', 'eye'],
        ['mission', 'رسالتنا', 'تمكين المستثمرين في الخليج والمنطقة العربية من اتخاذ قرارات استثمارية ناجحة، من خلال تقديم خدمات استشارية عالية الجودة مبنية على التحليل الدقيق والفهم العميق للأسواق.', 'target'],
    ];

    foreach ($value_cards as $card) {
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_about_page_values_section', "istiqrar_about_page_{$card[0]}_title", sprintf(__('%s - العنوان', 'istiqrar'), $card[1]), $card[1], 'text');
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_about_page_values_section', "istiqrar_about_page_{$card[0]}_desc", sprintf(__('%s - الوصف', 'istiqrar'), $card[1]), $card[2], 'textarea');
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_about_page_values_section', "istiqrar_about_page_{$card[0]}_icon", sprintf(__('%s - الأيقونة', 'istiqrar'), $card[1]), $card[3], 'text');
    }

    $wp_customize->add_section('istiqrar_about_page_why_section', [
        'title' => __('من نحن - لماذا بيزنس سبايك؟', 'istiqrar'),
        'panel' => 'istiqrar_about_panel',
    ]);

    istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_about_page_why_section', 'istiqrar_about_page_why_title', __('عنوان السيكشن', 'istiqrar'), 'لماذا بيزنس سبايك؟');
    istiqrar_customizer_add_image_control($wp_customize, 'istiqrar_about_page_why_section', 'istiqrar_about_page_why_img', __('صورة السيكشن', 'istiqrar'), ISTIQRAR_URI . '/assets/images/why-us-2.png');
    istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_about_page_why_section', 'istiqrar_about_page_why_img_alt', __('Alt للصورة', 'istiqrar'), 'لماذا استقرار', 'text');

    $why_page_defaults = [
        ['دعم مستمر حتى بعد تسليم الدراسة', 'phone-call'],
        ['حلول عملية قابلة للتطبيق وليست نظرية فقط', 'shield'],
        ['التزام كامل بالمواعيد', 'calendar'],
        ['شفافية واحترافية في جميع مراحل العمل', 'doc'],
        ['فهم عميق لطبيعة الأسواق', 'target'],
        ['تقارير دقيقة مبنية على بيانات وتحليل واقعي', 'chart'],
    ];

    for ($i = 1; $i <= 6; $i++) {
        $def = $why_page_defaults[$i - 1];
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_about_page_why_section', "istiqrar_about_page_why_item_{$i}_text", sprintf(__('ميزة %d - النص', 'istiqrar'), $i), $def[0], 'text');
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_about_page_why_section', "istiqrar_about_page_why_item_{$i}_icon", sprintf(__('ميزة %d - الأيقونة', 'istiqrar'), $i), $def[1], 'text');
    }

    $wp_customize->add_section('istiqrar_about_page_cta_section', [
        'title' => __('من نحن - CTA', 'istiqrar'),
        'panel' => 'istiqrar_about_panel',
    ]);

    foreach ([
        ['istiqrar_about_page_cta_title', __('العنوان', 'istiqrar'), 'جاهز لبدء مشروعك؟', 'text'],
        ['istiqrar_about_page_cta_desc', __('الوصف', 'istiqrar'), 'تواصل معنا اليوم وابدأ مشروعك بثقة.', 'textarea'],
        ['istiqrar_about_page_cta_btn_text', __('نص الزر', 'istiqrar'), 'تواصل معنا اليوم وابدأ مشروعك بثقة', 'text'],
        ['istiqrar_about_page_cta_btn_url', __('رابط الزر', 'istiqrar'), '/contact/', 'text', 'istiqrar_customizer_sanitize_url_path'],
    ] as $field) {
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_about_page_cta_section', $field[0], $field[1], $field[2], $field[3], $field[4] ?? '');
    }
    istiqrar_customizer_add_image_control($wp_customize, 'istiqrar_about_page_cta_section', 'istiqrar_about_page_cta_bg', __('خلفية السيكشن', 'istiqrar'), ISTIQRAR_URI . '/assets/images/contact.avif');

    $wp_customize->add_section('istiqrar_contact_page_header_section', [
        'title' => __('تواصل معنا - الهيدر', 'istiqrar'),
        'panel' => 'istiqrar_contact_panel',
    ]);

    foreach ([
        ['istiqrar_contact_page_badge', __('البادج', 'istiqrar'), 'تواصل معنا', 'text'],
        ['istiqrar_contact_page_title', __('العنوان', 'istiqrar'), 'نحن هنا لمساعدتك', 'text'],
        ['istiqrar_contact_page_desc', __('الوصف', 'istiqrar'), 'لديك استفسار أو ترغب في معرفة المزيد عن خدماتنا؟ فريقنا متاح للإجابة على جميع أسئلتك.', 'textarea'],
    ] as $field) {
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_contact_page_header_section', $field[0], $field[1], $field[2], $field[3]);
    }

    $wp_customize->add_section('istiqrar_contact_page_info_section', [
        'title' => __('تواصل معنا - بيانات التواصل والخريطة', 'istiqrar'),
        'panel' => 'istiqrar_contact_panel',
    ]);

    foreach ([
        ['istiqrar_contact_page_phone_title', __('عنوان بطاقة الهاتف', 'istiqrar'), 'اتصل بنا', 'text'],
        ['istiqrar_contact_page_email_title', __('عنوان بطاقة البريد', 'istiqrar'), 'البريد الإلكتروني', 'text'],
        ['istiqrar_contact_page_address_title', __('عنوان بطاقة العنوان', 'istiqrar'), 'العنوان', 'text'],
        ['istiqrar_contact_page_hours_title', __('عنوان بطاقة ساعات العمل', 'istiqrar'), 'ساعات العمل', 'text'],
        ['istiqrar_contact_page_hours_line_1', __('ساعات العمل - السطر الأول', 'istiqrar'), 'الأحد - الخميس: 8 ص- 4: م', 'text'],
        ['istiqrar_contact_page_hours_line_2', __('ساعات العمل - السطر الثاني', 'istiqrar'), 'الجمعة: مغلق', 'text'],
        ['istiqrar_contact_page_map_title', __('عنوان الخريطة', 'istiqrar'), 'موقع استقرار', 'text'],
    ] as $field) {
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_contact_page_info_section', $field[0], $field[1], $field[2], $field[3]);
    }

    $wp_customize->add_section('istiqrar_contact_page_form_section', [
        'title' => __('تواصل معنا - النموذج', 'istiqrar'),
        'panel' => 'istiqrar_contact_panel',
    ]);

    foreach ([
        ['istiqrar_contact_form_title', __('عنوان النموذج', 'istiqrar'), 'أرسل رسالة', 'text'],
        ['istiqrar_contact_form_name_label', __('حقل الاسم - التسمية', 'istiqrar'), 'الاسم الكامل', 'text'],
        ['istiqrar_contact_form_name_placeholder', __('حقل الاسم - Placeholder', 'istiqrar'), 'ادخل اسمك بالكامل', 'text'],
        ['istiqrar_contact_form_email_label', __('حقل البريد - التسمية', 'istiqrar'), 'البريد الإلكتروني', 'text'],
        ['istiqrar_contact_form_phone_label', __('حقل الهاتف - التسمية', 'istiqrar'), 'رقم الهاتف', 'text'],
        ['istiqrar_contact_form_phone_placeholder', __('حقل الهاتف - Placeholder', 'istiqrar'), '966xxxxxxxx', 'text'],
        ['istiqrar_contact_form_service_label', __('حقل الخدمة - التسمية', 'istiqrar'), 'الخدمة المطلوبة', 'text'],
        ['istiqrar_contact_form_service_placeholder', __('الخدمة - الاختيار الافتراضي', 'istiqrar'), 'اختر الخدمة', 'text'],
        ['istiqrar_contact_form_message_label', __('حقل الرسالة - التسمية', 'istiqrar'), 'رسالتك', 'text'],
        ['istiqrar_contact_form_message_placeholder', __('حقل الرسالة - Placeholder', 'istiqrar'), 'اكتب رسالتك هنا...', 'text'],
        ['istiqrar_contact_form_submit', __('نص زر الإرسال', 'istiqrar'), 'إرسال الرسالة', 'text'],
    ] as $field) {
        istiqrar_customizer_add_text_control($wp_customize, 'istiqrar_contact_page_form_section', $field[0], $field[1], $field[2], $field[3]);
    }

    $service_defaults = [
        ['label' => 'دراسات الجدوى الاقتصادية والمالية'],
        ['label' => 'تحليل المخاطر وإدارة الجدوى'],
        ['label' => 'الاستشارات الاقتصادية والمالية'],
        ['label' => 'دراسات السوق والتحليل التنافسي'],
        ['label' => 'إعداد الخطط الاستثمارية وخطط العمل'],
        ['label' => 'إعداد الملفات التمويلية للبنوك والمستثمرين'],
        ['label' => 'استشارة عامة'],
    ];

    $wp_customize->add_setting('istiqrar_contact_form_services', [
        'default'           => wp_json_encode($service_defaults, JSON_UNESCAPED_UNICODE),
        'sanitize_callback' => 'istiqrar_customizer_sanitize_contact_services',
        'transport'         => 'refresh',
    ]);
    $wp_customize->add_control(new Istiqrar_JSON_Repeater_Control($wp_customize, 'istiqrar_contact_form_services', [
        'label'        => __('خيارات الخدمات في النموذج', 'istiqrar'),
        'section'      => 'istiqrar_contact_page_form_section',
        'button_label' => __('إضافة خدمة', 'istiqrar'),
        'fields'       => [
            ['key' => 'label', 'label' => __('اسم الخدمة', 'istiqrar'), 'type' => 'text'],
        ],
    ]));
}
add_action('customize_register', 'istiqrar_customizer');

add_action('customize_controls_enqueue_scripts', function() {
    wp_enqueue_media();
});
