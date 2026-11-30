(function (root, factory) {
    const initializePhotoUpload = factory();

    if (typeof module === 'object' && module.exports) {
        module.exports = initializePhotoUpload;
    } else {
        root.initCandidateDrhPhotoUpload = initializePhotoUpload;
    }
})(globalThis, function () {
    return function initializePhotoUpload({
        document: doc = globalThis.document,
        fetchImpl = globalThis.fetch,
        createObjectURL = (file) => globalThis.URL.createObjectURL(file),
        revokeObjectURL = (url) => globalThis.URL.revokeObjectURL(url),
        FormDataClass = globalThis.FormData,
    } = {}) {
        const photoInput = doc.querySelector('[data-drh-photo-input]');
        const photoCard = doc.querySelector('[data-drh-photo-card]');
        if (!photoInput || !photoCard) {
            return;
        }

        const photoPreview = photoCard.querySelector('[data-drh-photo-preview]');
        const photoPlaceholder = photoCard.querySelector('[data-drh-photo-placeholder]');
        const photoStatus = photoCard.querySelector('[data-drh-photo-status]');
        const photoBtnText = photoCard.querySelector('[data-drh-photo-btn-text]');
        const photoInfo = photoCard.querySelector('[data-drh-photo-info]');
        const photoFeedback = photoCard.querySelector('[data-drh-photo-feedback]');
        const uploadUrl = photoCard.dataset.uploadUrl;

        const showFeedback = (message, state) => {
            if (!photoFeedback) {
                return;
            }
            photoFeedback.hidden = false;
            photoFeedback.className = 'drh-photo-upload-feedback' + (state ? ' feedback-' + state : '');
            photoFeedback.textContent = message;
        };
        const clearPreview = () => {
            if (photoPreview) {
                photoPreview.removeAttribute('src');
                photoPreview.hidden = true;
            }
            if (photoPlaceholder) {
                photoPlaceholder.hidden = false;
            }
        };

        photoInput.addEventListener('change', async () => {
            const file = photoInput.files && photoInput.files[0];
            if (!file) {
                return;
            }

            const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
            if (!validTypes.includes(file.type) && !/\.(jpe?g|png)$/i.test(file.name)) {
                clearPreview();
                photoInput.value = '';
                showFeedback('Format berkas tidak valid. Harap pilih gambar JPG atau PNG.', 'error');
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                const sizeMb = (file.size / (1024 * 1024)).toFixed(1);
                clearPreview();
                photoInput.value = '';
                showFeedback('Ukuran berkas melebihi batas 2 MB (' + sizeMb + ' MB).', 'error');
                return;
            }

            const previousPreview = photoPreview ? {
                src: photoPreview.getAttribute('src'),
                hidden: photoPreview.hidden,
                placeholderHidden: photoPlaceholder?.hidden,
                info: photoInfo?.textContent,
            } : null;
            const previewUrl = photoPreview ? createObjectURL(file) : null;
            if (photoPreview && previewUrl) {
                photoPreview.src = previewUrl;
                photoPreview.hidden = false;
            }
            if (photoPlaceholder) {
                photoPlaceholder.hidden = true;
            }
            if (photoInfo) {
                photoInfo.textContent = file.name;
            }
            if (photoInput) {
                photoInput.disabled = true;
            }
            showFeedback('Mengunggah pas foto dan memperbarui PDF DRH…');

            const formData = new FormDataClass();
            formData.append('pas_foto', file);
            const csrfTokenName = photoInput.form?.dataset.csrfTokenName;
            const csrfToken = csrfTokenName
                ? photoInput.form.elements.namedItem(csrfTokenName)
                : null;
            if (csrfToken) {
                formData.append(csrfTokenName, csrfToken.value);
            }

            try {
                const response = await fetchImpl(uploadUrl, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData,
                    credentials: 'same-origin',
                });
                const result = await response.json().catch(() => null);
                if (!response.ok || !result?.success) {
                    throw new Error(result?.message || 'Gagal mengunggah pas foto.');
                }

                showFeedback(result.message || 'Pas foto berhasil disimpan.', 'success');
                if (photoStatus) {
                    photoStatus.textContent = 'Foto Tersimpan';
                    photoStatus.className = 'drh-photo-status status-uploaded';
                }
                if (photoBtnText) {
                    photoBtnText.textContent = 'Ganti Pas Foto';
                }
                if (result.photo_url && photoPreview) {
                    photoPreview.src = result.photo_url;
                }

                const photoDocument = doc.getElementById('candidate-document-3');
                if (photoDocument) {
                    photoDocument.dataset.status = 'uploaded';
                    photoDocument.dataset.uploaded = '1';
                    const statusBadge = photoDocument.querySelector('.upload-status');
                    if (statusBadge) {
                        statusBadge.textContent = 'Menunggu review';
                        statusBadge.className = 'upload-status status-review';
                    }
                    const fileName = photoDocument.querySelector('.selected-file-name');
                    if (fileName && result.original_name) {
                        fileName.textContent = result.original_name;
                    }
                }
            } catch (error) {
                if (photoPreview && previousPreview) {
                    if (previousPreview.src === null) {
                        photoPreview.removeAttribute('src');
                    } else {
                        photoPreview.src = previousPreview.src;
                    }
                    photoPreview.hidden = previousPreview.hidden;
                    if (photoPlaceholder && previousPreview.placeholderHidden !== undefined) {
                        photoPlaceholder.hidden = previousPreview.placeholderHidden;
                    }
                }
                if (photoInfo && previousPreview?.info !== undefined) {
                    photoInfo.textContent = previousPreview.info;
                }
                photoInput.value = '';
                showFeedback(error.message || 'Terjadi kesalahan jaringan saat mengunggah foto.', 'error');
            } finally {
                photoInput.disabled = false;
                if (previewUrl) {
                    revokeObjectURL(previewUrl);
                }
            }
        });
    };
});
