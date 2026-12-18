<?php
/**
 * Asset Management - Scripts & Styles Enqueue
 *
 * Handles theme asset loading with:
 * - Conditional loading
 * - Dependency management
 * - Performance optimization
 * - Resource hints
 * - Auto-detection of production/development mode
 *
 * UPDATED: Quick View functionality removed completely (script, style,
 * and localization no longer enqueued).
 *
 * @package AAAPOS
 * @since 1.0.0
 */

if (!defined("ABSPATH")) {
    exit();
}

/**
 * Check if we're in production mode (minified files exist)
 * 
 * @return bool True if production files exist
 */
function mr_is_production_mode() {
    // FORCE DEVELOPMENT MODE - Always return false
    // Change this to true if you ever build minified files
    return false;
    
    /* Original code - commented out
    static $is_production = null;
    
    if ($is_production === null) {
        $is_production = file_exists(get_template_directory() . '/assets/css/dist/main.min.css') && 
                        file_exists(get_template_directory() . '/assets/js/dist/bundle.min.js');
    }
    
    return $is_production;
    */
}

/**
 * Enqueue theme styles
 */
function mr_enqueue_styles()
{
    $is_production = mr_is_production_mode();

    if ($is_production) {
        // PRODUCTION MODE - Load single minified CSS file
        wp_enqueue_style(
            "mr-main",
            MR_THEME_URI . "/assets/css/dist/main.min.css",
            [],
            MR_THEME_VERSION,
        );
    } else {
        // DEVELOPMENT MODE - Load individual CSS files
        
        // CSS variables & base (highest priority)
        wp_enqueue_style(
            "mr-variables",
            MR_THEME_URI . "/assets/css/core/variables.css",
            [],
            MR_THEME_VERSION,
        );

        wp_enqueue_style(
            "mr-base",
            MR_THEME_URI . "/assets/css/core/base.css",
            ["mr-variables"],
            MR_THEME_VERSION,
        );

        // Layout system
        wp_enqueue_style(
            "mr-layout",
            MR_THEME_URI . "/assets/css/core/layout.css",
            ["mr-base"],
            MR_THEME_VERSION,
        );

        // Component styles
        wp_enqueue_style(
            "mr-components",
            MR_THEME_URI . "/assets/css/main.css",
            ["mr-layout"],
            MR_THEME_VERSION,
        );

        // Animation styles
        wp_enqueue_style(
            "mr-animations",
            MR_THEME_URI . "/assets/css/core/animations.css",
            ["mr-components"],
            MR_THEME_VERSION,
        );

        // Responsive styles (load last)
        wp_enqueue_style(
            "mr-responsive",
            MR_THEME_URI . "/assets/css/core/responsive.css",
            ["mr-animations"],
            MR_THEME_VERSION,
        );
    }

    // ALWAYS LOAD THESE (Both modes) - Not in main.css
    
    // Featured products (standalone)
    wp_enqueue_style(
        "mr-featured-products",
        MR_THEME_URI . "/assets/css/components/featured-products.css",
        $is_production ? ["mr-main"] : ["mr-components"],
        MR_THEME_VERSION,
    );

    // Search results styles
    wp_enqueue_style(
        "mr-search-results",
        MR_THEME_URI . "/assets/css/components/search.css",
        $is_production ? ["mr-main"] : ["mr-components"],
        MR_THEME_VERSION,
    );

    // Cart Confirmation Modal CSS
    wp_enqueue_style(
        "cart-confirm-modal",
        get_template_directory_uri() . "/assets/css/components/cart/cart-confirm-modal.css",
        [],
        MR_THEME_VERSION,
    );

    // Breadcrumb component styles
    wp_enqueue_style(
        "mr-breadcrumb-shop",
        MR_THEME_URI . "/assets/css/components/breadcrumb-shop.css",
        $is_production ? ["mr-main"] : ["mr-components"],
        MR_THEME_VERSION,
    );

    // Cart Notifications CSS
    wp_enqueue_style(
        "aaapos-cart-notifications",
        MR_THEME_URI . "/assets/css/components/cart/cart-notifications.css",
        [],
        MR_THEME_VERSION,
    );

    // Checkout styles - ONLY on checkout page
    if (is_checkout()) {
        wp_enqueue_style(
            "checkout-main",
            get_template_directory_uri() .
                "/assets/css/components/cart/checkout-main.css",
            [],
            MR_THEME_VERSION,
        );

        wp_enqueue_style(
            "checkout-form",
            get_template_directory_uri() .
                "/assets/css/components/cart/checkout-form.css",
            ["checkout-main"],
            MR_THEME_VERSION,
        );
        
        wp_enqueue_style(
            "checkout-review",
            get_template_directory_uri() .
                "/assets/css/components/cart/checkout-review.css",
            ["checkout-form"],
            MR_THEME_VERSION,
        );

        wp_enqueue_style(
            "aaapos-checkout-progress",
            get_template_directory_uri() .
                "/assets/css/components/cart/checkout-progress.css",
            [],
            MR_THEME_VERSION,
        );
    }

    // Order Received Page
    if (is_order_received_page()) {
        wp_enqueue_style(
            "aaapos-order-received",
            get_template_directory_uri() .
                "/assets/css/components/cart/order-received.css",
            [],
            MR_THEME_VERSION,
        );
    }

    // Archive blog styles
    wp_enqueue_style(
        "aaapos-archive-blog",
        get_template_directory_uri() . "/assets/css/components/archive-blog.css",
        $is_production ? ["mr-main"] : ["mr-components"],
        MR_THEME_VERSION,
    );

    // Category cards styles
    wp_enqueue_style(
        "aaapos-categories",
        get_template_directory_uri() .
            "/assets/css/components/categories-shop.css",
        $is_production ? ["mr-main"] : ["mr-components"],
        MR_THEME_VERSION,
    );

    // Brands section styles
    wp_enqueue_style(
        "aaapos-brands",
        get_template_directory_uri() . "/assets/css/components/Brands.css",
        $is_production ? ["mr-main"] : ["mr-components"],
        MR_THEME_VERSION,
    );

    // Special Deals / Offers Section - Homepage only
    if (is_front_page() || is_page_template('page-templates/homepage.php')) {
        wp_enqueue_style(
            'aaapos-deals-offers',
            get_template_directory_uri() . '/assets/css/components/deals-offers.css',
            $is_production ? ['mr-main'] : ['mr-components'],
            MR_THEME_VERSION
        );
    }

    // 404 Page styles
    if (is_404()) {
        wp_enqueue_style(
            "macedon-ranges-404",
            get_template_directory_uri() . "/assets/css/pages/404.css",
            [],
            MR_THEME_VERSION,
        );
    }

    // Variation Alert styles
    wp_enqueue_style(
    'aaapos-variation-alert',
    get_template_directory_uri() . '/assets/css/components/product/variation-alert.css',
    array(),
    '1.0.0'
);


wp_enqueue_script(
    'aaapos-variation-alert',
    get_template_directory_uri() . '/assets/js/woocommerce/variation-alert.js',
    array('jquery'),
    '1.0.0',
    true
);

// Header Search Collapse (shrinks the navbar search bar to an icon when space is tight)
wp_enqueue_script('aaapos-header-search-collapse', get_template_directory_uri() . '/assets/js/header/header-search-collapse.js', array(), AAAPOS_VERSION, true);

// Shared open/close animation helper (pairs with assets/css/components/ui-pop.css)
wp_enqueue_script('aaapos-ui-pop', get_template_directory_uri() . '/assets/js/core/ui-pop.js', array(), AAAPOS_VERSION, true);

// Header Search Modal
wp_enqueue_script('aaapos-search-modal', get_template_directory_uri() . '/assets/js/header/search-modal.js', array('aaapos-ui-pop'), AAAPOS_VERSION, true);

    // Main theme stylesheet (for theme metadata)
    wp_enqueue_style("mr-style", get_stylesheet_uri(), [], MR_THEME_VERSION);

    // RTL support
    if (is_rtl()) {
        wp_enqueue_style(
            "mr-rtl",
            MR_THEME_URI . "/rtl.css",
            ["mr-style"],
            MR_THEME_VERSION,
        );
    }
}
add_action("wp_enqueue_scripts", "mr_enqueue_styles", 10);

