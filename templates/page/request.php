<?php
/*
Template Name: طلب استشارة | Request
*/

if (!defined('ABSPATH')) exit;
get_header();
?>

<main class="bg-istiqrar-body py-20">
  <div class="bs-container mx-auto max-w-4xl">
    <?php
    echo istiqrar_section_header(
      'طلب استشارة',
      'ابدأ مشروعك بثقة',
      'املأ البيانات التالية وسيتواصل معك أحد مستشارينا في أقرب وقت.',
      [
        'wrapper_class'     => 'mb-12 text-center',
        'badge_type'        => 'pill',
        'badge_class'       => 'bs-pill',
        'heading_tag'       => 'h1',
        'heading_class'     => 'bs-section-title mt-5',
        'line_class'        => 'bs-title-line',
        'description_class' => 'mt-7 text-lg leading-8 text-slate-600',
      ]
    );
    ?>

    <form data-ajax-form data-form-name="نموذج طلب استشارة" class="rounded-2xl bg-white p-8 shadow-soft md:p-12" novalidate>
      <input type="hidden" name="action" value="istiqrar_consultation">
      <?php istiqrar_forms_honeypot_field(); ?>
      <div class="grid gap-6 md:grid-cols-2">
        <input class="bs-input" name="name" required placeholder="الاسم الكامل *">
        <input class="bs-input" name="company" placeholder="الشركة / المنشأة">
        <input class="bs-input" name="phone" required placeholder="رقم الجوال *">
        <input class="bs-input" type="email" name="email" placeholder="البريد الإلكتروني">
        <select class="bs-input md:col-span-2" name="service" required>
          <option value="">الخدمة المطلوبة *</option>
          <option>دراسة جدوى اقتصادية</option>
          <option>خطة أعمال</option>
          <option>تحليل مالي</option>
          <option>استشارة عامة</option>
        </select>
        <textarea class="bs-input min-h-[150px] py-4 md:col-span-2" name="message" required placeholder="وصف المشروع *"></textarea>
      </div>
      <button class="bs-btn bs-btn-primary mt-8 w-full py-4 text-lg" type="submit">إرسال الطلب</button>
      <div data-form-message hidden></div>
    </form>
  </div>
</main>

<?php get_footer(); ?>
