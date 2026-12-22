<?php
/**
 * Image Settings tab: options for the single image page (page width and image size).
 *
 * Included from imagepress_admin_page().
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( isset( $_POST['imagepress_image_settings_save'] ) && current_user_can( 'manage_options' ) && check_admin_referer( 'imagepress_image_settings_action', 'imagepress_image_settings_nonce' ) ) {
    $ip_single_size = isset( $_POST['ip_image_size_single'] ) ? sanitize_key( wp_unslash( $_POST['ip_image_size_single'] ) ) : 'full';

    ip_update_option(
        [
            'ip_template_page_width' => isset( $_POST['ip_template_page_width'] ) ? absint( $_POST['ip_template_page_width'] ) : 0,
            'ip_image_size_single'   => in_array( $ip_single_size, [ 'thumbnail', 'medium', 'large', 'full', 'imagepress_sq_std', 'imagepress_sq_lrg', 'imagepress_pt_std', 'imagepress_ls_std' ], true ) ? $ip_single_size : 'full',
        ]
    );

    echo '<div class="updated notice is-dismissible"><p>' . esc_html__( 'Settings updated successfully!', 'image-gallery' ) . '</p></div>';
}

$ip_single_size  = (string) get_imagepress_option( 'ip_image_size_single' ) !== '' ? (string) get_imagepress_option( 'ip_image_size_single' ) : 'full';
$ip_single_sizes = [
    'thumbnail'         => __( 'Thumbnail', 'image-gallery' ),
    'medium'            => __( 'Medium', 'image-gallery' ),
    'large'             => __( 'Large', 'image-gallery' ),
    'full'              => __( 'Full (original)', 'image-gallery' ),
    'imagepress_sq_std' => __( 'Standard (Square)', 'image-gallery' ),
    'imagepress_sq_lrg' => __( 'Large (Square)', 'image-gallery' ),
    'imagepress_pt_std' => __( 'Standard (Portrait)', 'image-gallery' ),
    'imagepress_ls_std' => __( 'Standard (Landscape)', 'image-gallery' ),
];
?>

<h2><?php esc_html_e( 'Image Settings', 'image-gallery' ); ?></h2>
<p><?php esc_html_e( 'These settings apply to the single image page.', 'image-gallery' ); ?></p>

<form method="post" action="">
    <?php wp_nonce_field( 'imagepress_image_settings_action', 'imagepress_image_settings_nonce' ); ?>

    <table class="form-table">
        <tbody>
            <tr>
                <th scope="row"><label for="ip_template_page_width"><?php esc_html_e( 'Template Page Width', 'image-gallery' ); ?></label></th>
                <td>
                    <input type="number" name="ip_template_page_width" id="ip_template_page_width" value="<?php echo (int) get_imagepress_option( 'ip_template_page_width' ); ?>" min="0" step="1" class="small-text"> px
                    <br><small><?php esc_html_e( 'Maximum width of the image page content. Use 0 to keep the width of your theme.', 'image-gallery' ); ?></small>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="ip_image_size_single"><?php esc_html_e( 'Image Size', 'image-gallery' ); ?></label></th>
                <td>
                    <select name="ip_image_size_single" id="ip_image_size_single">
                        <?php foreach ( $ip_single_sizes as $ip_size_key => $ip_size_label ) : ?>
                            <option value="<?php echo esc_attr( $ip_size_key ); ?>" <?php selected( $ip_size_key, $ip_single_size ); ?>><?php echo esc_html( $ip_size_label ); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <br><small><?php esc_html_e( 'Image size for the single image page. Clicking the image always opens the original.', 'image-gallery' ); ?></small>
                </td>
            </tr>
        </tbody>
    </table>

    <hr>
    <p><input type="submit" name="imagepress_image_settings_save" value="<?php esc_attr_e( 'Save Changes', 'image-gallery' ); ?>" class="button button-primary"></p>
</form>
