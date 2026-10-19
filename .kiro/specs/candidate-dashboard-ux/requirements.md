# Requirements Document

## Introduction

This feature improves the user interface and user experience of the candidate dashboard (`app/Views/candidate/dashboard.php`) in the Seleksi Calon Dewan Direksi LPP RRI 2026-2031 portal. The dashboard is the primary screen candidates use after logging in to complete their application: filling out personal data and the Daftar Riwayat Hidup (DRH) multi-tab form, uploading required documents, and tracking their application status.

The current dashboard is functionally complete but has several UX pain points: the next-step banner does not stand out enough, progress communication is fragmented, the DRH tab form lacks save-state clarity on mobile, document cards are visually dense, empty states and error feedback are inconsistent, and the colour hierarchy is flat. The goal is to resolve these issues without changing the underlying PHP/CodeIgniter 4 architecture, data model, or URL structure. The dashboard template and stylesheet remain the primary UI surfaces; reusable browser behavior lives in `public/js/`, with frontend regression tests in `tests/frontend/`.

## Glossary

- **Dashboard**: The candidate-facing page at `/candidate`, rendered by `dashboard.php`.
- **DRH (Daftar Riwayat Hidup)**: The multi-section curriculum vitae form candidates must complete, saved as a draft automatically and submitted explicitly.
- **Next-Step Banner**: The `<section class="candidate-next-step">` element that tells the candidate what to do next.
- **Summary Cards**: The three `<article class="summary-card">` elements showing upload progress percentage, required document count, and revision count.
- **Document Card**: A `<div class="doc-upload-item">` representing a single uploadable document.
- **Candidate Tab**: Either of the two top-level navigation tabs — "Data Pribadi & DRH" or "Unggah Dokumen".
- **DRH Tab**: One of the per-section navigation buttons inside the DRH form (e.g., "A. Data Pribadi", "B. Keterangan Keluarga").
- **Draft Save Status**: The `<p data-drh-draft-status>` element showing auto-save state of the DRH form.
- **Status Pill**: Inline badge conveying review state (pending / approved / revision / etc.).
- **Revision Document**: A document whose `review_status` is `'revision'`.
- **Upload Progress Bar**: The `<div class="progress-track">` and `<span class="progress-fill">` pair that visualises upload completion.
- **File Picker**: The `<label class="document-file-picker">` wrapper around a file `<input>` inside a Document Card.
- **Filter Tab**: The `<button class="status-tab">` buttons (Semua / Belum Upload / Sudah Upload) that filter Document Cards.
- **Form Actions Bar**: The `<div class="form-actions">` strip at the bottom of each DRH tab panel containing navigation and submit buttons.
- **ARIA**: Accessible Rich Internet Applications — WAI-ARIA attributes used for screen-reader support.
- **Reduced Motion**: The `prefers-reduced-motion` CSS media query used to disable transitions for users who prefer reduced motion.
- **Flash Message**: The `<div class="alert">` element rendered by the layout when a session flash value is present.

---

## Requirements

### Requirement 1: Next-Step Banner Visual Priority

**User Story:** As a candidate, I want the next-step banner to be the most visually prominent element on the page, so that I immediately know what action to take without reading the whole dashboard.

#### Acceptance Criteria

1. THE Dashboard SHALL render the Next-Step Banner with a left border accent of 4 px to 8 px wide using `var(--primary-color)` as the default accent colour, visually distinguishing it from surrounding panel cards that use the standard border token.
2. WHEN `$revisionCount` is greater than 0, THE Dashboard SHALL render the Next-Step Banner using the warning colour scheme (`var(--warning-color)` accent and background tint) instead of the default blue scheme.
3. WHEN `$approvedRequiredDocumentCount` equals `count($requiredDocuments)` and `$revisionCount` equals 0, THE Dashboard SHALL render the Next-Step Banner using the success colour scheme (`var(--success-color)` accent and background tint) instead of the default blue scheme.
4. WHEN the Next-Step Banner contains a call-to-action button, THE Dashboard SHALL render that button with a minimum rendered hit area of 44 × 44 px.
5. THE Dashboard SHALL render the Next-Step Banner above the Summary Cards in the document flow.

