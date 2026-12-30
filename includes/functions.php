<?php
function imagepress_registration() {
    $ip_slug = sanitize_text_field( get_imagepress_option( 'ip_slug' ) );

    if ( empty( $ip_slug ) ) {
        $ip_slug = 'image';
    }

    $image_type_labels = [
        'name'                  => _x( 'Images', 'Post type general name', 'image-gallery' ),
        'singular_name'         => _x( 'Image', 'Post type singular name', 'image-gallery' ),
        'menu_name'             => __( 'ImagePress', 'image-gallery' ),
        'name_admin_bar'        => __( 'Image', 'image-gallery' ),
        'archives'              => __( 'Image archives', 'image-gallery' ),
        'parent_item_colon'     => __( 'Parent image:', 'image-gallery' ),
        'all_items'             => __( 'All images', 'image-gallery' ),
        'add_new_item'          => __( 'Add new image', 'image-gallery' ),
        'add_new'               => __( 'Add new', 'image-gallery' ),
        'new_item'              => __( 'New image', 'image-gallery' ),
        'edit_item'             => __( 'Edit image', 'image-gallery' ),
        'update_item'           => __( 'Update image', 'image-gallery' ),
        'view_item'             => __( 'View image', 'image-gallery' ),
        'search_items'          => __( 'Search image', 'image-gallery' ),
        'not_found'             => __( 'Not found', 'image-gallery' ),
        'not_found_in_trash'    => __( 'Not found in trash', 'image-gallery' ),
        'featured_image'        => __( 'Featured image', 'image-gallery' ),
        'set_featured_image'    => __( 'Set featured image', 'image-gallery' ),
        'remove_featured_image' => __( 'Remove featured image', 'image-gallery' ),
        'use_featured_image'    => __( 'Use as featured image', 'image-gallery' ),
        'insert_into_item'      => __( 'Insert into image', 'image-gallery' ),
        'uploaded_to_this_item' => __( 'Uploaded to this image', 'image-gallery' ),
        'items_list'            => __( 'Images list', 'image-gallery' ),
        'items_list_navigation' => __( 'Images list navigation', 'image-gallery' ),
        'filter_items_list'     => __( 'Filter images list', 'image-gallery' ),
    ];

    $image_type_args = [
        'label'                 => __( 'Image', 'image-gallery' ),
        'description'           => __( 'Image post type', 'image-gallery' ),
        'labels'                => $image_type_labels,
        'supports'              => [ 'title', 'editor', 'author', 'thumbnail', 'comments', 'custom-fields', 'publicize', 'wpcom-markdown' ],
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 5,
        'menu_icon'             => 'dashicons-format-gallery',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => true,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'post',
        'show_in_rest'          => true,
        'rest_base'             => $ip_slug,
        'rest_controller_class' => 'WP_REST_Posts_Controller',
    ];

    register_post_type( $ip_slug, $image_type_args );

    $image_taxonomy = [
        'name'                       => _x( 'Image categories', 'Taxonomy general name', 'image-gallery' ),
        'singular_name'              => _x( 'Image category', 'Taxonomy singular name', 'image-gallery' ),
        'menu_name'                  => __( 'Image Categories', 'image-gallery' ),
        'all_items'                  => __( 'All image categories', 'image-gallery' ),
        'parent_item'                => __( 'Parent image category', 'image-gallery' ),
        'parent_item_colon'          => __( 'Parent image category:', 'image-gallery' ),
        'new_item_name'              => __( 'New image category', 'image-gallery' ),
        'add_new_item'               => __( 'Add new image category', 'image-gallery' ),
        'edit_item'                  => __( 'Edit image category', 'image-gallery' ),
        'update_item'                => __( 'Update image category', 'image-gallery' ),
        'view_item'                  => __( 'View image category', 'image-gallery' ),
        'separate_items_with_commas' => __( 'Separate image categories with commas', 'image-gallery' ),
        'add_or_remove_items'        => __( 'Add or remove image categories', 'image-gallery' ),
        'choose_from_most_used'      => __( 'Choose from the most used', 'image-gallery' ),
        'popular_items'              => __( 'Popular image categories', 'image-gallery' ),
        'search_items'               => __( 'Search image categories', 'image-gallery' ),
        'not_found'                  => __( 'Not found', 'image-gallery' ),
        'no_terms'                   => __( 'No image categories', 'image-gallery' ),
        'items_list'                 => __( 'Image categories list', 'image-gallery' ),
        'items_list_navigation'      => __( 'Image categories list navigation', 'image-gallery' ),
    ];

    $image_category_args = [
        'labels'                => $image_taxonomy,
        'hierarchical'          => true,
        'public'                => true,
        'show_ui'               => true,
        'show_admin_column'     => true,
        'show_in_nav_menus'     => true,
        'show_tagcloud'         => false,
        'show_in_rest'          => true,
        'rest_base'             => 'image-category',
        'rest_controller_class' => 'WP_REST_Terms_Controller',
    ];

    register_taxonomy( 'imagepress_image_category', [ $ip_slug ], $image_category_args );
}

