# Figma to WordPress Build Strategy

A reusable workflow for converting Figma designs into production-ready WordPress themes using Figma Make, Claude Code, Bootstrap 5, ACF, and standard WordPress plugins.

---

## Overview

The goal is to get ~80% of development done through a structured Figma Make → Claude Code pipeline. Figma Make handles the visual build (React/Tailwind output), and Claude Code converts that into a fully functional WordPress theme with Bootstrap, ACF fields, and plugin integrations.

**Key insight:** Figma Make only outputs React + TypeScript. It cannot generate WordPress themes, PHP, or Bootstrap. Don't fight it — let it do what it's good at (visual accuracy) and use Claude Code for the infrastructure conversion.

---

## Phase 1: Figma Make — Generate the Visual Build

### What Figma Make Does Well
- Pixel-accurate translation of Figma designs
- Clean component separation (when prompted correctly)
- Responsive layout with Tailwind utilities
- Extracting exact content, colors, typography from designs

### What It Cannot Do
- WordPress/PHP output
- Bootstrap grid system
- ACF field setup
- Plugin integrations (Gravity Forms, Yoast, etc.)
- Server-side anything

### First Prompt (Combined — Before Guidelines.md Exists)

Attach your Figma design and use a prompt like this. The first section (Code Standards through HTML & Accessibility) will later be copied into Guidelines.md so it persists.

```
Build this landing page from the attached design. Follow these rules:

**Code Standards:**
- Use only Tailwind CSS for styling. Do not import or use Bootstrap, Material UI, or other CSS frameworks.
- No inline style props. All styling must use Tailwind utility classes.
- Define brand colors, fonts, and spacing in the Tailwind theme config or as CSS variables. Never hard-code hex values in components.

**Component Structure:**
- Every visually distinct page section must be its own component in a separate file.
- Keep components under 150 lines. Break larger ones into sub-components.
- Name components descriptively based on their content purpose (e.g., HeroSection, PricingCards, ContactForm).

**HTML & Accessibility:**
- Use semantic HTML elements: header, nav, main, section, footer, form, article.
- Images must have descriptive alt text.
- Form inputs must have associated labels.

**Build Instructions:**
- Break the page into section components based on the distinct visual sections in the design. Each section should be its own component file with a descriptive name.
- Match the design's colors, typography, layout, and spacing as closely as possible.
- Use responsive Tailwind classes so it works on mobile through desktop.
- Do not use placeholder or lorem ipsum content. Match all text from the design exactly.
- Do not install unnecessary dependencies.
```

### After First Build — Set Up Guidelines.md

Once the build is generated and you can see the code editor file tree:

1. Navigate to `guidelines/Guidelines.md`
2. Paste in the **Code Standards**, **Component Structure**, and **HTML & Accessibility** sections from above
3. These now apply to all future prompts in this file and can be reused in new Make files

### Iterating in Figma Make

For follow-up prompts, you only need to describe what to change — the guidelines handle the "how":
- "Make the hero section taller and center the headline vertically"
- "The package cards should be equal height with the CTA button pinned to the bottom"
- "Add a mobile hamburger menu for the navigation"

---

## Phase 2: Export & Handoff to Claude Code

### What to Export from Figma Make
- The full code export (React/Tailwind source files)
- Note the component names — they map 1:1 to WordPress template parts
- Note the Tailwind theme config — colors, fonts, spacing become CSS variables

### What to Extract Manually
- Exact hex/RGB color values
- Font families, weights, and sizes
- Spacing patterns (padding, margins, gaps)
- Image assets (export from Figma at appropriate sizes, optimize before use)

### Optional: Figma MCP for Design Tokens
If the Figma MCP server is configured, Claude Code can read the Figma file directly to pull exact design tokens (colors, typography, spacing) without manual extraction.

---

## Phase 3: Claude Code — Build the WordPress Theme

### Target Stack
- **WordPress** (latest stable)
- **Bootstrap 5.3.x** (grid system, responsive utilities, components)
- **ACF Pro** (Advanced Custom Fields — content management for non-developers)
- **Gravity Forms** (contact forms, lead capture)
- **Yoast SEO** (meta tags, schema, sitemaps)
- Custom CSS on top of Bootstrap for brand-specific styling

### Theme Structure

