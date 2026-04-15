<?php
add_action( 'rest_api_init', function () {
    register_rest_route( 'methods', '/page', array(
        'methods' => 'GET',
        'callback' => 'getPage',
        'permission_callback' => '__return_true',
    ) );
} );

function getPage(WP_REST_Request $request) {
$path = $request->get_param('path');
 $page = get_page_by_path($path, OBJECT, 'page');

    $fields = get_fields($page->ID);
    return array(
        'title' => $page->post_title,
        'slug'  => $page->post_name,
        'id'    => $page->ID,
        'content' => apply_filters('the_content', $page->post_content),
        'excerpt' => $page->post_excerpt,
        'status'  => $page->post_status,
        'date'    => $page->post_date,
        'fields'    => $fields,
    );
}