/**
 * Enqueue hero video script for single WebM video
 */
function mr_enqueue_hero_video_script()
{
    // Check if hero is shown and in video mode
    if (
        get_theme_mod("show_hero", true) &&
        get_theme_mod("hero_media_type", "image") === "video"
    ) {
        $video_id = get_theme_mod("hero_video_webm", "");

        if ($video_id && !mr_is_production_mode()) {
            wp_enqueue_script(
                "mr-hero-video",
                get_template_directory_uri() . "/assets/js/hero/hero-video.js",
                ["jquery"],
                MR_THEME_VERSION,
                true,
            );
        }
    }
}
add_action("wp_enqueue_scripts", "mr_enqueue_hero_video_script", 20);

/**
 * Enqueue theme scripts
 */
function mr_enqueue_scripts()
{
    $is_production = mr_is_production_mode();

    if ($is_production) {
        // PRODUCTION MODE - Load single minified JS bundle
        wp_enqueue_script(
            "mr-bundle",
            MR_THEME_URI . "/assets/js/dist/bundle.min.js",
            ["jquery"],
            MR_THEME_VERSION,
            true,
        );

        // Localize the bundle with all necessary data
        wp_localize_script("mr-bundle", "mrTheme", [
            "ajaxUrl" => admin_url("admin-ajax.php"),
            "nonce" => wp_create_nonce("mr_nonce"),
            "homeUrl" => esc_url(home_url("/")),
            "themeUrl" => MR_THEME_URI,
            "isRTL" => is_rtl(),
            "isMobile" => wp_is_mobile(),
            "animationEnabled" => get_theme_mod("mr_enable_animations", true),
            "animationSpeed" => get_theme_mod("mr_animation_speed", "normal"),
            "i18n" => [
                "loading" => esc_html__("Loading...", "aaapos-prime"),
                "error" => esc_html__("An error occurred", "aaapos-prime"),
                "close" => esc_html__("Close", "aaapos-prime"),
                "search" => esc_html__("Search", "aaapos-prime"),
                "noResults" => esc_html__("No results found", "aaapos-prime"),
            ],
        ]);

        // Navigation localization
        if (has_nav_menu("primary") || has_nav_menu("mobile")) {
            wp_localize_script("mr-bundle", "mrNav", [
                "ajax_url" => admin_url("admin-ajax.php"),
                "nonce" => wp_create_nonce("mr_cart_nonce"),
            ]);
        }

        // WooCommerce localizations
        if (class_exists("WooCommerce")) {
            wp_localize_script("mr-bundle", "mr_ajax", [
                "url" => admin_url("admin-ajax.php"),
                "ajax_url" => admin_url("admin-ajax.php"),
                "wc_ajax_url" => WC_AJAX::get_endpoint("%%endpoint%%"),
                "nonce" => wp_create_nonce("mr_nonce"),
                "cart_nonce" => wp_create_nonce("mr_cart_nonce"),
            ]);
        }

    } else {
        // DEVELOPMENT MODE - Load individual JS files
        
        // Core theme JavaScript (defer, footer)
        wp_enqueue_script(
            "mr-theme",
            MR_THEME_URI . "/assets/js/core/theme.js",
            [],
            MR_THEME_VERSION,
            true,
        );

        // Navigation
        if (has_nav_menu("primary") || has_nav_menu("mobile")) {
            wp_enqueue_script(
                "mr-navigation",
                MR_THEME_URI . "/assets/js/core/navigation.js",
                ["mr-theme"],
                MR_THEME_VERSION,
                true,
            );

            // Localize navigation script for AJAX
            wp_localize_script("mr-navigation", "mrNav", [
                "ajax_url" => admin_url("admin-ajax.php"),
                "nonce" => wp_create_nonce("mr_cart_nonce"),
            ]);
        }

        wp_enqueue_script(
    'aaapos-header-dropdowns',
    get_template_directory_uri() . '/assets/js/header/header-dropdowns.js',
    [],
    AAAPOS_VERSION,
    true
);

// Logo scale Preview
wp_enqueue_script(
    'aaapos-logo-scale-preview',
    get_template_directory_uri() . '/assets/js/customizer/logo-scale-preview.js',
    [],
    AAAPOS_VERSION,
    true
);

        // Animations
        wp_enqueue_script(
            "mr-animations",
            MR_THEME_URI . "/assets/js/core/animations.js",
            ["mr-theme"],
            MR_THEME_VERSION,
            true,
        );

// Hero Scripts - Background Slider + Product Carousel
if (is_front_page() || is_page_template("page-templates/homepage.php")) {
    // Background image slideshow
    wp_enqueue_script(
        "mr-slider",
        MR_THEME_URI . "/assets/js/hero/slider.js",
        ["mr-theme"],
        MR_THEME_VERSION,
        true,
    );
    
    // Product carousel animation
    wp_enqueue_script(
        "aaapos-hero-enhanced",
        MR_THEME_URI . "/assets/js/hero/hero-enhanced.js",
        [], // No dependencies - pure vanilla JS
        MR_THEME_VERSION,
        true,
    );
}

        // Modal (conditional)
        if (is_search() || is_singular()) {
            wp_enqueue_script(
                "mr-modal",
                MR_THEME_URI . "/assets/js/core/modal.js",
                ["mr-theme"],
                MR_THEME_VERSION,
                true,
            );
        }

        // Footer scripts (conditional)
        if (
            is_active_sidebar("footer-1") ||
            is_active_sidebar("footer-2") ||
            is_active_sidebar("footer-3")
        ) {
            wp_enqueue_script(
                "mr-footer",
                MR_THEME_URI . "/assets/js/core/footer.js",
                ["mr-theme"],
                MR_THEME_VERSION,
                true,
            );
        }

        // WooCommerce scripts (conditional)
        if (class_exists("WooCommerce")) {
            // Header scroll effects
            wp_enqueue_script(
                "mr-header-scroll",
                MR_THEME_URI . "/assets/js/header/header-scroll.js",
                ["mr-theme"],
                MR_THEME_VERSION,
                true,
            );

            // WooCommerce enhancements
            wp_enqueue_script(
                "mr-woocommerce",
                MR_THEME_URI . "/assets/js/woocommerce/woocommerce.js",
                ["mr-animations", "jquery"],
                MR_THEME_VERSION,
                true,
            );

            // Cart scripts
            wp_enqueue_script(
                "mr-cart",
                MR_THEME_URI . "/assets/js/woocommerce/cart.js",
                ["mr-woocommerce", "jquery"],
                MR_THEME_VERSION,
                true,
            );

            // SINGLE PRODUCT PAGE - Modern variation swatches
            if (is_product()) {
                wp_enqueue_script(
                    "mr-variation-swatches",
                    MR_THEME_URI . "/assets/js/woocommerce/variation-swatches.js",
                    ["jquery", "wc-add-to-cart-variation"],
                    MR_THEME_VERSION,
                    true,
                );

                wp_enqueue_script(
                    "mr-quantity-selector",
                    MR_THEME_URI . "/assets/js/woocommerce/quantity-selector.js",
                    ["jquery"],
                    MR_THEME_VERSION,
                    true,
                );

                // Product tabs: sliding pill + smooth panel height
                wp_enqueue_script(
                    "aaapos-product-tabs",
                    MR_THEME_URI . "/assets/js/woocommerce/product-tabs.js",
                    [],
                    MR_THEME_VERSION,
                    true,
                );
            }

            // Shop column toggle
            if (is_shop() || is_product_category() || is_product_tag()) {
                wp_enqueue_script(
                    "aaapos-shop-column-toggle",
                    get_template_directory_uri() .
                        "/assets/js/woocommerce/shop-column-toggle.js",
                    ["jquery"],
                    MR_THEME_VERSION,
                    true,
                );
            }

            // Product Share - ONLY on single product pages
if (is_product()) {
    wp_enqueue_script(
        'aaapos-product-share',
        get_template_directory_uri() . '/assets/js/woocommerce/product-share.js',
        array('jquery'),
        MR_THEME_VERSION,
        true
    );

}

    // Shop heading search bar + filter dropdown (price range, sort by)
    if (is_shop() || is_product_category()) {
        wp_enqueue_style(
            "aaapos-shop-heading",
            get_template_directory_uri() .
                "/assets/css/components/shop-heading.css",
            ["aaapos-woocommerce-base"],
            AAAPOS_VERSION . "." . time(),
            "all",
        );
    }

// Cart styles - ONLY on cart page
if (is_cart()) {
    wp_enqueue_style(
        'mr-cart-main',
        get_template_directory_uri() . '/assets/css/components/cart/cart-main.css',
        $is_production ? ['mr-main'] : ['mr-components'],
        MR_THEME_VERSION,
    );
}

/**
 * Enqueue Checkout Shipping Visibility Handler
 */
function aaapos_enqueue_checkout_shipping_handler() {
    // Only on checkout page
    if (is_checkout() && !is_order_received_page()) {
        wp_enqueue_script(
            'aaapos-checkout-shipping-visibility',
            get_template_directory_uri() . '/assets/js/woocommerce/checkout-shipping.js',
            array('jquery', 'wc-checkout'),
            AAAPOS_VERSION,
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'aaapos_enqueue_checkout_shipping_handler', 1001);
            // Localize for cart.js and woocommerce.js
            wp_localize_script("mr-cart", "mr_ajax", [
                "url" => admin_url("admin-ajax.php"),
                "ajax_url" => admin_url("admin-ajax.php"),
                "wc_ajax_url" => WC_AJAX::get_endpoint("%%endpoint%%"),
                "nonce" => wp_create_nonce("mr_nonce"),
                "cart_nonce" => wp_create_nonce("mr_cart_nonce"),
            ]);
        }

        // Localize script for AJAX & global settings
        wp_localize_script("mr-theme", "mrTheme", [
            "ajaxUrl" => admin_url("admin-ajax.php"),
            "nonce" => wp_create_nonce("mr_nonce"),
            "homeUrl" => esc_url(home_url("/")),
            "themeUrl" => MR_THEME_URI,
            "isRTL" => is_rtl(),
            "isMobile" => wp_is_mobile(),
            "animationEnabled" => get_theme_mod("mr_enable_animations", true),
            "animationSpeed" => get_theme_mod("mr_animation_speed", "normal"),
            "i18n" => [
                "loading" => esc_html__("Loading...", "aaapos-prime"),
                "error" => esc_html__("An error occurred", "aaapos-prime"),
                "close" => esc_html__("Close", "aaapos-prime"),
                "search" => esc_html__("Search", "aaapos-prime"),
                "noResults" => esc_html__("No results found", "aaapos-prime"),
            ],
        ]);
    }

    // ALWAYS LOAD THESE (Not in bundle) - Both dev and production
    
    // Cart Confirmation Modal - Standalone
    wp_enqueue_script(
        "cart-confirm-modal",
        get_template_directory_uri() . "/assets/js/woocommerce/cart-confirm-modal.js",
        [],
        MR_THEME_VERSION,
        true,
    );

    // Deals Rotation Script - ALWAYS LOAD (Both production and development)
if (is_front_page()) {
    wp_enqueue_script(
        'aaapos-deals-rotation',
        get_template_directory_uri() . '/assets/js/components/deals-rotation.js',
        array(), // REMOVE jQuery dependency - script is vanilla JS
        MR_THEME_VERSION,
        true // Load in footer
    );
}

    // Cart Notifications - Standalone
    if (
        is_shop() ||
        is_product_category() ||
        is_product_tag() ||
        is_product() ||
        is_search() ||
        is_front_page() ||
        is_page() ||
        is_singular()
    ) {
        wp_enqueue_script(
            "aaapos-cart-notifications",
            MR_THEME_URI . "/assets/js/woocommerce/cart-notifications.js",
            ["jquery"],
            MR_THEME_VERSION,
            true,
        );
    }

    // Checkout scripts - ONLY on checkout page (Not in bundle)
    if (is_checkout() && !is_order_received_page()) {
        wp_enqueue_script(
            "aaapos-checkout",
            get_template_directory_uri() . "/assets/js/woocommerce/checkout.js",
            ["jquery", "wc-checkout"],
            MR_THEME_VERSION,
            true,
        );
    }

    // Comment reply script (conditional)
    if (is_singular() && comments_open() && get_option("thread_comments")) {
        wp_enqueue_script("comment-reply");
    }
}
add_action("wp_enqueue_scripts", "mr_enqueue_scripts", 20);

/**
 * Enqueue customizer live preview script
 * NOTE: This should NEVER be in the bundle
 */
function mr_customizer_live_preview()
{
    wp_enqueue_script(
        "mr-customizer-preview",
        get_template_directory_uri() . "/assets/js/customizer/customizer-preview.js",
        ["customize-preview"],
        MR_THEME_VERSION,
        true,
    );
}
add_action("customize_preview_init", "mr_customizer_live_preview");

/**
 * Resource hints for performance
 */
function mr_resource_hints($urls, $relation_type)
{
    if ("preconnect" === $relation_type) {
        // Preconnect to Google Fonts
        $urls[] = [
            "href" => "https://fonts.googleapis.com",
            "crossorigin",
        ];
        $urls[] = [
            "href" => "https://fonts.gstatic.com",
            "crossorigin",
        ];
    }

    if ("dns-prefetch" === $relation_type) {
        // DNS prefetch for external resources
        $urls[] = "https://www.google-analytics.com";
        $urls[] = "https://www.googletagmanager.com";
    }

    return $urls;
}
add_filter("wp_resource_hints", "mr_resource_hints", 10, 2);

function aaapos_customizer_controls_assets()
{
    // Add custom CSS for the customizer panel if needed
    wp_add_inline_style(
        "customize-controls",
        '
        .customize-control-color .wp-color-result {
            border-radius: 4px;
        }
        
        #accordion-panel-aaapos_colors_panel .accordion-section {
            border-left: 3px solid #0ea5e9;
        }
        
        .customize-control-color .customize-control-title {
            font-weight: 600;
        }
    ',
    );
}
add_action(
    "customize_controls_enqueue_scripts",
    "aaapos_customizer_controls_assets",
);

/**
 * Enqueue Google Fonts with optimal loading
 */
function mr_enqueue_google_fonts()
{
    // Get font choices from customizer
    $heading_font = get_theme_mod("heading_font_family", "Montserrat");
    $body_font = get_theme_mod("body_font_family", "Inter");
    $accent_font = get_theme_mod("accent_font_family", "Playfair Display");
    
    // Check if custom fonts are uploaded (if yes, skip Google Fonts for those)
    $heading_custom = get_theme_mod("heading_font_custom_woff", "");
    $body_custom = get_theme_mod("body_font_custom_woff", "");

    // List of Google Fonts (don't load system fonts)
    $google_fonts_list = array(
        'Inter', 'Roboto', 'Open Sans', 'Lato', 'Montserrat', 'Poppins',
        'Raleway', 'Nunito', 'Work Sans', 'Ubuntu', 'PT Sans', 'Source Sans Pro',
        'Noto Sans', 'Playfair Display', 'Merriweather', 'Lora', 'PT Serif',
        'Crimson Text', 'EB Garamond', 'Libre Baskerville', 'Bitter',
        'Bebas Neue', 'Oswald', 'Abril Fatface', 'Pacifico', 'Comfortaa', 'Righteous'
    );

    // Build font families array
    $font_families = array();
    
    // Heading font
    if (!$heading_custom && in_array($heading_font, $google_fonts_list)) {
        $font_families[] = str_replace(' ', '+', $heading_font) . ':wght@300;400;500;600;700;800;900';
    }
    
    // Body font (avoid duplicates)
    if (!$body_custom && in_array($body_font, $google_fonts_list)) {
        $font_key = str_replace(' ', '+', $body_font) . ':wght@300;400;500;600;700;800;900';
        if (!in_array($font_key, $font_families)) {
            $font_families[] = $font_key;
        }
    }
    
    // Accent font (avoid duplicates)
    if (in_array($accent_font, $google_fonts_list)) {
        $font_key = str_replace(' ', '+', $accent_font) . ':wght@300;400;500;600;700;800;900';
        if (!in_array($font_key, $font_families)) {
            $font_families[] = $font_key;
        }
    }

    // Only load if we have fonts to load
    if (!empty($font_families)) {
        $fonts_url = 'https://fonts.googleapis.com/css2?family=' . implode('&family=', $font_families) . '&display=swap';
        wp_enqueue_style('aaapos-google-fonts', $fonts_url, array(), null);
    }
}
add_action("wp_enqueue_scripts", "mr_enqueue_google_fonts", 5);


/**
 * The hero's first visible image (the homepage's main content / LCP), as a
 * <link rel="preload"> tag, matching whichever hero design and mode is active.
 * Returns '' when the current page doesn't show the theme hero.
 */
function aaapos_page_shows_hero()
{
    // Homepage using the "Custom Homepage" template (theme renders the hero)
    if (is_front_page() && is_page_template('page-templates/homepage-sections.php')) {
        return true;
    }

    // Any page that places the hero with the [hero_section] shortcode
    // (in the editor content, or inside an Elementor layout)
    if (is_singular()) {
        $post = get_post();
        if ($post && has_shortcode($post->post_content, 'hero_section')) {
            return true;
        }
        $elementor_data = $post ? get_post_meta($post->ID, '_elementor_data', true) : '';
        if (is_string($elementor_data) && strpos($elementor_data, '[hero_section') !== false) {
            return true;
        }
    }

    return false;
}

function aaapos_hero_preload_tag()
{
    if (!get_theme_mod('show_hero', true) || !aaapos_page_shows_hero()) {
        return '';
    }

    $default_url = get_template_directory_uri() . '/assets/images/herobg.png';
    $url = '';
    $srcset = '';
    $sizes = '';

    if (get_theme_mod('hero_layout_style', 'modern') === 'classic') {
        if (get_theme_mod('hero_media_type', 'image') === 'video') {
            // Video mode: the fallback image shows first (plain <img src>)
            $fallback_id = get_theme_mod('hero_video_fallback', '');
            $url = $fallback_id ? wp_get_attachment_image_url($fallback_id, 'full') : '';
        } else {
            // Image mode (slideshow or static): slide 1, rendered by wp_get_attachment_image()
            $slide_id = get_theme_mod('hero_slide_1');
            if ($slide_id) {
                $url = wp_get_attachment_image_url($slide_id, 'full');
                $srcset = wp_get_attachment_image_srcset($slide_id, 'full');
                $sizes = wp_get_attachment_image_sizes($slide_id, 'full');
            }
        }
    } else {
        // Modern: CSS background image on the hero section
        $bg_id = get_theme_mod('hero_bg_image', '');
        $url = $bg_id ? wp_get_attachment_image_url($bg_id, 'full') : '';
    }

    if (!$url) {
        $url = $default_url;
        $srcset = '';
        $sizes = '';
    }

    $tag = '<link rel="preload" as="image" fetchpriority="high" href="' . esc_url($url) . '"';
    if ($srcset) {
        $tag .= ' imagesrcset="' . esc_attr($srcset) . '"';
        if ($sizes) {
            $tag .= ' imagesizes="' . esc_attr($sizes) . '"';
        }
    }
    return $tag . ">\n";
}

/**
 * Preload critical assets
 */
function mr_preload_critical_assets()
{
    $is_production = mr_is_production_mode();

    if ($is_production) {
        // Production - preload minified bundle
        echo '<link rel="preload" href="' .
            esc_url(MR_THEME_URI . "/assets/css/dist/main.min.css") .
            '" as="style">' .
            "\n";
        echo '<link rel="preload" href="' .
            esc_url(MR_THEME_URI . "/assets/js/dist/bundle.min.js") .
            '" as="script">' .
            "\n";
    } else {
        // Development - preload individual files
        echo '<link rel="preload" href="' .
            esc_url(MR_THEME_URI . "/assets/css/core/variables.css") .
            '" as="style">' .
            "\n";
        echo '<link rel="preload" href="' .
            esc_url(MR_THEME_URI . "/assets/css/core/base.css") .
            '" as="style">' .
            "\n";
        echo '<link rel="preload" href="' .
            esc_url(MR_THEME_URI . "/assets/js/core/theme.js") .
            '" as="script">' .
            "\n";
    }

    // Preload logo if set
    $custom_logo_id = get_theme_mod("custom_logo");
    if ($custom_logo_id) {
        $logo_url = wp_get_attachment_image_url($custom_logo_id, "full");
        if ($logo_url) {
            echo '<link rel="preload" href="' .
                esc_url($logo_url) .
                '" as="image">' .
                "\n";
        }
    }

    // Preload the hero's first visible image (its LCP element) on pages that show the hero
    echo aaapos_hero_preload_tag();
}
add_action("wp_head", "mr_preload_critical_assets", 1);

/**
 * Add defer/async attributes to scripts
 */
function mr_script_loader_tag($tag, $handle, $src)
{
    // Scripts that should be async
    $async_scripts = [];

    // Scripts that should be deferred
    $defer_scripts = [
        "mr-bundle",
        "mr-theme",
        "mr-navigation",
        "mr-animations",
        "mr-slider",
        "mr-modal",
        "mr-footer",
        "mr-woocommerce",
        "mr-cart",
        "cart-confirm-modal",
        "mr-auth-modal",
        "mr-header-scroll",
        "mr-variation-swatches",
        "mr-quantity-selector",
        "aaapos-cart-notifications",
        "aaapos-shop-column-toggle",
        "aaapos-category-filter-drag",
    ];

    if (in_array($handle, $async_scripts, true)) {
        return str_replace(" src", " async src", $tag);
    }

    if (in_array($handle, $defer_scripts, true)) {
        return str_replace(" src", " defer src", $tag);
    }

    return $tag;
}
add_filter("script_loader_tag", "mr_script_loader_tag", 10, 3);

/**
 * Enqueue WooCommerce Product Collection Block Styles
 */
function aaapos_enqueue_woocommerce_blocks_styles()
{
    // Only load on pages that have WooCommerce blocks
    if (is_singular() || is_front_page() || is_page()) {
        wp_enqueue_style(
            "aaapos-woocommerce-blocks",
            get_template_directory_uri() .
                "/assets/css/woocommerce/woocommerce-blocks.css",
            [],
            MR_THEME_VERSION,
            "all",
        );
    }
}
add_action(
    "wp_enqueue_scripts",
    "aaapos_enqueue_woocommerce_blocks_styles",
    999,
);
/**
 * Register the shared "field tick" (green tick in valid, filled text fields).
 * Any form opts in with data-field-tick and enqueues the 'aaapos-field-tick'
 * style + script. See assets/css/components/field-tick.css.
 */
function aaapos_register_field_tick_assets()
{
    $css = get_template_directory() . "/assets/css/components/field-tick.css";
    $js  = get_template_directory() . "/assets/js/core/field-tick.js";

    wp_register_style(
        "aaapos-field-tick",
        get_template_directory_uri() . "/assets/css/components/field-tick.css",
        [],
        file_exists($css) ? filemtime($css) : MR_THEME_VERSION,
    );

    wp_register_script(
        "aaapos-field-tick",
        get_template_directory_uri() . "/assets/js/core/field-tick.js",
        [],
        file_exists($js) ? filemtime($js) : MR_THEME_VERSION,
        true,
    );

    // Pages whose forms use the tick (the demo modal enqueues it itself)
    if (is_page_template("page-templates/contact.php")) {
        wp_enqueue_style("aaapos-field-tick");
        wp_enqueue_script("aaapos-field-tick");
    }
}
add_action("wp_enqueue_scripts", "aaapos_register_field_tick_assets", 1);
