<?php
/**
 * AWS Translate Integration
 *
 * Provides machine translation using Amazon Translate.
 * Replaces the disabled DeepL integration.
 *
 * @package HumanitarianBlog
 * @since 1.1.0
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * AWS Translate Configuration
 * Uses the same AWS credentials as Polly (from aws-polly.php).
 * Credentials are resolved in aws-polly.php from wp-config.php.
 * Auto-enables when AWS credentials are available.
 */
if (!defined('HUMANITARIAN_AWS_TRANSLATE_ENABLED')) {
    define('HUMANITARIAN_AWS_TRANSLATE_ENABLED', defined('HUMANITARIAN_AWS_KEY') && !empty(HUMANITARIAN_AWS_KEY) && defined('HUMANITARIAN_AWS_SECRET') && !empty(HUMANITARIAN_AWS_SECRET));
}

/**
 * Supported language pairs
 */
function humanitarian_translate_languages() {
    return array(
        'en' => array('code' => 'en', 'name' => 'English',  'dir' => 'ltr'),
        'ar' => array('code' => 'ar', 'name' => 'Arabic',   'dir' => 'rtl'),
        'fr' => array('code' => 'fr', 'name' => 'French',   'dir' => 'ltr'),
    );
}

/**
 * Register Translate AJAX endpoints
 */
function humanitarian_translate_init() {
    add_action('wp_ajax_translate_post', 'humanitarian_translate_post');
    add_action('wp_ajax_translate_status', 'humanitarian_translate_status');
}
add_action('init', 'humanitarian_translate_init');

/**
 * Check if AWS Translate is available (AJAX endpoint)
 */
function humanitarian_translate_status() {
    check_ajax_referer('humanitarian_nonce', 'nonce');

    if (!current_user_can('edit_posts')) {
        wp_send_json_error('Insufficient permissions.');
    }

    wp_send_json_success(array(
        'enabled'   => HUMANITARIAN_AWS_TRANSLATE_ENABLED && defined('HUMANITARIAN_AWS_KEY') && !empty(HUMANITARIAN_AWS_KEY),
        'languages' => humanitarian_translate_languages(),
    ));
}

/**
 * Translate a post using AWS Translate (AJAX endpoint)
 * Creates a new post with the translated content in the target language.
 */
