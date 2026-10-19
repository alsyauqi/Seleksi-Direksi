# Implementation Plan: Candidate Dashboard UX Improvement

## Overview

This implementation plan addresses all 10 requirements for improving the candidate dashboard UX in the Seleksi Calon Dewan Direksi LPP RRI 2026-2031 portal. The work is divided into CSS improvements in `public/css/style.css`, HTML/PHP enhancements in `app/Views/candidate/dashboard.php`, JavaScript functionality for interactivity, and comprehensive testing.

**Implementation Language**: PHP/HTML/CSS/JavaScript (CodeIgniter 4 framework)

---

## Tasks

- [x] 1. Add CSS design tokens and base styles
  - [x] 1.1 Add new CSS custom properties for warning and success states
    - Add `--warning-color`, `--warning-soft`, `--success-color`, `--success-soft` to `:root`
    - Ensure values match design spec: `#d97706`, `#fef3c7`, `#16a34a`, `#dcfce7`
    - _Requirements: 1.2, 1.3, 2.5, 8.5_
  
  - [x] 1.2 Add typography and spacing tokens
    - Define `--font-family`, `--radius-xl`, `--radius-lg`, `--radius-md`
    - Add spacing tokens: `--spacing-sm`, `--spacing-md`, `--spacing-lg`
    - _Requirements: 8.1, 8.4_

- [x] 2. Implement Next-Step Banner visual priority (Requirement 1)
  - [x] 2.1 Enhance Next-Step Banner border and color scheme
    - Add 4px–8px left border accent using `var(--primary-color)`
    - Implement conditional color classes: `.state-warning`, `.state-success`
    - Apply warning colors when `$revisionCount > 0`, success when all documents approved
    - _Requirements: 1.1, 1.2, 1.3_
  
  - [x] 2.2 Ensure call-to-action button accessibility
    - Minimum 44×44px hit area with proper padding/margin
    - Focus states with visible outline
    - _Requirements: 1.4, 7.1_

- [x] 3. Implement Upload Progress Communication (Requirement 2)
  - [x] 3.1 Add animated progress bar with reduced motion support
    - Implement 300ms fill transition using CSS transitions
    - Add `prefers-reduced-motion` media query to disable animation
    - _Requirements: 2.1, 2.2_
  
  - [x] 3.2 Ensure progress bar synchronization
    - Use same source value (`$requiredProgressPercent`) for percentage display and fill width
    - Add `data-upload-progress` and `data-upload-fill` attributes
    - _Requirements: 2.3_
  
  - [x] 3.3 Update summary cards revision indicator
    - Apply `var(--warning-color)` accent when `$revisionCount > 0`
    - Apply neutral accent when `$revisionCount === 0`
    - _Requirements: 2.5_

- [x] 4. Implement Document Card Clarity (Requirement 3)
  - [x] 4.1 Add Status Pill with distinct states
    - Implement four color states: not-uploaded (neutral), pending (blue), approved (green), revision (amber)
    - Use CSS classes: `.status-not-uploaded`, `.status-pending`, `.status-approved`, `.status-revision`
    - _Requirements: 3.1_
  
  - [x] 4.2 Implement review note block for revisions
    - Add warning-color left border accent for documents with `review_status === 'revision'`
    - Position above File Picker in DOM
    - _Requirements: 3.2_
  
  - [x] 4.3 Add inline file validation messages
    - Display size validation message in `change` event handler
    - Display type validation message for invalid formats
    - _Requirements: 3.3_
  
  - [x] 4.4 Update Status Pill on valid file selection
    - Change text to "Siap diunggah" and apply success color class
    - Update in same `change` event handler invocation
    - _Requirements: 3.4_
  
  - [x] 4.5 Format File Picker label text
    - Display uppercase file type abbreviations separated by `/`
    - Append size limit: `Pilih file (PDF/DOC, maks. 2 MB)`
    - _Requirements: 3.5_
  
  - [x] 4.6 Implement separate links for generated documents
    - "Unduh PDF Terisi Otomatis" link for `$document['download_url']` when `$document['generated']`
    - "Unduh Form Kosong" link as separate `<a>` element
    - _Requirements: 3.6_
  
  - [x] 4.7 Handle additional documents in filter logic
    - Include `additional` documents only in "Semua" filter view
    - Exclude from "Belum Upload" and "Sudah Upload" counts
    - _Requirements: 3.7_

