/* global jQuery, DeviconsElPicker */
( function ( $ ) {
	'use strict';

	var icons = [];
	var loaded = false;
	var loading = false;
	var currentCallback = null;
	var currentSelectedClass = '';

	function ensureModal() {
		if ( $( '#devicons-el-modal' ).length ) {
			return;
		}
		var modal =
			'<div id="devicons-el-modal" class="devicons-el-modal" style="display:none;">' +
			'<div class="devicons-el-modal-inner">' +
			'<div class="devicons-el-modal-header">' +
			'<input type="text" id="devicons-el-search" placeholder="Search icons (e.g. react, python, docker)..." />' +
			'<button type="button" class="devicons-el-modal-close" aria-label="Close">&times;</button>' +
			'</div>' +
			'<div class="devicons-el-modal-grid" id="devicons-el-grid"></div>' +
			'</div>' +
			'</div>';
		$( 'body' ).append( modal );
	}

	function loadIcons( cb ) {
		if ( loaded ) {
			cb();
			return;
		}
		if ( loading ) {
			setTimeout( function () {
				loadIcons( cb );
			}, 100 );
			return;
		}
		loading = true;
		$.getJSON( DeviconsElPicker.restUrl, function ( data ) {
			icons = data || [];
			loaded = true;
			loading = false;
			cb();
		} ).fail( function () {
			loading = false;
			cb();
		} );
	}

	function renderGrid( filter ) {
		var $grid = $( '#devicons-el-grid' );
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

		if ( ! filtered.length ) {
			$grid.append( '<div class="devicons-el-modal-empty">No icons found.</div>' );
			return;
		}

		var html = '';
		filtered.forEach( function ( icon ) {
			var selected = icon.class === currentSelectedClass ? ' is-selected' : '';
			html +=
				'<div class="devicons-el-icon-item' + selected + '" data-class="' + icon.class + '" data-name="' + icon.name + '" title="' + icon.class + '">' +
				'<i class="' + icon.class + '"></i>' +
				'<span>' + icon.name + '</span>' +
				'</div>';
		} );

		$grid.html( html );
	}

	function openPicker( callback, selectedClass ) {
		ensureModal();
		currentCallback = callback;
		currentSelectedClass = selectedClass || '';

		$( '#devicons-el-modal' ).css( 'display', 'flex' );
		$( '#devicons-el-search' ).val( '' ).focus();

		loadIcons( function () {
			renderGrid( '' );
		} );
	}

	function closePicker() {
		$( '#devicons-el-modal' ).hide();
		currentCallback = null;
	}

	$( document ).on( 'input', '#devicons-el-search', function () {
		renderGrid( $( this ).val() );
	} );

	$( document ).on( 'click', '.devicons-el-icon-item', function () {
		var iconClass = $( this ).data( 'class' );
		var iconName = $( this ).data( 'name' );

		if ( typeof currentCallback === 'function' ) {
			currentCallback( { class: iconClass, name: iconName } );
		}
		closePicker();
	} );

	$( document ).on( 'click', '.devicons-el-modal-close', function () {
		closePicker();
	} );

	$( document ).on( 'click', '#devicons-el-modal', function ( e ) {
		if ( e.target.id === 'devicons-el-modal' ) {
			closePicker();
		}
	} );

	$( document ).on( 'keyup', function ( e ) {
		if ( e.key === 'Escape' ) {
			closePicker();
		}
	} );

	// Generic trigger buttons: <button class="devicons-el-picker-trigger" data-target="#some-hidden-input">
	$( document ).on( 'click', '.devicons-el-picker-trigger', function () {
		var $trigger = $( this );
		var targetSelector = $trigger.data( 'target' );
		var $target = targetSelector ? $( targetSelector ) : null;
		var current = $target ? $target.val() : '';

		openPicker( function ( icon ) {
			if ( $target ) {
				$target.val( icon.class ).trigger( 'change' );
			}
			var $preview = $trigger.closest( '.devicons-el-picker-field' ).find( '.devicons-el-picker-preview i' );
			if ( $preview.length ) {
				$preview.attr( 'class', icon.class );
			}
			var $label = $trigger.closest( '.devicons-el-picker-field' ).find( '.devicons-el-picker-label' );
			if ( $label.length ) {
				$label.text( icon.name );
			}
		}, current );
	} );

	window.DeviconsElPickerAPI = {
		open: openPicker,
		close: closePicker,
	};
} )( jQuery );
