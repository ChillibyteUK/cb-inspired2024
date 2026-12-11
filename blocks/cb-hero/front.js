/**
 * Crossfade carousel for .hero blocks (cb-hero, cb-short-hero).
 * Replaces Bootstrap's carousel: auto-advances every 5s, pauses on hover/focus,
 * indicator buttons jump to a slide. A small pause/play button (WCAG 2.2.2) is added bottom right;
 * visitors who prefer reduced motion get the carousel paused on load. Plain script, safe with
 * `defer`; idempotent.
 */
( function () {
	var INTERVAL = 5000;

	function init( carousel ) {
		if ( carousel.dataset.carouselReady ) {
			return;
		}
		carousel.dataset.carouselReady = '1';

		var items = carousel.querySelectorAll( '.carousel-item' );
		var dots = carousel.querySelectorAll( '.carousel-indicators button' );
		if ( items.length < 2 ) {
			return;
		}

		var current = 0;
		var timer = null;
		var userPaused = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

		function show( index ) {
			current = ( index + items.length ) % items.length;
			items.forEach( function ( item, i ) {
				item.classList.toggle( 'active', i === current );
			} );
			dots.forEach( function ( dot, i ) {
				dot.classList.toggle( 'active', i === current );
				dot.setAttribute( 'aria-current', i === current ? 'true' : 'false' );
			} );
		}

		function start() {
			stop();
			if ( userPaused ) {
				return;
			}
			timer = window.setInterval( function () {
				show( current + 1 );
			}, INTERVAL );
		}

		function stop() {
			if ( timer ) {
				window.clearInterval( timer );
				timer = null;
			}
		}

		var PAUSE = '<svg width="12" height="12" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" focusable="false"><rect x="3" y="2" width="3.5" height="12" rx="0.5"/><rect x="9.5" y="2" width="3.5" height="12" rx="0.5"/></svg>';
		var PLAY = '<svg width="12" height="12" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" focusable="false"><path d="M4 2.5v11a.5.5 0 0 0 .77.42l8.5-5.5a.5.5 0 0 0 0-.84l-8.5-5.5A.5.5 0 0 0 4 2.5z"/></svg>';
		var wrap = document.createElement( 'div' );
		wrap.className = 'hero__controls container-xl';
		var btn = document.createElement( 'button' );
		btn.type = 'button';
		btn.className = 'hero__pause';
		wrap.appendChild( btn );
		carousel.appendChild( wrap );

		function syncButton() {
			btn.innerHTML = userPaused ? PLAY : PAUSE;
			btn.setAttribute( 'aria-label', userPaused ? 'Play image slideshow' : 'Pause image slideshow' );
			carousel.classList.toggle( 'is-paused', userPaused );
		}
		btn.addEventListener( 'click', function () {
			userPaused = ! userPaused;
			syncButton();
			userPaused ? stop() : start();
		} );
		syncButton();

		dots.forEach( function ( dot, i ) {
			dot.addEventListener( 'click', function () {
				show( i );
				start();
			} );
		} );

		carousel.addEventListener( 'mouseenter', stop );
		carousel.addEventListener( 'mouseleave', start );
		carousel.addEventListener( 'focusin', stop );
		carousel.addEventListener( 'focusout', start );
		document.addEventListener( 'visibilitychange', function () {
			if ( document.hidden ) {
				stop();
			} else {
				start();
			}
		} );

		start();
	}

	function run() {
		document.querySelectorAll( '.hero [data-carousel]' ).forEach( init );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', run );
	} else {
		run();
	}
}() );
