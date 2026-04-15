<?php
add_action('rest_api_init', function () {
    register_rest_route('methods', '/products', [
        'methods'  => 'GET',
        'callback' => function ($request) {

            $meta_query = [];

            foreach (['size', 'color', 'type'] as $field) {
                if ($value = $request->get_param($field)) {
                    $meta_query[] = [
                        'key'     => $field,
                        'value'   => $value,
                        'compare' => '='
                    ];
                }
            }

            $args = ['post_type' => 'post'];

            if ($meta_query) {
                $meta_query['relation'] = 'AND';
                $args['meta_query'] = $meta_query;
            }

            $query = new WP_Query($args);

            $token = '8507609617:AAF8XuprUn3ON0qptEIV7v1xDS0mzmPQ1FU';

            return array_map(function ($post) use ($token) {

                $title = get_the_title($post->ID);
                $size  = get_field('size', $post->ID); // пиздец че изменилось
                $color = get_field('color', $post->ID);
                $type  = get_field('type', $post->ID);

                
                $url = "https://api.telegram.org/bot$token/sendMessage?chat_id=1025481581&text=Категория: $type \nНазвание: $title\nРазмер: $size \nЦвет: $color \n ";
                wp_remote_get($url);

                return [
                    'id'    => $post->ID,
                    'title' => $title,
                    'size'  => $size,
                    'color' => $color,
                    'type'  => $type,
                ];

            }, $query->posts);
        },
        'permission_callback' => '__return_true'
    ]);
});