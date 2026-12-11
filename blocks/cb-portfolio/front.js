/* Front-end init for the CB Portfolio slider. Requires Swiper (css/vendor/swiper-bundle.min.*). */
( function () {
	function init() {
		if ( typeof Swiper === 'undefined' ) {
			return;
		}
		document.querySelectorAll( '.portfolio__swiper' ).forEach( function ( el ) {
			if ( el.dataset.swiperReady ) {
				return;
			}
			el.dataset.swiperReady = '1';
			var scope = el.closest( '.portfolio' ) || document;
			var reduced = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
			var swiper = new Swiper( el, {
				effect: 'slide',
				speed: 500,
				slidesPerView: 2,
				spaceBetween: 16,
				slidesPerGroup: 1,
				loop: true,
				// Pauses while hovered or focused (handlers below). Keeps going after a manual click.
				autoplay: reduced ? false : { delay: 4000, disableOnInteraction: false },
				navigation: {
					nextEl: scope.querySelector( '.swiper-button-next' ),
					prevEl: scope.querySelector( '.swiper-button-prev' ),
				},
				breakpoints: {
					0: { slidesPerView: 1 },
					576: { slidesPerView: 2 },
				},
			} );

			// Pause while the pointer or keyboard focus is on the slider.
			if ( swiper.autoplay && ! reduced ) {
				var stop = function () {
					swiper.autoplay.stop();
				};
				var start = function () {
					swiper.autoplay.start();
				};
				el.addEventListener( 'mouseenter', stop );
				el.addEventListener( 'mouseleave', start );
				el.addEventListener( 'focusin', stop );
				el.addEventListener( 'focusout', start );
			}
		} );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
