<?php
if (!defined("ABSPATH")) {
  exit();
}
get_header();

// جلب بيانات الخدمات من التخصيص
$services_mod = get_theme_mod('istiqrar_home_services_list');
$services_data = json_decode($services_mod, true);

if (!is_array($services_data) || empty($services_data)) {
    $services = [
      [
        "title" => "دراسات الجدوى الاقتصادية والمالية",
        "desc" => "إعداد دراسات جدوى احترافية تتضمن التحليل السوقي والمالي والفني والتشغيلي وفقاً لأحدث المعايير الاقتصادية مما يساعدك في اتخاذ القرارات الاستراتيجية بثقة تضمن نجاح مشروعك واستمراره.",
        "icon" => "doc",
        "bullets" => ["تحليل السوق والمنافسين", "تقدير التكاليف والإيرادات", "تقييم مدى جدوى الاستثمار", "تحديد الفرص والتحديات"],
      ],
      [
        "title" => "تحليل المخاطر وإدارة الجدوى",
        "desc" => "دراسة وتحليل التحديات المحتملة لأي مشروع والتنبؤ بالمخاطر والصعوبات المستقبلية التي يمكن أن تؤثر على سير العمل، ووضع سيناريوهات واقعية وإستراتيجيات للتعامل معها والتقليل من أثرها.",
        "icon" => "shield",
        "bullets" => ["تحديد المخاطر والتهديدات", "تقييم الأثر على المشروع", "وضع استراتيجيات مدروسة", "تطوير حلول مستقبلية مبتكرة"],
      ],
      [
        "title" => "الاستشارات الاقتصادية والمالية",
        "desc" => "تقديم خطط وحلول استراتيجية من أجل إعادة الهيكلة والتنظيم الإداري والمالي لأي مشروع مع إعداد خطط الأعمال والسياسات والإجراءات لتحسين الأداء وزيادة الربحية وتوجيه الاستثمار بالشكل الأمثل.",
        "icon" => "target",
        "bullets" => ["تحليلات اقتصادية معمقة", "تقييم شامل للأداء المالي", "وضع خطط للأعمال", "حلول استراتيجية مبتكرة"],
      ],
      [
        "title" => "دراسات السوق والتحليل التنافسي",
        "desc" => "تحليل معمق لحجم السوق واتجاهاته الاقتصادية مع تقييم سلوك العملاء والتعرف على حجم المنافسة وحركة المنافسين لمساعدة العميل على اتخاذ قرارات استثمارية مدروسة تساعده في النمو والتوسع.",
        "icon" => "chart",
        "bullets" => ["دراسة السوق واتجاهاته", "تحديد العملاء المستهدفين", "تقييم المنافسين وخططهم", "وضع استراتيجيات تسويقية"],
      ],
      [
        "title" => "إعداد الخطط الاستثمارية وخطط العمل",
        "desc" => "تصميم خطط إستثمار متكاملة قابلة للتنفيذ تشمل مراحل النمو والتمويل والحوكمة مع تطوير حلول وبدائل إستراتيجية ذكية ووفقاً لأحدث التوجيهات الاقتصادية لجذب الفرص وتحقيق النمو بثقة وأمان.",
        "icon" => "doc",
        "bullets" => ["تحديد أهداف الاستثمار", "تقييم العوامل الاقتصادية", "تصميم خطط عمل عملية", "تحديد استراتيجيات بديلة"],
      ],
      [
        "title" => "إعداد الملفات التمويلية للبنوك والمستثمرين",
        "desc" => "تجهيز ملفات تمويلية قوية ومتكاملة تلبي متطلبات البنوك وجهات التمويل، وتظهر مدى جدوى المشروع وقوته لتشمل بيانات دقيقة عن العوائد المحتملة وتوضيح كيفية مواجهة المخاطر الغير متوقعة.",
        "icon" => "chart",
        "bullets" => ["عرض بيانات مالية شاملة", "خطط مدروسة لسير العمل", "استشارات تسويقية دقيقة", "الوفاء بمتطلبات التمويل"],
      ],
    ];
} else {
    $services = [];
    foreach ($services_data as $item) {
        $bullets_raw = $item['bullets'] ?? '';
        $bullets_array = array_filter(array_map('trim', explode("\n", $bullets_raw)));
        $services[] = [
            "title"   => $item['title'] ?? '',
            "desc"    => $item['desc'] ?? '',
            "icon"    => !empty($item['icon']) ? $item['icon'] : 'chart',
            "bullets" => $bullets_array
        ];
    }
}

$assets_uri = get_template_directory_uri() . "/assets";
$certificates = [
  ["NGMA", "ngma.webp"],
  ["ISPIM", "ispim.webp"],
  ["ESRA", "esra.webp"],
  ["ISO", "ISO.png"],
  ["ICC Saudi Arabia", "ioc-2.jpeg"],
  ["Maroof", "maroof.webp"],
];

$partners = [];
$partners_data = json_decode(
  get_theme_mod("istiqrar_partners_list", "[]"),
  true,
);

if (is_array($partners_data) && !empty($partners_data)) {
  foreach ($partners_data as $item) {
    if (!empty($item["img"])) {
      $partners[] = [$item["name"], $item["img"]];
    }
  }
}

if (empty($partners)) {
  $partners = [
    [
      "شركة بناء للاستشارات الاقتصادية",
      $assets_uri . "/images/partners/drasa.png",
    ],
    ["إنشاء.كوم", $assets_uri . "/images/partners/ensha.png"],
    ["ارتقاء", $assets_uri . "/images/partners/ertikaa.png"],
    ["دار الخليج للاستشارات", $assets_uri . "/images/partners/gadwa.png"],
    ["مشروعك لإدارة المشاريع", $assets_uri . "/images/partners/mashroak.png"],
    ["بلانز", $assets_uri . "/images/partners/plans.png"],
  ];
}

