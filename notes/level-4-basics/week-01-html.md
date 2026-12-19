# Week 1 – HTML (HyperText Markup Language)

> **Level 4 · Semester 1 · Full Stack Development**

## Contents
- [Element types](#element-types)
- [Anatomy of an element](#anatomy-of-an-element)
- [Attributes](#attributes)
- [HTML entity references](#html-entity-references)
- [Formatting tags](#formatting-tags)
- [Images](#images)
- [Lists](#lists)
- [Head elements: comments, title, link, meta](#head-elements)
- [Multimedia tags](#multimedia-tags)
- [Links](#links)
- [URLs](#urls)
- [Forms](#forms)
- [Semantic HTML](#semantic-html)
- [Tables](#tables)
- [Favicon](#favicon)
- [Classes and IDs](#classes-and-ids)

---

## Element types
Elements are grouped by how they are displayed.

| Type | Behaviour | Examples |
|------|-----------|----------|
| **Block-level** | Takes the full available width. Elements stack vertically, one below the other. | `<p>`, `<h1>`–`<h6>`, `<div>` |
| **Inline** | Takes only the space it needs. Flows alongside other inline elements within a line of text. | `<span>`, `<a>`, `<strong>`, `<img>` |

**Empty (void) elements** have no content and **no end tag**, e.g. `<br>`, `<hr>`, `<img>`.

## Anatomy of an element
![Anatomy of an HTML element](../assets/level-4-semester-1/week-01/img-001-000.png)

- **Tags** are containers. They describe the content between the opening and closing tag.
- **Attributes** give additional information about an element.

## Attributes
Each tag has its own special attributes, for example `class`, `id`, `style`, `lang`, `type`.

| Attribute | Purpose |
|-----------|---------|
| `class` | Assigns one or more class names to an element. Used for styling many elements with the same properties. |
| `id` | A **unique** identifier for an element. Used for styling or JavaScript. |
| `src` | URL of the resource (usually an image or video) to embed. |
| `href` | URL of the link in an anchor (`<a>`) tag. |

**Abbreviations**
- **URL** – Uniform Resource Locator
- **UTF-8** – Unicode Transformation Format, 8-bit

## HTML entity references
Special codes used to represent characters that either have a reserved meaning in HTML or are not easily typed on a keyboard. They always start with `&` and end with `;`.

**1. Named entities** – use a descriptive name.

| Entity | Result |
|--------|--------|
| `&lt;` | `<` |
| `&gt;` | `>` |
| `&amp;` | `&` |
| `&quot;` | `"` |
| `&apos;` | `'` |

**2. Numeric entities** – use the character's Unicode code point.
- Decimal: `&#169;` → ©
- Hexadecimal: `&#x1F600;` → 😀

## Formatting tags

| Tag | Meaning |
|-----|---------|
| `<em>` (preferred over `<i>`) | *Emphasis* |
| `<strong>` (preferred over `<b>`) | **Strong** importance |
| `<u>` | Underline |
| `<ins>` | Inserted text (shown underlined) |
| `<del>` | Deleted text |
| `<mark>` | Marked / highlighted text |
| `<strike>` | Strikethrough (similar to `<del>`). **Deprecated in HTML5.** |
| `<cite>` | Citation |
| `<blockquote>` | Block quotation |
| `<q>` | Inline quotation |
| `<sub>` | Subscript |
| `<sup>` | Superscript |
| `<pre>` | Preformatted text – preserves spaces, line breaks and tabs exactly as written in the HTML. Useful for code snippets, ASCII art, or text needing precise alignment. |
| `<br>` | Line break |
| `<hr>` | Horizontal rule (line) |

## Images
`<img>` is a **void element**: it has no child content and no closing tag. It relies on two attributes:
- `src` – the URL of the image
- `alt` – alternative text. Good practice for accessibility (inclusive, user-friendly content) and also helps SEO.

`width` and `height` are optional and control the displayed size.

```html
<img src="photo.jpg" alt="A description of the photo" width="300" height="200">
```

## Lists

### 1. Ordered lists `<ol>`

| Code | Style |
|------|-------|
| `<ol type="1">` | Numbers (1, 2, 3 …) – default |
| `<ol type="I">` | Upper-case Roman numerals (I, II, III …) |
| `<ol type="i">` | Lower-case Roman numerals (i, ii, iii …) |
| `<ol type="A">` | Upper-case letters (A, B, C …) |
| `<ol type="a">` | Lower-case letters (a, b, c …) |

Use the `start` attribute to choose the starting point:
```html
<ol type="1" start="3">  <!-- list starts at 3 -->
<ol type="I" start="2">  <!-- list starts at II -->
```

### 2. Unordered lists `<ul>`
The `type` attribute sets the bullet style:
- `<ul type="disc">` – default, solid circle
- `<ul type="circle">` – hollow circle
- `<ul type="square">` – square

### 3. Definition lists `<dl>`
- `<dl>` – start/end of the definition list
- `<dt>` – a term
- `<dd>` – the definition/description of the term

```html
<dl>
  <dt>Term 1</dt>
  <dd>Definition of Term 1</dd>
  <dt>Term 2</dt>
  <dd>Definition of Term 2</dd>
</dl>
```
Rendered as:

![Definition list rendered in browser](../assets/level-4-semester-1/week-01/img-003-002.png)

## Head elements

**Comment**
```html
<!-- This is a comment -->
```

**Title** – a good `<title>` can improve SEO (Search Engine Optimization) and attract more visitors.

**`<link>` element**
| Attribute | Meaning |
|-----------|---------|
| `rel` | The relationship with the linked resource (stylesheet, icon, alternate version …) |
| `href` | The address (URL) of the linked resource |
| `type` | (sometimes used) The kind of file being linked, e.g. a CSS file |

**`<meta>` elements** provide metadata. Browsers use it to improve the user experience (character encoding, viewport configuration). Search engines use it to index and rank pages.
```html
<meta name="description" content="Brief summary of the webpage content">
<meta name="keywords" content="keywords, relevant, to, webpage">
<meta name="author" content="Name of the author or organization">
```

> **Note:** In HTML5, starting with `<!DOCTYPE html>` and saving the file as UTF-8 is the normal setup. Still, writing `<meta charset="UTF-8">` explicitly is recommended practice.

## Multimedia tags

| Tag | Purpose |
|-----|---------|
| `<img>` | Image |
| `<audio>` | Audio |
| `<video>` | Video |
| `<canvas>` | A container for graphics – JavaScript is needed to draw. |
| `<embed>` | Embed external content |
| `<object>` | Embed an object |
| `<iframe>` | Embed another page (not used much) |

For `<audio>`/`<video>`: `width` and `height` set the dimensions; the `controls` attribute adds playback controls (play, pause, volume).

### `<canvas>` example
```html
<canvas id="myCanvas" width="200" height="200"></canvas>

<script>
  // Get the canvas element
  var canvas = document.getElementById("myCanvas");
  // Get the 2D rendering context
  var ctx = canvas.getContext("2d");

  // Set the fill color to blue
  ctx.fillStyle = "blue";

  // Draw a rectangle at position (50, 50) with width 100 and height 50
  ctx.fillRect(50, 50, 100, 50);
</script>
```
How it works:
1. Create a canvas element with id `myCanvas`, width and height 200px.
2. Get a reference to it with `document.getElementById("myCanvas")`.
3. Get the 2D rendering context with `getContext("2d")` – this lets us draw.
4. Set the fill colour with `ctx.fillStyle = "blue"`.
5. Draw a filled rectangle at (50, 50), 100px wide and 50px tall with `ctx.fillRect(50, 50, 100, 50)`.

## Links
The `<a>` tag creates a hyperlink (hyperlinks are also known as HTML links).

![Anatomy of an anchor tag](../assets/level-4-semester-1/week-01/img-002-001.png)

1. **Text link** – the most common type; navigates between pages or to sections of the same page. The `target` attribute:
   - `_self` (default) – open in the same window/tab
   - `_blank` – open in a new window/tab
2. **Image link** – wrap an `<img>` inside the `<a>` element. A `title` attribute gives extra information (shown only on mouse hover).
3. **Email link** – opens the email client with a pre-filled address:
   ```html
   <a href="mailto:info@example.com">Contact Us</a>
   ```
4. **Internal link** – navigates to a section of the same page:
   ```html
   <a href="#sectionid">Go to section</a>
   ```
5. **External link** – directs the user to a resource on another website/domain.

## URLs
Every webpage has a unique address called a **URL** (Uniform Resource Locator). **HTTP** (Hypertext Transfer Protocol) is the system that lets a web browser communicate with the servers where web pages are stored. When we type a URL and press Enter, the browser uses HTTP to fetch the page from the server and display it.

**Hypertext** is a web of interconnected pages; links (created with HTML) take us to other related pages.

In simple terms: the World Wide Web uses URLs to give each page an address, protocols to fetch and display pages, and hypertext to jump between pages – like a giant interconnected library.

### Absolute vs relative URLs
- **Absolute URL** – the complete web address: protocol (HTTP/HTTPS), domain and path. Example: `https://www.example.com/page.html`
- **Relative URL** – the path to the resource relative to the current page (e.g. `page.html`). Points to another file within our own site.
- **Root-relative link** – starts with `/` and points from the main directory of the site. Example: `<a href="/about.html">About</a>`

## Forms

### Form elements
`<form>`, `<label>`, `<input>`, `<textarea>`, `<select>`, `<option>`, `<button>`, `<fieldset>`, `<legend>`

- `<button>` creates a clickable button inside a form (submit or other actions).
- `<fieldset>` groups related form elements. Often used with `<legend>`, which gives the group a caption (e.g. "Contact Information").

### Common input attributes
| Attribute | Purpose |
|-----------|---------|
| `type` | The type of input field |
| `name` | Name used to identify the field when the form is submitted |
| `id` | Unique identifier (for styling/scripting and for `<label for>`) |
| `maxlength` | Maximum number of characters allowed |
| `placeholder` | Hint text shown when the field is empty |
| `readonly` | User can't edit; value can only be changed programmatically |
| `disabled` | Field is uneditable and its value is **not** submitted with the form |

### Label
Associates text with a form input.
```html
<label for="input_id">Label Text</label>
```
The `for` attribute must equal the `id` of the input it belongs to. Clicking the label focuses the input – especially helpful for checkboxes and radio buttons (clicking the label toggles them). It also gives screen readers context for visually impaired users.

### Radio buttons and checkboxes
- **Radio buttons** – select **one** option from a set of mutually exclusive choices.
- **Checkboxes** – select **one or more** options.

```html
<form>
  <h2>Pick Your Superpower</h2>
  <input type="radio" id="flight" value="flight">
  <label for="flight">Flight</label><br>

  <input type="radio" id="invisibility" value="invisibility">
  <label for="invisibility">Invisibility</label><br>

  <h2>Favorite Dessert</h2>
  <input type="checkbox" id="icecream" value="icecream">
  <label for="icecream">Ice Cream</label><br>

  <input type="checkbox" id="cake" value="cake">
</form>
```
> **Note:** For radio buttons in the same group to be mutually exclusive, they need the same `name` attribute (e.g. `name="power"`). The slide example omits it.

### Textarea
`rows` = number of visible lines; `cols` = number of visible characters per line.
```html
<form>
  <label for="feedback">Your Feedback:</label><br>
  <textarea id="feedback" name="feedback" rows="4" cols="50"></textarea>
</form>
```

### Select (dropdown)
- `<select>` – the dropdown container.
- `<option>` – each item in the dropdown, placed inside `<select>`.

```html
<form>
  <label for="colors">Select a color:</label>
  <select id="colors">
    <option value="red">Red</option>
    <option value="blue">Blue</option>
    <option value="green">Green</option>
    <option value="yellow">Yellow</option>
    <option value="orange">Orange</option>
  </select>
  <br><br>
  <input type="submit" value="Submit">
</form>
```
The first option is selected by default. Add the `selected` attribute to another option to preselect it.

### Form attributes
| Attribute | Purpose |
|-----------|---------|
| `action` | Where the form data is sent for processing |
| `method` | How it is sent: `GET` or `POST` |
| `target` | Where to display the response (`_self` or `_blank`) |
| `autocomplete` | `on`/`off` – whether the browser autofills fields based on previously entered values |
| `onsubmit` | A JavaScript function to run when the form is submitted |

**GET vs POST:** GET requests *retrieve* data from a server; POST requests *send* data to a server to be processed.

## Semantic HTML
Semantic elements describe their meaning, e.g. `<h1>`, `<header>`, `<article>`, `<footer>`.
`<div>` and `<span>` are **non-semantic** – generic containers with no meaning.

**Advantages:** accessibility, SEO, future-proofing, maintainability, consistency.

Two categories:
1. **Structural elements** – define parts of a page: header, navigation, main, content, aside, section, footer.
2. **Text-level elements** – define the type of text: headings, paragraphs, emphasis, strong emphasis.

### List of semantic elements
| # | Element | Description |
|---|---------|-------------|
| 1 | `<header>` | Heading of a page or section. Can contain navigation links. Not restricted to the top of the page – can be used inside sections/articles. |
| 2 | `<nav>` | Wraps navigation links. A page can have several `<nav>` elements. |
| 3 | `<main>` | The main content of the page. Use **only once** per page (good for accessibility and SEO). |
| 4 | `<section>` | Container for related content; organises a page into themed parts. |
| 5 | `<article>` | Independent, self-contained content that can stand on its own. Should have a unique, descriptive heading. |
| 6 | `<footer>` | Bottom of the page/section: copyright, contact details, related links. |
| 7 | `<figcaption>` | Caption for content inside a `<figure>`. |
| 8 | `<figure>` | Groups images, diagrams or videos with their captions. |
| 9 | `<aside>` | Content aside from the main page content. |
| 10 | `<details>` | Additional details the user can view or hide. |
| 11 | `<mark>` | Marked/highlighted text. |
| 12 | `<summary>` | Visible heading for a `<details>` element. |
| 13 | `<time>` | A date/time. |
| 14 | `<q>` | Inline quotation. |

## Tables
- `<table>` – root element of a table.
- `<tr>` – table row; `<td>` – table data cell; `<th>` – table header cell.
- `<caption>` – optional title, displayed centred above the table.
- `<thead>`, `<tbody>`, `<tfoot>` – optional groups for header, body and footer. The footer holds extra/summary information.

**Cell spanning** – attributes placed on the opening `<td>` or `<th>`:
- `colspan` – extends a cell across multiple columns
- `rowspan` – extends a cell across multiple rows

**Table attributes:** `border`, `cellpadding` (space between a cell's content and its border), `cellspacing` (space between cells), `width`, `height`, `align`.

```html
<table width="50%" height="200" cellspacing="10" cellpadding="10" border="5">
```

> **Note:** Without a border the table outline is invisible. The HTML `border` attribute is no longer recommended – use **CSS** to create borders.

## Favicon
A favicon ("favorites icon") is a small image shown in the browser tab or bookmark bar next to the page title. Also called tab icon, website icon, URL icon or bookmark icon.
```html
<link rel="icon" href="favicon.ico" type="image/x-icon">
```

## Classes and IDs
The two most used attributes. Their values are used to target elements for CSS layouts and JavaScript interaction.

```html
<div class="container"></div>
<header id="site-header"></header>
```

| | `id` | `class` |
|--|------|---------|
| Uniqueness | Unique – the same value may occur **once per page** | Repeatable |
| Values | One value only | Can have multiple class names |
| CSS priority | Higher than a class | Lower than an id |
| Typical use | Navbars, headers, other unique sections; JS targeting | Buttons, cards, text styles, repeated styled elements, layouts |

```html
<header id="site-header"></header>
<button class="button"></button>
```

## Extra resources
- **W3C Markup Validation Service** – checks whether your HTML is valid/well-formed.
- Research: HTML5 Doctor, W3Schools, TutorialsPoint, freeCodeCamp.