function ip_get_post_views( $post_id ) {
    $count = get_post_meta( $post_id, 'post_views_count', true );

    return empty( $count ) ? 0 : $count;
}
function ip_set_post_views( $post_id ) {
    $count = get_post_meta( $post_id, 'post_views_count', true );
    $count = empty( $count ) ? 1 : $count + 1;

    update_post_meta( $post_id, 'post_views_count', $count );
}



// frontend image editor
function ip_editor() {
    global $wpdb, $post;

    $out = '';

    $current_user = wp_get_current_user();

    // check if user is author // show author tools
    if ( is_user_logged_in() && intval( $post->post_author ) === intval( $current_user->ID ) ) {
        $out .= ' | <a href="#" class="ip-editor-display" id="ip-editor-open">' . __( 'Author tools', 'image-gallery' ) . '</a>';

        $edit_id = get_the_ID();

        if ( ! empty( $_POST['post_id'] ) && ! empty( $_POST['post_title'] ) && isset( $_POST['update_post_nonce'] ) && isset( $_POST['postcontent'] ) ) {
            $post_id    = absint( wp_unslash( $_POST['post_id'] ) );
            $post_title = sanitize_text_field( wp_unslash( $_POST['post_title'] ) );
            $post_content = wp_kses_post( wp_unslash( $_POST['postcontent'] ) );
            $nonce      = sanitize_text_field( wp_unslash( $_POST['update_post_nonce'] ) );
            $post_type  = get_post_type( $post_id );
            $capability = ( 'page' === (string) $post_type ) ? 'edit_page' : 'edit_post';
            if ( $post_id > 0 && $post_title !== '' && intval( get_post_field( 'post_author', $post_id ) ) === intval( $current_user->ID ) && current_user_can( $capability, $post_id ) && wp_verify_nonce( $nonce, 'update_post_' . $post_id ) ) {
                $post_data = [
                    'ID'           => $post_id,
                    'post_content' => $post_content,
                    'post_title'   => $post_title,
                    'post_name'    => sanitize_title( $post_title ),
                ];
                wp_update_post( $post_data );

                imagepress_process_image( 'imagepress_image_file', $post_id, 1 );

                $images = get_children(
                    [
                        'post_parent'    => $post_id,
                        'post_status'    => 'inherit',
                        'post_type'      => 'attachment',
                        'post_mime_type' => 'image',
                        'order'          => 'ASC',
                        'orderby'        => 'menu_order ID',
                    ]
                );
                $count  = $images ? count( $images ) : 0;
                if ( (int) $count === 1 || ! has_post_thumbnail( $post_id ) ) {
                    foreach ( $images as $attachment_id => $image ) {
                        set_post_thumbnail( $post_id, $image->ID );
                    }
                }

                wp_set_object_terms( $post_id, (int) $_POST['imagepress_image_category'], 'imagepress_image_category' );
            }
        }

        $out         .= '<div id="info" class="ip-editor">
            <form id="post" class="post-edit front-end-form imagepress-form thin-ui-form" method="post" enctype="multipart/form-data">
                <input type="hidden" name="post_id" value="' . $edit_id . '">';
                $out .= wp_nonce_field( 'update_post_' . $edit_id, 'update_post_nonce', true, false );

                $out .= '<p>
                    <label for="post_title">' . __( 'Title', 'image-gallery' ) . '</label><br>
                    <input type="text" id="post_title" name="post_title" value="' . esc_attr( get_the_title( $edit_id ) ) . '">
                </p>
                <p>
                    <label for="postcontent">' . __( 'Description', 'image-gallery' ) . '</label><br>
                    <textarea id="postcontent" name="postcontent" rows="3">' . wp_strip_all_tags( get_post_field( 'post_content', $edit_id ) ) . '</textarea></p>
                <hr>';

                $ip_category = wp_get_object_terms( $edit_id, 'imagepress_image_category' );

                $out .= imagepress_get_image_categories_dropdown( 'imagepress_image_category', ( ! is_wp_error( $ip_category ) && ! empty( $ip_category[0] ) ) ? (int) $ip_category[0]->term_id : 0 );

                $ip_upload_size = get_imagepress_option( 'ip_upload_size' );
                $uploadsize     = number_format( ( ( $ip_upload_size * 1024 ) / 1024000 ), 0, '.', '' );
                $datauploadsize = $uploadsize * 1024000;

                $out .= '<p><label for="imagepress_image_file">Replace main image (' . $uploadsize . 'MB ' . __( 'maximum', 'image-gallery' ) . ')...</label><br><input type="file" accept="image/*" data-max-size="' . $datauploadsize . '" name="imagepress_image_file" id="imagepress_image_file"></p>
                <hr>';

                // After deleting an image, the user goes to the home page.
                $ip_delete_redirection = esc_url( home_url( '/' ) );

                $out .= '<p>
                    <input type="submit" id="submit" value="' . __( 'Update', 'image-gallery' ) . '">
                    <a href="#" data-redirect="' . $ip_delete_redirection . '" data-image-id="' . get_the_ID() . '" class="button" id="ip-editor-delete-image">' . __( 'Delete', 'image-gallery' ) . '</a>
                </p>
            </form>
        </div>';

        wp_reset_query();

        return $out;
    }
}

