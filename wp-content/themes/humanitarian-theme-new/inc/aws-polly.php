<?php
/**
 * AWS Polly Text-to-Speech Integration
 *
 * Converts article text to speech using Amazon Polly.
 * Falls back to browser Web Speech API when AWS keys are not configured.
 *
 * @package HumanitarianBlog
 * @since 1.1.0
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * AWS Configuration
 *
 * Credentials can be set in wp-config.php with any of these constant names:
 *   define('AWS_ACCESS_KEY', 'your-key');
 *   define('AWS_SECRET_KEY', 'your-secret');
 *   define('AWS_REGION', 'eu-west-1');
 *
 * Or the Polly-specific names:
 *   define('AWS_POLLY_ACCESS_KEY', 'your-key');
 *   define('AWS_POLLY_SECRET_KEY', 'your-secret');
 *   define('AWS_POLLY_REGION', 'eu-west-1');
 */

// Resolve AWS credentials from wp-config.php (multiple naming conventions supported)
if (!defined('HUMANITARIAN_AWS_KEY')) {
    if (defined('AWS_POLLY_ACCESS_KEY') && AWS_POLLY_ACCESS_KEY) {
        define('HUMANITARIAN_AWS_KEY', AWS_POLLY_ACCESS_KEY);
    } elseif (defined('AWS_ACCESS_KEY') && AWS_ACCESS_KEY) {
        define('HUMANITARIAN_AWS_KEY', AWS_ACCESS_KEY);
    } else {
        define('HUMANITARIAN_AWS_KEY', '');
    }
}

if (!defined('HUMANITARIAN_AWS_SECRET')) {
    if (defined('AWS_POLLY_SECRET_KEY') && AWS_POLLY_SECRET_KEY) {
        define('HUMANITARIAN_AWS_SECRET', AWS_POLLY_SECRET_KEY);
    } elseif (defined('AWS_SECRET_KEY') && AWS_SECRET_KEY) {
        define('HUMANITARIAN_AWS_SECRET', AWS_SECRET_KEY);
    } else {
        define('HUMANITARIAN_AWS_SECRET', '');
    }
}

if (!defined('HUMANITARIAN_AWS_REGION')) {
    if (defined('AWS_POLLY_REGION') && AWS_POLLY_REGION) {
        define('HUMANITARIAN_AWS_REGION', AWS_POLLY_REGION);
    } elseif (defined('AWS_REGION') && AWS_REGION) {
        define('HUMANITARIAN_AWS_REGION', AWS_REGION);
    } else {
        define('HUMANITARIAN_AWS_REGION', 'eu-west-1');
    }
}

// Auto-enable when credentials are available
if (!defined('HUMANITARIAN_AWS_POLLY_ENABLED')) {
    define('HUMANITARIAN_AWS_POLLY_ENABLED', !empty(HUMANITARIAN_AWS_KEY) && !empty(HUMANITARIAN_AWS_SECRET));
}

/**
 * Voice mapping per language
 * Neural voices provide higher quality output.
 * See: https://docs.aws.amazon.com/polly/latest/dg/voicelist.html
 */
function humanitarian_polly_voices() {
    return array(
        'en' => array(
            'voice_id' => 'Joanna',
            'engine'   => 'neural',
            'lang'     => 'en-US',
        ),
        'ar' => array(
            'voice_id' => 'Zeina',
            'engine'   => 'standard', // Arabic only has standard voices
            'lang'     => 'arb',
        ),
        'fr' => array(
            'voice_id' => 'Lea',
            'engine'   => 'neural',
            'lang'     => 'fr-FR',
        ),
    );
}

/**
 * Register Polly AJAX endpoints
 */
function humanitarian_polly_init() {
    add_action('wp_ajax_polly_synthesize', 'humanitarian_polly_synthesize');
    add_action('wp_ajax_nopriv_polly_synthesize', 'humanitarian_polly_synthesize');
    add_action('wp_ajax_polly_status', 'humanitarian_polly_status');
    add_action('wp_ajax_nopriv_polly_status', 'humanitarian_polly_status');
}
add_action('init', 'humanitarian_polly_init');

