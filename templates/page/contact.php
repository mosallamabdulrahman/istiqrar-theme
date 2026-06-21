<?php
/*
Template Name: تواصل معنا | Contact
*/

if (!defined('ABSPATH')) exit;
get_header();

$phone   = get_theme_mod('istiqrar_phone', '+201066555232');
$email   = get_theme_mod('istiqrar_email', 'info@istiqrar.sa');
$address = get_theme_mod('istiqrar_address', 'جيزان، المملكة العربية السعودية');

// إعدادات الهيدر من التخصيص
$badge = get_theme_mod('istiqrar_contact_page_badge', 'تواصل معنا');
$title = get_theme_mod('istiqrar_contact_page_title', 'نحن هنا لمساعدتك');
$desc  = get_theme_mod('istiqrar_contact_page_desc', 'لديك استفسار أو ترغب في معرفة المزيد عن خدماتنا؟ فريقنا متاح للإجابة على جميع أسئلتك.');

// إعدادات البطاقات من التخصيص
$phone_title   = get_theme_mod('istiqrar_contact_page_phone_title', 'اتصل بنا');
$email_title   = get_theme_mod('istiqrar_contact_page_email_title', 'البريد الإلكتروني');
$address_title = get_theme_mod('istiqrar_contact_page_address_title', 'العنوان');
$hours_title   = get_theme_mod('istiqrar_contact_page_hours_title', 'ساعات العمل');
$hours_line1   = get_theme_mod('istiqrar_contact_page_hours_line_1', 'الأحد - الخميس: 8 ص- 4: م');
$hours_line2   = get_theme_mod('istiqrar_contact_page_hours_line_2', 'الجمعة: مغلق');
$map_title     = get_theme_mod('istiqrar_contact_page_map_title', 'موقع استقرار');

// إعدادات النموذج من التخصيص
$form_title        = get_theme_mod('istiqrar_contact_form_title', 'أرسل رسالة');
$name_label        = get_theme_mod('istiqrar_contact_form_name_label', 'الاسم الكامل');
$name_placeholder  = get_theme_mod('istiqrar_contact_form_name_placeholder', 'ادخل اسمك بالكامل');
$email_label       = get_theme_mod('istiqrar_contact_form_email_label', 'البريد الإلكتروني');
$phone_label       = get_theme_mod('istiqrar_contact_form_phone_label', 'رقم الهاتف');
$phone_placeholder = get_theme_mod('istiqrar_contact_form_phone_placeholder', '966xxxxxxxx');
$service_label     = get_theme_mod('istiqrar_contact_form_service_label', 'الخدمة المطلوبة');
$service_default   = get_theme_mod('istiqrar_contact_form_service_placeholder', 'اختر الخدمة');
$msg_label         = get_theme_mod('istiqrar_contact_form_message_label', 'رسالتك');
$msg_placeholder   = get_theme_mod('istiqrar_contact_form_message_placeholder', 'اكتب رسالتك هنا...');
$submit_text       = get_theme_mod('istiqrar_contact_form_submit', 'إرسال الرسالة');

// قائمة الخدمات من الريبيتر
$services_json = get_theme_mod('istiqrar_contact_form_services');
$services_list = json_decode($services_json, true) ?: [];

$map_url = 'https://www.google.com/maps?q=' . rawurlencode($address) . '&z=15&output=embed';
$tel_url = preg_replace('/[^0-9+]/', '', $phone);

$contact_cards = [
  [
    'title' => $phone_title,
    'icon'  => 'phone',
    'lines' => [
      ['text' => $phone, 'url' => 'tel:' . $tel_url],
    ],
  ],
  [
    'title' => $email_title,
    'icon'  => 'mail',
    'lines' => [
      ['text' => $email, 'url' => 'mailto:' . $email],
    ],
  ],
  [
    'title' => $address_title,
    'icon'  => 'target',
    'lines' => [
      ['text' => $address, 'url' => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($address)],
    ],
  ],
  [
    'title' => $hours_title,
    'icon'  => 'doc',
    'lines' => [
      ['text' => $hours_line1, 'url' => ''],
      ['text' => $hours_line2, 'url' => ''],
    ],
  ],
];
?>

