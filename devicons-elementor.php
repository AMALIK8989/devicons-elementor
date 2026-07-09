<?php
/**
 * Plugin Name:       Devicons for Elementor
 * Plugin URI:         https://www.fiverr.com/nexonixdigitals/create-appointment-booking-website-for-salons-spas-and-services
 * Description:        Adds the full Devicon icon library (1200+ programming language, framework & tool icons) to WordPress, with a built-in icon picker, a shortcode, a Gutenberg block, and a native Elementor icon control integration.
 * Version:             1.0.1
 * Requires at least:   5.8
 * Requires PHP:        7.4
 * Author:              Atta e Rabi
 * Author URI:          https://www.fiverr.com/nexonixdigitals/create-appointment-booking-website-for-salons-spas-and-services
 * License:             GPL v2 or later
 * License URI:         https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:         devicons-elementor
 * Domain Path:         /languages
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DEVICONS_EL_VERSION', '1.0.1' );
define( 'DEVICONS_EL_FILE', __FILE__ );
define( 'DEVICONS_EL_PATH', plugin_dir_path( __FILE__ ) );
define( 'DEVICONS_EL_URL', plugin_dir_url( __FILE__ ) );
define( 'DEVICONS_EL_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Main plugin class. Boots everything.
 */
final class Devicons_Elementor_Plugin {

	private static $instance = null;

	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		$this->includes();
		add_action( 'plugins_loaded', array( $this, 'init' ) );
		register_activation_hook( DEVICONS_EL_FILE, array( 'Devicons_Elementor_Plugin', 'activate' ) );
		register_deactivation_hook( DEVICONS_EL_FILE, array( 'Devicons_Elementor_Plugin', 'deactivate' ) );
	}

	private function includes() {
		require_once DEVICONS_EL_PATH . 'includes/class-devicons-assets.php';
		require_once DEVICONS_EL_PATH . 'includes/class-devicons-shortcode.php';
		require_once DEVICONS_EL_PATH . 'includes/class-devicons-picker.php';
		require_once DEVICONS_EL_PATH . 'includes/class-devicons-gutenberg.php';
		require_once DEVICONS_EL_PATH . 'includes/class-devicons-elementor.php';
		require_once DEVICONS_EL_PATH . 'includes/class-devicons-admin.php';
	}

	public function init() {
		load_plugin_textdomain( 'devicons-elementor', false, dirname( DEVICONS_EL_BASENAME ) . '/languages' );

		Devicons_Assets::instance();
		Devicons_Shortcode::instance();
		Devicons_Picker::instance();
		Devicons_Gutenberg::instance();
		Devicons_Admin::instance();

		// Only boot Elementor integration if Elementor is active.
		if ( did_action( 'elementor/loaded' ) || class_exists( '\Elementor\Plugin' ) ) {
			Devicons_Elementor_Integration::instance();
		} else {
			add_action( 'elementor/loaded', function () {
				Devicons_Elementor_Integration::instance();
			} );
		}
	}

	public static function activate() {
		// Guard against activation on an unsupported PHP/WP version. Bailing
		// out here (instead of letting a fatal error surface later from a
		// language feature the host doesn't support) is required for
		// WordPress.org review and avoids leaving a broken plugin active.
		if ( version_compare( PHP_VERSION, '7.4', '<' ) || version_compare( get_bloginfo( 'version' ), '5.8', '<' ) ) {
			deactivate_plugins( DEVICONS_EL_BASENAME );
			wp_die(
				esc_html__( 'Devicons for Elementor requires PHP 7.4+ and WordPress 5.8+. Please upgrade your environment and try again.', 'devicons-elementor' ),
				esc_html__( 'Plugin activation error', 'devicons-elementor' ),
				array( 'back_link' => true )
			);
		}

		if ( ! get_option( 'devicons_el_settings' ) ) {
			add_option( 'devicons_el_settings', array(
				'default_size'  => '48',
				'default_color' => '',
				'load_sitewide' => 'yes',
			) );
		}
		flush_rewrite_rules();
	}

	public static function deactivate() {
		flush_rewrite_rules();
	}
}

Devicons_Elementor_Plugin::instance();
