# Design Document: Candidate Dashboard UX Improvement

**Feature:** candidate-dashboard-ux  
**Spec ID:** 4ebd44f6-7f89-4961-b9c2-f5466294509a  
**Workflow Type:** requirements-first  
**Spec Type:** feature

---

## Overview

This design document outlines the technical implementation for improving the user interface and user experience of the candidate dashboard in the Seleksi Calon Dewan Direksi LPP RRI 2026-2031 portal.

The current dashboard (`app/Views/candidate/dashboard.php`) is functionally complete but has several UX pain points:
- The next-step banner does not stand out enough
- Progress communication is fragmented
- The DRH tab form lacks save-state clarity on mobile
- Document cards are visually dense
- Empty states and error feedback are inconsistent
- The colour hierarchy is flat

**Design Goals:**
- Maintain existing PHP/CodeIgniter 4 architecture
- No changes to data model or URL structure
- Keep dashboard markup in `app/Views/candidate/dashboard.php` and component styling in `public/css/style.css`
- Keep reusable tab and photo-upload behavior in `public/js/`, with regression tests in `tests/frontend/`

---

## Architecture

### File Structure

```
app/
└── Views/
    └── candidate/
        └── dashboard.php        # Enhanced dashboard template
public/
├── css/
    └── style.css               # Enhanced CSS with new design tokens
└── js/
    ├── candidate-dashboard-tabs.js  # Shared tab activation and focus behavior
    └── candidate-drh-photo.js      # Photo preview and upload state handling
tests/
└── frontend/
    ├── candidate-dashboard-tabs.test.js
    └── candidate-drh-photo.test.js
```

### CSS Architecture

The CSS changes follow a modular approach:
1. **Design Tokens** - CSS custom properties for colors, spacing, and typography
2. **Base Styles** - Standard utility classes for consistent behavior
3. **Component Styles** - Specific implementations for each UI component
4. **Responsive Styles** - Mobile-first media queries at 640px breakpoint

### PHP Template Architecture

The dashboard template maintains the existing CodeIgniter 4 structure while enhancing:
- Semantic HTML with proper ARIA attributes
- Conditional rendering based on application state
- Client-side JavaScript hooks for interactivity

---

## Components and Interfaces

### Next-Step Banner Component

The next-step banner is the primary call-to-action element that should be immediately visible.

**Visual Hierarchy:**
- Left border accent (4px–8px) using `var(--primary-color)`
- Conditional color scheme based on application state:
  - Default blue: Normal state
  - Warning: When `$revisionCount > 0`
  - Success: When all documents approved and no revisions
- Call-to-action button with minimum 44×44px hit area

**Implementation Pattern:**
```php
<section class="candidate-next-step <?= $revisionCount > 0 ? 'state-warning' : ($approvedRequiredDocumentCount === count($requiredDocuments) ? 'state-success' : '') ?>">
```

### Document Card Component

Each document card displays document information, status, and file upload functionality.

**Status States:**
- Not-uploaded: Neutral grey
- Pending review: Blue
- Approved: Green
- Revision: Amber

**Visual Elements:**
- Status pill with distinct colors per state
- Review note block with warning-color accent when revisions needed
- File picker label with format and size information
- Inline validation message for file size/type errors

**Implementation Pattern:**
```php
<span class="upload-status <?= $statusClass ?>" data-status="<?= $document['review_status'] ?>">
```

### DRH Form Navigation Component

The DRH form uses a two-level navigation system:
1. **Candidate Tabs** - "Data Pribadi & DRH" / "Unggah Dokumen"
2. **DRH Tabs** - Section navigation within DRH form (A, B, C, etc.)

**Features:**
- Progress bar showing completion percentage
- Per-tab completion indicators (step markers)
- Auto-save feedback with status messages
- Keyboard navigation support (ArrowRight/ArrowLeft)

**Implementation Pattern:**
```php
<nav class="drh-tabs" role="tablist" aria-label="Bagian Daftar Riwayat Hidup">
    <button class="drh-tab" aria-selected="true" data-drh-tab="personal">
        <span class="drh-tab-step">A</span>
        <span class="drh-tab-title">Data Pribadi</span>
        <span class="drh-tab-status" data-drh-tab-status="personal"></span>
    </button>
</nav>
```

### Pas Foto Upload Component

