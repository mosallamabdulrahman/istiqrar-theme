<?php
$istiqrar_page_slug = get_post_field('post_name', get_queried_object_id());
$istiqrar_page_templates = [
  'about' => 'templates/page/about.php',
  'contact' => 'templates/page/contact.php',
  'services' => 'templates/page/services.php',
  'feasibility' => 'templates/page/feasibility.php',
  'feasibility-studies' => 'templates/page/feasibility.php',
  'faq' => 'templates/page/faq.php',
  'blog' => 'templates/page/blog.php',
  'request-consultation' => 'templates/page/request.php',
  'request' => 'templates/page/request.php',
  'privacy-policy' => 'templates/page/privacy-policy.php',
  'سياسة-الخصوصية' => 'templates/page/privacy-policy.php',
];

if (isset($istiqrar_page_templates[$istiqrar_page_slug])) {
  $istiqrar_template = locate_template($istiqrar_page_templates[$istiqrar_page_slug]);
  if ($istiqrar_template) {
    include $istiqrar_template;
    return;
  }
}
?>
<?php get_header(); ?>
<main id="main-content" class="bg-istiqrar-body py-12 sm:py-16 lg:py-20">
  <div class="bs-container max-w-4xl">
    <?php if (have_posts()): while (have_posts()): the_post(); ?>
      <article class="rounded-2xl bg-white p-5 shadow-card sm:p-8 md:p-12">
        <h1 class="mb-8 text-3xl font-bold leading-tight text-istiqrar-green sm:text-4xl"><?php the_title(); ?></h1>
        <div class="entry-content"><?php the_content(); ?></div>
      </article>
    <?php endwhile; endif; ?>
  </div>
</main>
<?php get_footer(); ?>