/**
 * Check if Polly is available (AJAX endpoint)
 */
function humanitarian_polly_status() {
    wp_send_json_success(array(
        'enabled' => HUMANITARIAN_AWS_POLLY_ENABLED && !empty(HUMANITARIAN_AWS_KEY),
    ));
}

/**
 * Synthesize speech from text using AWS Polly (AJAX endpoint)
 */
function humanitarian_polly_synthesize() {
    check_ajax_referer('humanitarian_nonce', 'nonce');

    if (!HUMANITARIAN_AWS_POLLY_ENABLED || empty(HUMANITARIAN_AWS_KEY)) {
        wp_send_json_error('AWS Polly is not configured. Using browser TTS.');
    }

    $post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;
    $text = isset($_POST['text']) ? sanitize_textarea_field($_POST['text']) : '';

    if (empty($text) && $post_id > 0) {
        $post = get_post($post_id);
        if ($post) {
            $text = wp_strip_all_tags($post->post_content);
            $text = preg_replace('/\s+/', ' ', $text);
            $text = trim($text);
        }
    }

    if (empty($text)) {
        wp_send_json_error('No text content provided.');
    }

    // Limit text to ~3000 characters per request (Polly limit is ~3000 chars for SynthesizeSpeech)
    if (strlen($text) > 3000) {
        $text = substr($text, 0, 3000);
        // Find last sentence boundary
        $last_period = strrpos($text, '.');
        if ($last_period !== false && $last_period > 2000) {
            $text = substr($text, 0, $last_period + 1);
        }
    }

    // Check cache first
    $cache_key = 'polly_audio_' . md5($text . get_locale());
    $cached_url = get_transient($cache_key);
    if ($cached_url) {
        wp_send_json_success(array('audio_url' => $cached_url));
    }

    // Detect language
    $current_lang = function_exists('humanitarian_get_current_language')
        ? humanitarian_get_current_language()
        : 'en';
    $voices = humanitarian_polly_voices();
    $voice_config = isset($voices[$current_lang]) ? $voices[$current_lang] : $voices['en'];

    // Call AWS Polly API
    $audio_url = humanitarian_call_polly_api($text, $voice_config);

    if (is_wp_error($audio_url)) {
        wp_send_json_error($audio_url->get_error_message());
    }

    // Cache for 24 hours
    set_transient($cache_key, $audio_url, DAY_IN_SECONDS);

    wp_send_json_success(array('audio_url' => $audio_url));
}

/**
 * Call AWS Polly SynthesizeSpeech API using REST (no SDK required)
 *
 * @param string $text The text to synthesize.
 * @param array  $voice_config Voice configuration (voice_id, engine, lang).
 * @return string|WP_Error Audio URL on success, WP_Error on failure.
 */
