<?php
/**
 * Auto Featured Image Generator
 *
 * Generates a featured image from category banner + post title
 * when a post is saved without a manually set featured image.
 *
 * @package HumanitarianBlog
 * @since 1.0.9
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Category slug to banner filename mapping
 */
function humanitarian_get_banner_map() {
    return array(
        'technical-guides'       => 'Technical Guides.png',
        'conflict'               => 'Conflict1.png',
        'aid-and-policy'         => 'AidAndPolicy.png',
        'stories-from-the-field' => 'Stories From The Field.png',
    );
}

/**
 * Generate featured image on post save
 */
function humanitarian_auto_featured_image($post_id, $post, $update) {
    // Skip autosaves
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // Only for posts
    if ($post->post_type !== 'post') {
        return;
    }

    // Skip revisions
    if (wp_is_post_revision($post_id)) {
        return;
    }

    // Skip if post has no title yet
    if (empty($post->post_title)) {
        return;
    }

    // Skip if a featured image was manually set
    // Check if user uploaded/selected a featured image in this request
    if (isset($_POST['_thumbnail_id']) && intval($_POST['_thumbnail_id']) > 0) {
        return;
    }

    // Skip if post already has a featured image (previously set manually)
    if (has_post_thumbnail($post_id)) {
        // Check if it was auto-generated - only regenerate auto ones
        $thumb_id = get_post_thumbnail_id($post_id);
        $is_auto = get_post_meta($thumb_id, '_humanitarian_auto_generated', true);
        if (!$is_auto) {
            return;
        }
    }

    // Check GD support
    if (!extension_loaded('gd') || !function_exists('imagecreatefrompng')) {
        return;
    }

    // Get post categories
    $categories = get_the_category($post_id);
    if (empty($categories)) {
        return;
    }

    // Find matching banner
    $banner_map = humanitarian_get_banner_map();
    $banner_file = '';
    $matched_category = '';

    foreach ($categories as $cat) {
        if (isset($banner_map[$cat->slug])) {
            $banner_file = $banner_map[$cat->slug];
            $matched_category = $cat->slug;
            break;
        }
        // Check parent categories
        if ($cat->parent) {
            $parent = get_category($cat->parent);
            if ($parent && isset($banner_map[$parent->slug])) {
                $banner_file = $banner_map[$parent->slug];
                $matched_category = $parent->slug;
                break;
            }
        }
    }

    if (empty($banner_file)) {
        return;
    }

    $banner_path = get_template_directory() . '/assets/images/banners/' . $banner_file;

    if (!file_exists($banner_path)) {
        return;
    }

    // Generate the image
    $generated = humanitarian_generate_title_image($post_id, $post->post_title, $banner_path);

    if ($generated) {
        // Remove old auto-generated thumbnail if exists
        $old_thumb_id = get_post_thumbnail_id($post_id);
        if ($old_thumb_id) {
            $is_auto = get_post_meta($old_thumb_id, '_humanitarian_auto_generated', true);
            if ($is_auto) {
                wp_delete_attachment($old_thumb_id, true);
            }
        }

        // Set new featured image
        set_post_thumbnail($post_id, $generated);
    }
}
add_action('save_post', 'humanitarian_auto_featured_image', 20, 3);

/**
 * Generate image with title overlay on banner
 *
 * @param int    $post_id    Post ID
 * @param string $title      Post title
 * @param string $banner_path Full path to banner image
 * @return int|false Attachment ID or false
 */
