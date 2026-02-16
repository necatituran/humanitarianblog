<?php
/**
 * Template Name: Publications
 *
 * Publications page template with downloadable PDF documents
 * Uses Publications CPT for dynamic content
 *
 * @package HumanitarianBlog
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

get_header();

// Get publications from CPT
$publications_query = humanitarian_get_publications();
?>

<div class="publications-page">
    <div class="container">
        <!-- Page Header -->
        <header class="publications-page__header">
            <h1 class="publications-page__title"><?php the_title(); ?></h1>
            <?php if (has_excerpt()) : ?>
            <p class="publications-page__intro"><?php echo get_the_excerpt(); ?></p>
            <?php else : ?>
            <p class="publications-page__intro"><?php esc_html_e('Access our collection of publications, reports, and resources. All documents are available for free download.', 'humanitarian'); ?></p>
            <?php endif; ?>
        </header>

        <!-- Publications Content -->
        <div class="publications-page__content">
            <?php
            // Display page content if any
            while (have_posts()) :
                the_post();
                if (get_the_content()) :
            ?>
            <div class="publications-page__description entry-content">
                <?php the_content(); ?>
            </div>
            <?php
                endif;
            endwhile;
            ?>

            <!-- Publications List (One per row) -->
            <div class="publications-list">
                <?php if ($publications_query->have_posts()) : ?>
                    <?php while ($publications_query->have_posts()) : $publications_query->the_post();
                        $pdf_url = get_post_meta(get_the_ID(), '_publication_pdf_url', true);
                    ?>
                    <div class="publication-row">
                        <!-- Publication Image -->
                        <div class="publication-row__image">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('medium', array('class' => 'publication-row__img')); ?>
                            <?php else : ?>
                                <div class="publication-row__placeholder">
                                    <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                    </svg>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Publication Content -->
                        <div class="publication-row__content">
                            <h3 class="publication-row__title"><?php the_title(); ?></h3>
                            <?php if (has_excerpt()) : ?>
                            <p class="publication-row__description"><?php echo get_the_excerpt(); ?></p>
                            <?php elseif (get_the_content()) : ?>
                            <p class="publication-row__description"><?php echo wp_trim_words(get_the_content(), 30); ?></p>
                            <?php endif; ?>
                            <div class="publication-row__meta">
                                <span class="publication-row__date"><?php echo get_the_date(); ?></span>
                                <?php if ($pdf_url) : ?>
                                <span class="publication-row__type">PDF</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Download Button -->
                        <?php if ($pdf_url) : ?>
                        <a href="<?php echo esc_url($pdf_url); ?>" class="publication-row__download" download target="_blank">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            <span><?php esc_html_e('Download', 'humanitarian'); ?></span>
                        </a>
                        <?php endif; ?>
                    </div>
                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                <?php else : ?>
                    <!-- Fallback Demo Publications if no CPT posts -->
                    <div class="publication-row">
                        <div class="publication-row__image">
                            <div class="publication-row__placeholder">
                                <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="publication-row__content">
                            <h3 class="publication-row__title"><?php esc_html_e('Humanitarian Response Guidelines 2024', 'humanitarian'); ?></h3>
                            <p class="publication-row__description"><?php esc_html_e('Comprehensive guidelines for effective humanitarian response in crisis situations.', 'humanitarian'); ?></p>
                            <div class="publication-row__meta">
                                <span class="publication-row__date"><?php echo date_i18n(get_option('date_format')); ?></span>
                                <span class="publication-row__type">PDF</span>
                            </div>
                        </div>
                        <a href="#" class="publication-row__download">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            <span><?php esc_html_e('Download', 'humanitarian'); ?></span>
                        </a>
                    </div>

                    <div class="publication-row">
                        <div class="publication-row__image">
                            <div class="publication-row__placeholder">
                                <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="publication-row__content">
                            <h3 class="publication-row__title"><?php esc_html_e('Food Security Assessment Toolkit', 'humanitarian'); ?></h3>
                            <p class="publication-row__description"><?php esc_html_e('Tools and methodologies for assessing food security in emergency contexts.', 'humanitarian'); ?></p>
                            <div class="publication-row__meta">
                                <span class="publication-row__date"><?php echo date_i18n(get_option('date_format')); ?></span>
                                <span class="publication-row__type">PDF</span>
                            </div>
                        </div>
                        <a href="#" class="publication-row__download">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            <span><?php esc_html_e('Download', 'humanitarian'); ?></span>
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Info Note -->
            <div class="publications-page__note">
                <p><?php esc_html_e('All publications are freely available for non-commercial use. Please cite the source when using these materials.', 'humanitarian'); ?></p>
            </div>
        </div>
    </div>
</div>

<?php
get_footer();
?>