/*
 * Shared with ImagePress PRO (keep both copies identical apart from the text domain).
 */

/**
 * Admin shortcode generator for [imagepress-add] and [imagepress-loop].
 */
function imagepress_shortcode_generator() {
    $categories = get_terms(
        [
            'taxonomy'   => 'imagepress_image_category',
            'hide_empty' => false,
        ]
    );
    $options    = '<option value="">' . esc_html__( 'All categories', 'image-gallery' ) . '</option>';

    foreach ( is_array( $categories ) ? $categories : [] as $term ) {
        $options .= '<option value="' . esc_attr( $term->slug ) . '">' . esc_html( $term->name ) . '</option>';
    }

    return '<h2>' . esc_html__( 'Shortcode Generator', 'image-gallery' ) . '</h2>
    <form id="ip-generator">
        <table class="form-table" role="presentation">
            <tr><th scope="row"><label for="ip-gen-type">' . esc_html__( 'Show', 'image-gallery' ) . '</label></th><td><select id="ip-gen-type" name="type"><option value="imagepress-loop">' . esc_html__( 'Image gallery', 'image-gallery' ) . '</option><option value="imagepress-add">' . esc_html__( 'Upload form', 'image-gallery' ) . '</option></select></td></tr>
            <tr><th scope="row"><label for="ip-gen-category">' . esc_html__( 'Category', 'image-gallery' ) . '</label></th><td><select id="ip-gen-category" name="category">' . $options . '</select><p class="description">' . esc_html__( 'For the upload form, this fixes (and hides) the category.', 'image-gallery' ) . '</p></td></tr>
            <tr class="ip-gen-loop"><th scope="row"><label for="ip-gen-user">' . esc_html__( 'User ID', 'image-gallery' ) . '</label></th><td><input type="number" min="0" id="ip-gen-user" name="user" class="small-text"></td></tr>
            <tr class="ip-gen-loop"><th scope="row"><label for="ip-gen-count">' . esc_html__( 'Number of images', 'image-gallery' ) . '</label></th><td><input type="number" min="0" id="ip-gen-count" name="count" class="small-text"><p class="description">' . esc_html__( 'Leave empty for all images with pagination.', 'image-gallery' ) . '</p></td></tr>
            <tr class="ip-gen-loop"><th scope="row"><label for="ip-gen-columns">' . esc_html__( 'Columns', 'image-gallery' ) . '</label></th><td><input type="number" min="1" max="12" id="ip-gen-columns" name="columns" class="small-text"></td></tr>
            <tr class="ip-gen-loop"><th scope="row"><label for="ip-gen-sort">' . esc_html__( 'Sort by', 'image-gallery' ) . '</label></th><td><select id="ip-gen-sort" name="sort"><option value="">' . esc_html__( 'Default', 'image-gallery' ) . '</option><option value="views">' . esc_html__( 'Views', 'image-gallery' ) . '</option></select></td></tr>
            <tr class="ip-gen-loop"><th scope="row">' . esc_html__( 'Filters', 'image-gallery' ) . '</th><td><label><input type="checkbox" name="filters" value="yes"> ' . esc_html__( 'Show sort and filter controls', 'image-gallery' ) . '</label></td></tr>
            <tr><th scope="row"><label for="ip-gen-output">' . esc_html__( 'Shortcode', 'image-gallery' ) . '</label></th><td><input type="text" id="ip-gen-output" class="large-text code" readonly><p><button type="button" class="button button-primary" id="ip-gen-copy">' . esc_html__( 'Copy shortcode', 'image-gallery' ) . '</button> <span id="ip-gen-status" role="status"></span></p></td></tr>
        </table>
    </form>
    <script type="module">
        const form = document.getElementById("ip-generator");
        const output = document.getElementById("ip-gen-output");

        const build = () => {
            const data = new FormData(form);
            const type = data.get("type");
            const keys = type === "imagepress-add" ? ["category"] : ["category", "user", "count", "columns", "sort", "filters"];

            form.querySelectorAll(".ip-gen-loop").forEach((row) => { row.hidden = type === "imagepress-add"; });
            output.value = `[${type}${keys.filter((key) => data.get(key)).map((key) => ` ${key}="${data.get(key)}"`).join("")}]`;
        };

        form.addEventListener("input", build);
        build();

        document.getElementById("ip-gen-copy").addEventListener("click", async () => {
            await navigator.clipboard.writeText(output.value);
            document.getElementById("ip-gen-status").textContent = "' . esc_js( __( 'Copied!', 'image-gallery' ) ) . '";
        });
    </script>';
}

