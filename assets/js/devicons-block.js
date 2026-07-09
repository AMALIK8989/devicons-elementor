/* global wp, jQuery, DeviconsElPickerAPI */
( function ( blocks, element, editor, components, i18n ) {
	'use strict';

	var el = element.createElement;
	var __ = i18n.__;
	var InspectorControls = editor.InspectorControls;
	var PanelBody = components.PanelBody;
	var TextControl = components.TextControl;
	var RangeControl = components.RangeControl;
	var ToggleControl = components.ToggleControl;
	var SelectControl = components.SelectControl;
	var Button = components.Button;

	blocks.registerBlockType( 'devicons-elementor/devicon', {
		title: __( 'Devicon', 'devicons-elementor' ),
		description: __( 'Insert a Devicon programming/technology icon.', 'devicons-elementor' ),
		icon: 'editor-code',
		category: 'common',
		keywords: [ 'devicon', 'icon', 'programming', 'tech' ],

		attributes: {
			iconName: { type: 'string', default: 'devicon' },
			iconVariant: { type: 'string', default: 'plain' },
			size: { type: 'number', default: 48 },
			color: { type: 'string', default: '' },
			colored: { type: 'boolean', default: false },
			align: { type: 'string', default: 'left' },
			link: { type: 'string', default: '' },
			hover: { type: 'string', default: '' },
		},

		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;

			function openPicker() {
				if ( typeof DeviconsElPickerAPI === 'undefined' ) {
					return;
				}
				DeviconsElPickerAPI.open( function ( icon ) {
					var parts = icon.class.replace( 'devicon-', '' ).split( '-' );
					var variant = parts.pop();
					var name = parts.join( '-' );
					setAttributes( { iconName: name, iconVariant: variant } );
				}, 'devicon-' + attributes.iconName + '-' + attributes.iconVariant );
			}

			var iconClass = 'devicon-' + attributes.iconName + '-' + attributes.iconVariant + ( attributes.colored ? ' colored' : '' );

			var previewStyle = {
				fontSize: attributes.size + 'px',
				color: attributes.color || undefined,
				display: 'inline-block',
			};

			var wrapperStyle = { textAlign: attributes.align || 'left' };

			var inspector = el(
				InspectorControls,
				{},
				el(
					PanelBody,
					{ title: __( 'Icon', 'devicons-elementor' ), initialOpen: true },
					el( Button, { isSecondary: true, onClick: openPicker, style: { marginBottom: '12px' } }, __( 'Choose Icon', 'devicons-elementor' ) ),
					el( RangeControl, {
						label: __( 'Size (px)', 'devicons-elementor' ),
						value: attributes.size,
						onChange: function ( v ) { setAttributes( { size: v } ); },
						min: 16,
						max: 300,
					} ),
					el( TextControl, {
						label: __( 'Color (optional)', 'devicons-elementor' ),
						value: attributes.color,
						onChange: function ( v ) { setAttributes( { color: v } ); },
						placeholder: '#61DBFB',
					} ),
					el( ToggleControl, {
						label: __( 'Use brand colors', 'devicons-elementor' ),
						checked: attributes.colored,
						onChange: function ( v ) { setAttributes( { colored: v } ); },
					} ),
					el( SelectControl, {
						label: __( 'Alignment', 'devicons-elementor' ),
						value: attributes.align,
						options: [
							{ label: __( 'Left', 'devicons-elementor' ), value: 'left' },
							{ label: __( 'Center', 'devicons-elementor' ), value: 'center' },
							{ label: __( 'Right', 'devicons-elementor' ), value: 'right' },
						],
						onChange: function ( v ) { setAttributes( { align: v } ); },
					} ),
					el( SelectControl, {
						label: __( 'Hover Effect', 'devicons-elementor' ),
						value: attributes.hover,
						options: [
							{ label: __( 'None', 'devicons-elementor' ), value: '' },
							{ label: __( 'Grow', 'devicons-elementor' ), value: 'grow' },
							{ label: __( 'Spin', 'devicons-elementor' ), value: 'spin' },
						],
						onChange: function ( v ) { setAttributes( { hover: v } ); },
					} ),
					el( TextControl, {
						label: __( 'Link (optional)', 'devicons-elementor' ),
						value: attributes.link,
						onChange: function ( v ) { setAttributes( { link: v } ); },
						placeholder: 'https://...',
					} )
				)
			);

			var preview = el(
				'div',
				{ style: wrapperStyle, className: 'devicons-el-block-editor-preview' },
				el(
					'div',
					{
						onClick: openPicker,
						style: { cursor: 'pointer', display: 'inline-block', border: '1px dashed #ccc', padding: '16px', borderRadius: '4px' },
						title: __( 'Click to change icon', 'devicons-elementor' ),
					},
					el( 'i', { className: iconClass, style: previewStyle } )
				)
			);

			return el( element.Fragment, {}, inspector, preview );
		},

		save: function () {
			// Server-side render via render_callback.
			return null;
		},
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor || window.wp.editor, window.wp.components, window.wp.i18n );
