<?php
add_action('rest_api_init', function () {
    register_rest_route('methods', '/createUser', array(
        'methods' => 'POST',
        'callback' => 'createUser',
        'permission_callback' => '__return_true'
    ));
});

function createUser(WP_REST_Request $request) {

    $params = $request->get_params();

    $username = $params['username'];
    $password = $params['password'];
    $email    = $params['email'] ;
    $lastname    = $params['lastname'];
    $firstname = $params['firstname'];
    $phone = $params['phone'];


    $user_id = wp_create_user($username, $password, $email);
    $userdata = [
      'ID' => $user_id,
      'last_name' => $lastname,   
      'first_name' => $firstname,   
    ];
    wp_update_user( $userdata );
    update_user_meta($user_id, 'phone', $phone);
    return new WP_REST_Response([
        'user_id' => $user_id
    ]);

  
}