<main class="overflow-hidden bg-istiqrar-body hero-section">
  <div class="mx-auto w-full max-w-[1320px] px-5 sm:px-8 lg:px-10">
    <?php
    echo istiqrar_section_header(
      $badge,
      $title,
      $desc,
      [
        'wrapper_class'     => 'mx-auto mb-12 max-w-3xl text-center sm:mb-14',
        'badge_type'        => 'pill',
        'badge_class'       => 'inline-flex rounded-full bg-istiqrar-greenPale px-5 py-2 text-sm font-bold text-istiqrar-green shadow-sm',
        'heading_tag'       => 'h1',
        'heading_class'     => 'mt-8 text-3xl font-bold leading-tight text-istiqrar-green sm:text-4xl md:text-5xl',
        'line_class'        => 'mx-auto mt-4 h-1 w-24 rounded-full bg-istiqrar-green',
        'description_class' => 'mx-auto mt-8 max-w-3xl text-base leading-8 text-slate-650 sm:text-lg',
      ]
    );
    ?>

    <div class="grid items-start gap-8 lg:grid-cols-[.98fr_1.04fr] lg:gap-6 xl:gap-8" dir="ltr">
      <div class="min-w-0" dir="rtl">
        <div class="h-[300px] overflow-hidden rounded-xl bg-istiqrar-greenPale shadow-card sm:h-[340px] lg:h-[330px]">
          <iframe
            class="h-full w-full border-0"
            src="<?php echo esc_url($map_url); ?>"
            title="<?php echo esc_attr($map_title . ' - ' . $address); ?>"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            allowfullscreen
          ></iframe>
        </div>

        <div class="mt-6 grid gap-5 sm:grid-cols-2">
          <?php foreach ($contact_cards as $card): ?>
            <article class="flex gap-5 rounded-xl border border-slate-100 bg-white py-4 px-4 shadow-card sm:py-6">
              <span class="grid h-12 w-12 shrink-0 place-items-center rounded-lg bg-istiqrar-greenPale text-istiqrar-green">
                <?php istiqrar_svg($card['icon'], 'h-6 w-6'); ?>
              </span>
              <div class="min-w-0 pt-1">
                <h2 class="text-lg font-bold leading-8 text-istiqrar-green sm:text-xl">
                  <?php echo esc_html($card['title']); ?>
                </h2>
                <div class="mt-3 space-y-1 text-base font-medium leading-8 text-istiqrar-greenDark">
                  <?php foreach ($card['lines'] as $line): ?>
                    <?php if ($line['url'] !== ''): ?>
                      <a class="block break-words hover:text-istiqrar-green" href="<?php echo esc_url($line['url']); ?>"<?php echo str_starts_with($line['url'], 'http') ? ' target="_blank" rel="noopener"' : ''; ?>>
                        <?php echo esc_html($line['text']); ?>
                      </a>
                    <?php else: ?>
                      <p><?php echo esc_html($line['text']); ?></p>
                    <?php endif; ?>
                  <?php endforeach; ?>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>

      <form data-ajax-form data-form-name="نموذج التواصل - صفحة تواصل معنا" class="relative min-w-0 overflow-hidden rounded-2xl bg-white px-6 py-8 shadow-soft sm:px-8 sm:py-10 lg:min-h-[726px] lg:px-10 lg:py-12 xl:px-12" dir="rtl" novalidate>
        <input type="hidden" name="action" value="istiqrar_consultation">
        <?php istiqrar_forms_honeypot_field(); ?>
        <span class="pointer-events-none absolute left-0 top-0 h-24 w-24 rounded-br-[34px] bg-istiqrar-green/85 sm:h-28 sm:w-28"></span>

        <h2 class="relative z-10 mb-14 flex items-center justify-start gap-3 text-2xl font-bold text-istiqrar-green sm:text-3xl">
          <?php istiqrar_svg('mail', 'h-7 w-7 sm:h-8 sm:w-8'); ?>
          <?php echo esc_html($form_title); ?>
        </h2>

        <div class="grid gap-x-4 gap-y-5 md:grid-cols-2">
          <label class="block">
            <span class="mb-2 block text-sm font-bold text-slate-650">
              <?php echo esc_html($name_label); ?> <span class="text-red-600">*</span>
            </span>
            <span class="relative block">
              <input class="bs-input h-14 bg-slate-50 pl-4 pr-12 text-base" name="name" required autocomplete="name" placeholder="<?php echo esc_attr($name_placeholder); ?>">
              <svg class="pointer-events-none absolute right-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10Zm0 2c-5 0-9 2.5-9 5.5V22h18v-2.5C21 16.5 17 14 12 14Z"/>
              </svg>
            </span>
          </label>

          <label class="block">
            <span class="mb-2 block text-sm font-bold text-slate-650">
              <?php echo esc_html($email_label); ?> <span class="text-red-600">*</span>
            </span>
            <span class="relative block">
              <input class="bs-input h-14 bg-slate-50 pl-4 pr-12 text-base" type="email" name="email" required autocomplete="email" placeholder="<?php echo esc_attr($email); ?>">
              <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-slate-400">
                <?php istiqrar_svg('mail', 'h-5 w-5'); ?>
              </span>
            </span>
          </label>

          <label class="block md:col-span-2">
            <span class="mb-2 block text-sm font-bold text-slate-650">
              <?php echo esc_html($phone_label); ?> <span class="text-red-600">*</span>
            </span>
            <span class="relative block">
              <input class="bs-input h-14 bg-slate-50 pl-4 pr-12 text-base text-right" type="tel" name="phone" required autocomplete="tel" inputmode="tel" placeholder="<?php echo esc_attr($phone_placeholder); ?>">
              <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-slate-400">
                <?php istiqrar_svg('phone', 'h-5 w-5'); ?>
              </span>
            </span>
          </label>

          <label class="block md:col-span-2">
            <span class="mb-2 block text-sm font-bold text-slate-650">
              <?php echo esc_html($service_label); ?> <span class="text-red-600">*</span>
            </span>
            <select class="bs-input h-14 bg-slate-50 px-4 text-base" name="service" required>
              <option value=""><?php echo esc_html($service_default); ?></option>
              <?php if (!empty($services_list)) : foreach ($services_list as $s) : ?>
                <option><?php echo esc_html($s['label']); ?></option>
              <?php endforeach; endif; ?>
            </select>
          </label>

          <label class="block md:col-span-2">
            <span class="mb-2 block text-sm font-bold text-slate-650">
              <?php echo esc_html($msg_label); ?> <span class="text-red-600">*</span>
            </span>
            <span class="relative block">
              <textarea class="bs-input min-h-[150px] resize-none bg-slate-50 py-4 pl-4 pr-12 text-base" name="message" required placeholder="<?php echo esc_attr($msg_placeholder); ?>"></textarea>
              <svg class="pointer-events-none absolute right-4 top-4 h-5 w-5 text-slate-400" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M12 3C6.5 3 2 6.8 2 11.5c0 2.3 1.1 4.4 2.9 5.9L4 21l4.2-1.8c1.2.4 2.5.7 3.8.7 5.5 0 10-3.8 10-8.5S17.5 3 12 3Zm-4 10a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Zm4 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Zm4 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Z"/>
              </svg>
            </span>
          </label>
        </div>

        <button class="mt-7 inline-flex h-14 w-full items-center justify-center gap-3 rounded-lg bg-istiqrar-green px-6 text-base font-bold text-white shadow-lg transition hover:bg-istiqrar-greenDark disabled:cursor-not-allowed disabled:opacity-70 sm:text-lg" type="submit">
          <?php echo esc_html($submit_text); ?>
          <?php istiqrar_svg('arrow', 'h-5 w-5'); ?>
        </button>
        <div data-form-message hidden></div>
      </form>
    </div>
  </div>
</main>

<?php get_footer(); ?>
