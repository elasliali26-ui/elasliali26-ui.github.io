/* Sigharal Mubdiin — small vanilla JS: mobile menu, search panel, sticky buy bar. */
( function () {
	'use strict';
	var d = document;
	var i18n = window.smTheme || { menuOpen: 'Open menu', menuClose: 'Close menu' };

	// Mobile menu.
	var toggle = d.querySelector( '.sm-header__toggle' );
	var nav = d.getElementById( 'sm-nav' );
	var backdrop;
	function setMenu( open ) {
		if ( ! nav || ! toggle ) {
			return;
		}
		nav.classList.toggle( 'is-open', open );
		d.body.classList.toggle( 'sm-nav-open', open );
		toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		toggle.setAttribute( 'aria-label', open ? i18n.menuClose : i18n.menuOpen );
		if ( open ) {
			backdrop = d.createElement( 'div' );
			backdrop.className = 'sm-nav-backdrop';
			backdrop.addEventListener( 'click', function () { setMenu( false ); } );
			d.body.appendChild( backdrop );
			var first = nav.querySelector( 'a' );
			if ( first ) { first.focus(); }
		} else if ( backdrop ) {
			backdrop.remove();
			backdrop = null;
		}
	}
	if ( toggle ) {
		toggle.addEventListener( 'click', function () {
			setMenu( toggle.getAttribute( 'aria-expanded' ) !== 'true' );
		} );
	}
	d.addEventListener( 'keydown', function ( e ) {
		if ( e.key === 'Escape' && nav && nav.classList.contains( 'is-open' ) ) {
			setMenu( false );
			toggle.focus();
		}
	} );

	// Search panel.
	var sBtn = d.querySelector( '.sm-search-toggle' );
	var sPanel = d.getElementById( 'sm-search' );
	if ( sBtn && sPanel ) {
		sBtn.addEventListener( 'click', function () {
			var open = sPanel.hasAttribute( 'hidden' );
			sPanel.toggleAttribute( 'hidden', ! open );
			sBtn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			if ( open ) {
				var input = sPanel.querySelector( 'input[type="search"]' );
				if ( input ) { input.focus(); }
			}
		} );
	}

	// Sticky buy bar (mobile): visible whenever the add-to-cart form is off screen.
	var bar = d.querySelector( '.sm-sticky-cart' );
	var form = d.querySelector( 'form.cart' );
	if ( bar && form && 'IntersectionObserver' in window ) {
		new IntersectionObserver( function ( entries ) {
			var e = entries[ 0 ];
			bar.hidden = e.isIntersecting;
		} ).observe( form );
		bar.querySelector( 'a' ).addEventListener( 'click', function ( ev ) {
			ev.preventDefault();
			form.scrollIntoView( { behavior: 'smooth', block: 'center' } );
		} );
	}
} )();
