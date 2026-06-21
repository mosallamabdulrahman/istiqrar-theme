<?php
/*
Template Name: دراسات الجدوى | Feasibility
*/

if (!defined('ABSPATH')) exit;

get_header();

$paged = max(1, get_query_var('paged'), get_query_var('page'));
$feasibility_query = new WP_Query([
    'post_type'      => 'feasibility-study',
    'post_status'    => 'publish',
    'posts_per_page' => 14,
    'paged'          => $paged,
    'orderby'        => ['menu_order' => 'ASC', 'date' => 'DESC'],
]);
$feasibility_title = get_the_title() ?: __('دراسات الجدوى', 'istiqrar');
$feasibility_subtitle = __('دراسات احترافية تساعدك على اتخاذ قرار استثماري واضح ومدروس', 'istiqrar');

include locate_template('templates/feasibility/archive-layout.php');

wp_reset_postdata();
get_footer();