```
theme-name/
├── style.css                    # Theme declaration + Bootstrap overrides
├── functions.php                # Enqueue scripts, register ACF, menus, etc.
├── header.php                   # Site header + navigation
├── footer.php                   # Site footer
├── front-page.php               # Landing page template
├── page.php                     # Default page template
├── template-parts/
│   ├── hero.php                 # Maps to HeroSection component
│   ├── intro.php                # Maps to IntroSection component
│   ├── value-props.php          # Maps to ValueProps component
│   ├── [section].php            # One template part per Figma Make component
│   └── cta-form.php             # Contact form (Gravity Forms shortcode)
├── acf-json/                    # ACF field group JSON exports (version controlled)
├── assets/
│   ├── css/
│   │   └── custom.css           # Brand styles on top of Bootstrap
│   ├── js/
│   │   └── custom.js            # Custom JavaScript
│   ├── images/                  # Optimized images (WebP preferred)
│   └── fonts/                   # Self-hosted fonts (if needed)
└── inc/
    ├── acf-fields.php           # ACF field group registration
    ├── enqueue.php              # Script and style enqueuing
    └── theme-setup.php          # Theme supports, menus, image sizes
```

### Conversion Mapping

| Figma Make (React/Tailwind)       | WordPress (PHP/Bootstrap)                    |
|-----------------------------------|----------------------------------------------|
| Tailwind utility classes          | Bootstrap grid + custom CSS                  |
| React component per section       | PHP template part per section                |
| Tailwind theme config colors      | CSS custom properties in custom.css          |
| Hard-coded text in JSX            | ACF fields (editable from WP admin)          |
| `<form>` with inputs             | Gravity Forms shortcode                      |
| React state/interactivity         | Bootstrap JS components or vanilla JS        |
| `<img src={asset}>` imports      | `<?php echo get_field('image')['url']; ?>`   |
| Responsive Tailwind classes       | Bootstrap responsive grid classes            |

### ACF Field Strategy

Every piece of content a non-developer might need to edit should be an ACF field:

- **Text fields:** Headlines, subheadlines, body paragraphs, button text
- **Image fields:** Hero images, icons, logos
- **Repeater fields:** Lists of features, pricing cards, team members
- **Group fields:** Sections with multiple related fields (e.g., a card with title + description + icon)
- **WYSIWYG fields:** Longer content blocks where formatting matters
- **Link fields:** CTAs, navigation items with customizable URLs

### SEO & Yoast Considerations

- Semantic HTML structure (one `<h1>` per page, logical heading hierarchy)
- Proper `<title>` and meta description (handled by Yoast)
- Open Graph and Twitter card meta tags (Yoast)
- Schema markup where appropriate
- Descriptive alt text on all images
- Clean URL structure
- Fast page load (optimized images, minimal JS)

---

## Phase 4: Testing & Delivery

### WordPress Environment
- Local development environment (Local by Flywheel, MAMP, Docker, etc.)
- Install required plugins: ACF Pro, Gravity Forms, Yoast SEO
- Activate theme and verify all sections render correctly

### QA Checklist
- [ ] All sections match Figma design visually
- [ ] Responsive: mobile, tablet, desktop breakpoints
- [ ] All ACF fields are editable from WP admin
- [ ] Gravity Forms contact form submits and sends notifications
- [ ] Yoast SEO fields are accessible and functional
- [ ] Images optimized (WebP, appropriate sizes)
- [ ] Page load time acceptable
- [ ] Cross-browser testing (Chrome, Firefox, Safari, Edge)
- [ ] Accessibility basics (keyboard nav, screen reader, color contrast)
- [ ] No console errors

---

## Lessons Learned

*This section gets updated as we work through builds.*

### Build 1 — Acari Method Landing Page (Figma Make)
- **Issue:** First Figma Make prompt loaded both Bootstrap AND Tailwind, causing conflicts and bloat
  - **Fix:** Explicitly tell Figma Make to use only Tailwind. Add this to Guidelines.md.
- **Issue:** All styles were inline `style` props (1,000+ lines), not utility classes
  - **Fix:** Explicitly prohibit inline styles in the prompt and Guidelines.md.
- **Issue:** Entire page was one monolithic component (App.tsx)
  - **Fix:** Prompt must specify breaking into named section components with file-per-component.
- **Issue:** Hard-coded hex colors throughout instead of using theme variables
  - **Fix:** Require Tailwind theme config / CSS variables for brand colors.

### Build 2 — Acari Method Landing Page (WordPress Conversion)