/**
 * Show square brackets as text: visitors must not run shortcodes through a title or a description.
 */
function imagepress_encode_brackets( $text ) {
    return str_replace( [ '[', ']' ], [ '&#91;', '&#93;' ], $text );
}

/**
 * Honeypot field: hidden from people and assistive tech, filled in by most bots.
 */
function imagepress_honeypot_field() {
    return '<p class="ip-hp" aria-hidden="true" style="position:absolute;left:-9999px"><label for="ip_website">Website</label><input type="text" id="ip_website" name="ip_website" tabindex="-1" autocomplete="off"></p>';
}

/**
 * Honeypot and per-IP rate limit (filter `imagepress_rate_limit`, default 20 uploads per hour).
 */
function imagepress_is_spam_upload() {
    if ( ! empty( $_POST['ip_website'] ) ) {
        return true;
    }

    $ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? (string) filter_var( wp_unslash( $_SERVER['REMOTE_ADDR'] ), FILTER_VALIDATE_IP ) : '';
    $key   = 'imagepress_rate_' . md5( $ip . wp_salt() );
    $count = (int) get_transient( $key );

    if ( $count >= (int) apply_filters( 'imagepress_rate_limit', 20 ) ) {
        return true;
    }

    set_transient( $key, $count + 1, HOUR_IN_SECONDS );

    return false;
}

