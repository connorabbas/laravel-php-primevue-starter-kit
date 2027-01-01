---
paths:
  - 'resources/js/**/*.vue'
---

# Vue

## Use PrimeVue v4 and existing wrappers
Use `<script setup lang="ts">` and consult PrimeVue's v4 MCP or official v4 documentation before changing component props, slots, events, Pass Through keys, or tokens. Check sibling pages and reuse existing wrappers first where they serve the same purpose. Otherwise prefer PrimeVue catalog components, shared branding components, or semantic HTML. Ask before building a new custom interactive control.

## Style PrimeVue with tokens and supported Pass Through keys
This project uses PrimeVue v4 styled mode with its custom preset in `resources/js/theme/`. Use Tailwind CSS for layout around PrimeVue components, not to restyle component borders, radii, shadows, or colors. Use the `tailwindcss-primeui` theme-aware surface, primary, text, border, and radius utilities instead of raw Tailwind color classes or `dark:` variants. Customize PrimeVue appearance with design tokens through the `dt` prop or the global preset. Use Pass Through only for supported internal spacing and layout adjustments; consult the PrimeVue MCP server for valid keys and do not use `:deep()` overrides.

## Use the Inertia menu wrappers
Use `resources/js/components/router-link-menus/` for app navigation that needs menus, menubars, breadcrumbs, tabs, tiered menus, context menus, or panel menus. These wrappers preserve Inertia visits for items with a `route` property. Use ordinary anchors for external links and assets. See the [component rules](components.md#preserve-the-primevue-menu-wrappers) when modifying a wrapper.

## Use Inertia for forms
Use Inertia's `useForm()` with a native form and `@submit.prevent` for application mutations. Validate on the server, associate labels with input IDs, and show field errors with `InputErrors.vue` and PrimeVue's `invalid` prop. Preserve keyboard submission, loading, and disabled states. Use PrimeVue `Password` with appropriate autocomplete and an accessible visibility toggle; clear secrets when done and keep them out of remembered state.

## Use Lucide icons
Use icons only from `@lucide/vue`; PrimeIcons is not installed. Import only the icons needed by the component and render them through the relevant PrimeVue icon slot. Never use `pi pi-*` class strings. For menu models, use the custom `MenuItem.lucideIcon` field instead of PrimeVue's string `icon` field.

## Render Inertia button links with PrimeVue
When an internal Inertia link is presented as a button, render a PrimeVue `Button` with Inertia's `Link` passed through the button's `as` prop and the named route passed to `href`. Import `Link` as `InertiaLink`, preserve SPA navigation, and apply `no-underline` when needed. Do not nest `Button` and `Link`, and do not style a plain anchor to imitate a PrimeVue button.

## Place actions consistently
- In cards and page forms, keep actions in the body, left-aligned with `flex flex-wrap items-center gap-3`. Place the primary action first, followed by secondary or cancel actions using `severity="secondary"` and the surrounding layout's button style. Reserve full-width primary submits for dedicated auth forms.
- For navigation-only secondary actions, use a PrimeVue link-style button and align it opposite the primary action when the layout supports it.
- In dialogs and drawers, place footer actions together and right-align them. Put cancel before the solid primary action in DOM order. Use `severity="danger"` for destructive actions.
- Keep actions and pagination near the controls they affect. If a submit button is outside its form, associate it with `type="submit"` and `form="<form-id>"`.