**What went well:**
- Clean 1:1 mapping: Each React component (`HeroSection.tsx`, etc.) mapped directly to a PHP template part (`template-parts/hero.php`, etc.). The component-per-section approach from Build 1 fixes paid off.
- Tailwind → Bootstrap translation was straightforward. Flexbox/grid patterns translated cleanly: `flex gap-[24px]` → Bootstrap `row g-4`, `flex-1` → `col-lg-4`, etc.
- CSS custom properties from `theme.css` carried over directly to `custom.css` — no color hunting needed.
- The Figma Make export had all exact content (no lorem ipsum), so ACF default values could be set directly from the components.

**ACF Free vs Pro workaround:**
- ACF Free lacks repeater fields. For lists (features, packages, included items), used individual numbered fields (`feature_1_title`, `feature_2_title`, etc.) or textarea fields with one-item-per-line + PHP `explode()`.
- **Migration path:** When ACF Pro is available, migrate Features (x4), Packages (x3), Included Items, and Add-On Items to repeater/flexible content fields. This will allow dynamic add/remove from the admin.
- The workaround is functional but creates many fields in the admin UI. Grouping with field group titles helps usability.

**Docker setup notes:**
- `docker-compose.yml` at project root with WordPress + MySQL containers.
- Theme mounted as volume: `./acari-theme → /var/www/html/wp-content/themes/acari-theme` for live editing.
- Persistent DB volume so WordPress setup survives `docker-compose down`.
- Access at `http://localhost:8080`. Run WP install wizard on first visit.
- Required plugins to install after setup: ACF (free from wp.org), Gravity Forms (licensed), Yoast SEO (free from wp.org).

**SVG icons:**
- Figma Make exported SVG icon paths as hashed variable references (`svgPaths.p6b4d280`). These are not extractable as-is.
- Replaced with simplified inline SVGs that match the visual intent (check marks, shields, clocks, etc.). For production, extract and optimize actual SVGs from the Figma source file directly.
- **Future improvement:** Add a step to the pipeline for exporting SVG icons from Figma directly, rather than relying on Figma Make's encoded SVG paths.

**Gravity Forms integration:**
- Contact section uses an ACF number field (`contact_gravity_form_id`) to reference the GF form ID.
- Falls back to a styled HTML form if Gravity Forms is not installed or no form ID is set.
- GF form styling is overridden in `custom.css` to match the design's label/input styles.

**Known gaps discovered:**
- Corsario VF font referenced in the plan but not available via Google Fonts. Currently using Inter for everything. Will need self-hosting or a CDN link if Corsario is required for display headings.
- Header in the Figma design is logo-only (no nav links visible). `wp_nav_menu()` is registered but will need menu items created in WP admin.
- Hero decorative background shapes (teal triangle/rectangle) are approximated with CSS. May need refinement against the original Figma file for pixel accuracy.

---

## Prompt Templates

Saved templates for reuse. Adjust as needed per project — these are the starting versions.

### Template 1: Figma Make — First Build Prompt

Use this when starting a new Figma Make file (before Guidelines.md exists). Attach the design, then paste this:

```
Build this landing page from the attached design. Follow these rules:

**Code Standards:**
- Use only Tailwind CSS for styling. Do not import or use Bootstrap, Material UI, or other CSS frameworks.
- No inline style props. All styling must use Tailwind utility classes.
- Define brand colors, fonts, and spacing in the Tailwind theme config or as CSS variables. Never hard-code hex values in components.

**Component Structure:**
- Every visually distinct page section must be its own component in a separate file.
- Keep components under 150 lines. Break larger ones into sub-components.
- Name components descriptively based on their content purpose (e.g., HeroSection, PricingCards, ContactForm).

**HTML & Accessibility:**
- Use semantic HTML elements: header, nav, main, section, footer, form, article.
- Images must have descriptive alt text.
- Form inputs must have associated labels.

**Build Instructions:**
- Break the page into section components based on the distinct visual sections in the design. Each section should be its own component file with a descriptive name.
- Match the design's colors, typography, layout, and spacing as closely as possible.
- Use responsive Tailwind classes so it works on mobile through desktop.
- Do not use placeholder or lorem ipsum content. Match all text from the design exactly.
- Do not install unnecessary dependencies.
```

### Template 2: Figma Make — Guidelines.md Content

After the first build, paste this into `guidelines/Guidelines.md` in the Figma Make code editor:

