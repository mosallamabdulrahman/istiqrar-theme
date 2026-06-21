<?php
/**
 * Meta Boxes for Custom Post Types
 * @package istiqrar
 */
if (!defined('ABSPATH')) exit;

/* FEASIBILITY STUDY META BOXES */
function istiqrar_feasibility_meta_boxes() {
    add_meta_box(
        'istiqrar_feasibility_archive_details',
        __('بيانات بطاقة الدراسة', 'istiqrar'),
        'istiqrar_feasibility_archive_meta_cb',
        'feasibility-study',
        'normal',
        'high'
    );

    add_meta_box(
        'istiqrar_feasibility_single_details',
        __('بيانات صفحة الدراسة', 'istiqrar'),
        'istiqrar_feasibility_single_meta_cb',
        'feasibility-study',
        'normal',
        'high'
    );

    add_meta_box(
        'istiqrar_feasibility_related',
        __('دراسات ذات صلة', 'istiqrar'),
        'istiqrar_feasibility_related_meta_cb',
        'feasibility-study',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'istiqrar_feasibility_meta_boxes');

function istiqrar_feasibility_media_field($post_id, $meta_key, $label) {
    $attachment_id = absint(get_post_meta($post_id, $meta_key, true));
    $preview = $attachment_id ? wp_get_attachment_image_url($attachment_id, 'medium') : '';
    ?>
    <div class="istiqrar-media-field" data-media-field>
        <strong style="display:block;margin-bottom:8px;"><?php echo esc_html($label); ?></strong>
        <div data-media-preview style="margin-bottom:10px;">
            <?php if ($preview) : ?>
                <img src="<?php echo esc_url($preview); ?>" alt="" style="display:block;max-width:260px;height:auto;border:1px solid #dcdcde;border-radius:6px;">
            <?php endif; ?>
        </div>
        <input type="hidden" name="<?php echo esc_attr($meta_key); ?>" value="<?php echo esc_attr($attachment_id); ?>" data-media-input>
        <button type="button" class="button button-secondary" data-media-select>
            <?php echo esc_html($attachment_id ? __('تغيير الصورة', 'istiqrar') : __('اختيار صورة', 'istiqrar')); ?>
        </button>
        <button type="button" class="button button-link-delete" data-media-remove <?php echo $attachment_id ? '' : 'hidden'; ?>>
            <?php esc_html_e('حذف الصورة', 'istiqrar'); ?>
        </button>
    </div>
    <?php
}

function istiqrar_feasibility_archive_meta_cb($post) {
    wp_nonce_field('istiqrar_feasibility_meta_nonce', 'feasibility_meta_nonce');
    $short_description = get_post_meta($post->ID, '_feasibility_short_description', true);
    ?>
    <div>
        <label for="feasibility-short-description" style="display:block;font-weight:600;margin-bottom:8px;">
            <?php esc_html_e('الوصف المختصر الظاهر في صفحة الدراسات', 'istiqrar'); ?>
        </label>
        <textarea id="feasibility-short-description" name="_feasibility_short_description" rows="7" style="width:100%;"><?php echo esc_textarea($short_description); ?></textarea>
    </div>
    <?php
}

function istiqrar_feasibility_single_meta_cb($post) {
    $quote = get_post_meta($post->ID, '_feasibility_executor_quote', true);
    $identity = get_post_meta($post->ID, '_feasibility_executor_identity', true);
    $study_date = get_post_meta($post->ID, '_feasibility_study_date', true);
    ?>
    <div style="display:grid;grid-template-columns:minmax(260px,.8fr) minmax(300px,1.2fr);gap:24px;align-items:start;">
        <?php istiqrar_feasibility_media_field($post->ID, '_feasibility_executor_image_id', __('صورة منفذ الدراسة', 'istiqrar')); ?>
        <table class="form-table" role="presentation" style="margin-top:0;">
            <tbody>
                <tr>
                    <th><label for="feasibility-executor-quote"><?php esc_html_e('المقولة أو الوصف القصير', 'istiqrar'); ?></label></th>
                    <td><textarea id="feasibility-executor-quote" name="_feasibility_executor_quote" rows="4" style="width:100%;"><?php echo esc_textarea($quote); ?></textarea></td>
                </tr>
                <tr>
                    <th><label for="feasibility-executor-identity"><?php esc_html_e('الاسم والوظيفة', 'istiqrar'); ?></label></th>
                    <td>
                        <input id="feasibility-executor-identity" type="text" name="_feasibility_executor_identity" value="<?php echo esc_attr($identity); ?>" style="width:100%;">
                        <p class="description"><?php esc_html_e('مثال: أحمد محمد - مستشار اقتصادي', 'istiqrar'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th><label for="feasibility-study-date"><?php esc_html_e('تاريخ الدراسة', 'istiqrar'); ?></label></th>
                    <td><input id="feasibility-study-date" type="date" name="_feasibility_study_date" value="<?php echo esc_attr($study_date); ?>"></td>
                </tr>
            </tbody>
        </table>
    </div>
    <p class="description" style="margin-top:18px;">
        <?php esc_html_e('اكتب محتوى الدراسة الكامل في محرر Gutenberg الموجود أعلى هذه البيانات.', 'istiqrar'); ?>
    </p>
    <?php
}

function istiqrar_feasibility_related_meta_cb($post) {
    $selected = array_map('absint', (array) get_post_meta($post->ID, '_feasibility_related_ids', true));
    $studies = get_posts([
        'post_type'      => 'feasibility-study',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'post__not_in'   => [$post->ID],
        'orderby'        => 'title',
        'order'          => 'ASC',
    ]);
    ?>
    <p><?php esc_html_e('اختر الدراسات التي ستظهر أسفل هذه الدراسة. عند عدم الاختيار سيعرض الموقع دراسات من نفس التصنيف تلقائياً.', 'istiqrar'); ?></p>
    <select name="_feasibility_related_ids[]" multiple size="10" style="width:100%;">
        <?php foreach ($studies as $study) : ?>
            <option value="<?php echo esc_attr($study->ID); ?>" <?php selected(in_array($study->ID, $selected, true)); ?>>
                <?php echo esc_html($study->post_title); ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?php
}

function istiqrar_save_feasibility_meta($post_id) {
    if (!isset($_POST['feasibility_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['feasibility_meta_nonce'])), 'istiqrar_feasibility_meta_nonce')) {
        return;
    }
    if ((defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || wp_is_post_revision($post_id)) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $textareas = ['_feasibility_short_description', '_feasibility_executor_quote'];
    foreach ($textareas as $key) {
        if (isset($_POST[$key])) {
            update_post_meta($post_id, $key, sanitize_textarea_field(wp_unslash($_POST[$key])));
        }
    }

    $text_fields = ['_feasibility_executor_identity', '_feasibility_study_date'];
    foreach ($text_fields as $key) {
        if (isset($_POST[$key])) {
            $value = sanitize_text_field(wp_unslash($_POST[$key]));
            if ('_feasibility_study_date' === $key && $value && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
                $value = '';
            }
            update_post_meta($post_id, $key, $value);
        }
    }

    update_post_meta(
        $post_id,
        '_feasibility_executor_image_id',
        isset($_POST['_feasibility_executor_image_id']) ? absint($_POST['_feasibility_executor_image_id']) : 0
    );

    $related = isset($_POST['_feasibility_related_ids'])
        ? array_values(array_unique(array_filter(array_map('absint', (array) wp_unslash($_POST['_feasibility_related_ids'])))))
        : [];
    $related = array_values(array_diff($related, [$post_id]));
    update_post_meta($post_id, '_feasibility_related_ids', $related);
}
add_action('save_post_feasibility-study', 'istiqrar_save_feasibility_meta');

function istiqrar_feasibility_admin_assets($hook) {
    if (!in_array($hook, ['post.php', 'post-new.php'], true)) {
        return;
    }

    $screen = get_current_screen();
    if (!$screen || 'feasibility-study' !== $screen->post_type) {
        return;
    }

    wp_enqueue_media();
    $script_path = ISTIQRAR_DIR . '/assets/js/admin-feasibility.js';
    wp_enqueue_script(
        'istiqrar-admin-feasibility',
        ISTIQRAR_URI . '/assets/js/admin-feasibility.js',
        [],
        file_exists($script_path) ? filemtime($script_path) : ISTIQRAR_VER,
        true
    );
    wp_localize_script('istiqrar-admin-feasibility', 'istiqrarFeasibilityAdmin', [
        'title'  => __('اختيار صورة', 'istiqrar'),
        'button' => __('استخدام الصورة', 'istiqrar'),
        'change' => __('تغيير الصورة', 'istiqrar'),
        'select' => __('اختيار صورة', 'istiqrar'),
    ]);
}
add_action('admin_enqueue_scripts', 'istiqrar_feasibility_admin_assets');
