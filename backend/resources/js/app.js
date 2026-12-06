import './bootstrap';
import Cropper from 'cropperjs';
import 'cropperjs/dist/cropper.css';

/* -------------------------------------------------------------------------- */
/* Image Cropper                                                              */
/* -------------------------------------------------------------------------- */
const cropImage = document.getElementById('image-crop-source');
const cropModal = document.getElementById('image-crop-modal');
const cropCancel = document.getElementById('image-crop-cancel');
const cropApply = document.getElementById('image-crop-apply');
let cropper = null;
let cropInput = null;
let cropObjectUrl = null;

const closeCropper = () => {
	cropper?.destroy();
	cropper = null;
	cropInput = null;
	cropModal?.classList.add('hidden');
	cropModal?.classList.remove('flex');
	if (cropObjectUrl) URL.revokeObjectURL(cropObjectUrl);
	cropObjectUrl = null;
};

document.querySelectorAll('[data-crop-input]').forEach((input) => {
	input.addEventListener('change', () => {
		const file = input.files?.[0];
		if (!file) return;

		const error = input.parentElement.querySelector('[data-crop-error]');
		error?.remove();
		if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 2 * 1024 * 1024) {
			const message = document.createElement('p');
			message.dataset.cropError = 'true';
			message.className = 'mt-1.5 text-xs font-medium text-red-600';
			message.setAttribute('role', 'alert');
			message.textContent = file.size > 2 * 1024 * 1024
				? 'Ukuran gambar maksimal 2 MB.'
				: 'Pilih file gambar JPEG, PNG, atau WebP.';
			input.insertAdjacentElement('afterend', message);
			input.value = '';
			return;
		}

		cropInput = input;
		cropObjectUrl = URL.createObjectURL(file);
		cropImage.src = cropObjectUrl;
		cropModal.classList.remove('hidden');
		cropModal.classList.add('flex');
		cropper?.destroy();
		cropper = new Cropper(cropImage, {
			viewMode: 1,
			responsive: true,
			autoCropArea: 0.9,
			aspectRatio: input.dataset.cropAspect === 'square' ? 1 : NaN,
		});
	});
});

cropCancel?.addEventListener('click', () => {
	if (cropInput) cropInput.value = '';
	closeCropper();
});

cropApply?.addEventListener('click', () => {
	if (!cropper || !cropInput) return;
	const input = cropInput;
	const originalFile = input.files[0];
	cropper.getCroppedCanvas({ maxWidth: 2048, maxHeight: 2048 }).toBlob((blob) => {
		if (!blob) return;
		const croppedFile = new File([blob], `${originalFile.name.replace(/\.[^.]+$/, '')}.jpg`, { type: 'image/jpeg' });
		const transfer = new DataTransfer();
		transfer.items.add(croppedFile);
		input.files = transfer.files;

		const preview = document.querySelector(`[data-crop-preview="${input.dataset.cropInput}"]`);
		if (preview) {
			preview.src = URL.createObjectURL(croppedFile);
			preview.classList.remove('hidden');
		}
		closeCropper();
	}, 'image/jpeg', 0.9);
});

/* -------------------------------------------------------------------------- */
/* Search Autocomplete Suggestions                                            */
/* -------------------------------------------------------------------------- */
document.querySelectorAll('input[name="search"]').forEach((input, index) => {
	const form = input.closest('form');
	const suggestions = document.createElement('datalist');
	suggestions.id = `search-suggestions-${index}`;
	input.setAttribute('list', suggestions.id);
	form?.append(suggestions);

	const candidates = Array.from(document.querySelectorAll('main tbody td, main article h2, main article p'))
		.map((element) => element.textContent.trim())
		.flatMap((text) => text.split(/[·,]/).map((part) => part.trim()))
		.filter((text, itemIndex, values) => text.length > 1 && !/^\d+$/.test(text) && values.indexOf(text) === itemIndex);

	const updateSuggestions = () => {
		const query = input.value.trim().toLocaleLowerCase();
		suggestions.replaceChildren();
		candidates
			.filter((candidate) => !query || candidate.toLocaleLowerCase().includes(query))
			.slice(0, 8)
			.forEach((candidate) => {
				const option = document.createElement('option');
				option.value = candidate;
				suggestions.append(option);
			});
	};

	input.addEventListener('input', updateSuggestions);
	updateSuggestions();
});

