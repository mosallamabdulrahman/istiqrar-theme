<?php
/*
Template Name: الشروط والأحكام | Terms & Conditions
*/

if (!defined('ABSPATH')) exit;
get_header();
?>

<main id="main-content" class="bg-istiqrar-body">
  <!-- Hero Section -->
  <section class="relative bg-istiqrar-green text-white hero-section overflow-hidden py-12 sm:py-16">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(255,255,255,0.08),transparent_50%)] pointer-events-none"></div>
    <div class="bs-container relative z-10 text-center px-4">
      <div class="mx-auto max-w-3xl">
        <span class="inline-flex items-center gap-1.5 bg-white/10 backdrop-blur-sm text-white/90 text-xs font-bold px-3 py-1.5 rounded-full mb-4 border border-white/15">
          <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
          <?php echo esc_html__('آخر تحديث: 2026', 'istiqrar'); ?>
        </span>
        <h1 class="text-3xl font-bold leading-tight sm:text-4xl md:text-5xl font-almarai mb-4">
          الشروط والأحكام
        </h1>
        <p class="text-white/80 text-base sm:text-lg leading-relaxed max-w-2xl mx-auto">
          يرجى قراءة شروط وأحكام استخدام موقع استقرار للاستشارات بعناية قبل استخدام الموقع أو طلب أي من خدماتنا الاستشارية والاقتصادية.
        </p>
      </div>
    </div>
  </section>

  <!-- Content Section -->
  <section class="py-12 sm:py-16 px-4">
    <div class="mx-auto w-full max-w-7xl">
      <div class="grid grid-cols-1 lg:grid-cols-[300px_minmax(0,1fr)] gap-8 items-start" dir="rtl">
        
        <!-- Sticky Sidebar Navigation (Table of Contents) -->
        <aside class="hidden lg:block sticky top-28 bg-white p-5 rounded-2xl border border-slate-100 shadow-soft">
          <h2 class="text-lg font-bold text-istiqrar-green mb-4 pb-3 border-b border-slate-100 font-almarai flex items-center gap-2">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path>
            </svg>
            أقسام الشروط والأحكام
          </h2>
          <nav class="flex flex-col space-y-1 max-h-[calc(100vh-220px)] overflow-y-auto pr-1 text-right custom-scrollbar">
            <a href="#intro" class="toc-link block py-2 px-3 text-xs font-bold text-slate-600 hover:text-istiqrar-green hover:bg-istiqrar-greenPale rounded-lg transition duration-200">مقدمة</a>
            <a href="#definitions" class="toc-link block py-2 px-3 text-xs font-bold text-slate-600 hover:text-istiqrar-green hover:bg-istiqrar-greenPale rounded-lg transition duration-200">أولاً: التعريفات</a>
            <a href="#acceptance" class="toc-link block py-2 px-3 text-xs font-bold text-slate-600 hover:text-istiqrar-green hover:bg-istiqrar-greenPale rounded-lg transition duration-200">ثانياً: قبول الشروط</a>
            <a href="#services" class="toc-link block py-2 px-3 text-xs font-bold text-slate-600 hover:text-istiqrar-green hover:bg-istiqrar-greenPale rounded-lg transition duration-200">ثالثاً: الخدمات المقدمة</a>
            <a href="#request" class="toc-link block py-2 px-3 text-xs font-bold text-slate-600 hover:text-istiqrar-green hover:bg-istiqrar-greenPale rounded-lg transition duration-200">رابعاً: طلب الخدمة</a>
            <a href="#payment" class="toc-link block py-2 px-3 text-xs font-bold text-slate-600 hover:text-istiqrar-green hover:bg-istiqrar-greenPale rounded-lg transition duration-200">خامساً: الأسعار والدفع</a>
            <a href="#timeframe" class="toc-link block py-2 px-3 text-xs font-bold text-slate-600 hover:text-istiqrar-green hover:bg-istiqrar-greenPale rounded-lg transition duration-200">سادساً: مدة تنفيذ الخدمات</a>
            <a href="#responsibilities" class="toc-link block py-2 px-3 text-xs font-bold text-slate-600 hover:text-istiqrar-green hover:bg-istiqrar-greenPale rounded-lg transition duration-200">سابعاً: مسؤوليات العميل</a>
            <a href="#intellectual-property" class="toc-link block py-2 px-3 text-xs font-bold text-slate-600 hover:text-istiqrar-green hover:bg-istiqrar-greenPale rounded-lg transition duration-200">ثامناً: الملكية الفكرية</a>
            <a href="#confidentiality" class="toc-link block py-2 px-3 text-xs font-bold text-slate-600 hover:text-istiqrar-green hover:bg-istiqrar-greenPale rounded-lg transition duration-200">تاسعاً: السرية</a>
            <a href="#liability" class="toc-link block py-2 px-3 text-xs font-bold text-slate-600 hover:text-istiqrar-green hover:bg-istiqrar-greenPale rounded-lg transition duration-200">عاشراً: حدود المسؤولية</a>
            <a href="#scope-modifications" class="toc-link block py-2 px-3 text-xs font-bold text-slate-600 hover:text-istiqrar-green hover:bg-istiqrar-greenPale rounded-lg transition duration-200">الحادي عشر: التعديلات على نطاق العمل</a>
            <a href="#cancellation-refunds" class="toc-link block py-2 px-3 text-xs font-bold text-slate-600 hover:text-istiqrar-green hover:bg-istiqrar-greenPale rounded-lg transition duration-200">الثاني عشر: الإلغاء واسترداد المبالغ</a>
            <a href="#usage" class="toc-link block py-2 px-3 text-xs font-bold text-slate-600 hover:text-istiqrar-green hover:bg-istiqrar-greenPale rounded-lg transition duration-200">الثالث عشر: استخدام الموقع</a>
            <a href="#external-links" class="toc-link block py-2 px-3 text-xs font-bold text-slate-600 hover:text-istiqrar-green hover:bg-istiqrar-greenPale rounded-lg transition duration-200">الرابع عشر: الروابط الخارجية</a>
            <a href="#terms-modifications" class="toc-link block py-2 px-3 text-xs font-bold text-slate-600 hover:text-istiqrar-green hover:bg-istiqrar-greenPale rounded-lg transition duration-200">الخامس عشر: تعديل الشروط</a>
            <a href="#governing-law" class="toc-link block py-2 px-3 text-xs font-bold text-slate-600 hover:text-istiqrar-green hover:bg-istiqrar-greenPale rounded-lg transition duration-200">السادس عشر: النظام المطبق</a>
            <a href="#contact" class="toc-link block py-2 px-3 text-xs font-bold text-slate-600 hover:text-istiqrar-green hover:bg-istiqrar-greenPale rounded-lg transition duration-200">السابع عشر: التواصل معنا</a>
          </nav>
        </aside>

        <!-- Terms Content -->
        <div class="space-y-8 text-right">
          
          <!-- Introduction Card -->
          <article id="intro" class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-100 shadow-soft scroll-mt-24">
            <div class="flex items-center gap-4 mb-5">
              <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-istiqrar-greenPale text-istiqrar-green">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
              </span>
              <h2 class="text-xl sm:text-2xl font-bold text-istiqrar-green font-almarai">مرحبًا بكم في موقع استقرار</h2>
            </div>
            
            <p class="text-slate-700 leading-8 text-base sm:text-lg">
              مرحبًا بكم في موقع استقرار. يرجى قراءة هذه الشروط والأحكام بعناية قبل استخدام الموقع أو طلب أي من الخدمات التي نقدمها. ويُعد استخدامك للموقع أو طلبك لأي خدمة موافقةً صريحة على الالتزام بجميع البنود الواردة في هذه الصفحة.
            </p>
          </article>
          
          <!-- Section 1: Definitions -->
          <article id="definitions" class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-100 shadow-soft scroll-mt-24">
            <div class="flex items-center gap-4 mb-6">
              <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-istiqrar-greenPale text-istiqrar-green">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
              </span>
              <h3 class="text-xl sm:text-2xl font-bold text-istiqrar-green font-almarai">أولاً: التعريفات</h3>
            </div>
            
            <p class="text-slate-700 leading-8 mb-6">
              يقصد بالمصطلحات التالية المعاني الموضحة أمام كل منها:
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <?php
              $definitions = [
                  ['الموقع', 'موقع استقرار الإلكتروني وجميع صفحاته وخدماته.'],
                  ['الشركة', 'مؤسسة استقرار للاستشارات الاقتصادية ودراسات الجدوى.'],
                  ['العميل', 'أي شخص طبيعي أو اعتباري يستخدم الموقع أو يطلب إحدى خدمات الشركة.'],
                  ['الخدمات', 'جميع الخدمات الاستشارية والفنية والاقتصادية والقانونية والتسويقية التي تقدمها الشركة.']
              ];
              foreach ($definitions as $def) :
              ?>
                <div class="p-5 bg-slate-50 border border-slate-100 rounded-xl hover:border-istiqrar-green/30 transition duration-300">
                  <span class="inline-block bg-istiqrar-green text-white text-xs font-bold px-3 py-1 rounded-full mb-3">
                    <?php echo esc_html($def[0]); ?>
                  </span>
                  <p class="text-slate-700 text-sm sm:text-base leading-relaxed font-bold"><?php echo esc_html($def[1]); ?></p>
                </div>
              <?php endforeach; ?>
            </div>
          </article>
          
          <!-- Section 2: Acceptance -->
          <article id="acceptance" class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-100 shadow-soft scroll-mt-24">
            <div class="flex items-center gap-4 mb-6">
              <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-istiqrar-greenPale text-istiqrar-green">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
              </span>
              <h3 class="text-xl sm:text-2xl font-bold text-istiqrar-green font-almarai">ثانياً: قبول الشروط</h3>
            </div>
            
            <p class="text-slate-700 leading-8 mb-6">
              باستخدام الموقع فإنك تقر بما يلي:
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
              <?php
              $acceptance_points = [
                  'أنك اطلعت على هذه الشروط والأحكام بالكامل.',
                  'موافقتك على الالتزام بجميع البنود الواردة فيها.',
                  'التزامك باستخدام الموقع بطريقة قانونية.',
                  'عدم استخدام الموقع لأي غرض مخالف للأنظمة أو الآداب العامة.'
              ];
              foreach ($acceptance_points as $point) :
              ?>
                <div class="flex items-start gap-3 bg-istiqrar-greenPale/30 border border-slate-100 p-4 rounded-xl">
                  <span class="flex h-6 w-6 mt-0.5 shrink-0 items-center justify-center rounded-full bg-istiqrar-green text-white text-xs">✓</span>
                  <span class="text-slate-800 font-bold text-sm sm:text-base leading-relaxed"><?php echo esc_html($point); ?></span>
                </div>
              <?php endforeach; ?>
            </div>

            <div class="bg-red-50 border-r-4 border-red-500 p-4 rounded-l-xl flex items-start gap-3">
              <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600 text-sm font-bold">!</span>
              <p class="text-red-800 font-bold text-sm sm:text-base leading-relaxed">
                وفي حال عدم موافقتك على أي بند من هذه الشروط، يرجى التوقف عن استخدام الموقع.
              </p>
            </div>
          </article>
          
          <!-- Section 3: Services -->
          <article id="services" class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-100 shadow-soft scroll-mt-24">
            <div class="flex items-center gap-4 mb-6">
              <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-istiqrar-greenPale text-istiqrar-green">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
              </span>
              <h3 class="text-xl sm:text-2xl font-bold text-istiqrar-green font-almarai">ثالثاً: الخدمات المقدمة</h3>
            </div>
            
            <p class="text-slate-700 leading-8 mb-6">
              تقدم استقرار مجموعة من الخدمات المتخصصة، وتشمل على سبيل المثال لا الحصر:
            </p>
            
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mb-6">
              <?php
              $services_list = [
                  'إعداد دراسات الجدوى الاقتصادية',
                  'الدراسات المالية',
                  'الدراسات السوقية',
                  'الدراسات الفنية',
                  'خطط الأعمال',
                  'الاستشارات الاستثمارية',
                  'الاستشارات التسويقية',
                  'دراسات الفرص الاستثمارية',
                  'خدمات تأسيس الشركات',
                  'خدمات المستثمرين',
                  'الاستشارات الإدارية',
                  'خدمات تطوير المشاريع'
              ];
              foreach ($services_list as $service) :
              ?>
                <div class="bg-slate-50 border border-slate-100 p-4 rounded-xl flex items-center gap-2 hover:-translate-y-1 transition duration-300">
                  <span class="h-2 w-2 rounded-full bg-istiqrar-green shrink-0"></span>
                  <span class="text-slate-800 font-bold text-xs sm:text-sm"><?php echo esc_html($service); ?></span>
                </div>
              <?php endforeach; ?>
            </div>

            <p class="text-slate-500 text-xs sm:text-sm bg-slate-50 border-r-4 border-slate-300 py-3 px-4 rounded-l-lg">
              ويجوز للشركة تعديل أو إضافة أو إيقاف أي خدمة في أي وقت دون إشعار مسبق.
            </p>
          </article>
          
          <!-- Section 4: Requesting Service -->
          <article id="request" class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-100 shadow-soft scroll-mt-24">
            <div class="flex items-center gap-4 mb-6">
              <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-istiqrar-greenPale text-istiqrar-green">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                </svg>
              </span>
              <h3 class="text-xl sm:text-2xl font-bold text-istiqrar-green font-almarai">رابعاً: طلب الخدمة</h3>
            </div>
            
            <p class="text-slate-700 leading-8 mb-6">
              عند طلب أي خدمة من خلال الموقع يلتزم العميل بما يلي:
            </p>
            
            <div class="space-y-3 mb-6">
              <?php
              $request_obligations = [
                  'تقديم بيانات صحيحة ودقيقة.',
                  'توفير جميع المعلومات المطلوبة لتنفيذ الخدمة.',
                  'التعاون مع فريق العمل أثناء تنفيذ المشروع.',
                  'مراجعة المخرجات خلال المدة المحددة.',
                  'سداد المستحقات المالية وفق الاتفاق المبرم.'
              ];
              foreach ($request_obligations as $index => $obligation) :
              ?>
                <div class="flex items-start gap-4 p-4 bg-slate-50 border border-slate-100 rounded-xl">
                  <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-istiqrar-green text-white font-bold text-sm">
                    <?php echo $index + 1; ?>
                  </span>
                  <span class="text-slate-700 text-base leading-relaxed pt-0.5"><?php echo esc_html($obligation); ?></span>
                </div>
              <?php endforeach; ?>
            </div>

            <div class="bg-red-50 border-r-4 border-red-500 p-4 rounded-l-xl flex items-start gap-3">
              <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600 text-sm font-bold">!</span>
              <p class="text-red-800 font-bold text-sm sm:text-base leading-relaxed">
                وتحتفظ الشركة بحقها في رفض أي طلب يحتوي على بيانات غير صحيحة أو مضللة.
              </p>
            </div>
          </article>
          
          <!-- Section 5: Pricing and Payment -->
          <article id="payment" class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-100 shadow-soft scroll-mt-24">
            <div class="flex items-center gap-4 mb-6">
              <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-istiqrar-greenPale text-istiqrar-green">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
              </span>
              <h3 class="text-xl sm:text-2xl font-bold text-istiqrar-green font-almarai">خامساً: الأسعار والدفع</h3>
            </div>
            
            <ul class="space-y-4">
              <?php
              $pricing_details = [
                  'يتم تحديد أسعار الخدمات وفق طبيعة المشروع وحجمه ومتطلباته.',
                  'الأسعار المعروضة – إن وجدت – قابلة للتعديل دون إشعار مسبق.',
                  'يبدأ تنفيذ الخدمة بعد الاتفاق واعتماد العرض المالي وسداد الدفعة المتفق عليها.',
                  'قد يتم تقسيم قيمة المشروع إلى دفعات حسب الاتفاق مع العميل.',
                  'لا تشمل الأسعار أي رسوم حكومية أو رسوم إضافية ما لم يتم النص على ذلك.'
              ];
              foreach ($pricing_details as $detail) :
              ?>
                <li class="flex items-start gap-3">
                  <span class="flex h-6 w-6 mt-1 shrink-0 items-center justify-center rounded-full bg-istiqrar-greenPale text-istiqrar-green">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                    </svg>
                  </span>
                  <span class="text-slate-700 text-base sm:text-lg leading-relaxed"><?php echo esc_html($detail); ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
          </article>
          
          <!-- Section 6: Delivery Timeframe -->
          <article id="timeframe" class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-100 shadow-soft scroll-mt-24">
            <div class="flex items-center gap-4 mb-6">
              <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-istiqrar-greenPale text-istiqrar-green">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
              </span>
              <h3 class="text-xl sm:text-2xl font-bold text-istiqrar-green font-almarai">سادساً: مدة تنفيذ الخدمات</h3>
            </div>
            
            <p class="text-slate-700 leading-8 mb-6">
              تختلف مدة تنفيذ الخدمات بحسب العوامل التالية:
            </p>
            
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mb-6">
              <?php
              $timeframe_factors = [
                  'حجم المشروع',
                  'طبيعة النشاط',
                  'توافر البيانات',
                  'سرعة تجاوب العميل',
                  'نطاق العمل المتفق عليه'
              ];
              foreach ($timeframe_factors as $factor) :
              ?>
                <div class="bg-slate-50 border border-slate-100 p-4 rounded-xl flex flex-col items-center text-center">
                  <span class="flex h-8 w-8 mb-2 items-center justify-center rounded-full bg-istiqrar-greenPale text-istiqrar-green">
                    <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"></path>
                    </svg>
                  </span>
                  <span class="text-slate-800 font-bold text-xs sm:text-sm"><?php echo esc_html($factor); ?></span>
                </div>
              <?php endforeach; ?>
            </div>

            <p class="text-slate-500 text-xs sm:text-sm bg-slate-50 border-r-4 border-slate-300 py-3 px-4 rounded-l-lg">
              ويحق للشركة تعديل مدة التنفيذ إذا طرأت ظروف خارجة عن إرادتها أو تأخر العميل في توفير المعلومات المطلوبة.
            </p>
          </article>
          
          <!-- Section 7: Client Responsibilities -->
          <article id="responsibilities" class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-100 shadow-soft scroll-mt-24">
            <div class="flex items-center gap-4 mb-6">
              <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-istiqrar-greenPale text-istiqrar-green">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
              </span>
              <h3 class="text-xl sm:text-2xl font-bold text-istiqrar-green font-almarai">سابعاً: مسؤوليات العميل</h3>
            </div>
            
            <p class="text-slate-700 leading-8 mb-6">
              يلتزم العميل بالمسؤوليات والتعهدات التالية:
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
              <?php
              $responsibilities = [
                  'تقديم معلومات دقيقة وكاملة.',
                  'الرد على استفسارات فريق العمل في الوقت المناسب.',
                  'مراجعة المستندات المرسلة.',
                  'استخدام الدراسات في الأغراض النظامية فقط.',
                  'عدم تعديل أو حذف أجزاء من الدراسة ثم نسبها إلى الشركة.'
              ];
              foreach ($responsibilities as $res) :
              ?>
                <div class="flex items-start gap-3 bg-istiqrar-greenPale/30 border border-slate-100 p-4 rounded-xl">
                  <span class="flex h-6 w-6 mt-0.5 shrink-0 items-center justify-center rounded-full bg-istiqrar-green text-white text-xs">✓</span>
                  <span class="text-slate-800 font-bold text-sm sm:text-base leading-relaxed"><?php echo esc_html($res); ?></span>
                </div>
              <?php endforeach; ?>
            </div>

            <div class="bg-red-50 border-r-4 border-red-500 p-4 rounded-l-xl flex items-start gap-3">
              <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600 text-sm font-bold">!</span>
              <p class="text-red-800 font-bold text-sm sm:text-base leading-relaxed">
                ويتحمل العميل مسؤولية أي نتائج ناتجة عن معلومات غير صحيحة أو ناقصة قدمها للشركة.
              </p>
            </div>
          </article>
          
          <!-- Section 8: Intellectual Property -->
          <article id="intellectual-property" class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-100 shadow-soft scroll-mt-24">
            <div class="flex items-center gap-4 mb-5">
              <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-istiqrar-greenPale text-istiqrar-green">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                </svg>
              </span>
              <h3 class="text-xl sm:text-2xl font-bold text-istiqrar-green font-almarai">ثامناً: الملكية الفكرية</h3>
            </div>
            
            <p class="text-slate-700 leading-8 text-base sm:text-lg mb-6">
              جميع الدراسات والتقارير والمحتويات والتصاميم والنماذج والرسومات والتحليلات التي تعدها الشركة تعد ملكًا فكريًا للشركة إلى حين سداد كامل قيمة المشروع، وبعد السداد تنتقل للعميل حقوق استخدام الدراسة للأغراض المتفق عليها، مع احتفاظ الشركة بحقوقها الفكرية في النماذج والأساليب والمنهجيات المستخدمة.
            </p>
            
            <div class="bg-red-50 border-r-4 border-red-500 p-4 rounded-l-xl flex items-start gap-3">
              <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600 text-sm font-bold">!</span>
              <p class="text-red-800 font-bold text-sm sm:text-base leading-relaxed">
                ولا يجوز إعادة بيع أو نسخ أو نشر أو توزيع الدراسات أو أجزاء منها لأطراف أخرى دون موافقة كتابية من الشركة.
              </p>
            </div>
          </article>
          
          <!-- Section 9: Confidentiality -->
          <article id="confidentiality" class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-100 shadow-soft scroll-mt-24">
            <div class="flex items-center gap-4 mb-5">
              <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-istiqrar-greenPale text-istiqrar-green">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
              </span>
              <h3 class="text-xl sm:text-2xl font-bold text-istiqrar-green font-almarai">تاسعاً: السرية</h3>
            </div>
            
            <div class="space-y-4">
              <div class="flex items-start gap-3 bg-slate-50 border border-slate-100 p-4 rounded-xl">
                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-istiqrar-green text-white text-xs">✓</span>
                <p class="text-slate-800 font-bold text-sm sm:text-base leading-relaxed">
                  تلتزم الشركة بالحفاظ على سرية جميع البيانات والمعلومات والمستندات التي يقدمها العميل، وعدم الإفصاح عنها لأي طرف ثالث إلا في الحالات التي يوجبها النظام أو بموافقة العميل.
                </p>
              </div>
              <div class="flex items-start gap-3 bg-slate-50 border border-slate-100 p-4 rounded-xl">
                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-istiqrar-green text-white text-xs">✓</span>
                <p class="text-slate-800 font-bold text-sm sm:text-base leading-relaxed">
                  كما يلتزم العميل بعدم مشاركة أي مستندات أو تقارير أو نماذج خاصة بالشركة مع أي جهة أخرى دون موافقة خطية.
                </p>
              </div>
            </div>
          </article>
          
          <!-- Section 10: Limitation of Liability -->
          <article id="liability" class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-100 shadow-soft scroll-mt-24">
            <div class="flex items-center gap-4 mb-6">
              <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-istiqrar-greenPale text-istiqrar-green">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
              </span>
              <h3 class="text-xl sm:text-2xl font-bold text-istiqrar-green font-almarai">عاشراً: حدود المسؤولية</h3>
            </div>
            
            <p class="text-slate-700 leading-8 mb-6">
              تبذل الشركة أفضل الجهود لإعداد الدراسات والاستشارات وفق أحدث البيانات والممارسات المهنية، إلا أن:
            </p>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
              <?php
              $liability_limitations = [
                  'نتائج المشاريع تعتمد على عوامل متعددة خارج سيطرة الشركة.',
                  'لا تضمن الشركة تحقيق أرباح أو عوائد مالية محددة.',
                  'لا تتحمل الشركة مسؤولية القرارات الاستثمارية التي يتخذها العميل.',
                  'لا تتحمل الشركة مسؤولية تغير الأنظمة أو الأسعار أو ظروف السوق بعد تسليم الدراسة.'
              ];
              foreach ($liability_limitations as $limitation) :
              ?>
                <div class="flex items-start gap-3 bg-red-50/40 border border-slate-100 p-4 rounded-xl">
                  <span class="flex h-6 w-6 mt-0.5 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600 text-xs">!</span>
                  <span class="text-slate-800 font-bold text-sm sm:text-base leading-relaxed"><?php echo esc_html($limitation); ?></span>
                </div>
              <?php endforeach; ?>
            </div>

            <div class="bg-slate-50 border-r-4 border-istiqrar-green p-4 rounded-l-xl">
              <p class="text-slate-700 font-bold text-sm sm:text-base leading-relaxed">
                وتعد الدراسات المقدمة أدوات مساعدة لاتخاذ القرار وليست ضمانًا لنجاح المشروع.
              </p>
            </div>
          </article>
          
          <!-- Section 11: Scope Modifications -->
          <article id="scope-modifications" class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-100 shadow-soft scroll-mt-24">
            <div class="flex items-center gap-4 mb-6">
              <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-istiqrar-greenPale text-istiqrar-green">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
              </span>
              <h3 class="text-xl sm:text-2xl font-bold text-istiqrar-green font-almarai">الحادي عشر: التعديلات على نطاق العمل</h3>
            </div>
            
            <p class="text-slate-700 leading-8 mb-6">
              في حال طلب العميل إضافة خدمات أو تعديلات خارج نطاق العمل المتفق عليه، يحق للشركة:
            </p>
            
            <ul class="space-y-4">
              <?php
              $modifications_actions = [
                  'إعادة تقدير التكلفة المالية للمشروع.',
                  'تعديل مدة التنفيذ المتوقعة لتتناسب مع التعديلات الجديدة.',
                  'إصدار ملحق عقد أو عرض مالي جديد عند الحاجة لتغطية الخدمات الإضافية.'
              ];
              foreach ($modifications_actions as $action) :
              ?>
                <li class="flex items-start gap-3">
                  <span class="flex h-6 w-6 mt-1 shrink-0 items-center justify-center rounded-full bg-istiqrar-greenPale text-istiqrar-green">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                    </svg>
                  </span>
                  <span class="text-slate-700 text-base sm:text-lg leading-relaxed"><?php echo esc_html($action); ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
          </article>
          
          <!-- Section 12: Cancellation and Refunds -->
          <article id="cancellation-refunds" class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-100 shadow-soft scroll-mt-24">
            <div class="flex items-center gap-4 mb-6">
              <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-istiqrar-greenPale text-istiqrar-green">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
              </span>
              <h3 class="text-xl sm:text-2xl font-bold text-istiqrar-green font-almarai">الثاني عشر: الإلغاء واسترداد المبالغ</h3>
            </div>
            
            <p class="text-slate-700 leading-8 mb-6">
              يجوز إلغاء المشروع وفقًا للضوابط التالية:
            </p>
            
            <div class="space-y-4">
              <div class="flex items-start gap-4 p-4 bg-slate-50 border border-slate-100 rounded-xl">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-istiqrar-green text-white font-bold text-sm">أ</span>
                <div>
                  <h4 class="text-slate-800 font-bold text-base mb-1">قبل بدء التنفيذ</h4>
                  <p class="text-slate-600 text-sm sm:text-base leading-relaxed">يتم التعامل وفق ما تم الاتفاق عليه في العرض المالي المعتمد.</p>
                </div>
              </div>
              <div class="flex items-start gap-4 p-4 bg-slate-50 border border-slate-100 rounded-xl">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-istiqrar-green text-white font-bold text-sm">ب</span>
                <div>
                  <h4 class="text-slate-800 font-bold text-base mb-1">بعد بدء التنفيذ</h4>
                  <p class="text-slate-600 text-sm sm:text-base leading-relaxed">يتم احتساب قيمة الأعمال والجهود المنجزة حتى تاريخ الإلغاء الرسمي.</p>
                </div>
              </div>
            </div>

            <div class="bg-red-50 border-r-4 border-red-500 p-4 rounded-l-xl flex items-start gap-3 mt-6">
              <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600 text-sm font-bold">!</span>
              <p class="text-red-800 font-bold text-sm sm:text-base leading-relaxed">
                لا يتم استرداد قيمة الخدمات التي تم البدء في تنفيذها أو تسليمها للعميل.
              </p>
            </div>
          </article>
          
          <!-- Section 13: Website Usage -->
          <article id="usage" class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-100 shadow-soft scroll-mt-24">
            <div class="flex items-center gap-4 mb-6">
              <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-istiqrar-greenPale text-istiqrar-green">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
              </span>
              <h3 class="text-xl sm:text-2xl font-bold text-istiqrar-green font-almarai">الثالث عشر: استخدام الموقع</h3>
            </div>
            
            <p class="text-slate-700 leading-8 mb-6">
              يحظر على المستخدم القيام بأي مما يلي:
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
              <?php
              $forbidden_usages = [
                  'محاولة اختراق الموقع أو أنظمته أو قواعد بياناته.',
                  'استخدام الموقع في أي نشاط غير قانوني أو مخالف للنظام العام.',
                  'نشر أو إرسال محتوى ضار أو مسيء أو برمجيات خبيثة.',
                  'نسخ أو إعادة نشر أو استغلال محتوى الموقع دون إذن كتابي.',
                  'تعطيل أو التأثير السلبي على عمل الموقع أو تجربة المستخدمين الآخرين.'
              ];
              foreach ($forbidden_usages as $usage_item) :
              ?>
                <div class="flex items-start gap-3 bg-red-50/30 border border-slate-100 p-4 rounded-xl">
                  <span class="flex h-6 w-6 mt-0.5 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600 text-xs">✕</span>
                  <span class="text-slate-800 font-bold text-sm sm:text-base leading-relaxed"><?php echo esc_html($usage_item); ?></span>
                </div>
              <?php endforeach; ?>
            </div>

            <div class="bg-slate-50 border-r-4 border-slate-300 p-4 rounded-l-xl">
              <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                ويحق للشركة تعليق أو إيقاف أي حساب أو منع أي مستخدم يخالف هذه الشروط من الوصول للموقع.
              </p>
            </div>
          </article>
          
          <!-- Section 14: External Links -->
          <article id="external-links" class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-100 shadow-soft scroll-mt-24">
            <div class="flex items-center gap-4 mb-4">
              <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-istiqrar-greenPale text-istiqrar-green">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                </svg>
              </span>
              <h3 class="text-xl sm:text-2xl font-bold text-istiqrar-green font-almarai">الرابع عشر: الروابط الخارجية</h3>
            </div>
            
            <p class="text-slate-700 leading-8 text-base sm:text-lg">
              قد يحتوي الموقع على روابط لمواقع أو خدمات خارجية تابعة لأطراف أخرى، ولا تتحمل الشركة أي مسؤولية عن محتوى تلك المواقع، أو دقة خدماتها، أو سياسات الخصوصية والشروط الخاصة بها.
            </p>
          </article>
          
          <!-- Section 15: Terms Modifications -->
          <article id="terms-modifications" class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-100 shadow-soft scroll-mt-24">
            <div class="flex items-center gap-4 mb-4">
              <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-istiqrar-greenPale text-istiqrar-green">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 8H17"></path>
                </svg>
              </span>
              <h3 class="text-xl sm:text-2xl font-bold text-istiqrar-green font-almarai">الخامس عشر: تعديل الشروط والأحكام</h3>
            </div>
            
            <p class="text-slate-700 leading-8 text-base sm:text-lg">
              تحتفظ الشركة بحق تعديل أو تحديث أو استبدال هذه الشروط والأحكام في أي وقت، ويصبح التعديل نافذًا وملزمًا بمجرد نشره على هذه الصفحة، ويعد استمرارك في استخدام الموقع بعد إجراء أي تعديلات موافقةً صريحة منك عليها.
            </p>
          </article>
          
          <!-- Section 16: Governing Law -->
          <article id="governing-law" class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-100 shadow-soft scroll-mt-24">
            <div class="flex items-center gap-4 mb-4">
              <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-istiqrar-greenPale text-istiqrar-green">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
                </svg>
              </span>
              <h3 class="text-xl sm:text-2xl font-bold text-istiqrar-green font-almarai">السادس عشر: النظام المطبق</h3>
            </div>
            
            <p class="text-slate-700 leading-8 text-base sm:text-lg">
              تخضع هذه الشروط والأحكام وجميع المنازعات والالتزامات الناتجة عنها للأنظمة والقوانين المعمول بها في الدولة التي تمارس فيها الشركة أعمالها (المملكة العربية السعودية)، ويتم الفصل في أي نزاع قد ينشأ بخصوصها من خلال الجهات القضائية والتحكيمية المختصة وفق الأنظمة السارية.
            </p>
          </article>
          
          <!-- Section 17: Contact Us -->
          <article id="contact" class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-100 shadow-soft scroll-mt-24">
            <div class="flex items-center gap-4 mb-6">
              <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-istiqrar-greenPale text-istiqrar-green">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
              </span>
              <h3 class="text-xl sm:text-2xl font-bold text-istiqrar-green font-almarai">السابع عشر: التواصل معنا</h3>
            </div>
            
            <p class="text-slate-700 leading-8 mb-6">
              للاستفسارات المتعلقة بالشروط والأحكام أو أي من خدماتنا، يمكنكم التواصل معنا عبر وسائل الاتصال الرسمية الموضحة في موقع استقرار، وسيقوم فريق خدمة العملاء بالرد على استفساراتكم في أقرب وقت ممكن:
            </p>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div class="flex items-center gap-4 p-5 bg-istiqrar-greenPale/20 border border-istiqrar-greenPale rounded-xl">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-istiqrar-green text-white">
                  <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                  </svg>
                </span>
                <div>
                  <h4 class="text-slate-500 text-xs font-bold mb-1">الجهة الاستشارية</h4>
                  <p class="text-slate-800 font-bold text-base sm:text-lg">مؤسسة استقرار للاستشارات الاقتصادية</p>
                </div>
              </div>
              
              <a href="mailto:info@estkrar.com" class="flex items-center gap-4 p-5 bg-istiqrar-greenPale/20 border border-istiqrar-greenPale rounded-xl hover:border-istiqrar-green transition duration-300 group">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-istiqrar-green text-white group-hover:scale-110 transition duration-300">
                  <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                  </svg>
                </span>
                <div>
                  <h4 class="text-slate-500 text-xs font-bold mb-1">البريد الإلكتروني</h4>
                  <p class="text-istiqrar-green font-bold text-base sm:text-lg break-all">info@estkrar.com</p>
                </div>
              </a>
            </div>
          </article>
          
        </div>
      </div>
    </div>
  </section>
