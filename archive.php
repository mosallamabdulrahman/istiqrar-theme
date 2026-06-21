<?php
if (!defined('ABSPATH')) exit;
get_header();
?>
<main id="main-content" class="bg-istiqrar-body">
  <section class="bg-istiqrar-green px-4 py-16 text-center text-white sm:py-20">
    <div class="bs-container">
      <?php istiqrar_breadcrumbs(); ?>
      <h1 class="mt-4 text-3xl font-bold leading-tight sm:text-4xl"><?php the_archive_title(); ?></h1>
      <?php if (get_the_archive_description()) : ?>
        <div class="mx-auto mt-4 max-w-2xl text-base leading-8 text-white/85"><?php the_archive_description(); ?></div>
      <?php endif; ?>
    </div>
  </section>

  <section class="py-12 sm:py-16">
    <div class="bs-container grid min-w-0 grid-cols-1 gap-8 lg:grid-cols-[minmax(0,1fr)_320px]">
      <div class="min-w-0">
        <?php if (have_posts()) : ?>
          <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <?php while (have_posts()) : the_post(); ?>
              <article class="motion-card overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card">
                <?php if (has_post_thumbnail()) : ?>
                  <a class="block aspect-[16/10] overflow-hidden" href="<?php the_permalink(); ?>">
                    <?php the_post_thumbnail('istiqrar-card', ['class' => 'h-full w-full object-cover', 'loading' => 'lazy', 'decoding' => 'async']); ?>
                  </a>
                <?php endif; ?>
                <div class="p-5 sm:p-6">
                  <div class="flex flex-wrap items-center gap-3 text-xs font-bold text-slate-500">
                    <?php $categories = get_the_category(); ?>
                    <?php if ($categories) : ?><span class="text-istiqrar-green"><?php echo esc_html($categories[0]->name); ?></span><?php endif; ?>
                    <time datetime="<?php echo esc_attr(get_the_date(DATE_W3C)); ?>"><?php echo esc_html(get_the_date()); ?></time>
                  </div>
                  <h2 class="mt-3 text-xl font-bold leading-8 text-istiqrar-green">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                  </h2>
                  <p class="mt-3 text-sm leading-7 text-slate-600"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 22)); ?></p>
                  <a href="<?php the_permalink(); ?>" class="mt-5 inline-flex font-bold text-istiqrar-green hover:text-istiqrar-greenDark"><?php esc_html_e('اقرأ المزيد', 'istiqrar'); ?></a>
                </div>
              </article>
            <?php endwhile; ?>
          </div>
          <div class="mt-10"><?php the_posts_pagination(['mid_size' => 2, 'prev_text' => 'السابق', 'next_text' => 'التالي']); ?></div>
        <?php else : ?>
          <p class="rounded-xl bg-white p-8 text-center text-slate-600 shadow-card"><?php esc_html_e('لا توجد مقالات.', 'istiqrar'); ?></p>
        <?php endif; ?>
      </div>
      <aside class="min-w-0 space-y-6" aria-label="<?php esc_attr_e('الشريط الجانبي', 'istiqrar'); ?>"><?php dynamic_sidebar('sidebar-blog'); ?></aside>
    </div>
  </section>
</main>
<?php get_footer(); ?>