function humanitarian_generate_title_image($post_id, $title, $banner_path) {
    // Load banner image
    $info = getimagesize($banner_path);
    if (!$info) {
        return false;
    }

    $mime = $info['mime'];
    $width = $info[0];
    $height = $info[1];

    switch ($mime) {
        case 'image/png':
            $image = imagecreatefrompng($banner_path);
            break;
        case 'image/jpeg':
            $image = imagecreatefromjpeg($banner_path);
            break;
        default:
            return false;
    }

    if (!$image) {
        return false;
    }

    // --- Draw overlay at the bottom ---
    $overlay_height = (int)($height * 0.30); // Bottom 30%
    $overlay_y = $height - $overlay_height;

    // Semi-transparent black overlay
    $overlay = imagecreatetruecolor($width, $overlay_height);
    $black = imagecolorallocatealpha($overlay, 0, 0, 0, 50); // ~60% opacity
    imagefill($overlay, 0, 0, $black);
    imagecopy($image, $overlay, 0, $overlay_y, 0, 0, $width, $overlay_height);
    imagedestroy($overlay);

    // --- Add title text ---
    $white = imagecolorallocate($image, 255, 255, 255);

    // Find font
    $font_path = get_template_directory() . '/assets/fonts/timesbd.ttf';
    if (!file_exists($font_path)) {
        $font_path = get_template_directory() . '/assets/fonts/times.ttf';
    }

    $has_ttf = file_exists($font_path) && function_exists('imagettftext');

    if ($has_ttf) {
        // Calculate font size based on image width
        $font_size = (int)($width * 0.032); // ~49px for 1536px wide
        $padding = (int)($width * 0.05);    // 5% padding from edges
        $max_text_width = $width - ($padding * 2);

        // Word-wrap the title
        $lines = humanitarian_wrap_text($title, $font_path, $font_size, $max_text_width);

        // Position: bottom area, left-aligned
        $line_height = $font_size * 1.4;
        $total_text_height = count($lines) * $line_height;
        $text_y = $overlay_y + ($overlay_height - $total_text_height) / 2 + $font_size;

        foreach ($lines as $line) {
            imagettftext($image, $font_size, 0, $padding, (int)$text_y, $white, $font_path, $line);
            $text_y += $line_height;
        }
    } else {
        // Fallback: GD built-in font
        $font = 5; // Largest built-in font
        $padding = 20;
        $text_y = $overlay_y + ($overlay_height / 2) - 8;
        imagestring($image, $font, $padding, (int)$text_y, $title, $white);
    }

    // --- Save to uploads ---
    $upload_dir = wp_upload_dir();
    $filename = 'auto-featured-' . $post_id . '-' . time() . '.jpg';
    $filepath = $upload_dir['path'] . '/' . $filename;

    // Save as JPEG (good quality, smaller file)
    imagejpeg($image, $filepath, 90);
    imagedestroy($image);

    if (!file_exists($filepath)) {
        return false;
    }

    // Create WordPress attachment
    $attachment = array(
        'guid'           => $upload_dir['url'] . '/' . $filename,
        'post_mime_type' => 'image/jpeg',
        'post_title'     => sanitize_file_name(pathinfo($filename, PATHINFO_FILENAME)),
        'post_content'   => '',
        'post_status'    => 'inherit',
    );

    $attach_id = wp_insert_attachment($attachment, $filepath, $post_id);

    if (is_wp_error($attach_id)) {
        return false;
    }

    // Generate metadata
    require_once ABSPATH . 'wp-admin/includes/image.php';
    $attach_data = wp_generate_attachment_metadata($attach_id, $filepath);
    wp_update_attachment_metadata($attach_id, $attach_data);

    // Mark as auto-generated so we know not to protect it from overwrite
    update_post_meta($attach_id, '_humanitarian_auto_generated', '1');

    return $attach_id;
}

/**
 * Word-wrap text to fit within a given pixel width using TTF font metrics
 *
 * @param string $text      The text to wrap
 * @param string $font_path Path to TTF font file
 * @param int    $font_size Font size in points
 * @param int    $max_width Maximum width in pixels
 * @return array Array of text lines
 */
function humanitarian_wrap_text($text, $font_path, $font_size, $max_width) {
    $words = explode(' ', $text);
    $lines = array();
    $current_line = '';

    foreach ($words as $word) {
        $test_line = $current_line ? $current_line . ' ' . $word : $word;
        $bbox = imagettfbbox($font_size, 0, $font_path, $test_line);
        $line_width = abs($bbox[2] - $bbox[0]);

        if ($line_width > $max_width && $current_line !== '') {
            $lines[] = $current_line;
            $current_line = $word;
        } else {
            $current_line = $test_line;
        }
    }

    if ($current_line !== '') {
        $lines[] = $current_line;
    }

    // Limit to max 3 lines, truncate if needed
    if (count($lines) > 3) {
        $lines = array_slice($lines, 0, 3);
        $lines[2] = rtrim($lines[2], '.') . '...';
    }

    return $lines;
}
