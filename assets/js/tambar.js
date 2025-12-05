'use strict';

window.addEventListener( 'load', e => {
	/** Get admin bar */
	const adminBar = document.querySelector( '#wpadminbar' );

	/** Create switcher */
	const tambarHideSwitch = document.createElement( 'div' );
	tambarHideSwitch.setAttribute( 'id', 'wpadminbar-tambar-hide-switch' );
	tambarHideSwitch.setAttribute( 'onclick', 'toggleAdminBarHideMode()' );

	/** Create switcher icon */
	const tambarHideSwitchIcon = document.createElement( 'div' );
	tambarHideSwitchIcon.setAttribute( 'id', 'wpadminbar-tambar-hide-switch-icon' );

	/** Append icon */
	tambarHideSwitch.appendChild( tambarHideSwitchIcon );

	/** Append switcher */
	adminBar.appendChild( tambarHideSwitch );
});

function toggleAdminBarHideMode () {
	/** Get body */
	const body = document.querySelector( 'body' );

	/** Toggle class */
	body.classList.toggle( 'admin-bar-hidden' );

	/** Get is class active */
	const isHidden = body.classList.contains( 'admin-bar-hidden' );

	/** Rewrite cookie */
	document.cookie = `tambar-admin-bar-hidden=${isHidden}; path=/; expires=Fri, 31 Dec 9999 23:59:59 GMT`;
}