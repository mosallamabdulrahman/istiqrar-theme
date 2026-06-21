<?php
if (!defined('ABSPATH')) exit;

get_header();

global $wp_query;
$term = get_queried_object();
$feasibility_query = $wp_query;
$feasibility_title = $term instanceof WP_Term ? $term->name : __('دراسات الجدوى', 'istiqrar');
$feasibility_subtitle = $term instanceof WP_Term && $term->description
    ? wp_strip_all_tags($term->description)
    : __('دراسات متخصصة ضمن التصنيف المختار', 'istiqrar');

include locate_template('templates/feasibility/archive-layout.php');

get_footer();
