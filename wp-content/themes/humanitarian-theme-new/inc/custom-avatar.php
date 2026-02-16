<?php
/**
 * Custom Avatar System
 *
 * Allows users to upload their own profile photos from the dashboard
 * instead of using Gravatar.
 *
 * @package HumanitarianBlog
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add custom avatar field to user profile
 */
function humanitarian_add_avatar_field($user) {
    // Only show for users who can upload files
    if (!current_user_can('upload_files')) {
        return;
    }

    $custom_avatar = get_user_meta($user->ID, 'humanitarian_custom_avatar', true);
    ?>
    <h3><?php esc_html_e('Profile Photo', 'humanitarian'); ?></h3>
    <table class="form-table">
        <tr>
            <th><label for="humanitarian_custom_avatar"><?php esc_html_e('Custom Avatar', 'humanitarian'); ?></label></th>
            <td>
                <div id="humanitarian-avatar-preview" style="margin-bottom: 10px;">
                    <?php if ($custom_avatar) : ?>
                        <img src="<?php echo esc_url($custom_avatar); ?>" style="max-width: 150px; height: auto; border-radius: 50%;">
                    <?php else : ?>
                        <?php echo get_avatar($user->ID, 150); ?>
                    <?php endif; ?>
                </div>

                <input type="hidden" name="humanitarian_custom_avatar" id="humanitarian_custom_avatar" value="<?php echo esc_attr($custom_avatar); ?>">

                <button type="button" class="button" id="humanitarian-upload-avatar-btn">
                    <?php esc_html_e('Upload Photo', 'humanitarian'); ?>
                </button>

                <?php if ($custom_avatar) : ?>
                <button type="button" class="button" id="humanitarian-remove-avatar-btn" style="margin-left: 10px;">
                    <?php esc_html_e('Remove Photo', 'humanitarian'); ?>
                </button>
                <?php endif; ?>

                <p class="description">
                    <?php esc_html_e('Upload a custom profile photo. Recommended size: 200x200 pixels. This will override your Gravatar.', 'humanitarian'); ?>
                </p>
            </td>
        </tr>
    </table>

    <script>
    jQuery(document).ready(function($) {
        var mediaUploader;

        $('#humanitarian-upload-avatar-btn').click(function(e) {
            e.preventDefault();

            if (mediaUploader) {
                mediaUploader.open();
                return;
            }

            mediaUploader = wp.media({
                title: '<?php echo esc_js(__('Choose Profile Photo', 'humanitarian')); ?>',
                button: {
                    text: '<?php echo esc_js(__('Use This Photo', 'humanitarian')); ?>'
                },
                multiple: false,
                library: {
                    type: 'image'
                }
            });

            mediaUploader.on('select', function() {
                var attachment = mediaUploader.state().get('selection').first().toJSON();
                $('#humanitarian_custom_avatar').val(attachment.url);
                $('#humanitarian-avatar-preview').html('<img src="' + attachment.url + '" style="max-width: 150px; height: auto; border-radius: 50%;">');

                // Show remove button if not visible
                if ($('#humanitarian-remove-avatar-btn').length === 0) {
                    $('#humanitarian-upload-avatar-btn').after('<button type="button" class="button" id="humanitarian-remove-avatar-btn" style="margin-left: 10px;"><?php echo esc_js(__('Remove Photo', 'humanitarian')); ?></button>');
                }
            });

            mediaUploader.open();
        });

        $(document).on('click', '#humanitarian-remove-avatar-btn', function(e) {
            e.preventDefault();
            $('#humanitarian_custom_avatar').val('');
            $('#humanitarian-avatar-preview').html('<?php echo addslashes(get_avatar(get_current_user_id(), 150)); ?>');
            $(this).remove();
        });
    });
    </script>
    <?php
}
add_action('show_user_profile', 'humanitarian_add_avatar_field');
add_action('edit_user_profile', 'humanitarian_add_avatar_field');

/**
 * Save custom avatar field
 */
function humanitarian_save_avatar_field($user_id) {
    if (!current_user_can('edit_user', $user_id)) {
        return false;
    }

    if (isset($_POST['humanitarian_custom_avatar'])) {
        update_user_meta($user_id, 'humanitarian_custom_avatar', sanitize_url($_POST['humanitarian_custom_avatar']));
    }
}
add_action('personal_options_update', 'humanitarian_save_avatar_field');
add_action('edit_user_profile_update', 'humanitarian_save_avatar_field');

/**
 * Filter get_avatar to use custom avatar if available
 */
