// Pause/play control for the home hero's background video (WCAG 2.2.2).
// Visitors who prefer reduced motion get the video paused on load.
export function initVideoHero() {
	document.querySelectorAll( '.video_hero' ).forEach( ( hero ) => {
		const video = hero.querySelector( '.video_hero__video' );
		const btn = hero.querySelector( '.video_hero__pause' );
		if ( ! video || ! btn ) {
			return;
		}

		const sync = () => {
			const paused = video.paused;
			hero.classList.toggle( 'is-paused', paused );
			const label = paused ? btn.dataset.labelPlay : btn.dataset.labelPause;
			btn.setAttribute( 'aria-label', label );
		};

		if ( window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
			video.removeAttribute( 'autoplay' );
			video.pause();
		}

		btn.addEventListener( 'click', () => {
			if ( video.paused ) {
				const p = video.play();
				if ( p && p.catch ) {
					p.catch( () => {} );
				}
			} else {
				video.pause();
			}
		} );
		video.addEventListener( 'play', sync );
		video.addEventListener( 'pause', sync );
		sync();
	} );
}
