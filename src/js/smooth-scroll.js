/**
 * Lenis smooth scroll (vendored, js/vendor/lenis.min.js — a global `Lenis`).
 * Skipped for visitors who prefer reduced motion and when the library isn't loaded.
 * Anchor links glide to their target, clear of the fixed header; modal <dialog>s
 * (lightbox, video) pause it so the page behind doesn't scroll.
 */
export function initSmoothScroll() {
	if ( typeof Lenis === 'undefined' ) {
		return;
	}
	if ( window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}

	const navHeight = () => parseFloat( getComputedStyle( document.documentElement ).getPropertyValue( '--nav-height' ) ) * 16 || 64;

	const lenis = new Lenis( {
		anchors: { offset: -( navHeight() + 16 ) },
	} );

	const raf = ( time ) => {
		lenis.raf( time );
		requestAnimationFrame( raf );
	};
	requestAnimationFrame( raf );

	// Modal dialogs own the scroll while open.
	document.addEventListener(
		'toggle',
		( e ) => {
			if ( e.target instanceof HTMLDialogElement ) {
				e.newState === 'open' ? lenis.stop() : lenis.start();
			}
		},
		true
	);
	document.addEventListener( 'close', ( e ) => e.target instanceof HTMLDialogElement && lenis.start(), true );

	window.cbLenis = lenis;
}
