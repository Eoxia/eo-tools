/**
 * EO Tools: "Apparence" panel of the login and registration screens.
 * Native WordPress color pickers and a live preview driven by the same CSS
 * variables as wp-login.php (assets/css/login-screen.css).
 */
( function ( $ ) {
	'use strict';

	$( function () {
		var $panel = $( '#eo-lp-style-panel' );
		if ( ! $panel.length ) {
			return;
		}

		var preview = $panel.find( '.eo-lp-style-preview' ).get( 0 );
		var $accent = $( '#eo-login-style-accent' );
		var $accentText = $( '#eo-login-style-accent-text' );

		/**
		 * Black or white text, whichever reads best on a hex color.
		 *
		 * @param {string} hex Color.
		 * @return {string} Text color.
		 */
		function contrastText( hex ) {
			var m = /^#?([0-9a-f]{3}|[0-9a-f]{6})$/i.exec( hex || '' );
			if ( ! m ) {
				return '#fff';
			}
			var h = 3 === m[ 1 ].length ? m[ 1 ].replace( /(.)/g, '$1$1' ) : m[ 1 ];
			var r = parseInt( h.substr( 0, 2 ), 16 );
			var g = parseInt( h.substr( 2, 2 ), 16 );
			var b = parseInt( h.substr( 4, 2 ), 16 );
			return 0.299 * r + 0.587 * g + 0.114 * b > 165 ? '#1d2327' : '#fff';
		}

		function value( $input, color ) {
			return 'string' === typeof color ? color : $input.val();
		}

		function refresh() {
			var accent = $accent.val() || $accent.data( 'fallback' );
			preview.style.setProperty( '--eo-login-accent', accent );
			preview.style.setProperty( '--eo-login-accent-text', $accentText.val() || contrastText( accent ) );
			$panel.find( '.eo-lp-color' ).not( $accent ).not( $accentText ).each( function () {
				var $input = $( this );
				preview.style.setProperty( $input.data( 'var' ), $input.val() || $input.data( 'default-color' ) );
			} );
		}

		$panel.find( '.eo-lp-color' ).each( function () {
			var $input = $( this );
			$input.wpColorPicker( {
				change: function ( event, ui ) {
					$input.val( value( $input, ui.color.toString() ) );
					refresh();
				},
				clear: function () {
					// The clear button empties the field after this callback.
					setTimeout( refresh, 0 );
				},
			} );
		} );

		$( '#eo-login-style-radius' ).on( 'input change', function () {
			preview.style.setProperty( '--eo-login-card-radius', this.value + 'px' );
			$panel.find( 'output[for="eo-login-style-radius"]' ).text( this.value );
		} ).trigger( 'input' );

		$panel.find( 'input[name="eo_login_style[background]"]' ).on( 'change', function () {
			preview.classList.toggle( 'is-solid', 'solid' === this.value && this.checked );
		} );

		refresh();

		// Open from the palette buttons of the login and registration cards.
		$( document ).on( 'click', '.eo-lp-style-btn', function () {
			$( '.eo-lp-editor-panel' ).hide();
			$panel.prop( 'hidden', false );
			$panel.get( 0 ).scrollIntoView( { behavior: 'smooth', block: 'start' } );
		} );

		$panel.on( 'click', '.eo-lp-style-close', function () {
			$panel.prop( 'hidden', true );
		} );

		// The security panel and this one share the same place.
		$( document ).on( 'click', '.eo-lp-edit-btn', function () {
			$panel.prop( 'hidden', true );
		} );
	} );
}( jQuery ) );