function imagepress_is_valid_image_upload( $field, $max_kb ) {
    $file = $_FILES[ $field ] ?? null;

    if ( ! is_array( $file ) || (int) ( $file['error'] ?? UPLOAD_ERR_NO_FILE ) !== UPLOAD_ERR_OK || ! is_uploaded_file( $file['tmp_name'] ) ) {
        return false;
    }

    if ( $max_kb > 0 && (int) $file['size'] > $max_kb * 1024 ) {
        return false;
    }

    $check = wp_check_filetype_and_ext( $file['tmp_name'], $file['name'] );

    return in_array( $check['type'], [ 'image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/avif', 'image/heic' ], true );
}

// ip_editor() related actions
function ip_delete_post() {
    check_ajax_referer( 'ajax-nonce', 'nonce' );

    $image_id = isset( $_POST['id'] ) ? absint( wp_unslash( $_POST['id'] ) ) : 0;
    $ip_slug  = get_imagepress_option( 'ip_slug' );

    if ( $image_id < 1 || get_post_type( $image_id ) !== $ip_slug || intval( get_post_field( 'post_author', $image_id ) ) !== get_current_user_id() || ! current_user_can( 'delete_post', $image_id ) ) {
        wp_send_json_error( 'Unauthorized', 403 );
    }

    $files = get_attached_media( 'image', $image_id );

    if ( wp_delete_post( $image_id ) ) {
        // The uploaded files go too, otherwise they stay in the Media Library.
        foreach ( $files as $file ) {
            wp_delete_attachment( $file->ID, true );
        }

        echo 'success';
    }

    wp_die();
}

add_action( 'wp_ajax_ip_delete_post', 'ip_delete_post' );

function ip_update_post_title() {
    check_ajax_referer( 'ajax-nonce', 'nonce' );

    $image_id    = isset( $_POST['id'] ) ? absint( wp_unslash( $_POST['id'] ) ) : 0;
    $post_title  = isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : '';
    $ip_slug     = get_imagepress_option( 'ip_slug' );

    if ( $image_id < 1 || $post_title === '' || get_post_type( $image_id ) !== $ip_slug || intval( get_post_field( 'post_author', $image_id ) ) !== get_current_user_id() || ! current_user_can( 'edit_post', $image_id ) ) {
        wp_send_json_error( 'Unauthorized', 403 );
    }

    $updated_post = [
        'ID'         => $image_id,
        'post_title' => $post_title,
    ];

    wp_update_post( $updated_post );

    echo 'success';

    wp_die();
}

add_action( 'wp_ajax_ip_update_post_title', 'ip_update_post_title' );



// main ImagePress image function
function ip_main_return( $image_id ) {
    global $wpdb, $post;

    $out = '';
    ip_set_post_views( $image_id );

    $post_thumbnail_id  = get_post_thumbnail_id( $image_id );
    $image_attributes   = wp_get_attachment_image_src( $post_thumbnail_id, 'full' ) ?: [ '', 0, 0 ];
    $post_thumbnail_url = $image_attributes[0];

    $ip_comments = '';

    if ( (int) get_imagepress_option( 'ip_comments' ) === 1 ) {
        $ip_comments = '<em> | </em><a href="' . get_permalink( $image_id ) . '"><i class="ai-chat-dots"></i> ' . get_comments_number( $image_id ) . '</a> ';
    }

    $shown_image = wp_get_attachment_image_src( $post_thumbnail_id, ip_get_single_image_size() );
    if ( ! $shown_image ) {
        $shown_image = $image_attributes;
    }

    $out .= ip_single_wrapper_open() . '<div class="imagepress-container">
        <a href="' . esc_url( $post_thumbnail_url ) . '"><img src="' . esc_url( $shown_image[0] ) . '" width="' . (int) $shown_image[1] . '" height="' . (int) $shown_image[2] . '" alt="' . esc_attr( get_the_title( $image_id ) ) . '"></a>
    </div>

    <div class="ip-bar">
        <i class="ai-eye-open"></i> ' . intval( ip_get_post_views( $image_id ) ) . $ip_comments;

        $out .= ip_editor();
    $out     .= '</div>

    <p>
        <div style="float: left; margin: 0 8px 0 0;">' . get_avatar( $post->post_author, 40 ) . '</div>' .
        __( 'by', 'image-gallery' ) . ' <b>' . ip_get_profile_url( $post->post_author ) . '</b>
        <br><small>' . __( 'Uploaded', 'image-gallery' ) . ' <time>' . human_time_diff( get_the_time( 'U' ), current_time( 'timestamp' ) ) . ' ago' . '</time> ' . __( 'in', 'image-gallery' ) . ' ' . get_the_term_list( get_the_ID(), 'imagepress_image_category', '', ', ', '' ) . '</small>
    </p>

    <div class="ip-clear"></div>
    <section>' .
        get_the_content() .
    '</section>';

    $out .= '<hr><section role="navigation"><p>' .
        get_previous_post_link( '%link', esc_html__( 'Previous', 'image-gallery' ) ) . ' | ' .
        get_next_post_link( '%link', esc_html__( 'Next', 'image-gallery' ) ) .
    '</p></section></div>';

    return $out;
}



