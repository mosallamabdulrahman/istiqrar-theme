<?php
if (!defined('ABSPATH')) exit;
get_header();
?>
<main id="main-content" class="grid min-h-[65vh] place-items-center bg-istiqrar-body px-4 py-16 text-center">
  <div class="max-w-xl hero-section">
    <p class="text-7xl font-extrabold leading-none text-istiqrar-green sm:text-8xl">404</p>
    <h1 class="mt-6 text-2xl font-bold text-istiqrar-ink sm:text-3xl"><?php esc_html_e('الصفحة غير موجودة', 'istiqrar'); ?></h1>
    <p class="mx-auto mt-4 max-w-md text-base leading-8 text-slate-600"><?php esc_html_e('الصفحة التي تبحث عنها غير موجودة أو تم نقلها.', 'istiqrar'); ?></p>
    <a href="<?php echo esc_url(home_url('/')); ?>" class="bs-btn bs-btn-primary mt-7"><?php esc_html_e('العودة للرئيسية', 'istiqrar'); ?></a>
  </div>
</main>
<?php get_footer(); ?>
