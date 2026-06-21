<?php
if (!defined('ABSPATH')) exit;

get_header();
?>
<main class="py-10 sm:py-14 lg:py-16">
    <div class="bs-container flex flex-col gap-8">
        <?php while (have_posts()) : the_post(); ?>
            <?php
            $post_id = get_the_ID();
            $image_id = istiqrar_feasibility_image_id($post_id);
            $executor_image_id = absint(get_post_meta($post_id, '_feasibility_executor_image_id', true));
            $executor_quote = get_post_meta($post_id, '_feasibility_executor_quote', true);
            $executor_identity = get_post_meta($post_id, '_feasibility_executor_identity', true);
            $study_date = get_post_meta($post_id, '_feasibility_study_date', true);
            $study_date_display = $study_date ? wp_date(get_option('date_format'), strtotime($study_date)) : get_the_date();
            $terms = get_the_terms($post_id, 'feasibility-category');
            $primary_term = ($terms && !is_wp_error($terms)) ? $terms[0] : null;
            $prepared_content = istiqrar_feasibility_prepare_content(get_post_field('post_content', $post_id));
            ?>
            <div class="grid grid-cols-1 gap-8 xl:grid-cols-[minmax(0,1fr)_360px]" >
                <article class="" >
                    <header class="overflow-hidden">

                        <?php if ($image_id) : ?>
                            <div class="relative overflow-hidden mb-5">
                                <?php echo wp_get_attachment_image($image_id, 'istiqrar-hero', false, [
                                    'class' => 'h-full w-full object-cover',
                                    'alt'   => get_the_title(),
                                ]); ?>
                            </div>
                        <?php endif; ?>

                        <div class="mb-4">
                        <nav class="mb-6 flex flex-wrap items-center gap-2 text-sm font-bold text-slate-500" aria-label="<?php esc_attr_e('مسار الصفحة', 'istiqrar'); ?>">
                            <a class="text-istiqrar-green hover:text-istiqrar-greenDark" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('الرئيسية', 'istiqrar'); ?></a>
                            <span aria-hidden="true">/</span>
                            <a class="text-istiqrar-green hover:text-istiqrar-greenDark" href="<?php echo esc_url(istiqrar_feasibility_archive_url()); ?>"><?php esc_html_e('دراسات الجدوى', 'istiqrar'); ?></a>
                            <?php if ($primary_term) : ?>
                                <span aria-hidden="true">/</span>
                                <a class="text-istiqrar-green hover:text-istiqrar-greenDark" href="<?php echo esc_url(get_term_link($primary_term)); ?>"><?php echo esc_html($primary_term->name); ?></a>
                            <?php endif; ?>
                            <span aria-hidden="true">/</span>
                            <span class="font-medium text-slate-400"><?php the_title(); ?></span>
                        </nav>

                            <h1 class="text-2xl font-bold leading-10 text-istiqrar-green sm:text-3xl sm:leading-[1.7]"><?php the_title(); ?></h1>

                            <?php if ($executor_image_id || $executor_quote || $executor_identity) : ?>
                                <?php if ($executor_quote) : ?>
                                    <p class="mt-4 text-base leading-8 text-slate-700"><?php echo esc_html($executor_quote); ?></p>
                                <?php endif; ?>
                                <div class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-3">
                                    <?php if ($executor_image_id) : ?>
                                        <?php echo wp_get_attachment_image($executor_image_id, 'thumbnail', false, [
                                            'class' => 'h-16 w-16 rounded-full object-cover ring-4 ring-istiqrar-greenPale',
                                            'alt'   => $executor_identity,
                                        ]); ?>
                                    <?php endif; ?>
                                    <?php if ($executor_identity) : ?>
                                        <div class="flex min-w-0 items-center gap-2 text-base font-bold text-istiqrar-green">
                                            <?php istiqrar_svg('user-circle', 'h-6 w-6'); ?>
                                            <span><?php echo esc_html($executor_identity); ?></span>
                                        </div>
                                    <?php endif; ?>
                                    <div class="flex items-center gap-2 text-sm font-bold text-istiqrar-green">
                                        <?php istiqrar_svg('calendar', 'h-5 w-5'); ?>
                                        <time datetime="<?php echo esc_attr($study_date ?: get_the_date('Y-m-d')); ?>"><?php echo esc_html($study_date_display); ?></time>
                                    </div>
                                </div>
                            <?php else : ?>
                                <div class="mt-5 flex items-center gap-2 text-sm font-bold text-istiqrar-green">
                                    <?php istiqrar_svg('calendar', 'h-5 w-5'); ?>
                                    <time datetime="<?php echo esc_attr($study_date ?: get_the_date('Y-m-d')); ?>"><?php echo esc_html($study_date_display); ?></time>
                                </div>
                            <?php endif; ?>
                        </div>
                    </header>

                    <div class="feasibility-content mt-4 rounded-lg py-7 sm:py-9">
                        <?php echo $prepared_content['content']; ?>
                    </div>

                    <?php
                    $related_ids = array_values(array_filter(array_map('absint', (array) get_post_meta($post_id, '_feasibility_related_ids', true))));
                    $related_args = [
                        'post_type'      => 'feasibility-study',
                        'post_status'    => 'publish',
                        'posts_per_page' => 4,
                        'post__not_in'   => [$post_id],
                    ];

                    if ($related_ids) {
                        $related_args['post__in'] = $related_ids;
                        $related_args['orderby'] = 'post__in';
                    } elseif ($terms && !is_wp_error($terms)) {
                        $related_args['tax_query'] = [[
                            'taxonomy' => 'feasibility-category',
                            'field'    => 'term_id',
                            'terms'    => wp_list_pluck($terms, 'term_id'),
                        ]];
                    }

                    ?>
                </article>

                <div class=" min-w-0" >
                    <?php istiqrar_feasibility_sidebar($prepared_content['headings']); ?>
                </div>
            </div>
        <?php endwhile; ?>


        <?php
        $related_query = new WP_Query($related_args);
        ?>
        <?php if ($related_query->have_posts()) : ?>
                <section class="mt-12">
                <div class="mb-6 flex items-center gap-2">
                    <div class="h-8 w-[6px] bg-istiqrar-green"></div>
                    <h2 class="text-xl font-bold text-istiqrar-green sm:text-2xl"><?php esc_html_e('دراسات ذات صلة', 'istiqrar'); ?></h2>
                </div>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-5 lg:grid-cols-4">
                    <?php while ($related_query->have_posts()) : $related_query->the_post(); ?>
                        <?php istiqrar_feasibility_card(get_the_ID(), true); ?>
                     <?php endwhile; ?>
                </div>
            </section>
        <?php endif; ?>
        <?php wp_reset_postdata(); ?>
    </div>
        
</main>
<?php get_footer(); ?>
