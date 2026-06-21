<?php
/*
Template Name: الأسئلة الشائعة | FAQ
*/

if (!defined('ABSPATH')) exit;
get_header();

$faq_groups = function_exists('istiqrar_faq_frontend_groups') ? istiqrar_faq_frontend_groups() : [];
$phone = get_theme_mod('istiqrar_phone', '+201066555232');
$email = get_theme_mod('istiqrar_email', 'info@istiqrar.sa');
$tel_url = preg_replace('/[^0-9+]/', '', $phone);
?>

<main>
  <section class="pb-20 pt-36 sm:pb-28 sm:pt-40 md:pb-32 md:pt-48 flex items-center justify-center bg-istiqrar-green px-5 text-center text-white">
    <h1 class="text-xl font-bold leading-tight sm:text-2xl md:text-[32px]"><?php esc_html_e('الأسئلة الشائعة', 'istiqrar'); ?></h1>
  </section>

  <section class="bg-istiqrar-body py-14 sm:py-16 lg:py-20">
    <div data-faq-tabs class="mx-auto grid w-full max-w-[1600px] grid-cols-1 items-start gap-4 px-5 sm:px-8 lg:grid-cols-[280px_minmax(0,1fr)_340px] lg:gap-6 xl:gap-8">
      <?php if ($faq_groups): ?>
        <aside class="space-y-3" aria-label="<?php esc_attr_e('مواضيع الأسئلة الشائعة', 'istiqrar'); ?>">
          <?php foreach ($faq_groups as $index => $group): ?>
            <button
              class="faq-category-button block min-h-[58px] w-full rounded-md border border-istiqrar-green/30 bg-istiqrar-greenPale px-5 py-3 text-right text-base font-bold leading-7 text-istiqrar-green transition hover:border-istiqrar-green hover:bg-white lg:text-lg"
              type="button"
              data-faq-category-button="<?php echo esc_attr($group['id']); ?>"
              aria-controls="<?php echo esc_attr($group['id']); ?>"
              aria-selected="<?php echo $index === 0 ? 'true' : 'false'; ?>"
            >
              <?php echo esc_html($group['name']); ?>
            </button>
          <?php endforeach; ?>
        </aside>

        <section class="min-w-0">
          <?php foreach ($faq_groups as $index => $group): ?>
            <div
              id="<?php echo esc_attr($group['id']); ?>"
              data-faq-category-panel
              <?php echo $index === 0 ? '' : 'hidden'; ?>
            >
              <div class="space-y-3">
                <?php foreach ($group['items'] as $faq): ?>
                  <article data-faq-item class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    <button
                      data-faq-button
                      class="flex min-h-[66px] w-full items-center justify-between gap-5 px-5 py-4 text-right text-base font-medium leading-7 text-slate-800 sm:px-6 sm:text-lg"
                      type="button"
                      aria-expanded="false"
                    >
                      <span><?php echo esc_html($faq['question']); ?></span>
                      <span data-faq-mark class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-slate-50 text-xl font-bold text-istiqrar-green">
                        <svg class="icon-plus w-4 h-4 text-istiqrar-green" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" aria-hidden="true" focusable="false"><path d="M256 64c0-17.7-14.3-32-32-32s-32 14.3-32 32v160H32c-17.7 0-32 14.3-32 32s14.3 32 32 32h160v160c0 17.7 14.3 32 32 32s32-14.3 32-32V288h160c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V64z"/></svg>
                        <svg class="icon-minus w-4 h-4 hidden text-white" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" aria-hidden="true" focusable="false"><path d="M416 288H32c-17.7 0-32-14.3-32-32s14.3-32 32-32h384c17.7 0 32 14.3 32 32s-14.3 32-32 32z"/></svg>
                      </span>
                    </button>
                    <div data-faq-panel class="border-t border-slate-100 px-5 pb-6 pt-5 text-base leading-8 text-slate-700 sm:px-8 sm:pb-7 sm:text-lg sm:leading-9" hidden>
                      <?php echo wp_kses_post($faq['answer']); ?>
                    </div>
                  </article>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </section>
      <?php else: ?>
        <section class="rounded-xl bg-white p-8 text-center text-slate-600 shadow-card lg:col-span-2">
          <?php esc_html_e('لا توجد أسئلة شائعة حالياً. يمكنك إضافتها من لوحة التحكم > الأسئلة الشائعة > تنظيم الأسئلة.', 'istiqrar'); ?>
        </section>
      <?php endif; ?>

      <aside>
        <form data-ajax-form data-form-name="نموذج اطلب خدماتنا - الأسئلة الشائعة" class="overflow-hidden rounded-2xl bg-white shadow-card" novalidate>
          <input type="hidden" name="action" value="istiqrar_consultation">
          <?php istiqrar_forms_honeypot_field(); ?>
          <h2 class="bg-istiqrar-green px-5 py-5 text-center text-xl font-bold text-white sm:text-2xl"><?php esc_html_e('اطلب خدماتنا الآن', 'istiqrar'); ?></h2>

          <div class="space-y-4 p-5 sm:p-6">
            <label class="relative block">
              <span class="sr-only"><?php esc_html_e('الاسم', 'istiqrar'); ?></span>
              <input class="bs-input h-14 bg-white pl-4 pr-12 text-base" name="name" required autocomplete="name" placeholder="<?php esc_attr_e('الاسم', 'istiqrar'); ?>">
              <svg class="pointer-events-none absolute right-4 top-1/2 h-5 w-5 -translate-y-1/2 text-istiqrar-green" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10Zm0 2c-5 0-9 2.5-9 5.5V22h18v-2.5C21 16.5 17 14 12 14Z"/>
              </svg>
            </label>

            <label class="relative block">
              <span class="sr-only"><?php esc_html_e('رقم الهاتف', 'istiqrar'); ?></span>
              <input class="bs-input h-14 bg-white pl-4 pr-12 text-base text-right" type="tel" name="phone" required autocomplete="tel" inputmode="tel" placeholder="<?php esc_attr_e('رقم الهاتف', 'istiqrar'); ?>">
              <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-istiqrar-green">
                <?php istiqrar_svg('phone', 'h-5 w-5'); ?>
              </span>
            </label>

            <label class="relative block">
              <span class="sr-only"><?php esc_html_e('البريد الإلكتروني', 'istiqrar'); ?></span>
              <input class="bs-input h-14 bg-white pl-4 pr-12 text-base" type="email" name="email" autocomplete="email" placeholder="<?php esc_attr_e('الإيميل', 'istiqrar'); ?>">
              <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-istiqrar-green">
                <?php istiqrar_svg('mail', 'h-5 w-5'); ?>
              </span>
            </label>

            <label class="relative block">
              <span class="sr-only"><?php esc_html_e('الرسالة', 'istiqrar'); ?></span>
              <textarea class="bs-input min-h-[125px] resize-none bg-white py-4 pl-4 pr-12 text-base" name="message" required placeholder="<?php esc_attr_e('الرسالة', 'istiqrar'); ?>"></textarea>
              <svg class="pointer-events-none absolute right-4 top-4 h-5 w-5 text-istiqrar-green" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M12 3C6.5 3 2 6.8 2 11.5c0 2.3 1.1 4.4 2.9 5.9L4 21l4.2-1.8c1.2.4 2.5.7 3.8.7 5.5 0 10-3.8 10-8.5S17.5 3 12 3Zm-4 10a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Zm4 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Zm4 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Z"/>
              </svg>
            </label>

            <button class="inline-flex h-14 w-full items-center justify-center rounded-md bg-istiqrar-yellow px-5 text-lg font-bold text-istiqrar-ink transition hover:bg-[#f5a900] disabled:cursor-not-allowed disabled:opacity-70" type="submit">
              <?php esc_html_e('ارسل', 'istiqrar'); ?>
            </button>
            <div data-form-message hidden></div>

            <div class="space-y-2 pt-3 text-center text-base font-bold text-istiqrar-green">
              <a class="flex items-center justify-center gap-2 hover:text-istiqrar-greenDark" href="tel:<?php echo esc_attr($tel_url); ?>">
                <?php istiqrar_svg('phone', 'h-5 w-5'); ?>
                <?php echo esc_html($phone); ?>
              </a>
              <a class="flex items-center justify-center gap-2 break-all hover:text-istiqrar-greenDark" href="mailto:<?php echo esc_attr($email); ?>">
                <?php istiqrar_svg('mail', 'h-5 w-5'); ?>
                <?php echo esc_html($email); ?>
              </a>
            </div>
          </div>
        </form>
      </aside>
    </div>
  </section>
</main>

<?php get_footer(); ?>
