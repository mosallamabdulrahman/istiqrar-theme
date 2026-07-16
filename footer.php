<?php
if (!defined('ABSPATH')) exit;

$phone = get_theme_mod('istiqrar_phone', '+201066555232');
$email = get_theme_mod('istiqrar_email', 'info@istiqrar.sa');
$wa_url = istiqrar_wa_url();
$year = date('Y');
$social_links = [
  ['icon' => 'facebook', 'url' => get_theme_mod('istiqrar_facebook', '#'), 'label' => 'Facebook'],
  ['icon' => 'x-social', 'url' => get_theme_mod('istiqrar_twitter', '#'), 'label' => 'X'],
  ['icon' => 'instagram', 'url' => get_theme_mod('istiqrar_instagram', '#'), 'label' => 'Instagram'],
  ['icon' => 'whatsapp', 'url' => $wa_url, 'label' => 'WhatsApp'],
  ['icon' => 'linkedin', 'url' => get_theme_mod('istiqrar_linkedin', '#'), 'label' => 'LinkedIn'],
];
$important_links = [
    'الفرص الاستثمارية' => home_url('/الفرص-الاستثمارية'),
    'الأسئلة الشائعة'   => home_url('/الأسئلة-الشائعة'),
    'آراء العملاء'      => home_url('#testimonials') 
];
$theme_uri = get_template_directory_uri();
$certificates = [
    ['NGMA', 'ngma.webp'],
    ['ISPIM', 'ispim.webp'],
    ['ESRA', 'esra.webp']
];
?>

<footer class="bs-footer-pattern flex justify-center bg-istiqrar-navy py-10 text-white sm:py-12 lg:py-14">
  <div class="bs-container px-5 sm:px-8 xl:px-0">
    <div class="grid grid-cols-1 gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-[1.35fr_.8fr_.9fr_.95fr_.8fr] xl:gap-x-10">
      <div class="min-w-0 sm:col-span-2 lg:col-span-1">
        <h3 class="bs-footer-title">نبذة عن الشركة</h3>
        <p class="mt-7 max-w-md text-base leading-8 text-white/85 sm:text-lg">
          استقرار هي شركة استشارات اقتصادية متخصصة في دراسات الجدوى والتحليل المالي، ودعم رواد الأعمال في تحويل الأفكار إلى مشروعات قابلة للنمو والاستدامة.
        </p>
      </div>
      <div class="min-w-0">
        <h3 class="bs-footer-title">خريطة الموقع</h3>
        <ul class="mt-8 space-y-4 text-lg font-bold text-white/85">
          <?php
          $menu_items = wp_get_nav_menu_items('خريطة الموقع');
          if ($menu_items) :
            foreach ($menu_items as $item) : ?>
              <li><a class="hover:text-istiqrar-greenLight text-[17px] font-semibold" href="<?php echo esc_url($item->url); ?>"><?php echo esc_html($item->title); ?></a></li>
            <?php endforeach;
          endif;
          ?>
        </ul>
      </div>
      <div class="min-w-0">
        <h3 class="bs-footer-title">روابط هامة</h3>
        <ul class="mt-8 space-y-4 text-lg font-bold text-white/85">
          <?php
          $important_menu_items = [];
          $locations = get_nav_menu_locations();
          if (isset($locations['footer-important'])) {
              $important_menu_items = wp_get_nav_menu_items($locations['footer-important']);
          }
          if (empty($important_menu_items) || is_wp_error($important_menu_items)) {
              $important_menu_items = wp_get_nav_menu_items('روابط هامة');
          }
          if (!empty($important_menu_items) && !is_wp_error($important_menu_items)) :
            foreach ($important_menu_items as $item) : ?>
              <li>
                <a class="hover:text-istiqrar-greenLight text-[17px] font-semibold" href="<?php echo esc_url($item->url); ?>">
                  <?php echo esc_html($item->title); ?>
                </a>
              </li>
            <?php endforeach;
          endif;
          ?>
        </ul>
      </div>

      <div class="min-w-0">
        <h3 class="bs-footer-title">عن استقرار</h3>
        <ul class="mt-8 space-y-4 text-lg font-bold text-white/85">
          <?php
          $about_menu_items = [];
          if (isset($locations['footer-about'])) {
              $about_menu_items = wp_get_nav_menu_items($locations['footer-about']);
          }
          if (empty($about_menu_items) || is_wp_error($about_menu_items)) {
              $about_menu_items = wp_get_nav_menu_items('عن استقرار');
          }
          if (!empty($about_menu_items) && !is_wp_error($about_menu_items)) :
            foreach ($about_menu_items as $item) : ?>
              <li>
                <a class="hover:text-istiqrar-greenLight text-[17px] font-semibold" href="<?php echo esc_url($item->url); ?>">
                  <?php echo esc_html($item->title); ?>
                </a>
              </li>
            <?php endforeach;
          endif;
          ?>
        </ul>
      </div>
      <div class="min-w-0 sm:max-w-xs">
        <h3 class="bs-footer-title">معتمد لدي</h3>
        <div class="mt-8 grid max-w-xs grid-cols-1 gap-5">
        <?php foreach ($certificates as $logo): ?>
            <div class="grid place-items-center rounded bg-white px-6 py-3 text-2xl font-bold text-istiqrar-green shadow-card">
                <img 
                    class="max-h-11 w-auto max-w-full"
                    src="<?php echo esc_url($theme_uri . '/assets/images/certificates/' . $logo[1]); ?>" 
                    alt="<?php echo esc_attr($logo[0]); ?>"
                    loading="lazy"
                    decoding="async"
                >
            </div>
        <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="mt-10 flex flex-col items-center justify-between gap-5 rounded-xl bg-istiqrar-green px-5 py-2 sm:px-6 lg:flex-row lg:gap-8">
        <div class="flex items-center gap-3" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>">
          <?php istiqrar_logo('w-24 lg:w-[6.5rem] h-full', '02'); ?>
        </div>
      <p class="min-w-0 text-center text-sm font-bold leading-7 text-white/85 sm:text-base">جميع الحقوق محفوظة © <?php echo esc_html($year); ?> لمؤسسة <?php bloginfo('name'); ?></p>
      <div class="flex flex-wrap items-center justify-center gap-3">
        <?php foreach ($social_links as $item): ?>
          <a href="<?php echo esc_url($item['url']); ?>" class="grid h-8 w-8 place-items-center rounded-full border border-white/40 text-white transition hover:border-white hover:bg-white hover:text-istiqrar-green" target="_blank" rel="noopener" aria-label="<?php echo esc_attr($item['label']); ?>">
            <?php istiqrar_svg($item['icon'], 'h-5 w-5'); ?>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</footer>

