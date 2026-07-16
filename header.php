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

$menu_tree = [];
if ($primary_menu_items) {
    $menu_by_id = [];
    foreach ($primary_menu_items as $item) {
        $item->children = [];
        $menu_by_id[$item->ID] = $item;
    }
    foreach ($primary_menu_items as $item) {
        $parent_id = $item->menu_item_parent;
        if ($parent_id && $parent_id !== '0' && isset($menu_by_id[$parent_id])) {
            $menu_by_id[$parent_id]->children[] = $item;
        } else {
            $menu_tree[] = $item;
        }
    }
}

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
        <a class="flex items-center gap-2" href="mailto:<?php echo esc_attr($email); ?>">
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

        <?php if (!empty($menu_tree)): ?>
          <ul class="hidden items-center gap-9 text-base font-bold text-istiqrar-green lg:flex">
            <?php foreach ($menu_tree as $item): ?>
              <?php if (empty($item->children)): ?>
                <li>
                  <a class="transition hover:text-istiqrar-greenDark"
                     href="<?php echo esc_url($item->url); ?>">
                    <?php echo esc_html($item->title); ?>
                  </a>
                </li>
              <?php else: ?>
                <li class="relative group py-2">
                  <a class="flex items-center gap-1 transition hover:text-istiqrar-greenDark"
                     href="<?php echo esc_url($item->url); ?>">
                    <?php echo esc_html($item->title); ?>
                    <svg class="h-3.5 w-3.5 transition-transform duration-200 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path>
                    </svg>
                  </a>
                  <!-- Submenu Dropdown -->
                  <ul class="absolute right-0 top-full mt-2 w-56 rounded-xl border border-slate-100 bg-white p-2 shadow-card invisible opacity-0 translate-y-2 group-hover:visible group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300 z-50">
                    <?php foreach ($item->children as $child) : ?>
                      <li>
                        <a class="block rounded-lg px-4 py-2.5 text-base font-bold text-slate-700 hover:bg-istiqrar-greenPale hover:text-istiqrar-green transition duration-200"
                           href="<?php echo esc_url($child->url); ?>">
                          <?php echo esc_html($child->title); ?>
                        </a>
                      </li>
                    <?php endforeach; ?>
                  </ul>
                </li>
              <?php endif; ?>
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

    <nav class="flex-1 overflow-y-auto pr-1">
      <ul class="space-y-3 text-right">
        <?php if (!empty($menu_tree)): ?>
          <?php foreach ($menu_tree as $index => $item): ?>
            <?php if (empty($item->children)): ?>
              <li>
                <a data-mobile-link
                   class="block rounded-2xl px-5 py-4 text-lg font-bold transition <?php echo $index === 0 ? 'bg-white text-istiqrar-green' : 'text-white/90 hover:bg-white/10 hover:text-white'; ?>"
                   href="<?php echo esc_url($item->url); ?>">
                  <?php echo esc_html($item->title); ?>
                </a>
              </li>
            <?php else: ?>
              <li class="mobile-menu-item-with-children">
                <div class="flex items-center justify-between rounded-2xl px-5 py-4 transition text-white/90 hover:bg-white/10 hover:text-white">
                  <a class="parent-link text-lg font-bold flex-1" href="<?php echo esc_url($item->url); ?>">
                    <?php echo esc_html($item->title); ?>
                  </a>
                  <button type="button" class="submenu-toggle p-2 -m-2 focus:outline-none" aria-expanded="false" aria-label="<?php esc_attr_e('فتح القائمة الفرعية', 'istiqrar'); ?>">
                    <svg class="h-5 w-5 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                  </button>
                </div>
                <!-- Mobile Submenu -->
                <ul class="submenu-list hidden pr-6 pl-4 space-y-2 mt-1 transition-all duration-300">
                  <?php foreach ($item->children as $child) : ?>
                    <li>
                      <a data-mobile-link
                         class="block rounded-xl px-4 py-3 text-base font-bold text-white/80 hover:bg-white/10 hover:text-white transition duration-200"
                         href="<?php echo esc_url($child->url); ?>">
                        <?php echo esc_html($child->title); ?>
                      </a>
                    </li>
                  <?php endforeach; ?>
                </ul>
              </li>
            <?php endif; ?>
          <?php endforeach; ?>
        <?php endif; ?>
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
