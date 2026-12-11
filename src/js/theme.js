import { initNavToggle } from './nav-toggle';
import { initNavDropdowns } from './nav-dropdown';
import { initDialogs } from './dialog';
import { initVideoFacades } from './video-facade';
import { initAos } from './aos-lite';
import { initLightbox } from './lightbox';
import { initMarquee } from './marquee';
import { initVideoHero } from './video-hero';
import { initSmoothScroll } from './smooth-scroll';

document.addEventListener('DOMContentLoaded', () => {
	initNavToggle();
	initNavDropdowns();
	initDialogs();
	initVideoFacades();
	initAos();
	initLightbox();
	initMarquee();
	initVideoHero();
	initSmoothScroll();
});