<div id="contact-popup" class="fixed inset-0 z-[90] hidden items-center justify-center bg-istiqrar-navy/70 p-4 opacity-0 backdrop-blur-sm transition-opacity duration-300" role="dialog" aria-modal="true" aria-labelledby="contact-popup-title" aria-hidden="true">
    <div class="relative max-h-[calc(100vh-2rem)] w-full max-w-2xl scale-95 rounded-2xl bg-white p-5 text-right shadow-2xl transition-transform duration-300 sm:p-8">
        
        <button type="button" class="close-popup-btn absolute left-4 top-4 grid h-10 w-10 place-items-center rounded-full text-istiqrar-muted transition hover:bg-istiqrar-greenPale hover:text-istiqrar-green" aria-label="<?php esc_attr_e('إغلاق نافذة التواصل', 'istiqrar'); ?>">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>

        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full text-istiqrar-green mb-4">
                <svg class="w-14 h-14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
            <div class="rounded-[20px] bg-istiqrar-greenPale px-4 py-1 w-fit mx-auto mb-2">
              <h3 id="contact-popup-title" class="font-bold text-istiqrar-green">احصل على خدماتنا الآن</h3>
            </div>
            <p class="text-[#45455D] font-semibold">تواصل معنا واطلب خدماتنا، وسيقوم فريقنا بالرد عليك سريعًا، لن يستغرق الأمر وقتًا طويلًا.</p>
        </div>

        <form data-ajax-form data-form-name="نافذة اطلب خدماتنا" class="space-y-4" novalidate>
            <input type="hidden" name="action" value="istiqrar_consultation">
            <?php istiqrar_forms_honeypot_field(); ?>
            <input type="text" name="name" required maxlength="160" autocomplete="name" placeholder="الاسم" class="w-full rounded-lg border-gray-200 bg-istiqrar-body p-3 text-right focus:border-istiqrar-green focus:ring-istiqrar-green">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-[1fr_3fr]">
                <input type="text" name="company" maxlength="160" autocomplete="country-name" placeholder="الدولة" class="w-full rounded-lg border-gray-200 bg-istiqrar-body p-3 text-right focus:border-istiqrar-green focus:ring-istiqrar-green">
                <input type="tel" name="phone" required maxlength="40" autocomplete="tel" inputmode="tel" placeholder="رقم الهاتف" class="w-full rounded-lg border-gray-200 bg-istiqrar-body p-3 text-right focus:border-istiqrar-green focus:ring-istiqrar-green">
            </div>
            <input type="email" name="email" maxlength="160" autocomplete="email" placeholder="البريد الإلكتروني" class="w-full rounded-lg border-gray-200 bg-istiqrar-body p-3 text-right focus:border-istiqrar-green focus:ring-istiqrar-green">
            <textarea name="message" maxlength="3000" placeholder="الرسالة" rows="4" class="w-full rounded-lg border-gray-200 bg-istiqrar-body p-3 text-right focus:border-istiqrar-green focus:ring-istiqrar-green"></textarea>
            <button type="submit" class="w-full bg-istiqrar-yellow hover:bg-yellow-500 text-istiqrar-ink font-bold py-3 rounded-lg transition-transform hover:scale-101">
                أرسل
            </button>
            <div data-form-message role="status" aria-live="polite" hidden></div>
        </form>
    </div>
