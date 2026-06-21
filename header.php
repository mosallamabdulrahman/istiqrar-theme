<?php
if (!defined('ABSPATH')) exit;

$phone = get_theme_mod('istiqrar_phone', '+201066555232');
$email = get_theme_mod('istiqrar_email', 'info@istiqrar.sa');
$wa_url = istiqrar_wa_url('مرحبًا، أريد الاستفسار عن خدماتكم.');
$social_links = [
  ['icon' => 'facebook',  'url' => get_theme_mod('istiqrar_facebook',  '#'), 'label' => 'Facebook'],
  ['icon' => 'x-social',  'url' => get_theme_mod('istiqrar_twitter',   '#'), 'label' => 'X'],
  ['icon' => 'instagram', 'url' => get_theme_mod('istiqrar_instagram', '#'), 'label' => 'Instagram'],
  ['icon' => 'whatsapp',  'url' => $wa_url,                                  'label' => 'WhatsApp'],
  ['icon' => 'linkedin',  'url' => get_theme_mod('istiqrar_linkedin',  '#'), 'label' => 'LinkedIn'],
];

$primary_menu       = wp_get_nav_menu_object('القائمه الرئيسية') ?: wp_get_nav_menu_object('القائمة الرئيسية');
$primary_menu_items = $primary_menu ? wp_get_nav_menu_items($primary_menu->term_id) : [];

$is_feasibility_archive_context = is_post_type_archive('feasibility-study') || is_tax('feasibility-category');
?>
<!doctype html>
<html <?php istiqrar_html_attrs(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php esc_html_e('تخط إلى المحتوى الرئيسي', 'istiqrar'); ?></a>

<header id="site-header" class="fixed inset-x-0 top-0 z-50 w-full transition-all duration-300">

  <?php /* Top bar */ ?>
  <div class="bg-[#073E1E]">
    <div class="bs-container flex h-10 items-center justify-between text-sm font-bold text-white">
      <div class="flex w-full items-center justify-between gap-5 lg:w-auto">
        <a class="flex items-center gap-2" href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>">
          <?php istiqrar_svg('phone', 'h-4 w-4'); ?>
          <?php echo esc_html($phone); ?>
        </a>
        <a class="hidden items-center gap-2 sm:flex" href="mailto:<?php echo esc_attr($email); ?>">
          <?php istiqrar_svg('mail', 'h-4 w-4'); ?>
          <?php echo esc_html($email); ?>
        </a>
      </div>
      <div class="hidden items-center gap-4 lg:flex" aria-label="روابط التواصل الاجتماعي">
        <?php foreach ($social_links as $item): ?>
          <a href="<?php echo esc_url($item['url']); ?>"
             class="flex h-6 w-6 items-center justify-center rounded-full p-1 text-white shadow-sm shadow-black/10 transition hover:bg-white hover:text-istiqrar-green"
             target="_blank" rel="noopener"
             aria-label="<?php echo esc_attr($item['label']); ?>">
            <?php istiqrar_svg($item['icon'], 'h-5 w-5'); ?>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <?php /* Main nav wrapper */ ?>
  <div id="header-nav-wrapper" class="relative bg-transparent">
    <div class="relative mx-auto w-full max-w-7xl px-3">
      <nav class="bs-container bs-header-shell flex items-center justify-between bg-white shadow-nav px-3 py-2 sm:px-6 lg:px-9"
           aria-label="القائمة الرئيسية">

        <a href="<?php echo esc_url(home_url('/')); ?>"
           class="flex items-center gap-3"
           aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>">
          <?php istiqrar_logo('w-24 lg:w-[6.5rem] h-full'); ?>
        </a>

        <?php if ($primary_menu_items): ?>
          <ul class="hidden items-center gap-9 text-[15px] font-bold text-istiqrar-green lg:flex">
            <?php foreach ($primary_menu_items as $item): ?>
              <li>
                <a class="transition hover:text-istiqrar-greenDark"
                   href="<?php echo esc_url($item->url); ?>">
                  <?php echo esc_html($item->title); ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <button id="open-popup-btn"
                type="button"
                class="bs-btn bs-btn-outline hidden rounded-full px-8 lg:inline-flex"
                aria-haspopup="dialog"
                aria-controls="contact-popup">
          اطلب خدماتنا
          <?php istiqrar_svg('phone', 'h-4 w-4'); ?>
        </button>

        <button id="menuToggle"
                class="grid h-12 w-12 place-items-center rounded-xl bg-istiqrar-greenPale text-istiqrar-green lg:hidden"
                type="button"
                aria-label="فتح القائمة"
                aria-controls="mobileMenu"
                aria-expanded="false">
          <?php istiqrar_svg('menu', 'h-8 w-8'); ?>
        </button>
      </nav>
    </div>
  </div>


  <div id="mobileMenuBackdrop"
       class="bs-mobile-backdrop fixed inset-0 z-[70] bg-istiqrar-navy/55 backdrop-blur-sm lg:hidden"
       hidden></div>


  <aside id="mobileMenu"
         class="bs-mobile-panel fixed inset-y-0 left-0 z-[80] flex w-[360px] max-w-[88vw] flex-col  bg-[#052f1b] px-6 py-6 text-white shadow-2xl ring-1 ring-white/10 lg:hidden"
         aria-label="قائمة الموبايل"
         aria-hidden="true">

    <div class="mb-6 flex items-center justify-between gap-4">
      <a href="<?php echo esc_url(home_url('/')); ?>"
         class="flex items-center gap-3"
         aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>">
        <?php istiqrar_logo('w-24 lg:w-[6.5rem] h-full', '02'); ?>
      </a>
      <button id="menuClose"
              class="grid h-11 w-11 place-items-center rounded-xl bg-white/10 text-white transition hover:bg-white hover:text-istiqrar-green"
              type="button"
              aria-label="إغلاق القائمة">
        <?php istiqrar_svg('x', 'h-6 w-6'); ?>
      </button>
    </div>

    <nav class="flex-1">
      <ul class="space-y-3 text-right">
        <?php foreach ($primary_menu_items as $index => $item): ?>
          <li>
            <a data-mobile-link
               class="block rounded-2xl px-5 py-4 text-lg font-bold transition <?php echo $index === 0 ? 'bg-white text-istiqrar-green' : 'text-white/90 hover:bg-white/10 hover:text-white'; ?>"
               href="<?php echo esc_url($item->url); ?>">
              <?php echo esc_html($item->title); ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>

    <div class="mt-8 border-t border-white/10 pt-6">
      <div class="mt-5 space-y-3 text-sm font-bold text-white/80">
        <a class="flex items-center gap-2"
           href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>">
          <?php istiqrar_svg('phone', 'h-4 w-4'); ?>
          <?php echo esc_html($phone); ?>
        </a>
        <a class="flex items-center gap-2"
           href="mailto:<?php echo esc_attr($email); ?>">
          <?php istiqrar_svg('mail', 'h-4 w-4'); ?>
          <?php echo esc_html($email); ?>
        </a>
      </div>
    </div>
  </aside>

</header>
