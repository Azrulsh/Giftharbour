<?php
/**
 * Clothing Apparel Shop functions and definitions
 *
 * @package Clothing Apparel Shop
 */

if ( ! function_exists( 'clothing_apparel_shop_setup' ) ) :
function clothing_apparel_shop_setup() {
	
	if ( ! isset( $content_width ) )
		$content_width = 640; /* pixels */

    load_theme_textdomain( 'clothing-apparel-shop', get_template_directory() . '/languages' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'custom-logo', array(
		'height'      => 240,
		'width'       => 240,
		'flex-height' => true,
	) );
	
	add_theme_support( 'custom-background', array(
		'default-color' => 'ffffff'
	) );
	
	// Add support for Block Styles.
	add_theme_support( 'wp-block-styles' );

	// Add support for full and wide align images.
	add_theme_support( 'align-wide' );
			
	// Add support for responsive embedded content.
	add_theme_support( 'responsive-embeds' );

    add_theme_support('woocommerce');

	// Enqueue editor styles.
	add_editor_style( array( 'assets/css/editor-style.css' ) );

	if (! defined('CLOTHING_APPAREL_SHOP_VERSION')) {
		// Replace the version number of the theme on each release.
		define('CLOTHING_APPAREL_SHOP_VERSION', wp_get_theme()->get('Version'));
	}

    require get_parent_theme_file_path( '/inc/dashboard/dashboard.php' );

	require get_parent_theme_file_path( '/inc/admin/theme-upsell.php' );

    require get_parent_theme_file_path( '/inc/customizer/customizer.php' );
	
}
endif; // clothing_apparel_shop_setup
add_action( 'after_setup_theme', 'clothing_apparel_shop_setup' );

function clothing_apparel_shop_scripts() {
	wp_enqueue_style( 'clothing-apparel-shop-basic-style', get_stylesheet_uri() );

	$clothing_apparel_shop_enable_animations = get_option( 'clothing_apparel_shop_enable_animations', true );

    if ( $clothing_apparel_shop_enable_animations ) {
        //animation
		wp_enqueue_script( 'clothing-apparel-shop-wow-js', get_theme_file_uri( '/assets/js/wow.js' ), array( 'jquery' ), true );

		wp_enqueue_style( 'clothing-apparel-shop-animate-css', get_template_directory_uri().'/assets/css/animate.css' );
    }

	//font-awesome
	wp_enqueue_style( 'clothing-apparel-shop-fontawesome', get_template_directory_uri() . '/assets/font-awesome/css/all.css', array(), '5.15.3' );

    wp_style_add_data( 'clothing-apparel-shop-basic-style', 'rtl', 'replace' );

    //homepage slider
	wp_enqueue_style('clothing-apparel-shop-swiper-bundle-css', get_template_directory_uri() . '/assets/css/swiper-bundle.css', array(), CLOTHING_APPAREL_SHOP_VERSION);

	wp_enqueue_script('clothing-apparel-shop-swiper-bundle-js', get_template_directory_uri() . '/assets/js/swiper-bundle.js', array('jquery'), CLOTHING_APPAREL_SHOP_VERSION, true);

	// script.js
	wp_enqueue_script('clothing-apparel-shop-main-script', get_template_directory_uri() . '/assets/js/script.js', array('jquery'), CLOTHING_APPAREL_SHOP_VERSION, true);
}
add_action( 'wp_enqueue_scripts', 'clothing_apparel_shop_scripts' );

function clothing_apparel_shop_enqueue_admin_script($hook) {
    // Enqueue admin JS for notices
    wp_enqueue_script('clothing-apparel-shop-welcome-notice', get_template_directory_uri() . '/inc/dashboard/clothing-apparel-shop-welcome-notice.js', array('jquery'), '', true);
    
    // Localize script to pass data to JavaScript
    wp_localize_script('clothing-apparel-shop-welcome-notice', 'clothing_apparel_shop_localize', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('clothing_apparel_shop_welcome_nonce'),
        'dismiss_nonce' => wp_create_nonce('clothing_apparel_shop_welcome_nonce'), // Nonce for dismissal
        'redirect_url' => admin_url('themes.php?page=clothing-apparel-shop-guide-page')
    ));
}
add_action('admin_enqueue_scripts', 'clothing_apparel_shop_enqueue_admin_script');

