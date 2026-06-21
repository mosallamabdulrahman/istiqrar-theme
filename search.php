<?php
if (!defined('ABSPATH')) exit;
get_header();
?>
<main id="main-content" class="bg-istiqrar-body">
  <section class="bg-istiqrar-green px-4 py-16 text-center text-white sm:py-20">
    <div class="bs-container">
      <h1 class="text-2xl font-bold leading-tight sm:text-4xl">
        <?php printf(esc_html__('نتائج البحث عن: %s', 'istiqrar'), '<span class="text-istiqrar-yellow">' . esc_html(get_search_query()) . '</span>'); ?>
      </h1>
    </div>
  </section>

  <section class="py-12 sm:py-16">
    <div class="bs-container grid min-w-0 grid-cols-1 gap-8 lg:grid-cols-[minmax(0,1fr)_320px]">
      <div class="min-w-0 space-y-5">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
          <article class="motion-card rounded-xl border border-slate-200 bg-white p-5 shadow-card sm:p-7">
            <h2 class="text-xl font-bold leading-8 text-istiqrar-green"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            <p class="mt-3 text-sm leading-7 text-slate-600"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 24)); ?></p>
            <a href="<?php the_permalink(); ?>" class="mt-4 inline-flex font-bold text-istiqrar-green hover:text-istiqrar-greenDark"><?php esc_html_e('اقرأ المزيد', 'istiqrar'); ?></a>
          </article>
        <?php endwhile; ?>
          <div class="pt-5"><?php the_posts_pagination(['mid_size' => 2, 'prev_text' => 'السابق', 'next_text' => 'التالي']); ?></div>
        <?php else : ?>
          <p class="rounded-xl bg-white p-8 text-center text-slate-600 shadow-card"><?php esc_html_e('لا توجد نتائج مطابقة.', 'istiqrar'); ?></p>
        <?php endif; ?>
      </div>
      <aside class="min-w-0 space-y-6" aria-label="<?php esc_attr_e('الشريط الجانبي', 'istiqrar'); ?>"><?php dynamic_sidebar('sidebar-blog'); ?></aside>
    </div>
  </section>
</main>
<?php get_footer(); ?>
