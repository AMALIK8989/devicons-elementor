<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers a REST endpoint that serves the full icon list to JS pickers
 * (used by the admin picker, Gutenberg block, and Elementor control).
 */
class Devicons_Picker {

	private static $instance = null;

	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'rest_api_init', array( $this, 'register_routes' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_picker_assets' ) );
	}

	public function register_routes() {
		register_rest_route(
			'devicons-el/v1',
			'/icons',
			array(
				'methods'             => \WP_REST_Server::READABLE, // GET only.
				'callback'            => array( $this, 'get_icons' ),
				// Public and read-only by design: this returns the bundled,
				// static icon list (name/variant/class/tags) that ships with
				// the plugin. It contains no user- or site-specific data, so
				// there is nothing to protect by requiring authentication —
				// the same data is also readable directly from the plugin's
				// own JSON file under /assets/.
				'permission_callback' => '__return_true',
				'args'                => array(), // No input parameters are accepted.
			)
		);
	}

	public function get_icons( $request ) {
		// Bundled, static data only — never touches user input, the
		// filesystem outside the plugin's own assets folder, or the database.
		return rest_ensure_response( Devicons_Assets::get_icon_list() );
	}

	/**
	 * Enqueue the shared picker JS/CSS. Safe to call multiple times; WP dedupes.
	 */
	public function enqueue_picker_assets( $hook = '' ) {
		wp_register_style(
			'devicon-font',
			DEVICONS_EL_URL . 'assets/css/devicon.min.css',
			array(),
			DEVICONS_EL_VERSION
		);

		wp_register_style(
			'devicons-el-picker',
			DEVICONS_EL_URL . 'assets/css/devicons-picker.css',
			array( 'devicon-font' ),
			DEVICONS_EL_VERSION
		);

		wp_register_script(
			'devicons-el-picker',
			DEVICONS_EL_URL . 'assets/js/devicons-picker.js',
			array( 'jquery' ),
			DEVICONS_EL_VERSION,
			true
		);

		wp_localize_script(
			'devicons-el-picker',
			'DeviconsElPicker',
			array(
				'restUrl' => esc_url_raw( rest_url( 'devicons-el/v1/icons' ) ),
				'fontUrl' => DEVICONS_EL_URL . 'assets/css/devicon.min.css',
			)
		);

		// Registering isn't enough — actually load them wherever this runs
		// (Elementor editor, block editor, or any other admin screen with the picker).
		wp_enqueue_style( 'devicon-font' );
		wp_enqueue_style( 'devicons-el-picker' );
		wp_enqueue_script( 'devicons-el-picker' );
	}

	/**
	 * Output the picker modal markup. Call this once on any admin screen
	 * that needs the picker (it's hidden until opened via JS).
	 */
	public static function render_modal() {
		?>
		<div id="devicons-el-modal" class="devicons-el-modal" style="display:none;">
			<div class="devicons-el-modal-inner">
				<div class="devicons-el-modal-header">
					<input type="text" id="devicons-el-search" placeholder="<?php esc_attr_e( 'Search icons (e.g. react, python, docker)...', 'devicons-elementor' ); ?>" />
					<button type="button" class="devicons-el-modal-close" aria-label="<?php esc_attr_e( 'Close', 'devicons-elementor' ); ?>">&times;</button>
				</div>
				<div class="devicons-el-modal-grid" id="devicons-el-grid"></div>
			</div>
		</div>
		<?php
	}
}
