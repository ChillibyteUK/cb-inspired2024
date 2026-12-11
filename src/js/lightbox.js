/**
 * Minimal image lightbox on native <dialog> — replaces the CDN-loaded
 * Fancybox. Any <a data-lightbox="group" href="full.jpg" data-caption="…">
 * opens in a modal; arrows / keys step through the group.
 */
export function initLightbox() {
	const links = document.querySelectorAll('a[data-lightbox]');
	if (!links.length) {
		return;
	}

	const dialog = document.createElement('dialog');
	dialog.className = 'lightbox';
	dialog.innerHTML =
		'<button type="button" class="lightbox__close" aria-label="Close">&times;</button>' +
		'<button type="button" class="lightbox__prev" aria-label="Previous">&#8249;</button>' +
		'<figure><img alt=""><figcaption></figcaption></figure>' +
		'<button type="button" class="lightbox__next" aria-label="Next">&#8250;</button>';
	document.body.appendChild(dialog);

	const img = dialog.querySelector('img');
	const cap = dialog.querySelector('figcaption');
	let group = [];
	let index = 0;

	const show = (i) => {
		index = (i + group.length) % group.length;
		const a = group[index];
		img.src = a.href;
		img.alt = a.querySelector('img')?.alt || '';
		cap.textContent = a.dataset.caption || '';
	};

	links.forEach((a) => {
		a.addEventListener('click', (e) => {
			e.preventDefault();
			group = [...document.querySelectorAll(`a[data-lightbox="${a.dataset.lightbox}"]`)];
			show(group.indexOf(a));
			dialog.showModal();
		});
	});

	dialog.querySelector('.lightbox__close').addEventListener('click', () => dialog.close());
	dialog.querySelector('.lightbox__prev').addEventListener('click', () => show(index - 1));
	dialog.querySelector('.lightbox__next').addEventListener('click', () => show(index + 1));
	dialog.addEventListener('click', (e) => {
		if (e.target === dialog) {
			dialog.close();
		}
	});
	dialog.addEventListener('keydown', (e) => {
		if (e.key === 'ArrowLeft') {
			show(index - 1);
		} else if (e.key === 'ArrowRight') {
			show(index + 1);
		}
	});
}
