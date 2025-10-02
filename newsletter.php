<?php
/**
 * Plugin Name: Antenada Newsletter
 * Description: Plugin customizado para gerenciar inscrições na newsletter, incluindo um shortcode e um endpoint REST API com rate limiting por IP.
 * Version: 1.0
 * Author: Marcelo Macedo
 * Author URI: https://professoraantenada.com.br
 * Text Domain: newsletter
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once plugin_dir_path( __FILE__ ) . 'includes/database.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/api.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/shortcode.php';

function va_newsletter_activate() {
    VA_Newsletter_Database::create_table();
}
register_activation_hook( __FILE__, 'va_newsletter_activate' );

function va_newsletter_init_api() {
    new VA_Newsletter_API();
}
add_action( 'rest_api_init', 'va_newsletter_init_api' );

function va_newsletter_init_shortcode() {
    add_shortcode( 'newsletter', 'VA_Newsletter_Shortcode::render_shortcode' );
}
add_action( 'init', 'va_newsletter_init_shortcode' );