function humanitarian_call_polly_api($text, $voice_config) {
    $region = HUMANITARIAN_AWS_REGION;
    $service = 'polly';
    $host = "polly.{$region}.amazonaws.com";
    $endpoint = "https://{$host}/v1/speech";

    $payload = json_encode(array(
        'OutputFormat' => 'mp3',
        'Text'         => $text,
        'TextType'     => 'text',
        'VoiceId'      => $voice_config['voice_id'],
        'Engine'       => $voice_config['engine'],
        'LanguageCode' => $voice_config['lang'],
    ));

    // AWS Signature V4
    $timestamp = gmdate('Ymd\THis\Z');
    $datestamp = gmdate('Ymd');

    $headers = array(
        'content-type' => 'application/json',
        'host'         => $host,
        'x-amz-date'   => $timestamp,
    );

    // Create canonical request
    $canonical_uri = '/v1/speech';
    $canonical_querystring = '';
    $canonical_headers = "content-type:application/json\nhost:{$host}\nx-amz-date:{$timestamp}\n";
    $signed_headers = 'content-type;host;x-amz-date';
    $payload_hash = hash('sha256', $payload);

    $canonical_request = "POST\n{$canonical_uri}\n{$canonical_querystring}\n{$canonical_headers}\n{$signed_headers}\n{$payload_hash}";

    // Create string to sign
    $algorithm = 'AWS4-HMAC-SHA256';
    $credential_scope = "{$datestamp}/{$region}/{$service}/aws4_request";
    $string_to_sign = "{$algorithm}\n{$timestamp}\n{$credential_scope}\n" . hash('sha256', $canonical_request);

    // Calculate signature
    $signing_key = humanitarian_aws_get_signature_key(HUMANITARIAN_AWS_SECRET, $datestamp, $region, $service);
    $signature = hash_hmac('sha256', $string_to_sign, $signing_key);

    // Create authorization header
    $authorization = "{$algorithm} Credential=" . HUMANITARIAN_AWS_KEY . "/{$credential_scope}, SignedHeaders={$signed_headers}, Signature={$signature}";

    // Make the request
    $response = wp_remote_post($endpoint, array(
        'timeout' => 30,
        'headers' => array(
            'Content-Type'  => 'application/json',
            'X-Amz-Date'    => $timestamp,
            'Authorization' => $authorization,
        ),
        'body' => $payload,
    ));

    if (is_wp_error($response)) {
        return $response;
    }

    $response_code = wp_remote_retrieve_response_code($response);

    if ($response_code !== 200) {
        $body = wp_remote_retrieve_body($response);
        return new WP_Error('polly_error', "AWS Polly API error ({$response_code}): {$body}");
    }

    // Save audio to uploads directory
    $upload_dir = wp_upload_dir();
    $audio_dir = $upload_dir['basedir'] . '/polly-audio';
    if (!file_exists($audio_dir)) {
        wp_mkdir_p($audio_dir);
        // Protect directory
        file_put_contents($audio_dir . '/.htaccess', 'Options -Indexes');
    }

    $filename = 'polly_' . md5($text) . '.mp3';
    $filepath = $audio_dir . '/' . $filename;
    $audio_url = $upload_dir['baseurl'] . '/polly-audio/' . $filename;

    $audio_data = wp_remote_retrieve_body($response);
    file_put_contents($filepath, $audio_data);

    return $audio_url;
}

/**
 * AWS Signature V4 helper - derive signing key
 */
function humanitarian_aws_get_signature_key($key, $datestamp, $region, $service) {
    $k_date = hash_hmac('sha256', $datestamp, 'AWS4' . $key, true);
    $k_region = hash_hmac('sha256', $region, $k_date, true);
    $k_service = hash_hmac('sha256', $service, $k_region, true);
    $k_signing = hash_hmac('sha256', 'aws4_request', $k_service, true);
    return $k_signing;
}

/**
 * Cleanup old Polly audio files (runs daily via cron)
 */
function humanitarian_polly_cleanup() {
    $upload_dir = wp_upload_dir();
    $audio_dir = $upload_dir['basedir'] . '/polly-audio';

    if (!is_dir($audio_dir)) {
        return;
    }

    $files = glob($audio_dir . '/*.mp3');
    $max_age = 7 * DAY_IN_SECONDS; // Delete files older than 7 days

    foreach ($files as $file) {
        if (filemtime($file) < time() - $max_age) {
            unlink($file);
        }
    }
}

/**
 * Schedule cleanup cron
 */
function humanitarian_polly_schedule_cleanup() {
    if (!wp_next_scheduled('humanitarian_polly_cleanup_event')) {
        wp_schedule_event(time(), 'daily', 'humanitarian_polly_cleanup_event');
    }
}
add_action('wp', 'humanitarian_polly_schedule_cleanup');
add_action('humanitarian_polly_cleanup_event', 'humanitarian_polly_cleanup');
