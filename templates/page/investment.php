<?php
/*
Template Name: الفرص الاستثمارية | Investment
*/

if (!defined('ABSPATH')) exit;
get_header();

$sectors = get_terms([
    'taxonomy'   => 'investment-sector',
    'hide_empty' => false,
    'orderby'    => 'name',
    'order'      => 'ASC',
]);
?>

<main id="main-content" class="min-h-screen bg-istiqrar-body overflow-x-hidden">

  <!-- ════════════════════════════════════════════════════════════════
       SINGLE SECTION: Hero + Filter + Results (all-in-one)
       ════════════════════════════════════════════════════════════════ -->
  <section class="iv-hero relative overflow-hidden hero-section" aria-label="الفرص الاستثمارية">
    <!-- Decorative Background -->
    <div class="iv-hero-bg" aria-hidden="true"></div>
    <div class="iv-hero-dots" aria-hidden="true"></div>

    <div class="bs-container relative z-10">

      <!-- ═══ HERO HEADER ═══ -->
      <div class="text-center">
        <div class="iv-badge inline-flex items-center gap-2 mb-6 mx-auto" data-aos="fade-down" data-aos-duration="500">
          <?php istiqrar_svg('chart', 'h-5 w-5'); ?>
          <span>الفرص الاستثمارية</span>
        </div>

        <h1 class="iv-hero-title" data-aos="fade-up" data-aos-delay="100">
          اكتشف الفرص <br class="hidden sm:block">
          <span class="iv-hero-highlight">الاستثمارية</span>
        </h1>

        <p class="iv-hero-desc mx-auto max-w-2xl" data-aos="fade-up" data-aos-delay="200">
          استكشف الفرص الاستثمارية المدروسة عبر مختلف القطاعات.
          حدد قطاعك وميزانيتك ثم اضغط اكتشف.
        </p>
      </div>

      <!-- ═══ FILTER FORM ═══ -->
      <form id="iv-filter-form" class="iv-filter-card mx-auto mt-10 max-w-4xl" novalidate aria-label="بحث الفرص الاستثمارية" data-aos="fade-up" data-aos-delay="300">
        <div class="iv-filter-row">

          <!-- Sector Select -->
          <div class="iv-filter-field">
            <label for="iv-sector" class="iv-filter-label">
              <?php istiqrar_svg('globe', 'h-4 w-4'); ?>
              القطاع
            </label>
            <div class="iv-select-wrapper">
              <select id="iv-sector" name="sector" class="iv-select">
                <option value="all">جميع القطاعات</option>
                <?php if (!is_wp_error($sectors) && $sectors) : ?>
                  <?php foreach ($sectors as $term) : ?>
                    <option value="<?php echo esc_attr($term->slug); ?>"><?php echo esc_html($term->name); ?></option>
                  <?php endforeach; ?>
                <?php endif; ?>
              </select>
              <span class="iv-select-arrow" aria-hidden="true"><?php istiqrar_svg('arrow', 'h-4 w-4'); ?></span>
            </div>
          </div>

          <!-- Budget Select -->
          <div class="iv-filter-field">
            <label for="iv-budget" class="iv-filter-label">
              <?php istiqrar_svg('chart', 'h-4 w-4'); ?>
              الميزانية
            </label>
            <div class="iv-select-wrapper">
              <select id="iv-budget" name="budget" class="iv-select">
                <option value="all">جميع الميزانيات</option>
                <option value="under-500k">أقل من 500 ألف ر.س</option>
                <option value="500k-1m">500 ألف - 1 مليون ر.س</option>
                <option value="1m-5m">1 مليون - 5 ملايين ر.س</option>
                <option value="5m-20m">5 ملايين - 20 مليون ر.س</option>
                <option value="over-20m">أكثر من 20 مليون ر.س</option>
              </select>
              <span class="iv-select-arrow" aria-hidden="true"><?php istiqrar_svg('arrow', 'h-4 w-4'); ?></span>
            </div>
          </div>

          <!-- Search Button -->
          <div class="iv-filter-btn-wrap">
            <button type="submit" id="iv-search-btn" class="iv-search-btn">
              <span class="iv-btn-icon" aria-hidden="true"><?php istiqrar_svg('target', 'h-5 w-5'); ?></span>
              <span class="iv-btn-text">اكتشف</span>
              <span class="iv-btn-loader" aria-hidden="true" hidden></span>
            </button>
          </div>

        </div>
      </form>

      <!-- ═══ RESULTS AREA (same section, below form) ═══ -->
      <div id="iv-results-section" class="iv-results-area mt-12" hidden>

        <!-- Results header -->
        <div id="iv-results-header" class="text-center mb-8"></div>

        <!-- Results meta text -->
        <div id="iv-results-meta" class="text-center mb-6 text-slate-600 font-bold hidden"></div>

        <!-- Cards Grid -->
        <div id="iv-results-grid" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3" role="list"></div>

        <!-- No results state -->
        <div id="iv-no-results" class="iv-no-results" hidden>
          <div class="iv-no-results-icon" aria-hidden="true">
            <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
              <circle cx="32" cy="32" r="26"/>
              <path d="M22 42 32 22 42 42"/>
              <circle cx="32" cy="36" r="1" fill="currentColor" stroke="none"/>
            </svg>
          </div>
          <h3 class="iv-no-results-title">لم نجد فرصاً مناسبة</h3>
          <p class="iv-no-results-desc">جرّب تعديل القطاع أو الميزانية للحصول على نتائج أكثر.</p>
        </div>

      </div>

    </div>

    <!-- Floating decorations -->
    <div class="iv-float-1 animate-float-slow" aria-hidden="true"></div>
    <div class="iv-float-2 animate-float-fast" aria-hidden="true"></div>
  </section>

</main>

<?php get_footer(); ?>
