<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Devicons_Gutenberg {

	private static $instance = null;

	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'init', array( $this, 'register_block' ) );
	}

	public function register_block() {
		if ( ! function_exists( 'register_block_type' ) ) {
			return;
		}

		wp_register_script(
			'devicons-el-block',
			DEVICONS_EL_URL . 'assets/js/devicons-block.js',
			array( 'wp-blocks', 'wp-element', 'wp-editor', 'wp-components', 'wp-i18n', 'wp-block-editor', 'jquery', 'devicons-el-picker' ),
			DEVICONS_EL_VERSION,
			true
		);

		wp_register_style(
			'devicons-el-block-editor',
			DEVICONS_EL_URL . 'assets/css/devicons-picker.css',
			array(),
			DEVICONS_EL_VERSION
		);

		register_block_type(
			'devicons-elementor/devicon',
			array(
				'editor_script'   => 'devicons-el-block',
				'editor_style'    => 'devicons-el-block-editor',
				'style'           => 'devicons-el-frontend',
				'render_callback' => array( $this, 'render_block' ),
				'attributes'      => array(
					'iconName'    => array( 'type' => 'string', 'default' => 'devicon' ),
					'iconVariant' => array( 'type' => 'string', 'default' => 'plain' ),
					'size'        => array( 'type' => 'number', 'default' => 48 ),
					'color'       => array( 'type' => 'string', 'default' => '' ),
					'colored'     => array( 'type' => 'boolean', 'default' => false ),
					'align'       => array( 'type' => 'string', 'default' => 'left' ),
					'link'        => array( 'type' => 'string', 'default' => '' ),
					'hover'       => array( 'type' => 'string', 'default' => '' ),
				),
			)
		);

		// Also make sure devicon font loads in the block editor iframe.
		add_action( 'enqueue_block_editor_assets', function () {
			wp_enqueue_style( 'devicon-font' );
			Devicons_Picker::instance()->enqueue_picker_assets();
			wp_enqueue_script( 'devicons-el-picker' );
			wp_enqueue_style( 'devicons-el-picker' );
		} );
	}

	public function render_block( $attributes ) {
		$shortcode_atts = array(
			'name'    => isset( $attributes['iconName'] ) ? $attributes['iconName'] : 'devicon',
			'variant' => isset( $attributes['iconVariant'] ) ? $attributes['iconVariant'] : 'plain',
			'size'    => isset( $attributes['size'] ) ? $attributes['size'] : 48,
			'color'   => isset( $attributes['color'] ) ? $attributes['color'] : '',
			'colored' => ! empty( $attributes['colored'] ) ? 'yes' : 'no',
			'align'   => isset( $attributes['align'] ) ? $attributes['align'] : 'left',
			'link'    => isset( $attributes['link'] ) ? $attributes['link'] : '',
			'hover'   => isset( $attributes['hover'] ) ? $attributes['hover'] : '',
		);

		return Devicons_Shortcode::instance()->render( $shortcode_atts );
	}
}
