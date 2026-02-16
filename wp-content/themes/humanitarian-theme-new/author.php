<?php
/**
 * Author Archive Template - Professional Academic Profile
 *
 * @package HumanitarianBlog
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

get_header();

$author_id = get_queried_object_id();
$author_name = get_the_author_meta('display_name', $author_id);
$author_bio = get_the_author_meta('description', $author_id);
$author_title = get_the_author_meta('job_title', $author_id);
$author_org = get_the_author_meta('organization', $author_id);
$author_location = get_the_author_meta('location', $author_id);
$author_specialization = get_the_author_meta('specialization', $author_id);
$author_education = get_the_author_meta('education', $author_id);
$author_linkedin = get_the_author_meta('linkedin', $author_id);
$author_twitter = get_the_author_meta('twitter', $author_id);
$author_website = get_the_author_meta('url', $author_id);
$author_email = get_the_author_meta('user_email', $author_id);
$author_profession = get_the_author_meta('profession', $author_id);

// Get article count
$article_count = count_user_posts($author_id, 'post', true);

// Get categories the author has written in
$author_categories = array();
$author_posts_query = new WP_Query(array(
    'author' => $author_id,
    'posts_per_page' => -1,
    'fields' => 'ids',
));
if ($author_posts_query->have_posts()) {
    foreach ($author_posts_query->posts as $pid) {
        $cats = get_the_category($pid);
        foreach ($cats as $cat) {
            if (!isset($author_categories[$cat->term_id])) {
                $author_categories[$cat->term_id] = $cat;
            }
        }
    }
}
wp_reset_postdata();
?>

<div class="author-profile">
    <!-- Hero Section -->
    <div class="author-profile__hero">
        <div class="container">
            <div class="author-profile__hero-inner">
                <div class="author-profile__avatar-wrapper">
                    <?php echo get_avatar($author_id, 160); ?>
                </div>
                <div class="author-profile__hero-info">
                    <h1 class="author-profile__name"><?php echo esc_html($author_name); ?></h1>

                    <?php
                    // Collect subtitle lines from available user meta
                    $subtitle_lines = array();
                    if ($author_title) {
                        $line = $author_title;
                        if ($author_org) $line .= ' — ' . $author_org;
                        $subtitle_lines[] = $line;
                    } elseif ($author_org) {
                        $subtitle_lines[] = $author_org;
                    }
                    if ($author_specialization) {
                        $subtitle_lines[] = $author_specialization;
                    }
                    if ($author_profession && $author_profession !== $author_bio) {
                        $subtitle_lines[] = $author_profession;
                    }
                    if (!empty($subtitle_lines)) :
                    ?>
                    <div class="author-profile__subtitle-lines">
                        <?php foreach ($subtitle_lines as $line) : ?>
                        <p class="author-profile__subtitle-line"><?php echo esc_html($line); ?></p>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <?php if ($author_location) : ?>
                    <p class="author-profile__location">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                        </svg>
                        <?php echo esc_html($author_location); ?>
                    </p>
                    <?php endif; ?>

                    <!-- Social Links -->
                    <div class="author-profile__social">
                        <?php if ($author_linkedin) : ?>
                        <a href="<?php echo esc_url($author_linkedin); ?>" class="author-profile__social-link" target="_blank" rel="noopener noreferrer" title="LinkedIn">
                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                            </svg>
                        </a>
                        <?php endif; ?>
                        <?php if ($author_twitter) : ?>
                        <a href="<?php echo esc_url($author_twitter); ?>" class="author-profile__social-link" target="_blank" rel="noopener noreferrer" title="X (Twitter)">
                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                            </svg>
                        </a>
                        <?php endif; ?>
                        <?php if ($author_website) : ?>
                        <a href="<?php echo esc_url($author_website); ?>" class="author-profile__social-link" target="_blank" rel="noopener noreferrer" title="<?php esc_attr_e('Website', 'humanitarian'); ?>">
                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418"/>
                            </svg>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="author-profile__content">
            <!-- Left Column: Bio & Details -->
            <aside class="author-profile__sidebar">
                <?php if ($author_bio) : ?>
                <div class="author-profile__section">
                    <h3 class="author-profile__section-title"><?php esc_html_e('About', 'humanitarian'); ?></h3>
                    <div class="author-profile__bio"><?php echo wp_kses_post(wpautop($author_bio)); ?></div>
                </div>
                <?php endif; ?>

                <?php if ($author_specialization) : ?>
                <div class="author-profile__section">
                    <h3 class="author-profile__section-title"><?php esc_html_e('Areas of Expertise', 'humanitarian'); ?></h3>
                    <div class="author-profile__tags">
                        <?php
                        $specs = array_map('trim', explode(',', $author_specialization));
                        foreach ($specs as $spec) :
                            if ($spec) :
                        ?>
                        <span class="author-profile__tag"><?php echo esc_html($spec); ?></span>
                        <?php
                            endif;
                        endforeach;
                        ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if ($author_education) : ?>
                <div class="author-profile__section">
                    <h3 class="author-profile__section-title"><?php esc_html_e('Education', 'humanitarian'); ?></h3>
                    <ul class="author-profile__education">
                        <?php
                        $edu_lines = array_filter(array_map('trim', explode("\n", $author_education)));
                        foreach ($edu_lines as $edu) :
                        ?>
                        <li>
                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15v-3.75m0 0h10.5"/>
                            </svg>
                            <?php echo esc_html($edu); ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <?php if (!empty($author_categories)) : ?>
                <div class="author-profile__section">
                    <h3 class="author-profile__section-title"><?php esc_html_e('Topics Covered', 'humanitarian'); ?></h3>
                    <div class="author-profile__tags">
                        <?php foreach ($author_categories as $cat) : ?>
                        <a href="<?php echo esc_url(get_category_link($cat->term_id)); ?>" class="author-profile__tag author-profile__tag--link">
                            <?php echo esc_html($cat->name); ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Stats -->
                <div class="author-profile__section author-profile__stats">
                    <div class="author-profile__stat">
                        <span class="author-profile__stat-number"><?php echo esc_html($article_count); ?></span>
                        <span class="author-profile__stat-label"><?php esc_html_e('Articles', 'humanitarian'); ?></span>
                    </div>
                    <div class="author-profile__stat">
                        <span class="author-profile__stat-number"><?php echo count($author_categories); ?></span>
                        <span class="author-profile__stat-label"><?php esc_html_e('Topics', 'humanitarian'); ?></span>
                    </div>
                </div>
            </aside>

            <!-- Right Column: Articles -->
            <div class="author-profile__articles">
                <?php if (have_posts()) : ?>
                <h2 class="author-profile__articles-heading">
                    <?php
                    /* translators: %s: author name */
                    printf(esc_html__('Articles by %s', 'humanitarian'), esc_html($author_name));
                    ?>
                </h2>

                <div class="author-profile__articles-list">
                    <?php while (have_posts()) : the_post(); ?>
                    <article class="author-article-card">
                        <?php if (has_post_thumbnail()) : ?>
                        <a href="<?php the_permalink(); ?>" class="author-article-card__image">
                            <?php the_post_thumbnail('humanitarian-card', array('loading' => 'lazy')); ?>
                        </a>
                        <?php endif; ?>
                        <div class="author-article-card__content">
                            <div class="author-article-card__meta">
                                <?php
                                $categories = get_the_category();
                                if ($categories) :
                                ?>
                                <a href="<?php echo esc_url(get_category_link($categories[0]->term_id)); ?>" class="author-article-card__category">
                                    <?php echo esc_html($categories[0]->name); ?>
                                </a>
                                <?php endif; ?>
                                <time class="author-article-card__date" datetime="<?php echo get_the_date('c'); ?>">
                                    <?php echo get_the_date(); ?>
                                </time>
                            </div>
                            <h3 class="author-article-card__title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h3>
                            <p class="author-article-card__excerpt"><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                        </div>
                    </article>
                    <?php endwhile; ?>
                </div>

                <?php humanitarian_pagination(); ?>

                <?php else : ?>
                <p class="author-profile__no-posts"><?php esc_html_e('No articles published yet.', 'humanitarian'); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
get_footer();
?>
