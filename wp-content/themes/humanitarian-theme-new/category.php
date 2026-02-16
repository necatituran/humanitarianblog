<?php
/**
 * Category Template
 *
 * Displays category as a page with sub-tags and articles
 *
 * @package HumanitarianBlog
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

get_header();

$category = get_queried_object();
$category_slug = $category->slug;

// Define sub-tags (themes) for each category
$category_tags = array(
    'technical-guides' => array(
        'cash-assistance' => __('Cash Assistance', 'humanitarian'),
        'education-in-emergency' => __('Education in Emergency', 'humanitarian'),
        'health-and-nutrition' => __('Health and Nutrition in Emergency', 'humanitarian'),
        'finance-and-admin' => __('Finance and Admin', 'humanitarian'),
        'food-security' => __('Food Security and Livelihoods', 'humanitarian'),
        'logistics' => __('Logistics in Emergency', 'humanitarian'),
        'monitoring-evaluation' => __('Monitoring and Evaluation', 'humanitarian'),
        'peacebuilding' => __('Peacebuilding', 'humanitarian'),
        'pooled-funding' => __('Pooled Funding', 'humanitarian'),
        'proposal-development' => __('Proposal Development', 'humanitarian'),
        'cross-cutting' => __('Cross Cutting', 'humanitarian'),
        'displacement' => __('Displacement', 'humanitarian'),
        'youth-opportunities' => __('Youth and Opportunities', 'humanitarian'),
        'aid-reform' => __('Aid Reform', 'humanitarian'),
    ),
    'conflict' => array(
        'yemen' => __('Yemen', 'humanitarian'),
        'syria' => __('Syria', 'humanitarian'),
        'gaza' => __('Gaza', 'humanitarian'),
        'lebanon' => __('Lebanon', 'humanitarian'),
        'ukraine' => __('Ukraine', 'humanitarian'),
        'ethiopia' => __('Ethiopia', 'humanitarian'),
        'sudan' => __('Sudan', 'humanitarian'),
        'environment-conflict' => __('Environment and Conflict', 'humanitarian'),
    ),
    'aid-and-policy' => array(
        'localization' => __('Localization', 'humanitarian'),
        'sector-developments' => __('Sector Developments', 'humanitarian'),
        'policy-analysis' => __('Policy Analysis', 'humanitarian'),
        'humanitarian-reform' => __('Humanitarian Reform', 'humanitarian'),
    ),
    'stories-from-the-field' => array(
        'personal-stories' => __('Personal Stories', 'humanitarian'),
        'community-voices' => __('Community Voices', 'humanitarian'),
        'frontline-reports' => __('Frontline Reports', 'humanitarian'),
        'interviews' => __('Interviews', 'humanitarian'),
    ),
);

// Get tags for current category
$current_tags = isset($category_tags[$category_slug]) ? $category_tags[$category_slug] : array();

// Check for active tag filter
$active_tag = isset($_GET['tag']) ? sanitize_text_field($_GET['tag']) : '';
?>

<?php
// Banner images for each category
$category_banners = array(
    'technical-guides'     => 'Technical Guides.png',
    'conflict'             => 'Conflict1.png',
    'aid-and-policy'       => 'AidAndPolicy.png',
    'stories-from-the-field' => 'Stories From The Field.png',
);
$banner_image = isset($category_banners[$category_slug])
    ? get_template_directory_uri() . '/assets/images/banners/' . rawurlencode($category_banners[$category_slug])
    : '';
?>

<div class="category-page">

    <!-- Category Hero Banner -->
    <header class="category-page__header<?php echo $banner_image ? ' category-page__header--has-banner' : ''; ?>"
        <?php if ($banner_image) : ?>
            style="background-image: url('<?php echo esc_url($banner_image); ?>');"
        <?php endif; ?>>
        <div class="category-page__header-overlay">
            <div class="container">
                <h1 class="category-page__title"><?php single_cat_title(); ?></h1>
                <?php if (category_description()) : ?>
                    <div class="category-page__description">
                        <?php echo category_description(); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <div class="container">

        <?php if (!empty($current_tags)) : ?>
        <!-- Sub-Tags Navigation -->
        <nav class="category-page__tags">
            <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>"
               class="category-tag <?php echo empty($active_tag) ? 'active' : ''; ?>">
                <?php esc_html_e('All', 'humanitarian'); ?>
            </a>
            <?php foreach ($current_tags as $tag_slug => $tag_name) : ?>
                <a href="<?php echo esc_url(add_query_arg('tag', $tag_slug, get_category_link($category->term_id))); ?>"
                   class="category-tag category-tag--<?php echo esc_attr($tag_slug); ?> <?php echo $active_tag === $tag_slug ? 'active' : ''; ?>"
                   data-tag="<?php echo esc_attr($tag_slug); ?>">
                    <?php echo esc_html($tag_name); ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <?php endif; ?>

        <?php
        // Build query args
        $query_args = array(
            'post_type' => 'post',
            'posts_per_page' => 12,
            'paged' => get_query_var('paged') ? get_query_var('paged') : 1,
            'cat' => $category->term_id,
        );

        // Add tag filter if active
        if (!empty($active_tag)) {
            $query_args['tag'] = $active_tag;
        }

        // Add language filter
        if (function_exists('humanitarian_add_language_filter')) {
            $query_args = humanitarian_add_language_filter($query_args);
        }

        $category_query = new WP_Query($query_args);

        if ($category_query->have_posts()) :
        ?>

        <!-- Articles Grid -->
        <div class="category-page__grid">
            <?php
            while ($category_query->have_posts()) : $category_query->the_post();
                get_template_part('template-parts/cards/card', 'category');
            endwhile;
            ?>
        </div>

        <?php
        // Pagination
        $big = 999999999;
        echo '<nav class="category-page__pagination">';
        echo paginate_links(array(
            'base' => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
            'format' => '?paged=%#%',
            'current' => max(1, get_query_var('paged')),
            'total' => $category_query->max_num_pages,
            'prev_text' => '&larr; ' . __('Previous', 'humanitarian'),
            'next_text' => __('Next', 'humanitarian') . ' &rarr;',
        ));
        echo '</nav>';

        wp_reset_postdata();
        ?>

        <?php else : ?>

        <div class="category-page__empty">
            <p><?php esc_html_e('No articles found in this category.', 'humanitarian'); ?></p>
        </div>

        <?php endif; ?>

    </div>
</div>

<?php
get_footer();
?>
