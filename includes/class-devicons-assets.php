<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles registering the front-end / editor devicon font assets.
 */
class Devicons_Assets {

	private static $instance = null;

	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'maybe_enqueue_sitewide' ), 20 );
		add_action( 'admin_enqueue_scripts', array( $this, 'register_assets' ) );
		add_action( 'elementor/frontend/after_enqueue_styles', array( $this, 'enqueue_devicon_font' ) );
		add_action( 'elementor/editor/after_enqueue_styles', array( $this, 'enqueue_devicon_font' ) );
	}

	/**
	 * If site-wide loading is enabled (default), enqueue the devicon font on
	 * every front-end page load. This is what makes raw hand-written markup
	 * like <i class="devicon-python-plain"></i> work anywhere on the site —
	 * in theme templates, page builders other than Elementor, custom HTML
	 * blocks, widgets, etc. — without needing the shortcode/block/widget.
	 */
	public function maybe_enqueue_sitewide() {
		$settings = get_option( 'devicons_el_settings', array() );
		$enabled  = ! isset( $settings['load_sitewide'] ) || 'yes' === $settings['load_sitewide'];

		if ( $enabled ) {
			wp_enqueue_style( 'devicon-font' );
			wp_enqueue_style( 'devicons-el-frontend' );
		}
	}

	/**
	 * Register (but don't force-enqueue everywhere) the devicon font stylesheet.
	 */
	public function register_assets() {
		wp_register_style(
			'devicon-font',
			DEVICONS_EL_URL . 'assets/css/devicon.min.css',
			array(),
			DEVICONS_EL_VERSION
		);

		wp_register_style(
			'devicons-el-frontend',
			DEVICONS_EL_URL . 'assets/css/devicons-frontend.css',
			array( 'devicon-font' ),
			DEVICONS_EL_VERSION
		);
	}

	public function enqueue_devicon_font() {
		wp_enqueue_style( 'devicon-font' );
	}

	/**
	 * Enqueue the devicon font + our small helper CSS on demand (shortcode/block use).
	 */
	public static function enqueue_public() {
		wp_enqueue_style( 'devicon-font' );
		wp_enqueue_style( 'devicons-el-frontend' );
	}

	/**
	 * Get the full icon list (name, variant, class, tags) decoded from the bundled JSON.
	 *
	 * @return array
	 */
	public static function get_icon_list() {
		static $icons = null;

		if ( null !== $icons ) {
			return $icons;
		}

		$json_path = DEVICONS_EL_PATH . 'assets/devicon-list.json';

		if ( ! file_exists( $json_path ) ) {
			return array();
		}

		$contents = file_get_contents( $json_path );
		$icons    = json_decode( $contents, true );

		if ( ! is_array( $icons ) ) {
			$icons = array();
		}

		return $icons;
	}
}