function humanitarian_translate_post() {
    check_ajax_referer('humanitarian_nonce', 'nonce');

    if (!current_user_can('edit_posts')) {
        wp_send_json_error('Insufficient permissions.');
    }

    $post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;
    $target_lang = isset($_POST['target_lang']) ? sanitize_text_field($_POST['target_lang']) : '';
    $source_lang = isset($_POST['source_lang']) ? sanitize_text_field($_POST['source_lang']) : 'en';

    if (!$post_id || !$target_lang) {
        wp_send_json_error('Missing post ID or target language.');
    }

    $supported = humanitarian_translate_languages();
    if (!isset($supported[$target_lang]) || !isset($supported[$source_lang])) {
        wp_send_json_error('Unsupported language.');
    }

    if ($source_lang === $target_lang) {
        wp_send_json_error('Source and target languages are the same.');
    }

    if (!HUMANITARIAN_AWS_TRANSLATE_ENABLED || !defined('HUMANITARIAN_AWS_KEY') || empty(HUMANITARIAN_AWS_KEY)) {
        wp_send_json_error('AWS Translate is not configured. Please add API keys in aws-polly.php.');
    }

    $post = get_post($post_id);
    if (!$post) {
        wp_send_json_error('Post not found.');
    }

    // Rate limiting: 10 translations per hour per user
    $user_id = get_current_user_id();
    $rate_key = 'translate_rate_' . $user_id;
    $count = get_transient($rate_key);
    if ($count && $count > 10) {
        wp_send_json_error('Translation rate limit reached. Please try again later.');
    }
    set_transient($rate_key, $count ? $count + 1 : 1, HOUR_IN_SECONDS);

    // Translate title
    $translated_title = humanitarian_call_translate_api($post->post_title, $source_lang, $target_lang);
    if (is_wp_error($translated_title)) {
        wp_send_json_error('Title translation failed: ' . $translated_title->get_error_message());
    }

    // Translate content - split into blocks to preserve Gutenberg structure
    $translated_content = humanitarian_translate_content_blocks($post->post_content, $source_lang, $target_lang);
    if (is_wp_error($translated_content)) {
        wp_send_json_error('Content translation failed: ' . $translated_content->get_error_message());
    }

    // Translate excerpt if it exists
    $translated_excerpt = '';
    if (!empty($post->post_excerpt)) {
        $translated_excerpt = humanitarian_call_translate_api($post->post_excerpt, $source_lang, $target_lang);
        if (is_wp_error($translated_excerpt)) {
            $translated_excerpt = '';
        }
    }

    // Check if a translation already exists
    $existing_translation = humanitarian_find_existing_translation($post_id, $target_lang);

    if ($existing_translation) {
        // Update existing translation
        wp_update_post(array(
            'ID'           => $existing_translation->ID,
            'post_title'   => $translated_title,
            'post_content' => $translated_content,
            'post_excerpt' => $translated_excerpt,
        ));
        $new_post_id = $existing_translation->ID;
    } else {
        // Create new translated post
        $new_post_id = wp_insert_post(array(
            'post_title'   => $translated_title,
            'post_content' => $translated_content,
            'post_excerpt' => $translated_excerpt,
            'post_status'  => 'draft', // Always draft - needs review
            'post_type'    => $post->post_type,
            'post_author'  => $post->post_author,
        ));

        if (is_wp_error($new_post_id)) {
            wp_send_json_error('Failed to create translated post.');
        }

        // Copy categories and tags
        $taxonomies = get_object_taxonomies($post->post_type);
        foreach ($taxonomies as $taxonomy) {
            $terms = wp_get_object_terms($post_id, $taxonomy, array('fields' => 'ids'));
            wp_set_object_terms($new_post_id, $terms, $taxonomy);
        }

        // Copy featured image
        $thumbnail_id = get_post_thumbnail_id($post_id);
        if ($thumbnail_id) {
            set_post_thumbnail($new_post_id, $thumbnail_id);
        }

        // Store translation relationship
        update_post_meta($new_post_id, '_translation_source', $post_id);
        update_post_meta($new_post_id, '_translation_lang', $target_lang);
        update_post_meta($post_id, '_translation_' . $target_lang, $new_post_id);
    }

    // Set language taxonomy
    if (taxonomy_exists('language')) {
        wp_set_object_terms($new_post_id, $target_lang, 'language');
    }

    // Track usage stats
    $char_count = mb_strlen($post->post_title) + mb_strlen($post->post_content) + mb_strlen($post->post_excerpt);
    if (function_exists('humanitarian_track_translation_usage')) {
        humanitarian_track_translation_usage($char_count);
    }

    wp_send_json_success(array(
        'post_id'  => $new_post_id,
        'edit_url' => get_edit_post_link($new_post_id, 'raw'),
        'title'    => $translated_title,
        'message'  => $existing_translation
            ? 'Translation updated (draft). Please review before publishing.'
            : 'Translation created (draft). Please review before publishing.',
    ));
}

/**
 * Find an existing translation of a post in a given language
 */
function humanitarian_find_existing_translation($post_id, $lang) {
    $translation_id = get_post_meta($post_id, '_translation_' . $lang, true);
    if ($translation_id) {
        $post = get_post($translation_id);
        if ($post && $post->post_status !== 'trash') {
            return $post;
        }
    }
    return null;
}

/**
 * Translate content while preserving Gutenberg block structure
 */
function humanitarian_translate_content_blocks($content, $source_lang, $target_lang) {
    // Split content by Gutenberg block comments
    $pattern = '/(<!-- wp:\S+.*?-->|<!-- \/wp:\S+\s*-->)/s';
    $parts = preg_split($pattern, $content, -1, PREG_SPLIT_DELIM_CAPTURE);

    $translated_parts = array();

    foreach ($parts as $part) {
        // Skip block comments (don't translate them)
        if (preg_match('/^<!-- \/?wp:/', $part)) {
            $translated_parts[] = $part;
            continue;
        }

        // Skip empty parts
        $trimmed = trim(strip_tags($part));
        if (empty($trimmed)) {
            $translated_parts[] = $part;
            continue;
        }

        // Translate the HTML content preserving tags
        $translated = humanitarian_translate_html_preserving_tags($part, $source_lang, $target_lang);
        if (is_wp_error($translated)) {
            return $translated;
        }
        $translated_parts[] = $translated;
    }

    return implode('', $translated_parts);
}

