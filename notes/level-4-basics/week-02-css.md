# Week 2 – CSS (Cascading Style Sheets)

> **Level 4 · Semester 1 · Full Stack Development**

## Contents
- [CSS syntax and selectors](#css-syntax-and-selectors)
- [Pseudo-classes and pseudo-elements](#pseudo-classes-and-pseudo-elements)
- [Specificity and !important](#specificity-and-important)
- [Box model](#box-model)
- [Width, height and units](#width-height-and-units)
- [Margin](#margin)
- [Position, offsets and z-index](#position-offsets-and-z-index)
- [Background](#background)
- [Border, buttons, padding](#border-buttons-padding)
- [Fonts and typography](#fonts-and-typography)
- [Display property](#display-property)
- [Cursor, colours, opacity, focus, align](#cursor-colours-opacity-focus-align)
- [Media queries](#media-queries)
- [Flexbox](#flexbox)
- [Grid](#grid)
- [Transform](#css-transform)
- [Transition](#css-transition)
- [Animation](#css-animation)
- [Shadows](#css-shadow-effects)
- [Extra notes](#extra-notes)

---

## CSS syntax and selectors
CSS syntax has three key elements: **selectors**, **properties** and **values**.
```css
/* Comments look like this */
selector {
  property: value;
}
```

Selectors pinpoint the HTML elements to style.

| # | Selector | Syntax |
|---|----------|--------|
| 1 | **Universal** – selects all elements | `* { }` |
| 2 | **Element type** | `element { }` |
| 3 | **ID** | `#id { }` |
| 4 | **Class** | `.class { }` |
| 5 | **Attribute** (case-sensitive) | `element[attribute="value"] { }` |

In general, **class selectors are recommended** for styling because they promote reusability and maintainability.

**Grouping selectors** applies the same rules to several selectors, reducing repetition:

![Grouping selectors example](../assets/level-4-semester-1/week-02/img-001-000.png)

## Pseudo-classes and pseudo-elements

### Pseudo-class
A keyword added to a selector that specifies a **special state** of the element (when hovered, clicked, first child, etc.).
Syntax: `element:pseudo-class`

| Pseudo-class | Applies when |
|--------------|--------------|
| `:hover` | The mouse is over the element |
| `:active` | The element is being activated (e.g. mouse button pressed) |
| `:focus` | The element is clicked or tabbed into |
| `:visited` | A link that has already been visited |
| `:nth-child(n)` | Matches elements based on their position among siblings |
| `:first-child` | The first child of its parent |

### Pseudo-element
Styles a **specified part** of an element (first letter, first line, inserted content …).

| Pseudo-element | Effect |
|----------------|--------|
| `::before` | Inserts content before the element's content |
| `::after` | Inserts content after the element's content |
| `::first-letter` | Styles the first letter |
| `::first-line` | Styles the first line |
| `::selection` | Styles the part selected by the user |

Pseudo-classes apply styles based on the **state** of an element; pseudo-elements style **specific parts** of an element.

![Pseudo-class and pseudo-element examples](../assets/level-4-semester-1/week-02/img-002-001.png)

![Pseudo-element example](../assets/level-4-semester-1/week-02/img-003-002.png)

## Specificity and !important
**Specificity:** inline style > ID selector > class selector > element selector. If specificity is equal, the rule that comes **later** wins.

`!important` takes precedence over everything (class, id …):
```css
p {
  color: purple !important;
}
```
> Beginners should **avoid** it – it overrides everything and makes CSS hard to maintain. There are only a few cases where it is appropriate.

A *specificity calculator* (search for one online) can be used to calculate specificity.

---

## Box model
Every element is a box made of four parts:

| Part | Description |
|------|-------------|
| **Content** | The actual content (text, images …), controlled by width, height etc. |
| **Padding** | Space between the content and the border. Inside the element and affects its size. Properties: `padding-top`, `padding-right`, `padding-bottom`, `padding-left`, `padding` (shorthand). |
| **Border** | Surrounds padding and content; sits between padding and margin. |
| **Margin** | Space **outside** the border; separates the element from others. Transparent; doesn't directly affect the element's size. |

### box-sizing
Controls how width and height are calculated.
- `box-sizing: content-box;` (default) – width/height include **only the content**. Padding, border and margin are added outside.
- `box-sizing: border-box;` – width/height include **content + padding + border** (not margin).

## Width, height and units
By default, `width` and `height` set the size of the **content area** (excluding padding and border). The total actual width = content width + padding + border on both sides. Change this behaviour with `box-sizing`.

### Units
**Absolute units:** `px`, `pt`, `cm`, `mm`, `in`
- 1 in = 2.54 cm = 96 px; so 1 px = 1/96 in
- 16 px is the default (medium) font size in any browser
- 1 pt = 1/72 in ≈ 1.33 px
- 1 pc (pica) = 12 pt ≈ 16 px

**Relative units:**
- `%` – relative to the **parent element's** size
- `em` – relative to the font size of the (parent) element
- `rem` – relative to the font size of the **root** element (`<html>`)
- `vw` / `vh` – 1% of viewport width / height
- `vmin` / `vmax` – 1% of the smaller / larger of vw and vh

![CSS units overview](../assets/level-4-semester-1/week-02/img-008-003.png)

### What is the viewport?
The **viewport** is the visible portion of the browser window where the page is displayed. It changes with the device: desktop/monitor = large, laptop/tablet = medium, phone = small. So the same page can look different on different devices.

Example: a page is 2000px tall but the window only shows 800px at a time → the visible 800px is the viewport. Scrolling moves the viewport down.

```html
<meta name="viewport" content="width=device-width, initial-scale=1.0">
```
This tells the browser to (1) set the viewport width equal to the device width and (2) start at 100% zoom. Without it, mobile browsers may show a scaled-down desktop version.

Full-screen section example:
```css
.hero {
  height: 100vh;  /* full height of the screen on any device */
}
```

### Three viewport concepts beginners misunderstand
**1. Viewport vs screen size.** Screen = the physical display (monitor, phone). Viewport = the visible area *inside the browser window*. On a 1920×1080 monitor with a 1200×800 browser window, the viewport is 1200×800.

**2. The 100vh problem on mobile.** On mobile browsers the address bar and navigation bar appear/disappear while scrolling, so `100vh` can be larger than the visible screen and content may go below it. Modern CSS has safer units:
- `svh` – small viewport height
- `lvh` – large viewport height
- `dvh` – dynamic viewport height (adapts when the browser UI changes)
```css
.hero { height: 100dvh; }
```

**3. Viewport units in responsive design.**
```css
h1 { font-size: 5vw; }  /* 5% of screen width – text scales automatically */

.container { width: 80vw; margin: auto; }  /* 80% of screen width */
.hero { height: 100vh; }                   /* full screen height */
```

### rem vs em
**rem** is always relative to the root `<html>` font size.
```css
html { font-size: 16px; }
p { font-size: 2rem; }   /* 2 × 16 = 32px */
```
Even deeply nested elements use the `<html>` size. (html 16px → div 20px → p 2rem = 32px; the div does not affect rem.)

**em** is relative to the **parent's** font size, and **compounds** when nested:
```css
div { font-size: 20px; }
p   { font-size: 2em; }  /* 2 × 20 = 40px */
/* span inside p, also 2em → 2 × 40 = 80px */
```
That's why developers prefer `rem` over `em`. Rule of thumb: **rem = global sizing**, **em = local component scaling**.

### The four core responsive units: px, %, rem, vw/vh
| Unit | Behaviour | Typical use |
|------|-----------|-------------|
| **px** | Fixed, absolute; doesn't scale with screen; predictable and precise | Borders, small UI elements, icons, precise spacing (`border: 2px solid black; padding: 10px;`) |
| **%** | Relative to the parent's size (parent 1000px, child 50% → 500px) | Layout containers, flexible grids, images inside containers (`img { width: 100%; }`) |
| **rem** | Relative to root font size (default 16px: 1rem = 16px, 2rem = 32px, 0.5rem = 8px) | Fonts and spacing – better accessibility, scales with user browser settings, consistent (`section { padding: 2rem; }`) |
| **vw / vh** | Relative to the viewport (1vw = 1% width, 1vh = 1% height) | Full-screen sections, responsive text |

**Typical modern approach**
- Fonts = `rem` (1rem)
- Layout width = `%`
- Spacing = `rem`
- Full-screen sections = `vh`
- Small precise elements = `px`

```css
.container { width: 80%; padding: 2rem; }
.hero { height: 100vh; }
h1 { font-size: 2rem; }
```
> **Advice:** avoid building layouts entirely with `px`. For responsive sites combine `%`, `vw/vh`, `rem` and media queries.

### Min / max width and height
- `min-width` – the element never shrinks below this value (even on a small screen)
- `max-width` – the element never exceeds this value (even on a huge monitor)
- `min-height` – the **minimum** height
- `max-height` – the **maximum** height

## Margin
Short-hand: the order is **top, right, bottom, left** (clockwise), or use the individual properties `margin-top`, `margin-right`, `margin-bottom`, `margin-left`.

![Margin shorthand](../assets/level-4-semester-1/week-02/img-009-004.png)
![Margin shorthand values](../assets/level-4-semester-1/week-02/img-009-005.png)
![Individual margin properties](../assets/level-4-semester-1/week-02/img-010-006.png)

**Margin collapse:** when the vertical margins of adjacent elements meet, they can collapse – the **larger** of the two is used. This prevents excessive space between elements.

**Margin units:** `px`, `%` (relative to the parent's width), `em`/`rem`, `vw`/`vh`.

## Position, offsets and z-index

### position
Controls how an element is placed and how it interacts with other elements.

**1. `static` (default)** – normal document flow. `top/right/bottom/left` have no effect.
```css
div { position: static; }
```

**2. `relative`** – positioned relative to its **own original position**. Often used as a reference for absolute children.
```css
.box { position: relative; top: 20px; left: 30px; }
/* moves 20px down and 30px right from its normal position */
```

**3. `absolute`** – positioned relative to the **nearest positioned ancestor** (an ancestor whose position is not static). If none exists, it is positioned relative to the initial containing block (usually `<html>`).
```html
<div class="parent">
  <div class="child"></div>
</div>
```
```css
.parent { position: relative; }
.child  { position: absolute; top: 0; right: 0; }
```
Very common for badges, icons, overlays, dropdown menus.

**4. `fixed`** – positioned relative to the **viewport**; stays in place while scrolling and is always visible.
```css
button { position: fixed; bottom: 20px; right: 20px; }
```
Use cases: chat button, back-to-top button, floating navigation.

**5. `sticky`** – behaves like `relative` until a scroll threshold is reached, then behaves like `fixed`.
```css
header { position: sticky; top: 0; }
```
Use cases: navigation bars, table headers, section headings.

### Offset properties
Work only on positioned elements: `top`, `bottom`, `left`, `right` – the distance from that side.

![Position and offsets](../assets/level-4-semester-1/week-02/img-012-007.png)

### z-index and stacking context
When elements overlap, `z-index` decides which appears on top: **higher z-index = on top**, lower = below.

> `z-index` only works on **positioned** elements (relative, absolute, fixed or sticky).

```css
.box1 { position: absolute; z-index: 1; }
.box2 { position: absolute; z-index: 2; }  /* box2 appears above box1 */
```

Overlapping example:
```html
<div class="box red"></div>
<div class="box blue"></div>
```
```css
.box  { position: absolute; width: 200px; height: 200px; }
.red  { background: red;  z-index: 1; }
.blue { background: blue; z-index: 2; }  /* blue appears on top */
```
If `z-index` is not used, the browser uses HTML order – the later element appears on top.

**Stacking context** – like a separate layer group. Elements inside it compete only with each other, not with elements outside.
```
parent (z-index: 1)
   Child A (z-index: 100)
   Child B (z-index: 200)
another element outside (z-index: 2)
```
Even though Child B = 200, it **cannot** appear above the outside element with z-index 2, because it is inside a different stacking context.

A **negative z-index** places elements behind others – used for background effects and decorative shapes.

> Simple rule: **position controls placement; z-index controls stacking.**

## Background
| Property | Description |
|----------|-------------|
| `background-color` | Colour as a name, hex code, RGB, RGBA, HSL or HSLA |
| `background-image` | One or more images via `url()`; also gradients: `linear-gradient()`, `radial-gradient()` |
| `background-repeat` | `repeat` (default), `repeat-x`, `repeat-y`, `no-repeat` |
| `background-attachment` | `scroll`, `fixed`, `local` – whether the image scrolls with the content or stays fixed |
| `background-position` | Initial position: keywords (top, bottom, left, right) or percentage/length values |
| `background-size` | `auto`, `cover` (stretch to cover the whole background), `contain` (scale to fit inside), or specific dimensions |

## Border, buttons, padding

### Border
![Border properties](../assets/level-4-semester-1/week-02/img-014-008.png)
![Border shorthand](../assets/level-4-semester-1/week-02/img-014-009.png)
![Border styles](../assets/level-4-semester-1/week-02/img-014-010.png)

**`border-radius`** creates rounded corners.
- Accepts one to four values: top-left, top-right, bottom-right, bottom-left.
- Units: `px`, `%` (relative to the element's width/height), `em`, `rem`.

![border-radius example](../assets/level-4-semester-1/week-02/img-015-011.png)
![border-radius result](../assets/level-4-semester-1/week-02/img-015-012.png)

### Buttons
Create a basic button with the `<button>` element, or an `<a>` styled as a button. Icons can be added with icon fonts (e.g. Font Awesome) or images. CSS **transitions** and **keyframes** can animate buttons to improve user experience.

![Button styling example](../assets/level-4-semester-1/week-02/img-015-013.png)

### Padding
![Padding properties](../assets/level-4-semester-1/week-02/img-016-014.png)

## Fonts and typography
Typography = how text looks on a page: style, size, spacing and arrangement.

| Property | Description |
|----------|-------------|
| `font-family` | The font |
| `font-size` | Size of the font |
| `font-weight` | Boldness |
| `font-style` | `normal`, `italic`, `oblique` |
| `font-variant` | Small-caps |
| `line-height` | Height between lines of text |
| `color` | Text colour |
| `letter-spacing` | Spreads characters apart – often used in headings |
| `text-align` | `left`, `center`, `right`, `justify` (fills the line) |
| `text-transform` | `uppercase`, `lowercase`, `capitalize` (first letter capital) |
| `text-decoration` | `none` (removes link underline), `underline`, `line-through` |

## Display property
Controls how elements behave in the layout flow. The three most common values:

### `display: block`
Takes the **full width** of its parent and starts on a **new line**. Defaults: `<div>`, `<p>`, `<section>`, `<h1>`–`<h6>`. (Parent 800px → block element is 800px wide.)
- Width: full width · Line: new line · Height: can be set · Margin/padding: work on all sides

### `display: inline`
Does **not** start on a new line and takes only the space its content needs. Defaults: `<span>`, `<a>`, `<strong>`, `<em>`.
- `width` ✗ does not work
- `height` ✗ does not work
- `margin-top/bottom` ✗ do not work
- `padding-left/right` ✓ works

### `display: inline-block`
Combines inline + block behaviour: stays on the same line **and** you can set width and height.

> **Note:** the original notes said margin and padding are not allowed on inline-block. In fact, margin and padding **do work** on inline-block elements.

![Display values compared](../assets/level-4-semester-1/week-02/img-017-015.png)

### How browsers place elements – Normal flow vs Flexbox vs Grid
**Normal flow (default):** block elements stack vertically; inline elements appear horizontally.
Limitations: hard to align side-by-side, hard to center, hard to control spacing. Hence **Flexbox** and **Grid**.

Using values like `block`, `inline`, `inline-block`, `none`, `flex` and `grid` you can build organised, attractive and responsive layouts.

## Cursor, colours, opacity, focus, align

### Cursor
![CSS cursor values](../assets/level-4-semester-1/week-02/img-018-016.png)

`cursor: move` shows a four-directional arrow, telling the user "you can drag/move this element". In practice it is paired with JavaScript drag events to make the element actually draggable – the CSS only gives the visual feedback.
```css
div { cursor: move; }
```

### Colours
The `color` property changes the colour of text, borders, backgrounds etc. There are 140 named colours; colours can also be written as hex codes, RGB (red, green, blue) or HSL (hue, saturation, lightness).

- **coolors.co** – site to pick colours and see their codes.
- As beginners we should play with hex codes, colour contrast, the VS Code colour picker and colour palettes.

### Opacity
Specifies the transparency of an element, from `0` (fully transparent) to `1` (fully opaque). In-between values give partial transparency.

### Focus
Syntax: `element:focus { }` (a pseudo-class).

**Basic focus techniques:** change the border colour (great for form inputs), change the background colour, add an outline.
**Advanced:** use `transition` for smooth changes; use focus styling within forms (important for accessibility – highlight the current field).

![Opacity example](../assets/level-4-semester-1/week-02/img-019-017.png)
![Focus example](../assets/level-4-semester-1/week-02/img-019-018.png)
![Focus transition example](../assets/level-4-semester-1/week-02/img-019-019.png)
![Focus within forms example](../assets/level-4-semester-1/week-02/img-019-020.png)

### Align
- Horizontal: `text-align` and `margin`
- Vertical: `vertical-align: middle | top | bottom`
- Center: use **Flexbox**

## Media queries
Key part of **responsive web design** – apply different CSS depending on device characteristics such as screen width, height and orientation, so one site looks good on big and small screens.

```css
@media media-type and (media-feature: value) {
  /* CSS rules */
}
```

**Media types:** `all`, `print` (printed material), `screen` (desktops, tablets, phones).

**Logical operators:** `and` (combine conditions), `not` (exclude a condition), `only` (apply only if the entire query matches).

**Media features:** `min-width`/`max-width`, `min-height`/`max-height`, `orientation` (portrait/landscape), `min-resolution`/`max-resolution` (DPI), `aspect-ratio`.

![Media query example](../assets/level-4-semester-1/week-02/img-020-021.png)

---

## Flexbox
A **one-dimensional** layout system – arranges items in a single direction (row **or** column). Mainly used for UI components, alignment and spacing.

**Structure:** a *flex container* (parent) and *flex items* (children). The container sets the rules; the items follow them.
```html
<div class="container">
  <div>1</div>
  <div>2</div>
  <div>3</div>
</div>
```
```css
.container { display: flex; }   /* items are placed in a row: 1 2 3 */
```

**Axes:** the **main axis** is the direction items flow; the **cross axis** is perpendicular to it.

### Container properties
| Property | Values / effect |
|----------|-----------------|
| `flex-direction` | Sets the main axis: `row` (default, horizontal), `row-reverse`, `column` (vertical), `column-reverse` |
| `justify-content` | Alignment on the **main axis** (horizontal in a row): `flex-start` (default), `flex-end`, `center`, `space-between` (equal gaps between items, none at the ends), `space-around`, `space-evenly` |
| `align-items` | Alignment on the **cross axis** (vertical in a row): `stretch` (default), `center`, `flex-start`, `flex-end` |
| `flex-wrap` | `nowrap` (default, one line), `wrap`, `wrap-reverse` |
| `flex-flow` | Shorthand for `flex-direction` + `flex-wrap`, e.g. `flex-flow: column wrap;` |
| `gap` | Space between items, e.g. `gap: 20px;` |

![Flexbox container property examples](../assets/level-4-semester-1/week-02/img-022-022.png)

### Item properties
- `order` – reorders items (default `0`). Positive integers move items to the right, negative to the left.
- `align-self` – overrides `align-items` for **one** item (same values). Use via the item's class selector.
- `flex-grow` – how items expand (e.g. `flex-grow: 1` → all items grow equally)
- `flex-shrink` – how items shrink
- `flex-basis` – initial size
- `flex` – shorthand: `flex: grow shrink basis` (e.g. `flex: 1 2 5px`)

![Flex item property examples](../assets/level-4-semester-1/week-02/img-023-023.png)

## Grid
A **two-dimensional** layout system – controls rows **and** columns. Perfect for whole-page layouts.
```css
.container { display: grid; }
```

| Property | Description |
|----------|-------------|
| `grid-template-columns` | Column structure, e.g. `1fr 1fr 1fr` or `1fr 3fr`. `fr` = fraction of available space. |
| `repeat()` | Shorthand, e.g. `repeat(3, 1fr)` = 3 columns of 1fr each |
| `grid-template-rows` | Row sizes, e.g. `200px 100px` |
| `gap` | Space between rows and columns |
| `grid-column` | Make an item span columns, e.g. `grid-column: span 2;` |
| `grid-row` | Make an item span rows, e.g. `grid-row: span 2;` |
| `grid-column-start` | Start an item at a specific column, e.g. `grid-column-start: 3;` |

### Grid screenshots from the slides
![Grid example](../assets/level-4-semester-1/week-02/img-024-024.png)

![Grid example](../assets/level-4-semester-1/week-02/img-024-025.png)

![Grid example](../assets/level-4-semester-1/week-02/img-024-026.png)

![Grid example](../assets/level-4-semester-1/week-02/img-025-027.png)

![Grid example](../assets/level-4-semester-1/week-02/img-025-028.png)

![Grid example](../assets/level-4-semester-1/week-02/img-025-029.png)

![Grid example](../assets/level-4-semester-1/week-02/img-025-030.png)

![Grid example](../assets/level-4-semester-1/week-02/img-025-031.png)

![Grid example](../assets/level-4-semester-1/week-02/img-026-032.png)

![Grid example](../assets/level-4-semester-1/week-02/img-026-033.png)

![Grid example](../assets/level-4-semester-1/week-02/img-026-034.png)

![Grid example](../assets/level-4-semester-1/week-02/img-026-035.png)

![Grid example](../assets/level-4-semester-1/week-02/img-027-036.png)

![Grid example](../assets/level-4-semester-1/week-02/img-027-037.png)

![Grid example](../assets/level-4-semester-1/week-02/img-027-038.png)

![Grid example](../assets/level-4-semester-1/week-02/img-028-039.png)

![Grid example](../assets/level-4-semester-1/week-02/img-028-040.png)

![Grid example](../assets/level-4-semester-1/week-02/img-028-041.png)

![Grid example](../assets/level-4-semester-1/week-02/img-029-042.png)

![Grid example](../assets/level-4-semester-1/week-02/img-029-043.png)

![Grid example](../assets/level-4-semester-1/week-02/img-029-044.png)

![Grid example](../assets/level-4-semester-1/week-02/img-029-045.png)

![Grid example](../assets/level-4-semester-1/week-02/img-030-046.png)

![Grid example](../assets/level-4-semester-1/week-02/img-030-047.png)

![Grid example](../assets/level-4-semester-1/week-02/img-030-048.png)

![Grid example](../assets/level-4-semester-1/week-02/img-030-049.png)

![Grid example](../assets/level-4-semester-1/week-02/img-031-050.png)


### Flexbox vs Grid in real websites
Developers usually use both:
- **Grid** – page layout (build the page structure)
- **Flexbox** – inside components (align and arrange items): navbar, cards, buttons

**Practical skills to focus on**
- Flexbox: `display: flex`, `flex-direction`, `justify-content`, `align-items`, `gap`, `flex-wrap`
- Grid: `display: grid`, `grid-template-columns`, `grid-template-rows`, `gap`, `repeat()`, `span`

**3 real-world layouts** to build with flexbox and grid: **navbar**, **card layout**, **full webpage layout**.

---

## CSS advanced

> **Specificity hierarchy (recap):** inline style > ID > class > element > the one that comes later.

## CSS transform
`transform` visually changes an element – move, rotate, resize or tilt it – **without disturbing the layout** around it.
```css
div { transform: rotate(45deg); }
```

### 1. `translate()` – move
```css
transform: translate(100px, 50px);  /* x = 100, y = 50 */
transform: translateX(100px);       /* right */
transform: translateX(-100px);      /* left */
transform: translateY(50px);        /* down */
transform: translateY(-50px);       /* up */
```

### 2. `scale()` – resize
```css
transform: scale(2);        /* 2x bigger */
transform: scale(0.5);      /* half size */
transform: scale(1);        /* original size */
transform: scaleX(2);       /* stretch horizontally only */
transform: scaleY(2);       /* stretch vertically only */
transform: scale(2, 0.5);   /* x = double wide, y = half tall */
```
Values: `1` = original · `>1` = bigger · `<1` = smaller · `0` = invisible · `-1` = flipped

### 3. `rotate()` – spin
Always use `deg` as the unit.
```css
transform: rotate(45deg);    /* clockwise */
transform: rotate(-45deg);   /* counter-clockwise */
transform: rotate(180deg);   /* upside down */
transform: rotate(360deg);   /* full spin */
```

### 4. `skew()` – tilt / slant
```css
transform: skewX(20deg);          /* tilt horizontally */
transform: skewY(20deg);          /* tilt vertically */
transform: skew(20deg, 100deg);   /* tilt both directions */
```
> The original notes wrote `skewX(20deg, 100deg)`; the two-value form is `skew(x, y)`.

### 5. `matrix()` – all in one (advanced)
Combines translate, scale, rotate and skew. No need to learn it – just know it exists; usually generated by tools.
```css
transform: matrix(1, 0, 0, 1, 50, 100);
```

### 3D transforms
```css
transform: rotateX(45deg);      /* flip forward/backward */
transform: rotateY(45deg);      /* spin left/right like a coin */
transform: rotateZ(4deg);       /* same as normal rotate() */
transform: translateZ(100px);   /* move toward/away from screen */
transform: scale3d(1, 1, 2);    /* scale in 3D */
transform: perspective(500px);  /* adds depth */
```

### `transform-origin` – change the pivot point
By default every transform happens from the **center** of the element.
```css
transform-origin: top left;       /* rotate from the top-left corner */
transform-origin: bottom right;
transform-origin: center;         /* default */
transform-origin: 50% 50%;        /* same as center */
transform-origin: 0px 0px;        /* top-left corner */
```
Example – a clock hand rotating from its base:
```css
div {
  transform-origin: bottom left;
  transform: rotate(45deg);
}
```

### Chaining transforms
```css
div { transform: translate(50px, 50px) rotate(45deg) scale(1.5); }
```
**Order matters!** They apply left to right, and swapping them can give different results.

### Remember
- Transform doesn't affect the surrounding layout
- Doesn't change the actual position in the DOM
- Doesn't animate on its own – needs `transition` or `animation`
- Doesn't work on inline elements like `<span>` unless you add `display: block` or `inline-block`

## CSS transition
Smoothly animates a change from one style to another, gradually over time instead of instantly.
```css
/* without transition – snaps instantly */
button:hover { background-color: blue; }

/* with transition – changes smoothly */
button {
  background-color: red;
  transition: background-color 0.3s ease;
}
button:hover { background-color: blue; }
```

Shorthand: `transition: property duration timing-function delay;`

| Part | Property | Examples |
|------|----------|----------|
| 1. What | `transition-property` | `background-color`, `width`, `transform`, `all` (animates everything) |
| 2. How long | `transition-duration` | `0.3s` (snappy), `0.5s` (smooth), `1s` (slow), `200ms` (= 0.2s). Units: `s` seconds, `ms` milliseconds (1000ms = 1s) |
| 3. Speed curve | `transition-timing-function` | see below |
| 4. Wait | `transition-delay` | `0s` (immediately), `0.5s`, `1s` |

> Using `all` is convenient but can hurt performance – specify only what you need.

**Timing functions**
- `ease` – slow start, fast middle, slow end (most natural)
- `linear` – same speed throughout
- `ease-in` – starts slow, ends fast
- `ease-out` – starts fast, ends slow
- `ease-in-out` – slow start and slow end

Most used in real projects: `ease` and `ease-in-out`.

**Shorthand vs longhand**
```css
/* Shorthand (most common) */
div { transition: background-color 0.3s ease 0s; }

/* Longhand */
div {
  transition-property: background-color;
  transition-duration: 0.3s;
  transition-timing-function: ease;
  transition-delay: 0s;
}
```

**Multiple properties** – separate with commas; each gets its own duration and timing:
```css
button {
  transition: background-color 0.3s ease,
              transform 0.2s ease,
              box-shadow 0.3s ease;
}
```

A transition always needs a **trigger**: `:hover` (mouse over), `:focus` (keyboard selected), `:active` (being clicked), `:checked` (checkbox checked). The most common trigger is `:hover`.

**Properties that can be transitioned** (numeric or colour values): `color`, `background-color`, `width`, `height`, `opacity`, `transform`, `border-radius`, `font-size`, `margin`, `padding`, `box-shadow`.

`transform` + `transition` together handle most animations.

### Practical transition examples
![Transition example](../assets/level-4-semester-1/week-02/img-035-051.png)

![Transition example](../assets/level-4-semester-1/week-02/img-035-052.png)

![Transition example](../assets/level-4-semester-1/week-02/img-035-053.png)

![Transition example](../assets/level-4-semester-1/week-02/img-036-054.png)


## CSS animation
Animates an element **automatically** – no hover or click trigger needed. It can loop forever and have many steps (not just start and end).
```css
/* transition needs a trigger; animation just runs automatically */
div { animation: spin 1s linear infinite; }
```

Two things are always needed (one doesn't work without the other):
1. `@keyframes` – defines **what** happens
2. `animation` – defines **how** it happens

### @keyframes
```css
@keyframes myAnimation {
  from { opacity: 0; }
  to   { opacity: 1; }
}
```
`from` = start (same as `0%`) · `to` = end (same as `100%`).

Multiple steps with percentages:
```css
@keyframes bounce {
  0%   { transform: translateY(0); }
  25%  { transform: translateY(-30px); }
  50%  { transform: translateY(0); }
  75%  { transform: translateY(-15px); }
  100% { transform: translateY(0); }
}
```

### The 8 parts of animation
`animation: name duration timing-function delay iteration-count direction fill-mode play-state;`

| # | Property | Values / notes |
|---|----------|----------------|
| 1 | `animation-name` | Name of the `@keyframes` (e.g. `bounce`, `fadeIn`, `spin`) |
| 2 | `animation-duration` | Length of one cycle (`0.3s`, `1s`, `2s`) |
| 3 | `animation-timing-function` | Speed curve – same as transition (`ease`, `linear`, `ease-in`, `ease-out`, `ease-in-out`) |
| 4 | `animation-delay` | Wait before starting (`0s`, `0.5s`). A **negative delay** (e.g. `-1s`) starts the animation already in progress. |
| 5 | `animation-iteration-count` | How many times it plays: `1`, `3`, `infinite` |
| 6 | `animation-direction` | `normal`, `reverse`, `alternate` (forward then backward – great for smooth back-and-forth), `alternate-reverse` |
| 7 | `animation-fill-mode` | `none` (default – returns to original), `forwards` (stays at the END state – most common), `backwards` (starts at the FROM state during the delay), `both` |
| 8 | `animation-play-state` | `running` or `paused` |

**Why fill-mode matters**
```css
@keyframes fadeIn {
  from { opacity: 0; }
  to   { opacity: 1; }
}

/* without forwards – snaps back to opacity 0 after the animation */
div { animation: fadeIn 1s ease; }

/* with forwards – stays at opacity 1 after the animation */
div { animation: fadeIn 1s ease forwards; }
```

**Pause on hover**
```css
div { animation: spin 2s linear infinite; }
div:hover { animation-play-state: paused; }
```

**Shorthand vs longhand**
```css
/* Shorthand */
div { animation: fadeIn 1s ease 0.5s infinite alternate forwards; }

/* Longhand */
div {
  animation-name: fadeIn;
  animation-duration: 1s;
  animation-timing-function: ease;
  animation-delay: 0.5s;
  animation-iteration-count: infinite;
  animation-direction: alternate;
  animation-fill-mode: forwards;
}
```

**Slide in from the left**
```css
@keyframes slideIn {
  from { transform: translateX(-100px); opacity: 0; }
  to   { transform: translateX(0); opacity: 1; }
}
div { animation: slideIn 0.5s ease forwards; }
```

**Multiple animations on one element** – separate with commas; each runs independently:
```css
div {
  animation: fadeIn 1s ease forwards,
             slideIn 0.5s ease forwards,
             pulse 2s ease infinite;
}
```

### How transform, transition and animation relate
- **transform** is the **actor** – it does the actual change.
- **transition** is the **director for reactions** – smooth change when the *user triggers* something (hover, focus …).
- **animation** is the **director for automatic motion** – runs on its *own*.

Transform is always doing the work; transition and animation just control how that work is shown.

### Practical animation examples (from the slides)
![Animation example](../assets/level-4-semester-1/week-02/img-039-055.png)

![Animation example](../assets/level-4-semester-1/week-02/img-039-056.png)

![Animation example](../assets/level-4-semester-1/week-02/img-040-057.png)

![Animation example](../assets/level-4-semester-1/week-02/img-040-058.png)

![Animation example](../assets/level-4-semester-1/week-02/img-041-059.png)

![Animation example](../assets/level-4-semester-1/week-02/img-041-060.png)

![Animation example](../assets/level-4-semester-1/week-02/img-042-061.png)

![Animation example](../assets/level-4-semester-1/week-02/img-042-062.png)

![Animation example](../assets/level-4-semester-1/week-02/img-042-063.png)

![Animation example](../assets/level-4-semester-1/week-02/img-043-064.png)




The slides cover: making something **slide** (a box moving 100px to the right over 2 seconds), a **spin** (rotating forever, one spin every 3 seconds), **rotation** (360° repeatedly), and **grow and shrink** (50% bigger, then back down, forever).

## CSS shadow effects
Two types: **text shadows** and **box shadows**.

### Text shadow
Adds depth and emphasis to text. Multiple shadow layers are possible.
```css
h1 { text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3); }
```
- `2px 2px` – horizontal and vertical offsets
- `5px` – blur radius (how soft or hard the shadow is)
- `rgba(0, 0, 0, 0.3)` – colour and opacity

### Box shadow
Adds depth to block-level elements (divs, buttons, images).

**Inset shadows** – make the element look pushed into the screen; add the word `inset`.

**Multiple shadows** – separate each shadow with a comma.

![Text shadow example](../assets/level-4-semester-1/week-02/img-043-065.png)
![Box shadow example](../assets/level-4-semester-1/week-02/img-043-066.png)
![Inset shadow example](../assets/level-4-semester-1/week-02/img-043-067.png)
![Multiple shadows example](../assets/level-4-semester-1/week-02/img-044-068.png)

---

## Extra notes
- **Chapter references** (from the course book): Chapter 7 – Styling links · Chapter 8 – List styles · Chapter 12 – Columns · Chapter 21 – Functions (e.g. `linear-gradient()`, `radial-gradient()`, `var()`, `url()`, `min()`, `max()`).
- **Emmet abbreviation:** `p*5>lorem20` produces 5 paragraphs of 20 words each.
- **unicode-table.com** – find HTML entities for characters (e.g. `&#8220;`).