---

### Requirement 2: Upload Progress Communication

**User Story:** As a candidate, I want clear, real-time feedback on my overall upload progress and individual document status, so that I always know how many documents remain and which ones need attention.

#### Acceptance Criteria

1. THE Dashboard SHALL display the Upload Progress Bar with an animated fill transition of 300 ms or less when the page first loads, unless the user has enabled `prefers-reduced-motion`.
2. WHEN `prefers-reduced-motion` is enabled, THE Dashboard SHALL set the progress bar fill transition duration to 0 ms.
3. THE Dashboard SHALL render the progress percentage value (`data-upload-progress`) and the progress bar fill (`data-upload-fill`) using the same source value so they are always consistent.
4. WHEN `$requiredProgressPercent` equals 100 and `$approvedRequiredDocumentCount` equals `count($requiredDocuments)`, THE Dashboard SHALL render the progress bar fill using `var(--success-color)` rather than the default blue gradient.
5. THE Summary Cards section SHALL display the revision count card with a `var(--warning-color)` accent when `$revisionCount` is greater than 0, and a neutral accent when `$revisionCount` equals 0.

---

### Requirement 3: Document Card Clarity and Interaction

**User Story:** As a candidate, I want each document card to clearly communicate its current status and make it easy to upload or replace a file, so that I do not have to guess what to do with each document.

#### Acceptance Criteria

1. THE Dashboard SHALL render each Document Card with a Status Pill that uses a distinct background and text colour for each of the four states: not-uploaded (neutral grey using `var(--neutral-color)`), pending review (blue using `var(--primary-soft)`), approved (green using `var(--success-soft)`), and revision (amber using `var(--warning-soft)`).
2. WHEN a Document Card has `review_status === 'revision'`, THE Dashboard SHALL render a visually highlighted review-note block with a left border accent in `var(--warning-color)`, positioned above the File Picker.
3. WHEN a candidate selects a file in a File Picker and the file size exceeds `$document['max_size_mb']` megabytes, THE Dashboard SHALL display an inline validation message directly below the File Picker synchronously within the `change` event handler.
4. WHEN a candidate selects a file in a File Picker that passes size and type validation, THE Dashboard SHALL update the Status Pill text to "Siap diunggah" and apply the success colour class within the same event handler invocation.
5. THE Dashboard SHALL render the File Picker label text in the format: uppercase file type abbreviations separated by `/`, followed by the size limit in MB (e.g., "Pilih file (PDF/DOC, maks. 2 MB)").
6. WHEN a Document Card has `$document['download_url']` set and `$document['generated']` is true, THE Dashboard SHALL render both an "Unduh PDF Terisi Otomatis" link and a separate "Unduh Form Kosong" link, each as distinct inline `<a>` elements.
7. IF a Document Card has `$document['additional']` set to a truthy value, THEN THE Dashboard SHALL include that card only in the "Semua" filter view, and its uploaded/not-uploaded state SHALL NOT be counted in the panel header status pill count for the "Belum Upload" and "Sudah Upload" filter views.

---

### Requirement 4: DRH Form Step Navigation and Save Feedback

**User Story:** As a candidate filling out the multi-section DRH form, I want clear progress indicators, auto-save feedback, and accessible tab navigation, so that I can complete the form confidently across multiple sessions.

#### Acceptance Criteria

