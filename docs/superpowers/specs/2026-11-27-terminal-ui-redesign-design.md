# Terminal-inspired UI redesign

## Intent

Give cjFriendCards a cohesive terminal-inspired interface based on the visual language of ascii.rest, especially its form-controls and box-frame pieces. Use a dark terminal appearance by default and provide a small top-right switch for a light terminal appearance. The appearance should feel close to the reference without making the application a simulated terminal.

## Goals and boundaries

- Redesign the application-wide navigation, card list and grid, card details, create/edit forms, relationship controls and HTMX partials, birthday calendar, and interactive relationship graph.
- Keep existing application functionality, routes, data, form validation, sorting, view preferences, export links, and relationship workflows intact. Do not change the backend or data model except where strictly necessary to preserve an existing interface interaction.
- Keep Blade and HTMX; use semantic HTML and browser-native interactive controls. The ascii.rest form-controls example is an animation, not an interactive form component, so use it as visual inspiration rather than substituting it for real controls.
- Provide responsive, readable layouts and accessible interactions on desktop and mobile, including keyboard navigation, visible focus, adequate contrast, labels, accessible names for icon-only buttons, and appropriate status/error messaging. Respect reduced-motion preferences.

## Approaches considered

1. **Terminal-inspired web UI (chosen):** style semantic HTML controls and Blade/HTMX views to resemble the reference while retaining the existing interactive relationship graph. This provides the visual direction with native accessibility and normal browser behavior.
2. **Literal character-grid terminal simulation:** render most of the UI as text-grid graphics. This would mimic a terminal more literally, but would complicate responsive layout, form input, HTMX and accessibility. Not chosen.

## Visual direction

- Default theme: charcoal or near-black background, light monospace text, restrained green accent, and clear high-contrast danger and focus states.
- Light theme: warm light background, dark text, and a similarly restrained green accent.
- Reusable visual patterns inspired by ascii.rest: titled framed panels, fine rules, bracketed action labels, prompt/focus markers, and square-edged controls. Render text and controls as normal web content; decorative characters must not interfere with accessible names or responsive layout.
- Form inputs, select menus, textareas, checkboxes and buttons should visually match the reference as closely as practical while staying real HTML controls. Maintain clear labels, error messages, focus indicators, disabled states and touch-friendly targets.
- Keep the existing graph interactive, including layouts, zoom reset and navigation to a card; adapt its surrounding panel and colors to both themes.

Illustrative layout (not exact copy):

```text
╭─ cjFriendCards ─────────────────── [ dark / light ] ─╮
│ [ cards ]  [ birthdays ]  [ graph ]      [ + new ]   │
╰─────────────────────────────────────────────────────╯

  cardbox_                              [ grid ][ list ]
  ┌─ Ada Lovelace ──────────────────────────────────┐
  │  @ada_lovelace                                  │
  │  email      ada@example.com                     │
  │                        [ view ] [ edit ] [delete]│
  └─────────────────────────────────────────────────┘

  ╭─ edit card ─────────────────────────────────────╮
  │  > first name  [ Ada                          ] │
  │    last name   [ Lovelace                     ] │
  │                         [ cancel ]  [ save ]    │
  ╰─────────────────────────────────────────────────╯
```

## Theme behavior

- Initial appearance defaults to dark regardless of operating-system color preference.
- The accessible top-right switch toggles between dark and light and clearly communicates its state.
- Persist the selection in browser local storage and apply it early enough to avoid a noticeable wrong-theme flash. Handle unavailable storage gracefully by falling back to dark.
- Maintain compatible theme styling for dynamically replaced HTMX content and the relationship graph.

## Verification

- Run the existing Laravel tests and frontend asset build where dependencies are available.
- Add focused tests for theme default/persistence, rendering of key screens and controls, and preservation of existing HTMX/relationship behavior as appropriate to the existing test setup.
- Check both themes across card list/detail/forms, birthdays and graph; verify keyboard focus, readable contrast and mobile widths. Confirm styling does not break form submission, validation, sorting, grid/list switching, exports or relationship actions.

## Non-goals

- Replacing the backend, HTMX or graph library; converting the app into a terminal emulator; adding new contact-management functionality; automatically loading third-party animation scripts just to imitate controls.
