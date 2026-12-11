/*!
 * cb-inspired2024 v1.0.0 (https://github.com/ChillibyteUK/cb-inspired2024)
 * Copyright 2026 Chillibyte - DS
 * Licensed under GPL-3.0
 */
(function () {
	'use strict';

	/**
	 * Mobile nav toggle. Wires any button with aria-controls pointing at a
	 * .navbar-collapse to show/hide it and keep aria-expanded in sync — this is
	 * the entire replacement for Bootstrap's Collapse component for this use case.
	 */
	function initNavToggle() {
	  document.querySelectorAll('.navbar-toggler[aria-controls]').forEach(toggler => {
	    const target = document.getElementById(toggler.getAttribute('aria-controls'));
	    if (!target) return;
	    toggler.addEventListener('click', () => {
	      const isOpen = target.classList.toggle('is-open');
	      toggler.setAttribute('aria-expanded', String(isOpen));
	    });

	    // Close after choosing a link — expected mobile nav behaviour.
	    target.querySelectorAll('a').forEach(link => {
	      link.addEventListener('click', () => {
	        target.classList.remove('is-open');
	        toggler.setAttribute('aria-expanded', 'false');
	      });
	    });
	  });
	}

	/**
	 * Click-to-open nav dropdowns. Each dropdown-toggle button shows/hides its
	 * linked .dropdown-menu and keeps aria-expanded in sync. Clicking elsewhere,
	 * or pressing Escape, closes whatever is open — this is the entire
	 * replacement for hover-based submenus.
	 */
	function initNavDropdowns() {
	  const toggles = document.querySelectorAll('.dropdown-toggle[aria-controls]');
	  function close(toggle) {
	    const menu = document.getElementById(toggle.getAttribute('aria-controls'));
	    if (!menu) return;
	    menu.classList.remove('is-open');
	    toggle.setAttribute('aria-expanded', 'false');
	  }
	  function closeAllExcept(except) {
	    toggles.forEach(toggle => {
	      if (toggle !== except) close(toggle);
	    });
	  }
	  toggles.forEach(toggle => {
	    const menu = document.getElementById(toggle.getAttribute('aria-controls'));
	    if (!menu) return;
	    toggle.addEventListener('click', event => {
	      event.stopPropagation();
	      const isOpen = menu.classList.toggle('is-open');
	      toggle.setAttribute('aria-expanded', String(isOpen));
	      closeAllExcept(toggle);
	    });
	  });
	  document.addEventListener('click', event => {
	    if (event.target.closest('.dropdown-menu')) return;
	    closeAllExcept();
	  });
	  document.addEventListener('keydown', event => {
	    if (event.key !== 'Escape') return;
	    const openToggle = Array.from(toggles).find(toggle => toggle.getAttribute('aria-expanded') === 'true');
	    closeAllExcept();
	    if (openToggle) openToggle.focus();
	  });
	}

	/**
	 * Native <dialog> wiring — replaces Bootstrap's Modal component entirely.
	 * showModal()/close() do the heavy lifting (focus trap, Escape-to-close,
	 * ::backdrop); this just connects trigger/close buttons to a target dialog.
	 *
	 * Markup:
	 *   <button data-dialog-target="my-dialog">Open</button>
	 *   <dialog id="my-dialog">
	 *     <button data-dialog-close>Close</button>
	 *     ...
	 *   </dialog>
	 *
	 * A dialog containing <iframe data-src="..."> (click-to-play video embeds)
	 * only loads the iframe when the dialog opens — nothing is fetched or
	 * tracked until asked for — and unloads it again on close, so background
	 * playback stops the moment the modal closes.
	 */
	function initDialogs() {
	  document.querySelectorAll('[data-dialog-target]').forEach(trigger => {
	    const dialog = document.getElementById(trigger.getAttribute('data-dialog-target'));
	    if (!(dialog instanceof HTMLDialogElement)) return;
	    trigger.addEventListener('click', () => {
	      dialog.querySelectorAll('iframe[data-src]').forEach(frame => {
	        if (!frame.getAttribute('src')) frame.setAttribute('src', frame.getAttribute('data-src'));
	      });
	      dialog.showModal();
	    });
	    dialog.querySelectorAll('[data-dialog-close]').forEach(closeBtn => {
	      closeBtn.addEventListener('click', () => dialog.close());
	    });

	    // Click on the backdrop (the dialog element itself, outside its content) closes it.
	    dialog.addEventListener('click', event => {
	      if (event.target === dialog) dialog.close();
	    });

	    // Unload lazy iframes on close — removes the video from the page so
	    // playback (and tracking) stops, ready to load fresh next open.
	    dialog.addEventListener('close', () => {
	      dialog.querySelectorAll('iframe[data-src]').forEach(frame => {
	        frame.removeAttribute('src');
	      });
	    });
	  });
	}

	/**
	 * Click-to-play video facades: thumbnail + play button swap for the real
	 * player on click. The iframe carries data-src only (same lazy pattern as
	 * dialog.js), so nothing is fetched until asked for; thumbnail and button
	 * hide while the frame unhides.
	 */
	function initVideoFacades() {
	  document.querySelectorAll('[data-video-facade]').forEach(root => {
	    const play = root.querySelector('[data-video-play]');
	    const frame = root.querySelector('[data-video-frame]');
	    if (!play || !frame) {
	      return;
	    }
	    play.addEventListener('click', () => {
	      const iframe = frame.querySelector('iframe[data-src]');
	      if (iframe && !iframe.getAttribute('src')) {
	        iframe.setAttribute('src', iframe.getAttribute('data-src'));
	      }
	      frame.hidden = false;
	      play.hidden = true;
	      const thumbnail = root.querySelector('[data-video-thumbnail]');
	      if (thumbnail) {
	        thumbnail.hidden = true;
	      }
	    }, {
	      once: true
	    });
	  });
	}

	/**
	 * Lightweight stand-in for the AOS library: reveals elements carrying
	 * data-aos="fade|fade-up|fade-down|fade-left|fade-right|zoom-in" once they
	 * scroll into view (once only). Markup is unchanged from the AOS days;
	 * supports data-aos-delay and data-aos-duration. Like AOS it only looks at
	 * the vertical position, so slides clipped inside a horizontal carousel still
	 * reveal. Honours prefers-reduced-motion.
	 */
	function initAos() {
	  let els = [...document.querySelectorAll('[data-aos]')];
	  if (!els.length || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
	    return;
	  }
	  document.documentElement.classList.add('aos-ready');
	  els.forEach(el => {
	    const delay = el.getAttribute('data-aos-delay');
	    const duration = el.getAttribute('data-aos-duration');
	    if (delay) {
	      el.style.transitionDelay = `${parseInt(delay, 10)}ms`;
	    }
	    if (duration) {
	      el.style.transitionDuration = `${parseInt(duration, 10)}ms`;
	    }
	  });
	  const check = () => {
	    const limit = window.innerHeight * 0.9;
	    els = els.filter(el => {
	      const rect = el.getBoundingClientRect();
	      if (rect.top < limit && rect.bottom > 0) {
	        el.classList.add('aos-animate');
	        return false;
	      }
	      return true;
	    });
	    if (!els.length) {
	      window.removeEventListener('scroll', check);
	      window.removeEventListener('resize', check);
	    }
	  };
	  window.addEventListener('scroll', check, {
	    passive: true
	  });
	  window.addEventListener('resize', check);
	  check();
	}

	/**
	 * Minimal image lightbox on native <dialog> — replaces the CDN-loaded
	 * Fancybox. Any <a data-lightbox="group" href="full.jpg" data-caption="…">
	 * opens in a modal; arrows / keys step through the group.
	 */
	function initLightbox() {
	  const links = document.querySelectorAll('a[data-lightbox]');
	  if (!links.length) {
	    return;
	  }
	  const dialog = document.createElement('dialog');
	  dialog.className = 'lightbox';
	  dialog.innerHTML = '<button type="button" class="lightbox__close" aria-label="Close">&times;</button>' + '<button type="button" class="lightbox__prev" aria-label="Previous">&#8249;</button>' + '<figure><img alt=""><figcaption></figcaption></figure>' + '<button type="button" class="lightbox__next" aria-label="Next">&#8250;</button>';
	  document.body.appendChild(dialog);
	  const img = dialog.querySelector('img');
	  const cap = dialog.querySelector('figcaption');
	  let group = [];
	  let index = 0;
	  const show = i => {
	    index = (i + group.length) % group.length;
	    const a = group[index];
	    img.src = a.href;
	    img.alt = a.querySelector('img')?.alt || '';
	    cap.textContent = a.dataset.caption || '';
	  };
	  links.forEach(a => {
	    a.addEventListener('click', e => {
	      e.preventDefault();
	      group = [...document.querySelectorAll(`a[data-lightbox="${a.dataset.lightbox}"]`)];
	      show(group.indexOf(a));
	      dialog.showModal();
	    });
	  });
	  dialog.querySelector('.lightbox__close').addEventListener('click', () => dialog.close());
	  dialog.querySelector('.lightbox__prev').addEventListener('click', () => show(index - 1));
	  dialog.querySelector('.lightbox__next').addEventListener('click', () => show(index + 1));
	  dialog.addEventListener('click', e => {
	    if (e.target === dialog) {
	      dialog.close();
	    }
	  });
	  dialog.addEventListener('keydown', e => {
	    if (e.key === 'ArrowLeft') {
	      show(index - 1);
	    } else if (e.key === 'ArrowRight') {
	      show(index + 1);
	    }
	  });
	}

	// Pause/play button for the award marquee.
	function initMarquee() {
	  document.querySelectorAll('.cb-award-marquee').forEach(el => {
	    const btn = el.querySelector('.cb-award-marquee__pause');
	    if (!btn) {
	      return;
	    }
	    btn.addEventListener('click', () => {
	      const paused = el.classList.toggle('is-paused');
	      btn.setAttribute('aria-pressed', String(paused));
	      btn.textContent = paused ? 'Play' : 'Pause';
	    });
	  });
	}

	// Pause/play control for the home hero's background video (WCAG 2.2.2).
	// Visitors who prefer reduced motion get the video paused on load.
	function initVideoHero() {
	  document.querySelectorAll('.video_hero').forEach(hero => {
	    const video = hero.querySelector('.video_hero__video');
	    const btn = hero.querySelector('.video_hero__pause');
	    if (!video || !btn) {
	      return;
	    }
	    const sync = () => {
	      const paused = video.paused;
	      hero.classList.toggle('is-paused', paused);
	      const label = paused ? btn.dataset.labelPlay : btn.dataset.labelPause;
	      btn.setAttribute('aria-label', label);
	    };
	    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
	      video.removeAttribute('autoplay');
	      video.pause();
	    }
	    btn.addEventListener('click', () => {
	      if (video.paused) {
	        const p = video.play();
	        if (p && p.catch) {
	          p.catch(() => {});
	        }
	      } else {
	        video.pause();
	      }
	    });
	    video.addEventListener('play', sync);
	    video.addEventListener('pause', sync);
	    sync();
	  });
	}

	/**
	 * Lenis smooth scroll (vendored, js/vendor/lenis.min.js — a global `Lenis`).
	 * Skipped for visitors who prefer reduced motion and when the library isn't loaded.
	 * Anchor links glide to their target, clear of the fixed header; modal <dialog>s
	 * (lightbox, video) pause it so the page behind doesn't scroll.
	 */
	function initSmoothScroll() {
	  if (typeof Lenis === 'undefined') {
	    return;
	  }
	  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
	    return;
	  }
	  const navHeight = () => parseFloat(getComputedStyle(document.documentElement).getPropertyValue('--nav-height')) * 16 || 64;
	  const lenis = new Lenis({
	    anchors: {
	      offset: -(navHeight() + 16)
	    }
	  });
	  const raf = time => {
	    lenis.raf(time);
	    requestAnimationFrame(raf);
	  };
	  requestAnimationFrame(raf);

	  // Modal dialogs own the scroll while open.
	  document.addEventListener('toggle', e => {
	    if (e.target instanceof HTMLDialogElement) {
	      e.newState === 'open' ? lenis.stop() : lenis.start();
	    }
	  }, true);
	  document.addEventListener('close', e => e.target instanceof HTMLDialogElement && lenis.start(), true);
	  window.cbLenis = lenis;
	}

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

})();
//# sourceMappingURL=theme.js.map