Dedicated photo upload section within the DRH form with preview functionality.

**Features:**
- Real-time image preview without page reload
- Client-side validation (file size, type)
- Automatic upload on valid selection
- Status feedback and error handling

**Implementation Pattern:**
```php
<div class="drh-photo-frame" data-drh-photo-frame>
    <img src="" class="drh-photo-img" data-drh-photo-preview hidden>
    <div class="drh-photo-placeholder" data-drh-photo-placeholder>
        <svg ...></svg>
        <span class="drh-photo-placeholder-size">4 × 6 cm</span>
        <span class="drh-photo-placeholder-bg">Latar Merah</span>
    </div>
</div>
```

---

## Data Models

### Document Object Structure

```php
[
    'id' => int,
    'name' => string,
    'group' => 'personal'|'required'|'additional',
    'uploaded' => bool,
    'original_name' => string|null,
    'review_status' => 'not_uploaded'|'pending'|'approved'|'revision',
    'review_note' => string|null,
    'download_url' => string|null,
    'preview_url' => string|null,
    'extensions' => array of strings,
    'accept' => string,
    'max_size_mb' => int,
    'generated' => bool,
]
```

### DRH Data Structure

```php
[
    'personal' => [
        'full_name' => string,
        'position' => string,
        'birth_date' => string (YYYY-MM-DD),
        'birth_city' => string,
        'birth_city_other' => string,
        ...
    ],
    'family' => [
        'spouse' => [
            'name' => string,
            'occupation' => string,
            ...
        ],
        'children' => [
            ['name' => string, 'birth_date' => string, ...],
            ...
        ]
    ],
    'education' => [
        ['level' => string, 'institution' => string, ...],
        ...
    ],
    ...
]
```

---

## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system—essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*

### Property 1: Visual State Consistency

*For any* candidate dashboard state, the next-step banner color scheme and summary card revision indicator must accurately reflect the current `$revisionCount` and `$approvedRequiredDocumentCount` values, with warning colors used when revisions exist and success colors used when all required documents are approved and no revisions remain.

**Validates: Requirements 1.2, 1.3, 2.5**

### Property 2: Document Status Color Mapping

*For any* document in the dashboard, when its `review_status` is `not_uploaded`, `pending`, `approved`, or `revision`, the displayed Status Pill must use the corresponding distinct color (neutral grey, blue, green, amber respectively) and the text must be sentence-case Indonesian ("Belum diunggah", "Menunggu review", "Memenuhi syarat", "Perlu perbaikan").

**Validates: Requirements 3.1, 8.6**

### Property 3: Auto-Save Feedback Accuracy

*For any* DRH form state, when the draft save status is `saving`, `saved`, or `error`, the displayed message and visual style must accurately reflect that state: "Menyimpan draf…" with neutral styling, "Tersimpan pukul HH:MM" with success styling, or error message with retry button visible.

**Validates: Requirements 4.2, 4.3, 4.4**

### Property 4: Progress Bar Synchronization

*For any* document upload operation, the progress percentage value (`data-upload-progress`) and the progress bar fill width (`data-upload-fill`) must be derived from the same source value (`$requiredProgressPercent`) and remain synchronized at all times.

**Validates: Requirements 2.3**

### Property 5: Photo Upload Validation Behavior

*For any* photo file selection event, if the file exceeds 2 MB or is not of type JPG/JPEG/PNG, the file input must be reset, the preview cleared, and an appropriate error message displayed; if the file passes validation, the preview must be displayed and upload initiated automatically.

**Validates: Requirements 5.2, 5.3, 5.4**

### Property 6: Mobile Touch Target Compliance

*For any* viewport width below 640px, all primary action buttons (DRH form submit, "Lanjut", "Sebelumnya", filter tabs, file pickers) must render with `width: 100%`, and all interactive elements must maintain a minimum 44×44px tap target area.

**Validates: Requirements 6.4, 6.6**

### Property 7: Tab Accessibility State

*For any* tab component (Candidate Tab or DRH Tab), when a tab is active, it must have `aria-selected="true"` and `tabindex="0"`, while inactive tabs must have `aria-selected="false"` and `tabindex="-1"`. The active tab's panel must have `role="tabpanel"`, `aria-labelledby` pointing to the tab button ID, and must not have the `hidden` attribute.

**Validates: Requirements 7.1, 7.2, 7.3**

