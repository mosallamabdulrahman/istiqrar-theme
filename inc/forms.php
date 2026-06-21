<?php
/**
 * Centralized theme form handling & email delivery.
 *
 * @package istiqrar
 */
if (!defined('ABSPATH')) {
    exit;
}

define('ISTIQRAR_FORMS_EMAIL', 'mosallamabdulrahman@gmail.com');

/**
 * Recipient address for all public theme forms.
 */
function istiqrar_forms_recipient() {
    return apply_filters('istiqrar_forms_recipient', ISTIQRAR_FORMS_EMAIL);
}

/**
 * Arabic labels for email body fields.
 */
function istiqrar_forms_field_labels() {
    return apply_filters('istiqrar_forms_field_labels', [
        'name'           => 'الاسم',
        'email'          => 'البريد الإلكتروني',
        'phone'          => 'رقم الهاتف',
        'company'        => 'الشركة / الدولة',
        'service'        => 'الخدمة المطلوبة',
        'industry'       => 'القطاع',
        'budget'         => 'الميزانية',
        'message'        => 'الرسالة',
        'project_idea'   => 'فكرة عن المشروع',
        'intro_message'  => 'رسالة الترحيب (الدردشة)',
    ]);
}

/**
 * Honeypot field markup — hidden from users, bots fill it.
 */
function istiqrar_forms_honeypot_field() {
    echo '<input type="text" name="website" class="absolute -left-[9999px]" tabindex="-1" autocomplete="off" aria-hidden="true">';
}

/**
 * Rate-limit + nonce + honeypot check. Sets transient only after success.
 */
function istiqrar_forms_rate_limit_key() {
    $ip = sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
    return 'istiqrar_form_' . md5($ip);
}

function istiqrar_forms_verify_request() {
    check_ajax_referer('istiqrar_nonce', 'nonce');

    if (!empty($_POST['website'])) {
        wp_send_json_error(['message' => __('تعذر إرسال الطلب', 'istiqrar')], 400);
    }

    if (get_transient(istiqrar_forms_rate_limit_key())) {
        wp_send_json_error(['message' => __('يرجى الانتظار قليلاً قبل إرسال طلب آخر', 'istiqrar')], 429);
    }
}

function istiqrar_forms_mark_sent() {
    set_transient(istiqrar_forms_rate_limit_key(), 1, 30);
}

/**
 * Page & form context sent from the browser.
 */
function istiqrar_forms_get_context() {
    return [
        'form_name'  => istiqrar_limit_text(sanitize_text_field(wp_unslash($_POST['form_name'] ?? '')), 200),
        'page_title' => istiqrar_limit_text(sanitize_text_field(wp_unslash($_POST['page_title'] ?? '')), 300),
        'page_url'   => esc_url_raw(wp_unslash($_POST['page_url'] ?? '')),
    ];
}

/**
 * Email headers tuned for deliverability (valid From domain, Reply-To, UTF-8).
 */
function istiqrar_forms_mail_headers($reply_email = '') {
    $site_name = wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES);
    $host      = preg_replace('/^www\./', '', (string) wp_parse_url(home_url(), PHP_URL_HOST));
    $from      = $host ? 'noreply@' . $host : get_option('admin_email');
    if (!is_email($from)) {
        $from = get_option('admin_email');
    }

    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        sprintf('From: %s <%s>', $site_name, $from),
    ];

    if ($reply_email && is_email($reply_email)) {
        $headers[] = sprintf('Reply-To: %s', $reply_email);
    }

    return $headers;
}

/**
 * Build a readable plain-text email body with form & page metadata.
 */
function istiqrar_forms_build_body(array $context, array $fields) {
    $site  = wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES);
    $lines = [
        '══════════════════════════════════════',
        'إرسال جديد من موقع ' . $site,
        '══════════════════════════════════════',
        '',
        'النموذج: ' . ($context['form_name'] ?: 'غير محدد'),
        'الصفحة: ' . ($context['page_title'] ?: 'غير محدد'),
        'رابط الصفحة: ' . ($context['page_url'] ?: 'غير محدد'),
        'التاريخ: ' . wp_date('Y-m-d H:i:s'),
        '',
        '──────────────────────────────────────',
        'بيانات المرسل',
        '──────────────────────────────────────',
    ];

    $labels = istiqrar_forms_field_labels();
    foreach ($fields as $key => $value) {
        $value = trim((string) $value);
        if ($value === '') {
            continue;
        }
        $label   = $labels[$key] ?? $key;
        $lines[] = $label . ': ' . $value;
    }

    $lines[] = '';
    $lines[] = '══════════════════════════════════════';

    return implode("\n", $lines);
}

/**
 * Send form email to the configured recipient.
 */
