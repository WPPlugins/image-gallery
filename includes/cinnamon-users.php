<?php
function cinnamon_count_user_posts_by_type( $userid ) {
    $ip_slug = get_imagepress_option( 'ip_slug' );

    $query_args = [
        'author'         => intval( $userid ),
        'post_type'      => $ip_slug,
        'post_status'    => 'any',
        'fields'         => 'ids',
        'posts_per_page' => -1,
        'no_found_rows'  => true,
    ];

    $query = new WP_Query( $query_args );
    $count = count( $query->posts );

    return apply_filters( 'get_usernumposts', $count, $userid );
}


function cinnamon_get_related_author_posts($author) {
    $ip_slug = get_imagepress_option('ip_slug');
    $authors_posts = get_posts(array(
        'author' => $author,
        'posts_per_page' => 9,
        'has_password' => false, // Password-protected images are never listed.
        'post_type' => $ip_slug
    ));

    $output = '';
    if($authors_posts) {
        $output .= '
        <div class="cinnamon-grid"><ul>';
            foreach($authors_posts as $authors_post) {
                $post_thumbnail_id = get_post_thumbnail_id( $authors_post->ID );
                $image_attributes  = wp_get_attachment_image_src( $post_thumbnail_id, 'thumbnail' );

                // Images without a thumbnail are skipped.
                if ( ! $image_attributes ) {
                    continue;
                }

                $output .= '<li><a href="' . esc_url( get_permalink( $authors_post->ID ) ) . '"><img src="' . esc_url( $image_attributes[0] ) . '" width="' . (int) $image_attributes[1] . '" height="' . (int) $image_attributes[2] . '" alt="' . esc_attr( get_the_title( $authors_post->ID ) ) . '"></a></li>';
            }

        $output .= '</ul></div>';
    }

    return $output;
}