### Property 8: Empty State Display

*For any* document group (personal or required) that contains zero documents, the document upload grid must render a non-empty paragraph or heading explaining that no documents have been configured for that section.

**Validates: Requirements 9.1, 9.2**

---

## Error Handling

### File Upload Errors

**Client-Side Validation:**
```javascript
// File size validation
if (file.size > maxBytes) {
    showValidationError(`Ukuran file terlalu besar. Maksimal ${maxSize} MB.`);
    resetFileInput();
    return;
}

// File type validation
const allowedTypes = ['image/jpeg', 'image/png'];
if (!allowedTypes.includes(file.type)) {
    showValidationError('Format file tidak didukung. Gunakan JPG, JPEG, atau PNG.');
    resetFileInput();
    return;
}
```

**Server-Side Handling:**
```php
// In document upload endpoint
if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
    session()->setFlashdata('error', 'Ukuran file terlalu besar. Maksimal 2 MB.');
    return redirect()->back()->withInput();
}

if (!in_array($extension, $allowedExtensions)) {
    session()->setFlashdata('error', 'Format file tidak didukung.');
    return redirect()->back()->withInput();
}
```

### DRH Save Errors

```javascript
// Auto-save error handling
fetch(draftUrl, { ... })
    .then(response => {
        if (!response.ok) throw new Error('Save failed');
        setDraftStatus('saved', new Date());
    })
    .catch(error => {
        setDraftStatus('error', error.message);
        showRetryButton();
    });
```

### Photo Upload Errors

```javascript
// Fetch error handling
fetch(uploadUrl, formData)
    .then(response => {
        if (!response.ok) throw new Error(`HTTP ${response.status}`);
        return response.json();
    })
    .then(data => {
        updatePhotoStatus('Foto Tersimpan', 'success');
    })
    .catch(error => {
        updatePhotoStatus('Upload gagal', 'error');
        showGenericErrorMessage();
    });
```

---

## Testing Strategy

### Dual Testing Approach

This feature uses a dual testing approach:
- **Unit tests**: Verify specific examples, edge cases, and error conditions
- **Property tests**: Verify universal properties across all inputs (when applicable)

### Property-Based Testing (When Applicable)

For features with universal properties, we use property-based testing:

**Property 1: Visual State Consistency**
- Generate random states for `$revisionCount`, `$approvedRequiredDocumentCount`
- Verify banner color class matches expected state
- Verify summary card revision indicator color matches state

**Property 2: Document Status Color Mapping**
- Generate all four `review_status` values
- Verify each maps to correct CSS class and Indonesian text
- Verify text is sentence-case (not uppercase)

**Property 3: Auto-Save Feedback Accuracy**
- Simulate `saving`, `saved`, `error` states
- Verify correct message display and visual styling
- Verify retry button visibility in error state

**Property 4: Photo Upload Validation**
- Generate files of various sizes (below/above 2MB)
- Generate files of various types (valid/invalid)
- Verify appropriate error handling and preview behavior

### Unit Testing Strategy

For non-PBT scenarios, we use example-based unit tests:

**File Upload Component Tests:**
- Test file size validation (files at, below, above limit)
- Test file type validation (valid formats, invalid formats)
- Test inline error message display
- Test success state transition

**DRH Form Tests:**
- Test auto-save trigger on input events
- Test progress bar updates
- Test per-tab completion indicators
- Test keyboard navigation

**Mobile Responsiveness Tests:**
- Test responsive layout at 640px breakpoint
- Test full-width button rendering on mobile
- Test touch target size calculation

### Test Configuration

- Property-based tests: Minimum 100 iterations
- Unit tests: Representative examples for each scenario
- Integration tests: End-to-end user flows (1-2 examples)
- Mock usage: AWS services, external APIs for cost efficiency

### Test Tags

Each test must reference its design property:
```
Feature: candidate-dashboard-ux, Property 1: Visual State Consistency
Feature: candidate-dashboard-ux, Property 2: Document Status Color Mapping
Feature: candidate-dashboard-ux, Property 3: Auto-Save Feedback Accuracy
```

---

## Implementation Notes

### CSS Custom Properties

Add these to `:root` in `public/css/style.css`:

```css
:root {
    /* Original properties */
    --primary-color: #0b5ed7;
    --primary-dark: #0a3d91;
    --primary-soft: #eaf2ff;
    --accent: #f59e0b;
    
    /* New properties for requirement 1 (next-step banner) */
    --warning-color: #d97706;
    --warning-soft: #fef3c7;
    --success-color: #16a34a;
    --success-soft: #dcfce7;
    
    /* Typography */
    --font-family: 'Inter', sans-serif;
    
    /* Border radius tokens */
    --radius-xl: 24px;
    --radius-lg: 18px;
    --radius-md: 12px;
    
    /* Spacing */
    --spacing-sm: 8px;
    --spacing-md: 16px;
    --spacing-lg: 24px;
}
```

### JavaScript Interactivity

Include these event handlers:

```javascript
// Document upload validation
document.addEventListener('change', (e) => {
    if (e.target.matches('input[type="file"][name^="documents["]')) {
        validateFileSize(e.target);
        validateFileType(e.target);
    }
});

// DRH auto-save
document.addEventListener('input', (e) => {
    if (e.target.closest('.drh-form')) {
        triggerDrhDraftSave();
    }
});

// DRH tab keyboard navigation
document.addEventListener('keydown', (e) => {
    if (e.target.matches('.drh-tab')) {
        handleDrhTabNavigation(e);
    }
});

// Photo upload preview
document.addEventListener('change', (e) => {
    if (e.target.matches('input[data-drh-photo-input]')) {
        handlePhotoPreview(e.target);
    }
});
```

### Mobile Responsiveness

Media query at 640px breakpoint:

```css
@media (max-width: 640px) {
    .doc-upload-grid,
    .summary-grid,
    .dashboard-panel > .form-actions {
        grid-template-columns: 1fr;
    }
    
    .candidate-next-step {
        flex-direction: column;
        align-items: stretch;
    }
    
    .candidate-next-step button,
    .btn-primary,
    .status-tab,
    .document-file-picker {
        width: 100%;
    }
    
    .drh-tabs {
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        -webkit-overflow-scrolling: touch;
    }
    
    .drh-tab {
        flex: 0 0 auto;
        scroll-snap-align: start;
    }
}
```

---

## Design Decisions

### Color Scheme Rationale

**Warning Colors:**
- `--warning-color: #d97706` - Clear amber/orange for revision state
- `--warning-soft: #fef3c7` - Light amber background for warning contexts

**Success Colors:**
- `--success-color: #16a34a` - Vibrant green for approval state
- `--success-soft: #dcfce7` - Light green background for success contexts

**Rationale:** These colors provide sufficient contrast for accessibility while maintaining visual hierarchy. The warning color is distinct enough from primary blue to stand out, and the success color clearly indicates completion without being overly aggressive.

### Mobile Breakpoint Selection

**640px breakpoint** chosen because:
- Matches common mobile device width (iPhone SE, many Android devices)
- Allows two-column layout on tablets
- Ensures touch targets remain accessible
- Follows common responsive design practices

### Auto-Save Implementation

**Automatic draft saving:**
- Triggered on `input` and `change` events
- Debounced to prevent excessive server requests
- Visual feedback for saving/saved/error states

**Rationale:** Automatic saving reduces cognitive load and prevents data loss. The debounce prevents server overload while maintaining responsiveness.

### Photo Upload Flow

**Direct upload on selection:**
- Client-side validation first
- Preview displayed immediately
- Upload initiated automatically after validation passes

**Rationale:** Eliminates an extra user action, improving flow. Validation before upload prevents unnecessary network requests.

### Accessibility Priority

**WCAG 2.1 AA compliance:**
- Semantic HTML with proper ARIA attributes
- Keyboard navigation support
- Screen reader announcements for dynamic content
- Sufficient color contrast ratios
- Minimum 44px touch targets

**Rationale:** Accessibility is a requirement, not a feature. Design must work for all users regardless of ability.

---

## References

- CodeIgniter 4 Documentation: https://codeigniter.com/user_guide/
- WCAG 2.1 Guidelines: https://www.w3.org/WAI/WCAG21/quickref/
- Inter Font: https://fonts.google.com/specimen/Inter
- CSS Custom Properties: https://developer.mozilla.org/en-US/docs/Web/CSS/Using_CSS_custom_properties

---

*Design completed for candidate-dashboard-ux feature based on requirements in `requirements.md`.*