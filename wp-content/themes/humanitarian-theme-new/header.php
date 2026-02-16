<?php
/**
 * Header Template
 *
 * @package HumanitarianBlog
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php if (is_single()) : ?>
<!-- Reading Progress Bar -->
<div class="reading-progress" id="readingProgress"></div>
<?php endif; ?>

<a class="skip-link screen-reader-text" href="#content">
    <?php esc_html_e('Skip to content', 'humanitarian'); ?>
</a>

<!-- Mobile Tagline Strip (visible only on mobile) -->
<div class="mobile-tagline-strip">
    <span class="mobile-tagline-strip__text">
        <?php echo esc_html(get_theme_mod('humanitarian_top_tagline', __('No news - knowledge from humanitarians to everyone', 'humanitarian'))); ?>
    </span>
</div>

<!-- Header - White/Bone background -->
<header id="header" class="site-header">
    <div class="container site-header__inner">
        <!-- Left: Menu Button + Search (mobile) + Tagline -->
        <div class="site-header__left">
            <!-- Mobile/Desktop Menu Button -->
            <button class="site-header__menu-btn" onclick="toggleMenu()" aria-label="<?php esc_attr_e('Open Menu', 'humanitarian'); ?>">
                <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <!-- Mobile Search Button (left-aligned, mobile only) -->
            <button class="header-search-mobile-left" aria-label="<?php esc_attr_e('Search', 'humanitarian'); ?>" onclick="toggleSearch()">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/>
                    <path stroke-linecap="round" d="m21 21-4.35-4.35"/>
                </svg>
            </button>

            <!-- Tagline (desktop only, moved to left) -->
            <span class="site-header__tagline">
                <?php echo esc_html(get_theme_mod('humanitarian_top_tagline', __('No news - knowledge from humanitarians to everyone', 'humanitarian'))); ?>
            </span>
        </div>

        <!-- Center: Logo -->
        <div class="site-header__center">
            <?php humanitarian_site_logo(); ?>
        </div>

        <!-- Right: Navigation Links + Language -->
        <div class="site-header__right">
            <!-- Nav row with links and login -->
            <div class="site-header__nav-row">
                <nav class="header-nav" aria-label="<?php esc_attr_e('Header Navigation', 'humanitarian'); ?>">
                    <a href="<?php echo esc_url(home_url('/about-us/')); ?>" class="header-nav__link"><?php esc_html_e('About Us', 'humanitarian'); ?></a>
                    <a href="<?php echo esc_url(home_url('/contact-us/')); ?>" class="header-nav__link"><?php esc_html_e('Contact', 'humanitarian'); ?></a>

                    <!-- Policies Dropdown -->
                    <div class="policies-dropdown">
                        <button type="button" class="policies-dropdown__toggle">
                            <span><?php esc_html_e('Policies', 'humanitarian'); ?></span>
                            <svg class="policies-dropdown__arrow" width="10" height="10" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19 9-7 7-7-7"/>
                            </svg>
                        </button>
                        <div class="policies-dropdown__menu">
                            <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>" class="policies-dropdown__item">
                                <?php esc_html_e('Privacy Policy', 'humanitarian'); ?>
                            </a>
                            <a href="<?php echo esc_url(home_url('/child-safeguarding-policy/')); ?>" class="policies-dropdown__item">
                                <?php esc_html_e('Child Safeguard Policy', 'humanitarian'); ?>
                            </a>
                            <a href="<?php echo esc_url(home_url('/content-usage/')); ?>" class="policies-dropdown__item">
                                <?php esc_html_e('Content Usage Policy', 'humanitarian'); ?>
                            </a>
                            <a href="<?php echo esc_url(home_url('/user-agreement/')); ?>" class="policies-dropdown__item">
                                <?php esc_html_e('User Agreement', 'humanitarian'); ?>
                            </a>
                        </div>
                    </div>

                    <a href="<?php echo esc_url(home_url('/publications/')); ?>" class="header-nav__link"><?php esc_html_e('Publications', 'humanitarian'); ?></a>
                </nav>

                <!-- Login Button -->
                <a href="<?php echo is_user_logged_in() ? esc_url(admin_url('profile.php')) : esc_url(wp_login_url(get_permalink())); ?>" class="header-login-btn">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                    </svg>
                    <span class="header-login-btn__text">
                    <?php
                    if (is_user_logged_in()) {
                        $current_user = wp_get_current_user();
                        echo esc_html($current_user->display_name);
                    } else {
                        esc_html_e('Login', 'humanitarian');
                    }
                    ?>
                    </span>
                </a>

                <!-- Language Dropdown (minimal) -->
                <?php
                $current_lang = function_exists('humanitarian_get_current_language') ? humanitarian_get_current_language() : 'en';
                $lang_labels = array('en' => 'EN', 'fr' => 'FR', 'ar' => 'AR');
                $current_label = isset($lang_labels[$current_lang]) ? $lang_labels[$current_lang] : 'EN';
                ?>
                <div class="language-dropdown language-dropdown--minimal">
                    <a href="<?php echo esc_url(add_query_arg('lang', 'en', home_url(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)))); ?>" class="language-dropdown__toggle">
                        <span class="language-dropdown__text"><?php echo esc_html($current_label); ?></span>
                        <svg class="language-dropdown__arrow" width="8" height="8" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19 9-7 7-7-7"/>
                        </svg>
                    </a>
                    <div class="language-dropdown__menu" role="menu">
                        <a href="<?php echo esc_url(add_query_arg('lang', 'en', home_url(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)))); ?>" class="language-dropdown__item<?php echo $current_lang === 'en' ? ' is-active' : ''; ?>">English</a>
                        <a href="<?php echo esc_url(add_query_arg('lang', 'fr', home_url(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)))); ?>" class="language-dropdown__item<?php echo $current_lang === 'fr' ? ' is-active' : ''; ?>">Français</a>
                        <a href="<?php echo esc_url(add_query_arg('lang', 'ar', home_url(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)))); ?>" class="language-dropdown__item<?php echo $current_lang === 'ar' ? ' is-active' : ''; ?>">العربية</a>
                    </div>
                </div>
            </div>

            <!-- Mobile Controls (visible only on mobile/tablet) -->
            <div class="site-header__mobile-controls">
                <!-- Mobile Search Button -->
                <button class="header-search-mobile" aria-label="<?php esc_attr_e('Search', 'humanitarian'); ?>" onclick="toggleSearch()">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <circle cx="11" cy="11" r="8"/>
                        <path stroke-linecap="round" d="m21 21-4.35-4.35"/>
                    </svg>
                </button>

                <!-- Mobile Login Button -->
                <a href="<?php echo is_user_logged_in() ? esc_url(admin_url('profile.php')) : esc_url(wp_login_url(get_permalink())); ?>" class="header-login-btn header-login-btn--mobile">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                    </svg>
                </a>

                <!-- Mobile Language Dropdown -->
                <div class="language-dropdown language-dropdown--mobile">
                    <button type="button" class="language-dropdown__toggle" onclick="this.parentElement.classList.toggle('open')" aria-label="<?php esc_attr_e('Select Language', 'humanitarian'); ?>">
                        <span class="language-dropdown__text"><?php echo esc_html($current_label); ?></span>
                        <svg class="language-dropdown__arrow" width="8" height="8" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19 9-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="language-dropdown__menu" role="menu">
                        <a href="<?php echo esc_url(add_query_arg('lang', 'en', home_url(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)))); ?>" class="language-dropdown__item<?php echo $current_lang === 'en' ? ' is-active' : ''; ?>">EN</a>
                        <a href="<?php echo esc_url(add_query_arg('lang', 'fr', home_url(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)))); ?>" class="language-dropdown__item<?php echo $current_lang === 'fr' ? ' is-active' : ''; ?>">FR</a>
                        <a href="<?php echo esc_url(add_query_arg('lang', 'ar', home_url(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)))); ?>" class="language-dropdown__item<?php echo $current_lang === 'ar' ? ' is-active' : ''; ?>">AR</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Navy Menu Bar - Category Navigation -->
<nav class="nav-bar" aria-label="<?php esc_attr_e('Main Category Navigation', 'humanitarian'); ?>">
    <div class="container nav-bar__inner">
        <?php
        if (has_nav_menu('primary')) {
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'container'      => false,
                'items_wrap'     => '<div class="nav-bar__links">%3$s</div>',
                'walker'         => new Humanitarian_NavBar_Walker(),
                'depth'          => 1,
            ));
        } else {
            // Default navigation - Main categories
            ?>
            <div class="nav-bar__links">
                <a href="<?php echo esc_url(home_url('/category/technical-guides/')); ?>" class="nav-bar__link"><?php esc_html_e('Technical Guides', 'humanitarian'); ?></a>
                <a href="<?php echo esc_url(home_url('/category/conflict/')); ?>" class="nav-bar__link"><?php esc_html_e('Conflict', 'humanitarian'); ?></a>
                <a href="<?php echo esc_url(home_url('/category/aid-and-policy/')); ?>" class="nav-bar__link"><?php esc_html_e('Aid and Policy', 'humanitarian'); ?></a>
                <a href="<?php echo esc_url(home_url('/category/stories-from-the-field/')); ?>" class="nav-bar__link"><?php esc_html_e('Stories from the Field', 'humanitarian'); ?></a>
            </div>
            <?php
        }
        ?>
        <!-- Search Button in Nav Bar -->
        <button class="nav-bar__search" aria-label="<?php esc_attr_e('Search', 'humanitarian'); ?>" onclick="toggleSearch()">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <circle cx="11" cy="11" r="8"/>
                <path stroke-linecap="round" d="m21 21-4.35-4.35"/>
            </svg>
        </button>
    </div>
</nav>

<!-- Left Slide-in Menu -->
<div id="menuOverlay" class="menu-slide">
    <div class="menu-slide__panel">
        <div class="menu-slide__header">
            <button class="menu-slide__close" onclick="toggleMenu()" aria-label="<?php esc_attr_e('Close Menu', 'humanitarian'); ?>">
                <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="menu-slide__content">
            <!-- All Menu Links -->
            <div class="menu-slide__links">
                <?php
                if (has_nav_menu('primary')) {
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'container'      => false,
                        'items_wrap'     => '%3$s',
                        'walker'         => new Humanitarian_SlideMenu_Walker(),
                        'depth'          => 1,
                    ));
                } else {
                    ?>
                    <a href="<?php echo esc_url(home_url('/category/technical-guides/')); ?>" class="menu-slide__link"><?php esc_html_e('Technical Guides', 'humanitarian'); ?></a>
                    <a href="<?php echo esc_url(home_url('/category/conflict/')); ?>" class="menu-slide__link"><?php esc_html_e('Conflict', 'humanitarian'); ?></a>
                    <a href="<?php echo esc_url(home_url('/category/aid-and-policy/')); ?>" class="menu-slide__link"><?php esc_html_e('Aid and Policy', 'humanitarian'); ?></a>
                    <a href="<?php echo esc_url(home_url('/category/stories-from-the-field/')); ?>" class="menu-slide__link"><?php esc_html_e('Stories from the Field', 'humanitarian'); ?></a>
                    <?php
                }
                ?>
                <a href="<?php echo esc_url(home_url('/about-us/')); ?>" class="menu-slide__link"><?php esc_html_e('About Us', 'humanitarian'); ?></a>
                <a href="<?php echo esc_url(home_url('/contact-us/')); ?>" class="menu-slide__link"><?php esc_html_e('Contact', 'humanitarian'); ?></a>
                <a href="<?php echo esc_url(home_url('/publications/')); ?>" class="menu-slide__link"><?php esc_html_e('Publications', 'humanitarian'); ?></a>

                <!-- Become an Author Button -->
                <a href="<?php echo esc_url(home_url('/about-us/#become-author')); ?>" class="menu-slide__link menu-slide__link--highlight"><?php esc_html_e('Become an Author', 'humanitarian'); ?></a>

                <!-- Policies Dropdown -->
                <div class="menu-slide__dropdown">
                    <button class="menu-slide__dropdown-toggle" onclick="toggleMenuDropdown(this)">
                        <?php esc_html_e('Policies', 'humanitarian'); ?>
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="menu-slide__dropdown-menu">
                        <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>" class="menu-slide__dropdown-item"><?php esc_html_e('Privacy Policy', 'humanitarian'); ?></a>
                        <a href="<?php echo esc_url(home_url('/cookie-policy/')); ?>" class="menu-slide__dropdown-item"><?php esc_html_e('Cookie Policy', 'humanitarian'); ?></a>
                        <a href="<?php echo esc_url(home_url('/content-usage-policy/')); ?>" class="menu-slide__dropdown-item"><?php esc_html_e('Content Usage Policy', 'humanitarian'); ?></a>
                        <a href="<?php echo esc_url(home_url('/child-safeguarding-policy/')); ?>" class="menu-slide__dropdown-item"><?php esc_html_e('Child Safeguarding Policy', 'humanitarian'); ?></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Search Overlay -->
<div id="searchOverlay" class="search-overlay">
    <button class="search-overlay__close" onclick="toggleSearch()" aria-label="<?php esc_attr_e('Close search', 'humanitarian'); ?>">
        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 6 6 18"></path>
            <path d="m6 6 12 12"></path>
        </svg>
    </button>
    <div class="search-overlay__inner">
        <?php get_search_form(); ?>
    </div>
</div>

<main id="content" class="site-main">
