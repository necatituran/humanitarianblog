<?php
/**
 * Translations Panel
 *
 * Admin menu for translation management with AWS Translate integration
 *
 * @package HumanitarianBlog
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add Translations menu to admin
 */
function humanitarian_add_translations_menu() {
    // Get current user's locale for menu label
    $locale = get_user_locale();

    // Menu labels in different languages
    $menu_labels = array(
        'en_US' => 'Translations',
        'ar'    => 'الترجمات',
        'fr_FR' => 'Traductions',
    );

    $menu_label = isset($menu_labels[$locale]) ? $menu_labels[$locale] : 'Translations';

    add_menu_page(
        __('Translations', 'humanitarian'),
        $menu_label,
        'edit_posts',
        'humanitarian-translations',
        'humanitarian_translations_page',
        'dashicons-translation',
        26
    );
}
add_action('admin_menu', 'humanitarian_add_translations_menu');

/**
 * Translations admin page
 */
function humanitarian_translations_page() {
    // AWS credentials status
    $aws_key = defined('HUMANITARIAN_AWS_KEY') ? HUMANITARIAN_AWS_KEY : '';
    $aws_secret = defined('HUMANITARIAN_AWS_SECRET') ? HUMANITARIAN_AWS_SECRET : '';
    $aws_region = defined('HUMANITARIAN_AWS_REGION') ? HUMANITARIAN_AWS_REGION : 'eu-west-1';
    $aws_configured = !empty($aws_key) && !empty($aws_secret);

    // Get translation stats
    $total_translations = get_option('humanitarian_translation_count', 0);
    $characters_used = get_option('humanitarian_aws_characters_used', 0);

    // Show save message
    if (isset($_GET['saved'])) {
        echo '<div class="notice notice-success is-dismissible"><p>' . __('Settings saved.', 'humanitarian') . '</p></div>';
    }

    ?>
    <div class="wrap humanitarian-translations-wrap">
        <h1>
            <span class="dashicons dashicons-translation"></span>
            <?php _e('Translations', 'humanitarian'); ?>
        </h1>

        <div class="translations-dashboard">
            <!-- API Status Card -->
            <div class="translation-card api-status-card">
                <h2><?php _e('AWS Translate Status', 'humanitarian'); ?></h2>

                <?php if (!$aws_configured) : ?>
                    <div class="api-status not-configured">
                        <span class="status-icon">&#9888;</span>
                        <div>
                            <p><strong><?php _e('AWS credentials not configured', 'humanitarian'); ?></strong></p>
                            <p class="description"><?php _e('Add the following to wp-config.php:', 'humanitarian'); ?></p>
                            <code style="display:block;margin:10px 0;padding:10px;background:#f8fafc;border-radius:4px;font-size:12px;">
                                define('AWS_ACCESS_KEY', 'your-key');<br>
                                define('AWS_SECRET_KEY', 'your-secret');<br>
                                define('AWS_REGION', 'eu-west-1');
                            </code>
                        </div>
                    </div>
                <?php else : ?>
                    <div class="api-status configured">
                        <span class="status-icon">&#10004;</span>
                        <div>
                            <p><strong><?php _e('AWS Connected', 'humanitarian'); ?></strong></p>
                            <p class="description"><?php printf(__('Region: %s', 'humanitarian'), esc_html($aws_region)); ?></p>
                        </div>
                    </div>

                    <div class="usage-stats">
                        <div class="stat">
                            <span class="stat-label"><?php _e('Characters Translated', 'humanitarian'); ?></span>
                            <span class="stat-value"><?php echo number_format(intval($characters_used)); ?></span>
                        </div>
                        <div class="stat">
                            <span class="stat-label"><?php _e('Free Tier', 'humanitarian'); ?></span>
                            <span class="stat-value remaining"><?php _e('2M chars/month (12 months)', 'humanitarian'); ?></span>
                        </div>
                    </div>

                    <div class="services-status" style="margin-top:15px;">
                        <h3 style="font-size:14px;color:#64748b;margin:0 0 8px;"><?php _e('AWS Services', 'humanitarian'); ?></h3>
                        <div class="service-row" style="display:flex;justify-content:space-between;padding:8px 12px;background:#f8fafc;border-radius:6px;margin-bottom:6px;">
                            <span><?php _e('Amazon Translate', 'humanitarian'); ?></span>
                            <span style="color:#059669;font-weight:600;"><?php _e('Ready', 'humanitarian'); ?></span>
                        </div>
                        <div class="service-row" style="display:flex;justify-content:space-between;padding:8px 12px;background:#f8fafc;border-radius:6px;">
                            <span><?php _e('Amazon Polly (TTS)', 'humanitarian'); ?></span>
                            <span style="color:#059669;font-weight:600;"><?php _e('Ready', 'humanitarian'); ?></span>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Translation Stats Card -->
            <div class="translation-card stats-card">
                <h2><?php _e('Translation Statistics', 'humanitarian'); ?></h2>

                <div class="stats-grid">
                    <div class="stat-box">
                        <span class="stat-number"><?php echo intval($total_translations); ?></span>
                        <span class="stat-label"><?php _e('Total Translations', 'humanitarian'); ?></span>
                    </div>
                    <div class="stat-box">
                        <span class="stat-number"><?php echo number_format(intval($characters_used)); ?></span>
                        <span class="stat-label"><?php _e('Characters Translated', 'humanitarian'); ?></span>
                    </div>
                </div>

                <?php
                // Count articles by language
                $languages = humanitarian_get_languages();
                ?>
                <h3><?php _e('Articles by Language', 'humanitarian'); ?></h3>
                <div class="language-counts">
                    <?php foreach ($languages as $slug => $lang) :
                        $term = get_term_by('slug', $slug, 'language');
                        $count = $term ? $term->count : 0;
                    ?>
                        <div class="lang-count">
                            <span class="lang-name"><?php echo esc_html($lang['native']); ?></span>
                            <span class="lang-number"><?php echo intval($count); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- How to Configure Card -->
            <div class="translation-card settings-card">
                <h2><?php _e('Configuration Guide', 'humanitarian'); ?></h2>

                <div class="config-steps">
                    <div class="config-step">
                        <span class="step-number">1</span>
                        <div>
                            <strong><?php _e('Create AWS Account', 'humanitarian'); ?></strong>
                            <p class="description"><?php _e('Sign up at aws.amazon.com (or use existing account)', 'humanitarian'); ?></p>
                        </div>
                    </div>
                    <div class="config-step">
                        <span class="step-number">2</span>
                        <div>
                            <strong><?php _e('Create IAM User', 'humanitarian'); ?></strong>
                            <p class="description"><?php _e('Add policies: AmazonTranslateFullAccess + AmazonPollyReadOnlyAccess', 'humanitarian'); ?></p>
                        </div>
                    </div>
                    <div class="config-step">
                        <span class="step-number">3</span>
                        <div>
                            <strong><?php _e('Get Access Keys', 'humanitarian'); ?></strong>
                            <p class="description"><?php _e('Generate Access Key ID + Secret Access Key from IAM', 'humanitarian'); ?></p>
                        </div>
                    </div>
                    <div class="config-step">
                        <span class="step-number">4</span>
                        <div>
                            <strong><?php _e('Add to wp-config.php', 'humanitarian'); ?></strong>
                            <code style="display:block;margin:8px 0;padding:8px;background:#f8fafc;border-radius:4px;font-size:11px;">
                                define('AWS_ACCESS_KEY', 'AKIA...');<br>
                                define('AWS_SECRET_KEY', 'wJal...');<br>
                                define('AWS_REGION', 'eu-west-1');
                            </code>
                        </div>
                    </div>
                </div>

                <div style="margin-top:20px;padding:12px;background:#dbeafe;border-radius:8px;">
                    <strong><?php _e('Free Tier:', 'humanitarian'); ?></strong>
                    <ul style="margin:8px 0 0 20px;font-size:13px;">
                        <li><?php _e('Translate: 2M characters/month for 12 months', 'humanitarian'); ?></li>
                        <li><?php _e('Polly Standard: 5M characters/month for 12 months', 'humanitarian'); ?></li>
                        <li><?php _e('Polly Neural: 1M characters/month for 12 months', 'humanitarian'); ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <style>
        .humanitarian-translations-wrap h1 {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .humanitarian-translations-wrap h1 .dashicons {
            font-size: 30px;
            width: 30px;
            height: 30px;
        }

        .translations-dashboard {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .translation-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .translation-card h2 {
            margin: 0 0 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 18px;
            color: #1e293b;
        }

        .api-status {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .api-status.configured { background: #d1fae5; }
        .api-status.not-configured { background: #fef3c7; }
        .api-status.error { background: #fee2e2; }

        .status-icon { font-size: 24px; flex-shrink: 0; }

        .usage-stats .stat {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .stat-label { color: #64748b; }
        .stat-value { font-weight: 600; color: #1e293b; }
        .stat-value.remaining { color: #059669; }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }

        .stat-box {
            background: #f8fafc;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }

        .stat-number {
            display: block;
            font-size: 28px;
            font-weight: 700;
            color: #0D5C63;
        }

        .stat-box .stat-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .translation-card h3 {
            font-size: 14px;
            color: #64748b;
            margin: 20px 0 10px;
        }

        .language-counts {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .lang-count {
            display: flex;
            justify-content: space-between;
            padding: 10px 15px;
            background: #f8fafc;
            border-radius: 6px;
        }

        .lang-name { font-weight: 500; }
        .lang-number {
            background: #0D5C63;
            color: #fff;
            padding: 2px 10px;
            border-radius: 12px;
            font-size: 13px;
        }

        .config-steps {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .config-step {
            display: flex;
            gap: 12px;
            align-items: flex-start;
        }

        .step-number {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #0D5C63;
            color: #fff;
            font-weight: 700;
            font-size: 14px;
            flex-shrink: 0;
        }

        .config-step .description {
            margin: 4px 0 0;
            font-size: 13px;
        }
    </style>
    <?php
}

/**
 * Track translation character usage
 */
function humanitarian_track_translation_usage($character_count) {
    $current = get_option('humanitarian_aws_characters_used', 0);
    update_option('humanitarian_aws_characters_used', $current + $character_count);

    $count = get_option('humanitarian_translation_count', 0);
    update_option('humanitarian_translation_count', $count + 1);
}

/**
 * Add translate button to post editor sidebar
 * Only shows when AWS Translate is configured.
 * Note: The actual translation AJAX is handled by aws-translate.php
 */
function humanitarian_add_translation_meta_box() {
    // Don't add if AWS Translate already added its own meta box
    if (defined('HUMANITARIAN_AWS_TRANSLATE_ENABLED') && HUMANITARIAN_AWS_TRANSLATE_ENABLED) {
        return; // aws-translate.php handles the meta box
    }

    add_meta_box(
        'humanitarian_translate_panel',
        __('Translate Article', 'humanitarian'),
        'humanitarian_translate_panel_meta_box_callback',
        'post',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'humanitarian_add_translation_meta_box');

/**
 * Translation meta box callback (shown when AWS is NOT configured)
 */
function humanitarian_translate_panel_meta_box_callback($post) {
    echo '<div style="padding:8px 0;">';
    echo '<p class="description" style="margin:0;">';
    echo __('AWS Translate is not configured.', 'humanitarian') . ' ';
    echo '<a href="' . admin_url('admin.php?page=humanitarian-translations') . '">' . __('View setup guide', 'humanitarian') . '</a>';
    echo '</p>';
    echo '</div>';
}