```markdown
## Code Standards
- Use only Tailwind CSS for styling. Do not import or use Bootstrap, Material UI, or other CSS frameworks.
- No inline style props. All styling must use Tailwind utility classes.
- Define brand colors, fonts, and spacing in the Tailwind theme config or as CSS variables. Never hard-code hex values in components.

## Component Structure
- Every visually distinct page section must be its own component in a separate file.
- Keep components under 150 lines. Break larger ones into sub-components.
- Name components descriptively based on their content purpose (e.g., HeroSection, PricingCards, ContactForm).

## HTML & Accessibility
- Use semantic HTML elements: header, nav, main, section, footer, form, article.
- Images must have descriptive alt text.
- Form inputs must have associated labels.

## What to Avoid
- Do not install unnecessary dependencies. Only add packages that are explicitly needed.
- Do not generate placeholder or lorem ipsum content. If content is visible in the design, match it exactly.
- Do not combine multiple CSS frameworks.
```

### Template 3: Figma Make — Follow-Up / Iteration Prompts

Once Guidelines.md is set, follow-up prompts only need to describe the change. Examples:

```
- "Make the hero section taller and center the headline vertically."
- "The package cards should be equal height with the CTA button pinned to the bottom."
- "Add a mobile hamburger menu for the navigation."
- "The footer links aren't matching the design — update to match exactly."
```

### Template 4: Claude Code — WordPress Conversion Handoff

When handing the Figma Make export to Claude Code for WordPress conversion:

```
Convert this Figma Make export into a WordPress theme. Here's the context:

- Stack: WordPress, Bootstrap 5.3.x, ACF Pro, Gravity Forms, Yoast SEO
- The Figma Make export is in [folder path] — use it as the visual/structural reference
- Each React component maps to a WordPress template part
- Convert Tailwind classes to Bootstrap grid + custom CSS
- All editable text, images, and repeating content should be ACF fields
- Contact forms should use Gravity Forms shortcodes
- Use semantic HTML with proper heading hierarchy for Yoast
- [Any project-specific notes]
```

---

## Known Gaps & Future Improvements

*Things we've identified but aren't solving right now. Revisit these as the process matures.*

| Gap | Notes | Priority |
|-----|-------|----------|
| Image optimization pipeline | Figma Make exports large PNGs. Need a step to convert to WebP and generate responsive sizes. Manual for now. | Medium |
| Figma MCP integration | MCP is configured but haven't tested pulling design tokens directly. Could eliminate manual color/font extraction. | Medium |
| Multi-page sites | Current workflow is landing-page focused. Need to figure out inner page templates, blog templates, etc. | Low (solve when needed) |
| ACF field group portability | ACF JSON exports work but haven't tested importing across environments. | Low |
| Font handling | Figma Make can't do custom fonts. If a design uses non-Google fonts, need a manual step to self-host. | Low |
| Animation/interaction | Figma Make can do React animations. No clear path to convert those to WordPress. Probably CSS animations or lightweight JS. | Low |
| Reusable component library | Over time, common sections (headers, footers, CTAs, pricing cards) could become a shared library to speed up future builds. | Future |
| Version control workflow | No git strategy defined yet for theme development. | Future |
| Staging/deployment | No process defined for moving from local dev to staging to production. | Future |
| ACF Free → Pro migration | Features, Packages, Included, Add-Ons use numbered fields / textarea-per-line workaround. Migrate to repeaters when Pro is available. | Medium |
| SVG icon extraction | Figma Make encodes SVG paths as hashed JS variables. Need a pipeline step to export clean SVGs from Figma directly. | Medium |
| Corsario VF font | Referenced in design but not available via Google Fonts. Need self-hosting or CDN solution if required for display headings. | Low |
| Docker WP setup | Working but no automated plugin installation. Consider WP-CLI in the Docker setup for automated ACF/Yoast install. | Low |

---

## Quick Reference: Figma Make Limitations

| Feature | Supported? |
|---------|-----------|
| React + TypeScript | Yes (only framework) |
| Tailwind CSS | Yes (preferred) |
| Bootstrap | No (can load via CDN but not native) |
| WordPress / PHP | No |
| Static HTML/CSS | No |
| Vue / Angular / Svelte | No |
| Server-side rendering | No |
| Custom fonts | No (use Google Fonts or CDN fonts) |
| Private API calls | No |
| npm packages | Yes (via esm.sh CDN) |
| Design system packages | Yes (React component libraries) |
| Publishing to web | Yes (AWS/Cloudflare hosted) |
| Code export | Yes (Full and Dev seats) |
