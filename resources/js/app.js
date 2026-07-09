import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const globalLoading = document.querySelector('[data-global-loading]');

const showGlobalLoading = () => {
	if (globalLoading) {
		globalLoading.classList.remove('hidden');
	}
};

const hideGlobalLoading = () => {
	if (globalLoading) {
		globalLoading.classList.add('hidden');
	}
};

const isModifiedClick = (event) => event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0;

const isInternalLink = (link) => {
	const href = link.getAttribute('href');

	if (! href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:')) {
		return false;
	}

	try {
		return new URL(href, window.location.href).origin === window.location.origin;
	} catch {
		return false;
	}
};

window.addEventListener('pageshow', () => {
	hideGlobalLoading();
});

window.addEventListener('beforeunload', () => {
	requestAnimationFrame(() => {
		showGlobalLoading();
	});
});

document.addEventListener('keydown', (event) => {
	if (event.key === 'F5' || (event.ctrlKey && event.key.toLowerCase() === 'r')) {
		showGlobalLoading();
	}
});

document.addEventListener('click', (event) => {
	const link = event.target.closest('a[href]');

	if (! link) {
		return;
	}

	if (link.target === '_blank' || link.hasAttribute('download') || isModifiedClick(event) || ! isInternalLink(link)) {
		return;
	}

	event.preventDefault();
	showGlobalLoading();

	window.setTimeout(() => {
		window.location.href = link.href;
	}, 50);
});

document.addEventListener('submit', (event) => {
	event.preventDefault();
	showGlobalLoading();

	window.setTimeout(() => {
		event.target.submit();
	}, 50);
});

if ('serviceWorker' in navigator) {
	window.addEventListener('load', () => {
		navigator.serviceWorker.register('/sw.js').catch(() => {
			// Ignore registration failures so the app keeps working normally.
		});
	});
}
