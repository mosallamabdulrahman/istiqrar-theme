<?php
/**
 * Feasibility studies presentation helpers.
 *
 * @package istiqrar
 */
if (!defined('ABSPATH')) exit;

function istiqrar_feasibility_archive_url() {
    $url = get_post_type_archive_link('feasibility-study');
    return $url ?: home_url('/feasibility-studies/');
}

function istiqrar_feasibility_image_id($post_id) {
    return get_post_thumbnail_id($post_id);
}

function istiqrar_feasibility_short_description($post_id) {
    $description = get_post_meta($post_id, '_feasibility_short_description', true);
    if (!$description) {
        $description = get_the_excerpt($post_id);
    }
    if (!$description) {
        $description = wp_strip_all_tags(get_post_field('post_content', $post_id));
    }
    return wp_trim_words($description, 25);
}

function istiqrar_feasibility_prepare_content($content) {
    $headings = [];
    $index = 0;
    $rendered_content = apply_filters('the_content', $content);

    $rendered_content = preg_replace_callback(
        '/<h([2-4])([^>]*)>(.*?)<\/h\1>/is',
        static function($matches) use (&$headings, &$index) {
            $index++;
            $level = absint($matches[1]);
            $attributes = $matches[2];
            $label = trim(wp_strip_all_tags($matches[3]));
            $id = 'study-section-' . $index;

            if (preg_match('/\sid=(["\'])(.*?)\1/i', $attributes, $id_match)) {
                $id = sanitize_html_class($id_match[2], $id);
            } else {
                $attributes .= ' id="' . esc_attr($id) . '"';
            }

            if (preg_match('/\sclass=(["\'])(.*?)\1/i', $attributes, $class_match)) {
                $classes = trim($class_match[2] . ' scroll-mt-36');
                $attributes = preg_replace(
                    '/\sclass=(["\'])(.*?)\1/i',
                    ' class="' . esc_attr($classes) . '"',
                    $attributes,
                    1
                );
            } else {
                $attributes .= ' class="scroll-mt-36"';
            }

            if ($label) {
                $headings[] = [
                    'id'    => $id,
                    'label' => $label,
                    'level' => $level,
                ];
            }

            return '<h' . $level . $attributes . '>' . $matches[3] . '</h' . $level . '>';
        },
        $rendered_content
    );

    return [
        'content'  => $rendered_content,
        'headings' => $headings,
    ];
}

function istiqrar_feasibility_toc_widget($headings) {
    if (!$headings) {
        return;
    }
    ?>
    <section class="feasibility-widget overflow-hidden" data-study-toc>
        <button class="flex w-full items-center justify-between gap-4 bg-istiqrar-green px-5 py-5 text-right text-xl font-bold text-white" type="button" data-toc-toggle aria-expanded="true">
            <span><?php esc_html_e('محتوى المقالة', 'istiqrar'); ?></span>
            <svg class="h-6 w-6 transition-transform duration-300" data-toc-chevron viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m6 15 6-6 6 6"/>
            </svg>
        </button>
        <div class="grid transition-[grid-template-rows,opacity] duration-300 ease-out [grid-template-rows:1fr]" data-toc-panel>
            <div class="overflow-hidden">
                <nav class="px-5 py-5" aria-label="<?php esc_attr_e('محتوى الدراسة', 'istiqrar'); ?>">
                    <ul class="space-y-3">
                        <?php foreach ($headings as $heading) : ?>
                            <li>
                                <a
                                    class="group flex items-start gap-3 leading-7 text-istiqrar-ink transition hover:text-istiqrar-green <?php echo 2 < $heading['level'] ? 'pr-4 text-sm' : 'text-base'; ?>"
                                    href="#<?php echo esc_attr($heading['id']); ?>"
                                    data-toc-link
                                >
                                    <span class="mt-2.5 h-3 w-3 flex-none rounded-full bg-istiqrar-green transition group-hover:scale-110"></span>
                                    <span><?php echo esc_html($heading['label']); ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </nav>
            </div>
        </div>
    </section>
    <?php
}

