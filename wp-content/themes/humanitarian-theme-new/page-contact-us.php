<?php
/**
 * Template Name: Contact Us
 * Template for the Contact Us page
 *
 * @package HumanitarianBlog
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<div class="page-contact">
    <div class="container">
        <!-- Page Header -->
        <header class="page-contact__header">
            <h1 class="page-contact__title"><?php esc_html_e('How are we doing? Let us know!', 'humanitarian'); ?></h1>
        </header>

        <div class="page-contact__grid">
            <!-- Left Column: Content -->
            <div class="page-contact__content">
                <div class="page-contact__intro">
                    <p><?php esc_html_e('At Humanitarian Blog, we are committed to transparency, accountability, and integrity in everything we do. We value feedback, concerns, and complaints from everyone we work with – including readers, community members, and partners.', 'humanitarian'); ?></p>
                    <p><?php esc_html_e('We try to provide as many ways as possible for our audience to get in touch with us. If you have a general comment, please use the form below. Alternatively, you have the following options:', 'humanitarian'); ?></p>
                </div>

                <div class="page-contact__info">
                    <!-- Editorial Contact -->
                    <div class="contact-info-item">
                        <div class="contact-info-item__icon">
                            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                            </svg>
                        </div>
                        <div class="contact-info-item__content">
                            <h3><?php esc_html_e('Content Tips & Submissions', 'humanitarian'); ?></h3>
                            <p><?php esc_html_e('Message the editors:', 'humanitarian'); ?></p>
                            <p><a href="mailto:editorial@humanitarianblog.org">editorial@humanitarianblog.org</a></p>
                            <p class="contact-info-item__links">
                                <a href="<?php echo esc_url(home_url('/guidelines-for-authors/')); ?>"><?php esc_html_e('See Guide for Authors (English)', 'humanitarian'); ?></a><br>
                                <a href="<?php echo esc_url(home_url('/guidelines-for-authors-ar/')); ?>"><?php esc_html_e('See Guide for Authors (Arabic)', 'humanitarian'); ?></a>
                            </p>
                        </div>
                    </div>

                    <!-- Factual Errors -->
                    <div class="contact-info-item">
                        <div class="contact-info-item__icon">
                            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <div class="contact-info-item__content">
                            <h3><?php esc_html_e('Did you spot a factual error?', 'humanitarian'); ?></h3>
                            <p><?php esc_html_e('Message the editors:', 'humanitarian'); ?></p>
                            <p><a href="mailto:editorial@humanitarianblog.org">editorial@humanitarianblog.org</a></p>
                            <p class="contact-info-item__note">
                                <?php esc_html_e('(Please include a link to the story and "factual error" in your subject line)', 'humanitarian'); ?>
                            </p>
                        </div>
                    </div>

                    <!-- Complaints & Feedback -->
                    <div class="contact-info-item">
                        <div class="contact-info-item__icon">
                            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                            </svg>
                        </div>
                        <div class="contact-info-item__content">
                            <h3><?php esc_html_e('Complaints and Feedback', 'humanitarian'); ?></h3>
                            <p><?php esc_html_e('When sending your feedback or complaint to:', 'humanitarian'); ?></p>
                            <p><a href="mailto:info@humanitarianblog.org">info@humanitarianblog.org</a></p>
                            <p class="contact-info-item__note">
                                <?php esc_html_e('Please include:', 'humanitarian'); ?>
                            </p>
                            <ul class="contact-info-item__list">
                                <li><?php esc_html_e('Your contact info (if you wish to receive a reply - anonymous messages accepted)', 'humanitarian'); ?></li>
                                <li><?php esc_html_e('A clear description of your concern – what happened, where, and when', 'humanitarian'); ?></li>
                                <li><?php esc_html_e('Any supporting information or evidence', 'humanitarian'); ?></li>
                                <li><?php esc_html_e('Your preferred outcome', 'humanitarian'); ?></li>
                            </ul>
                        </div>
                    </div>

                    <!-- What Happens Next -->
                    <div class="contact-info-item contact-info-item--highlight">
                        <div class="contact-info-item__icon">
                            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                        </div>
                        <div class="contact-info-item__content">
                            <h3><?php esc_html_e('What Will Happen Next', 'humanitarian'); ?></h3>
                            <ul class="contact-info-item__list">
                                <li><?php esc_html_e('Acknowledge receipt within 7 calendar days', 'humanitarian'); ?></li>
                                <li><?php esc_html_e('Review and investigate your case', 'humanitarian'); ?></li>
                                <li><?php esc_html_e('Provide a written decision within 30 calendar days', 'humanitarian'); ?></li>
                            </ul>
                        </div>
                    </div>

                    <!-- Technical Support -->
                    <div class="contact-info-item">
                        <div class="contact-info-item__icon">
                            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div class="contact-info-item__content">
                            <h3><?php esc_html_e('Technical Problems', 'humanitarian'); ?></h3>
                            <p><?php esc_html_e('Find our IT team:', 'humanitarian'); ?></p>
                            <p><a href="mailto:info@humanitarianblog.org">info@humanitarianblog.org</a></p>
                        </div>
                    </div>

                    <!-- Mailing Address -->
                    <div class="contact-info-item">
                        <div class="contact-info-item__icon">
                            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div class="contact-info-item__content">
                            <h3><?php esc_html_e('Write to Us', 'humanitarian'); ?></h3>
                            <address class="contact-info-item__address">
                                The Humanitarian Blog<br>
                                Cityflat, Geelen, Maastricht<br>
                                6165RC Maastricht<br>
                                The Netherlands
                            </address>
                        </div>
                    </div>

                    <!-- Policies -->
                    <div class="contact-info-item">
                        <div class="contact-info-item__icon">
                            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div class="contact-info-item__content">
                            <h3><?php esc_html_e('Our Policies', 'humanitarian'); ?></h3>
                            <p class="contact-info-item__links">
                                <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>"><?php esc_html_e('Privacy Policy', 'humanitarian'); ?></a><br>
                                <a href="<?php echo esc_url(home_url('/child-safeguarding-policy/')); ?>"><?php esc_html_e('Child Safeguarding Policy', 'humanitarian'); ?></a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Contact Form -->
            <div class="page-contact__form-wrapper">
                <div class="page-contact__form-box">
                    <h2><?php esc_html_e('Send us a Message', 'humanitarian'); ?></h2>
                    <p class="page-contact__form-intro"><?php esc_html_e('Have a general comment? Use this form to reach us directly.', 'humanitarian'); ?></p>
                    <?php
                    // Show success/error messages
                    if (function_exists('humanitarian_contact_form_messages')) {
                        humanitarian_contact_form_messages();
                    }

                    // Check for Contact Form 7
                    if (function_exists('wpcf7_contact_form')) {
                        $cf7 = get_posts([
                            'post_type' => 'wpcf7_contact_form',
                            'numberposts' => 1
                        ]);
                        if ($cf7) {
                            echo do_shortcode('[contact-form-7 id="' . $cf7[0]->ID . '"]');
                        } else {
                            humanitarian_contact_form();
                        }
                    } elseif (function_exists('wpforms_display')) {
                        echo do_shortcode('[wpforms id="contact"]');
                    } else {
                        humanitarian_contact_form();
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
get_footer();

/**
 * Default contact form HTML
 */