1. THE Dashboard SHALL render a DRH progress bar that reflects the ratio of required fields with non-empty valid values (numerator) to the total count of required fields across all DRH tab panels (denominator), updated on every `input` and `change` event fired within any DRH tab panel.
2. WHEN the Draft Save Status is in state `saving`, THE Dashboard SHALL display the text "Menyimpan draf…" and apply a neutral visual style (not success, not error).
3. WHEN the Draft Save Status is in state `saved`, THE Dashboard SHALL display the saved time formatted as a locale time string in HH:MM format (e.g., "Tersimpan pukul 14:35") and apply a `var(--success-soft)` background tint.
4. WHEN the Draft Save Status is in state `error`, THE Dashboard SHALL display an error message indicating that the save failed, and SHALL reveal the retry button (`data-retry-drh-save`) with an `aria-label` attribute whose value is "Coba simpan draf lagi".
5. WHEN a candidate attempts to advance to the next DRH Tab by clicking the "Lanjut" button and the current panel has invalid fields, THE Dashboard SHALL scroll the first invalid field into view, focus it, and display an inline validation tooltip associated via `aria-describedby` for each invalid field in the current panel; each tooltip SHALL be removed when its associated field value becomes valid on a subsequent `input` or `change` event.
6. WHEN a candidate keyboard-navigates the DRH Tab bar using ArrowRight or ArrowLeft, THE Dashboard SHALL move focus to the adjacent tab and activate it, wrapping around at the ends.
7. THE Dashboard SHALL render each DRH Tab button with a completion indicator: a neutral step marker when one or more required fields in that tab's panels are invalid or empty, and a green check marker when all required fields in that tab's panels are non-empty and valid.
8. WHEN a DRH Tab is in the `complete` state (all required fields non-empty and valid), THE Dashboard SHALL update the `drh-tab-status` span text to "· Lengkap" and the tab's `data-completion` attribute to `"complete"`.
9. IF the DRH form has pending unsaved changes (`pendingDrhDraftSaves > 0`) when the candidate clicks "Simpan Daftar Riwayat Hidup", THEN THE Dashboard SHALL wait up to 5 seconds for the in-flight draft save to complete before submitting the form; IF the in-flight save does not complete within 5 seconds or responds with an error, THEN THE Dashboard SHALL display an error message indicating the draft could not be saved and SHALL NOT submit the form.

---

### Requirement 5: Pas Foto Upload Experience

**User Story:** As a candidate, I want to upload and preview my passport photo directly within the DRH form, so that I can confirm it looks correct before submitting.

#### Acceptance Criteria

1. WHEN a candidate selects a photo file that passes all client-side validation, THE Dashboard SHALL display a preview of the selected image inside the `drh-photo-frame` element within 100 ms of the `change` event, without requiring a page reload.
2. IF the selected photo file exceeds 2 MB, THEN THE Dashboard SHALL display an error message in the feedback element, reset the file input to empty, and clear any existing preview image from the `drh-photo-frame` element, without uploading the file.
3. IF the selected photo file is not of type JPG, JPEG, or PNG, THEN THE Dashboard SHALL display a format-error message in the feedback element, reset the file input to empty, and clear any existing preview image from the `drh-photo-frame` element, without uploading the file.
4. WHEN a candidate selects a photo file that passes all client-side validation, THE Dashboard SHALL automatically dispatch the upload via `fetch` without requiring an additional user action, and SHALL display the message "Mengunggah pas foto dan memperbarui PDF DRH…" in the feedback element until the request resolves.
5. WHEN the photo upload fetch request returns a successful (HTTP 2xx) response, THE Dashboard SHALL update the `drh-photo-status` element to "Foto Tersimpan" with the success colour class, update the button label to "Ganti Pas Foto", and update the corresponding Document Card status to "Menunggu review".
6. IF the photo upload request fails due to a network error or a non-2xx HTTP response, THEN THE Dashboard SHALL display the server-provided error message or a generic network-error message in the feedback element, and SHALL NOT change the photo status indicator or the `drh-photo-frame` preview.

---

### Requirement 6: Mobile Responsiveness

**User Story:** As a candidate accessing the dashboard on a mobile device, I want all interactive elements, forms, and status information to be fully accessible and usable at small screen widths, so that I can complete my application from my phone.

