<?php
/**
 * Publications Custom Post Type
 *
 * Register Publications CPT with image and PDF support
 *
 * @package HumanitarianBlog
 * @since 1.0.0
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Publications Post Type
 */
function humanitarian_register_publications_cpt() {
    $labels = array(
        'name'                  => _x('Publications', 'Post Type General Name', 'humanitarian'),
        'singular_name'         => _x('Publication', 'Post Type Singular Name', 'humanitarian'),
        'menu_name'             => __('Publications', 'humanitarian'),
        'name_admin_bar'        => __('Publication', 'humanitarian'),
        'archives'              => __('Publication Archives', 'humanitarian'),
        'attributes'            => __('Publication Attributes', 'humanitarian'),
        'parent_item_colon'     => __('Parent Publication:', 'humanitarian'),
        'all_items'             => __('All Publications', 'humanitarian'),
        'add_new_item'          => __('Add New Publication', 'humanitarian'),
        'add_new'               => __('Add New', 'humanitarian'),
        'new_item'              => __('New Publication', 'humanitarian'),
        'edit_item'             => __('Edit Publication', 'humanitarian'),
        'update_item'           => __('Update Publication', 'humanitarian'),
        'view_item'             => __('View Publication', 'humanitarian'),
        'view_items'            => __('View Publications', 'humanitarian'),
        'search_items'          => __('Search Publications', 'humanitarian'),
        'not_found'             => __('Not found', 'humanitarian'),
        'not_found_in_trash'    => __('Not found in Trash', 'humanitarian'),
        'featured_image'        => __('Publication Image', 'humanitarian'),
        'set_featured_image'    => __('Set publication image', 'humanitarian'),
        'remove_featured_image' => __('Remove publication image', 'humanitarian'),
        'use_featured_image'    => __('Use as publication image', 'humanitarian'),
        'insert_into_item'      => __('Insert into publication', 'humanitarian'),
        'uploaded_to_this_item' => __('Uploaded to this publication', 'humanitarian'),
        'items_list'            => __('Publications list', 'humanitarian'),
        'items_list_navigation' => __('Publications list navigation', 'humanitarian'),
        'filter_items_list'     => __('Filter publications list', 'humanitarian'),
    );

    $args = array(
        'label'                 => __('Publication', 'humanitarian'),
        'description'           => __('Downloadable publications and documents', 'humanitarian'),
        'labels'                => $labels,
        'supports'              => array('title', 'editor', 'thumbnail'),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 5,
        'menu_icon'             => 'dashicons-media-document',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => true,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'post',
        'show_in_rest'          => true,
    );

    register_post_type('publication', $args);
}
add_action('init', 'humanitarian_register_publications_cpt', 0);

/**
 * Add custom meta box for PDF file
 */
function humanitarian_publication_meta_boxes() {
    add_meta_box(
        'publication_pdf_meta',
        __('PDF Document', 'humanitarian'),
        'humanitarian_publication_pdf_callback',
        'publication',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'humanitarian_publication_meta_boxes');

/**
 * PDF meta box callback
 */
function humanitarian_publication_pdf_callback($post) {
    wp_nonce_field('humanitarian_publication_pdf', 'publication_pdf_nonce');

    $pdf_url = get_post_meta($post->ID, '_publication_pdf_url', true);
    $pdf_id = get_post_meta($post->ID, '_publication_pdf_id', true);
    ?>
    <div class="publication-pdf-upload">
        <p>
            <label for="publication_pdf_url"><strong><?php _e('PDF File URL:', 'humanitarian'); ?></strong></label>
            <br>
            <input type="text" id="publication_pdf_url" name="publication_pdf_url" value="<?php echo esc_url($pdf_url); ?>" class="widefat" readonly>
            <input type="hidden" id="publication_pdf_id" name="publication_pdf_id" value="<?php echo esc_attr($pdf_id); ?>">
        </p>
        <p>
            <button type="button" class="button button-secondary" id="upload_pdf_btn">
                <?php _e('Upload PDF', 'humanitarian'); ?>
            </button>
            <button type="button" class="button" id="remove_pdf_btn" style="<?php echo empty($pdf_url) ? 'display:none;' : ''; ?>">
                <?php _e('Remove PDF', 'humanitarian'); ?>
            </button>
        </p>
        <?php if (!empty($pdf_url)) : ?>
        <p>
            <a href="<?php echo esc_url($pdf_url); ?>" target="_blank" class="button">
                <?php _e('View PDF', 'humanitarian'); ?>
            </a>
        </p>
        <?php endif; ?>
    </div>

    <script>
    jQuery(document).ready(function($) {
        var mediaUploader;

        $('#upload_pdf_btn').click(function(e) {
            e.preventDefault();

            if (mediaUploader) {
                mediaUploader.open();
                return;
            }

            mediaUploader = wp.media({
                title: '<?php _e('Select PDF Document', 'humanitarian'); ?>',
                button: {
                    text: '<?php _e('Use this PDF', 'humanitarian'); ?>'
                },
                library: {
                    type: 'application/pdf'
                },
                multiple: false
            });

            mediaUploader.on('select', function() {
                var attachment = mediaUploader.state().get('selection').first().toJSON();
                $('#publication_pdf_url').val(attachment.url);
                $('#publication_pdf_id').val(attachment.id);
                $('#remove_pdf_btn').show();
            });

            mediaUploader.open();
        });

        $('#remove_pdf_btn').click(function(e) {
            e.preventDefault();
            $('#publication_pdf_url').val('');
            $('#publication_pdf_id').val('');
            $(this).hide();
        });
    });
    </script>
    <?php
}

/**
 * Save PDF meta
 */
function humanitarian_save_publication_pdf($post_id) {
    if (!isset($_POST['publication_pdf_nonce']) || !wp_verify_nonce($_POST['publication_pdf_nonce'], 'humanitarian_publication_pdf')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['publication_pdf_url'])) {
        update_post_meta($post_id, '_publication_pdf_url', esc_url_raw($_POST['publication_pdf_url']));
    }

    if (isset($_POST['publication_pdf_id'])) {
        update_post_meta($post_id, '_publication_pdf_id', absint($_POST['publication_pdf_id']));
    }
}
add_action('save_post_publication', 'humanitarian_save_publication_pdf');

/**
 * Get publications for display
 */
function humanitarian_get_publications($limit = -1) {
    return new WP_Query(array(
        'post_type'      => 'publication',
        'posts_per_page' => $limit,
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => 'DESC',
    ));
}
