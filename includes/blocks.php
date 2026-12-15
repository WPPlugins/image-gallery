<?php
/**
 * PHP-only blocks (WordPress 7.0+ `autoRegister`): Image gallery and Upload form.
 *
 * The editor builds the sidebar controls from the attributes and previews the
 * blocks through the same shortcode functions the front end uses. Older
 * WordPress versions register the blocks without an editor UI, so nothing breaks.
 * The block names match ImagePress PRO, so a site can switch plugins and keep its blocks.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'init', 'imagepress_register_blocks', 20 );

function imagepress_register_blocks() {
    if ( ! function_exists( 'register_block_type' ) ) {
        return;
    }

    $all_categories = __( 'All categories', 'image-gallery' );
    $terms          = get_terms(
        [
            'taxonomy'   => 'imagepress_image_category',
            'hide_empty' => false,
            'fields'     => 'names',
        ]
    );
    $categories     = array_merge( [ $all_categories ], is_array( $terms ) ? $terms : [] );

    // Block attribute labels come from the `label` key; the enum values are the select labels.
    $category_attribute = [
        'type'    => 'string',
        'enum'    => $categories,
        'default' => $all_categories,
        'label'   => __( 'Category', 'image-gallery' ),
    ];

    register_block_type(
        'imagepress/gallery',
        [
            'title'           => __( 'ImagePress Gallery', 'image-gallery' ),
            'description'     => __( 'Show member photos in a responsive grid.', 'image-gallery' ),
            'category'        => 'media',
            'icon'            => 'format-gallery',
            'keywords'        => [ 'gallery', 'images', 'photos', 'imagepress', 'portfolio' ],
            'attributes'      => [
                'category' => $category_attribute,
                'count'    => [
                    'type'    => 'integer',
                    'default' => 0,
                    'label'   => __( 'Number of images (0 = all, with pagination)', 'image-gallery' ),
                ],
                'columns'  => [
                    'type'    => 'integer',
                    'default' => 0,
                    'label'   => __( 'Columns (0 = settings default)', 'image-gallery' ),
                ],
                'user'     => [
                    'type'    => 'integer',
                    'default' => 0,
                    'label'   => __( 'Only images by user ID (0 = everyone)', 'image-gallery' ),
                ],
                'filters'  => [
                    'type'    => 'boolean',
                    'default' => false,
                    'label'   => __( 'Show sort and filter controls', 'image-gallery' ),
                ],
            ],
            'supports'        => [
                'autoRegister' => true,
                'align'        => [ 'wide', 'full' ],
                'spacing'      => [
                    'margin'  => true,
                    'padding' => true,
                ],
            ],
            'render_callback' => function ( $attributes ) use ( $all_categories ) {
                $atts = [
                    'category' => imagepress_block_category_slug( (string) ( $attributes['category'] ?? '' ), $all_categories ),
                    'filters'  => ! empty( $attributes['filters'] ) ? 'yes' : 'no',
                ];

                foreach ( [ 'count', 'columns', 'user' ] as $key ) {
                    if ( (int) ( $attributes[ $key ] ?? 0 ) > 0 ) {
                        $atts[ $key ] = (int) $attributes[ $key ];
                    }
                }

                return '<div ' . get_block_wrapper_attributes() . '>' . imagepress_loop( $atts ) . '</div>';
            },
        ]
    );

    register_block_type(
        'imagepress/upload-form',
        [
            'title'           => __( 'ImagePress Upload Form', 'image-gallery' ),
            'description'     => __( 'Let visitors and members upload photos from the front end.', 'image-gallery' ),
            'category'        => 'media',
            'icon'            => 'upload',
            'keywords'        => [ 'upload', 'submit', 'photos', 'form', 'imagepress', 'contest' ],
            'attributes'      => [
                'category' => array_merge( $category_attribute, [ 'label' => __( 'Fixed category (hidden from the form)', 'image-gallery' ) ] ),
            ],
            'supports'        => [
                'autoRegister' => true,
                'spacing'      => [
                    'margin'  => true,
                    'padding' => true,
                ],
            ],
            'render_callback' => function ( $attributes ) use ( $all_categories ) {
                $atts = [
                    'category' => imagepress_block_category_slug( (string) ( $attributes['category'] ?? '' ), $all_categories ),
                ];

                return '<div ' . get_block_wrapper_attributes() . '>' . imagepress_add( $atts ) . '</div>';
            },
        ]
    );
}

/**
 * The category select shows term names; the shortcodes expect a slug.
 */
function imagepress_block_category_slug( $name, $all_categories ) {
    if ( $name === '' || $name === $all_categories ) {
        return '';
    }

    $term = get_term_by( 'name', $name, 'imagepress_image_category' );

    return $term ? $term->slug : '';
}

/**
 * Gallery and form styles inside the editor canvas (block styles are not loaded there otherwise).
 */
add_action( 'enqueue_block_assets', 'imagepress_block_editor_styles' );

function imagepress_block_editor_styles() {
    if ( ! is_admin() ) {
        return;
    }

    wp_enqueue_style( 'ip-bootstrap', IP_PLUGIN_URL . '/css/ip-bootstrap.css', [], IP_PLUGIN_VERSION );
    wp_enqueue_style( 'akaricons', IP_PLUGIN_URL . '/css/akar-icons/css/akar-icons.css', [], '1.1.0' );
}