function imagepress_get_images( $post_id ) {
    $thumbnail_id = get_post_thumbnail_id();
    $images       = get_children(
        [
            'post_parent'    => $post_id,
            'post_status'    => 'inherit',
            'post_type'      => 'attachment',
            'post_mime_type' => 'image',
            'order'          => 'ASC',
            'orderby'        => 'menu_order ID',
        ]
    );

    if ( $images && count( $images ) > 1 ) {
        echo '<div class="ip-more">';
        foreach ( $images as $attachment_id => $image ) {
            if ( $image->ID != $thumbnail_id ) {
                $big_array = image_downsize( $image->ID, 'full' );

                echo '<img src="' . esc_url( $big_array[0] ) . '" alt="">';
            }
        }
        echo '</div>';
    }

    $videos = get_children(
        [
            'post_parent' => $post_id,
            'post_status' => 'inherit',
            'post_type'   => 'attachment',
            'order'       => 'ASC',
            'orderby'     => 'menu_order ID',
        ]
    );

    if ( $videos && count( $videos ) > 1 ) {
        echo '<div class="ip-more">';
        foreach ( $videos as $attachment_id => $video ) {
            if ( strpos( get_post_mime_type( $video->ID ), 'video' ) !== false ) {
                echo '<video width="100%" class="ip-video-secondary" controls>
                        <source src="' . esc_url( wp_get_attachment_url( $video->ID ) ) . '" type="' . esc_attr( get_post_mime_type( $video->ID ) ) . '">
                        Your browser does not support HTML5 video.
                    </video>';
            }
        }
        echo '</div>';
    }
}

function ip_related() {
    global $post;

    // Guest uploads have no author.
    if ( (int) $post->post_author === 0 ) {
        return '';
    }

    $out = '<h3>' . __( 'More by the same author', 'image-gallery' ) . '</h3>' .
    cinnamon_get_related_author_posts( $post->post_author );

    return $out;
}


add_filter( 'wp_dropdown_cats', 'ip_wp_dropdown_categories_required', 10, 2 );
function ip_wp_dropdown_categories_required( $output, $args ) {
    if ( isset( $args['required'] ) && $args['required'] ) {
        $output = preg_replace(
            '^' . preg_quote( '<select ' ) . '^',
            '<select required ',
            $output
        );
    }

    return $output;
}

function ip_get_user_role() {
    global $current_user;

    $user_roles = $current_user->roles;
    $user_role  = array_shift( $user_roles );

    return $user_role;
}



/*
 * Refactoring of option management functions.
 * Use a get_option() wrapper.
 */
function get_imagepress_option( $option ) {
    $ip_options = get_option( 'imagepress' );

    // Options added in later versions are missing on older sites: return an empty value instead of a warning.
    return is_array( $ip_options ) && isset( $ip_options[ $option ] ) ? $ip_options[ $option ] : '';
}

