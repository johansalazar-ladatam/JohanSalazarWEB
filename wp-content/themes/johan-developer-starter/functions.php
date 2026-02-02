<?php
/**
 * Johan Developer Starter Theme Functions
 * @package Johan_Developer_Starter
 */

if (!defined('ABSPATH')) exit;

define('JOHAN_THEME_VERSION', '1.0.0');
define('JOHAN_THEME_URI', get_template_directory_uri());

/**
 * Theme Setup
 */
function johan_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption']);
    add_theme_support('custom-logo', ['height' => 100, 'width' => 300, 'flex-height' => true, 'flex-width' => true]);
    add_theme_support('automatic-feed-links');
    add_theme_support('responsive-embeds');
    
    register_nav_menus([
        'primary' => 'Menú Principal',
        'footer' => 'Menú Footer'
    ]);
    
    add_image_size('johan-card', 600, 400, true);
    add_image_size('johan-hero', 1920, 1080, true);
}
add_action('after_setup_theme', 'johan_setup');

/**
 * Enqueue Scripts & Styles
 */
function johan_scripts() {
    // Google Fonts
    wp_enqueue_style('johan-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;700&family=Space+Grotesk:wght@400;500;600;700&display=swap', [], null);
    
    // Theme Stylesheet
    wp_enqueue_style('johan-style', get_stylesheet_uri(), [], JOHAN_THEME_VERSION);
    
    // Theme JavaScript
    wp_enqueue_script('johan-main', JOHAN_THEME_URI . '/assets/js/main.js', [], JOHAN_THEME_VERSION, true);
    
    // Localize script
    wp_localize_script('johan-main', 'johanData', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'siteUrl' => home_url(),
    ]);
}
add_action('wp_enqueue_scripts', 'johan_scripts');

/**
 * Social Links
 */
function johan_social_links() {
    return [
        'tiktok' => [
            'url' => 'https://www.tiktok.com/@_johansalazar/',
            'icon' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/></svg>',
            'label' => 'TikTok'
        ],
        'instagram' => [
            'url' => 'https://www.instagram.com/_johansalazar/',
            'icon' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c2.717 0 3.056.01 4.122.06 1.065.05 1.79.217 2.428.465.66.254 1.216.598 1.772 1.153a4.908 4.908 0 0 1 1.153 1.772c.247.637.415 1.363.465 2.428.047 1.066.06 1.405.06 4.122 0 2.717-.01 3.056-.06 4.122-.05 1.065-.218 1.79-.465 2.428a4.883 4.883 0 0 1-1.153 1.772 4.915 4.915 0 0 1-1.772 1.153c-.637.247-1.363.415-2.428.465-1.066.047-1.405.06-4.122.06-2.717 0-3.056-.01-4.122-.06-1.065-.05-1.79-.218-2.428-.465a4.89 4.89 0 0 1-1.772-1.153 4.904 4.904 0 0 1-1.153-1.772c-.248-.637-.415-1.363-.465-2.428C2.013 15.056 2 14.717 2 12c0-2.717.01-3.056.06-4.122.05-1.066.217-1.79.465-2.428a4.88 4.88 0 0 1 1.153-1.772A4.897 4.897 0 0 1 5.45 2.525c.638-.248 1.362-.415 2.428-.465C8.944 2.013 9.283 2 12 2zm0 5a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm6.5-.25a1.25 1.25 0 0 0-2.5 0 1.25 1.25 0 0 0 2.5 0zM12 9a3 3 0 1 1 0 6 3 3 0 0 1 0-6z"/></svg>',
            'label' => 'Instagram'
        ],
        'twitter' => [
            'url' => 'https://x.com/_Johansalazar',
            'icon' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>',
            'label' => 'X (Twitter)'
        ],
        'linkedin' => [
            'url' => 'https://www.linkedin.com/in/johan-salazar/',
            'icon' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M20.5 2h-17A1.5 1.5 0 002 3.5v17A1.5 1.5 0 003.5 22h17a1.5 1.5 0 001.5-1.5v-17A1.5 1.5 0 0020.5 2zM8 19H5v-9h3zM6.5 8.25A1.75 1.75 0 118.3 6.5a1.78 1.78 0 01-1.8 1.75zM19 19h-3v-4.74c0-1.42-.6-1.93-1.38-1.93A1.74 1.74 0 0013 14.19a.66.66 0 000 .14V19h-3v-9h2.9v1.3a3.11 3.11 0 012.7-1.4c1.55 0 3.36.86 3.36 3.66z"/></svg>',
            'label' => 'LinkedIn'
        ],
        'email' => [
            'url' => 'mailto:johan@ladatam.com',
            'icon' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>',
            'label' => 'Email'
        ],
    ];
}

/**
 * Display Social Links
 */
function johan_display_social($class = 'social-links') {
    $links = johan_social_links();
    echo '<div class="' . esc_attr($class) . '">';
    foreach ($links as $key => $social) {
        printf(
            '<a href="%s" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="%s">%s</a>',
            esc_url($social['url']),
            esc_attr($social['label']),
            $social['icon']
        );
    }
    echo '</div>';
}

/**
 * Custom Body Classes
 */
function johan_body_classes($classes) {
    if (is_front_page()) {
        $classes[] = 'home-page';
    }
    return $classes;
}
add_filter('body_class', 'johan_body_classes');
