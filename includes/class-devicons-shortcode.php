<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * [devicon icon="devicon-adonisjs-original-wordmark" colored="yes" size="64"]
 *
 * Also supports the original name+variant form for backward compatibility:
 * [devicon name="adonisjs" variant="original-wordmark" colored="yes" size="64"]
 */
class Devicons_Shortcode {

	private static $instance = null;

	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_shortcode( 'devicon', array( $this, 'render' ) );
	}

	/**
	 * Whitelist-validate a color value before it's ever placed into a style
	 * attribute. Rejects anything that isn't a plain hex code, rgb()/rgba(),
	 * hsl()/hsla(), a CSS custom property reference, or a bare CSS keyword
	 * (e.g. "currentColor", "red"). This blocks CSS/attribute-breakout
	 * payloads such as `red;background:url(//evil)` or embedded quotes,
	 * even though esc_attr() already neutralizes attribute breakout on its own.
	 *
	 * @param string $color Raw color attribute from user/editor input.
	 * @return string Sanitized color, or '' if it doesn't match a safe pattern.
	 */
	private function sanitize_color( $color ) {
		$color = trim( (string) $color );
		if ( '' === $color ) {
			return '';
		}
		if ( preg_match( '/^#[0-9a-fA-F]{3,8}$/', $color ) ) {
			return $color;
		}
		if ( preg_match( '/^(rgb|rgba|hsl|hsla)\(\s*[0-9.%,\s\/]+\)$/i', $color ) ) {
			return $color;
		}
		if ( preg_match( '/^var\(\s*--[a-zA-Z0-9_-]+\s*\)$/', $color ) ) {
			return $color;
		}
		if ( preg_match( '/^[a-zA-Z]{3,30}$/', $color ) ) {
			return $color;
		}
		return '';
	}

	public function render( $atts ) {
		$atts = shortcode_atts(
			array(
				'icon'    => '',     // full class, e.g. "devicon-adonisjs-original-wordmark" — takes priority over name/variant
				'name'    => 'devicon',
				'variant' => 'plain',
				'size'    => '48',
				'color'   => '',
				'colored' => 'no',   // yes = use devicon's built-in brand colors
				'align'   => '',     // left | center | right
				'link'    => '',
				'target'  => '_self',
				'hover'   => '',     // grow | spin
				'class'   => '',
			),
			$atts,
			'devicon'
		);

		Devicons_Assets::enqueue_public();

		$size = preg_replace( '/[^0-9.]/', '', $atts['size'] );
		$size = $size ? $size : '48';
		// Clamp to a sane range so the attribute can't be used to inject an
		// absurd/oversized value into the page layout.
		$size = max( 1, min( 1000, (float) $size ) );

		$atts['color'] = $this->sanitize_color( $atts['color'] );

		// Only allow the standard set of link targets.
		if ( ! in_array( $atts['target'], array( '_self', '_blank', '_parent', '_top' ), true ) ) {
			$atts['target'] = '_self';
		}

		if ( ! empty( $atts['icon'] ) ) {
			// Direct full-class form. Accepts either "devicon-name-variant"
			// or just "name-variant" (the "devicon-" prefix is added if missing).
			// Also tolerates pasting the whole class="..." value verbatim,
			// e.g. icon="devicon-adonisjs-original-wordmark colored" —
			// the "colored" word is detected and applied automatically.
			$parts = preg_split( '/\s+/', trim( $atts['icon'] ) );
			$base  = isset( $parts[0] ) ? $parts[0] : '';

			$icon_class = sanitize_html_class( $base );
			if ( 0 !== strpos( $icon_class, 'devicon-' ) ) {
				$icon_class = 'devicon-' . $icon_class;
			}

			if ( in_array( 'colored', array_map( 'strtolower', $parts ), true ) ) {
				$atts['colored'] = 'yes';
			}
		} else {
			$name       = sanitize_html_class( $atts['name'] );
			$variant    = sanitize_html_class( $atts['variant'] );
			$icon_class = 'devicon-' . $name . '-' . $variant;
		}

		if ( 'yes' === strtolower( $atts['colored'] ) ) {
			$icon_class .= ' colored';
		}

		$wrapper_classes = array( 'devicons-el-icon' );
		if ( in_array( $atts['align'], array( 'left', 'center', 'right' ), true ) ) {
			$wrapper_classes[] = 'devicons-el-align-' . $atts['align'];
		}
		if ( ! empty( $atts['class'] ) ) {
			$wrapper_classes[] = sanitize_html_class( $atts['class'] );
		}

		$icon_wrap_classes = array( 'devicons-el-icon-wrap' );
		if ( 'grow' === $atts['hover'] ) {
			$icon_wrap_classes[] = 'devicons-el-hover-grow';
		} elseif ( 'spin' === $atts['hover'] ) {
			$icon_wrap_classes[] = 'devicons-el-hover-spin';
		}

		$style = 'font-size:' . esc_attr( $size ) . 'px;';
		if ( ! empty( $atts['color'] ) ) {
			$style .= 'color:' . esc_attr( $atts['color'] ) . ';';
		}

		$icon_html = sprintf(
			'<span class="%1$s" style="%2$s"><i class="%3$s" aria-hidden="true"></i></span>',
			esc_attr( implode( ' ', $icon_wrap_classes ) ),
			esc_attr( $style ),
			esc_attr( $icon_class )
		);

		if ( ! empty( $atts['link'] ) ) {
			$icon_html = sprintf(
				'<a href="%1$s" target="%2$s" rel="%3$s">%4$s</a>',
				esc_url( $atts['link'] ),
				esc_attr( $atts['target'] ),
				'_self' !== $atts['target'] ? 'noopener noreferrer' : '',
				$icon_html
			);
		}

		return sprintf(
			'<span class="%1$s">%2$s</span>',
			esc_attr( implode( ' ', $wrapper_classes ) ),
			$icon_html
		);
	}
}