function clothing_apparel_shop_admin_theme_style() {
   wp_enqueue_style('clothing-apparel-shop-custom-admin-style', esc_url(get_template_directory_uri()) . '/inc/dashboard/dashboard.css');
   wp_enqueue_style('clothing-apparel-shop-admin-upsell-style', esc_url(get_template_directory_uri()) . '/assets/css/admin-style.css');
}
add_action('admin_enqueue_scripts', 'clothing_apparel_shop_admin_theme_style');

// Block Patterns.
require get_template_directory() . '/block-patterns.php';
require get_template_directory() . '/custom-setting.php';
require get_template_directory() .'/inc/TGM/tgm.php';
require_once get_template_directory() . '/inc/dashboard/welcome-notice.php';

/**
 * Redirect to Pro upsell page after theme activation
 */
add_action('after_switch_theme', 'clothing_apparel_shop_redirect_after_activation');
function clothing_apparel_shop_redirect_after_activation() {
    if ( ! get_option( 'clothing_apparel_shop_activation_redirect', false ) ) {
        update_option( 'clothing_apparel_shop_activation_redirect', true );
        wp_safe_redirect( admin_url( 'themes.php?page=clothing-apparel-shop-pro' ) );
        exit;
    }
}

//woocommerce plugin skip 
add_filter( 'woocommerce_prevent_automatic_wizard_redirect', '__return_true' );

add_action( 'admin_bar_menu', 'clothing_apparel_shop_add_upgrade_button', 100 );

function clothing_apparel_shop_add_upgrade_button( $clothing_apparel_shop_wp_admin_bar ) {

    $clothing_apparel_shop_theme_name = wp_get_theme()->get( 'Name' );

    $clothing_apparel_shop_args = array(
        'id'    => 'clothing_apparel_shop_upgrade',
        'title' => '<span style="color:#fff;font-weight:600;">
            🚀 Upgrade to ' . esc_html( $clothing_apparel_shop_theme_name ) . ' Pro - 20% OFF 
            <span style="background:#ff5722;color:#fff;padding:2px 8px;border-radius:3px;margin-left:6px;">
                Buy Now
            </span>
        </span>',
        'href'  => esc_url( CLOTHING_APPAREL_SHOP_BUY_PRO ),
        'meta'  => array(
            'class'  => 'clothing-apparel-shop-upgrade-btn',
            'title'  => 'Upgrade to Pro',
            'target' => '_blank'
        )
    );

    $clothing_apparel_shop_wp_admin_bar->add_node( $clothing_apparel_shop_args );
}

/**
 * Supply Elementor's frontend configuration when a block template queues its
 * assets without rendering a complete Elementor document.
 */
function clothing_apparel_shop_elementor_frontend_config() {
    if (!class_exists('Elementor\\Plugin') || !isset(\Elementor\Plugin::$instance->frontend)) {
        return;
    }

    $handle = 'elementor-frontend';
    if (!wp_script_is($handle, 'enqueued') || wp_script_is($handle, 'done')) {
        return;
    }

    $before = wp_scripts()->get_data($handle, 'before');
    $config = is_array($before) ? implode("\n", $before) : '';
    $config .= (string) wp_scripts()->get_data($handle, 'data');
    if (false !== strpos($config, 'elementorFrontendConfig')) {
        return;
    }

    \Elementor\Plugin::$instance->frontend->enqueue_scripts();
}
add_action('wp_print_footer_scripts', 'clothing_apparel_shop_elementor_frontend_config', 0);