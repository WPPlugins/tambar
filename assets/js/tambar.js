'use strict';

/* Cookies class */
class Cookies {
	/* Get cookie by name */
	static get ( name ) {
		const matches = document.cookie.match( new RegExp(
			"(?:^|; )" + name.replace( /([\.$?*|{}\(\)\[\]\\\/\+^])/g, '\\$1' ) + "=([^;]*)"
		));
		return matches ? decodeURIComponent( matches[ 1 ] ) : undefined;
	}

	/* Set cookie */
	static set ( name, value ) {
		document.cookie = `${name}=${value}`;
	}
}

/* Tambar class */
class Tambar {
	constructor() {
		/* Create switcher elements */
		this.tambarSwitcher = document.createElement( 'div' );
		this.tambarSwitcherIcon = document.createElement( 'div' );

		/* Set switcher element */
		this.tambarSwitcher.classList.add( 'tambar-switcher' );
		this.tambarSwitcher.setAttribute( 'onclick', 'Tambar.toggleWPAdminBar()' );

		/* Set switcher icon element */
		this.tambarSwitcherIcon.classList.add( 'tambar-icon' );

		/* Show switcher */
		this.tambarSwitcher.appendChild( this.tambarSwitcherIcon );
		Tambar.WPAdminBar.appendChild( this.tambarSwitcher );

		/* Set admin bar position html class */
		if ( Tambar.cookieName( 'position' ) ) {
			Tambar.setHTMLAdminBarPositionClass( Cookies.get( Tambar.cookieName( 'position' ) ) );
		}
		/* Set visibility class */
		if ( !Tambar.isWPAdminBarVisible ) {
			Tambar.hideWPAdminBar();
		}
	}

	/* Cookie name */
	static cookieName ( name ) {
		const cookiesNames = {
			position:  'tambar_position',
			is_hidden: 'tambar_is_visible',
		};

		return cookiesNames[ name ];
	}

	/* Get HTML tag */
	static get html () {
		return document.querySelector( 'html' );
	}
	/* Hide admin bar */
	static setHTMLAdminBarPositionClass ( position ) {
		const classes = {
			bottom: 'admin-bar-bottom',
		};

		for ( const className in classes ) {
			Tambar.html.classList.remove( classes[ className ] );
		}

		if ( classes[ position ] ) {
			Tambar.html.classList.add( classes[ position ] );
		}
	}
	
	/* Get WP admin bar */
	static get WPAdminBar () {
		return document.querySelector( '#wpadminbar' );
	}
	/* Toggle WP admin bar */
	static toggleWPAdminBar () {
		if ( Tambar.isWPAdminBarVisible ) Cookies.set( Tambar.cookieName( 'is_hidden' ), 0 );
		else Cookies.set( Tambar.cookieName( 'is_hidden' ), 1 );

		const html = document.querySelector( 'html' );
		html.classList.toggle( 'admin-bar-hidden' );
	}
	/* Hide admin bar */
	static hideWPAdminBar () {
		Cookies.set( Tambar.cookieName( 'is_hidden' ), 0 );

		const html = document.querySelector( 'html' );
		html.classList.add( 'admin-bar-hidden' );
	}

	/* Is WP admin bar active */
	static get isWPAdminBarVisible () {
		return parseInt( Cookies.get( Tambar.cookieName( 'is_hidden' ) ) ) == 1;
	}
}

/* Add new HTML to admin bar after page load */
window.addEventListener( 'load', e => {
	new Tambar();
	setTimeout( () => {
		Tambar.html.classList.add( 'tambar-loaded' );
	}, 1 );
	
});

window.addEventListener( 'keydown', e => {
	if (
		(!e.altKey && !e.ctrlKey && !e.metaKey && !e.shiftKey) ||
		e.key === 'Meta' ||
		e.key === 'Shift' ||
		e.key === 'Control' ||
		e.key === 'alt'
	) {
		return;
	}

	if ( e.keyCode == 40 ) {
		Tambar.toggleWPAdminBar();
	}
});