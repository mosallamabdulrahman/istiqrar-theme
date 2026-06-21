<?php
/*
Template Name: من نحن | About Us
*/

if (!defined('ABSPATH')) exit;
get_header();

$assets_uri = get_template_directory_uri() . '/assets';

// جلب الإحصائيات الأربعة
$stats_defaults = [
    ['+150', 'مشروع ودراسة جدوى ناجحة', 'cog'],
    ['+15', 'سنة خبرة في الاستشارات الاقتصادية', 'document'],
    ['98%', 'نسب رضا عالية وثقة مستمرة من شركائنا', 'shield'],
    ['+5000', 'عملاء في عدة دول عربية', 'users'],
];
$stats = [];
for ($i = 1; $i <= 4; $i++) {
    $stats[] = [
        'number' => get_theme_mod("istiqrar_about_page_stat_{$i}_number", $stats_defaults[$i-1][0]),
        'title'  => get_theme_mod("istiqrar_about_page_stat_{$i}_title",  $stats_defaults[$i-1][1]),
        'icon'   => get_theme_mod("istiqrar_about_page_stat_{$i}_icon",   $stats_defaults[$i-1][2]),
    ];
}

// إعدادات القسم الأول
$intro_badge = get_theme_mod('istiqrar_about_page_badge', 'عن إستقرار');
$intro_title = get_theme_mod('istiqrar_about_page_title', 'نقدم لك حلول استشارية مرنة واحترافية');
$intro_desc  = get_theme_mod('istiqrar_about_page_desc', 'بيزنس سبايك هي مؤسسة إقليمية متخصصة في الاستشارات الاقتصادية ودراسات الجدوى والتحليل المالي وإدارة المخاطر، تأسست منذ أكثر من 15 عامًا وتعمل في مصر والسعودية والإمارات. تقدم حلول استشارية متكاملة تستند إلى تحليلات علمية وخبرة عميقة لدعم المستثمرين ورواد الأعمال.');
$intro_img   = get_theme_mod('istiqrar_about_page_img', $assets_uri . '/images/about.png');
$intro_alt   = get_theme_mod('istiqrar_about_page_img_alt', 'خبراء استقرار');

// إعدادات الرؤية والرسالة
$history_title = get_theme_mod('istiqrar_about_page_history_title', 'تاريخنا');
$history_desc  = get_theme_mod('istiqrar_about_page_history_desc', 'انطلقت بيزنس سبيك منذ أكثر من 15 عامًا كمؤسسة متخصصة في الاستشارات الاقتصادية والتحليل المالي. خلال هذه الرحلة، نجحنا في تنفيذ أكثر من 150 دراسة واستشارة في قطاعات متنوعة داخل مصر والسعودية والإمارات.');
$vision_title  = get_theme_mod('istiqrar_about_page_vision_title', 'رؤيتنا');
$vision_desc   = get_theme_mod('istiqrar_about_page_vision_desc', 'أن نكون الشريك الاستراتيجي الأول للمستثمرين في الوطن العربي، والمصدر الأكثر موثوقية لدراسات الجدوى والاستشارات الاقتصادية، عبر تقديم حلول ذكية تدعم قرارات الاستثمار وتحقق النمو المستدام.');
$mission_title = get_theme_mod('istiqrar_about_page_mission_title', 'رسالتنا');
$mission_desc  = get_theme_mod('istiqrar_about_page_mission_desc', 'تمكين المستثمرين في الخليج والمنطقة العربية من اتخاذ قرارات استثمارية ناجحة، من خلال تقديم خدمات استشارية عالية الجودة مبنية على التحليل الدقيق والفهم العميق للأسواق.');

// إعدادات قسم لماذا نحن
$why_title = get_theme_mod('istiqrar_about_page_why_title', 'لماذا بيزنس سبايك؟');
$why_img   = get_theme_mod('istiqrar_about_page_why_img', $assets_uri . '/images/why-us-2.png');
$why_alt   = get_theme_mod('istiqrar_about_page_why_img_alt', 'لماذا استقرار');

