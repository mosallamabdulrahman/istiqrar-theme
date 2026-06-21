<?php
/*
Template Name: خدماتنا | Services
*/

if (!defined('ABSPATH')) exit;
get_header();

$services_query = new WP_Query([
    'post_type'      => 'service',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'orderby'        => ['menu_order' => 'ASC', 'date' => 'ASC'],
]);
?>

<main id="main-content" class="bg-istiqrar-body hero-section">
  <div class="bs-container text-center">
    <?php
    echo istiqrar_section_header(
      'خدماتنا',
      'حلول متكاملة لتطوير أعمالك',
      'نقدم مجموعة متكاملة من الخدمات الاستشارية المتخصصة لدعم المستثمرين ورواد الأعمال في مختلف مراحل المشروع.',
      [
        'wrapper_class'     => '',
        'badge_type'        => 'pill',
        'badge_class'       => 'bs-pill',
        'heading_tag'       => 'h1',
        'heading_class'     => 'bs-section-title mt-5',
        'line_class'        => 'bs-title-line',
        'description_class' => 'mx-auto mt-8 max-w-2xl text-base leading-8 text-slate-600 sm:text-lg',
      ]
    );
    ?>

    <?php if ($services_query->have_posts()) : ?>
      <div class="mt-14 grid gap-6 md:grid-cols-2 lg:grid-cols-3 lg:gap-8">
        <?php while ($services_query->have_posts()) : $services_query->the_post(); ?>
          <article class="bs-service-card flex min-w-0 flex-col text-right">
            <div class="mb-8 flex flex-1 flex-col gap-5">
              <span class="bs-icon-bubble"><?php istiqrar_service_icon(get_the_ID(), 'h-8 w-8'); ?></span>
              <div class="flex flex-col gap-4">
                <h2 class="text-lg font-bold leading-8 text-istiqrar-green sm:text-xl">
                  <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h2>
                <p class="text-sm leading-7 text-slate-600 sm:text-base"><?php echo esc_html(istiqrar_service_short_description(get_the_ID())); ?></p>
              </div>
            </div>
            <div class="border-t border-slate-200 pt-4">
              <a class="inline-flex items-center gap-2 text-sm font-bold text-istiqrar-green hover:text-istiqrar-greenDark" href="<?php the_permalink(); ?>">
                <?php esc_html_e('اطلع على التفاصيل', 'istiqrar'); ?>
                <?php istiqrar_svg('arrow', 'h-4 w-4'); ?>
              </a>
            </div>
          </article>
        <?php endwhile; wp_reset_postdata(); ?>
      </div>
    <?php else : ?>
      <p class="mt-14 rounded-xl bg-white p-8 text-slate-600 shadow-card"><?php esc_html_e('ستتم إضافة الخدمات قريبًا.', 'istiqrar'); ?></p>
    <?php endif; ?>
  </div>

  <section class="mt-16 text-center sm:mt-20">
    <div class="bs-container">
      <h2 class="text-2xl font-bold text-istiqrar-green sm:text-3xl">هل تحتاج إلى خدمة استشارية متخصصة؟</h2>
      <a href="<?php echo esc_url(home_url('/تواصل-معنا/')); ?>" class="bs-btn bs-btn-primary mt-7">
        احصل على استشارة مجانية <?php istiqrar_svg('whatsapp','h-5 w-5'); ?>
      </a>
    </div>
  </section>
</main>

<?php get_footer(); ?>
