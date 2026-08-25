---
name: ATURA Workspace
colors:
  surface: '#101419'
  surface-dim: '#101419'
  surface-bright: '#36393f'
  surface-container-lowest: '#0b0e13'
  surface-container-low: '#191c21'
  surface-container: '#1d2025'
  surface-container-high: '#272a30'
  surface-container-highest: '#32353b'
  on-surface: '#e0e2e9'
  on-surface-variant: '#c1c7d3'
  inverse-surface: '#e0e2e9'
  inverse-on-surface: '#2d3036'
  outline: '#8b919d'
  outline-variant: '#414751'
  surface-tint: '#a3c9ff'
  primary: '#a3c9ff'
  on-primary: '#00315c'
  primary-container: '#0f6cbd'
  on-primary-container: '#e3ecff'
  inverse-primary: '#0060ab'
  secondary: '#a0c9ff'
  on-secondary: '#003259'
  secondary-container: '#0077cb'
  on-secondary-container: '#fdfcff'
  tertiary: '#ffb786'
  on-tertiary: '#502400'
  tertiary-container: '#a85300'
  on-tertiary-container: '#ffe7da'
  error: '#ffb4ab'
  on-error: '#690005'
  error-container: '#93000a'
  on-error-container: '#ffdad6'
  primary-fixed: '#d3e3ff'
  primary-fixed-dim: '#a3c9ff'
  on-primary-fixed: '#001c39'
  on-primary-fixed-variant: '#004883'
  secondary-fixed: '#d2e4ff'
  secondary-fixed-dim: '#a0c9ff'
  on-secondary-fixed: '#001c37'
  on-secondary-fixed-variant: '#00497f'
  tertiary-fixed: '#ffdcc6'
  tertiary-fixed-dim: '#ffb786'
  on-tertiary-fixed: '#311300'
  on-tertiary-fixed-variant: '#723600'
  background: '#101419'
  on-background: '#e0e2e9'
  surface-variant: '#32353b'
  app-bg: '#101211'
  surface-1: '#1b1b1b'
  surface-2: '#242424'
  surface-3: '#2d2d2d'
  border-subtle: '#363636'
  border-strong: '#4a4a4a'
  status-planning: '#999999'
  status-active: '#479ef5'
  status-paused: '#f5a623'
  status-completed: '#107c10'
  status-critical: '#d13438'
typography:
  page-title:
    fontFamily: Geist
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
    letterSpacing: -0.02em
  panel-title:
    fontFamily: Geist
    fontSize: 20px
    fontWeight: '600'
    lineHeight: 26px
  subtitle:
    fontFamily: Geist
    fontSize: 16px
    fontWeight: '600'
    lineHeight: 22px
  body-strong:
    fontFamily: Geist
    fontSize: 14px
    fontWeight: '600'
    lineHeight: 20px
  body:
    fontFamily: Geist
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  caption:
    fontFamily: Geist
    fontSize: 12px
    fontWeight: '400'
    lineHeight: 16px
  mono-label:
    fontFamily: Geist
    fontSize: 11px
    fontWeight: '500'
    lineHeight: 12px
    letterSpacing: 0.05em
spacing:
  base: 4px
  xs: 2px
  sm: 4px
  md: 8px
  lg: 16px
  xl: 24px
  app-bar: 48px
  sidebar: 240px
  rail: 56px
---

## Brand & Style

The design system for this product is rooted in the concept of **Technical Precision**. It is a high-utility environment designed for developers and project managers who require maximum information density without cognitive clutter. The aesthetic is a fusion of **Experimental Minimalism** and **Industrial Brutalism**, characterized by sharp edges, a strict mono-spaced typographic feel, and a layered, surface-driven hierarchy.

The UI evokes a "precision-engineered" feeling—reliable, fast, and devoid of unnecessary ornamentation. Every pixel serves a functional purpose. By utilizing a dark-mode-first approach with a strict 2px border system, the workspace feels like a physical piece of hardware, emphasizing structural integrity and data clarity.

**Design Principles:**
- **Density over Whitespace:** Prioritize information visibility and high data throughput.
- **Structural Borders:** Use lines, not shadows, to define the architecture of the interface.
- **Strict Logic:** Every interaction is predictable, utilizing brief and functional motion.
- **Technical Tone:** Leverage Geist's geometric clarity to provide a developer-centric experience.

## Colors

The palette is built on a "Layered Neutral" strategy, optimized for the primary dark mode experience. Depth is achieved through shifts in surface lightness rather than lighting effects.

- **Foundational Neutrals:** The `app-bg` acts as the base, with `surface-1` through `surface-3` creating a clear hierarchy for panels, sidebars, and recessed areas.
- **Brand Accents:** `#0f6cbd` (Primary) is reserved for core interactive elements and brand presence, while `#479ef5` (Secondary) is used for high-visibility accents and dark-mode readability.
- **Borders:** `border-subtle` is the workhorse for panel separation. `border-strong` is used for input fields and active states to ensure high-contrast boundaries.
- **Status Semantic:** Colors are never used alone; they must always be paired with icons or text labels to ensure accessibility and professional clarity.