/**
 * Translate text within HTML tags while preserving the tag structure
 */
function humanitarian_translate_html_preserving_tags($html, $source_lang, $target_lang) {
    // Extract text content, translate, and reassemble
    $text_content = strip_tags($html);
    $text_content = trim($text_content);

    if (empty($text_content)) {
        return $html;
    }

    $translated_text = humanitarian_call_translate_api($text_content, $source_lang, $target_lang);
    if (is_wp_error($translated_text)) {
        return $translated_text;
    }

    // For simple blocks, replace the text content
    // This is a simplified approach; complex nested HTML may need more sophisticated handling
    $result = preg_replace_callback(
        '/>([^<]+)</',
        function($matches) use ($source_lang, $target_lang) {
            $inner_text = trim($matches[1]);
            if (empty($inner_text)) {
                return $matches[0];
            }
            $translated = humanitarian_call_translate_api($inner_text, $source_lang, $target_lang);
            if (is_wp_error($translated)) {
                return $matches[0];
            }
            return '>' . $translated . '<';
        },
        $html
    );

    return $result !== null ? $result : $html;
}

/**
 * Call AWS Translate API using REST (no SDK required)
 *
 * @param string $text        Text to translate.
 * @param string $source_lang Source language code (e.g., 'en').
 * @param string $target_lang Target language code (e.g., 'ar').
 * @return string|WP_Error    Translated text or error.
 */
function humanitarian_call_translate_api($text, $source_lang, $target_lang) {
    // Check cache
    $cache_key = 'translate_' . md5($text . $source_lang . $target_lang);
    $cached = get_transient($cache_key);
    if ($cached !== false) {
        return $cached;
    }

    $region = defined('HUMANITARIAN_AWS_REGION') ? HUMANITARIAN_AWS_REGION : 'eu-west-1';
    $service = 'translate';
    $host = "translate.{$region}.amazonaws.com";
    $endpoint = "https://{$host}/";

    $payload = json_encode(array(
        'SourceLanguageCode' => $source_lang,
        'TargetLanguageCode' => $target_lang,
        'Text'               => $text,
    ));

    // AWS Signature V4
    $timestamp = gmdate('Ymd\THis\Z');
    $datestamp = gmdate('Ymd');

    $canonical_uri = '/';
    $canonical_querystring = '';
    $content_type = 'application/x-amz-json-1.1';
    $amz_target = 'AWSShineFrontendService_20170701.TranslateText';

    $canonical_headers = "content-type:{$content_type}\nhost:{$host}\nx-amz-date:{$timestamp}\nx-amz-target:{$amz_target}\n";
    $signed_headers = 'content-type;host;x-amz-date;x-amz-target';
    $payload_hash = hash('sha256', $payload);

    $canonical_request = "POST\n{$canonical_uri}\n{$canonical_querystring}\n{$canonical_headers}\n{$signed_headers}\n{$payload_hash}";

    $algorithm = 'AWS4-HMAC-SHA256';
    $credential_scope = "{$datestamp}/{$region}/{$service}/aws4_request";
    $string_to_sign = "{$algorithm}\n{$timestamp}\n{$credential_scope}\n" . hash('sha256', $canonical_request);

    $signing_key = humanitarian_aws_get_signature_key(HUMANITARIAN_AWS_SECRET, $datestamp, $region, $service);
    $signature = hash_hmac('sha256', $string_to_sign, $signing_key);

    $authorization = "{$algorithm} Credential=" . HUMANITARIAN_AWS_KEY . "/{$credential_scope}, SignedHeaders={$signed_headers}, Signature={$signature}";

    $response = wp_remote_post($endpoint, array(
        'timeout' => 30,
        'headers' => array(
            'Content-Type'  => $content_type,
            'X-Amz-Date'    => $timestamp,
            'X-Amz-Target'  => $amz_target,
            'Authorization' => $authorization,
        ),
        'body' => $payload,
    ));

    if (is_wp_error($response)) {
        return $response;
    }

    $response_code = wp_remote_retrieve_response_code($response);
    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);

    if ($response_code !== 200) {
        $error_msg = isset($data['message']) ? $data['message'] : $body;
        return new WP_Error('translate_error', "AWS Translate error ({$response_code}): {$error_msg}");
    }

    $translated_text = isset($data['TranslatedText']) ? $data['TranslatedText'] : '';

    if (empty($translated_text)) {
        return new WP_Error('translate_empty', 'Empty translation result.');
    }

    // Cache for 30 days
    set_transient($cache_key, $translated_text, 30 * DAY_IN_SECONDS);

    return $translated_text;
}

