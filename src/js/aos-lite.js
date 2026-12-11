/**
 * Lightweight stand-in for the AOS library: reveals elements carrying
 * data-aos="fade|fade-up|fade-down|fade-left|fade-right|zoom-in" once they
 * scroll into view (once only). Markup is unchanged from the AOS days;
 * supports data-aos-delay and data-aos-duration. Like AOS it only looks at
 * the vertical position, so slides clipped inside a horizontal carousel still
 * reveal. Honours prefers-reduced-motion.
 */
export function initAos() {
	let els = [ ...document.querySelectorAll( '[data-aos]' ) ];
	if ( ! els.length || window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}

	document.documentElement.classList.add( 'aos-ready' );

	els.forEach( ( el ) => {
		const delay = el.getAttribute( 'data-aos-delay' );
		const duration = el.getAttribute( 'data-aos-duration' );
		if ( delay ) {
			el.style.transitionDelay = `${ parseInt( delay, 10 ) }ms`;
		}
		if ( duration ) {
			el.style.transitionDuration = `${ parseInt( duration, 10 ) }ms`;
		}
	} );

	const check = () => {
		const limit = window.innerHeight * 0.9;
		els = els.filter( ( el ) => {
			const rect = el.getBoundingClientRect();
			if ( rect.top < limit && rect.bottom > 0 ) {
				el.classList.add( 'aos-animate' );
				return false;
			}
			return true;
		} );
		if ( ! els.length ) {
			window.removeEventListener( 'scroll', check );
			window.removeEventListener( 'resize', check );
		}
	};

	window.addEventListener( 'scroll', check, { passive: true } );
	window.addEventListener( 'resize', check );
	check();
}