function istiqrar_feasibility_card($post_id, $compact = false) {
    $image_id = istiqrar_feasibility_image_id($post_id);
    $terms = get_the_terms($post_id, 'feasibility-category');
    $category = ($terms && !is_wp_error($terms)) ? $terms[0] : null;
    ?>
    <article class="feasibility-card flex flex-col justify-between">
        <div class="flex flex-col gap-5">
            <a class="feasibility-card-media" href="<?php echo esc_url(get_permalink($post_id)); ?>" aria-label="<?php echo esc_attr(get_the_title($post_id)); ?>">
                <?php if ($image_id) : ?>
                    <?php echo wp_get_attachment_image($image_id, $compact ? 'istiqrar-thumb' : 'istiqrar-card', false, [
                        'class'   => 'h-full w-full object-cover',
                        'loading' => 'lazy',
                        'alt'     => get_the_title($post_id),
                    ]); ?>
                <?php else : ?>
                    <span class="grid h-full w-full place-items-center bg-istiqrar-greenPale text-istiqrar-green">
                        <?php istiqrar_svg('chart', 'h-12 w-12'); ?>
                    </span>
                <?php endif; ?>
            </a>
            <div class="flex flex-1 flex-col">
                <h2 class="text-base font-bold leading-8 text-istiqrar-green sm:text-[20px]">
                    <a href="<?php echo esc_url(get_permalink($post_id)); ?>"><?php echo esc_html(get_the_title($post_id)); ?></a>
                </h2>
                <p class="mt-3 flex-1 text-[14px] leading-6 text-slate-600 sm:text-base sm:leading-7">
                    <?php echo esc_html(istiqrar_feasibility_short_description($post_id)); ?>
                </p>
            </div>
        </div>
        <a class="mt-5 inline-flex min-h-10 w-full items-center justify-center gap-2 rounded bg-istiqrar-green px-3 py-2 text-base font-medium text-white hover:bg-istiqrar-greenDark" href="<?php echo esc_url(get_permalink($post_id)); ?>">
            <?php esc_html_e('المزيد من التفاصيل', 'istiqrar'); ?>
            <?php istiqrar_svg('arrow', 'h-4 w-4'); ?>
        </a>
    </article>
    <?php
}

function istiqrar_feasibility_contact_form($service = '') {
    $phone = get_theme_mod('istiqrar_phone', '+201066555232');
    $email = get_theme_mod('istiqrar_email', 'info@istiqrar.sa');
    $form_name = $service
        ? sprintf('نموذج التواصل - دراسات الجدوى (%s)', $service)
        : 'نموذج التواصل - دراسات الجدوى';
    ?>
    <form data-ajax-form data-form-name="<?php echo esc_attr($form_name); ?>" class="flex flex-col gap-5" novalidate>
        <input type="hidden" name="action" value="istiqrar_consultation">
        <?php istiqrar_forms_honeypot_field(); ?>
        <?php if ($service) : ?><input type="hidden" name="service" value="<?php echo esc_attr($service); ?>"><?php endif; ?>
        <label class="feasibility-form-field">
            <span class="feasibility-form-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10Zm0 2c-5.52 0-10 2.69-10 6v2h20v-2c0-3.31-4.48-6-10-6Z"/></svg>
            </span>
            <input class="feasibility-widget-input" type="text" name="name" placeholder="<?php esc_attr_e('الاسم', 'istiqrar'); ?>" required>
        </label>
        <label class="feasibility-form-field">
            <span class="feasibility-form-icon" aria-hidden="true"><?php istiqrar_svg('phone', 'h-5 w-5'); ?></span>
            <input class="feasibility-widget-input text-right" type="tel" name="phone" placeholder="<?php esc_attr_e('رقم الهاتف', 'istiqrar'); ?>" required>
        </label>
        <label class="feasibility-form-field">
            <span class="feasibility-form-icon" aria-hidden="true"><?php istiqrar_svg('mail', 'h-5 w-5'); ?></span>
            <input class="feasibility-widget-input" type="email" name="email" placeholder="<?php esc_attr_e('البريد الإلكتروني', 'istiqrar'); ?>">
        </label>
        <label class="feasibility-form-field">
            <span class="feasibility-form-icon top-4" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M4 3h16a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H9l-5 4v-4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm3 6a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3Zm5 0a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3Zm5 0a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3Z"/></svg>
            </span>
            <textarea class="feasibility-widget-input min-h-28 resize-y py-3" name="message" placeholder="<?php esc_attr_e('الرسالة', 'istiqrar'); ?>"></textarea>
        </label>
        <button class="min-h-12 w-full rounded bg-istiqrar-green px-4 py-3 text-base font-bold text-white transition hover:brightness-95" type="submit">
            <?php esc_html_e('ارسل', 'istiqrar'); ?>
        </button>
        <div data-form-message hidden></div>
        <div class="flex flex-col gap-2 items-center border-t border-slate-100 pt-4 text-center font-bold text-istiqrar-green">
            <a class="flex items-center justify-center gap-2 hover:text-istiqrar-greenDark" href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>">
                <?php istiqrar_svg('phone', 'h-5 w-5'); ?>
                <span dir="ltr"><?php echo esc_html($phone); ?></span>
            </a>
            <a class="flex items-center justify-center gap-2 hover:text-istiqrar-greenDark" href="mailto:<?php echo esc_attr($email); ?>">
                <?php istiqrar_svg('mail', 'h-5 w-5'); ?>
                <?php echo esc_html($email); ?>
            </a>
        </div>
    </form>
    <?php
}