function humanitarian_custom_avatar_filter($avatar, $id_or_email, $size, $default, $alt, $args) {
    $user_id = null;

    // Get user ID from various input types
    if (is_numeric($id_or_email)) {
        $user_id = (int) $id_or_email;
    } elseif (is_object($id_or_email)) {
        if (!empty($id_or_email->user_id)) {
            $user_id = (int) $id_or_email->user_id;
        } elseif (!empty($id_or_email->ID)) {
            $user_id = (int) $id_or_email->ID;
        }
    } elseif (is_string($id_or_email) && is_email($id_or_email)) {
        $user = get_user_by('email', $id_or_email);
        if ($user) {
            $user_id = $user->ID;
        }
    }

    if (!$user_id) {
        return $avatar;
    }

    // Check for custom avatar
    $custom_avatar = get_user_meta($user_id, 'humanitarian_custom_avatar', true);

    if ($custom_avatar) {
        $class = isset($args['class']) ? $args['class'] : 'avatar';
        if (is_array($class)) {
            $class = implode(' ', $class);
        }

        $avatar = sprintf(
            '<img alt="%s" src="%s" class="%s avatar-%d photo" height="%d" width="%d" loading="lazy" decoding="async">',
            esc_attr($alt),
            esc_url($custom_avatar),
            esc_attr($class),
            (int) $size,
            (int) $size,
            (int) $size
        );
    }

    return $avatar;
}
add_filter('get_avatar', 'humanitarian_custom_avatar_filter', 10, 6);

/**
 * Get custom avatar URL directly
 */
function humanitarian_get_custom_avatar_url($user_id, $size = 96) {
    $custom_avatar = get_user_meta($user_id, 'humanitarian_custom_avatar', true);

    if ($custom_avatar) {
        return $custom_avatar;
    }

    // Fallback to Gravatar URL
    return get_avatar_url($user_id, array('size' => $size));
}

/**
 * Enqueue media uploader scripts on profile pages
 */
function humanitarian_enqueue_avatar_scripts($hook) {
    if ($hook === 'profile.php' || $hook === 'user-edit.php') {
        wp_enqueue_media();
    }
}
add_action('admin_enqueue_scripts', 'humanitarian_enqueue_avatar_scripts');

/**
 * Add avatar upload to frontend profile if needed
 */
function humanitarian_frontend_avatar_upload_shortcode($atts) {
    if (!is_user_logged_in()) {
        return '<p>' . esc_html__('Please log in to update your profile photo.', 'humanitarian') . '</p>';
    }

    $user_id = get_current_user_id();
    $custom_avatar = get_user_meta($user_id, 'humanitarian_custom_avatar', true);

    ob_start();
    ?>
    <div class="humanitarian-avatar-upload">
        <div class="avatar-preview">
            <?php if ($custom_avatar) : ?>
                <img src="<?php echo esc_url($custom_avatar); ?>" alt="<?php esc_attr_e('Profile Photo', 'humanitarian'); ?>">
            <?php else : ?>
                <?php echo get_avatar($user_id, 150); ?>
            <?php endif; ?>
        </div>

        <form method="post" enctype="multipart/form-data" class="avatar-form">
            <?php wp_nonce_field('humanitarian_avatar_upload', 'avatar_nonce'); ?>
            <input type="file" name="humanitarian_avatar_file" id="humanitarian_avatar_file" accept="image/*">
            <button type="submit" name="humanitarian_upload_avatar" class="btn btn-primary">
                <?php esc_html_e('Upload Photo', 'humanitarian'); ?>
            </button>
        </form>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('humanitarian_avatar_upload', 'humanitarian_frontend_avatar_upload_shortcode');

/**
 * Handle frontend avatar upload
 */
function humanitarian_handle_frontend_avatar_upload() {
    if (!isset($_POST['humanitarian_upload_avatar'])) {
        return;
    }

    if (!is_user_logged_in()) {
        return;
    }

    if (!wp_verify_nonce($_POST['avatar_nonce'], 'humanitarian_avatar_upload')) {
        return;
    }

    if (empty($_FILES['humanitarian_avatar_file']['tmp_name'])) {
        return;
    }

    require_once(ABSPATH . 'wp-admin/includes/image.php');
    require_once(ABSPATH . 'wp-admin/includes/file.php');
    require_once(ABSPATH . 'wp-admin/includes/media.php');

    $attachment_id = media_handle_upload('humanitarian_avatar_file', 0);

    if (is_wp_error($attachment_id)) {
        return;
    }

    $attachment_url = wp_get_attachment_url($attachment_id);
    update_user_meta(get_current_user_id(), 'humanitarian_custom_avatar', $attachment_url);
}
add_action('init', 'humanitarian_handle_frontend_avatar_upload');