- [x] 5. Implement DRH Form Navigation and Save Feedback (Requirement 4)
  - [x] 5.1 Add DRH progress bar
    - Calculate ratio of required fields with non-empty valid values to total required fields
    - Update on every `input` and `change` event within DRH tab panels
    - _Requirements: 4.1_
  
  - [x] 5.2 Implement auto-save status display
    - `saving` state: "Menyimpan draf…" with neutral styling
    - `saved` state: "Tersimpan pukul HH:MM" with `var(--success-soft)` background
    - `error` state: Error message with retry button visible
    - _Requirements: 4.2, 4.3, 4.4_
  
  - [x] 5.3 Add inline validation tooltips for invalid fields
    - Scroll first invalid field into view on "Lanjut" click
    - Focus invalid field and display tooltip via `aria-describedby`
    - Remove tooltip when field becomes valid
    - _Requirements: 4.5_
  
  - [x] 5.4 Implement keyboard navigation for DRH Tabs
    - ArrowRight/ArrowLeft moves focus and activates adjacent tabs
    - Wrap around at ends
    - _Requirements: 4.6_
  
  - [x] 5.5 Add per-tab completion indicators
    - Neutral step marker when required fields invalid/empty
    - Green check marker when all required fields valid
    - Update `drh-tab-status` span and `data-completion` attribute
    - _Requirements: 4.7, 4.8_
  
  - [x] 5.6 Handle pending draft saves on form submission
    - Wait up to 5 seconds for in-flight draft save to complete
    - Display error if save fails or times out
    - Do not submit form if draft save fails
    - _Requirements: 4.9_

- [x] 6. Implement Pas Foto Upload Experience (Requirement 5)
  - [x] 6.1 Add image preview functionality
    - Display selected image in `drh-photo-frame` within 100ms of `change` event
    - No page reload required
    - _Requirements: 5.1_
  
  - [x] 6.2 Implement file size validation (2MB limit)
    - Show error message, reset input, clear preview for oversized files
    - Do not upload oversized files
    - _Requirements: 5.2_
  
  - [x] 6.3 Implement file type validation (JPG/JPEG/PNG only)
    - Show format-error message, reset input, clear preview for invalid types
    - Do not upload invalid type files
    - _Requirements: 5.3_
  
  - [x] 6.4 Auto-upload on valid selection
    - Dispatch `fetch` request automatically without additional user action
    - Display "Mengunggah pas foto dan memperbarui PDF DRH…" during upload
    - _Requirements: 5.4_
  
  - [x] 6.5 Update UI on successful upload
    - Change `drh-photo-status` to "Foto Tersimpan" with success class
    - Update button label to "Ganti Pas Foto"
    - Update corresponding Document Card status to "Menunggu review"
    - _Requirements: 5.5_
  
  - [x] 6.6 Handle upload errors gracefully
    - Display server-provided or generic network-error message
    - Do not change photo status or preview on error
    - _Requirements: 5.6_

- [x] 7. Implement Mobile Responsiveness (Requirement 6)
  - [x] 7.1 Make DRH Tab bar horizontally scrollable on mobile
    - Horizontal scroll at viewport < 640px with `flex: 0 0 auto`
    - Use `scroll-snap-align: start` to prevent wrapping
    - Prevent horizontal page overflow
    - _Requirements: 6.1_
  
  - [x] 7.2 Stack Summary Cards and Document Grid on mobile
    - Single-column grid layout at viewport < 640px
    - _Requirements: 6.2, 6.3_
  
  - [x] 7.3 Make action buttons full-width on mobile
    - Apply `width: 100%` to DRH form submit, "Lanjut", "Sebelumnya", filter tabs, file pickers
    - _Requirements: 6.4_
  
  - [x] 7.4 Stack Next-Step Banner on mobile
    - Column layout with content above button at viewport < 640px
    - _Requirements: 6.5_
  
  - [x] 7.5 Ensure minimum 44×44px tap targets
    - All interactive elements meet minimum touch target size
    - Inline text hyperlinks exempt
    - _Requirements: 6.6_