function humanitarian_contact_form() {
    ?>
    <form class="contact-form" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
        <input type="hidden" name="action" value="humanitarian_contact_form">
        <?php wp_nonce_field('humanitarian_contact', 'contact_nonce'); ?>

        <div class="form-group">
            <label for="contact_name"><?php esc_html_e('Your Name', 'humanitarian'); ?> <span class="required">*</span></label>
            <input type="text" id="contact_name" name="contact_name" required>
        </div>

        <div class="form-group">
            <label for="contact_email"><?php esc_html_e('Email Address', 'humanitarian'); ?> <span class="required">*</span></label>
            <input type="email" id="contact_email" name="contact_email" required>
        </div>

        <div class="form-group">
            <label for="contact_subject"><?php esc_html_e('Subject', 'humanitarian'); ?></label>
            <input type="text" id="contact_subject" name="contact_subject">
        </div>

        <div class="form-group">
            <label for="contact_message"><?php esc_html_e('Message', 'humanitarian'); ?> <span class="required">*</span></label>
            <textarea id="contact_message" name="contact_message" rows="5" required></textarea>
        </div>

        <button type="submit" class="contact-form__submit">
            <?php esc_html_e('Send Message', 'humanitarian'); ?>
        </button>
    </form>
    <?php
}
?>
