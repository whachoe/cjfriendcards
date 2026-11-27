# Terminal UI Redesign Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans for inline execution, or superpowers:subagent-driven-development if the user explicitly chooses delegation. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Redesign the complete cjFriendCards web interface in the ascii.rest-inspired terminal style, with accessible real controls and a persistent dark/light theme switch.

**Architecture:** Keep Laravel Blade, Vite, HTMX and Cytoscape. Introduce a shared CSS token/component layer and a small early theme bootstrap; adapt each existing view while retaining routes, forms, data, and existing behavior. Test server-rendered output with PHPUnit and browser behavior against an isolated test database, not the user's running application.

**Tech Stack:** PHP 8.2+, Laravel 12, Blade, vanilla CSS/JavaScript, HTMX, Cytoscape, Vite, PHPUnit; Playwright as a development-only browser test dependency if needed.

**Spec:** `docs/superpowers/specs/2026-11-27-terminal-ui-redesign-design.md`

## Global Constraints

- Default to dark regardless of OS preference; top-right control selects light and persists per browser. Gracefully handle unavailable or invalid localStorage values and avoid a wrong-theme flash.
- Preserve current functionality, routes, data, validation, sorting, grid/list choice, exports, relationship operations and graph behavior. Do not change backend or data model except where needed to preserve UI behavior.
- Use Blade, HTMX and native semantic controls, not simulated terminal inputs or a new framework. Decorative box-drawing characters must not pollute accessible names.
- Support keyboard, visible focus, labels, accessible names, error/status semantics, adequate contrast, responsive desktop/mobile layouts and reduced motion.
- Work on an isolated branch/worktree only after checking existing changes and obtaining worktree consent. Never touch the user's live database or their browser's existing app session during tests.
- This project uses Jujutsu with Git backend; inspect repository instructions before creating commits, and avoid changing Git/Jujutsu state without user authorization.

## File Map

- `cjFriendCards/resources/css/app.css`: shared theme tokens, component and responsive styles; preserve any existing utility classes still used.
- `cjFriendCards/resources/views/layout.blade.php`: shared header, accessible navigation, early theme bootstrap and theme control.
- `cjFriendCards/resources/js/app.js` and new `resources/js/theme.js`: initialize switch, persist theme, notify graph and avoid duplicate binding after HTMX swaps.
- `cjFriendCards/resources/views/cards/{index,create,edit,show,birthday-calendar,relationship-graph}.blade.php` and `cards/partials/{add-relationship,relationships-list}.blade.php`: terminal-style views and accessible controls.
- `cjFriendCards/resources/views/welcome.blade.php`: existing `/` welcome page; redesign it consistently without changing the `/` route.
- `cjFriendCards/tests/Feature/TerminalUiTest.php`: Laravel-rendered screen, form and relationship assertions.
- `cjFriendCards/tests/browser/terminal-ui.spec.js`, `playwright.config.js`, `package.json`/lockfile: isolated browser checks if Playwright must be added.

## Review Focus

1. Storage access throws or contains a non-theme value: UI falls back to dark and the switch still works — Task 1 browser tests.
2. Empty cardbox, missing birthday/notes, and long names: no broken actions, clipping, or page-level horizontal overflow at 320px — Task 2 browser tests.
3. Validation errors and previously submitted values: errors remain associated with their fields and the user can correct and submit — Task 3 Laravel and browser tests.
4. HTMX replacement and relationship autocomplete/modal: inserted content remains styled and interactive; keyboard focus returns correctly — Task 4 browser tests.
5. Theme switching and reduced motion while the graph is open: graph remains visible and interactive, recolors without resetting layout or selection, and does not animate when motion is reduced — Task 5 browser tests.

---

### Task 1: Shared terminal shell and persistent theme

**Files:** `resources/views/layout.blade.php`, `resources/views/welcome.blade.php`, `resources/css/app.css`, `resources/js/app.js`, new `resources/js/theme.js`, `tests/Feature/TerminalUiTest.php`, `tests/browser/terminal-ui.spec.js`, `package.json`, lockfile and `playwright.config.js` if browser runner setup is required. All paths are under `cjFriendCards/`.

**Interfaces:** `<html data-theme="dark|light">`; storage key `cjfriendcards-theme`; `<button id="theme-toggle" type="button" aria-pressed="true|false">` where pressed means light; `document` receives `cjfriendcards:themechange` with `detail.theme`. Early head script applies a validated stored theme before stylesheet rendering; theme.js initializes the button and dispatches changes.

- [ ] Establish a clean baseline: run `php artisan test` and `npm run build` in `cjFriendCards/`. If either fails, report the exact failures before proceeding. Set up browser tests with their own temporary SQLite database, app key and server port; never migrate or modify the user's database.
- [ ] Add failing Laravel assertions that `/`, card index and create page render navigation, a main landmark and `#theme-toggle`. Add browser tests asserting: fresh storage gives dark; clicking toggles light with `aria-pressed=true`; reload and navigation retain light; clicking back retains dark; invalid/throwing storage falls back to dark and switching remains usable.
- [ ] Run the new tests and confirm they fail for the missing theme control/behavior, not fixture or server setup.
- [ ] Implement the shared shell, early theme initialization, theme event, and dark/light token palette. Make navigation wrap or collapse without horizontal overflow, preserve all route targets, and give links/buttons visible `:focus-visible` states. Restyle the welcome page without changing its route or links.
- [ ] Run the focused tests and `npm run build`; verify all pass. Check keyboard navigation and 320px/desktop layout in both themes.

