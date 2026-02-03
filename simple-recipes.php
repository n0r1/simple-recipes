<?php
/**
 * Plugin Name: Simple Recipes
 * Description: A straightforward recipe manager for WordPress. Adds a Recipe post type with structured ingredients, times, and method steps.
 * Version:     1.0.0
 * Author:      Simple Recipes
 * License:     GPL-2.0-or-later
 * Text Domain: simple-recipes
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'SR_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'SR_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'SR_VERSION', '1.0.0' );

require_once SR_PLUGIN_DIR . 'includes/class-sr-post-type.php';
require_once SR_PLUGIN_DIR . 'includes/class-sr-meta-boxes.php';
require_once SR_PLUGIN_DIR . 'includes/class-sr-display.php';

/**
 * Initialize the plugin.
 */
function sr_init() {
    SR_Post_Type::register();
    SR_Meta_Boxes::register();
    SR_Display::register();
}
add_action( 'plugins_loaded', 'sr_init' );

/**
 * Flush rewrite rules on activation so the recipe CPT URLs work immediately.
 */
function sr_activate() {
    SR_Post_Type::register_post_type();
    SR_Post_Type::register_taxonomy();
    flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'sr_activate' );

/**
 * Flush rewrite rules on deactivation.
 */
function sr_deactivate() {
    flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'sr_deactivate' );
