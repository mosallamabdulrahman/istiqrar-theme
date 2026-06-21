<?php
/**
 * Shared feasibility archive layout.
 *
 * Variables: $feasibility_query, $feasibility_title, $feasibility_subtitle.
 *
 * @package istiqrar
 */
if (!defined('ABSPATH')) exit;

$initial_count = (int) $feasibility_query->post_count;
$total_count = (int) $feasibility_query->found_posts;
$term_id = is_tax('feasibility-category') ? get_queried_object_id() : 0;
$is_category_archive = (bool) $term_id;
?>
<main id="main-content">
    <section class="feasibility-archive-hero flex min-h-[320px] text-center text-white sm:min-h-[360px] lg:min-h-[410px]">
        <div class="relative z-10 mx-auto flex max-w-7xl flex-col items-center justify-center px-4 pt-20">
            <h1 class="text-2xl font-bold leading-tight sm:text-4xl lg:text-5xl"><?php echo esc_html($feasibility_title); ?></h1>
            <nav class="mt-5 flex items-center justify-center gap-2 text-sm font-bold sm:text-base" aria-label="<?php esc_attr_e('مسار الصفحة', 'istiqrar'); ?>">
                <a class="text-white hover:text-istiqrar-greenPale text-sm" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('الرئيسية', 'istiqrar'); ?></a>
                <span class="text-white/70">/</span>
                <?php if ($is_category_archive) : ?>
                    <a class="text-white hover:text-istiqrar-greenPale text-sm" href="<?php echo esc_url(istiqrar_feasibility_archive_url()); ?>"><?php esc_html_e('دراسات الجدوى', 'istiqrar'); ?></a>
                    <span class="text-white/70">/</span>
                <?php endif; ?>
                <span class="text-istiqrar-yellow text-sm"><?php echo esc_html($feasibility_title); ?></span>
            </nav>
        </div>
    </section>

    <section class="py-12">
        <div class="max-w-full mx-auto px-3 sm:px-4 lg:px-6">
            <div class="grid grid-cols-1 gap-4 xl:grid-cols-[minmax(0,1fr)_360px]">
                <section class="min-w-0">
                    <?php if ($feasibility_query->have_posts()) : ?>
                        <div id="feasibilityStudiesGrid" class="grid gap-3 sm:grid-cols-2 sm:gap-4 lg:grid-cols-3">
                            <?php while ($feasibility_query->have_posts()) : $feasibility_query->the_post(); ?>
                                <?php istiqrar_feasibility_card(get_the_ID()); ?>
                            <?php endwhile; ?>
                        </div>

                        <?php if ($total_count > $initial_count) : ?>
                            <div class="mt-10 flex justify-center">
                                <button
                                    id="feasibilityLoadMore"
                                    class="inline-flex min-h-12 items-center justify-center gap-3 rounded-lg bg-istiqrar-green px-9 py-3 text-base font-bold text-white shadow-lg shadow-istiqrar-green/20 transition hover:-translate-y-0.5 hover:bg-istiqrar-greenDark disabled:cursor-wait disabled:opacity-70"
                                    type="button"
                                    data-offset="<?php echo esc_attr($initial_count); ?>"
                                    data-term="<?php echo esc_attr($term_id); ?>"
                                >
                                    <span data-load-more-label><?php esc_html_e('المزيد', 'istiqrar'); ?></span>
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M12 5v14M5 12l7 7 7-7"/>
                                    </svg>
                                </button>
                            </div>
                        <?php endif; ?>
                    <?php else : ?>
                        <div class="rounded-lg border border-slate-200 bg-white p-10 text-center shadow-card">
                            <h2 class="text-xl font-bold text-istiqrar-green"><?php esc_html_e('لا توجد دراسات منشورة حالياً', 'istiqrar'); ?></h2>
                            <p class="mt-3 text-sm text-slate-600"><?php esc_html_e('سيتم إضافة دراسات جديدة قريباً.', 'istiqrar'); ?></p>
                        </div>
                    <?php endif; ?>
                </section>

                <div class="">
                    <?php istiqrar_feasibility_sidebar(); ?>
                </div>
            </div>
        </div>
    </section>
</main>