function istiqrar_forms_send(array $context, array $fields, $subject = '') {
    $name    = $fields['name'] ?? '';
    $subject = $subject ?: sprintf(
        '[%s] %s',
        $context['form_name'] ?: __('نموذج الموقع', 'istiqrar'),
        $name ?: __('زائر', 'istiqrar')
    );

    $body    = istiqrar_forms_build_body($context, $fields);
    $reply   = $fields['email'] ?? '';
    $headers = istiqrar_forms_mail_headers($reply);

    return wp_mail(istiqrar_forms_recipient(), $subject, $body, $headers);
}

/**
 * Sanitize a map of POST fields with length limits.
 */
function istiqrar_forms_sanitize_post(array $map) {
    $out = [];
    foreach ($map as $key => $max) {
        $raw = wp_unslash($_POST[$key] ?? '');
        if ($key === 'email') {
            $out[$key] = sanitize_email($raw);
        } elseif (in_array($key, ['message', 'project_idea', 'intro_message'], true)) {
            $out[$key] = istiqrar_limit_text(sanitize_textarea_field($raw), $max);
        } else {
            $out[$key] = istiqrar_limit_text(sanitize_text_field($raw), $max);
        }
    }
    return $out;
}

/* ── AJAX: Consultation / contact forms ── */
function istiqrar_handle_consultation() {
    istiqrar_forms_verify_request();

    $context = istiqrar_forms_get_context();
    $data    = istiqrar_forms_sanitize_post([
        'name'     => 160,
        'email'    => 160,
        'phone'    => 40,
        'company'  => 160,
        'service'  => 160,
        'industry' => 160,
        'budget'   => 160,
        'message'  => 3000,
    ]);

    if (empty($data['name']) || (empty($data['email']) && empty($data['phone']))) {
        wp_send_json_error(['message' => __('يرجى تعبئة الحقول المطلوبة', 'istiqrar')]);
    }
    if ($data['email'] && !is_email($data['email'])) {
        wp_send_json_error(['message' => __('بريد إلكتروني غير صالح', 'istiqrar')]);
    }

    if (!istiqrar_forms_send($context, $data)) {
        wp_send_json_error(['message' => __('تعذر الإرسال الآن، يرجى المحاولة لاحقاً', 'istiqrar')], 500);
    }

    istiqrar_forms_mark_sent();
    do_action('istiqrar_consultation_submitted', $data, $context);
    wp_send_json_success(['message' => __('تم استلام طلبك! سنتواصل معك قريباً.', 'istiqrar')]);
}
add_action('wp_ajax_istiqrar_consultation', 'istiqrar_handle_consultation');
add_action('wp_ajax_nopriv_istiqrar_consultation', 'istiqrar_handle_consultation');

/* ── AJAX: Footer chat widget ── */
function istiqrar_handle_chat() {
    istiqrar_forms_verify_request();

    $context = istiqrar_forms_get_context();
    if (!$context['form_name']) {
        $context['form_name'] = 'نموذج اتصل بنا - الدردشة السريعة';
    }

    $data = istiqrar_forms_sanitize_post([
        'name'          => 160,
        'phone'         => 40,
        'project_idea'  => 3000,
        'intro_message' => 500,
    ]);

    if (empty($data['name']) || empty($data['phone'])) {
        wp_send_json_error(['message' => __('يرجى إدخال الاسم ورقم الهاتف', 'istiqrar')]);
    }

    if (!istiqrar_forms_send($context, $data, sprintf('[اتصل بنا] %s', $data['name']))) {
        wp_send_json_error(['message' => __('تعذر الإرسال الآن، يرجى المحاولة لاحقاً', 'istiqrar')], 500);
    }

    istiqrar_forms_mark_sent();
    wp_send_json_success(['message' => __('تم استلام بياناتك، شكراً لك!', 'istiqrar')]);
}
add_action('wp_ajax_istiqrar_chat', 'istiqrar_handle_chat');
add_action('wp_ajax_nopriv_istiqrar_chat', 'istiqrar_handle_chat');

/* ── AJAX: Newsletter ── */
function istiqrar_handle_newsletter() {
    istiqrar_forms_verify_request();

    $context = istiqrar_forms_get_context();
    if (!$context['form_name']) {
        $context['form_name'] = 'نموذج الاشتراك في النشرة البريدية';
    }

    $email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    if (!is_email($email)) {
        wp_send_json_error(['message' => __('بريد إلكتروني غير صالح', 'istiqrar')]);
    }

    $fields = ['email' => $email];
    if (!istiqrar_forms_send($context, $fields, sprintf('[Newsletter] %s', $email))) {
        wp_send_json_error(['message' => __('تعذر الإرسال الآن، يرجى المحاولة لاحقاً', 'istiqrar')], 500);
    }

    istiqrar_forms_mark_sent();
    wp_send_json_success(['message' => __('شكراً! تم اشتراكك بنجاح.', 'istiqrar')]);
}
add_action('wp_ajax_istiqrar_newsletter', 'istiqrar_handle_newsletter');
add_action('wp_ajax_nopriv_istiqrar_newsletter', 'istiqrar_handle_newsletter');
