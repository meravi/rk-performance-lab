(function () {
	'use strict';

	var config = window.rkplAdmin || {};
	var riskySet = new Set(config.riskyToggles || []);
	var notice = document.getElementById('rkpl-risk-notice');
	var noticeText = notice ? notice.querySelector('p') : null;

	if (!notice || !noticeText) {
		return;
	}

	document.addEventListener('change', function (event) {
		var input = event.target;

		if (!input.matches('input[type="checkbox"][name^="rkpl_options["]')) {
			return;
		}

		if (!input.checked) {
			return;
		}

		var optionKey = input.name.replace('rkpl_options[', '').replace(']', '');

		if (!riskySet.has(optionKey)) {
			return;
		}

		noticeText.textContent = config.warningMessage || 'This toggle can impact visual layout.';
		notice.style.display = 'block';
	});
})();
