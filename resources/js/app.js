import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const globalLoading = document.querySelector('[data-global-loading]');

let loadingTriggeredByUser = false;

const showGlobalLoading = () => {
	if (globalLoading) {
		globalLoading.classList.remove('hidden');
	}
};

const hideGlobalLoading = () => {
	if (globalLoading) {
		globalLoading.classList.add('hidden');
	}
	loadingTriggeredByUser = false;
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

const isDownloadLink = (link) => {
	return link.hasAttribute('download') || link.target === '_blank';
};

window.addEventListener('pageshow', () => {
	hideGlobalLoading();
});

window.addEventListener('beforeunload', () => {
	if (loadingTriggeredByUser) {
		requestAnimationFrame(() => {
			showGlobalLoading();
		});
	}
});

window.setTimeout(() => {
	hideGlobalLoading();
}, 5000);

document.addEventListener('keydown', (event) => {
	if (event.key === 'F5' || (event.ctrlKey && event.key.toLowerCase() === 'r')) {
		loadingTriggeredByUser = true;
		showGlobalLoading();
	}
});

document.addEventListener('click', (event) => {
	const link = event.target.closest('a[href]');

	if (! link) {
		return;
	}

	if (isDownloadLink(link) || isModifiedClick(event) || ! isInternalLink(link)) {
		return;
	}

	event.preventDefault();
	loadingTriggeredByUser = true;
	showGlobalLoading();

	window.setTimeout(() => {
		window.location.href = link.href;
	}, 50);
});

document.addEventListener('submit', (event) => {
	event.preventDefault();
	loadingTriggeredByUser = true;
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
