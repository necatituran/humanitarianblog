<?php
/**
 * Template Name: Logo Demo
 * Template for testing different logo designs
 *
 * @package HumanitarianBlog
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Get logo number from page slug (logo-demo-1, logo-demo-2, etc.)
$page_slug = get_post_field('post_name', get_post());
$logo_number = 1;
if (preg_match('/logo-demo-(\d+)/', $page_slug, $matches)) {
    $logo_number = intval($matches[1]);
}

// Add body class for logo variation
add_filter('body_class', function($classes) use ($logo_number) {
    $classes[] = 'logo-demo';
    $classes[] = 'logo-demo-' . $logo_number;
    return $classes;
});

get_header();

// Get hero post to exclude from other queries
$hero_post = humanitarian_get_hero_post();
$exclude_ids = array();
if ($hero_post) {
    $exclude_ids[] = $hero_post->ID;
}

// Get secondary posts to also exclude
$secondary_args = array(
    'post_type'      => 'post',
    'posts_per_page' => 2,
    'post__not_in'   => $exclude_ids,
    'fields'         => 'ids',
);
if (function_exists('humanitarian_add_language_filter')) {
    $secondary_args = humanitarian_add_language_filter($secondary_args);
}
$secondary_query = new WP_Query($secondary_args);
$exclude_ids = array_merge($exclude_ids, $secondary_query->posts);
?>

<!-- Logo Demo Notice -->
<div style="background: #00203f; color: white; text-align: center; padding: 10px; font-family: 'Times New Roman', serif;">
    <strong>Logo Demo <?php echo $logo_number; ?></strong> -
    <?php for ($i = 1; $i <= 6; $i++): ?>
        <?php if ($i === $logo_number): ?>
            <span style="margin: 0 5px; opacity: 0.5;"><?php echo $i; ?></span>
        <?php else: ?>
            <a href="<?php echo esc_url(home_url('/logo-demo-' . $i . '/')); ?>" style="color: white; margin: 0 5px;"><?php echo $i; ?></a>
        <?php endif; ?>
    <?php endfor; ?>
</div>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container hero-section__inner">
        <?php get_template_part('template-parts/hero/hero', 'main'); ?>
        <?php get_template_part('template-parts/hero/hero', 'secondary'); ?>
    </div>
</section>

<!-- Featured Articles Section -->
<?php
$featured_query = humanitarian_get_featured_posts(4);
if ($featured_query->have_posts()) :
?>
<section class="featured-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-header__title"><?php esc_html_e('Featured Articles', 'humanitarian'); ?></h2>
        </div>
        <div class="card-grid card-grid--4">
            <?php
            while ($featured_query->have_posts()) :
                $featured_query->the_post();
                $exclude_ids[] = get_the_ID();
                get_template_part('template-parts/cards/card', 'featured');
            endwhile;
            wp_reset_postdata();
            ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Latest Articles Section -->
<section class="latest-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-header__title"><?php esc_html_e('Latest Articles', 'humanitarian'); ?></h2>
            <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="section-header__link">
                <?php esc_html_e('View All', 'humanitarian'); ?>
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
        <div class="card-grid card-grid--3">
            <?php
            $latest_args = array(
                'post_type'      => 'post',
                'posts_per_page' => 6,
                'post__not_in'   => $exclude_ids,
            );
            if (function_exists('humanitarian_add_language_filter')) {
                $latest_args = humanitarian_add_language_filter($latest_args);
            }
            $latest_query = new WP_Query($latest_args);

            if ($latest_query->have_posts()) :
                while ($latest_query->have_posts()) :
                    $latest_query->the_post();
                    get_template_part('template-parts/cards/card', 'standard');
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<?php get_template_part('template-parts/sections/section', 'newsletter'); ?>

<?php
get_footer();