function istiqrar_feasibility_categories() {
    $terms = get_terms([
        'taxonomy'   => 'feasibility-category',
        'hide_empty' => true,
        'orderby'    => 'name',
        'order'      => 'ASC',
    ]);
    if (!$terms || is_wp_error($terms)) {
        return;
    }
    ?>
    <ul class="grid grid-cols-1 gap-x-5 gap-y-3 text-sm sm:grid-cols-2 sm:text-base">
        <?php foreach ($terms as $term) : ?>
            <li>
                <a class="flex items-start gap-2 font-bold leading-7 text-istiqrar-ink hover:text-istiqrar-green" href="<?php echo esc_url(get_term_link($term)); ?>">
                    <span class="mt-2.5 h-2.5 w-2.5 shrink-0 rounded-full bg-istiqrar-green"></span>
                    <?php echo esc_html($term->name); ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
    <?php
}

function istiqrar_feasibility_categories_widget_content($title = '') {
    $title = $title ?: __('دراسات الجدوى', 'istiqrar');
    ?>
    <div class="p-6">
        <div class="flex justify-between gap-4">
            <div>
                <span class="text-istiqrar-green" aria-hidden="true">
                    <svg class="h-9 w-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </span>
            </div>
            <div>
                 <h2 class="text-2xl font-bold text-istiqrar-green"><?php echo esc_html($title); ?></h2>
            <p class="mt-2 leading-7 text-slate-600"><?php esc_html_e('حلول اقتصادية ودراسات جدوى دقيقة لمختلف القطاعات، لدعم استثمارات أكثر أماناً وربحية.', 'istiqrar'); ?></p>

            </div>
        </div>
        <div class="mt-6"><?php istiqrar_feasibility_categories(); ?></div>
    </div>
    <?php
}

function istiqrar_feasibility_testimonials($title = '') {
    $title = $title ?: __('آراء عملائنا', 'istiqrar');
    $reviews = [
        [
            'name'    => 'أحمد الحربي',
            'country' => 'المملكة العربية السعودية',
            'review'  => 'أشكر فريق استقرار على دراسة الجدوى التي أعدوها لمشروعي. شرحوا كل التفاصيل المالية والتسويقية بوضوح، ومنحوني ثقة كبيرة في خطوات التنفيذ.',
        ],
        [
            'name'    => 'محمد القحطاني',
            'country' => 'المملكة العربية السعودية',
            'review'  => 'الدراسة كانت منظمة وعملية، والأرقام واضحة ومدعومة بتحليل جيد للسوق. ساعدتنا النتائج في تعديل نموذج المشروع قبل البدء.',
        ],
        [
            'name'    => 'سارة العتيبي',
            'country' => 'المملكة العربية السعودية',
            'review'  => 'تجربة احترافية من أول تواصل حتى تسليم الدراسة. الفريق متعاون وسريع، والتوصيات كانت قابلة للتطبيق ومناسبة لطبيعة مشروعنا.',
        ],
    ];
    ?>
    <section class="feasibility-widget overflow-hidden" data-testimonials>
        <div class="p-6">
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-2xl font-bold text-istiqrar-green"><?php echo esc_html($title); ?></h2>
                <div class="flex gap-2" dir="ltr">
                    <button class="feasibility-review-arrow" type="button" data-review-prev aria-label="<?php esc_attr_e('الرأي السابق', 'istiqrar'); ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="m15 18-6-6 6-6"/></svg>
                    </button>
                    <button class="feasibility-review-arrow" type="button" data-review-next aria-label="<?php esc_attr_e('الرأي التالي', 'istiqrar'); ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="m9 18 6-6-6-6"/></svg>
                    </button>
                </div>
            </div>
            <div class="mt-6 min-h-[330px] bg-[#f8faf9] p-5">
                <?php foreach ($reviews as $index => $review) : ?>
                    <article class="feasibility-review-slide <?php echo $index ? 'hidden' : ''; ?>" data-review-slide aria-hidden="<?php echo $index ? 'true' : 'false'; ?>">
                        <div class="flex items-center gap-4">
                            <span class="grid h-16 w-16 shrink-0 place-items-center rounded-full bg-istiqrar-green text-white">
                                <svg class="h-8 w-8" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10Zm0 2c-5.52 0-10 2.69-10 6v2h20v-2c0-3.31-4.48-6-10-6Z"/></svg>
                            </span>
                            <div>
                                <h3 class="text-lg font-bold text-istiqrar-green"><?php echo esc_html($review['name']); ?></h3>
                                <p class="mt-1 text-sm text-slate-500"><?php echo esc_html($review['country']); ?></p>
                            </div>
                        </div>
                        <div class="mt-4 flex gap-1 text-istiqrar-yellow" aria-label="<?php esc_attr_e('تقييم خمس نجوم', 'istiqrar'); ?>">
                            <?php for ($star = 0; $star < 5; $star++) : ?>
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m12 2.5 2.93 5.94 6.56.95-4.75 4.63 1.12 6.54L12 17.48l-5.86 3.08 1.12-6.54-4.75-4.63 6.56-.95L12 2.5Z"/></svg>
                            <?php endfor; ?>
                        </div>
                        <p class="mt-4 text-base leading-8 text-slate-700"><?php echo esc_html($review['review']); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php
}

