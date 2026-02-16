<?php
/**
 * Single Post Content Template
 *
 * @package HumanitarianBlog
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('single-post'); ?>>

    <!-- Hero Image with Title Overlay -->
    <?php if (has_post_thumbnail()) : ?>
    <div class="single-post__hero">
        <div class="single-post__hero-image">
            <?php the_post_thumbnail('full'); ?>
            <div class="single-post__hero-overlay"></div>
        </div>
        <div class="single-post__hero-content">
            <div class="single-post__badge">
                <?php humanitarian_category_badge(); ?>
            </div>
            <h1 class="single-post__title"><?php the_title(); ?></h1>
        </div>
    </div>
    <?php else : ?>
    <!-- Post Header (no image) -->
    <header class="single-post__header single-post__header--no-image">
        <div class="single-post__badge">
            <?php humanitarian_category_badge(); ?>
        </div>
        <h1 class="single-post__title"><?php the_title(); ?></h1>
    </header>
    <?php endif; ?>

    <!-- Author Box (Updated Design) -->
    <?php
    $author_id = get_the_author_meta('ID');
    $author_info = humanitarian_get_author_info($author_id);

    // Get display name
    $first_name = get_the_author_meta('first_name', $author_id);
    $last_name = get_the_author_meta('last_name', $author_id);
    $author_display_name = trim($first_name . ' ' . $last_name);
    if (empty($author_display_name)) {
        $author_display_name = get_the_author_meta('display_name', $author_id);
    }

    // Get categories (THEMES)
    $categories = get_the_category();

    // Get tags
    $tags = get_the_tags();

    // Get regions/locations taxonomy (taxonomy name is 'region' singular)
    $regions = get_the_terms(get_the_ID(), 'region');
    ?>
    <div class="author-card">
        <div class="author-card__avatar">
            <?php echo get_avatar($author_id, 80); ?>
        </div>
        <div class="author-card__info">
            <h4 class="author-card__name">
                <a href="<?php echo esc_url(get_author_posts_url($author_id)); ?>">
                    <?php echo esc_html($author_display_name); ?>
                </a>
            </h4>
            <?php if (!empty($author_info['profession'])) : ?>
            <p class="author-card__profession"><?php echo esc_html($author_info['profession']); ?></p>
            <?php endif; ?>
            <?php if (!empty($author_info['experience_field'])) : ?>
            <p class="author-card__subtitle"><?php echo esc_html($author_info['experience_field']); ?></p>
            <?php endif; ?>

            <!-- Date -->
            <div class="author-card__date">
                <time datetime="<?php echo esc_attr(get_the_date(DATE_W3C)); ?>">
                    <?php echo esc_html(get_the_date()); ?>
                </time>
            </div>

            <!-- THEMES (Categories) -->
            <?php if (!empty($categories)) : ?>
            <div class="author-card__themes">
                <span class="author-card__label"><?php esc_html_e('Themes:', 'humanitarian'); ?></span>
                <?php foreach ($categories as $cat) : ?>
                <a href="<?php echo esc_url(get_category_link($cat->term_id)); ?>" class="author-card__tag"><?php echo esc_html($cat->name); ?></a>
                <?php endforeach; ?>
                <?php // Also show tags as part of themes with different styling ?>
                <?php if (!empty($tags)) : ?>
                    <?php foreach ($tags as $tag) : ?>
                    <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>" class="author-card__tag author-card__tag--secondary"><?php echo esc_html($tag->name); ?></a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <?php elseif (!empty($tags)) : ?>
            <div class="author-card__themes">
                <span class="author-card__label"><?php esc_html_e('Themes:', 'humanitarian'); ?></span>
                <?php foreach ($tags as $tag) : ?>
                <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>" class="author-card__tag author-card__tag--secondary"><?php echo esc_html($tag->name); ?></a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- LOCATIONS (Regions) -->
            <?php if (!empty($regions) && !is_wp_error($regions)) : ?>
            <div class="author-card__locations">
                <span class="author-card__label"><?php esc_html_e('Locations:', 'humanitarian'); ?></span>
                <?php foreach ($regions as $region) : ?>
                <a href="<?php echo esc_url(get_term_link($region)); ?>" class="author-card__tag author-card__tag--location"><?php echo esc_html($region->name); ?></a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Article Action Buttons: PDF, Listen, Share (under author card) -->
    <?php $share_urls = humanitarian_get_share_urls(); ?>
    <div class="single-post__actions-wrapper">
        <div class="single-post__actions">
            <button type="button" id="action-pdf-btn" class="single-post__action-btn" title="<?php esc_attr_e('Download as PDF', 'humanitarian'); ?>">
                <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 11v6m-3-3h6"/>
                </svg>
                <span class="btn-text--desktop"><?php esc_html_e('Download PDF', 'humanitarian'); ?></span>
                <span class="btn-text--mobile"><?php esc_html_e('Download', 'humanitarian'); ?></span>
            </button>
            <button type="button" id="action-voice-btn" class="single-post__action-btn" title="<?php esc_attr_e('Listen to Article', 'humanitarian'); ?>">
                <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.536 8.464a5 5 0 010 7.072M18.364 5.636a9 9 0 010 12.728M12 12h.01M8 9l-5 3 5 3V9z"/>
                </svg>
                <span class="btn-text--desktop"><?php esc_html_e('Listen to Article', 'humanitarian'); ?></span>
                <span class="btn-text--mobile"><?php esc_html_e('Listen', 'humanitarian'); ?></span>
            </button>

            <!-- Share Article Dropdown -->
            <div class="share-dropdown">
                <button type="button" class="single-post__action-btn share-dropdown__toggle" title="<?php esc_attr_e('Share Article', 'humanitarian'); ?>">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                    </svg>
                    <span class="btn-text--desktop"><?php esc_html_e('Share Article', 'humanitarian'); ?></span>
                    <span class="btn-text--mobile"><?php esc_html_e('Share', 'humanitarian'); ?></span>
                    <svg class="share-dropdown__arrow" width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19 9-7 7-7-7"/>
                    </svg>
                </button>
                <div class="share-dropdown__menu">
                    <a href="https://wa.me/?text=<?php echo urlencode(get_the_title() . ' ' . get_permalink()); ?>" class="share-dropdown__item" target="_blank" rel="noopener noreferrer">
                        <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        <span><?php esc_html_e('Share on WhatsApp', 'humanitarian'); ?></span>
                    </a>
                    <a href="<?php echo esc_url($share_urls['facebook']); ?>" class="share-dropdown__item" target="_blank" rel="noopener noreferrer">
                        <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        <span><?php esc_html_e('Share on Facebook', 'humanitarian'); ?></span>
                    </a>
                    <a href="<?php echo esc_url($share_urls['linkedin']); ?>" class="share-dropdown__item" target="_blank" rel="noopener noreferrer">
                        <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                        <span><?php esc_html_e('Share on LinkedIn', 'humanitarian'); ?></span>
                    </a>
                    <button type="button" class="share-dropdown__item" onclick="copyArticleLink()">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                        <span><?php esc_html_e('Copy Link', 'humanitarian'); ?></span>
                    </button>
                    <button type="button" class="share-dropdown__item" id="show-qr-btn">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h6v6H3zM15 3h6v6h-6zM3 15h6v6H3zM15 15h3v3h-3zM18 18h3v3h-3zM15 21h3M21 15v3"/>
                        </svg>
                        <span><?php esc_html_e('Show QR Code', 'humanitarian'); ?></span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Voice Player Controls -->
        <div id="voice-player" class="voice-player">
            <button type="button" id="voice-play-pause" class="voice-player__btn" title="<?php esc_attr_e('Play/Pause', 'humanitarian'); ?>">
                <svg class="icon-play" width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M8 5v14l11-7z"/>
                </svg>
                <svg class="icon-pause" width="16" height="16" fill="currentColor" viewBox="0 0 24 24" style="display:none;">
                    <path d="M6 4h4v16H6zM14 4h4v16h-4z"/>
                </svg>
            </button>
            <button type="button" id="voice-stop" class="voice-player__btn" title="<?php esc_attr_e('Stop', 'humanitarian'); ?>">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                    <rect x="6" y="6" width="12" height="12"/>
                </svg>
            </button>
            <span class="voice-player__label"><?php esc_html_e('Speed', 'humanitarian'); ?>:</span>
            <select id="voice-speed" class="voice-player__speed">
                <option value="0.75">0.75x</option>
                <option value="1" selected>1x</option>
                <option value="1.25">1.25x</option>
                <option value="1.5">1.5x</option>
                <option value="2">2x</option>
            </select>
        </div>
    </div>

    <!-- Post Content -->
    <div class="single-post__content">
        <div class="entry-content">
            <?php
            the_content();

            wp_link_pages(array(
                'before' => '<div class="page-links">' . esc_html__('Pages:', 'humanitarian'),
                'after'  => '</div>',
            ));
            ?>
        </div>
    </div>

</article>

<script>
function copyArticleLink() {
    navigator.clipboard.writeText('<?php echo esc_js(get_permalink()); ?>').then(function() {
        alert('<?php echo esc_js(__('Link copied to clipboard!', 'humanitarian')); ?>');
    });
}
</script>