$why_reasons = [
  [
    "title" => "خبرة واسعة في السوق المحلي والإقليمي",
    "description" =>
      "نمتلك خبرة عملية تمتد لأكثر من 15 عاماً في دراسة الأسواق المحلية والإقليمية، مما يمكّننا من فهم عميق للمتغيرات الاقتصادية والفرص الاستثمارية المتاحة.",
    "paths" => [
      "M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z",
    ],
  ],
  [
    "title" => "فريق متعدد التخصصات",
    "description" =>
      "يضم فريقنا نخبة من الخبراء والمتخصصين في مجالات متنوعة مالية وتسويقية وقانونية وتقنية، مما يضمن تغطية شاملة لجميع جوانب مشروعك.",
    "paths" => [
      "M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z",
    ],
  ],
  [
    "title" => "منهجية علمية مثبتة",
    "description" =>
      "نتبع منهجية علمية دقيقة في إعداد دراسات الجدوى، تستند إلى معايير عالمية ونماذج مالية متطورة لضمان الدقة في التحليل والتوقعات.",
    "paths" => [
      "M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z",
    ],
  ],
  [
    "title" => "حلول عملية قابلة للتنفيذ",
    "description" =>
      "لا نكتفي بتقديم التحليلات النظرية، بل نقدم خطة عمل واضحة وتوصيات عملية قابلة للتنفيذ، ونرافقك في رحلة تحويل المشروع من فكرة إلى واقع.",
    "paths" => [
      "M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z",
      "M15 12a3 3 0 11-6 0 3 3 0 016 0z",
    ],
  ],
];

$testimonials = istiqrar_get_testimonials_data();


$about_image_url = get_theme_mod(
  "istiqrar_about_img",
  $assets_uri . "/images/about.png",
);
?>