function istiqrar_feasibility_about_widget_content($title = '', $text = '') {
    $title = $title ?: __('عن استقرار', 'istiqrar');
    $text = $text ?: __('حلول اقتصادية واحترافية تدعم المستثمرين ورواد الأعمال بدراسات جدوى معمقة.', 'istiqrar');
    $projects = get_theme_mod('istiqrar_projects', '500+');
    $contact_url = home_url('/contact/');
    $about_url = home_url('/about/');
    $certificates = [
        ['NGMA', 'ngma.webp'],
        ['ISPIM', 'ispim.webp'],
        ['ESRA', 'esra.webp'],
        ['ICC Saudi Arabia', 'ioc-2.jpeg'],
        ['ISO', 'ISO.png'],
        ['Maroof', 'maroof.webp'],
    ];
    ?>
    <div class="feasibility-about">
        <h2 class="feasibility-about-title"><?php echo esc_html($title); ?></h2>

        <div class="feasibility-about-card">
            <div class="feasibility-about-intro">
                <span class="feasibility-about-logo"><?php istiqrar_logo(' w-full h-[4.9rem]'); ?></span>
                <div>
                    <p class="feasibility-about-lead"><?php esc_html_e('شركة رائدة في الدراسات الاقتصادية في الوطن العربي', 'istiqrar'); ?></p>
                    <p class="feasibility-about-copy"><?php echo esc_html($text); ?></p>
                </div>
            </div>

            <div class="feasibility-about-stat">
                <span class="feasibility-about-stat-icon" aria-hidden="true"><?php istiqrar_svg('users', 'h-14 w-14'); ?></span>
                <div>
                    <h3><?php echo esc_html($projects); ?> <?php esc_html_e('عميل ومستثمر', 'istiqrar'); ?></h3>
                </div>
            </div>

            <div class="feasibility-about-stat">
                <span class="feasibility-about-stat-icon" aria-hidden="true"><?php istiqrar_svg('globe', 'h-14 w-14'); ?></span>
                <div>
                    <h3><?php esc_html_e('تواجد إقليمي ودولي', 'istiqrar'); ?></h3>
                    <p><?php esc_html_e('الشرق الأوسط، شمال أفريقيا، دول الخليج، وأعمال استشارية لأسواق دولية مختارة', 'istiqrar'); ?></p>
                </div>
            </div>
        </div>

        <a class="feasibility-about-link" href="<?php echo esc_url($contact_url); ?>">
            <span><?php esc_html_e('تواصل معنا الآن', 'istiqrar'); ?></span>
            <?php istiqrar_svg('arrow', 'h-5 w-5'); ?>
        </a>

        <div class="feasibility-about-card feasibility-about-trust">
            <div class="feasibility-about-trust-heading">
                <span aria-hidden="true"><?php istiqrar_svg('user-circle', 'h-11 w-11'); ?></span>
                <h3><?php esc_html_e('يثقون في استقرار', 'istiqrar'); ?></h3>
            </div>
            <p><?php esc_html_e('نحن لا نقدم تقارير فقط، بل حلولًا اقتصادية تساعدك على تقليل المخاطر وتعظيم العوائد الاستثمارية.', 'istiqrar'); ?></p>

            <div class="feasibility-about-logos">
                <?php foreach ($certificates as $certificate) : ?>
                    <div>
                        <img src="<?php echo esc_url(ISTIQRAR_URI . '/assets/images/certificates/' . $certificate[1]); ?>" alt="<?php echo esc_attr($certificate[0]); ?>" loading="lazy" decoding="async">
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <a class="feasibility-about-link" href="<?php echo esc_url($about_url); ?>">
            <span><?php esc_html_e('اعرف أكثر عن استقرار', 'istiqrar'); ?></span>
            <?php istiqrar_svg('arrow', 'h-5 w-5'); ?>
        </a>
    </div>
    <?php
}

