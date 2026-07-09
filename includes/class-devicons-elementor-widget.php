<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class Devicons_Elementor_Widget extends Widget_Base {

	public function get_name() {
		return 'devicons_icon';
	}

	public function get_title() {
		return __( 'Devicon', 'devicons-elementor' );
	}

	public function get_icon() {
		return 'eicon-code';
	}

	public function get_categories() {
		return array( 'general' );
	}

	public function get_keywords() {
		return array( 'devicon', 'icon', 'programming', 'tech', 'language', 'framework' );
	}

	public function get_script_depends() {
		return array( 'devicons-el-picker' );
	}

	public function get_style_depends() {
		return array( 'devicon-font', 'devicons-el-frontend' );
	}

	protected function register_controls() {

		/* ---------------- Content Tab ---------------- */
		$this->start_controls_section(
			'section_icon',
			array(
				'label' => __( 'Icon', 'devicons-elementor' ),
			)
		);

		$this->add_control(
			'devicon_selected',
			array(
				'type'        => Controls_Manager::ICONS,
				'label'       => __( 'Choose Icon', 'devicons-elementor' ),
				'default'     => array(
					'value'   => 'devicon devicon-devicon-plain',
					'library' => 'devicons',
				),
				'skin'        => 'inline',
				'label_block' => false,
			)
		);

		$this->add_control(
			'colored',
			array(
				'label'        => __( 'Use Brand Colors', 'devicons-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'devicons-elementor' ),
				'label_off'    => __( 'No', 'devicons-elementor' ),
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->add_control(
			'link',
			array(
				'label'       => __( 'Link', 'devicons-elementor' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => __( 'https://your-link.com', 'devicons-elementor' ),
				'default'     => array(
					'url' => '',
				),
			)
		);

		$this->end_controls_section();

		/* ---------------- Style Tab ---------------- */
		$this->start_controls_section(
			'section_style',
			array(
				'label' => __( 'Style', 'devicons-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'align',
			array(
				'label'     => __( 'Alignment', 'devicons-elementor' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'left'   => array(
						'title' => __( 'Left', 'devicons-elementor' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => __( 'Center', 'devicons-elementor' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right'  => array(
						'title' => __( 'Right', 'devicons-elementor' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'default'   => 'left',
				'selectors' => array(
					'{{WRAPPER}} .devicons-el-widget-icon' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'icon_size',
			array(
				'label'      => __( 'Size', 'devicons-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'range'      => array(
					'px' => array(
						'min' => 10,
						'max' => 400,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 64,
				),
				'selectors'  => array(
					'{{WRAPPER}} .devicons-el-widget-icon i' => 'font-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'icon_color',
			array(
				'label'     => __( 'Color', 'devicons-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'condition' => array(
					'colored!' => 'yes',
				),
				'selectors' => array(
					'{{WRAPPER}} .devicons-el-widget-icon i' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'hover_effect',
			array(
				'label'   => __( 'Hover Effect', 'devicons-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '',
				'options' => array(
					''      => __( 'None', 'devicons-elementor' ),
					'grow'  => __( 'Grow', 'devicons-elementor' ),
					'spin'  => __( 'Spin', 'devicons-elementor' ),
				),
			)
		);

		$this->add_responsive_control(
			'icon_padding',
			array(
				'label'      => __( 'Padding', 'devicons-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .devicons-el-widget-icon i' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		$icon_value = isset( $settings['devicon_selected']['value'] ) ? $settings['devicon_selected']['value'] : 'devicon devicon-devicon-plain';
		$icon_class = $icon_value;
		if ( 'yes' === $settings['colored'] ) {
			$icon_class .= ' colored';
		}

		$hover_class = '';
		if ( 'grow' === $settings['hover_effect'] ) {
			$hover_class = ' devicons-el-hover-grow';
		} elseif ( 'spin' === $settings['hover_effect'] ) {
			$hover_class = ' devicons-el-hover-spin';
		}

		$has_link = ! empty( $settings['link']['url'] );

		if ( $has_link ) {
			$this->add_link_attributes( 'link', $settings['link'] );
			echo '<div class="devicons-el-widget-icon"><a ' . $this->get_render_attribute_string( 'link' ) . '><span class="devicons-el-icon-wrap' . esc_attr( $hover_class ) . '"><i class="' . esc_attr( $icon_class ) . '"></i></span></a></div>';
		} else {
			echo '<div class="devicons-el-widget-icon"><span class="devicons-el-icon-wrap' . esc_attr( $hover_class ) . '"><i class="' . esc_attr( $icon_class ) . '"></i></span></div>';
		}
	}

	protected function content_template() {
		?>
		<#
		var iconValue = settings.devicon_selected && settings.devicon_selected.value ? settings.devicon_selected.value : 'devicon-devicon-plain';
		var iconClass = iconValue + ( settings.colored === 'yes' ? ' colored' : '' );
		var hoverClass = settings.hover_effect === 'grow' ? ' devicons-el-hover-grow' : ( settings.hover_effect === 'spin' ? ' devicons-el-hover-spin' : '' );
		#>
		<div class="devicons-el-widget-icon">
			<span class="devicons-el-icon-wrap {{ hoverClass }}">
				<i class="{{ iconClass }}"></i>
			</span>
		</div>
		<?php
	}
}
