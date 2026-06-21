<?php
if (!defined('ABSPATH')) exit;
get_header();

if (have_posts()) :
    while (have_posts()) :
        the_post();
        $post_id = get_the_ID();
        $components = istiqrar_service_components($post_id);
        $steps = istiqrar_service_steps($post_id);
        $description = trim(wp_strip_all_tags(get_the_content())) ? get_the_content() : istiqrar_service_short_description($post_id);
?>
<main id="main-content" class="bg-istiqrar-body">
  <section class="hero-section">
    <div class="bs-container">
      <?php
      echo istiqrar_section_header(
          'خدماتنا',
          sprintf(__('مكونات %s في استقرار', 'istiqrar'), get_the_title()),
          wp_strip_all_tags($description),
          [
              'wrapper_class' => 'mx-auto max-w-5xl text-center',
              'heading_tag' => 'h1',
              'heading_class' => 'text-2xl font-bold leading-tight text-istiqrar-green sm:text-3xl lg:text-4xl',
              'line_class' => 'mx-auto mb-6 mt-5 h-1 w-24 bg-istiqrar-green',
              'description_class' => 'mx-auto max-w-5xl text-sm leading-8 text-slate-700 sm:text-base',
          ]
      );
      ?>

      <div class="mt-10 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">
        <?php foreach ($components as $component) : ?>
          <article class="service-detail-card motion-card overflow-hidden rounded-lg border border-slate-200 border-t-[6px] border-t-istiqrar-green bg-white text-center shadow-card">
            <div class="service-detail-icon grid min-h-28 place-items-center rounded-b-[45%] bg-istiqrar-greenPale text-istiqrar-green sm:min-h-32">
              <?php
              $icon = $component['icon'] ?: istiqrar_service_default_svg('chart');
              $icon = preg_replace('/\sclass=(["\']).*?\1/i', '', $icon, 1);
              $icon = preg_replace('/<svg\b/', '<svg class="h-12 w-12"', $icon, 1);
              echo wp_kses($icon, istiqrar_service_allowed_svg_html());
              ?>
            </div>
            <div class="px-5 pb-7 pt-6 sm:px-7">
              <h2 class="text-lg font-bold leading-8 text-istiqrar-green"><?php echo esc_html($component['title']); ?></h2>
              <p class="mt-3 text-sm leading-7 text-slate-650"><?php echo esc_html($component['description']); ?></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="pb-14 sm:pb-20">
    <div class="bs-container grid grid-cols-1 items-start gap-7 lg:grid-cols-[minmax(0,1fr)_300px]">
      <div class="min-w-0">
        <?php
        echo istiqrar_section_header(
            '',
            'مراحل سير الخدمة في استقرار',
            'خطوات واضحة تضمن أفضل نتيجة',
            [
                'wrapper_class' => 'mb-8 text-center',
                'heading_class' => 'text-2xl font-bold text-istiqrar-green sm:text-3xl',
                'line_class' => 'mx-auto mb-5 mt-4 h-1 w-20 bg-istiqrar-green',
                'description_class' => 'text-base text-slate-600',
            ]
        );
        ?>

        <div class="space-y-3" data-service-accordion>
          <?php foreach ($steps as $index => $step) :
            $panel_id = 'service-step-' . $post_id . '-' . $index;
          ?>
            <article class="overflow-hidden rounded-lg border border-slate-200 bg-white" data-service-accordion-item>
              <button class="flex min-h-14 w-full items-center justify-between gap-4 px-5 py-4 text-right text-base font-bold text-istiqrar-green sm:text-lg" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr($panel_id); ?>" data-service-accordion-button>
                <span><?php echo esc_html($step['title']); ?></span>
                <span class="service-accordion-icon relative h-5 w-5 shrink-0" aria-hidden="true">
                  <svg class="service-plus absolute inset-0 h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                  <svg class="service-minus absolute inset-0 h-5 w-5 opacity-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M5 12h14"/></svg>
                </span>
              </button>
              <div id="<?php echo esc_attr($panel_id); ?>" class="service-accordion-panel overflow-hidden border-t border-slate-100" data-service-accordion-panel hidden>
                <div class="whitespace-pre-line px-5 py-5 text-sm leading-8 text-slate-700 sm:px-7 sm:text-base"><?php echo esc_html($step['description']); ?></div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>

      <aside class="overflow-hidden rounded-xl bg-white shadow-card lg:sticky lg:top-6" aria-label="<?php esc_attr_e('طلب الخدمة', 'istiqrar'); ?>">
        <h2 class="bg-istiqrar-green px-5 py-5 text-center text-xl font-bold text-white"><?php esc_html_e('اطلب خدماتنا الآن', 'istiqrar'); ?></h2>
        <div class="p-5">
          <?php istiqrar_feasibility_contact_form(get_the_title()); ?>
        </div>
      </aside>
    </div>
  </section>

  <section class="bg-istiqrar-green py-12 text-center text-white sm:py-14">
    <div class="bs-container">
      <h2 class="text-2xl font-bold sm:text-3xl"><?php esc_html_e('هل تحتاج إلى خدمة استشارية مخصصة؟', 'istiqrar'); ?></h2>
      <a href="<?php echo esc_url(istiqrar_wa_url('مرحبًا، أريد استشارة بخصوص خدمة ' . get_the_title())); ?>" class="mt-7 inline-flex items-center justify-center gap-2 rounded-lg bg-white px-7 py-3 font-bold text-istiqrar-green shadow-lg hover:bg-istiqrar-greenPale" target="_blank" rel="noopener">
        <?php istiqrar_svg('whatsapp', 'h-5 w-5'); ?>
        <?php esc_html_e('احصل على استشارة مجانية', 'istiqrar'); ?>
      </a>
    </div>
  </section>
</main>
<?php
    endwhile;
endif;
get_footer();