### Task 2: Cardbox and birthday views

**Files:** `resources/views/cards/index.blade.php`, `resources/views/cards/birthday-calendar.blade.php`, `resources/css/app.css`, `tests/Feature/TerminalUiTest.php`, `tests/browser/terminal-ui.spec.js`.

**Interfaces:** Preserve existing `view-grid-btn`, `view-list-btn`, `grid-view`, `list-view`, `cardViewMode` localStorage key, sort links and named export routes. Add meaningful accessible names and selected/pressed state to view controls.

- [ ] Write failing tests for a populated index with a card named `Ada Lovelace`, an empty index, both sort links, grid/list toggle persistence, birthday cards and empty birthday view; assert icon-only actions have names and 320px pages have no horizontal overflow with a long unbroken name. Use synthetic fixtures only.
- [ ] Run focused tests and verify failure reflects the missing accessible/redesigned UI assertions.
- [ ] Replace decorative background imagery and existing panels with responsive terminal-framed cards, accessible named actions, readable table/list layout, birthday month panels and clear empty states. Preserve existing route destinations, form methods/CSRF, sort behavior and localStorage key.
- [ ] Re-run focused Laravel/browser tests and build. Check dark and light, sorting, export links and empty/populated views.

### Task 3: Card detail and create/edit forms

**Files:** `resources/views/cards/{create,edit,show}.blade.php`, `resources/css/app.css`, `tests/Feature/TerminalUiTest.php`, `tests/browser/terminal-ui.spec.js`.

**Interfaces:** Preserve existing field names/IDs, `old()` values, read-only/generated unique-name behavior, hidden birthday input and conversion logic, HTTP methods, CSRF, action URLs and export links. Error elements use stable IDs referenced by `aria-describedby`; invalid controls use `aria-invalid="true"`.

- [ ] Write failing tests for create/edit field labels and actions; validation response preserves entered values, associates errors with affected fields, and permits correction/submission. Check optional contact fields and long notes on show page; test focus visibility and 320px responsive layout.
- [ ] Confirm focused tests fail for missing accessible error associations/redesigned components.
- [ ] Restyle form, detail and sidebar panels with native controls, bracket-like buttons and framed sections; preserve all scripts and form semantics. Supply accessible labels for icon-only actions and announce server validation errors without moving focus unexpectedly.
- [ ] Run focused tests, existing `CardControllerTest` and `npm run build`; check both themes and submission/validation manually in an isolated browser context.

### Task 4: Relationships and HTMX interactions

**Files:** `resources/views/cards/partials/{add-relationship,relationships-list}.blade.php`, `resources/css/app.css`, `tests/Feature/TerminalUiTest.php`, `tests/browser/terminal-ui.spec.js`.

**Interfaces:** Retain relationship route names, HTMX attributes, server request shape, autocomplete endpoint and modal update/delete behavior. Any new JS initialization must be safe to run on initial DOM and after `htmx:afterSwap` without duplicate handlers.

- [ ] Write failing tests verifying accessible labels for autocomplete and relationship edit/delete buttons, semantic modal title/state, keyboard selection and Escape/close focus restoration, plus continued relationship add/update/delete behavior after an HTMX swap. Include no-search-results and names containing punctuation.
- [ ] Run focused tests and confirm expected failures are accessibility or reinitialization gaps, not missing fixture setup.
- [ ] Restyle relationship panels, autocomplete, and modal; attach labels to actual visible inputs, make result selection keyboard-operable, retain HTMX semantics, manage dialog focus and restore it on close. Do not interpolate user content into inline JavaScript/HTML; safely encode server data.
- [ ] Run focused browser tests and `php artisan test --filter=RelationshipControllerTest`; verify successful operations and errors in both themes.

### Task 5: Relationship graph and full verification

**Files:** `resources/views/cards/relationship-graph.blade.php`, `resources/css/app.css`, `tests/Feature/TerminalUiTest.php`, `tests/browser/terminal-ui.spec.js`.

**Interfaces:** Existing graph element `#cy`, layout buttons `#layout-tree`, `#layout-circle`, `#layout-grid`, and `#reset-zoom` continue to work; subscribe to `cjfriendcards:themechange` and update Cytoscape styles without reinitializing or changing graph state.

- [ ] Write failing browser tests for both graph themes, theme change without resetting selected layout or zoom, layout buttons/reset and node navigation; verify `prefers-reduced-motion` disables graph layout animation. Include empty graph and keyboard-accessible alternative links to cards.
- [ ] Run focused tests and confirm they fail for the unimplemented graph theme/accessibility behavior.
- [ ] Restyle the graph panel, legend, buttons and Cytoscape colors for each theme; honor reduced motion and provide a textual accessible alternative without removing graph interactions.
- [ ] Run `php artisan test`, `npm run build`, and the complete isolated browser suite. Report test failures and any skipped checks by name. Verify keyboard focus and contrast in both themes, the HTMX relationship flow, graph controls and 320px layout. Confirm `git diff --check` and inspect `git status` for unintended files.

## Completion

Present changes and test results for review. Do not merge or commit unless the user asks; preserve the current checkout and any unrelated user work.