#### Acceptance Criteria

1. THE Dashboard SHALL render the DRH Tab bar as a horizontally scrollable row at viewport widths below 640 px, with each tab having `flex: 0 0 auto` and `scroll-snap-align: start` to prevent tabs from wrapping to multiple lines, and SHALL ensure the tab bar scroll does not cause horizontal page overflow.
2. THE Dashboard SHALL render the Summary Cards in a single-column grid at viewport widths below 640 px.
3. THE Dashboard SHALL render the Document Upload grids in a single-column layout at viewport widths below 640 px.
4. THE Dashboard SHALL render all primary action buttons — including the DRH form submit button, "Lanjut", "Sebelumnya", each Filter Tab (`.status-tab`), and the File Picker label (`.document-file-picker`) — with `width: 100%` at viewport widths below 640 px so they are full-width touch targets.
5. THE Dashboard SHALL render the Next-Step Banner in a stacked column layout (content above button) at viewport widths below 640 px.
6. THE Dashboard SHALL maintain a minimum tap target area of 44 × 44 CSS px for all interactive elements — including buttons, links, file inputs, and tab controls — at all viewport sizes; inline text hyperlinks within body copy are exempt from this rule.

---

### Requirement 7: Accessibility and Keyboard Navigation

**User Story:** As a candidate using assistive technology or keyboard-only navigation, I want the dashboard to be fully operable, so that I am not disadvantaged compared to pointer-device users.

#### Acceptance Criteria

1. THE Dashboard SHALL render all tab components (Candidate Tabs and DRH Tabs) with correct WAI-ARIA roles: `role="tablist"` on the container, `role="tab"` on each button with `aria-selected`, `aria-controls`, and `tabindex` attributes; the active tab SHALL have `tabindex="0"` and all inactive tabs SHALL have `tabindex="-1"`.
2. THE Dashboard SHALL render all tab panel sections with `role="tabpanel"` and `aria-labelledby` pointing to the corresponding tab button `id`.
3. WHEN a tab panel is not the active panel, THE Dashboard SHALL set `hidden` on that element so it is removed from the accessibility tree and tab order.
4. THE Dashboard SHALL render the Upload Progress Bar with `role="progressbar"`, `aria-valuemin="0"`, `aria-valuemax="100"`, and `aria-valuenow` matching the current percentage value.
5. THE Dashboard SHALL render every `<input type="file">` within a `<label>` element or with an associated `<label>` via `for`/`id` pairing, so screen readers announce the field purpose.
6. WHEN a field is invalid after form validation, THE Dashboard SHALL set `aria-invalid="true"` on the field and render a visible inline error message element (not a `title` attribute) associated to the field via `aria-describedby`, positioned immediately after the field in the DOM.
7. THE Dashboard SHALL provide a skip-link (`.skip-link`) that navigates to `#konten-utama` when activated, rendered by the shared layout; the skip-link SHALL become visible on receiving keyboard focus, with dimensions of at least 44 × 44 CSS px and a contrast ratio of at least 4.5:1 against its background.
8. THE Dashboard SHALL apply `aria-live="polite"` to the Draft Save Status element and to each upload status badge so screen readers announce changes without interrupting the user.
9. WHEN a candidate activates a Candidate Tab or a DRH Tab, THE Dashboard SHALL move keyboard focus to the newly revealed tab panel element.

---

### Requirement 8: Visual Consistency and Typography

**User Story:** As a candidate, I want a visually consistent, readable, and professional interface, so that I trust the platform and can find information quickly.

#### Acceptance Criteria