/**
 * Image size for the single image page (Image Settings tab).
 *
 * @return string
 */
function ip_get_single_image_size() {
    $size = (string) get_imagepress_option( 'ip_image_size_single' );

    return $size !== '' ? $size : 'full';
}

/**
 * Opening wrapper for the single image page when a page width is set (Image Settings tab).
 *
 * @return string
 */
function ip_single_wrapper_open() {
    $width = (int) get_imagepress_option( 'ip_template_page_width' );

    return $width > 0 ? '<div class="ip-single" style="max-width:' . $width . 'px;margin-left:auto;margin-right:auto">' : '<div class="ip-single">';
}

function ip_update_option( $option_array ) {
    $imagepress_option = get_option( 'imagepress' );
    $updated_array     = array_merge( $imagepress_option, $option_array );

    update_option( 'imagepress', $updated_array );
}

function ip_get_profile_url( $author_id, $structure = true ) {
    $ip_profile_link = '<span class="name"><a href="' . get_author_posts_url( $author_id ) . '">' . get_the_author_meta( 'user_nicename', $author_id ) . '</a></span>';

    if ( $structure === false ) {
        $ip_profile_link = get_author_posts_url( $author_id );
    }

    return $ip_profile_link;
}

/**
 * Turn a hex colour into a 50% transparent rgba() value, for the card overlays.
 *
 * @param string $hex      Colour such as #ff8800 or ff8800.
 * @param string $fallback Colour used when $hex is not a valid 6-digit hex colour.
 * @return string
 */
function ip_hex_to_rgba_50( $hex, $fallback = '#cccccc' ) {
    $hex = ltrim( (string) $hex, '#' );

    if ( ! preg_match( '/^[0-9a-f]{6}$/i', $hex ) ) {
        $hex = ltrim( $fallback, '#' );
    }

    return sprintf( 'rgba(%d, %d, %d, 0.5)', hexdec( substr( $hex, 0, 2 ) ), hexdec( substr( $hex, 2, 2 ) ), hexdec( substr( $hex, 4, 2 ) ) );
}

/**
 * Render one image card in the grid. Same markup as ImagePress Pro, so the Pro card styles work.
 *
 * @param int $element_id Image post ID.
 * @return string
 */
