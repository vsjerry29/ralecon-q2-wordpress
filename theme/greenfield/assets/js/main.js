(function () {
	'use strict';

	// Mobile menu toggle
	var toggle = document.querySelector('.menu-toggle');
	var nav = document.getElementById('main-nav');

	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			var isOpen = toggle.getAttribute('aria-expanded') === 'true';
			toggle.setAttribute('aria-expanded', String(!isOpen));
			nav.classList.toggle('is-open');
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && nav.classList.contains('is-open')) {
				toggle.setAttribute('aria-expanded', 'false');
				nav.classList.remove('is-open');
				toggle.focus();
			}
		});
	}

	// Client-side validation for parent enquiry form
	var form = document.getElementById('gf-enquiry-form');
	if (!form) {
		return;
	}

	function setError(id, msg) {
		var input = document.getElementById(id);
		var err = document.getElementById('err-' + id);
		if (input) {
			input.setAttribute('aria-invalid', msg ? 'true' : 'false');
		}
		if (err) {
			err.textContent = msg || '';
		}
	}

	form.addEventListener('submit', function (event) {
		var valid = true;

		var nameVal = (form.parent_name.value || '').trim();
		if (!nameVal) {
			setError('parent_name', 'Please enter the parent or guardian name.');
			valid = false;
		} else {
			setError('parent_name', '');
		}

		var emailVal = (form.email.value || '').trim();
		var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
		if (!emailVal || !emailRegex.test(emailVal)) {
			setError('email', 'Please enter a valid email address.');
			valid = false;
		} else {
			setError('email', '');
		}

		var phoneVal = (form.phone.value || '').trim();
		var digits = phoneVal.replace(/\D/g, '');
		if (!phoneVal || digits.length < 7 || digits.length > 15) {
			setError('phone', 'Please enter a valid phone number (7–15 digits).');
			valid = false;
		} else {
			setError('phone', '');
		}

		if (!(form.grade.value || '').trim()) {
			setError('grade', 'Please select the grade applying for.');
			valid = false;
		} else {
			setError('grade', '');
		}

		var msgVal = (form.message.value || '').trim();
		if (!msgVal || msgVal.length < 10) {
			setError('message', 'Message must be at least 10 characters.');
			valid = false;
		} else {
			setError('message', '');
		}

		if (!valid) {
			event.preventDefault();
		}
	});
})();
