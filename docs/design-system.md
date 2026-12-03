# DevStudio — Design System

> Status: **in progress** (Design System built · Header, Footer and Home pending) · Last updated: 2026-12-01
> Source of truth: [Figma — DevStudio Website Design](https://www.figma.com/design/Jfo3isB5HXCuRh6jcOKzDg)

This document mirrors the Figma design system so the WordPress theme can implement it 1:1 in SCSS. Figma variables carry a WEB code syntax (`var(--…)`) that matches the CSS custom properties the theme will define.

---

## 1. Visual direction

| Aspect | Decision |
|---|---|
| Mood | Premium, technological, international agency |
| Theme | Dark (single mode) |
| Accent | Brand gradient **violet → cyan** (`#7C5CFF → #3EE0F5`) |
| Headings | **Sora** (SemiBold / Bold) — geometric, technical |
| Body & UI | **Inter** (Regular / Medium / Semi Bold) — highly legible |
| Imagery | Vector only: abstract UI mockups, grids and soft glows. No photos, no AI-generated images |
| Demo content | Every fictional project and testimonial carries a visible **Demo** badge |

---

## 2. Color tokens

### Primitives (hidden from pickers — use semantic tokens)

| Token | Hex | | Token | Hex |
|---|---|---|---|---|
| `ink/950` | `#07080F` | | `slate/400` | `#8B91B0` |
| `ink/900` | `#0B0D17` | | `slate/300` | `#A9AECB` |
| `ink/850` | `#10121F` | | `slate/100` | `#E6E8F5` |
| `ink/800` | `#151827` | | `mist/50` | `#F5F7FF` |
| `ink/700` | `#1E2235` | | `white` | `#FFFFFF` |
| `ink/600` | `#2A2F47` | | `violet/400` | `#9B7BFF` |
| `ink/500` | `#3B4160` | | `violet/500` | `#7C5CFF` |
| `cyan/400` | `#3EE0F5` | | `violet/600` | `#6544F0` |
| `cyan/500` | `#22D3EE` | | `green/400` | `#34D399` |
| `amber/400` | `#FBBF24` | | `red/400` | `#F87171` |

### Semantic (use these in components)

| Figma variable | CSS custom property | Value |
|---|---|---|
| `color/bg/deep` | `--color-bg-deep` | ink/950 |
| `color/bg/base` | `--color-bg-base` | ink/900 — page background |
| `color/bg/subtle` | `--color-bg-subtle` | ink/850 — inputs |
| `color/bg/surface` | `--color-bg-surface` | ink/800 — cards |
| `color/bg/elevated` | `--color-bg-elevated` | ink/700 — hover surfaces |
| `color/border/default` | `--color-border-default` | ink/600 |
| `color/border/strong` | `--color-border-strong` | ink/500 |
| `color/text/primary` | `--color-text-primary` | mist/50 |
| `color/text/secondary` | `--color-text-secondary` | slate/300 |
| `color/text/muted` | `--color-text-muted` | slate/400 |
| `color/text/on-accent` | `--color-text-on-accent` | white |
| `color/accent/primary` | `--color-accent-primary` | violet/500 |
| `color/accent/primary-hover` | `--color-accent-primary-hover` | violet/400 |
| `color/accent/primary-pressed` | `--color-accent-primary-pressed` | violet/600 |
| `color/accent/secondary` | `--color-accent-secondary` | cyan/400 |
| `color/status/success` | `--color-status-success` | green/400 |
| `color/status/warning` | `--color-status-warning` | amber/400 — also the Demo badge |
| `color/status/error` | `--color-status-error` | red/400 |

### Gradients (paint styles)

| Style | Value | Use |
|---|---|---|
| `Gradient/Brand` | `linear-gradient(90deg, #7C5CFF, #3EE0F5)` | Primary buttons, highlighted words, numbers |
| `Gradient/Brand Soft` | violet 18% → cyan 8% | Icon tiles, tinted panels, CTA background |
| `Gradient/Border` | white 16% → 2% (top-lit) | Subtle card borders |

---

## 3. Typography

| Style | Font | Size / line height | Tracking | Use |
|---|---|---|---|---|
| Display/XL | Sora SemiBold | 72 / 80 | −3% | Hero — desktop |
| Display/L | Sora SemiBold | 56 / 64 | −2.5% | Hero — tablet |
| Display/M | Sora SemiBold | 40 / 48 | −2% | Hero — mobile |
| Heading/H1 | Sora SemiBold | 48 / 56 | −2% | Section title — desktop |
| Heading/H2 | Sora SemiBold | 36 / 44 | −1.5% | Section title — tablet |
| Heading/H3 | Sora SemiBold | 28 / 36 | −1% | Section title — mobile |
| Heading/H4 | Sora SemiBold | 22 / 30 | −0.5% | Card title |
| Heading/H5 | Sora SemiBold | 18 / 26 | 0 | Small card title |
| Stat/XL | Sora Bold | 48 / 56 | −2% | Metrics, process numbers (gradient fill) |
| Body/L | Inter Regular | 18 / 30 | 0 | Lead paragraph |
| Body/M | Inter Regular | 16 / 26 | 0 | Default text |
| Body/S | Inter Regular | 14 / 22 | 0 | Captions, meta |
| Label/L | Inter Semi Bold | 16 / 24 | 0 | Large buttons |
| Label/M | Inter Medium | 14 / 20 | 0 | Buttons, nav, form labels |
| Label/S | Inter Semi Bold | 12 / 16 | +8%, UPPERCASE | Eyebrows, badges |

Fonts will be **self-hosted** (WOFF2) in `assets/fonts/` — both are open-source (SIL OFL).

---

## 4. Spacing, radius, effects

| Spacing | px | | Radius | px |
|---|---|---|---|---|
| `--space-2xs` | 4 | | `--radius-sm` | 8 |
| `--space-xs` | 8 | | `--radius-md` | 12 — inputs, icon tiles |
| `--space-sm` | 12 | | `--radius-lg` | 20 — cards |
| `--space-md` | 16 | | `--radius-xl` | 28 — project cards |
| `--space-lg` | 24 | | `--radius-full` | 999 — buttons, badges |
| `--space-xl` | 32 | | | |
| `--space-2xl` | 48 | | | |
| `--space-3xl` | 64 | | | |
| `--space-4xl` | 96 | | | |
| `--space-5xl` | 128 | | | |

| Effect | Value |
|---|---|
| Shadow/Card | `0 8px 24px rgba(0,0,0,.35)` |
| Shadow/Elevated | `0 24px 64px -8px rgba(0,0,0,.5)` |
| Glow/Violet | `0 8px 32px rgba(124,92,255,.45)` — primary button hover |
| Blur/Glass | `backdrop-filter: blur(24px)` — sticky header |

**Layout grid (planned):** container 1280px, side padding 80 / 40 / 16 px (desktop / tablet / mobile), 12 / 8 / 4 columns, 24px gutter.

---

## 5. Components (built in Figma)

| Component | Variants / properties | Notes |
|---|---|---|
| Icon/* (16) | — | 24px, 2px stroke: Arrow Right, Arrow Up Right, Code, Layers, Pen, Sparkles, Compass, Send, Chart, Check, Mail, Map Pin, Menu, Close, Chevron Down, Star |
| Logo | — | Gradient mark with code glyph + Sora Bold wordmark |
| Button | Variant (Primary / Secondary / Ghost) × Size (Large / Medium) × State (Default / Hover) · props: Label, Show Icon, Icon | 12 variants |
| Badge | Tone (Accent / Neutral / Demo) · prop: Label | Demo tone marks fictional content |
| Input | State (Default / Focus / Filled / Error) · props: Label, Placeholder | Error shows message below the field |
| Textarea | State (Default / Focus) | 140px min height |
| Select | State (Default / Focus / Filled) | Service & budget selection |
| Checkbox | Checked (True / False) · prop: Label | Privacy policy acceptance |
| Nav Link | State (Default / Hover / Active) · prop: Label | Active = gradient underline |
| Thumbnail | Style (Website / Dashboard / Mobile) | Vector mockups, 16:10, scale to any size |
| Service Card | State (Default / Hover) · props: Title, Description, Icon | |
| Project Card | props: Title, Description | Thumbnail + Category + **Demo** badge |
| Testimonial Card | props: Quote, Name, Role, Initials | Always shows **Demo testimonial** badge |
| Blog Card | props: Title, Excerpt, Date | |
| Process Step | props: Number, Title, Description | Gradient number + top divider |
| Stat | props: Value, Label | Gradient number |

### Known Figma limitation

Translucent paints **bound to variables** lose their opacity inside instances. Translucent fills therefore use raw colors with opacity (badges, borders) or layer opacity (glows). In CSS this is a non-issue: use `color-mix()` or `rgb(… / alpha)` from the same tokens.

---

## 6. Interaction & motion plan (for implementation)

| Element | Behavior |
|---|---|
| Header | Sticky, glass blur after scrolling 24px; mobile menu opens full-screen, traps focus, closes on `Esc` |
| Buttons | 200ms ease-out; Primary gains violet glow and arrow shifts 4px right on hover |
| Cards | Lift 4px, border turns violet, shadow → Elevated (250ms) |
| Section reveal | Fade-up 24px with `IntersectionObserver`, staggered 80ms; disabled with `prefers-reduced-motion` |
| Inputs | Violet focus ring (4px, 25% opacity), error state on server-side validation |
| Portfolio | Category filter with fade/scale transition |

---

## 7. Remaining checklist

Figma file pages (Starter plan allows 3): **🎨 Design System** · **🏠 Home** · **📄 Pages (next)**.

### Design System
- [x] Variables: Primitives, Color, Spacing, Radius (53)
- [x] Text styles (15), effect styles (4), gradient styles (3)
- [x] Icons (16) and Logo
- [x] Button, Badge, Nav Link
- [x] Input, Textarea, Select, Checkbox
- [x] Thumbnail, Service / Project / Testimonial / Blog cards, Process Step, Stat
- [ ] Fix Service Card icon-tile and hover border opacity (instance opacity issue) — main component + instances
- [ ] Header component: Desktop (5 links + Contact button, link states via Nav Link) · Mobile Closed · Mobile Open (menu panel with links + Contact button)
- [ ] Footer component: Desktop / Mobile (logo, description, navigation, services, contact, social, copyright, Privacy + Terms)
- [ ] Foundations specimen on the Design System page: color swatches with variable names, type scale, spacing scale, radii, shadows, gradients, effects
- [ ] Tidy the Components section size and labels

### Home page — 1440 / 768 / 390
- [ ] Header
- [ ] Hero (headline with gradient word, lead, 2 CTAs, Dashboard mockup, stats)
- [ ] Agency introduction
- [ ] Services overview (4 Service Cards)
- [ ] Featured projects (3 Project Cards, Demo badges)
- [ ] Process (4 steps)
- [ ] Testimonials (3 cards, Demo badges)
- [ ] Call to action
- [ ] Footer
- [ ] Visual QA at each breakpoint (no clipped text, consistent spacing)

### Gate
- [ ] **Design review and approval by the project owner** — WordPress implementation starts only after this

### Next design phase (after approval)
- [ ] About, Services, Portfolio (+ single project), Blog (+ single post), Contact — on the "Pages" page

---

## 8. Planned layouts — NOT yet built in Figma

> This section is a specification prepared while the Figma MCP limit is blocked. It will be built with the existing components and then marked as done in §7 only after it has been created and visually verified.

### 8.1 Layout grid per breakpoint

| | Desktop 1440 | Tablet 768 | Mobile 390 |
|---|---|---|---|
| Side padding | 80 | 40 | 16 |
| Content width | 1280 | 688 | 358 |
| Section padding (top/bottom) | 128 (`5xl`) | 96 (`4xl`) | 64 (`3xl`) |
| Grid gap | 24–32 | 24 | 16 |
| Hero title | Display/XL 72 | Display/L 56 | Display/M 40 |
| Section title | Heading/H1 48 | Heading/H2 36 | Heading/H3 28 |
| Header | Desktop variant (80px) | Mobile variant (72px) | Mobile variant (72px) |

### 8.2 Header & Footer components

| Component | Variants | Content |
|---|---|---|
| Header | `Breakpoint=Desktop` | Logo · Home (Active), About, Services, Portfolio, Blog (Nav Link instances, states Default/Hover/Active) · Button Primary Medium "Contact" |
| | `Breakpoint=Mobile, Menu=Closed` | Logo · 44px menu button (Menu icon) |
| | `Breakpoint=Mobile, Menu=Open` | Logo · close button (Close icon) · full-width panel with the 5 links (Label/L, active link highlighted) · full-width "Contact" button · contact e-mail |
| Footer | `Breakpoint=Desktop` | Brand column (Logo, description, e-mail, location) · Navigation · Services · Connect (LinkedIn, GitHub, Dribbble — text links) · bottom bar: © 2026 DevStudio + "fictional content" disclaimer · Privacy Policy · Terms of Use |
| | `Breakpoint=Mobile` | Same content stacked; link columns in a 2-column wrap |

### 8.3 Home — section by section

| # | Section | Desktop 1440 | Tablet 768 | Mobile 390 |
|---|---|---|---|---|
| 1 | Header | Header/Desktop | Header/Mobile Closed | Header/Mobile Closed |
| 2 | **Hero** — Badge "Web · AI · Digital", title "Building Digital Experiences That Move Businesses Forward." (gradient on "Move Businesses Forward"), lead, Primary "Explore Our Work" + Secondary "Let's Talk", 3 Stats (labelled illustrative) | 2 columns: text 600 / visual 616 (Thumbnail Dashboard + floating "AI assistant" chip and metric card), soft glows behind | Stacked: text then visual (688 wide) | Stacked; buttons full width; stats wrap 2+1; visual 358 wide, fewer floating elements |
| 3 | **Introduction** — eyebrow "Who we are", title "A digital studio for the AI era", paragraph, 4 pillars (Web development · Digital solutions · Artificial intelligence · Technology & innovation) with icon tiles | 2 columns: title left, text + 2×2 pillars right | Stacked, pillars 2×2 | Stacked, pillars 1 column |
| 4 | **Services** — eyebrow, title, Secondary "All services" + 4 Service Cards: Web Development (Code), UI/UX Design (Pen), AI Solutions (Sparkles), Digital Transformation (Chart) | 4 columns (302) | 2×2 (332) | 1 column (358) |
| 5 | **Projects** — title + Ghost "View all projects" + 3 Project Cards (Website / Dashboard / Mobile thumbnails), all with **Demo** badge and fictional names | 3 columns (410) | 1 featured full width + 2 columns | 1 column |
| 6 | **Process** — Discovery · Strategy · Development · Launch (Process Step) | 4 columns (296) | 2×2 | 1 column |
| 7 | **Testimonials** — 3 Testimonial Cards, **Demo testimonial** badge, fictional names marked "(fictional)" | 3 columns (410) | 2 columns + 1 full width | 1 column |
| 8 | **CTA** — "Have a Project in Mind?", "Let's turn your ideas into meaningful digital experiences.", Primary Large "Start a Project"; panel with Brand Soft gradient, violet border, two soft glows | Panel 1280, padding 96, centered, H1 | Panel 688, padding 64, H2 | Panel 358, padding 40, H3, full-width button |
| 9 | Footer | Footer/Desktop | Footer/Mobile (688 content) | Footer/Mobile |

**Gradient budget:** brand gradient only on the primary buttons, one highlighted phrase in the hero, gradient numbers (stats/process) and the CTA panel tint — everything else stays neutral.

### 8.4 Figma call budget (Starter plan)

| Call | Work |
|---|---|
| 1 | Service Card fix + Header component set (3 variants) |
| 2 | Footer component set (2 variants) |
| 3 | Foundations specimen |
| 4 | Home Desktop 1440 |
| 5 | Home Tablet 768 |
| 6 | Home Mobile 390 |
| 7 | Screenshots of the 3 frames for QA |
| 8–9 | Reserved for targeted fixes |
