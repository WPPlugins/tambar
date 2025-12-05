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
	static set ( name, value, days = 7 ) {
		let date = new Date();
		date.setTime( date.getTime() + ( days * 24 * 60 * 60 *1000 ) );
		const expires = date.toGMTString();

		document.cookie = `${name}=${value}; expires=${expires}; path=/`;
	}
}

/* Tambar class */
class Tambar {
	constructor() {
		this.createTambarSwitcher();
		this.setHTMLClasses();
	}

	/* Create Tambar switcher */
	createTambarSwitcher () {
		/* Create switcher elements */
		this.tambarSwitcher = document.createElement( 'div' );
		this.tambarSwitcherIcon = document.createElement( 'div' );

		/* Set switcher element */
		this.tambarSwitcher.classList.add( 'tambar-switcher' );
		this.tambarSwitcher.addEventListener( 'click', e => Tambar.toggleWPAdminBar() );

		/* Set switcher icon element */
		this.tambarSwitcherIcon.classList.add( 'tambar-icon' );

		/* Show switcher */
		this.tambarSwitcher.appendChild( this.tambarSwitcherIcon );
		Tambar.getWPAdminBar.appendChild( this.tambarSwitcher );
	}
	/* Check admin bar status and set html tag classes */
	setHTMLClasses () {
		if ( Cookies.get( Tambar.cookiesNames( 'admin_bar_position' ) ) == 'bottom' ) {
			Tambar.getHTMLTag.classList.add( 'admin-bar-bottom' );
		}
		if ( Cookies.get( Tambar.cookiesNames( 'is_visible' ) ) == 0 ) {
			Tambar.getHTMLTag.classList.add( 'admin-bar-hidden' );
		}
	}

	/* Toggle admin bar */
	static toggleWPAdminBar () {
		Tambar.getHTMLTag.classList.toggle( 'admin-bar-hidden' );

		let cookieValue = 1;
		if ( Tambar.getHTMLTag.classList.contains( 'admin-bar-hidden' ) ) cookieValue = 0;

		Cookies.set( Tambar.cookiesNames( 'is_visible' ), cookieValue );
	}

	/* Get cookie name */
	static cookiesNames ( slug ) {
		const cookiesNames = {
			is_visible: 'tambar_is_visible',
			plugin_dir: 'tambar_plugin_dir',
			assets_dir: 'tambar_assets_dir',

			admin_bar_position: 'tambar_admin_bar_position',
		};

		return cookiesNames[ slug ];
	}

	/* Get HTML tag */
	static get getHTMLTag () { return document.querySelector( 'html' ); }
	/* Get WP admin bar */
	static get getWPAdminBar () { return document.querySelector( '#wpadminbar' ); }
}

/* Add new HTML to admin bar after page load */
window.addEventListener( 'load', e => {
	new Tambar();

	setTimeout( () => {
		Tambar.getHTMLTag.classList.add( 'tambar-loaded' );
	}, 1 );
});

/* Shortcut to show/hide */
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