- [x] 8. Implement Accessibility and Keyboard Navigation (Requirement 7)
  - [x] 8.1 Add proper ARIA roles for tabs
    - `role="tablist"` on container, `role="tab"` on buttons with `aria-selected`, `aria-controls`, `tabindex`
    - Active tab: `tabindex="0"`, inactive tabs: `tabindex="-1"`
    - _Requirements: 7.1_
  
  - [x] 8.2 Add tab panel attributes
    - `role="tabpanel"` and `aria-labelledby` pointing to tab button ID
    - Hide inactive panels with `hidden` attribute
    - _Requirements: 7.2, 7.3_
  
  - [x] 8.3 Implement accessible progress bar
    - `role="progressbar"`, `aria-valuemin="0"`, `aria-valuemax="100"`, `aria-valuenow` matching percentage
    - _Requirements: 7.4_
  
  - [x] 8.4 Ensure file inputs have labels
    - Wrap in `<label>` or use `for`/`id` pairing
    - Screen readers announce field purpose
    - _Requirements: 7.5_
  
  - [x] 8.5 Add inline error messages for invalid fields
    - Set `aria-invalid="true"` on field
    - Render visible error element with `aria-describedby` association
    - _Requirements: 7.6_
  
  - [x] 8.6 Implement skip-link functionality
    - Skip link to `#konten-utama` with 44×44px minimum size
    - 4.5:1 contrast ratio when visible
    - _Requirements: 7.7_
  
  - [x] 8.7 Add aria-live regions for dynamic content
    - `aria-live="polite"` on Draft Save Status and upload status badges
    - Screen readers announce changes without interruption
    - _Requirements: 7.8_
  
  - [x] 8.8 Move focus to revealed tab panel on tab activation
    - Focus moves to new tab panel element when tab activated
    - _Requirements: 7.9_

- [x] 9. Implement Empty States and Loading Feedback (Requirement 9)
  - [x] 9.1 Add empty state messages for document groups
    - Non-empty paragraph/heading when `personal` group has zero documents
    - Non-empty paragraph/heading when `required` group has zero documents
    - _Requirements: 9.1, 9.2_
  
  - [x] 9.2 Initialize DRH progress bar with loading state
    - `aria-valuenow="0"` and "Memeriksa kelengkapan…" text in server-rendered HTML
    - _Requirements: 9.3_
  
  - [x] 9.3 Add photo upload status messages
    - "Mengunggah pas foto dan memperbarui PDF DRH…" during upload
    - Success confirmation on completion
    - Error description on failure
    - _Requirements: 9.4_
  
  - [x] 9.4 Set proper roles for flash messages
    - `role="status"` for `alert-success` class
    - `role="alert"` for `alert-error` class
    - _Requirements: 9.5_

- [x] 10. Implement Data Integrity (Round-trip) (Requirement 10)
  - [x] 10.1 Pre-populate DRH fields from saved data
    - Text/textarea fields contain saved string value
    - Select fields have saved option marked as `selected`
    - _Requirements: 10.1, 10.4_
  
  - [x] 10.2 Handle repeater sections correctly
    - Render one form-row per saved entry
    - Clear remaining row to empty strings (not remove) when all but one removed
    - _Requirements: 10.2, 10.3_
  
  - [x] 10.3 Implement city select population
    - Populate cities based on selected province value
    - Pre-select `birth_city` based on `$drhData['personal']['birth_city']`
    - _Requirements: 10.5_
  
  - [x] 10.4 Handle unknown city codes
    - Pre-select "Lainnya (isi manual)" option if city code doesn't match
    - Populate `birth_city_other` with saved value
    - _Requirements: 10.6_

- [x] 11. Write Property-Based Tests
  - [x] 11.1 Write property test for Visual State Consistency
    - **Property 1: Visual State Consistency**
    - **Validates: Requirements 1.2, 1.3, 2.5**
    - Generate random `$revisionCount`, `$approvedRequiredDocumentCount` states
    - Verify banner color class matches expected state
    - Verify summary card revision indicator color matches state
  
  - [x] 11.2 Write property test for Document Status Color Mapping
    - **Property 2: Document Status Color Mapping**
    - **Validates: Requirements 3.1, 8.6**
    - Generate all four `review_status` values
    - Verify each maps to correct CSS class and Indonesian text
    - Verify text is sentence-case (not uppercase)
  
  - [x] 11.3 Write property test for Auto-Save Feedback Accuracy
    - **Property 3: Auto-Save Feedback Accuracy**
    - **Validates: Requirements 4.2, 4.3, 4.4**
    - Simulate `saving`, `saved`, `error` states
    - Verify correct message display and visual styling
    - Verify retry button visibility in error state
  
  - [x] 11.4 Write property test for Progress Bar Synchronization
    - **Property 4: Progress Bar Synchronization**
    - **Validates: Requirements 2.3**
    - Simulate various document upload operations
    - Verify `data-upload-progress` and `data-upload-fill` use same source value
    - Verify values remain synchronized
  
  - [x] 11.5 Write property test for Photo Upload Validation Behavior
    - **Property 5: Photo Upload Validation Behavior**
    - **Validates: Requirements 5.2, 5.3, 5.4**
    - Generate files of various sizes (below/above 2MB)
    - Generate files of various types (valid/invalid)
    - Verify appropriate error handling and preview behavior
  
  - [x] 11.6 Write property test for Mobile Touch Target Compliance
    - **Property 6: Mobile Touch Target Compliance**
    - **Validates: Requirements 6.4, 6.6**
    - Generate viewport widths below 640px
    - Verify full-width buttons and minimum 44×44px tap targets
  
  - [x] 11.7 Write property test for Tab Accessibility State
    - **Property 7: Tab Accessibility State**
    - **Validates: Requirements 7.1, 7.2, 7.3**
    - Generate tab activation sequences
    - Verify correct ARIA attributes for active/inactive states
  
  - [x] 11.8 Write property test for Empty State Display
    - **Property 8: Empty State Display**
    - **Validates: Requirements 9.1, 9.2**
    - Generate document group with zero documents
    - Verify non-empty paragraph/heading is rendered

