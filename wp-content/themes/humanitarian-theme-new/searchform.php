<?php
/**
 * Custom Search Form Template with Category Filter
 *
 * @package HumanitarianBlog
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

$unique_id = wp_unique_id('search-form-');

// Get categories for filter
$search_categories = get_categories(array(
    'hide_empty' => true,
    'orderby'    => 'count',
    'order'      => 'DESC',
));
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <div class="search-form__wrapper">
        <label for="<?php echo esc_attr($unique_id); ?>" class="sr-only">
            <?php esc_html_e('Search for:', 'humanitarian'); ?>
        </label>
        <input
            type="search"
            id="<?php echo esc_attr($unique_id); ?>"
            class="search-form__input search-field"
            placeholder="<?php esc_attr_e('Search articles and pages...', 'humanitarian'); ?>"
            value="<?php echo get_search_query(); ?>"
            name="s"
            autocomplete="off"
        >

        <!-- Category Filter -->
        <?php if (!empty($search_categories)) : ?>
        <div class="search-filters">
            <select name="cat" class="search-filters__select search-filter-category" aria-label="<?php esc_attr_e('Filter by category', 'humanitarian'); ?>">
                <option value=""><?php esc_html_e('All Categories', 'humanitarian'); ?></option>
                <?php foreach ($search_categories as $cat) : ?>
                <option value="<?php echo esc_attr($cat->term_id); ?>">
                    <?php echo esc_html($cat->name); ?> (<?php echo esc_html($cat->count); ?>)
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php endif; ?>

        <button type="submit" class="search-form__submit">
            <?php esc_html_e('Search', 'humanitarian'); ?>
        </button>
        <!-- Live Search Results Container -->
        <div class="live-search-container"></div>
    </div>
</form>