/**
 * Add translate button to post editor (admin)
 */
function humanitarian_aws_translate_meta_box() {
    if (!HUMANITARIAN_AWS_TRANSLATE_ENABLED || !defined('HUMANITARIAN_AWS_KEY') || empty(HUMANITARIAN_AWS_KEY)) {
        return;
    }

    add_meta_box(
        'humanitarian_translate',
        __('Translate Article', 'humanitarian'),
        'humanitarian_aws_translate_meta_box_callback',
        'post',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'humanitarian_aws_translate_meta_box');

function humanitarian_aws_translate_meta_box_callback($post) {
    $languages = humanitarian_translate_languages();
    $current_lang_terms = wp_get_object_terms($post->ID, 'language', array('fields' => 'slugs'));
    $current_lang = !empty($current_lang_terms) ? $current_lang_terms[0] : 'en';

    ?>
    <div id="translate-box">
        <p>
            <label for="translate-source"><?php esc_html_e('Source:', 'humanitarian'); ?></label>
            <select id="translate-source">
                <?php foreach ($languages as $code => $lang) : ?>
                <option value="<?php echo esc_attr($code); ?>" <?php selected($code, $current_lang); ?>>
                    <?php echo esc_html($lang['name']); ?>
                </option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>
            <label for="translate-target"><?php esc_html_e('Translate to:', 'humanitarian'); ?></label>
            <select id="translate-target">
                <?php foreach ($languages as $code => $lang) : ?>
                <?php if ($code !== $current_lang) : ?>
                <option value="<?php echo esc_attr($code); ?>">
                    <?php echo esc_html($lang['name']); ?>
                </option>
                <?php endif; ?>
                <?php endforeach; ?>
            </select>
        </p>
        <?php
        // Show existing translations
        foreach ($languages as $code => $lang) {
            $translation_id = get_post_meta($post->ID, '_translation_' . $code, true);
            if ($translation_id) {
                $translation = get_post($translation_id);
                if ($translation) {
                    printf(
                        '<p class="description">%s: <a href="%s">%s</a> (%s)</p>',
                        esc_html($lang['name']),
                        esc_url(get_edit_post_link($translation_id)),
                        esc_html($translation->post_title),
                        esc_html($translation->post_status)
                    );
                }
            }
        }
        ?>
        <p>
            <button type="button" id="translate-btn" class="button button-primary" onclick="humanitarianTranslatePost()">
                <?php esc_html_e('Translate', 'humanitarian'); ?>
            </button>
            <span id="translate-status" style="display:none;margin-left:8px;"></span>
        </p>
    </div>

    <script>
    function humanitarianTranslatePost() {
        var btn = document.getElementById('translate-btn');
        var status = document.getElementById('translate-status');
        var source = document.getElementById('translate-source').value;
        var target = document.getElementById('translate-target').value;

        btn.disabled = true;
        status.style.display = 'inline';
        status.textContent = '<?php echo esc_js(__('Translating...', 'humanitarian')); ?>';

        var formData = new URLSearchParams();
        formData.append('action', 'translate_post');
        formData.append('nonce', '<?php echo wp_create_nonce('humanitarian_nonce'); ?>');
        formData.append('post_id', '<?php echo intval($post->ID); ?>');
        formData.append('source_lang', source);
        formData.append('target_lang', target);

        fetch(ajaxurl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: formData
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            btn.disabled = false;
            if (data.success) {
                status.innerHTML = data.data.message + ' <a href="' + data.data.edit_url + '"><?php echo esc_js(__('Edit', 'humanitarian')); ?></a>';
            } else {
                status.textContent = data.data || 'Translation failed.';
            }
        })
        .catch(function() {
            btn.disabled = false;
            status.textContent = 'Network error.';
        });
    }
    </script>
    <?php
}