- [x] 12. Write Unit Tests
  - [x] 12.1 Write unit tests for file upload validation
    - Test file size validation (at, below, above limit)
    - Test file type validation (valid/invalid formats)
    - Test inline error message display
    - Test success state transition
    - _Requirements: 3.3, 3.4, 5.2, 5.3_
  
  - [x] 12.2 Write unit tests for DRH form functionality
    - Test auto-save trigger on input events
    - Test progress bar updates
    - Test per-tab completion indicators
    - Test keyboard navigation
    - _Requirements: 4.1, 4.5, 4.6_
  
  - [x] 12.3 Write unit tests for mobile responsiveness
    - Test responsive layout at 640px breakpoint
    - Test full-width button rendering
    - Test touch target size calculation
    - _Requirements: 6.1, 6.4_
  
  - [x] 12.4 Write unit tests for photo upload functionality
    - Test image preview rendering
    - Test file size/type validation
    - Test auto-upload dispatch
    - Test error handling
    - _Requirements: 5.1, 5.2, 5.3, 5.4_

- [x] 13. Write Integration Tests
  - [x] 13.1 Write integration test for document upload workflow
    - Test complete file selection → validation → upload flow
    - Verify status updates and UI changes
    - _Requirements: 3.1, 3.2, 3.3, 3.4, 3.5, 3.6, 3.7_
  
  - [x] 13.2 Write integration test for DRH form completion
    - Test filling DRH tabs → auto-save → submission flow
    - Verify progress bar and completion indicators update
    - _Requirements: 4.1, 4.2, 4.3, 4.4, 4.5, 4.6, 4.7, 4.8, 4.9_
  
  - [x] 13.3 Write integration test for mobile user flow
    - Test complete workflow on 640px viewport
    - Verify touch targets and full-width elements
    - _Requirements: 6.1, 6.2, 6.3, 6.4, 6.5, 6.6_

- [x] 14. Final Checkpoint - Ensure all tests pass
  - Ensure all tests pass, ask the user if questions arise.

## Notes

- Tasks marked with `*` are optional and can be skipped for faster MVP
- Each task references specific requirements for traceability
- Checkpoints ensure incremental validation
- Property tests validate universal correctness properties
- Unit tests validate specific examples and edge cases
- Integration tests validate end-to-end user flows
- Implementation assumes existing PHP/CodeIgniter 4 architecture remains unchanged

## Task Dependency Graph

```json
{
  "waves": [
    { "id": 0, "tasks": ["1.1", "1.2"] },
    { "id": 1, "tasks": ["2.1", "2.2"] },
    { "id": 2, "tasks": ["3.1", "3.2", "3.3"] },
    { "id": 3, "tasks": ["4.1", "4.2", "4.3"] },
    { "id": 4, "tasks": ["4.4", "4.5", "4.6", "4.7"] },
    { "id": 5, "tasks": ["5.1", "5.2", "5.3"] },
    { "id": 6, "tasks": ["5.4", "5.5", "5.6"] },
    { "id": 7, "tasks": ["6.1", "6.2", "6.3"] },
    { "id": 8, "tasks": ["6.4", "6.5", "6.6"] },
    { "id": 9, "tasks": ["7.1", "7.2", "7.3", "7.4"] },
    { "id": 10, "tasks": ["7.5", "8.1", "8.2", "8.3"] },
    { "id": 11, "tasks": ["8.4", "8.5", "8.6", "8.7"] },
    { "id": 12, "tasks": ["8.8", "9.1", "9.2", "9.3"] },
    { "id": 13, "tasks": ["9.4", "10.1", "10.2", "10.3"] },
    { "id": 14, "tasks": ["10.4", "11.1", "11.2", "11.3"] },
    { "id": 15, "tasks": ["11.4", "11.5", "11.6", "11.7"] },
    { "id": 16, "tasks": ["11.8", "12.1", "12.2", "12.3"] },
    { "id": 17, "tasks": ["12.4", "13.1", "13.2", "13.3"] }
  ]
}
```