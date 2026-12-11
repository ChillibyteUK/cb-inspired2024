/* Front-end init for the CB Awards slider. Requires Swiper (css/vendor/swiper-bundle.min.*). */
( function () {
	function init() {
		if ( typeof Swiper === 'undefined' ) {
			return;
		}
		document.querySelectorAll( '.awards__swiper' ).forEach( function ( el ) {
			if ( el.dataset.swiperReady ) {
				return;
			}
			el.dataset.swiperReady = '1';
			var scope = el.parentElement || document;
			var reduced = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
			var swiper = new Swiper( el, {
				// Slides are as wide as their logo (see cb-awards.css), so the gap between any two is the
				// same whether the logos are portrait or landscape.
				slidesPerView: 'auto',
				spaceBetween: 40,
				slidesPerGroup: 1,
				loop: true,
				loopAdditionalSlides: 6,
				// Continuous glide: one long linear slide after another with no pause (easing set in cb-awards.css).
				speed: reduced ? 0 : 8000,
				autoplay: reduced ? false : { delay: 0, disableOnInteraction: false },
				allowTouchMove: true,
				breakpoints: {
					768: { spaceBetween: 64 },
				},
			} );

			// Constant drift speed whatever the logo widths: each step lasts as long as it takes to cover
			// the next logo's width (plus gap) at PX_PER_SEC.
			if ( ! reduced ) {
				var PX_PER_SEC = 36;
				var setStepSpeed = function () {
					var slide = swiper.slides[ swiper.activeIndex ];
					if ( slide ) {
						var gap = typeof swiper.params.spaceBetween === 'number' ? swiper.params.spaceBetween : 0;
						swiper.params.speed = Math.round( ( ( slide.offsetWidth + gap ) / PX_PER_SEC ) * 1000 );
					}
				};
				setStepSpeed();
				swiper.on( 'slideChange', setStepSpeed );
			}

			// Arrows nudge one logo at a time, quickly, then the glide carries on.
			var prev = scope.querySelector( '.swiper-button-prev' );
			var next = scope.querySelector( '.swiper-button-next' );
			var nudge = function ( dir ) {
				return function () {
					var t = reduced ? 0 : 700;
					dir > 0 ? swiper.slideNext( t ) : swiper.slidePrev( t );
				};
			};
			if ( prev ) {
				prev.addEventListener( 'click', nudge( -1 ) );
			}
			if ( next ) {
				next.addEventListener( 'click', nudge( 1 ) );
			}

			// Freeze exactly where it is while the pointer or keyboard focus is on the slider, resume after.
			if ( swiper.autoplay && ! reduced ) {
				var hold = function () {
					var t = swiper.getTranslate();
					swiper.autoplay.stop();
					swiper.setTransition( 0 );
					swiper.setTranslate( t );
					// Frozen mid-slide: no transitionend will fire, so clear Swiper's flags or it can never advance again.
					swiper.animating = false;
					swiper.autoplay.paused = false;
				};
				var go = function () {
					swiper.autoplay.start();
				};
				el.addEventListener( 'mouseenter', hold );
				el.addEventListener( 'mouseleave', go );
				el.addEventListener( 'focusin', hold );
				el.addEventListener( 'focusout', go );
			}
		} );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
