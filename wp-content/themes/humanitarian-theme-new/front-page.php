<?php
/**
 * Front Page Template
 *
 * The template for displaying the homepage.
 *
 * @package HumanitarianBlog
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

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
<section class="featured-articles">
    <div class="container">
        <div class="featured-articles__header">
            <h2 class="featured-articles__title"><?php esc_html_e('Featured Articles', 'humanitarian'); ?></h2>
            <div class="featured-articles__line"></div>
        </div>

        <div class="featured-articles__grid">
            <?php
            while ($featured_query->have_posts()) : $featured_query->the_post();
                // Add to exclude list
                $exclude_ids[] = get_the_ID();
                get_template_part('template-parts/cards/card', 'grid');
            endwhile;
            wp_reset_postdata();
            ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Recent Publications Section (8 posts, 2 rows) -->
<section class="recent-publications">
    <div class="container">
        <?php
        get_template_part('template-parts/sections/section', 'header', array(
            'title'     => __('Recent Publications', 'humanitarian'),
            'link_url'  => get_post_type_archive_link('post'),
            'link_text' => __('Browse Archives', 'humanitarian'),
        ));
        ?>

        <div class="recent-publications__grid">
            <?php
            $publications_args = array(
                'post_type'      => 'post',
                'posts_per_page' => 8,
                'post__not_in'   => $exclude_ids,
            );
            if (function_exists('humanitarian_add_language_filter')) {
                $publications_args = humanitarian_add_language_filter($publications_args);
            }
            $publications_query = new WP_Query($publications_args);

            if ($publications_query->have_posts()) :
                while ($publications_query->have_posts()) : $publications_query->the_post();
                    get_template_part('template-parts/cards/card', 'grid');
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>

        <!-- Mobile View All Link -->
        <div class="recent-publications__mobile-link">
            <a href="<?php echo esc_url(get_post_type_archive_link('post')); ?>">
                <?php esc_html_e('View All Stories', 'humanitarian'); ?>
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- In-Depth Analysis Section -->
<section class="analysis-section">
    <div class="container">
        <div class="analysis-section__header">
            <div>
                <span class="analysis-section__subtitle"><?php esc_html_e('Premium Reportage', 'humanitarian'); ?></span>
                <h2 class="analysis-section__title"><?php esc_html_e('In-Depth Analysis', 'humanitarian'); ?></h2>
            </div>
            <?php
            // Get the in-depth-analysis term link from article_type taxonomy
            $analysis_term = get_term_by('slug', 'in-depth-analysis', 'article_type');
            $analysis_link = $analysis_term ? get_term_link($analysis_term) : get_post_type_archive_link('post');
            ?>
            <a href="<?php echo esc_url($analysis_link); ?>" class="analysis-section__link">
                <?php esc_html_e('View All Reports', 'humanitarian'); ?>
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </a>
        </div>

        <div class="analysis-section__grid">
            <?php
            $analysis_query = humanitarian_get_analysis_posts(2);

            if ($analysis_query->have_posts()) :
                while ($analysis_query->have_posts()) : $analysis_query->the_post();
                    get_template_part('template-parts/cards/card', 'analysis');
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>
    </div>
</section>

<!-- Editors' Picks Section -->
<section class="editors-picks">
    <div class="container">
        <div class="editors-picks__header">
            <h2 class="editors-picks__title"><?php esc_html_e("Editors' Picks", 'humanitarian'); ?></h2>
            <div class="editors-picks__line"></div>
        </div>

        <div class="editors-picks__grid">
            <?php
            $picks_query = humanitarian_get_editors_picks(8);

            if ($picks_query->have_posts()) :
                while ($picks_query->have_posts()) : $picks_query->the_post();
                    get_template_part('template-parts/cards/card', 'picks');
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>
    </div>
</section>

<?php
get_footer();
?>