function ip_render_grid_element( $element_id ) {
    $post_thumbnail_id = get_post_thumbnail_id( $element_id );

    // Get ImagePress grid options
    $ip_click_behaviour    = get_imagepress_option( 'ip_click_behaviour' );
    $get_imagepress_title  = get_imagepress_option( 'ip_title_optional' );
    $get_imagepress_author = get_imagepress_option( 'ip_author_optional' );
    $get_imagepress_meta   = get_imagepress_option( 'ip_meta_optional' );
    $get_imagepress_views  = get_imagepress_option( 'ip_views_optional' );
    $get_ip_comments       = get_imagepress_option( 'ip_comments' );
    $size                  = (string) get_imagepress_option( 'ip_image_size' ) !== '' ? (string) get_imagepress_option( 'ip_image_size' ) : 'imagepress_sq_std';

    $image_attributes = wp_get_attachment_image_src( $post_thumbnail_id, $size );
    if ( ! $image_attributes ) {
        $image_attributes = [ '', 0, 0 ];
    }

    if ( $ip_click_behaviour === 'media' ) {
        $full_image    = wp_get_attachment_image_src( $post_thumbnail_id, 'full' );
        $ip_image_link = $full_image ? $full_image[0] : get_permalink( $element_id );
    } else {
        $ip_image_link = get_permalink( $element_id );
    }

    // Make all "brick" elements optional and active by default
    $ip_title_optional = '';
    if ( (int) $get_imagepress_title === 1 ) {
        $ip_title_optional = '<span class="imagetitle">' . esc_html( get_the_title( $element_id ) ) . '</span>';
    }

    $ip_author_name   = '';
    $ip_author_avatar = '';
    if ( (int) $get_imagepress_author === 1 ) {
        $post_author_id   = (int) get_post_field( 'post_author', $element_id );
        $ip_author_name   = ip_get_profile_url( $post_author_id );
        $ip_author_avatar = get_avatar( $post_author_id, 40 );
    }

    $ip_term_list     = wp_strip_all_tags( (string) get_the_term_list( $element_id, 'imagepress_image_category', '', ', ', '' ) );
    $ip_meta_optional = '';
    if ( (int) $get_imagepress_meta === 1 ) {
        $ip_meta_optional = '<span class="imagecategory" data-tag="' . esc_attr( $ip_term_list ) . '">' . esc_html( $ip_term_list ) . '</span>';
    }

    $ip_views_optional = '';
    if ( (int) $get_imagepress_views === 1 ) {
        $ip_views_optional = '<span class="imageviews"><i class="ai-eye-open"></i> ' . intval( ip_get_post_views( $element_id ) ) . '</span> ';
    }

    $ip_comments = '';
    if ( (int) $get_ip_comments === 1 ) {
        $ip_comments = '<span class="imagecomments"><i class="ai-chat-dots"></i> ' . get_comments_number( $element_id ) . '</span> ';
    }

    // Colours: the accent colour from the Configurator, the dominant colour WordPress may store for the image.
    $ip_box_accent = sanitize_hex_color( (string) get_imagepress_option( 'ip_box_accent' ) );
    if ( ! $ip_box_accent ) {
        $ip_box_accent = '#ffffff';
    }

    $dominant_color_hex = '#' . ltrim( (string) get_post_meta( $post_thumbnail_id, 'dominant_color', true ), '#' );
    if ( ! sanitize_hex_color( $dominant_color_hex ) || strlen( $dominant_color_hex ) !== 7 ) {
        $dominant_color_hex = '#cccccc';
    }

    // A fixed image height only for the "Default (equal height rows)" grid; basic and masonry keep natural heights.
    $image_style = 'border-color:' . $ip_box_accent;
    if ( (string) get_imagepress_option( 'ip_grid_ui' ) === 'default' ) {
        $image_height = (int) get_imagepress_option( 'ip_box_height' ) > 0 ? (int) get_imagepress_option( 'ip_box_height' ) : 250;
        $image_style .= ';height:' . $image_height . 'px';
    }

    $out = '<div class="ip_box ip_box_' . (int) $element_id . '">
        <div class="ip-box--inner" style="--dominant-color-hex:' . $dominant_color_hex . ';--dominant-color-hex-50:' . ip_hex_to_rgba_50( $dominant_color_hex ) . ';--ip-box-accent-50:' . ip_hex_to_rgba_50( $ip_box_accent, '#ffffff' ) . '">
            <a href="' . esc_url( $ip_image_link ) . '" data-taxonomy="' . esc_attr( $ip_term_list ) . '" data-src="' . esc_url( $image_attributes[0] ) . '" title="' . esc_attr( get_the_title( $element_id ) ) . '" class="ip-anchor">
                <img class="ip-box-img" src="' . esc_url( $image_attributes[0] ) . '" width="' . (int) $image_attributes[1] . '" height="' . (int) $image_attributes[2] . '" alt="' . esc_attr( get_the_title( $element_id ) ) . '" loading="lazy" decoding="async" style="' . esc_attr( $image_style ) . '">
            </a>
            <div class="ip-box--icon">
                <a href="' . esc_url( $ip_image_link ) . '" style="background:' . $dominant_color_hex . '"><span><i class="ip-box--icon-arrow"></i></span></a>
            </div>
            <div class="ip-box-top">' .
                $ip_author_avatar .
                '<div style="width: ' . ( (int) $get_imagepress_author === 1 ? 'calc(100% - 40px)' : '100%' ) . ';">' .
                    $ip_title_optional .
                    $ip_author_name .
                    $ip_meta_optional .
                '</div>
            </div>
            <div class="ip-box-bottom">' . $ip_views_optional . $ip_comments . '</div>
        </div>
    </div>';

    return $out;
}