<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Devicons_Admin {

	private static $instance = null;

	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'admin_menu', array( $this, 'add_menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
	}

	public function register_settings() {
		register_setting(
			'devicons_el_settings_group',
			'devicons_el_settings',
			array( $this, 'sanitize_settings' )
		);
	}

	public function sanitize_settings( $input ) {
		// Defense in depth: options.php already enforces the 'manage_options'
		// capability and a valid settings-fields nonce before this callback
		// ever runs, but we re-check here in case this method is ever called
		// from another context (e.g. a future admin-ajax handler).
		if ( ! current_user_can( 'manage_options' ) ) {
			return get_option( 'devicons_el_settings', array() );
		}

		$existing = get_option( 'devicons_el_settings', array() );
		$existing['load_sitewide'] = ( isset( $input['load_sitewide'] ) && 'yes' === $input['load_sitewide'] ) ? 'yes' : 'no';
		return $existing;
	}

	public function add_menu() {
		add_menu_page(
			__( 'Devicons', 'devicons-elementor' ),
			__( 'Devicons', 'devicons-elementor' ),
			'edit_posts',
			'devicons-elementor',
			array( $this, 'render_page' ),
			'dashicons-editor-code',
			80
		);
	}

	public function enqueue( $hook ) {
		if ( 'toplevel_page_devicons-elementor' !== $hook ) {
			return;
		}
		wp_enqueue_style( 'devicon-font' );
		wp_enqueue_style( 'devicons-el-picker' );
		wp_enqueue_script( 'devicons-el-picker' );
		wp_enqueue_style( 'devicons-el-admin', DEVICONS_EL_URL . 'assets/css/devicons-admin.css', array(), DEVICONS_EL_VERSION );
		wp_enqueue_script( 'devicons-el-admin', DEVICONS_EL_URL . 'assets/js/devicons-admin.js', array( 'jquery', 'devicons-el-picker' ), DEVICONS_EL_VERSION, true );
	}

	public function render_page() {
		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'devicons-elementor' ) );
		}
		?>
		<div class="wrap devicons-el-admin-wrap">
			<h1><?php esc_html_e( 'Devicons for Elementor', 'devicons-elementor' ); ?></h1>
			<p><?php esc_html_e( 'Browse the full Devicon icon set, copy a ready-made shortcode, or use icons directly inside Elementor and Gutenberg.', 'devicons-elementor' ); ?></p>

			<?php
			$settings      = get_option( 'devicons_el_settings', array() );
			$load_sitewide = ! isset( $settings['load_sitewide'] ) || 'yes' === $settings['load_sitewide'];
			?>
			<div class="devicons-el-settings-box">
				<form method="post" action="options.php">
					<?php settings_fields( 'devicons_el_settings_group' ); ?>
					<label>
						<input type="checkbox" name="devicons_el_settings[load_sitewide]" value="yes" <?php checked( $load_sitewide ); ?> />
						<?php esc_html_e( 'Load the Devicon font on every front-end page (recommended)', 'devicons-elementor' ); ?>
					</label>
					<p class="description">
						<?php esc_html_e( 'Keep this on if you write icon markup directly in templates, other page builders, or custom HTML — e.g. <i class="devicon-python-plain"></i>. Turn it off only if you exclusively use the shortcode, Gutenberg block, or Elementor widget, since those already load the font on demand.', 'devicons-elementor' ); ?>
					</p>
					<?php submit_button( __( 'Save Settings', 'devicons-elementor' ) ); ?>
				</form>
			</div>

			<div class="devicons-el-admin-tools">
				<input type="text" id="devicons-el-admin-search" placeholder="<?php esc_attr_e( 'Search icons...', 'devicons-elementor' ); ?>" />
				<label class="devicons-el-colored-toggle">
					<input type="checkbox" id="devicons-el-colored-toggle" />
					<?php esc_html_e( 'Generate with brand colors (colored)', 'devicons-elementor' ); ?>
				</label>
			</div>

			<div id="devicons-el-admin-grid" class="devicons-el-admin-grid"></div>

			<div id="devicons-el-shortcode-box" class="devicons-el-shortcode-box" style="display:none;">
				<h2><?php esc_html_e( 'Shortcode', 'devicons-elementor' ); ?></h2>
				<p><?php esc_html_e( 'Copy this shortcode and paste it into any post, page, or widget:', 'devicons-elementor' ); ?></p>
				<div class="devicons-el-shortcode-row">
					<input type="text" id="devicons-el-shortcode-output" readonly />
					<button type="button" class="button button-primary" id="devicons-el-copy-btn"><?php esc_html_e( 'Copy', 'devicons-elementor' ); ?></button>
				</div>
				<p class="description"><?php esc_html_e( 'Tip: adjust size, color, alignment, hover effect and link via shortcode attributes, e.g. size="64" color="#61DBFB" align="center" hover="grow".', 'devicons-elementor' ); ?></p>
			</div>

			<hr />
			<h2><?php esc_html_e( 'Using with Elementor', 'devicons-elementor' ); ?></h2>
			<p><?php esc_html_e( 'Add any Icon, Icon Box, or Icon List widget in Elementor, click the icon field, switch to the "Devicons" tab in the icon library popup, and pick an icon.', 'devicons-elementor' ); ?></p>

			<h2><?php esc_html_e( 'Using with Gutenberg', 'devicons-elementor' ); ?></h2>
			<p><?php esc_html_e( 'Insert the "Devicon" block from the block inserter, then click "Choose Icon" in the block sidebar.', 'devicons-elementor' ); ?></p>
		</div>
		<?php
	}
}
