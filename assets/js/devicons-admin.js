/* global jQuery, DeviconsElPicker */
( function ( $ ) {
	'use strict';

	var icons = [];

	function loadIcons() {
		$.getJSON( DeviconsElPicker.restUrl, function ( data ) {
			icons = data || [];
			renderGrid( '' );
		} );
	}

	function renderGrid( filter ) {
		var $grid = $( '#devicons-el-admin-grid' );
		$grid.empty();

		filter = ( filter || '' ).toLowerCase().trim();

		var filtered = icons.filter( function ( icon ) {
			if ( ! filter ) {
				return true;
			}
			if ( icon.name.toLowerCase().indexOf( filter ) !== -1 ) {
				return true;
			}
			if ( icon.tags && icon.tags.join( ' ' ).toLowerCase().indexOf( filter ) !== -1 ) {
				return true;
			}
			return false;
		} );

		// Limit initial unfiltered render for performance; search narrows it down.
		var toRender = filter ? filtered : filtered.slice( 0, 240 );

		var html = '';
		toRender.forEach( function ( icon ) {
			html +=
				'<div class="devicons-el-admin-icon" data-name="' + icon.name + '" data-variant="' + icon.variant + '" data-class="' + icon.class + '">' +
				'<i class="' + icon.class + '"></i>' +
				'<span>' + icon.name + '</span>' +
				'</div>';
		} );

		$grid.html( html );

		if ( ! filter ) {
			$grid.append( '<p class="description" style="grid-column:1/-1;">Showing first 240 icons — use search to find more.</p>' );
		}
	}

	$( document ).on( 'input', '#devicons-el-admin-search', function () {
		renderGrid( $( this ).val() );
	} );

	$( document ).on( 'click', '.devicons-el-admin-icon', function () {
		var iconClass = $( this ).data( 'class' );
		var colored = $( '#devicons-el-colored-toggle' ).is( ':checked' );
		var iconAttr = colored ? iconClass + ' colored' : iconClass;
		var shortcode = '[devicon icon="' + iconAttr + '" size="48"]';

		$( '#devicons-el-shortcode-output' ).val( shortcode );
		$( '#devicons-el-shortcode-box' ).show();
		$( 'html, body' ).animate( { scrollTop: $( '#devicons-el-shortcode-box' ).offset().top - 40 }, 300 );
	} );

	$( document ).on( 'click', '#devicons-el-copy-btn', function () {
		var $input = $( '#devicons-el-shortcode-output' );
		$input.select();
		document.execCommand( 'copy' );

		var $btn = $( this );
		var original = $btn.text();
		$btn.text( 'Copied!' );
		setTimeout( function () {
			$btn.text( original );
		}, 1500 );
	} );

	$( function () {
		if ( $( '#devicons-el-admin-grid' ).length ) {
			loadIcons();
		}
	} );
} )( jQuery );