/* -------------------------------------------------------------------------- */
/* GET Filter Skeleton Loader                                                 */
/* -------------------------------------------------------------------------- */
document.querySelectorAll('form[method="GET"]').forEach((form) => {
	form.addEventListener('submit', () => {
		document.getElementById('page-loading-skeleton')?.classList.remove('hidden');
	});
});

/* -------------------------------------------------------------------------- */
/* Mobile Navigation Drawer                                                   */
/* -------------------------------------------------------------------------- */
const menuToggle = document.getElementById('mobile-menu-toggle');
const mobileMenu = document.getElementById('mobile-menu');
const mobileBackdrop = document.getElementById('mobile-menu-backdrop');
const mobileClose = document.getElementById('mobile-menu-close');

const setMobileMenuState = (open) => {
	if (!mobileMenu || !menuToggle) return;
	mobileMenu.classList.toggle('hidden', !open);
	mobileBackdrop?.classList.toggle('hidden', !open);
	menuToggle.setAttribute('aria-expanded', String(open));
	document.body.classList.toggle('overflow-hidden', open);
	if (open) {
		mobileClose?.focus();
	}
};

menuToggle?.addEventListener('click', () => {
	const isOpen = mobileMenu && !mobileMenu.classList.contains('hidden');
	setMobileMenuState(!isOpen);
});

mobileClose?.addEventListener('click', () => setMobileMenuState(false));
mobileBackdrop?.addEventListener('click', () => setMobileMenuState(false));

/* -------------------------------------------------------------------------- */
/* Global Toast Notification                                                  */
/* -------------------------------------------------------------------------- */
const globalNotification = document.getElementById('global-notification');
if (globalNotification) {
	globalNotification.querySelector('[data-dismiss-notification]')?.addEventListener('click', () => {
		globalNotification.remove();
	});
	window.setTimeout(() => {
		globalNotification.classList.add('opacity-0', '-translate-y-2', 'transition', 'duration-200');
		window.setTimeout(() => globalNotification.remove(), 200);
	}, 5000);
}

/* -------------------------------------------------------------------------- */
/* Confirmation Modal                                                         */
/* -------------------------------------------------------------------------- */
const confirmationModal = document.getElementById('confirmation-modal');
if (confirmationModal) {
	const confirmationPanel = confirmationModal.querySelector('.confirmation-panel');
	const confirmationTitle = document.getElementById('confirmation-title');
	const confirmationMessage = document.getElementById('confirmation-message');
	const confirmationAccept = document.getElementById('confirmation-accept');
	const confirmationCancel = document.getElementById('confirmation-cancel');
	let pendingConfirmationForm = null;

	const closeConfirmation = () => {
		confirmationModal.classList.add('opacity-0');
		confirmationPanel?.classList.add('scale-95');
		confirmationModal.setAttribute('aria-hidden', 'true');
		window.setTimeout(() => {
			confirmationModal.classList.add('hidden');
			confirmationModal.classList.remove('flex');
			if (confirmationAccept) {
				confirmationAccept.disabled = false;
				confirmationAccept.removeAttribute('data-loading');
			}
		}, 180);
		pendingConfirmationForm = null;
	};

	document.addEventListener('submit', (event) => {
		const form = event.target.closest('form[data-confirm="true"]');
		if (!form) return;

		event.preventDefault();
		pendingConfirmationForm = form;
		if (confirmationTitle) {
			confirmationTitle.textContent = form.dataset.confirmTitle || 'Konfirmasi tindakan';
		}

		const details = Array.from(form.querySelectorAll('[data-confirm-detail]')).map((field) => {
			const label = field.dataset.confirmDetail;
			const value = field.dataset.confirmFormat === 'rupiah'
				? `Rp ${Number(field.value || 0).toLocaleString('id-ID')}`
				: field.value;
			return `${label}: ${value}`;
		});

		if (confirmationMessage) {
			confirmationMessage.textContent = [
				form.dataset.confirmMessage || 'Apakah Anda yakin ingin melanjutkan?',
				...details,
			].join('\n');
		}

		const acceptLabel = confirmationAccept?.querySelector('[data-confirm-label]') || confirmationAccept;
		if (acceptLabel) {
			acceptLabel.textContent = form.dataset.confirmAccept || 'Konfirmasi';
		}

		confirmationModal.classList.remove('hidden');
		confirmationModal.classList.add('flex');
		if (confirmationAccept) {
			confirmationAccept.disabled = false;
			confirmationAccept.removeAttribute('data-loading');
		}
		confirmationModal.setAttribute('aria-hidden', 'false');
		requestAnimationFrame(() => {
			confirmationModal.classList.remove('opacity-0');
			confirmationPanel?.classList.remove('scale-95');
		});
		confirmationCancel?.focus();
	});

	confirmationCancel?.addEventListener('click', closeConfirmation);
	confirmationModal.addEventListener('click', (event) => {
		if (event.target === confirmationModal) closeConfirmation();
	});

	document.addEventListener('keydown', (event) => {
		if (event.key !== 'Escape') return;
		if (!confirmationModal.classList.contains('hidden')) {
			closeConfirmation();
		} else if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
			setMobileMenuState(false);
		} else if (cropModal && !cropModal.classList.contains('hidden')) {
			if (cropInput) cropInput.value = '';
			closeCropper();
		}
	});

	confirmationAccept?.addEventListener('click', () => {
		if (!pendingConfirmationForm) return;
		const form = pendingConfirmationForm;
		confirmationAccept.disabled = true;
		confirmationAccept.setAttribute('data-loading', 'true');
		form.removeAttribute('data-confirm');
		form.requestSubmit();
	});
}