1. THE Dashboard SHALL use the Inter typeface at all breakpoints, loaded via the Google Fonts import already present in `style.css`.
2. THE Dashboard SHALL apply `var(--primary-color)` to all primary interactive elements — buttons, active tab indicators, progress fills, and link colours — in their default, hover, and focus states.
3. THE Dashboard SHALL render section panel headings (`<h3>` inside `.panel-header`) in `var(--primary-dark)` at a minimum font size of `1.2rem`.
4. THE Dashboard SHALL maintain a consistent border-radius token: `var(--radius-xl)` (24 px) for page-level panels, `var(--radius-lg)` (18 px) for card-level panels, and `var(--radius-md)` (12 px) for form controls — including `<input>`, `<select>`, `<textarea>`, status pills, and inner buttons.
5. THE Dashboard SHALL define each CSS custom property in `:root` exactly once; the computed values of `--primary-color`, `--primary-dark`, `--success-color`, `--warning-color`, `--success-soft`, and `--warning-soft` SHALL resolve to their canonical hex values at runtime with no subsequent `:root` block overriding them.
6. THE Dashboard SHALL render all upload status labels in sentence-case Indonesian text: "Belum diunggah", "Menunggu review", "Memenuhi syarat", and "Perlu perbaikan" — without `text-transform: uppercase` applied to the `.upload-status` element.

---

### Requirement 9: Empty States and Loading Feedback

**User Story:** As a candidate who has not yet uploaded any documents or filled the DRH, I want clear empty-state messages, so that I understand what to do and do not see broken or confusing UI.

#### Acceptance Criteria

1. WHEN the document upload grid in the "Dokumen Identitas" panel contains zero documents for the `personal` group, THE Dashboard SHALL render a non-empty paragraph or heading inside the grid area explaining that no documents have been configured for this section.
2. WHEN the document upload grid in the "Dokumen Wajib Seleksi" panel contains zero documents for the `required` group, THE Dashboard SHALL render a non-empty paragraph or heading inside the grid area explaining that no documents have been configured for this section.
3. THE Dashboard SHALL render the DRH progress bar with `aria-valuenow="0"` and the progress label text "Memeriksa kelengkapan…" in the server-rendered HTML on initial page load, before any client-side progress calculation has executed.
4. WHEN the photo upload fetch request is in progress, THE Dashboard SHALL display the message "Mengunggah pas foto dan memperbarui PDF DRH…" in the feedback element; WHEN the request completes successfully, THE Dashboard SHALL replace that message with a success confirmation; IF the request fails, THE Dashboard SHALL replace that message with an error description.
5. WHEN a session flash value with class `alert-success` is present, THE Dashboard SHALL render the flash message element with `role="status"`; WHEN a session flash value with class `alert-error` is present, THE Dashboard SHALL render the flash message element with `role="alert"`.

---

### Requirement 10: Data Integrity (Round-trip)

**User Story:** As a candidate, I want the data I enter into the DRH form to be saved and restored accurately, so that I never lose information between sessions.

#### Acceptance Criteria

1. WHEN a candidate saves the DRH form and reloads the page, THE Dashboard SHALL render each DRH field pre-populated with the previously saved value, matching the value stored in `$drhData`: text and textarea fields SHALL contain the saved string, and select fields SHALL have the saved option marked as `selected`.
2. WHEN a repeater section (e.g., education history) contains multiple saved rows, THE Dashboard SHALL render one form-row element per saved entry, with each field pre-populated from the corresponding index in `$drhData[$sectionKey]`.
3. WHEN a candidate adds and then removes all but one repeater row, THE Dashboard SHALL clear the remaining row's field values to empty strings rather than removing the last row element, preserving the row structure.
4. WHEN a candidate saves the DRH form via the draft endpoint and then reloads the page, THE Dashboard SHALL render text and textarea fields containing string values identical to those submitted, and select fields with the saved option marked as `selected`.
5. THE Dashboard SHALL render the `birth_city` select field with the correct city option pre-selected based on `$drhData['personal']['birth_city']`, after populating the city list based on the saved province value.
6. IF `$drhData['personal']['birth_city']` contains a value that does not match any city code in the selected province's city list, THEN THE Dashboard SHALL pre-select the "Lainnya (isi manual)" option and populate the `birth_city_other` input with the saved value.
