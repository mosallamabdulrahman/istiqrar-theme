<?php
/*
Template Name: المدونة | Blog
*/

if (!defined('ABSPATH')) exit;

$is_embedded_home = is_home();
if (!$is_embedded_home) {
    get_header();
}

$paged = max(1, get_query_var('paged') ?: get_query_var('page'));
$blog_query = $is_embedded_home ? $GLOBALS['wp_query'] : new WP_Query([
    'post_type'           => 'post',
    'post_status'         => 'publish',
    'posts_per_page'      => get_option('posts_per_page'),
    'paged'               => $paged,
    'ignore_sticky_posts' => false,
]);
?>

<main id="main-content" class="bg-istiqrar-body">
  <section class="bg-white px-4 hero-section">
    <div class="bs-container">
      <div class="mx-auto max-w-3xl text-center">
        <span class="inline-flex rounded-full bg-istiqrar-greenPale px-5 py-2 text-sm font-bold text-istiqrar-green shadow-sm"><?php esc_html_e('المدونة', 'istiqrar'); ?></span>
        <h1 class="mt-6 text-3xl font-bold leading-tight text-istiqrar-green sm:text-4xl md:text-5xl"><?php esc_html_e('أفكار ورؤى تساعدك على الاستثمار بوعي', 'istiqrar'); ?></h1>
        <p class="mx-auto mt-6 max-w-2xl text-base leading-8 text-slate-600 sm:text-lg"><?php esc_html_e('مقالات عملية عن دراسات الجدوى، التخطيط المالي، الاستثمار، وبناء المشاريع بثقة.', 'istiqrar'); ?></p>
      </div>
    </div>
  </section>

    <section class="py-12 max-w-full mx-auto px-3 sm:px-4 lg:px-6">
        <div class="grid grid-cols-1 gap-4 xl:grid-cols-[minmax(0,1fr)_360px]">
          <div class="">
          <?php if ($blog_query->have_posts()) : ?>
            <div class="grid gap-6 sm:grid-cols-2 sm:gap-4 lg:grid-cols-3">
              <?php while ($blog_query->have_posts()) : $blog_query->the_post(); ?>
                <?php $categories = get_the_category(); ?>
                <article class="group overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card transition hover:-translate-y-1 hover:shadow-xl">
                  <a class="block aspect-[16/10] overflow-hidden bg-istiqrar-greenPale" href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
                    <?php if (has_post_thumbnail()) : ?>
                      <?php the_post_thumbnail('istiqrar-card', ['class' => 'h-full w-full object-cover transition duration-500 group-hover:scale-105', 'loading' => 'lazy', 'decoding' => 'async']); ?>
                    <?php else : ?>
                      <span class="grid h-full w-full place-items-center text-5xl font-bold text-istiqrar-green/30"><?php echo esc_html(istiqrar_limit_text(get_the_title(), 1)); ?></span>
                    <?php endif; ?>
                  </a>
                  <div class="p-5 sm:p-6">
                    <div class="flex flex-wrap items-center gap-3 text-xs font-bold text-slate-500">
                      <?php if ($categories) : ?><a class="text-istiqrar-green hover:text-istiqrar-greenDark" href="<?php echo esc_url(get_category_link($categories[0])); ?>"><?php echo esc_html($categories[0]->name); ?></a><?php endif; ?>
                      <time datetime="<?php echo esc_attr(get_the_date(DATE_W3C)); ?>"><?php echo esc_html(get_the_date()); ?></time>
                    </div>
                    <h2 class="mt-3 text-xl font-bold leading-8 text-istiqrar-green">
                      <a class="hover:text-istiqrar-greenDark" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h2>
                    <p class="mt-3 text-sm leading-7 text-slate-600"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 24)); ?></p>
                    <a href="<?php the_permalink(); ?>" class="mt-5 inline-flex items-center gap-2 font-bold text-istiqrar-green hover:text-istiqrar-greenDark">
                      <?php esc_html_e('اقرأ المزيد', 'istiqrar'); ?>
                      <?php istiqrar_svg('arrow', 'h-4 w-4'); ?>
                    </a>
                  </div>
                </article>
              <?php endwhile; ?>
            </div>

            <div class="">
              <?php
              echo paginate_links([
                  'total'     => $blog_query->max_num_pages,
                  'current'   => $paged,
                  'prev_text' => __('السابق', 'istiqrar'),
                  'next_text' => __('التالي', 'istiqrar'),
              ]);
              ?>
            </div>
          <?php else : ?>
            <p class="rounded-xl bg-white p-8 text-center text-slate-600 shadow-card"><?php esc_html_e('لا توجد مقالات حالياً.', 'istiqrar'); ?></p>
          <?php endif; ?>
          </div>

        <div class="min-w-0">
        <?php if (function_exists('istiqrar_feasibility_sidebar')) : ?>
          <?php istiqrar_feasibility_sidebar(); ?>
        <?php else : ?>
          <aside class="min-w-0 space-y-6" aria-label="<?php esc_attr_e('الشريط الجانبي', 'istiqrar'); ?>"><?php dynamic_sidebar('sidebar-blog'); ?></aside>
        <?php endif; ?>
      </div>
    </div>
  </section>
</main>

<?php
if (!$is_embedded_home) {
    wp_reset_postdata();
    get_footer();
}