?>

<?php 
$why_page_defaults = [
    ['دعم مستمر حتى بعد تسليم الدراسة', 'phone-call'],
    ['حلول عملية قابلة للتطبيق وليست نظرية فقط', 'shield'],
    ['التزام كامل بالمواعيد', 'calendar'],
    ['شفافية واحترافية في جميع مراحل العمل', 'doc'],
    ['فهم عميق لطبيعة الأسواق', 'target'],
    ['تقارير دقيقة مبنية على بيانات وتحليل واقعي', 'chart'],
];
?>

<main>
  <section id="about" class="hero-section overflow-hidden px-4">
    <div class="mx-auto bs-container">

  <div class="mb-8 flex flex-col gap-6 sm:mb-14 lg:flex-row lg:items-center lg:justify-between lg:gap-12">
      <div class="min-w-0 flex-1 space-y-8">
        <div class="w-[150px] h-auto rounded-[20px] border border-istiqrar-greenPale bg-istiqrar-greenPale px-4 py-1 flex items-center justify-center gap-1">
            <span class="text-[20px] font-bold leading-none text-istiqrar-green"><?php echo esc_html($intro_badge); ?></span>
        </div>
        
        <h1 class="text-2xl font-bold leading-tight text-istiqrar-green md:text-[32px]"><?php echo esc_html($intro_title); ?></h1>
      </div>

      <div class="min-w-0 flex-1">
          <p class="text-lg leading-7 text-slate-700"><?php echo nl2br(esc_html($intro_desc)); ?></p>
      </div>
  </div>

      <div class="grid grid-cols-1 items-center gap-16 lg:grid-cols-12">
        <div class="lg:col-span-6">
          <div class="relative mx-auto max-w-full">
            <div>
              <div class="absolute -top-6 -left-4 lg:-left-8 w-28 h-28 border-[7px] border-emerald-100 rounded-2xl -z-10 pointer-events-none"></div>
              <div class="absolute -bottom-6 -right-4 lg:-right-8 w-28 h-28 border-[7px] border-emerald-100 rounded-2xl -z-10 pointer-events-none"></div>
                <div class="hover:scale-[1.02] transition-transform duration-300 relative">
                  <img class="h-full w-full object-cover rounded-lg z-10" src="<?php echo esc_url($intro_img); ?>" alt="<?php echo esc_attr($intro_alt); ?>" loading="lazy" decoding="async">
                </div>
              </div>

          </div>
        </div>

        <div class=" space-y-8 text-right lg:col-span-6">
          <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <?php foreach ([$stats[1], $stats[0], $stats[3], $stats[2]] as $stat) : ?>
              <article class="flex flex-col gap-4 rounded-2xl border border-slate-300 bg-white px-6 py-5 transition-all duration-300 hover:-translate-y-1 hover:border-istiqrar-green/30 hover:shadow-card">
                <div class="flex items-center gap-4">
                  <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-istiqrar-greenPale text-istiqrar-green">
                    <?php if ($stat['icon'] === 'document') : ?>
                      <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M7 3.5h7l4 4V20.5H7zM14 3.5v4h4M9.5 11h6M9.5 14h6M9.5 17h3.5"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="m14.5 18 1.2 1.2 2.3-2.8"/>
                      </svg>
                    <?php elseif ($stat['icon'] === 'cog') : ?>
                      <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M9.7 3.3h4.6l.6 2.1 1.7.7 1.9-1.1 3.2 3.2-1.1 1.9.7 1.7 2.1.6V17l-2.1.6-.7 1.7 1.1 1.9-3.2 3.2-1.9-1.1-1.7.7-.6 2.1H9.7L9.1 24l-1.7-.7-1.9 1.1-3.2-3.2 1.1-1.9-.7-1.7L.6 17v-4.6l2.1-.6.7-1.7-1.1-1.9L5.5 5l1.9 1.1 1.7-.7.6-2.1Z" transform="scale(.75) translate(4 1)"/>
                        <circle cx="12" cy="12" r="4.25" stroke-width="1.7"/>
                        <circle cx="12" cy="12" r="1.75" stroke-width="1.7"/>
                      </svg>
                    <?php elseif ($stat['icon'] === 'users') : ?>
                      <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M15.5 20H3.8v-1.1a5.9 5.9 0 0 1 11.7-1.1V20ZM9.6 11.5a3.7 3.7 0 1 0 0-7.4 3.7 3.7 0 0 0 0 7.4ZM16.2 11.3a3 3 0 1 0 0-5.9M16 14a5.2 5.2 0 0 1 4.2 5.1v.9h-2.7"/>
                      </svg>
                    <?php else : ?>
                      <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M12 3 5 6v5c0 4.7 2.9 8.2 7 10 4.1-1.8 7-5.3 7-10V6l-7-3Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="m9 12 2 2 4-5"/>
                      </svg>
                    <?php endif; ?>
                  </span>

                  <strong class="text-[32px] font-bold leading-none text-istiqrar-green">
                    <?php echo esc_html($stat['number']); ?>
                  </strong>
                </div>

                <p class="text-right text-[15px] font-medium leading-8 text-istiqrar-ink">
                  <?php echo esc_html($stat['title'] . ($stat['icon'] === 'shield' ? ' من شركائنا' : '')); ?>
                </p>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-12 px-4">
    <div class="bs-container mx-auto">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6" dir="rtl">
        
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 px-6 sm:py-8 flex flex-col items-center transition-all duration-300 hover:shadow-[2px_2px_10px_6px_rgba(176,176,176,0.14)]">
          <div class="w-full flex items-center space-x-3 space-x-reverse mb-4">
            <div class="w-14 h-14 bg-emerald-50 rounded-full flex items-center justify-center text-istiqrar-green ">
              <?php istiqrar_svg(get_theme_mod('istiqrar_about_page_history_icon', 'doc'), 'w-9 h-9'); ?>
            </div>
            <h3 class="text-[22px] font-bold text-istiqrar-green tracking-tight"><?php echo esc_html($history_title); ?></h3>
          </div>
          <p class="text-slate-600 leading-6 font-medium"><?php echo nl2br(esc_html($history_desc)); ?></p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 px-6 sm:py-8 flex flex-col items-center transition-all duration-300 hover:shadow-[2px_2px_10px_6px_rgba(176,176,176,0.14)]">
          <div class="w-full flex items-center space-x-3 space-x-reverse mb-4">
                          <div class="w-14 h-14 bg-emerald-50 rounded-full flex items-center justify-center text-istiqrar-green ">
              <?php istiqrar_svg(get_theme_mod('istiqrar_about_page_vision_icon', 'eye'), 'w-9 h-9'); ?>
            </div>
          <h3 class="text-[22px] font-bold text-istiqrar-green tracking-tight"><?php echo esc_html($vision_title); ?></h3>
          </div>
          <p class="text-slate-600 leading-6 font-medium"><?php echo nl2br(esc_html($vision_desc)); ?></p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 px-6 sm:py-8 flex flex-col items-center transition-all duration-300 hover:shadow-[2px_2px_10px_6px_rgba(176,176,176,0.14)]">
          <div class="w-full flex items-center space-x-3 space-x-reverse mb-4">
            <div class="w-14 h-14 bg-emerald-50 rounded-full flex items-center justify-center text-istiqrar-green ">
              <?php istiqrar_svg(get_theme_mod('istiqrar_about_page_mission_icon', 'target'), 'w-9 h-9'); ?>
            </div>
            <h3 class="text-[22px] font-bold text-istiqrar-green tracking-tight"><?php echo esc_html($mission_title); ?></h3>
          </div>
          <p class="text-slate-600 leading-6 font-medium"><?php echo nl2br(esc_html($mission_desc)); ?></p>
        </div>

      </div>
    </div>
  </section>

  <section class="py-6 px-4 overflow-hidden mb-4">
    <div class="bs-container mx-auto flex flex-col lg:flex-row items-center gap-12 lg:gap-16">
      
      <div class="w-full lg:w-[55%] flex flex-col items-center lg:items-start">
        
        <div class="bg-emerald-100/60 px-6 py-2 rounded-full mb-4">
          <h2 class="text-lg sm:text-[20px] font-bold text-[#166534] tracking-tight"><?php echo esc_html($why_title); ?></h2>
        </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full">
          <?php for ($i = 1; $i <= 6; $i++) : 
              $item_text = get_theme_mod("istiqrar_about_page_why_item_{$i}_text", $why_page_defaults[$i-1][0]);
              $item_icon = get_theme_mod("istiqrar_about_page_why_item_{$i}_icon", $why_page_defaults[$i-1][1]);
              if (!$item_text) continue;
          ?>
            <div class="bg-white rounded-2xl shadow-[0_2px_10px_-3px_rgba(0,0,0,0.05)] border border-slate-100 p-4 sm:p-5 flex items-center justify-between gap-4 transition-transform duration-300 hover:-translate-y-1">
              <div class="w-12 h-12 rounded bg-emerald-50 flex items-center justify-center text-[#166534] ">
                <?php istiqrar_svg($item_icon, 'w-6 h-6'); ?>
              </div>
              <p class="text-slate-700 text-sm font-bold text-right leading-snug flex-1"><?php echo esc_html($item_text); ?></p>
            </div>
          <?php endfor; ?>

        </div>
      </div>

      <div class="w-full lg:w-[45%] relative flex justify-center mt-8 lg:mt-0">
        
        <div class="absolute -top-8 -right-4 lg:-right-8 w-28 h-28 border-[7px] border-emerald-100 rounded-2xl z-0 pointer-events-none"></div>
        
        <div class="absolute -bottom-8 -left-4 lg:-left-8 w-28 h-28 border-[7px] border-emerald-100 rounded-2xl z-0 pointer-events-none"></div>

        <div class="relative z-10 w-full max-w-lg rounded overflow-hidden shadow-xl bg-[#F4D03F]">
          <img src="<?php echo esc_url($why_img); ?>" alt="<?php echo esc_attr($why_alt); ?>" class="h-auto w-full object-cover" loading="lazy" decoding="async">
        </div>

      </div>

    </div>
  </section>

