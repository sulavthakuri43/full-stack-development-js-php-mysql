# Week 1 – Advanced Frontend

> **Level 5 · Semester 1 · 5CS045 Full Stack Web Development**
> Semantic HTML, media, Flexbox, CSS Grid and responsive design.

> 🔁 **Recap from Level 4:** HTML elements/forms, semantic tags, Flexbox, Grid and media queries were first introduced in [Level 4 – Week 1 (HTML)](../level-4-semester-1/week-01-html.md) and [Week 2 (CSS)](../level-4-semester-1/week-02-css.md). This file only adds what is new or explained in more depth.

## Contents
1. [The big picture](#1-the-big-picture)
2. [Module facts and Git](#2-module-facts-and-git)
3. [Semantic HTML – how to decide](#3-semantic-html--how-to-decide)
4. [Audio and video](#4-audio-and-video)
5. [Box model and `box-sizing`](#5-box-model-and-box-sizing)
6. [Flexbox in depth](#6-flexbox-in-depth)
7. [CSS Grid in depth](#7-css-grid-in-depth)
8. [Responsive design](#8-responsive-design)
9. [Revision](#9-revision)

---

## 1. The big picture

### 1.1 What "full stack" means
A website is several programs working together. A **full stack developer** can work on every layer.

```mermaid
flowchart LR
  C["Client (browser)<br/>HTML, CSS, JS"] -- request --> S["Server<br/>PHP runs your logic"]
  S -- response --> C
  S -- query --> D[("Database<br/>MySQL stores the data")]
  D -- rows --> S
```
**Deployment** = where all of it lives so others can reach it (Herald Student Server – live URL).

| Layer | Job | Studied in ISA (Level 4) | Added in this module |
|-------|-----|--------------------------|----------------------|
| Client | Shows the page, reacts to the user | HTML, CSS, JavaScript, DOM | Flexbox, Grid, responsive design, Bootstrap, AJAX |
| Request | Carries messages (HTTP) | Request and response cycle | Sessions, cookies, state, security |
| Server | Runs the logic | Basic PHP | Templating, MVC |
| Data | Remembers things | MySQL, basic CRUD | PDO, normalisation, advanced SQL |

**Terms**
- **CRUD** = Create, Read, Update, Delete
- **PDO** = PHP Data Objects, a safe way for PHP to talk to a database
- **MVC** = Model, View, Controller – a way to organise code
- **State** = what the server remembers about you between requests

### 1.2 How one page load works
1. You type a URL
2. Browser sends an HTTP request
3. Server runs PHP and asks the DB
4. Server sends HTML back
5. Browser draws it (DOM + CSS)

> PHP never reaches the browser – the browser only receives the result.

## 2. Module facts and Git

| Item | Detail |
|------|--------|
| **Task 1 – Week 7 (30%)** | Timed practical exam: create a MySQL table, access it from PHP, retrieve and display data |
| **Task 2 – Week 13 (70%)** | Full website, demo and viva |
| **Weekly plan** | 1 Intro · 2 Advanced PHP · 3 Advanced Database · 4 DB interaction · 5 State · 6 Errors and templating · 7 Exam · 8 MVC · 9–10 Security · 11 AJAX · 12 SEO and performance · 13 Task 2 |
| **Tools** | Sublime Text (editor), w3schools and php.net (docs), Git and GitHub (**steady commit history is mandatory**), Herald Student Server (publishing) |

### Git in five minutes
Git saves snapshots (**commits**) of your project; GitHub keeps a copy online.

```
Working folder  →  Staging area  →  Local history  →  GitHub
 (you edit)         git add          git commit        git push
```
```bash
git init                                   # start tracking this folder (once per project)
git add index.html style.css               # choose what goes into the next snapshot
git commit -m "Add navbar with flexbox"    # save the snapshot with a message
git push                                   # upload to GitHub (link a repo the first time)
```
> **Professor's advice:** commit after every small working step. Twenty small commits show your work far better than one huge commit the night before.

## 3. Semantic HTML – how to decide
A `<div>` has no meaning; semantic elements name their content. Page landmarks:

```
<header>  (contains <nav>)
<main>
   <article> / <section>
   <article> / <section>
   <aside>
<footer>
```

| Element | Meaning | Use it for |
|---------|---------|------------|
| `<header>` | Introductory content | Logo, title, top bar (of a page or an article) |
| `<nav>` | Major navigation links | Main menu |
| `<main>` | The unique content of this page | Only **one visible** per page |
| `<footer>` | Closing information | Copyright, contacts |
| `<section>` | A themed group, normally with a heading | "Latest courses" block |
| `<article>` | Self-contained, makes sense on its own | Blog post, news item, product card |
| `<aside>` | Side content | Sidebar, related links |
| `<figure>`, `<figcaption>` | Media with its caption | Chart or photo with description |
| `<div>` | No meaning | Grouping only for styling |

```html
<header>
  <nav>
    <a href="/">Home</a>
    <a href="/courses">Courses</a>
  </nav>
</header>
<main>
  <article>
    <h2>Week 1</h2>
    <p>What a div does</p>
  </article>
</main>
<footer>5CS045, Full Stack Web Development</footer>
```

**Why it matters:** accessibility (screen readers jump between landmarks) · SEO · maintenance (finding your way around a 400-line file).

**Decision path:** *Does the group mean something?* → Yes: pick `nav`, `article`, `aside` … → No, only styling: use `div`.

> **Lecture question:** three paragraphs grouped only for a background colour? → Use a **`div`**. A `section` would claim the paragraphs form a themed part of the document.

## 4. Audio and video
`<audio>` and `<video>` play media without plugins. Give several `<source>` files; the browser uses the **first one it supports**.
```html
<audio controls>
  <source src="horse.ogg" type="audio/ogg">
  <source src="horse.mp3" type="audio/mpeg">
  Your browser does not support the audio tag.
</audio>

<video width="320" height="240" controls>
  <source src="movie.mp4" type="video/mp4">
  <source src="movie.ogg" type="video/ogg">
  Your browser does not support the video tag.
</video>
```
- `controls` – shows play, pause and volume (without it the player is invisible).
- `type` – lets the browser skip formats it can't play.
- Text inside the tag is **fallback text** for old browsers.
- `width` / `height` reserve space so the page doesn't jump while loading.
- MP4 first because it's the most widely supported.

**Useful extras (beyond the slides):** `autoplay`, `loop`, `muted`, `poster="cover.jpg"`. Browsers usually block autoplay *with sound*, so autoplaying video normally needs `muted`.

## 5. Box model and `box-sizing`
Every element is a box: **content → padding → border → margin**. (See [Level 4 – Week 2](../level-4-semester-1/week-02-css.md#box-model).)
```css
* {
  box-sizing: border-box;   /* width now includes padding and border */
}
```
**Overflow** happens when content is bigger than its box. Common fixes: avoid fixed widths, use `max-width: 100%` on images, use flex or grid.

## 6. Flexbox in depth
`display: flex` on the **parent** → the parent is the *flex container*, its **direct children** are *flex items* (grandchildren are not affected).

### The two axes (key to all of Flexbox)
- `flex-direction: row` → main axis horizontal, cross axis vertical
- `flex-direction: column` → main axis vertical, cross axis horizontal

| Container property | Controls | Common values |
|--------------------|----------|---------------|
| `flex-direction` | Which way the main axis runs | `row` (default), `column` |
| `justify-content` | Position along the **main** axis | `flex-start`, `center`, `flex-end`, `space-between`, `space-around` |
| `align-items` | Position along the **cross** axis | `stretch` (default), `flex-start`, `center`, `flex-end` |
| `flex-wrap` | May items move to a new line? | `nowrap` (default), `wrap` |
| `gap` | Space between items | `16px`, `1rem` |

### Worked example – a navbar
```html
<nav class="nav">
  <div class="logo">Shop</div>
  <input type="search" placeholder="Search">
  <a href="/cart">Cart</a>
</nav>
<style>
  .nav {
    display: flex;                   /* children line up in a row */
    justify-content: space-between;  /* first left, last right, free space shared */
    align-items: center;             /* vertically centred */
  }
</style>
```
> **Subtle point:** with `space-between` the middle item is exactly centred only if the two side items have equal width. To stretch a search box into the free space, give it `flex: 1`.

### Growing and shrinking (on items)
| Property | Question it answers | Default |
|----------|---------------------|---------|
| `flex-grow` | Who takes the leftover space? | `0` (don't grow) |
| `flex-shrink` | Who gives up space when there isn't enough? | `1` (may shrink) |
| `flex-basis` | What size do we start from? | `auto` |

**Worked logic:** in a 600px row with three 100px items, 300px is left over. If item A has `flex-grow: 2` and B has `1`, A gets 200px extra and B gets 100px → A = **300px**, B = **200px**, C stays **100px**.

## 7. CSS Grid in depth
Grid controls **rows and columns together**. `display: grid` on the parent makes a grid container. Rows/columns are **tracks**; the space between them is the **gap** (gutter).

### The `fr` unit
`1fr` = one share of the space left after gaps and fixed tracks are taken out.
Example: container 632px, 3 columns, 16px gaps → (632 − 32) / 3 = **200px** each. `repeat(3, 1fr)` is short for `1fr 1fr 1fr`. *(A column with very wide content can grow beyond its equal share.)*

### Gallery and placing items
Column lines are numbered; `grid-column: 1 / 3` means "from line 1 to line 3" (covers **two** columns).
```css
.gallery {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 16px;                       /* rows are created automatically */
}
.gallery .featured {
  grid-column: 1 / 3;              /* spans columns 1 and 2 (span 2 also works) */
  grid-row: 1;                     /* first row */
}
```
> ⚠️ **Careful with the slide code:** slide 39 put `grid-column: 1 / 3; grid-row: 1;` on `.card`. If *every* card has that class, all cards are placed **on top of each other**. Apply placement only to the specific item.

### Page shell with named areas
```css
.page {
  display: grid;
  grid-template-columns: 200px 1fr;     /* fixed sidebar, main takes the rest */
  grid-template-areas:
    "header header"
    "side   main"
    "footer footer";
}
.page > header { grid-area: header; }
.page > aside  { grid-area: side; }
.page > main   { grid-area: main; }
.page > footer { grid-area: footer; }
```
Each string is a row; a repeated name spans cells. `>` means direct child.

### Flexbox or Grid?
| Situation | Choose | Reason |
|-----------|--------|--------|
| Navigation bar, row of buttons | Flexbox | One direction |
| Photo or product gallery | Grid | Rows and columns must line up |
| Whole page layout | Grid | Two dimensions |
| Contents inside a card or header | Flexbox | Grid for the page, Flexbox inside |

> **Rule:** one direction → Flexbox. Two directions → Grid. (Grid is two-dimensional; the slide phrase "two or more than two" should be read as just two.)

## 8. Responsive design
Responsive ≠ narrow or shrunk. The **layout changes** to suit the screen: columns stack, navigation simplifies, content reflows.

### The viewport tag (essential – not on the slides)
```html
<meta name="viewport" content="width=device-width, initial-scale=1">
```
Without it, phones pretend to be a wide desktop and your media queries appear to do nothing.

### Mobile first + media queries
Write the **base CSS for phones**, then add `min-width` queries for bigger screens. (`max-width` queries are the desktop-first style.) Styles add up as the screen grows:

| Breakpoint | Layout |
|------------|--------|
| Base (all screens) | 1 column |
| `min-width: 768px` (tablet and up) | 3 columns |
| `min-width: 1200px` (desktop) | wider gap |

```css
.gallery {
  display: grid;
  grid-template-columns: 1fr;       /* phone: one column */
  gap: 16px;
}
@media (min-width: 768px) {
  .gallery { grid-template-columns: repeat(3, 1fr); }
}
@media (min-width: 1200px) {
  .gallery { gap: 32px; }           /* three columns still apply */
}
```
**Test at real widths:** 375px (phone), 768px (tablet), 1200px (desktop). In the browser press **F12** and toggle the device toolbar; DevTools also has Flexbox and Grid overlays.

## 9. Revision
| Remember | In one line |
|----------|-------------|
| Semantic HTML | Name the content; `div` is for styling only |
| Flexbox | One direction. `justify-content` = main axis, `align-items` = cross axis |
| Grid | Rows and columns. `repeat(3, 1fr)`, `gap`, `grid-column` |
| Responsive | Mobile first, then `min-width` queries |

**Homework from the lecture:** Flexbox Froggy levels 1–24. Also recommended: Grid Garden (1–28), MDN, the CSS-Tricks Flexbox and Grid guides, CodePen for experiments.