/* -------------------------------------------------------------------------- */
/* Form Submit Loading Feedback (non-confirm forms)                           */
/* -------------------------------------------------------------------------- */
document.addEventListener('submit', (event) => {
	const form = event.target;
	if (!(form instanceof HTMLFormElement)) return;
	if (form.method.toUpperCase() === 'GET' || form.dataset.confirm === 'true') return;

	const submitBtn = event.submitter instanceof HTMLElement
		? event.submitter
		: form.querySelector('button[type="submit"], button:not([type])');

	if (submitBtn) {
		submitBtn.setAttribute('data-loading', 'true');
		submitBtn.setAttribute('disabled', 'true');
	}
});

/* Reset loading & skeleton state if restored from browser bfcache */
window.addEventListener('pageshow', (event) => {
	if (!event.persisted) return;
	document.querySelectorAll('[data-loading="true"]').forEach((btn) => {
		btn.removeAttribute('data-loading');
		btn.removeAttribute('disabled');
	});
	document.getElementById('page-loading-skeleton')?.classList.add('hidden');
});

/* -------------------------------------------------------------------------- */
/* Password Visibility Toggle                                                 */
/* -------------------------------------------------------------------------- */
document.querySelectorAll('[data-password-toggle]').forEach((button) => {
	button.addEventListener('click', () => {
		const targetId = button.dataset.passwordToggle;
		const input = document.getElementById(targetId);
		if (!input) return;
		const isPassword = input.type === 'password';
		input.type = isPassword ? 'text' : 'password';
		button.setAttribute('aria-pressed', String(isPassword));
		button.querySelector('[data-eye-open]')?.classList.toggle('hidden', isPassword);
		button.querySelector('[data-eye-closed]')?.classList.toggle('hidden', !isPassword);
	});
});

/* -------------------------------------------------------------------------- */
/* Admin Multi-Alat Repeater                                                  */
/* -------------------------------------------------------------------------- */
const alatRepeater = document.getElementById('alat-container');
if (alatRepeater) {
	const addBtn = document.getElementById('add-alat-row');
	const repeaterAlert = document.getElementById('alat-repeater-alert');

	const showRepeaterAlert = (message) => {
		if (!repeaterAlert) return;
		repeaterAlert.textContent = message;
		repeaterAlert.classList.remove('hidden');
		window.setTimeout(() => repeaterAlert.classList.add('hidden'), 3500);
	};

	addBtn?.addEventListener('click', () => {
		const firstRow = alatRepeater.querySelector('.alat-row');
		if (!firstRow) return;
		const newRow = firstRow.cloneNode(true);
		const select = newRow.querySelector('select');
		const input = newRow.querySelector('input[type="number"]');
		if (select) select.value = '';
		if (input) input.value = '1';
		newRow.querySelectorAll('[role="alert"]').forEach((el) => el.remove());
		alatRepeater.appendChild(newRow);
		repeaterAlert?.classList.add('hidden');
	});

	alatRepeater.addEventListener('click', (event) => {
		const removeBtn = event.target.closest('[data-remove-alat-row]');
		if (!removeBtn) return;
		const rows = alatRepeater.querySelectorAll('.alat-row');
		if (rows.length > 1) {
			removeBtn.closest('.alat-row')?.remove();
			repeaterAlert?.classList.add('hidden');
		} else {
			showRepeaterAlert('Minimal harus ada 1 alat yang dipilih.');
		}
	});
}