## Typography

This design system utilizes **Geist** exclusively to achieve a modern, technical, and developer-friendly aesthetic. The geometric construction of Geist provides the legibility of a sans-serif with the rhythmic precision of a mono-spaced font.

**Usage Guidelines:**
- **Sentence Case:** Use sentence case for all headlines and labels to maintain a professional, approachable tone.
- **Information Density:** Typographic scales are kept tight (12px to 24px) to ensure maximum content visibility on data-heavy screens like Gantt charts and Kanban boards.
- **Alignment:** Strict left-alignment is enforced across all panels to support rapid vertical scanning.
- **Mono-Labels:** A specialized `mono-label` style (uppercase with tracking) is used for metadata like Task IDs (e.g., ATU-102) and timestamps.

## Layout & Spacing

The layout philosophy is based on a **Multi-Panel Fluid Grid**. The workspace adapts dynamically, shifting between a Navigation Rail, a collapsible Sidebar, the Main Content Area, and a contextual Detail Pane.

**Rhythm:**
- A strict **4px grid** governs all spacing.
- **Gutter Strategy:** 16px (lg) between major panels, 8px (md) between cards within a list or board.
- **Density:** The system defaults to a "Compact" density. Layouts should stretch to fill the viewport width, utilizing internal scrolling for panels rather than a global page scroll.

**Responsive Reflow:**
- **Desktop (1280px+):** All four panels (Rail, Sidebar, Content, Detail) can be visible simultaneously.
- **Tablet (768px - 1279px):** Detail pane becomes an overlay; Sidebar is collapsible.
- **Mobile (<768px):** Single-column view. Rail and Sidebar move to a bottom-drawer or hamburger menu.

## Elevation & Depth

In alignment with the technical, experimental style, this design system rejects soft shadows in favor of **Structural Layering** and **High-Frequency Borders**.

- **Level 0 (Base):** The `app-bg`. Non-interactive surface.
- **Level 1 (Panels):** Main interface sections (Kanban columns, List containers). Defined by `border-subtle` (2px).
- **Level 2 (Interactive):** Hovered cards and active inputs. These use a slightly brighter border (`border-strong`) to indicate focus.
- **Level 3 (Overlays):** Modals, dropdowns, and flyouts. These are the only elements allowed to use a shadow—specifically a "Hard Shadow": `0px 4px 0px 0px rgba(0,0,0,0.5)`, emphasizing the brutalist, physical stacking of the UI.
- **Separation:** Prefer a 2px `border-subtle` for all panel dividers. Use a 4px `brand` left-border accent for the currently active item in a list or navigation rail.

## Shapes

The shape language incorporates **Rounded Corners (md)**. While the design retains a precision-engineered aesthetic, structural and interactive elements utilize slightly rounded corners (`rounded-md` / 0.375rem) to soften the interface and make it more approachable, diverging from strict brutalism.

- **Elements:** Buttons, Input fields, Cards, and Panels all utilize `rounded-md` corners.
- **Visual Markers:** Status badges and Priority indicators are rounded rectangles.
- **Avatars:** User avatars utilize `rounded-md` corners, breaking slightly from rigid square layouts to feel more human.
- **Borders:** All borders must be exactly 2px. This thickness ensures that the aesthetic feels intentional and high-quality, framing the rounded corners effectively.

## Components

**Buttons:**
- **Primary:** Background `brand`, text `white`, 2px border `brand`. No radius.
- **Secondary:** Background `transparent`, 2px border `border-strong`, text `text-primary`.
- **States:** Hover state shifts background color by 10% brightness; active state adds a 1px internal offset border.

**Input Fields:**
- **Default:** Background `surface-2`, 2px border `border-strong`.
- **Focus:** Border color changes to `brand`. 
- **Typography:** Uses `body` scale. Labels use `mono-label` and sit above the field.

**Status & Priority Badges:**
- **Style:** Small, sharp-edged rectangles. 
- **Execution:** Uses `surface-3` background with a 2px solid left-border of the semantic status color. This ensures high readability and professional restraint.

**Cards:**
- **Construction:** Background `surface-1`, 2px border `border-subtle`.
- **Interaction:** On hover, border changes to `border-strong`. Card headers use `body-strong`.

**User Avatars:**
- **Style:** Square (0px radius). 
- **Sizes:** 24px (small), 32px (medium), 48px (large).
- **Content:** Initial-based avatars use `surface-3` background and `text-secondary`.

**Lists & Navigation:**
- **Active State:** The active item receives a `brand-subtle` background and a 4px wide vertical `brand` stripe on the extreme left edge.
- **Density:** Standard row height is 36px for compact list items.