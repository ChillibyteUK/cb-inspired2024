/**
 * CB CTA — subtle parallax. The background layer (.cta__bg--parallax) overhangs its section;
 * as the section scrolls through the viewport the layer lags behind the page by about a quarter of the
 * scroll speed. Only runs while a section is on screen; skipped for reduced motion.
 */
( function () {
	if ( window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}
	const layers = Array.from( document.querySelectorAll( '.cta__bg--parallax' ) );
	if ( ! layers.length || ! ( 'IntersectionObserver' in window ) ) {
		return;
	}

	const visible = new Set();
	let ticking = false;

	// Layer speed relative to the page: 0.25 means the image moves 25% slower than the content around it
	// (so it visibly lags as you scroll), drifting through a range of RATE * (viewport + section) pixels.
	const RATE = 0.25;

	function update() {
		ticking = false;
		const vh = window.innerHeight;
		visible.forEach( ( layer ) => {
			const section = layer.parentElement.getBoundingClientRect();
			const range = RATE * ( vh + section.height );
			// 0 when the section's top meets the viewport bottom, 1 when its bottom leaves the top.
			const progress = ( vh - section.top ) / ( vh + section.height );
			const shift = ( progress - 0.5 ) * range;
			// The layer overhangs the section by just enough that its edges never show.
			layer.style.insetBlock = '-' + Math.ceil( range / 2 + 2 ) + 'px';
			layer.style.setProperty( '--cta-shift', shift.toFixed( 1 ) + 'px' );
		} );
	}

	function request() {
		if ( ! ticking ) {
			ticking = true;
			requestAnimationFrame( update );
		}
	}

	const observer = new IntersectionObserver( ( entries ) => {
		entries.forEach( ( entry ) => {
			entry.isIntersecting ? visible.add( entry.target ) : visible.delete( entry.target );
		} );
		request();
	}, { rootMargin: '10% 0px' } );
	layers.forEach( ( layer ) => observer.observe( layer ) );

	window.addEventListener( 'scroll', request, { passive: true } );
	window.addEventListener( 'resize', request );
}() );
