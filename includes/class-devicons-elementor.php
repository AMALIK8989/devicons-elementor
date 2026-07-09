<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Integrates Devicons with Elementor:
 *  1. Registers devicon-* classes as a recognized icon font ("Devicons") so
 *     they show up as a tab inside Elementor's native Icon control library
 *     for ANY widget that uses an Icon control (Icon, Icon Box, Icon List...).
 *  2. Registers a dedicated "Devicon" Elementor widget with full styling
 *     controls (size, color, hover animation, alignment).
 */
class Devicons_Elementor_Integration {

	private static $instance = null;

	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'elementor/editor/before_enqueue_scripts', array( $this, 'enqueue_editor_assets' ) );

		// Register devicon-* as a known icon "font" for Elementor's Icon control.
		add_filter( 'elementor/icons_manager/additional_tabs', array( $this, 'add_icon_tab' ) );

		// Register the standalone widget.
		add_action( 'elementor/widgets/register', array( $this, 'register_widget' ) );

		// Make sure devicon font css is available in both editor & preview iframe.
		add_action( 'elementor/preview/enqueue_styles', array( $this, 'enqueue_font' ) );
		add_action( 'elementor/editor/after_enqueue_styles', array( $this, 'enqueue_font' ) );
	}

	public function enqueue_font() {
		wp_enqueue_style( 'devicon-font' );
	}

	public function enqueue_editor_assets() {
		wp_enqueue_style( 'devicon-font' );
	}

	/**
	 * Adds a "Devicons" tab inside Elementor's built-in Icon control popup
	 * (the same UI used for FontAwesome / custom SVG icons).
	 *
	 * Note: this hooks into an Elementor extensibility point that has had
	 * version-specific quirks in the past, so this is intentionally defensive:
	 * it always returns a valid array with string keys only, and uses a flat,
	 * pre-generated JSON file (same shape Elementor's own icon sets use)
	 * rather than a dynamically-shaped REST response.
	 */
	public function add_icon_tab( $tabs ) {
		if ( ! is_array( $tabs ) ) {
			$tabs = array();
		}

		// Elementor's native icon-manager JS does `library.icons = json.icons`,
		// so this file must be a top-level object with an "icons" array —
		// NOT the flat array used by devicon-classes.json (which is consumed
		// elsewhere by our own REST-based pickers in a different shape).
		$classes_json_url = add_query_arg( 'ver', DEVICONS_EL_VERSION, DEVICONS_EL_URL . 'assets/devicon-elementor-icons.json' );

		$tabs['devicons'] = array(
			'name'          => 'devicons',
			'label'         => __( 'Devicons', 'devicons-elementor' ),
			'url'           => DEVICONS_EL_URL . 'assets/css/devicon.min.css',
			'enqueue'       => array( DEVICONS_EL_URL . 'assets/css/devicon.min.css' ),
			'prefix'        => 'devicon-',
			'displayPrefix' => 'devicon',
			'labelIcon'     => 'devicon-devicon-plain',
			'ver'           => DEVICONS_EL_VERSION,
			'fetchJson'     => esc_url_raw( $classes_json_url ),
			'native'        => true,
		);

		return $tabs;
	}

	public function register_widget( $widgets_manager ) {
		require_once DEVICONS_EL_PATH . 'includes/class-devicons-elementor-widget.php';
		$widgets_manager->register( new \Devicons_Elementor_Widget() );
	}
}
