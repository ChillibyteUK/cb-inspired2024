// Pause/play button for the award marquee.
export function initMarquee() {
	document.querySelectorAll( '.cb-award-marquee' ).forEach( ( el ) => {
		const btn = el.querySelector( '.cb-award-marquee__pause' );
		if ( ! btn ) {
			return;
		}
		btn.addEventListener( 'click', () => {
			const paused = el.classList.toggle( 'is-paused' );
			btn.setAttribute( 'aria-pressed', String( paused ) );
			btn.textContent = paused ? 'Play' : 'Pause';
		} );
	} );
}
