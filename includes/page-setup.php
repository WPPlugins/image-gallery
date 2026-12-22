<?php
/**
 * Setup tab: installation checks and the two essential options (registration and moderation).
 *
 * Included from imagepress_admin_page(), where $ip_slug is set.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( isset( $_POST['imagepress_setup_save'] ) && current_user_can( 'manage_options' ) && check_admin_referer( 'imagepress_setup_save_action', 'imagepress_setup_nonce' ) ) {
    ip_update_option(
        [
            'ip_registration' => isset( $_POST['ip_registration'] ) ? intval( $_POST['ip_registration'] ) : 0,
            'ip_moderate'     => isset( $_POST['ip_moderate'] ) ? intval( $_POST['ip_moderate'] ) : 0,
        ]
    );

    echo '<div class="updated notice is-dismissible"><p>' . esc_html__( 'Settings updated successfully!', 'image-gallery' ) . '</p></div>';
}

$ip_single_template = 'single-' . $ip_slug . '.php';
?>

<h2><?php esc_html_e( 'ImagePress Setup', 'image-gallery' ); ?></h2>

<p><?php esc_html_e( 'Use this screen for the essential ImagePress options. More options are available in the other sections.', 'image-gallery' ); ?></p>
<p><?php echo wp_kses_post( __( 'If your single image template is not visible or you changed the slug recently, visit your <b>Permalinks</b> section and resave the changes.', 'image-gallery' ) ); ?></p>

<form method="post" action="">
    <?php wp_nonce_field( 'imagepress_setup_save_action', 'imagepress_setup_nonce' ); ?>

    <table class="form-table">
        <tbody>
            <tr>
                <th scope="row"></th>
                <td><h3><?php esc_html_e( 'Current Status', 'image-gallery' ); ?></h3></td>
            </tr>
            <tr>
                <th scope="row"></th>
                <td>
                    <ul>
                        <?php
                        // Image slug, set on the Configurator tab.
                        if ( (string) $ip_slug === '' ) {
                            echo '<li><span class="dashicons dashicons-no"></span> ' . wp_kses_post( __( 'Your image slug is not set. Go to <b>Configurator</b> section and set it.', 'image-gallery' ) ) . '</li>';
                        } else {
                            /* translators: %s: image slug */
                            echo '<li><span class="dashicons dashicons-yes"></span> ' . wp_kses_post( sprintf( __( 'Your image slug is <code>%s</code>. If you changed it recently, visit your <b>Permalinks</b> section and resave the changes.', 'image-gallery' ), esc_html( $ip_slug ) ) ) . '</li>';
                        }

                        // A single-{slug}.php template in the theme.
                        if ( '' !== locate_template( $ip_single_template ) ) {
                            echo '<li><span class="dashicons dashicons-yes"></span> ' . esc_html__( 'You have a custom image template available.', 'image-gallery' ) . '</li>';
                        }

                        // Only authors (and above) can edit their own uploads from the front end.
                        if ( (string) get_option( 'default_role' ) === 'author' ) {
                            echo '<li><span class="dashicons dashicons-yes"></span> ' . wp_kses_post( __( 'New user default role is <code>author</code>. Subscribers and contributors are not able to edit their uploaded images.', 'image-gallery' ) ) . '</li>';
                        } else {
                            echo '<li><span class="dashicons dashicons-no"></span> ' . wp_kses_post( __( 'New user default role should be <code>author</code> in order to allow for front-end image editing. Subscribers and contributors are not able to edit their uploaded images.', 'image-gallery' ) ) . '</li>';
                        }
                        ?>
                    </ul>
                </td>
            </tr>
            <tr>
                <th scope="row"></th>
                <td><h3><?php esc_html_e( 'Step 1', 'image-gallery' ); ?></h3></td>
            </tr>
            <tr>
                <th scope="row"><label for="ip_registration"><?php esc_html_e( 'User Registration', 'image-gallery' ); ?></label></th>
                <td>
                    <select name="ip_registration" id="ip_registration">
                        <option value="0" <?php selected( 0, (int) get_imagepress_option( 'ip_registration' ) ); ?>><?php esc_html_e( 'Require user registration (recommended)', 'image-gallery' ); ?></option>
                        <option value="1" <?php selected( 1, (int) get_imagepress_option( 'ip_registration' ) ); ?>><?php esc_html_e( 'Do not require user registration', 'image-gallery' ); ?></option>
                    </select>
                    <br><small><?php esc_html_e( 'Require users to be registered and logged in to upload images (recommended).', 'image-gallery' ); ?></small>
                </td>
            </tr>
            <tr>
                <th scope="row"></th>
                <td><h3><?php esc_html_e( 'Step 2', 'image-gallery' ); ?></h3></td>
            </tr>
            <tr>
                <th scope="row"><label for="ip_moderate"><?php esc_html_e( 'Image Moderation', 'image-gallery' ); ?></label></th>
                <td>
                    <select name="ip_moderate" id="ip_moderate">
                        <option value="0" <?php selected( 0, (int) get_imagepress_option( 'ip_moderate' ) ); ?>><?php esc_html_e( 'Moderate all images (recommended)', 'image-gallery' ); ?></option>
                        <option value="1" <?php selected( 1, (int) get_imagepress_option( 'ip_moderate' ) ); ?>><?php esc_html_e( 'Do not moderate images', 'image-gallery' ); ?></option>
                    </select>
                    <br><small><?php esc_html_e( 'Moderate all submitted images (recommended).', 'image-gallery' ); ?></small>
                </td>
            </tr>
        </tbody>
    </table>

    <hr>
    <p><input type="submit" name="imagepress_setup_save" value="<?php esc_attr_e( 'Apply Changes', 'image-gallery' ); ?>" class="button button-primary"></p>
</form>
