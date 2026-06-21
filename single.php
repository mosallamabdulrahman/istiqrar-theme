<?php
if (!defined('ABSPATH')) exit;
get_header();
?>
<main id="main-content" class="bg-istiqrar-body">
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <?php
    $post_id = get_the_ID();
    $prepared_content = function_exists('istiqrar_feasibility_prepare_content')
      ? istiqrar_feasibility_prepare_content(get_post_field('post_content', $post_id))
      : ['content' => apply_filters('the_content', get_post_field('post_content', $post_id)), 'headings' => []];
    $categories = get_the_category();
    $posts_page_id = (int) get_option('page_for_posts');
    $blog_url = $posts_page_id ? get_permalink($posts_page_id) : home_url('/blog/');
    ?>

    <section class="bg-white px-4 py-10 sm:py-14 lg:py-16">
      <div class="bs-container">
        <nav class="mb-6 flex flex-wrap items-center gap-2 text-sm font-bold text-slate-500" aria-label="<?php esc_attr_e('مسار الصفحة', 'istiqrar'); ?>">
          <a class="text-istiqrar-green hover:text-istiqrar-greenDark" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('الرئيسية', 'istiqrar'); ?></a>
          <span aria-hidden="true">/</span>
          <a class="text-istiqrar-green hover:text-istiqrar-greenDark" href="<?php echo esc_url($blog_url); ?>"><?php esc_html_e('المدونة', 'istiqrar'); ?></a>
          <?php if ($categories): ?>
            <span aria-hidden="true">/</span>
            <a class="text-istiqrar-green hover:text-istiqrar-greenDark" href="<?php echo esc_url(get_category_link($categories[0])); ?>"><?php echo esc_html($categories[0]->name); ?></a>
          <?php endif; ?>
        </nav>

        <div class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_360px]">
          <article class="min-w-0">
            <?php if (has_post_thumbnail()) : ?>
              <div class="mb-7 overflow-hidden rounded-xl shadow-card">
                <?php the_post_thumbnail('istiqrar-hero', ['class' => 'h-auto w-full object-cover', 'fetchpriority' => 'high', 'decoding' => 'async']); ?>
              </div>
            <?php endif; ?>

            <header class="mb-7">
              <div class="mb-4 flex flex-wrap items-center gap-3 text-sm font-bold text-slate-500">
                <?php if ($categories): ?><span class="rounded-full bg-istiqrar-greenPale px-4 py-1 text-istiqrar-green"><?php echo esc_html($categories[0]->name); ?></span><?php endif; ?>
                <time datetime="<?php echo esc_attr(get_the_date(DATE_W3C)); ?>"><?php echo esc_html(get_the_date()); ?></time>
                <span aria-hidden="true">/</span>
                <span><?php echo esc_html(get_the_author()); ?></span>
              </div>
              <h1 class="text-2xl font-bold leading-10 text-istiqrar-green sm:text-3xl sm:leading-[1.7] lg:text-4xl"><?php the_title(); ?></h1>
              <?php if (has_excerpt()): ?>
                <p class="mt-5 max-w-4xl text-lg leading-8 text-slate-600"><?php echo esc_html(get_the_excerpt()); ?></p>
              <?php endif; ?>
            </header>

            <div class="feasibility-content mt-4 rounded-lg bg-white py-7 sm:py-9">
              <?php echo $prepared_content['content']; ?>
            </div>

            <nav class="mt-10 grid gap-4 border-t border-slate-200 pt-6 sm:grid-cols-2" aria-label="<?php esc_attr_e('التنقل بين المقالات', 'istiqrar'); ?>">
              <div class="rounded-xl bg-white p-5 shadow-card"><?php previous_post_link('<span class="block text-sm font-bold text-slate-500">' . esc_html__('المقال السابق', 'istiqrar') . '</span>%link', '%title'); ?></div>
              <div class="rounded-xl bg-white p-5 text-left shadow-card"><?php next_post_link('<span class="block text-sm font-bold text-slate-500">' . esc_html__('المقال التالي', 'istiqrar') . '</span>%link', '%title'); ?></div>
            </nav>
          </article>

          <div class="min-w-0">
            <?php if (function_exists('istiqrar_feasibility_sidebar')) : ?>
              <?php istiqrar_feasibility_sidebar($prepared_content['headings']); ?>
            <?php else : ?>
              <aside class="min-w-0 space-y-6" aria-label="<?php esc_attr_e('الشريط الجانبي', 'istiqrar'); ?>"><?php dynamic_sidebar('sidebar-blog'); ?></aside>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </section>
  <?php endwhile; endif; ?>
</main>
<?php get_footer(); ?>
