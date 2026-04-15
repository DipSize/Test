<?php
add_action( 'rest_api_init', function () {
    register_rest_route( 'methods', '/createRequest', array(
        'methods' => 'POST',
        'callback' => 'createRequest',
        'permission_callback' => '__return_true'
    ) );
} );
function createRequest1( WP_REST_Request $request ) {
$params = $request->get_params();
var_dump($params);
// Specify the URL and data

$name = $params['name'];
$nickname = $params['nickname'];
$token = '8507609617:AAF8XuprUn3ON0qptEIV7v1xDS0mzmPQ1FU';
$url = "https://api.telegram.org/bot$token/sendMessage?chat_id=1025481581&text=Имя : $name, Никнейм : $nickname";
// file_get_contents($url); //можно так

// Initialize cURL session
$ch = curl_init();

// Set cURL options
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// Execute cURL session
$response = curl_exec($ch);

// Check for cURL errors
if ($response === false) {
    die('Error occurred while fetching the data: ' 
        . curl_error($ch));
}

//Создать пост у которого тип поста заявка, заголовок ему дать - Заявка от *текущая дата*
// Обновить поля поста имя и ник заполнив их данными из $response
// Делается функциями вордпреса и

$request = array(
    'post_title'   => 'Заявка от ' . current_time('mysql'),
    // 'post_content' => 'Имя: ' . $name . "\nНик: " . $nickname,
    'post_status'  => 'publish',
    'post_type' => 'post_type_name'
);
$request_id = wp_insert_post( $request );

update_field('name', $name, $request_id);

return $request_id;


}