</div>


<a href="<?php echo esc_url($wa_url); ?>" class="fixed bottom-6 left-6 z-50 grid h-16 w-16 place-items-center rounded-full bg-[#25d366] text-white shadow-2xl ring-4 ring-white" target="_blank" rel="noopener" aria-label="واتساب">
  <?php istiqrar_svg('whatsapp', 'h-9 w-9'); ?>
</a>

<button id="chatButton" class="fixed bottom-7 right-6 z-50 rounded-xl bg-istiqrar-green px-5 py-3 text-sm font-bold text-white shadow-xl transition-all duration-300 hover:scale-105 active:scale-95">
  اتصل بنا الآن
</button>

<div id="chatPromoBubble" class="fixed bottom-24 right-4 sm:right-6 z-50 flex items-start gap-1 w-[calc(100vw-2rem)] sm:max-w-[340px] opacity-0 translate-y-4 pointer-events-none transition-all duration-300" dir="ltr">
  <!-- Robot Avatar -->
  <div class="relative flex-shrink-0">
    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-istiqrar-green text-white shadow-lg border-2 border-white">
      <svg class="h-8 w-8 text-white" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
        <rect x="30" y="6" width="4" height="8" rx="2" fill="currentColor"/>
        <circle cx="32" cy="5" r="3" fill="currentColor"/>
        <rect x="10" y="24" width="4" height="12" rx="2" fill="currentColor" opacity="0.8"/>
        <rect x="50" y="24" width="4" height="12" rx="2" fill="currentColor" opacity="0.8"/>
        <rect x="14" y="14" width="36" height="28" rx="8" fill="currentColor"/>
        <rect x="18" y="18" width="28" height="20" rx="4" fill="#0a6b33"/>
        <circle cx="26" cy="28" r="3" fill="white"/>
        <circle cx="38" cy="28" r="3" fill="white"/>
        <path d="M28 34C28 34 30 36 32 36C34 36 36 34 36 34" stroke="white" stroke-width="2" stroke-linecap="round"/>
      </svg>
    </div>
  </div>

  <!-- Message Bubble -->
  <div class="relative flex flex-col bg-white rounded-2xl p-4 shadow-xl border border-slate-100 w-full cursor-pointer" id="promoBubbleContent" dir="rtl">
    <!-- Close Button -->
    <button type="button" id="closePromoBubble" class="absolute -top-2.5 -right-2.5 z-10 flex h-6 w-6 items-center justify-center rounded-full bg-white border border-slate-200 shadow text-slate-400 hover:text-slate-600 transition-colors" aria-label="إغلاق">
      <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
      </svg>
    </button>
    
    <div class="flex justify-end items-center gap-1.5 mb-1">
      <span class="text-base font-bold text-slate-800">ساهر</span>
      <span class="inline-block h-2.5 w-2.5 rounded-full bg-blue-500 animate-pulse"></span>
    </div>
    <p class="text-[13px] leading-relaxed text-slate-700 font-semibold mb-3 text-right">
      تواصل الان وأحصل علي خصم 15% بمناسبة طلبك الاول
    </p>
    <!-- Fake Reply Box -->
    <div class="flex items-center justify-between bg-slate-50 border border-slate-100 rounded-xl px-3 py-2 text-slate-400" dir="ltr">
      <span class="text-[11px] font-medium text-slate-400">Reply to ساهر...</span>
      <div class="flex items-center gap-1.5">
        <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="12" r="10" />
          <path d="M8 14s1.5 2 4 2 4-2 4-2" />
          <line x1="9" y1="9" x2="9.01" y2="9" />
          <line x1="15" y1="9" x2="15.01" y2="9" />
        </svg>
        <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48" />
        </svg>
      </div>
    </div>
  </div>
</div>

<div id="chatModal" class="fixed bottom-20 sm:bottom-24 right-4 sm:right-6 z-50 w-[calc(100vw-2rem)] sm:w-80 bg-white rounded-2xl shadow-2xl overflow-hidden opacity-0 pointer-events-none translate-y-4 scale-95 transition-all duration-300">
  <div class="flex items-center justify-between bg-green-600 p-4 text-white">
    <span class="font-bold">اتصل بنا الآن</span>
    <button type="button" id="closeChatBtn" class="text-white/80 hover:text-white transition-colors duration-200" aria-label="إغلاق">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
      </svg>
    </button>
  </div>
  
  <div id="messageContainer" class="p-4 space-y-4 h-60 overflow-y-auto"></div>

  <div id="inputArea" class="p-3 border-t">
    <div id="chatFormContainer"></div>
    <div id="userInputWrapper" class="flex gap-2 transition-all duration-300">
      <input type="text" id="userTextInput" placeholder="اكتب رسالتك..." class="flex-1 border rounded-lg p-2 text-sm outline-none">
      <button type="button" id="chatSendBtn" class="bg-green-600 text-white px-4 rounded-lg">إرسال</button>
    </div>
  </div>
</div>

<?php wp_footer(); ?>
</body>
</html>