<?php
  $cta_title = get_theme_mod('istiqrar_about_page_cta_title', 'جاهز لبدء مشروعك؟');
  $cta_desc  = get_theme_mod('istiqrar_about_page_cta_desc', 'تواصل معنا اليوم وابدأ مشروعك بثقة.');
  $cta_btn   = get_theme_mod('istiqrar_about_page_cta_btn_text', 'تواصل معنا اليوم وابدأ مشروعك بثقة');
  $cta_url   = get_theme_mod('istiqrar_about_page_cta_btn_url', '/contact/');
  $cta_bg    = get_theme_mod('istiqrar_about_page_cta_bg', $assets_uri . '/images/contact.avif');
?>
<section class="relative overflow-hidden py-20 text-center text-white bg-cover bg-center bg-no-repeat" 
         style="background-image: url('<?php echo esc_url($cta_bg); ?>');">
  
  <div class="absolute inset-0 bg-[#166534]/90"></div>

  <div class="bs-container relative z-10">
    <h2 class="text-3xl font-bold"><?php echo esc_html($cta_title); ?></h2>
    <p class="mt-5 text-[18px] text-white/85"><?php echo esc_html($cta_desc); ?></p>
    <a href="<?php echo esc_url((0 === strpos($cta_url, '/')) ? home_url($cta_url) : $cta_url); ?>" class="bs-btn mt-10 bg-white px-8 text-istiqrar-green inline-flex items-center gap-2">
      <?php echo esc_html($cta_btn); ?> 
      <?php istiqrar_svg('arrow','h-5 w-5'); ?>
    </a>
  </div>
</section>
</main>

<?php get_footer(); ?>
