<?php
if (!defined('ABSPATH')) exit;

get_header();

global $wp_query;
$feasibility_query = $wp_query;
$feasibility_title = post_type_archive_title('', false) ?: __('دراسات الجدوى', 'istiqrar');
$feasibility_subtitle = __('دراسات احترافية تساعدك على اتخاذ قرار استثماري واضح ومدروس', 'istiqrar');

include locate_template('templates/feasibility/archive-layout.php');

get_footer();