function istiqrar_feasibility_default_sidebar($toc_headings = []) {
    $contact_url = home_url('/contact/');
    ?>
    <section class="feasibility-widget rounded overflow-hidden bg-istiqrar-gradient text-center">
        <div class="py-12 px-7">
            <div>
                <h2 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold leading-9 text-[#45455D] mb-1"><?php esc_html_e('استثمر بثقة', 'istiqrar'); ?></h2>
                <h2 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold leading-9 text-istiqrar-green"><?php esc_html_e('قرر بذكاء', 'istiqrar'); ?></h2>
            </div>
            <div class="mx-auto mb-4 h-[2px] w-20 bg-istiqrar-green mt-4"></div>
            <p class="mt-4 text-xl leading-7 text-slate-600"><?php esc_html_e('نحوّل فكرتك إلى دراسة واضحة تساعدك على اتخاذ قرار استثماري مدروس.', 'istiqrar'); ?></p>
            <a class="mt-5 inline-flex rounded bg-istiqrar-green px-5 py-3 font-bold text-white hover:bg-istiqrar-greenDark" href="<?php echo esc_url($contact_url); ?>">
                <?php esc_html_e('اطلب دراسة الجدوي', 'istiqrar'); ?>
            </a>
        </div>
    </section>

    <?php istiqrar_feasibility_toc_widget($toc_headings); ?>

    <section class="feasibility-widget overflow-hidden">
        <h2 class="feasibility-widget-heading"><?php esc_html_e('اطلب خدماتنا الآن', 'istiqrar'); ?></h2>
        <div class="px-4 py-6"><?php istiqrar_feasibility_contact_form(); ?></div>
    </section>

    <section class="feasibility-widget overflow-hidden bg-istiqrar-green text-white">
        <svg class="hidden" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="392" height="478" viewBox="0 0 392 478" fill="none" data--h-bstatus="0OBSERVED">
            <rect opacity="0.7" width="26.1463" height="42.513" transform="matrix(0.97632 -0.216333 0.67551 0.737351 269.221 145.626)" fill="url(#paint0_linear_1467_2011)" data--h-bstatus="0OBSERVED"/>
            <rect opacity="0.7" width="51.7329" height="20.8425" transform="matrix(0.97632 -0.216333 0.67551 0.737351 27 181.192)" fill="url(#paint1_linear_1467_2011)" data--h-bstatus="0OBSERVED"/>
            <path d="M-169.419 168.634L-169.528 168.146L-170.373 168.333L-169.788 168.972L-169.419 168.634ZM391.553 44.3339L391.921 43.9962L391.726 43.7833L391.444 43.8458L391.553 44.3339ZM0.63842 354.26L0.269744 354.598L0.464744 354.811L0.746586 354.748L0.63842 354.26ZM25.769 348.948C25.9555 349.152 26.2718 349.166 26.4754 348.979C26.6791 348.793 26.6929 348.477 26.5064 348.273L25.769 348.948ZM-143.551 162.647C-143.738 162.443 -144.054 162.429 -144.258 162.616C-144.461 162.802 -144.475 163.119 -144.289 163.322L-143.551 162.647ZM51.2664 343.298C51.4529 343.502 51.7692 343.516 51.9729 343.329C52.1765 343.143 52.1903 342.826 52.0038 342.623L51.2664 343.298ZM-118.054 156.997C-118.24 156.793 -118.557 156.779 -118.76 156.966C-118.964 157.152 -118.978 157.469 -118.791 157.672L-118.054 156.997ZM76.7643 337.647C76.9509 337.851 77.2672 337.865 77.4708 337.678C77.6744 337.492 77.6882 337.176 77.5017 336.972L76.7643 337.647ZM-92.556 151.346C-92.7425 151.142 -93.0588 151.128 -93.2624 151.315C-93.466 151.502 -93.4799 151.818 -93.2933 152.021L-92.556 151.346ZM102.264 331.998C102.451 332.202 102.767 332.216 102.97 332.029C103.174 331.843 103.188 331.526 103.001 331.323L102.264 331.998ZM-67.0563 145.697C-67.2428 145.493 -67.5591 145.479 -67.7627 145.666C-67.9663 145.852 -67.9802 146.168 -67.7936 146.372L-67.0563 145.697ZM127.761 326.348C127.948 326.552 128.264 326.565 128.468 326.379C128.671 326.192 128.685 325.876 128.499 325.673L127.761 326.348ZM-41.5589 140.046C-41.7454 139.843 -42.0617 139.829 -42.2653 140.016C-42.4689 140.202 -42.4828 140.518 -42.2962 140.722L-41.5589 140.046ZM153.264 320.698C153.45 320.902 153.766 320.916 153.97 320.729C154.174 320.543 154.187 320.226 154.001 320.023L153.264 320.698ZM-16.0568 134.397C-16.2434 134.193 -16.5596 134.179 -16.7632 134.366C-16.9669 134.552 -16.9807 134.868 -16.7942 135.072L-16.0568 134.397ZM178.763 315.049C178.949 315.252 179.265 315.266 179.469 315.079C179.673 314.893 179.686 314.577 179.5 314.373L178.763 315.049ZM9.44216 128.747C9.25563 128.543 8.93935 128.53 8.73573 128.716C8.53213 128.903 8.51829 129.219 8.70481 129.422L9.44216 128.747ZM204.26 309.399C204.447 309.602 204.763 309.616 204.967 309.43C205.17 309.243 205.184 308.927 204.998 308.723L204.26 309.399ZM34.94 123.097C34.7535 122.893 34.4372 122.88 34.2336 123.066C34.03 123.253 34.0161 123.569 34.2026 123.773L34.94 123.097ZM229.758 303.748C229.945 303.951 230.261 303.965 230.465 303.779C230.669 303.592 230.682 303.276 230.496 303.072L229.758 303.748ZM60.4381 117.446C60.2516 117.242 59.9353 117.229 59.7317 117.415C59.5281 117.602 59.5142 117.918 59.7008 118.122L60.4381 117.446ZM255.257 298.098C255.444 298.302 255.76 298.315 255.964 298.129C256.168 297.942 256.181 297.626 255.995 297.423L255.257 298.098ZM85.9371 111.796C85.7506 111.593 85.4343 111.579 85.2307 111.766C85.0271 111.952 85.0132 112.268 85.1998 112.472L85.9371 111.796ZM280.755 292.448C280.942 292.652 281.258 292.666 281.462 292.479C281.665 292.292 281.679 291.976 281.493 291.773L280.755 292.448ZM111.435 106.147C111.248 105.943 110.932 105.929 110.729 106.116C110.525 106.302 110.511 106.618 110.698 106.822L111.435 106.147ZM306.255 286.798C306.442 287.002 306.758 287.015 306.961 286.829C307.165 286.642 307.179 286.326 306.992 286.122L306.255 286.798ZM136.935 100.496C136.748 100.293 136.432 100.279 136.228 100.465C136.025 100.652 136.011 100.968 136.197 101.172L136.935 100.496ZM331.752 281.148C331.939 281.351 332.255 281.365 332.459 281.178C332.662 280.992 332.676 280.676 332.49 280.472L331.752 281.148ZM162.432 94.846C162.246 94.6424 161.929 94.6285 161.726 94.8151C161.522 95.0016 161.508 95.3179 161.695 95.5215L162.432 94.846ZM357.25 275.498C357.437 275.702 357.753 275.715 357.957 275.529C358.16 275.342 358.174 275.026 357.987 274.822L357.25 275.498ZM187.93 89.1963C187.743 88.9927 187.427 88.9789 187.223 89.1654C187.02 89.3519 187.006 89.6682 187.192 89.8718L187.93 89.1963ZM382.749 269.848C382.936 270.052 383.252 270.065 383.456 269.879C383.659 269.692 383.673 269.376 383.487 269.173L382.749 269.848ZM213.429 83.5464C213.242 83.3428 212.926 83.329 212.722 83.5155C212.519 83.702 212.505 84.0183 212.692 84.2219L213.429 83.5464ZM561.61 229.96L561.719 230.448L562.564 230.261L561.979 229.622L561.61 229.96ZM408.251 264.198C408.438 264.402 408.754 264.416 408.958 264.229C409.161 264.043 409.175 263.726 408.989 263.523L408.251 264.198ZM238.931 77.8967C238.744 77.6931 238.428 77.6793 238.225 77.8658C238.021 78.0524 238.007 78.3686 238.194 78.5722L238.931 77.8967ZM433.749 258.548C433.935 258.752 434.252 258.766 434.455 258.579C434.659 258.393 434.673 258.076 434.486 257.873L433.749 258.548ZM264.429 72.2468C264.242 72.0432 263.926 72.0294 263.722 72.2159C263.519 72.4025 263.505 72.7187 263.691 72.9223L264.429 72.2468ZM459.247 252.897C459.433 253.101 459.75 253.115 459.953 252.928C460.157 252.742 460.171 252.426 459.984 252.222L459.247 252.897ZM289.926 66.5959C289.74 66.3923 289.424 66.3785 289.22 66.565C289.016 66.7516 289.002 67.0678 289.189 67.2714L289.926 66.5959ZM484.747 247.248C484.933 247.452 485.249 247.465 485.453 247.279C485.657 247.092 485.67 246.776 485.484 246.572L484.747 247.248ZM315.426 60.9465C315.24 60.7429 314.923 60.729 314.72 60.9155C314.516 61.1021 314.502 61.4184 314.689 61.622L315.426 60.9465ZM510.244 241.598C510.43 241.802 510.747 241.815 510.95 241.629C511.154 241.442 511.168 241.126 510.981 240.922L510.244 241.598ZM340.923 55.2963C340.737 55.0927 340.421 55.0789 340.217 55.2654C340.013 55.4519 340 55.7682 340.186 55.9718L340.923 55.2963ZM535.743 235.948C535.93 236.152 536.246 236.166 536.45 235.979C536.653 235.793 536.667 235.476 536.481 235.273L535.743 235.948ZM366.423 49.6468C366.236 49.4432 365.92 49.4293 365.717 49.6159C365.513 49.8024 365.499 50.1187 365.686 50.3223L366.423 49.6468ZM-169.311 169.122L391.661 44.8221L391.444 43.8458L-169.528 168.146L-169.311 169.122ZM1.0071 353.922L-169.051 168.297L-169.788 168.972L0.269744 354.598L1.0071 353.922ZM26.5064 348.273L-143.551 162.647L-144.289 163.322L25.769 348.948L26.5064 348.273ZM52.0038 342.623L-118.054 156.997L-118.791 157.672L51.2664 343.298L52.0038 342.623ZM77.5017 336.972L-92.556 151.346L-93.2933 152.021L76.7643 337.647L77.5017 336.972ZM103.001 331.323L-67.0563 145.697L-67.7936 146.372L102.264 331.998L103.001 331.323ZM128.499 325.673L-41.5589 140.046L-42.2962 140.722L127.761 326.348L128.499 325.673ZM154.001 320.023L-16.0568 134.397L-16.7942 135.072L153.264 320.698L154.001 320.023ZM179.5 314.373L9.44216 128.747L8.70481 129.422L178.763 315.049L179.5 314.373ZM204.998 308.723L34.94 123.097L34.2026 123.773L204.26 309.399L204.998 308.723ZM230.496 303.072L60.4381 117.446L59.7008 118.122L229.758 303.748L230.496 303.072ZM255.995 297.423L85.9371 111.796L85.1998 112.472L255.257 298.098L255.995 297.423ZM281.493 291.773L111.435 106.147L110.698 106.822L280.755 292.448L281.493 291.773ZM306.992 286.122L136.935 100.496L136.197 101.172L306.255 286.798L306.992 286.122ZM332.49 280.472L162.432 94.846L161.695 95.5215L331.752 281.148L332.49 280.472ZM357.987 274.822L187.93 89.1963L187.192 89.8718L357.25 275.498L357.987 274.822ZM383.487 269.173L213.429 83.5464L212.692 84.2219L382.749 269.848L383.487 269.173ZM-155.059 184.68L405.913 60.3798L405.697 59.4035L-155.275 183.704L-155.059 184.68ZM-140.894 200.141L420.078 75.8405L419.862 74.8641L-141.11 199.165L-140.894 200.141ZM-126.731 215.601L434.241 91.3009L434.025 90.3246L-126.947 214.625L-126.731 215.601ZM-112.566 231.063L448.406 106.763L448.19 105.786L-112.782 230.087L-112.566 231.063ZM-98.4023 246.523L462.57 122.223L462.353 121.246L-98.6187 245.547L-98.4023 246.523ZM-84.2376 261.984L476.734 137.683L476.518 136.707L-84.4539 261.007L-84.2376 261.984ZM-70.0749 277.445L490.897 153.144L490.681 152.168L-70.2912 276.468L-70.0749 277.445ZM-55.9097 292.906L505.062 168.605L504.846 167.629L-56.126 291.929L-55.9097 292.906ZM-41.745 308.367L519.227 184.067L519.011 183.09L-41.9614 307.391L-41.745 308.367ZM-27.5819 323.827L533.39 199.527L533.174 198.551L-27.7983 322.851L-27.5819 323.827ZM-13.4167 339.288L547.555 214.988L547.339 214.011L-13.633 338.312L-13.4167 339.288ZM0.746586 354.748L561.719 230.448L561.502 229.472L0.530254 353.772L0.746586 354.748ZM408.989 263.523L238.931 77.8967L238.194 78.5722L408.251 264.198L408.989 263.523ZM434.486 257.873L264.429 72.2468L263.691 72.9223L433.749 258.548L434.486 257.873ZM459.984 252.222L289.926 66.5959L289.189 67.2714L459.247 252.897L459.984 252.222ZM485.484 246.572L315.426 60.9465L314.689 61.622L484.747 247.248L485.484 246.572ZM510.981 240.922L340.923 55.2963L340.186 55.9718L510.244 241.598L510.981 240.922ZM536.481 235.273L366.423 49.6468L365.686 50.3223L535.743 235.948L536.481 235.273ZM561.979 229.622L391.921 43.9962L391.184 44.6717L561.242 230.298L561.979 229.622Z" fill="url(#paint2_linear_1467_2011)" data--h-bstatus="0OBSERVED"/>
            <defs data--h-bstatus="0OBSERVED">
                <linearGradient id="paint0_linear_1467_2011" x1="13.0732" y1="1.88226e-07" x2="22.4357" y2="62.8979" gradientUnits="userSpaceOnUse" data--h-bstatus="0OBSERVED">
                <stop stop-color="#26282C" data--h-bstatus="0OBSERVED"/>
                <stop offset="1" stop-color="#545557" data--h-bstatus="0OBSERVED"/>
                </linearGradient>
                <linearGradient id="paint1_linear_1467_2011" x1="25.8664" y1="3.15166e-07" x2="22.2091" y2="41.8893" gradientUnits="userSpaceOnUse" data--h-bstatus="0OBSERVED">
                <stop stop-color="#26282C" data--h-bstatus="0OBSERVED"/>
                <stop offset="1" stop-color="#545557" data--h-bstatus="0OBSERVED"/>
                </linearGradient>
                <linearGradient id="paint2_linear_1467_2011" x1="210.5" y1="253.5" x2="192.5" y2="111" gradientUnits="userSpaceOnUse" data--h-bstatus="0OBSERVED">
                <stop offset="0.0315627" stop-color="#14171C" data--h-bstatus="0OBSERVED"/>
                <stop offset="0.436827" stop-color="#323438" data--h-bstatus="0OBSERVED"/>
                <stop offset="0.95" stop-color="#1E2125" data--h-bstatus="0OBSERVED"/>
                </linearGradient>
            </defs>
        </svg>
        <div class="px-7 py-10 text-center">
            <h2 class="text-xl sm:text-2xl lg:text-[28px] font-medium !leading-[41px]"><?php esc_html_e('اكتشف جدوى مشروعك في دقائق', 'istiqrar'); ?></h2>
            <div class="feasibility-discover-art">
                <img src="<?php echo esc_url(ISTIQRAR_URI . '/assets/images/decover.png'); ?>" alt="" loading="lazy" decoding="async">
            </div>
            <p class="text-lg sm:text-xl leading-8 text-white"><?php esc_html_e('أدخل فكرة مشروعك واكتشف مدى جدواه قبل أن تستثمر.', 'istiqrar'); ?></p>
            <a class="mt-6 inline-flex rounded bg-white px-6 py-3 font-bold text-istiqrar-green hover:bg-istiqrar-greenPale" href="<?php echo esc_url($contact_url); ?>">
                <?php esc_html_e('اطلب تقييمًا مبدئيًا', 'istiqrar'); ?>
            </a>
        </div>
    </section>

    <section id="about-istiqrar" class="feasibility-widget feasibility-about-widget">
        <?php istiqrar_feasibility_about_widget_content(); ?>
    </section>

    <section class="feasibility-widget"><?php istiqrar_feasibility_categories_widget_content(); ?></section>

    <?php istiqrar_feasibility_testimonials(); ?>
    <?php
}

function istiqrar_load_more_feasibility_studies() {
    check_ajax_referer('istiqrar_feasibility_nonce', 'nonce');

    $offset = isset($_POST['offset']) ? max(0, absint($_POST['offset'])) : 14;
    $term_id = isset($_POST['termId']) ? absint($_POST['termId']) : 0;
    $batch_size = 6;

    $query_args = [
        'post_type'           => 'feasibility-study',
        'post_status'         => 'publish',
        'posts_per_page'      => $batch_size,
        'offset'              => $offset,
        'orderby'             => ['menu_order' => 'ASC', 'date' => 'DESC'],
        'ignore_sticky_posts' => true,
    ];

    if ($term_id) {
        $query_args['tax_query'] = [[
            'taxonomy' => 'feasibility-category',
            'field'    => 'term_id',
            'terms'    => [$term_id],
        ]];
    }

    $query = new WP_Query($query_args);
    ob_start();
    while ($query->have_posts()) {
        $query->the_post();
        istiqrar_feasibility_card(get_the_ID());
    }
    $html = ob_get_clean();
    wp_reset_postdata();

    $loaded_count = (int) $query->post_count;
    wp_send_json_success([
        'html'       => $html,
        'nextOffset' => $offset + $loaded_count,
        'hasMore'    => ($offset + $loaded_count) < (int) $query->found_posts,
    ]);
}
add_action('wp_ajax_istiqrar_load_feasibility', 'istiqrar_load_more_feasibility_studies');
add_action('wp_ajax_nopriv_istiqrar_load_feasibility', 'istiqrar_load_more_feasibility_studies');

function istiqrar_feasibility_sidebar($toc_headings = []) {
    ?>
    <aside class="min-w-0 space-y-5" aria-label="<?php esc_attr_e('شريط دراسات الجدوى', 'istiqrar'); ?>">
        <?php if (is_active_sidebar('sidebar-feasibility')) : ?>
            <?php if (is_singular('feasibility-study') && $toc_headings) : ?>
                <?php
                ob_start();
                dynamic_sidebar('sidebar-feasibility');
                $sidebar_html = ob_get_clean();
                $first_widget_end = strpos($sidebar_html, '</section>');
                if (false !== $first_widget_end) {
                    $first_widget_end += strlen('</section>');
                    echo substr($sidebar_html, 0, $first_widget_end);
                    istiqrar_feasibility_toc_widget($toc_headings);
                    echo substr($sidebar_html, $first_widget_end);
                } else {
                    echo $sidebar_html;
                    istiqrar_feasibility_toc_widget($toc_headings);
                }
                ?>
            <?php else : ?>
                <?php dynamic_sidebar('sidebar-feasibility'); ?>
            <?php endif; ?>
        <?php else : ?>
            <?php istiqrar_feasibility_default_sidebar($toc_headings); ?>
        <?php endif; ?>
    </aside>
    <?php
}
