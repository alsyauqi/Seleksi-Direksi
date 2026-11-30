const assert = require('node:assert/strict');
const { test } = require('node:test');
const initializePhotoUpload = require('../../public/js/candidate-drh-photo.js');

class Element {
    constructor({ hidden = false, src = null, textContent = '', className = '' } = {}) {
        this.hidden = hidden;
        this.textContent = textContent;
        this.className = className;
        this.listeners = {};
        this.attributes = new Map();
        this.dataset = {};
        this.disabled = false;
        this.value = '';
        if (src !== null) {
            this.src = src;
        }
    }

    set src(value) {
        this.attributes.set('src', value);
    }

    get src() {
        return this.attributes.get('src') || '';
    }

    addEventListener(type, handler) {
        this.listeners[type] = handler;
    }

    getAttribute(name) {
        return this.attributes.has(name) ? this.attributes.get(name) : null;
    }

    removeAttribute(name) {
        this.attributes.delete(name);
    }
}

class FormDataMock {
    constructor() {
        this.entries = [];
    }

    append(key, value) {
        this.entries.push([key, value]);
    }
}

function createFixture(fetchImpl) {
    const photoInput = new Element();
    photoInput.form = {
        dataset: { csrfTokenName: 'csrf_test_name' },
        elements: {
            namedItem(name) {
                return name === 'csrf_test_name' ? { value: 'test-csrf-token' } : null;
            },
        },
    };
    const photoPreview = new Element({ src: '/saved-photo.jpg' });
    const photoPlaceholder = new Element({ hidden: true });
    const photoStatus = new Element({ textContent: 'Foto Tersimpan', className: 'drh-photo-status status-uploaded' });
    const photoButtonText = new Element({ textContent: 'Ganti Pas Foto' });
    const photoInfo = new Element({ textContent: 'saved.jpg' });
    const photoFeedback = new Element({ hidden: true });
    const photoCard = new Element();
    photoCard.dataset.uploadUrl = '/candidate/drh/photo';
    const photoDocument = new Element();
    const statusBadge = new Element({ textContent: 'Memenuhi syarat', className: 'upload-status status-success' });
    const fileName = new Element();
    const cardChildren = new Map([
        ['.upload-status', statusBadge],
        ['.selected-file-name', fileName],
    ]);
    const originalCardQuery = photoDocument.querySelector;
    photoDocument.querySelector = (selector) => cardChildren.get(selector) || originalCardQuery.call(photoDocument, selector);
    const photoCardChildren = new Map([
        ['[data-drh-photo-preview]', photoPreview],
        ['[data-drh-photo-placeholder]', photoPlaceholder],
        ['[data-drh-photo-status]', photoStatus],
        ['[data-drh-photo-btn-text]', photoButtonText],
        ['[data-drh-photo-info]', photoInfo],
        ['[data-drh-photo-feedback]', photoFeedback],
    ]);
    photoCard.querySelector = (selector) => photoCardChildren.get(selector) || null;

    const documentMock = {
        querySelector(selector) {
            return {
                '[data-drh-photo-input]': photoInput,
                '[data-drh-photo-card]': photoCard,
            }[selector] || null;
        },
        getElementById(id) {
            return id === 'candidate-document-3' ? photoDocument : null;
        },
    };
    const revokedUrls = [];
    initializePhotoUpload({
        document: documentMock,
        fetchImpl,
        createObjectURL: () => 'blob:temporary-photo',
        revokeObjectURL: (url) => revokedUrls.push(url),
        FormDataClass: FormDataMock,
    });

    return {
        photoInput,
        photoPreview,
        photoPlaceholder,
        photoStatus,
        photoButtonText,
        photoInfo,
        photoFeedback,
        photoDocument,
        statusBadge,
        fileName,
        revokedUrls,
    };
}

function photoFile({ name = 'new-photo.jpg', type = 'image/jpeg', size = 1000 } = {}) {
    return { name, type, size };
}