<main>
  <section class="bs-hero-pattern hero-section relative overflow-hidden bg-istiqrar-green">
    <div class="pointer-events-none absolute right-12 top-4 h-24 w-24 rotate-45 rounded-2xl border-8 border-white/5"></div>
    <div class="bs-container flex min-w-0 items-center justify-between gap-5 max-900:flex-col max-900:items-start">
      <div class="min-w-0 text-center lg:text-right px-8 max-900:text-right max-900:px-4">
        <span class="mb-3 sm:mb-6 inline-flex rounded-full bg-white/80 px-6 py-2 text-sm font-bold text-istiqrar-green"><?php echo esc_html(
          get_theme_mod("istiqrar_hero_badge", "الخبير الأول في دراسات الجدوى"),
        ); ?></span>
        <h1 class="mx-auto max-w-4xl text-3xl font-bold leading-[50px] lg:leading-[70px] md:text-5xl lg:mx-0 text-white">
          <?php echo esc_html(
            get_theme_mod("istiqrar_hero_title_1", "لا تخاطر "),
          ); ?>
          <span class="text-istiqrar-yellow"><?php echo esc_html(
            get_theme_mod("istiqrar_hero_title_alt", "بأموالك"),
          ); ?></span>
          <?php echo esc_html(
            get_theme_mod("istiqrar_hero_title_2", ".. دعنا"),
          ); ?>
          <br class="hidden md:block">
          <?php echo esc_html(
            get_theme_mod("istiqrar_hero_title_3", " ندرس مشروعك وفكرتك أولاً"),
          ); ?>
        </h1>
        <p class="mx-auto mt-4 lg:mt-8 max-w-3xl text-xl font-bold leading-7 text-white/90 lg:mx-0">
          <?php echo esc_html(
            get_theme_mod(
              "istiqrar_hero_desc",
              "اكتشف مع استقرار كيف يمكن لدراسة الجدوى المهنية أن تضمن لك نجاح مشروعك وتحقق عوائد استثمارية مميزة بينما تتجنب المخاطر غير المحسوبة.",
            ),
          ); ?>
        </p>
        <div class="mt-10 flex flex-col justify-center gap-5 sm:flex-row lg:justify-start max-900:justify-start">
          <?php $btn1_url = get_theme_mod(
            "istiqrar_hero_btn1_url",
            "/تواصل-معنا/",
          ); ?>
          <a href="<?php echo esc_url(
            home_url($btn1_url),
          ); ?>" class="bs-btn bs-btn-yellow px-9 py-4 text-base">
            <?php echo esc_html(
              get_theme_mod("istiqrar_hero_btn1_text", "طلب دراسة الآن"),
            ); ?> <?php istiqrar_svg("arrow", "h-5 w-5"); ?>
          </a>
          <?php $btn2_url = get_theme_mod(
            "istiqrar_hero_btn2_url",
            "/خدماتنا/",
          ); ?>
          <a href="<?php echo esc_url(
            home_url($btn2_url),
          ); ?>" class="bs-btn bg-istiqrar-greenDark px-9 py-4 text-base text-white hover:bg-istiqrar-navy">
            <?php echo esc_html(
              get_theme_mod("istiqrar_hero_btn2_text", "استكشف خدماتنا"),
            ); ?> <?php istiqrar_svg("arrow", "h-5 w-5"); ?>
          </a>
        </div>
      </div>

      <div class="min-w-0 max-900:w-full max-900:px-4">
        <form data-ajax-form data-form-name="نموذج التواصل - الصفحة الرئيسية" class="relative w-full max-w-[450px] overflow-hidden rounded-[40px] bg-white p-5 shadow-2xl sm:p-8 lg:p-10" novalidate>
          <input type="hidden" name="action" value="istiqrar_consultation">
          <?php istiqrar_forms_honeypot_field(); ?>
          <div class="absolute -left-10 -top-10 h-36 w-36 rounded-full bg-[#E8EFFE]/60"></div>
          
          <div class="relative mb-8 flex items-center justify-between gap-4">
            <div class="h-14 w-14 flex items-center justify-center rounded-full bg-istiqrar-green text-white">
              <?php istiqrar_svg("target", "h-7 w-7"); ?>
            </div>
            <div class="flex-1 text-right">
              <h3 class="text-2xl font-bold text-istiqrar-green mb-1"><?php echo esc_html(
                get_theme_mod("istiqrar_hero_form_title", "تواصل معنا"),
              ); ?></h3>
              <p class="m-0 text-sm font-medium text-slate-500 leading-relaxed max-w-[280px]"><?php echo esc_html(
                get_theme_mod(
                  "istiqrar_hero_form_subtitle",
                  "أخبرنا عن فكرتك وسنتواصل معك في أقرب وقت ممكن",
                ),
              ); ?></p>
            </div>
          </div>
          
          <div class="space-y-4">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
              <input class="bs-input w-full rounded-2xl border border-slate-200 bg-slate-50/50 p-4 text-right focus:outline-none" name="name" required placeholder="الاسم الكامل">
              <input class="bs-input w-full rounded-2xl border border-slate-200 bg-slate-50/50 p-4 text-right focus:outline-none" name="email" type="email" placeholder="البريد الإلكتروني">
            </div>
            
            <input class="bs-input w-full rounded-2xl border border-slate-200 bg-slate-50/50 p-4 text-right focus:outline-none" name="phone" required placeholder="رقم الجوال">
            
            <textarea class="bs-input w-full min-h-[140px] rounded-2xl border border-slate-200 bg-slate-50/50 p-4 text-right focus:outline-none resize-none" name="message" placeholder="اكتب تفاصيل فكرتك أو استفسارك"></textarea>
            
            <button class="bs-btn bs-btn-primary w-full rounded-2xl bg-istiqrar-green py-4 text-center font-bold text-white flex items-center justify-center gap-2" type="submit">
              <span><?php echo esc_html(
                get_theme_mod("istiqrar_hero_form_btn", "إرسال الطلب"),
              ); ?></span>
              <span class="text-lg">←</span>
            </button>
            
            <div data-form-message hidden></div>
          </div>
        </form>
      </div>


    </div>
  </section>

  <section id="services" class="relative overflow-hidden bg-istiqrar-body px-4 py-8">
    <div class="pointer-events-none absolute -right-24 -top-28 h-56 w-56 rounded-full bg-istiqrar-greenPale/80"></div>
    <div class="relative mx-auto max-w-6xl">
      <?php echo istiqrar_section_header(
        get_theme_mod('istiqrar_home_services_badge', 'خدماتنا المتميزة'),
        get_theme_mod('istiqrar_home_services_title', 'حلول متكاملة لنجاح مشروعك الاستثماري'),
        get_theme_mod('istiqrar_home_services_desc', 'نقدم مجموعة متكاملة ومتطورة من دراسات الجدوى والاستشارات الاقتصادية والتشغيلية المبتكرة المصممة خصيصاً لتلبية احتياجات أعمالك والوصول لأعلى معايير الربحية والأمان الاستثماري.')
      ); ?>

      <div class="grid grid-cols-1 gap-7 sm:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($services as $index => $service): ?>
          <article id="service-card-<?php echo esc_attr(
            $index + 1,
          ); ?>" class="group flex h-full  transform flex-col overflow-hidden rounded-lg border border-slate-100 border-t-[7px] border-t-istiqrar-green bg-white px-5 sm:px-7 py-6 sm:py-9 text-center shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-t-istiqrar-greenLight hover:shadow-xl">
            <span class="mx-auto mb-4 sm:mb-7 flex h-14 w-14 items-center justify-center rounded-full bg-istiqrar-greenPale text-istiqrar-green transition-all duration-300 group-hover:bg-istiqrar-green group-hover:text-white">
              <?php istiqrar_svg($service['icon'], "h-7 w-7"); ?>
            </span>

            <h3 class="mx-auto mb-3 sm:mb-5 max-w-xs text-[18px] font-bold leading-tight text-istiqrar-green transition-colors group-hover:text-istiqrar-greenDark">
              <?php echo esc_html($service['title']); ?>
            </h3>

            <p class="mx-auto mb-4 sm:mb-8 max-w-sm text-base leading-6 text-slate-700">
              <?php echo esc_html($service['desc']); ?>
            </p>

            <ul class="mx-auto mb-4 sm:mb-7 mt-auto w-full max-w-sm space-y-3.5 rounded-xl bg-slate-50 px-6 py-5">
              <?php foreach ($service['bullets'] as $bullet): ?>
                <li class="flex items-center gap-3 text-right text-base font-medium text-slate-700">
                  <span class="flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-istiqrar-green text-white">
                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                    </svg>
                  </span>
                  <span><?php echo esc_html($bullet); ?></span>
                </li>
              <?php endforeach; ?>
            </ul>

            <a href="<?php echo esc_url(
              home_url("/contact/"),
            ); ?>" class="mt-auto inline-flex w-full items-center justify-center gap-2 rounded-md bg-istiqrar-green px-6 py-3.5 text-base font-bold text-white transition-all duration-300 hover:bg-istiqrar-greenDark">
              <span>اطلب الخدمة</span>
              <?php istiqrar_svg("arrow", "h-5 w-5"); ?>
            </a>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="bg-istiqrar-body px-4 py-12 text-center">
    <div class="mx-auto max-w-6xl">
      <?php
      echo istiqrar_section_header(
        get_theme_mod("istiqrar_certs_badge", "الاعتمادات والشهادات"),
        get_theme_mod("istiqrar_certs_title", "يثقون في استقرار"),
        get_theme_mod("istiqrar_certs_desc", ""),
        [
          "wrapper_class" => "",
          "heading_class" =>
            "text-3xl font-bold leading-tight text-istiqrar-green md:text-4xl",
          "line_class" => "mx-auto mt-4 h-1 w-16 rounded bg-istiqrar-green",
        ],
      );

      // جلب الشهادات بنظام الخانات المستقلة
      $display_certs = [];
      $default_certs_data = [
        ["NGMA", "ngma.webp"],
        ["ISPIM", "ispim.webp"],
        ["ESRA", "esra.webp"],
        ["ISO", "ISO.png"],
        ["ICC Saudi Arabia", "ioc-2.jpeg"],
        ["Maroof", "maroof.webp"],
      ];

      for ($i = 1; $i <= 12; $i++) {
        $idx = $i - 1;
        $def_img = isset($default_certs_data[$idx])
          ? $assets_uri . "/images/certificates/" . $default_certs_data[$idx][1]
          : "";
        $def_name = isset($default_certs_data[$idx])
          ? $default_certs_data[$idx][0]
          : "";

        $img = get_theme_mod("istiqrar_cert_img_$i", $def_img);
        $name = get_theme_mod("istiqrar_cert_name_$i", $def_name);

        if ($img) {
          $display_certs[] = ["name" => $name, "url" => $img];
        }
      }
      ?>
      <div class="mt-12 grid grid-cols-2 gap-5 md:grid-cols-3 lg:grid-cols-6">
        <?php foreach ($display_certs as $cert): ?>
          <div class="grid h-32 place-items-center rounded-2xl bg-white px-8 shadow-sm hover:shadow-md transition-all duration-500 ease-out transform hover:-translate-y-[7px]">
            <img class="max-h-14 w-auto object-contain" src="<?php echo esc_url(
              $cert["url"],
            ); ?>" alt="<?php echo esc_attr(
  $cert["name"],
); ?>" loading="lazy" decoding="async">
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section id="about" class="scroll-mt-6 overflow-hidden bg-white px-4 py-8">
    <div class="mx-auto max-w-7xl">
      <?php echo istiqrar_section_header(
        get_theme_mod("istiqrar_about_badge", "من نحن"),
        get_theme_mod(
          "istiqrar_about_title",
          "تقدم لك حلول استشارية مرنة واحترافية",
        ),
        get_theme_mod(
          "istiqrar_about_desc",
          "بخبرة تزيد عن الـ 15 عامًا نتخصص في إعداد دراسات الجدوى والاستشارات الاقتصادية المبتكرة لدعم قراراتك الاستثمارية وتحقيق أهدافك بذكاء",
        ),
        [
          "wrapper_class" => "mx-auto mb-16 max-w-3xl text-center",
          "badge_type" => "pill",
          "badge_class" => "bs-pill",
          "heading_class" =>
            "mt-6 text-4xl font-bold leading-tight text-istiqrar-green",
          "line_class" =>
            "mx-auto mt-4 h-1 w-24 rounded-full bg-istiqrar-green",
          "description_class" =>
            "mx-auto mt-7 max-w-3xl text-lg leading-9 text-slate-600",
        ],
      ); ?>

      <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
        <div class=" space-y-8 text-right lg:col-span-6">
          <div class="space-y-4">
            <h3 class="text-2xl font-bold leading-tight sm:text-3xl text-istiqrar-green"><?php echo esc_html(
              get_theme_mod("istiqrar_about_subtitle", "قصة نجاح متواصلة"),
            ); ?></h3>
            <p class="text-sm leading-relaxed text-slate-600 sm:text-base"><?php echo esc_html(
              get_theme_mod(
                "istiqrar_about_content",
                "انطلقت استقرار بقيادة خبراء بارعين في تحويل الأفكار إلى مشاريع ناجحة عبر دراسات جدوى دقيقة واستشارات اقتصادية متميزة تمكن المستثمرين من اتخاذ قرارات مدروسة تحقق أعلى معدلات النجاح. نعتز بكوننا اليوم أحد الرواد ذوي البصمة الاستثنائية في مجال الدراسات والاستشارات الاقتصادية والمالية، فنحن نرافقك في كل خطوة وندعمك لتنمية استثماراتك بثقة وضمان استدامتها في سوق دائم التغير.",
              ),
            ); ?></p>
          </div>

          <div class="relative mx-auto max-w-full px-2 pb-2 pt-6">
            <div class="absolute -right-2 -top-2 bottom-6 left-6 -z-20 rounded-[2rem] border border-slate-100 bg-slate-50/50"></div>
            <div class="relative aspect-[4/3] overflow-hidden rounded-xl shadow-2xl md:aspect-[16/11]">
              <div class="absolute -left-10 -top-10 h-40 w-40 rounded-full bg-white/10"></div>
              <img class="h-full w-full object-cover" src="<?php echo esc_url(
                $about_image_url,
              ); ?>" alt="خبراء استقرار" loading="lazy" decoding="async">
              <div class="absolute inset-x-0 bottom-0 h-1/4 bg-gradient-to-t from-istiqrar-navy/40 to-transparent"></div>
            </div>

            <div class="animate-float-slow absolute -left-3 -top-4 z-20 flex items-center gap-3 rounded-lg border border-white/10 bg-istiqrar-green p-3 text-right text-white shadow-xl md:-left-6">
              <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl">
                <svg class="h-7 w-7 text-istiqrar-yellow" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
              </div>
              <div>
                <span class="block text-[14px] font-semibold text-white/80"><?php echo esc_html(
                  get_theme_mod("istiqrar_about_stat1_t1", "خبرة تزيد عن"),
                ); ?></span>
                <span class="text-2xl text-white"><?php echo esc_html(
                  get_theme_mod("istiqrar_about_stat1_t2", "15 عاماً"),
                ); ?></span>
              </div>
            </div>

            <div class="animate-float-fast absolute -bottom-4 -right-2 z-20 flex items-center gap-3.5 rounded-lg border border-slate-50 bg-white px-5 py-3.5 text-right text-slate-800 shadow-2xl md:-right-4">
              <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-istiqrar-greenPale text-istiqrar-green shadow-inner">
                <svg class="h-[22px] w-[22px]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
              </div>
            <div>
                <span class="block text-[14px] font-bold text-slate-400"><?php echo esc_html(
                  get_theme_mod("istiqrar_about_stat2_t1", "خبراء التسويق"),
                ); ?></span>
                <span class="text-2xl font-bold text-istiqrar-green"><?php echo esc_html(
                  get_theme_mod("istiqrar_about_stat2_t2", "50+"),
                ); ?></span>
              </div>

            </div>
          </div>
        </div>

        <div class=" space-y-8 text-right lg:col-span-6">
          <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <?php
            $feat_defaults_data = [
              [
                "title" => "خبرة متعددة القطاعات",
                "desc" =>
                  "فريقنا يضم خبراء من مختلف القطاعات لتقديم حلول متخصصة لكل مشروع.",
                "svg" =>
                  '<svg viewBox="0 0 384 512" fill="currentColor"><path d="M311.4 32l8.6 0c35.3 0 64 28.7 64 64l0 352c0 35.3-28.7 64-64 64L64 512c-35.3 0-64-28.7-64-64L0 96C0 60.7 28.7 32 64 32l8.6 0C83.6 12.9 104.3 0 128 0L256 0c23.7 0 44.4 12.9 55.4 32zM248 112c13.3 0 24-10.7 24-24s-10.7-24-24-24L136 64c-13.3 0-24 10.7-24 24s10.7 24 24 24l112 0zM128 256a32 32 0 1 0-64 0 32 32 0 1 0 64 0zm32 0c0 13.3 10.7 24 24 24l112 0c13.3 0 24-10.7 24-24s-10.7-24-24-24l-112 0c-13.3 0-24 10.7-24 24zm0 128c0 13.3 10.7 24 24 24l112 0c13.3 0 24-10.7 24-24s-10.7-24-24-24l-112 0c-13.3 0-24 10.7-24 24zM96 416a32 32 0 1 0 0-64 32 32 0 1 0 0 64z"/></svg>',
              ],
              [
                "title" => "حلول عملية وقابلة للتطبيق",
                "desc" =>
                  "نقدم حلولاً عملية وتوصيات قابلة للتنفيذ الفعلي تواكب تطورات السوق المتغيرة.",
                "svg" =>
                  '<svg viewBox="0 0 576 512" fill="currentColor"><path d="M512 80c8.8 0 16 7.2 16 16l0 320c0 8.8-7.2 16-16 16L64 432c-8.8 0-16-7.2-16-16L48 96c0-8.8 7.2-16 16-16l448 0zM64 32C28.7 32 0 60.7 0 96L0 416c0 35.3 28.7 64 64 64l448 0c35.3 0 64-28.7 64-64l0-320c0-35.3-28.7-64-64-64L64 32zM208 248a56 56 0 1 0 0-112 56 56 0 1 0 0 112zm-32 40c-44.2 0-80 35.8-80 80 0 8.8 7.2 16 16 16l192 0c8.8 0 16-7.2 16-16 0-44.2-35.8-80-80-80l-64 0zM376 144c-13.3 0-24 10.7-24 24s10.7 24 24 24l80 0c13.3 0 24-10.7 24-24s-10.7-24-24-24l-80 0zm0 96c-13.3 0-24 10.7-24 24s10.7 24 24 24l80 0c13.3 0 24-10.7 24-24s-10.7-24-24-24l-80 0z"/></svg>',
              ],
              [
                "title" => "رؤية استثمارية مستقبلية",
                "desc" =>
                  "نقيم الفرص والبدائل الاستثمارية المتاحة ونحدد أفضل مسارات النمو المستقبلية.",
                "svg" =>
                  '<svg viewBox="0 0 640 512" fill="currentColor"><path d="M192 384c53 0 96 43 96 96 0 17.7-14.3 32-32 32L32 512c-17.7 0-32-14.3-32-32 0-53 43-96 96-96l96 0zM544 32c35.3 0 64 28.7 64 64l0 288c0 33.1-25.2 60.4-57.5 63.7l-6.5.3-211.1 0c-5.1-24.2-16.3-46.1-32.1-64l51.2 0 0-32c0-17.7 14.3-32 32-32l96 0c17.7 0 32 14.3 32 32l0 32 32 0 0-288-352 0 0 57.3c-14.8-6-31-9.3-48-9.3-5.4 0-10.8.3-16 1l0-49c0-35.3 28.7-64 64-64l352 0zM144 352a80 80 0 1 1 0-160 80 80 0 1 1 0 160z"/></svg>',
              ],
              [
                "title" => "دعم شامل للعملاء",
                "desc" =>
                  "نرافق العملاء من الفكرة حتى بعد التنفيذ بدعم مستمر لضمان نجاح مستدام ومريح.",
                "svg" =>
                  '<svg viewBox="0 0 640 512" fill="currentColor"><path d="M192 80a56 56 0 1 0 0-112 56 56 0 1 0 0 112zM176 512l0-160c0-8.8 7.2-16 16-16s16 7.2 16 16l0 160c0 17.7 14.3 32 32 32s32-14.3 32-32l0-336 128 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-16 0 0-48 192 0 0 192-192 0 0-32-64 0 0 48c0 26.5 21.5 48 48 48l224 0c26.5 0 48-21.5 48-48l0-224c0-26.5-21.5-48-48-48L368 0c-26.5 0-48 21.5-48 48l0 64-122.7 0c-45.6 0-88.5 21.6-115.6 58.2L14.3 260.9c-10.5 14.2-7.6 34.2 6.6 44.8s34.2 7.6 44.8-6.6L112 236.7 112 512c0 17.7 14.3 32 32 32s32-14.3 32-32z"/></svg>',
              ],
            ];

            for ($i = 1; $i <= 4; $i++):

              $idx = $i - 1;
              $f_title = get_theme_mod(
                "istiqrar_about_feat_title_$i",
                $feat_defaults_data[$idx]["title"],
              );
              $f_desc = get_theme_mod(
                "istiqrar_about_feat_desc_$i",
                $feat_defaults_data[$idx]["desc"],
              );
              $f_icon = get_theme_mod(
                "istiqrar_about_feat_icon_$i",
                $feat_defaults_data[$idx]["svg"],
              );
              if (!$f_title && !$f_desc) {
                continue;
              }
              ?>
              <article class="relative flex flex-col gap-5 rounded-xl border border-slate-100 bg-[#f8fafc] p-6 text-right sm:p-7">
                <div class="flex h-[48px] w-[48px] items-center justify-center rounded bg-istiqrar-green text-white shadow-lg shadow-istiqrar-green/10 transition-transform duration-300 group-hover:scale-105">
                  <?php
                  $rendered_icon = preg_replace(
                    '/\sclass=(["\']).*?\1/i',
                    "",
                    $f_icon,
                    1,
                  );
                  $rendered_icon = preg_replace(
                    "/<svg\b/",
                    '<svg class="h-7 w-7 text-white" aria-hidden="true"',
                    $rendered_icon,
                    1,
                  );
                  echo wp_kses(
                    $rendered_icon,
                    istiqrar_service_allowed_svg_html(),
                  );
                  ?>
                </div>
                <h4 class="text-lg font-bold text-istiqrar-ink"><?php echo esc_html(
                  $f_title,
                ); ?></h4>
                <p class="text-[14px] font-medium text-slate-500 sm:text-sm"><?php echo esc_html(
                  $f_desc,
                ); ?></p>
              </article>
            <?php
            endfor;
            ?>
          </div>

          <div class="flex justify-start pt-2">
            <?php
            $btn_text = get_theme_mod(
              "istiqrar_about_btn_text",
              "تواصل مع فريقنا",
            );
            $btn_url = get_theme_mod("istiqrar_about_btn_url", "");
            $final_url = $btn_url
              ? (str_starts_with($btn_url, "/")
                ? home_url($btn_url)
                : $btn_url)
              : istiqrar_wa_url();
            ?>
            <a href="<?php echo esc_url(
              $final_url,
            ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-3.5 rounded-lg bg-istiqrar-green px-7 py-4 text-sm font-bold text-white shadow-xl shadow-istiqrar-green/10 transition-all duration-300 hover:bg-istiqrar-greenDark active:scale-[.98]">
              <span><?php echo esc_html($btn_text); ?></span>
              <?php istiqrar_svg("whatsapp", "h-5 w-5"); ?>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="bg-white py-14 px-4">
    <div class="max-w-7xl mx-auto relative">
      
      <div class="absolute -top-8 -right-8 w-12 h-12 rounded-full border-[3px] border-slate-200 bg-transparent pointer-events-none hidden md:block"></div>

      <div class="bg-white rounded-2xl shadow-lg overflow-hidden grid grid-cols-1 md:grid-cols-2 relative border border-slate-100">
              <div class="bg-gradient-to-br from-[#166534] to-[#0d3f20] p-4 sm:p-8 flex flex-col justify-center relative text-right overflow-hidden" dir="rtl">
          
          <div class="absolute -top-10 -left-10 w-36 h-36 bg-white/5 rounded-full pointer-events-none"></div>
          <div class="absolute -bottom-10 -right-10 z-10 w-36 h-36 bg-white/5 rounded-full pointer-events-none"></div>

          <div class="w-full flex flex-col items-start space-y-3 relative z-10">
            
            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center text-[#166534] shadow-sm transform transition-transform duration-300 hover:scale-105">
              <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
              </svg>
            </div>

            <h3 class="text-[28px] font-bold text-white tracking-tight pt-1">
              <?php echo esc_html(
                get_theme_mod("istiqrar_vision_title", "رؤيتنا"),
              ); ?>
            </h3>

            <p class="text-emerald-100/90 font-medium leading-6">
              <?php echo esc_html(
                get_theme_mod(
                  "istiqrar_vision_desc",
                  "أن نكون الشريك الاستراتيجي الأول للمستثمرين في الوطن العربي، والمصدر الأكثر موثوقية لدراسات الجدوى والاستشارات الاقتصادية، عبر تقديم حلول ذكية تدعم قرارات الاستثمار وتحقق النمو المستدام.",
                ),
              ); ?>
            </p>

            <div class="pt-2 w-full flex justify-start">
              <div class="w-20 h-1 bg-[#22c55e] rounded-full"></div>
            </div>
          </div>
        </div>
      
      <div class="bg-white p-4 sm:p-8 flex flex-col justify-center relative text-right">
          <div class="w-full flex flex-col items-start space-y-3">
            
            <div class="w-16 h-16 bg-[#166534] rounded-full flex items-center justify-center text-white shadow-sm transform transition-transform duration-300 hover:scale-105">
              <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
              </svg>
            </div>

            <h3 class="text-[28px] font-bold text-[#166534] tracking-tight pt-1">
              <?php echo esc_html(
                get_theme_mod("istiqrar_mission_title", "رسالتنا"),
              ); ?>
            </h3>

            <p class="text-slate-600 leading-6 font-medium">
              <?php echo esc_html(
                get_theme_mod(
                  "istiqrar_mission_desc",
                  "تمكين المستثمرين في الخليج والمنطقة العربية من اتخاذ قرارات استثمارية ناجحة، من خلال تقديم خدمات استشارية عالية الجودة مبنية على التحليل الدقيق، الفهم العميق للأسواق، والرؤية المستقبلية للمشروعات.",
                ),
              ); ?>
            </p>

            <div class="pt-2 w-full flex justify-start">
              <div class="w-20 h-1 bg-[#166534] rounded-full"></div>
            </div>
          </div>
        </div>


      </div>
    </div>
  </section>

  <section id="why-us" class="scroll-mt-6 bg-istiqrar-body px-4 py-8">
    <div class="bs-container mx-auto px-4 sm:px-8 lg:px-10">
      <?php echo istiqrar_section_header(
        get_theme_mod("istiqrar_why_badge", "لماذا نحن؟"),
        get_theme_mod("istiqrar_why_title", "ما يجعلنا استثنائيين؟"),
        get_theme_mod(
          "istiqrar_why_desc",
          "نحن نترجم أفكارك إلى فرص استثمارية حقيقية، وبفضل خبرتنا العميقة في الأسواق والاستشارات الاقتصادية، نقدم لك دراسات جدوى دقيقة تُرشدك لاتخاذ قرارات مالية ذكية وناجحة",
        ),
        [
          "wrapper_class" => "text-center max-w-3xl mx-auto mb-16",
          "badge_class" =>
            "inline-flex items-center gap-1.5 px-4.5 py-1.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-250 mb-4 tracking-wide font-almarai",
          "badge_dot_class" =>
            "w-1.5 h-1.5 rounded-full bg-[#166534] animate-pulse",
          "badge_text_class" => "text-xs font-bold text-emerald-700",
          "heading_class" =>
            "text-3xl sm:text-4xl font-bold text-istiqrar-green font-almarai mb-4 tracking-tight leading-tight",
          "line_class" => "w-20 h-1 bg-[#166534] mx-auto rounded-full mb-6",
          "description_class" =>
            "text-slate-600 text-sm sm:text-base leading-relaxed max-w-2xl mx-auto font-medium",
        ],
      ); ?>

      <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
        <div class="space-y-8 text-right lg:col-span-5">
          <div>
            <h3 class="mb-8 text-xl font-bold text-istiqrar-green font-almarai sm:text-2xl">
              <?php echo esc_html(
                get_theme_mod(
                  "istiqrar_why_list_title",
                  "مزايا تجعلنا الخيار الأفضل",
                ),
              ); ?>
            </h3>
          </div>

          <div class="space-y-6 sm:space-y-8">
            <?php
            $why_defaults_data = [
              [
                "title" => "خبرة واسعة في السوق المحلي والإقليمي",
                "desc" =>
                  "نمتلك خبرة عملية تمتد لأكثر من 15 عاماً في دراسة الأسواق المحلية والإقليمية، مما يمكّننا من فهم عميق للمتغيرات الاقتصادية والفرص الاستثمارية المتاحة.",
                "svg" =>
                  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>',
              ],
              [
                "title" => "فريق متعدد التخصصات",
                "desc" =>
                  "يضم فريقنا نخبة من الخبراء والمتخصصين في مجالات متنوعة مالية وتسويقية وقانونية وتقنية، مما يضمن تغطية شاملة لجميع جوانب مشروعك.",
                "svg" =>
                  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>',
              ],
              [
                "title" => "منهجية علمية مثبتة",
                "desc" =>
                  "نتبع منهجية علمية دقيقة في إعداد دراسات الجدوى، تستند إلى معايير عالمية ونماذج مالية متطورة لضمان الدقة في التحليل والتوقعات.",
                "svg" =>
                  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>',
              ],
              [
                "title" => "حلول عملية قابلة للتنفيذ",
                "desc" =>
                  "لا نكتفي بتقديم التحليلات النظرية، بل نقدم خطة عمل واضحة وتوصيات عملية قابلة للتنفيذ، ونرافقك في رحلة تحويل المشروع من فكرة إلى واقع.",
                "svg" =>
                  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>',
              ],
            ];

            for ($i = 1; $i <= 4; $i++):

              $idx = $i - 1;
              $r_title = get_theme_mod(
                "istiqrar_why_reason_title_$i",
                $why_defaults_data[$idx]["title"],
              );
              $r_desc = get_theme_mod(
                "istiqrar_why_reason_desc_$i",
                $why_defaults_data[$idx]["desc"],
              );
              $r_icon = get_theme_mod(
                "istiqrar_why_reason_icon_$i",
                $why_defaults_data[$idx]["svg"],
              );
              if (!$r_title && !$r_desc) {
                continue;
              }
              ?>
              <article id="why-us-reason-<?php echo esc_attr(
                $i,
              ); ?>" class="group relative flex flex-row items-start gap-4 text-right sm:gap-5">
                <div class="flex flex-col gap-[14px]">
                  <h4 class="text-base font-bold text-istiqrar-green font-almarai sm:text-[20px]"><?php echo esc_html(
                    $r_title,
                  ); ?></h4>
                  <p class="text-xs font-medium leading-relaxed text-slate-500 sm:text-sm"><?php echo esc_html(
                    $r_desc,
                  ); ?></p>
                </div>
                
                <div class="flex h-12 w-12 shrink-0 transform items-center justify-center rounded-lg bg-istiqrar-green text-white shadow-lg shadow-emerald-950/10 transition-transform duration-300 group-hover:scale-105 sm:h-14 sm:w-14">
                  <?php
                  $rendered_icon = preg_replace(
                    '/\sclass=(["\']).*?\1/i',
                    "",
                    $r_icon,
                    1,
                  );
                  $rendered_icon = preg_replace(
                    "/<svg\b/",
                    '<svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" aria-hidden="true"',
                    $rendered_icon,
                    1,
                  );
                  echo wp_kses(
                    $rendered_icon,
                    istiqrar_service_allowed_svg_html(),
                  );
                  ?>
                </div>
              </article>
            <?php
            endfor;
            ?>
          </div>
        </div>

        <div class="relative lg:col-span-7">
          <div class="relative mx-auto px-4">
          <div class="border-dashed border border-istiqrar-green rounded-xl">
              <div class="relative overflow-hidden rounded-xl rotate-[-9deg] shadow-2xl ">
              <img
                class="h-full w-full object-cover"
                src="<?php echo esc_url(
                  get_theme_mod(
                    "istiqrar_why_img",
                    $assets_uri . "/images/why-us.png",
                  ),
                ); ?>"
                alt="لماذا تختار استقرار"
                loading="lazy"
                decoding="async"
              >
              <div class="pointer-events-none absolute inset-0 bg-[#072414]/5"></div>
            </div>
          </div>

            <div class="animate-float-slow absolute -left-2 top-4 z-20 flex min-w-[120px] flex-col items-center justify-center rounded-lg border border-slate-50 bg-white px-5 py-3 text-[#072414] shadow-2xl transition-transform duration-300 hover:scale-105 sm:-left-6">
              <span class="text-2xl font-bold tracking-tight text-[#166534] sm:text-3xl"><?php echo esc_html(
                get_theme_mod("istiqrar_why_stat1_val", "95%"),
              ); ?></span>
              <span class="mt-0.5 text-[10px] font-bold text-slate-400 font-almarai sm:text-xs"><?php echo esc_html(
                get_theme_mod("istiqrar_why_stat1_label", "دقة التوقعات"),
              ); ?></span>
            </div>

            <div class="animate-float-fast absolute -bottom-2 -right-1 z-20 flex min-w-[125px] flex-col items-center justify-center rounded-lg border border-slate-50 bg-white px-5 py-3 text-[#072414] shadow-2xl transition-transform duration-300 hover:scale-105 sm:-right-4">
              <span class="text-2xl font-bold tracking-tight text-[#166534] sm:text-3xl"><?php echo esc_html(
                get_theme_mod("istiqrar_why_stat2_val", "97%"),
              ); ?></span>
              <span class="mt-0.5 text-[10px] font-bold text-slate-400 font-almarai sm:text-xs"><?php echo esc_html(
                get_theme_mod("istiqrar_why_stat2_label", "نسبة رضا العملاء"),
              ); ?></span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="testimonials" class="scroll-mt-6 bg-istiqrar-body px-4 py-20" data-testimonials>
    <div class="mx-auto bs-container">
      <div class="mx-auto mb-16 max-w-3xl text-center">
        <h2 class="mb-4 text-3xl font-bold leading-tight tracking-tight text-[#166534] font-almarai sm:text-4xl">
          <?php echo esc_html(
            get_theme_mod("istiqrar_testi_title", "ماذا يقول عملاؤنا عنا"),
          ); ?>
        </h2>
        <div class="mx-auto mb-6 h-1 w-20 rounded-full bg-[#166534]"></div>
        <p class="text-sm font-semibold leading-relaxed text-slate-600 sm:text-base">
          <?php echo esc_html(
            get_theme_mod(
              "istiqrar_testi_desc",
              "آراء بعض عملائنا الذين استفادوا من خدماتنا في دراسات الجدوى",
            ),
          ); ?>
        </p>
      </div>

      <div class="relative mx-auto max-w-3xl">
        <!-- Navigation Arrows -->
        <div class="absolute -left-4 top-1/2 z-20 -translate-y-1/2 max-lg:hidden">
          <button class="grid h-12 w-12 place-items-center rounded-full bg-istiqrar-green text-white shadow-lg transition-all duration-300 hover:bg-istiqrar-greenDark hover:scale-110" type="button" data-review-prev aria-label="<?php esc_attr_e('الرأي السابق', 'istiqrar'); ?>">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="m9 18 6-6-6-6"/></svg>
          </button>
        </div>
        <div class="absolute -right-4 top-1/2 z-20 -translate-y-1/2 max-lg:hidden">
          <button class="grid h-12 w-12 place-items-center rounded-full bg-istiqrar-green text-white shadow-lg transition-all duration-300 hover:bg-istiqrar-greenDark hover:scale-110" type="button" data-review-next aria-label="<?php esc_attr_e('الرأي التالي', 'istiqrar'); ?>">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="m15 18-6-6 6-6"/></svg>
          </button>
        </div>

        <!-- Slides Container -->
        <div class="relative min-h-[320px] overflow-hidden rounded-2xl bg-white p-8 shadow-lg border-t-4 border-[#166534]/90 sm:p-10" data-review-track>
          <?php foreach ($testimonials as $index => $testimonial): ?>
            <article class="feasibility-review-slide absolute inset-0 p-8 sm:p-10 <?php echo $index === 0 ? '' : 'hidden'; ?>" data-review-slide="<?php echo esc_attr($index); ?>" aria-hidden="<?php echo $index ? 'true' : 'false'; ?>">
              <div class="pointer-events-none text-emerald-100/80 mb-2">
                <svg class="h-10 w-10" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M0 216C0 149.7 53.7 96 120 96l8 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-8 0c-30.9 0-56 25.1-56 56l0 8 64 0c35.3 0 64 28.7 64 64l0 64c0 35.3-28.7 64-64 64l-64 0c-35.3 0-64-28.7-64-64L0 216zm256 0c0-66.3 53.7-120 120-120l8 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-8 0c-30.9 0-56 25.1-56 56l0 8 64 0c35.3 0 64 28.7 64 64l0 64c0 35.3-28.7 64-64 64l-64 0c-35.3 0-64-28.7-64-64l0-136z"/></svg>
              </div>

              <p class="mb-6 text-base font-medium leading-8 text-slate-700 sm:text-lg">
                " <?php echo esc_html($testimonial["opinion"]); ?>
              </p>

              <div class="flex items-center gap-3">
                <div class="relative h-14 w-14 shrink-0 overflow-hidden rounded-full border border-slate-100 shadow-sm">
                  <?php istiqrar_testimonial_flag_svg($testimonial['flag']); ?>
                </div>
                <div class="text-right">
                  <h4 class="text-sm font-bold text-[#166534] font-almarai sm:text-base"><?php echo esc_html($testimonial["name"]); ?></h4>
                  <span class="mt-1 block text-xs font-bold text-slate-400"><?php echo esc_html($testimonial["country"]); ?></span>
                  <div class="mt-1 flex gap-0.5 text-istiqrar-yellow">
                    <?php for ($star = 0; $star < 5; $star++) : ?>
                      <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m12 2.5 2.93 5.94 6.56.95-4.75 4.63 1.12 6.54L12 17.48l-5.86 3.08 1.12-6.54-4.75-4.63 6.56-.95L12 2.5Z"/></svg>
                    <?php endfor; ?>
                  </div>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <!-- Mobile Navigation + Dots -->
        <div class="mt-6 flex items-center justify-center gap-4">
          <button class="grid h-10 w-10 place-items-center rounded-full bg-istiqrar-green text-white shadow transition hover:bg-istiqrar-greenDark lg:hidden" type="button" data-review-prev aria-label="<?php esc_attr_e('الرأي السابق', 'istiqrar'); ?>">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="m9 18 6-6-6-6"/></svg>
          </button>
          <div class="flex items-center gap-2" data-review-dots>
            <?php foreach ($testimonials as $index => $testimonial) : ?>
              <button class="h-2.5 rounded-full transition-all duration-300 <?php echo $index === 0 ? 'bg-istiqrar-green w-6' : 'bg-slate-300 w-2.5'; ?>" type="button" data-review-dot="<?php echo esc_attr($index); ?>" aria-label="<?php printf(esc_attr__('الرأي %d', 'istiqrar'), $index + 1); ?>"></button>
            <?php endforeach; ?>
          </div>
          <button class="grid h-10 w-10 place-items-center rounded-full bg-istiqrar-green text-white shadow transition hover:bg-istiqrar-greenDark lg:hidden" type="button" data-review-next aria-label="<?php esc_attr_e('الرأي التالي', 'istiqrar'); ?>">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="m15 18-6-6 6-6"/></svg>
          </button>
        </div>
      </div>
    </div>
  </section>

  <section class="bg-istiqrar-body">
    <div class="bs-container">
      <div class="rounded-xl bg-gradient-to-l from-istiqrar-green to-istiqrar-greenDark px-6 py-14 text-center text-white shadow-soft">
        <h2 class="text-3xl font-bold"><?php echo esc_html(
          get_theme_mod(
            "istiqrar_cta_title",
            "ترغب في الانطلاق نحو دراسة استثمارية واعدة؟",
          ),
        ); ?></h2>
        <p class="mx-auto mt-5 max-w-2xl text-lg leading-8 text-white/85"><?php echo esc_html(
          get_theme_mod(
            "istiqrar_cta_desc",
            "تواصل معنا الآن واحصل على استشارة تساعدك في تحديد الخطوة التالية لمشروعك.",
          ),
        ); ?></p>
        <div class="mt-8 flex justify-center gap-4">
          <a href="<?php echo esc_url(
            home_url(get_theme_mod("istiqrar_cta_btn1_url", "/تواصل-معنا/")),
          ); ?>" class="bs-btn bg-white text-istiqrar-green"><?php echo esc_html(
  get_theme_mod("istiqrar_cta_btn1_text", "تواصل معنا"),
); ?></a>
          <a href="<?php echo esc_url(
            home_url(get_theme_mod("istiqrar_cta_btn2_url", "/خدماتنا/")),
          ); ?>" class="bs-btn bg-istiqrar-greenDark text-white"><?php echo esc_html(
  get_theme_mod("istiqrar_cta_btn2_text", "تعرف علي خدماتنا"),
); ?></a>
        </div>
      </div>
    </div>
  </section>

  <section class="bg-istiqrar-body px-4 py-12 text-center">
    <div class="mx-auto max-w-6xl">
      <?php echo istiqrar_section_header(
        get_theme_mod("istiqrar_partners_badge", " شركاء النجاح"),
        get_theme_mod("istiqrar_partners_title", "نفخر بشركائنا الاستراتيجيين"),
        get_theme_mod(
          "istiqrar_partners_desc",
          "نتعاون مع نخبة من الشركات والمؤسسات الرائدة في مختلف القطاعات لتقديم خدمات استثنائية تضمن نجاح مشاريعكم",
        ),
        [
          "wrapper_class" => "",
          "heading_class" =>
            "text-3xl font-bold leading-tight text-istiqrar-green md:text-4xl",
          "line_class" => "mx-auto mt-4 h-1 w-16 rounded bg-istiqrar-green",
        ],
      ); ?>
      <div class="mt-12 grid grid-cols-2 gap-5 md:grid-cols-3 lg:grid-cols-6">
        <?php foreach ($partners as $logo): ?>
          <div class="grid place-items-center rounded-2xl bg-white px-4 shadow-sm hover:shadow-md transition-all duration-500 ease-out transform hover:-translate-y-[7px]">
            <img class="w-full object-contain" src="<?php echo esc_url(
              $logo[1],
            ); ?>" alt="<?php echo esc_attr(
  $logo[0],
); ?>" loading="lazy" decoding="async">
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>