</main>

<style>
/* Smooth scrollbar styling for the sidebar table of contents */
.custom-scrollbar::-webkit-scrollbar {
  width: 4px;
}
.custom-scrollbar::-webkit-scrollbar-track {
  background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
  background-color: #cbd5e1;
  border-radius: 20px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
  background-color: #0f8a43;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const links = document.querySelectorAll('.toc-link');
    const articles = document.querySelectorAll('article[id]');
    const scrollContainer = document.querySelector('.custom-scrollbar');
    
    function makeActive() {
        let fromTop = window.scrollY + 140;
        let activeLink = null;
        
        articles.forEach(article => {
            if (
                article.offsetTop <= fromTop &&
                article.offsetTop + article.offsetHeight > fromTop
            ) {
                links.forEach(link => {
                    link.classList.remove('text-istiqrar-green', 'bg-istiqrar-greenPale');
                    link.classList.add('text-slate-600');
                    if (link.getAttribute('href') === '#' + article.id) {
                        link.classList.remove('text-slate-600');
                        link.classList.add('text-istiqrar-green', 'bg-istiqrar-greenPale');
                        activeLink = link;
                    }
                });
            }
        });
        
        // Auto scroll the TOC sidebar if the active item goes out of viewport bounds
        if (activeLink && scrollContainer) {
            const containerTop = scrollContainer.scrollTop;
            const containerBottom = containerTop + scrollContainer.clientHeight;
            const elemTop = activeLink.offsetTop - scrollContainer.offsetTop;
            const elemBottom = elemTop + activeLink.clientHeight;
            
            if (elemTop < containerTop) {
                scrollContainer.scrollTop = elemTop;
            } else if (elemBottom > containerBottom) {
                scrollContainer.scrollTop = elemBottom - scrollContainer.clientHeight;
            }
        }
    }
    
    window.addEventListener('scroll', makeActive);
    makeActive();
});
</script>

<?php get_footer(); ?>