test('shows the selected preview immediately and commits it after a successful upload', async () => {
    let resolveUpload;
    let requestOptions;
    const fixture = createFixture((url, options) => {
        requestOptions = options;
        return new Promise((resolve) => {
        resolveUpload = resolve;
        });
    });
    fixture.photoInput.files = [photoFile()];

    const upload = fixture.photoInput.listeners.change();
    assert.equal(fixture.photoPreview.src, 'blob:temporary-photo');
    assert.equal(fixture.photoPreview.hidden, false);
    assert.equal(fixture.photoPlaceholder.hidden, true);
    assert.equal(fixture.photoStatus.textContent, 'Foto Tersimpan');
    assert.match(fixture.photoFeedback.textContent, /Mengunggah pas foto/);

    resolveUpload({
        ok: true,
        json: async () => ({
            success: true,
            message: 'Foto tersimpan.',
            photo_url: '/candidate/view-upload/3?v=123',
            original_name: 'new-photo.jpg',
        }),
    });
    await upload;

    assert.deepEqual(requestOptions.body.entries, [
        ['pas_foto', fixture.photoInput.files[0]],
        ['csrf_test_name', 'test-csrf-token'],
    ]);
    assert.equal(fixture.photoPreview.src, '/candidate/view-upload/3?v=123');
    assert.equal(fixture.photoStatus.className, 'drh-photo-status status-uploaded');
    assert.equal(fixture.photoButtonText.textContent, 'Ganti Pas Foto');
    assert.equal(fixture.photoDocument.dataset.uploaded, '1');
    assert.equal(fixture.statusBadge.textContent, 'Menunggu review');
    assert.equal(fixture.fileName.textContent, 'new-photo.jpg');
    assert.deepEqual(fixture.revokedUrls, ['blob:temporary-photo']);
});

test('restores the saved preview and status after a network failure', async () => {
    const fixture = createFixture(async () => {
        throw new Error('offline');
    });
    fixture.photoInput.files = [photoFile()];

    await fixture.photoInput.listeners.change();

    assert.equal(fixture.photoPreview.src, '/saved-photo.jpg');
    assert.equal(fixture.photoPreview.hidden, false);
    assert.equal(fixture.photoPlaceholder.hidden, true);
    assert.equal(fixture.photoStatus.textContent, 'Foto Tersimpan');
    assert.equal(fixture.photoInfo.textContent, 'saved.jpg');
    assert.equal(fixture.photoInput.value, '');
    assert.match(fixture.photoFeedback.textContent, /offline/);
});

test('uses the server message and restores the saved preview on an HTTP error', async () => {
    const fixture = createFixture(async () => ({
        ok: false,
        json: async () => ({ message: 'Berkas ditolak.' }),
    }));
    fixture.photoInput.files = [photoFile()];

    await fixture.photoInput.listeners.change();

    assert.equal(fixture.photoPreview.src, '/saved-photo.jpg');
    assert.equal(fixture.photoStatus.textContent, 'Foto Tersimpan');
    assert.equal(fixture.photoFeedback.textContent, 'Berkas ditolak.');
});

test('clears preview and avoids upload for invalid files', async (t) => {
    for (const file of [
        photoFile({ name: 'not-an-image.pdf', type: 'application/pdf' }),
        photoFile({ size: 2 * 1024 * 1024 + 1 }),
    ]) {
        await t.test(file.name, async () => {
            let fetchCalled = false;
            const fixture = createFixture(async () => {
                fetchCalled = true;
                return { ok: true, json: async () => ({ success: true }) };
            });
            fixture.photoInput.files = [file];

            await fixture.photoInput.listeners.change();

            assert.equal(fetchCalled, false);
            assert.equal(fixture.photoPreview.hidden, true);
            assert.equal(fixture.photoPreview.getAttribute('src'), null);
            assert.equal(fixture.photoPlaceholder.hidden, false);
            assert.equal(fixture.photoInput.value, '');
            assert.equal(fixture.photoStatus.textContent, 'Foto Tersimpan');
            assert.equal(fixture.photoFeedback.className, 'drh-photo-upload-feedback feedback-error');
        });
    }
});
