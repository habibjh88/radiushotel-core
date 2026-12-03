/**
 * RadiusHotel meta boxes: tabs, changed-field markers, reset, conditional fields,
 * colour picker and media uploader.
 */
( function ( $ ) {
	'use strict';

	var TAB_KEY = 'nzm:tab';

	/** A field's current value: checked radio, or the input / select. */
	function valueOf( $field ) {
		var $radio = $field.find( 'input[type=radio]' );
		if ( $radio.length ) {
			return String( $radio.filter( ':checked' ).val() || '' );
		}
		return String( $field.find( '.nzm-control' ).find( 'input:not([type=button]), select, textarea' ).first().val() || '' );
	}

	function setValue( $field, value ) {
		var $radio = $field.find( 'input[type=radio]' );
		if ( $radio.length ) {
			$radio.filter( function () {
				return this.value === value;
			} ).prop( 'checked', true ).trigger( 'change' );
			return;
		}
		var $color = $field.find( '.radiushotel-metabox-colorpicker' );
		if ( $color.length ) {
			$color.wpColorPicker( 'color', value );
			if ( '' === value ) {
				$field.find( '.wp-picker-clear' ).trigger( 'click' );
			}
			return;
		}
		var $image = $field.find( '.radiushotel-metabox-image' );
		if ( $image.length && '' === value ) {
			$image.find( '.radiushotel-metabox-image-remove' ).trigger( 'click' );
			return;
		}
		$field.find( 'input:not([type=button]), select, textarea' ).first().val( value ).trigger( 'change' );
	}

	function isCustom( $field ) {
		var def = String( $field.data( 'default' ) );
		var val = valueOf( $field );
		return val !== def && ! ( '' === val && 'default' === def );
	}

	/** Changed markers, tab counts, the status line and conditional fields. */
	function refresh( $box ) {
		var values = {};
		$box.find( '[data-nzm-field]' ).each( function () {
			values[ this.getAttribute( 'data-nzm-field' ) ] = valueOf( $( this ) );
		} );

		var total = 0;
		$box.find( '[data-nzm-field]' ).each( function () {
			var $f = $( this );
			var rule = $f.data( 'show-if' );
			var show = true;
			if ( rule ) {
				$.each( rule, function ( key, allowed ) {
					if ( key in values && allowed.indexOf( values[ key ] ) < 0 ) {
						show = false;
					}
				} );
			}
			$f.prop( 'hidden', ! show );
			var custom = isCustom( $f );
			$f.toggleClass( 'is-custom', custom );
			total += custom ? 1 : 0;
		} );

		$box.find( '[data-nzm-panel]' ).each( function () {
			var n = $( this ).find( '.nzm-field.is-custom' ).length;
			var $count = $box.find( '[data-nzm-tab="' + this.getAttribute( 'data-nzm-panel' ) + '"] [data-nzm-count]' );
			$count.text( n ).prop( 'hidden', ! n );
		} );

		var $status = $box.find( '[data-nzm-status]' );
		if ( $status.length ) {
			var text = 0 === total ? $status.data( 'none' ) : ( 1 === total ? $status.data( 'one' ) : String( $status.data( 'many' ) ).replace( '%d', total ) );
			$status.text( text ).toggleClass( 'is-custom', total > 0 );
			$box.find( '[data-nzm-reset-all]' ).prop( 'disabled', ! total );
		}
	}

	/* ---------- tabs (arrow keys move between them, the last one is remembered) ---------- */

	function select( $box, slug, focus ) {
		var $tab = $box.find( '[data-nzm-tab="' + slug + '"]' );
		if ( ! $tab.length ) {
			return;
		}
		$box.find( '[data-nzm-tab]' ).attr( { 'aria-selected': 'false', tabindex: '-1' } );
		$tab.attr( { 'aria-selected': 'true', tabindex: '0' } );
		$box.find( '[data-nzm-panel]' ).prop( 'hidden', true ).filter( '[data-nzm-panel="' + slug + '"]' ).prop( 'hidden', false );
		if ( focus ) {
			$tab.trigger( 'focus' );
		}
		try {
			window.localStorage.setItem( TAB_KEY, slug );
		} catch ( e ) {}
	}

	$( document ).on( 'click', '[data-nzm-tab]', function () {
		select( $( this ).closest( '[data-nzm]' ), this.getAttribute( 'data-nzm-tab' ) );
	} );

	$( document ).on( 'keydown', '[data-nzm-tab]', function ( e ) {
		var keys = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1, Home: 'first', End: 'last' };
		if ( ! ( e.key in keys ) ) {
			return;
		}
		e.preventDefault();
		var $box = $( this ).closest( '[data-nzm]' );
		var $tabs = $box.find( '[data-nzm-tab]' );
		var i = $tabs.index( this );
		var step = keys[ e.key ];
		var next = 'first' === step ? 0 : ( 'last' === step ? $tabs.length - 1 : ( i + step + $tabs.length ) % $tabs.length );
		select( $box, $tabs.eq( next ).attr( 'data-nzm-tab' ), true );
	} );

	/* ---------- reset ---------- */

	$( document ).on( 'click', '[data-nzm-reset]', function () {
		var $f = $( this ).closest( '[data-nzm-field]' );
		setValue( $f, String( $f.data( 'default' ) ) );
		refresh( $f.closest( '[data-nzm]' ) );
	} );

	$( document ).on( 'click', '[data-nzm-reset-all]', function () {
		var $box = $( this ).closest( '[data-nzm]' );
		$box.find( '.nzm-field.is-custom' ).each( function () {
			setValue( $( this ), String( $( this ).data( 'default' ) ) );
		} );
		refresh( $box );
	} );

	$( document ).on( 'change input', '[data-nzm] input, [data-nzm] select, [data-nzm] textarea', function () {
		refresh( $( this ).closest( '[data-nzm]' ) );
	} );

	/* ---------- media ---------- */

	$( document ).on( 'click', '.radiushotel-metabox-image-select', function ( e ) {
		e.preventDefault();
		var $wrap = $( this ).closest( '.radiushotel-metabox-image' );
		var frame = wp.media( { multiple: false, library: { type: 'image' } } );

		frame.on( 'select', function () {
			var file = frame.state().get( 'selection' ).first().toJSON();
			var url = file.sizes && file.sizes.medium ? file.sizes.medium.url : file.url;
			$wrap.find( '.radiushotel-metabox-image-id' ).val( file.id ).trigger( 'change' );
			$wrap.find( '.radiushotel-metabox-image-preview' ).attr( 'src', url );
			$wrap.addClass( 'has-image' );
		} );
		frame.open();
	} );

	$( document ).on( 'click', '.radiushotel-metabox-image-remove', function ( e ) {
		e.preventDefault();
		var $wrap = $( this ).closest( '.radiushotel-metabox-image' );
		$wrap.find( '.radiushotel-metabox-image-id' ).val( '' ).trigger( 'change' );
		$wrap.find( '.radiushotel-metabox-image-preview' ).attr( 'src', '' );
		$wrap.removeClass( 'has-image' );
	} );

	/* ---------- start ---------- */

	$( function () {
		$( '.radiushotel-metabox-colorpicker' ).each( function () {
			var $input = $( this );
			$input.wpColorPicker( {
				change: function () {
					setTimeout( function () {
						refresh( $input.closest( '[data-nzm]' ) );
					} );
				},
				clear: function () {
					setTimeout( function () {
						refresh( $input.closest( '[data-nzm]' ) );
					} );
				},
			} );
		} );

		var saved = '';
		try {
			saved = window.localStorage.getItem( TAB_KEY ) || '';
		} catch ( e ) {}
		$( '[data-nzm]' ).each( function () {
			var $box = $( this );
			if ( saved ) {
				select( $box, saved );
			}
			refresh( $box );
		} );
	} );
}( jQuery ) );
