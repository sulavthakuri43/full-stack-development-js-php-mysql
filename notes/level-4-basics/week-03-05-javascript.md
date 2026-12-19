# Weeks 3, 4 & 5 – JavaScript

> **Level 4 · Semester 1 · Full Stack Development**

## Contents
1. [Variables: var, let, const](#variables-var-let-const)
2. [Operators](#operators)
3. [Literals](#literals)
4. [Conditional statements](#conditional-statements)
5. [Data types](#data-types) – primitive & reference
6. [Objects](#objects)
7. [Arrays and array methods](#arrays)
8. [Functions](#functions)
9. [Loops](#loops)
10. [JavaScript features: typing, Math, garbage collector](#javascript-features)
11. [APIs, DOM, BOM and Window](#apis-dom-bom-and-window-object)
12. [Accessing & modifying DOM elements](#accessing-html-dom-elements)
13. [Events](#event-handling-in-js)
14. [Asynchronous JavaScript](#asynchronous-javascript)
15. [Fetch API, AJAX and APIs](#fetch-api-and-ajax)
16. [JSON](#json-javascript-object-notation)
17. [Error handling](#error-handling-in-js)
18. [Advanced: debouncing, performance, storage, Web APIs](#advanced-javascript)
19. [Mini-project: fetch data from an API and manipulate the DOM](#fetch-data-from-an-api-and-manipulate-the-dom)

---

## Variables: var, let, const

| Keyword | Scope | Reassign? | Redeclare? | Notes |
|---------|-------|-----------|------------|-------|
| `var` | **Function-scoped** (or global), *not* block-scoped | Yes | Yes (same scope) | Can be accessed outside a block, except outside a function. |
| `let` | **Block-scoped** (`{ }` of loops, conditionals, functions) | Yes | **No** (same block) | Only accessible inside the block where defined. |
| `const` | Block-scoped | **No** | No | Must be initialised with a value when declared. |

> **Note:** `const` only prevents *reassignment of the variable*. If the value is an object or array, its properties/elements can still be modified.

## Operators

**1. Arithmetic:** `+`, `-`, `*`, `**` (exponentiation), `/`, `%` (modulus). Increment `++` and decrement `--` change a numeric value by 1.
- **Pre-increment/decrement** (`++i`): change the value *before* using it.
- **Post-increment/decrement** (`i++`): use the current value, *then* change it.

**2. Assignment:** `=`

**3. Comparison:** `>`, `<`, `>=`, `<=`, `==`, `!=`
- **Strict equality `===`** – checks both **data type and value**.
- **Loose equality `==`** – checks only the **value**.

**4. Logical:** AND `&&`, OR `||`, NOT `!`

**5. Ternary (conditional) operator** – a concise way to write a conditional: condition, statement if true, statement if false.
```js
(condition) ? (statement1) : (statement2);
```

## Literals

**1. String literals** – characters enclosed in single `''` or double `""` quotes. Can be concatenated with `+`.

**2. Template literals** – use backticks (`` ` ` ``). Support multi-line strings and interpolation of variables/expressions.
```js
const name = "Ram";
console.log(`Hello, ${name}!`);
```

**3. Object literals** – key-value pairs inside `{ }`, created directly without a constructor function.
> Inside an object literal we **don't** use `;`. Use a **comma** after every key-value pair.

**4. Array literals** – square brackets `[ ]`, elements separated by commas. Can hold different types: numbers, strings, objects and even other arrays.

## Conditional statements
**if**

![if statement](../assets/level-4-semester-1/week-03-05/img-002-000.png)

**if … else**

![if-else statement](../assets/level-4-semester-1/week-03-05/img-002-001.png)

**if … else if … else**

![if-else-if statement](../assets/level-4-semester-1/week-03-05/img-002-002.png)

**switch**

![switch statement](../assets/level-4-semester-1/week-03-05/img-003-003.png)

---

## Data types

### Primitive data types
Primitive data types have a fixed size (stored on the **stack**). The 5 primitives covered:
- Number
- String
- Boolean
- Undefined
- Null

> **Note:** modern JavaScript also has `Symbol` and `BigInt` primitives (not covered in these slides).

**Number** – all numbers are internally **double-precision 64-bit floating-point**, so JS doesn't strictly distinguish integers from floats. Built-in helpers: `parseInt()` and `parseFloat()` convert strings to numbers.

**String** – create with double quotes, single quotes or backtick template literals.
Concatenate with the `+` operator or with **string interpolation** in template literals.
Built-in string methods: `length`, `toUpperCase()`, `toLowerCase()`, `substring()`, `charAt()`, `indexOf()`, `split()`, `replace()` and more.

- **`substring(startIndex, endIndex)`** – extracts part of a string by character index. `endIndex` is **exclusive**.
- **`split(separator)`** – splits a string into an **array** of substrings. The separator is a string or regular expression.
- **`join(separator)`** – (array method) concatenates all elements into a single string. The separator is optional; the default is a comma `,`.

**Boolean** – `true` / `false`.

**Undefined** – a variable that has been declared but not assigned a value; also the default value of uninitialised variables.
> `let` or `var` can create an undefined variable. `const` must have a value, so it can't be undefined.

**Null** – the *intentional absence* of any object value. Explicitly assigned to say "no value here".
```js
let ram = null;
console.log(typeof(ram));  // Output: object
```
> The data type of a variable holding `null` is reported as `object` (a long-standing quirk of JavaScript).

![null vs undefined](../assets/level-4-semester-1/week-03-05/img-005-004.png)

### Reference data types
Dynamic in nature – no fixed size in memory (stored on the **heap**):
- Objects
- Arrays
- Functions

**Primitive vs reference (stack vs heap).** The JS engine stores variables in two memory locations: **STACK** (primitive) and **HEAP** (reference), depending on the data type.

> Most important distinction: when you copy a **primitive**, a **new copy** is created. When you copy a **reference type**, no new copy is created – the new variable **points to the same memory location**.

---

## Objects
Unordered collections of **key-value pairs** called *properties*. An object has properties (values) and methods (behaviour). Unlike C++ or Java, we don't need classes – we create objects directly.

**Ways to create objects**
- Object literal notation
- `new` keyword (instance of an object)
- `Object.create()` method
- Factory functions
- Constructor functions

### 1. Object literal
```js
let detail = { name: 'Ram', age: 21 };
```
- **Key:** must be a string, a valid identifier or a variable name. Expressions can't be keys; special characters aren't allowed in non-string keys.
- **Value:** anything – numbers, strings, booleans, arrays, functions, even objects.
- A function stored as a property is called a **method**.

### 2. `new` keyword
```js
let person = new Object();   // creates an empty object
person.name = "Ram";         // add properties
person.age = 21;
console.log(person);         // { name: 'Ram', age: 21 }
```

### Accessing data
- **Dot notation:** `objectName.propertyName`
- **Bracket notation:** `objectName["propertyName"]`

> Dot notation can't be used when the property name contains special characters or spaces, or starts with a number – use bracket notation. So we need to learn both.

### Modifying objects
- **Add a property:** `objectName.newProperty = value;`
- **Delete a property:** `delete objectName.propertyName;`
- **Change a value:** `objectName.propertyName = newValue;`

### Object cloning
Duplicating an object's structure and values *without* referencing the original, so the copy can be changed independently. Three ways:
- Iteration
- `Object.assign()` method
- Spread operator (`{ ...obj }`)

---

## Arrays
Arrays are **0-indexed**. Create with:
- **Array literal** `[ ]` (preferred)
- **Array constructor** (`new Array(...)`, can be called with or without `new`)

![Array constructor examples](../assets/level-4-semester-1/week-03-05/img-007-006.png)

Access an element with square brackets: `array[index]`.

### Methods to add / remove elements
| Method | What it does |
|--------|--------------|
| `push()` | Adds elements at the **end** |
| `unshift()` | Adds elements at the **beginning** |
| `pop()` | Removes the **last** item |
| `shift()` | Removes the **first** item |
| `splice()` | Adds or removes elements at/from a specified index |

**splice syntax:** `array.splice(startIndex, deleteCount, item1, item2, …)`
- To **add** new items, keep `deleteCount = 0`.
- `startIndex` – where to start changing the array. Negative → counts from the end. Greater than the length → starts at the length.
- If you don't want to add items, just omit the item parameters.

![splice example](../assets/level-4-semester-1/week-03-05/img-007-007.png)

### Higher-order functions (array methods)
A **higher-order function** takes a function as an argument. The function passed in is a **callback function**.

| Method | Result |
|--------|--------|
| `map()` | Transforms → a **new array** |
| `filter()` | Filters → a **new array** |
| `reduce()` | Reduces to a **single value** |
| `forEach()` | Just loops – does **not** create a new array |

#### `map()` – creates a new array *(very important)*
Loops through each element, transforms it using the callback, and returns a **new array** of results. Does **not mutate** the original array.
```js
array.map(function (currentValue, index, arr) {  // index and arr are optional
  return newValue;
});

// Arrow function (most common)
array.map((element, index, arr) => newValue);
```
Examples:

![map example 1](../assets/level-4-semester-1/week-03-05/img-008-008.png)

![map example 2](../assets/level-4-semester-1/week-03-05/img-008-009.png)

Using an anonymous function (array of objects):

![map with anonymous function](../assets/level-4-semester-1/week-03-05/img-009-010.png)

#### `filter()` – creates a new array
Returns a new array with the elements that **satisfy a condition**. Doesn't change the original.
```js
array.filter(function (element, index, arr) {  // index and arr optional
  return condition;
});

// Arrow function (most common)
array.filter((element, index, arr) => condition);
```
On an array of numbers:

![filter on numbers](../assets/level-4-semester-1/week-03-05/img-009-011.png)

On an array of objects:

![filter on objects](../assets/level-4-semester-1/week-03-05/img-010-012.png)

![filter on objects – output](../assets/level-4-semester-1/week-03-05/img-010-013.png)

Another example:

![filter strings by length](../assets/level-4-semester-1/week-03-05/img-010-014.png)

#### `reduce()` – returns a single value
Executes a callback once for each element, resulting in **one output value**. Doesn't change the original array.
```js
array.reduce(function (accumulator, currentValue) { ... }, initialValue);
```
- `accumulator` – the accumulated result so far
- `currentValue` – the element being processed
- `initialValue` *(optional)* – starting value of the accumulator. If omitted, the first element is used and iteration starts from the second.

Summing array elements:

![reduce example](../assets/level-4-semester-1/week-03-05/img-011-015.png)

#### `forEach()` – doesn't create a new array
Only loops through the elements and performs something. If you want a new array you must create an empty one and `push` into it. (It does **not** return a new array like `map`/`filter`.)

![forEach syntax](../assets/level-4-semester-1/week-03-05/img-011-016.png)

![forEach example 1](../assets/level-4-semester-1/week-03-05/img-011-017.png)

![forEach example 2](../assets/level-4-semester-1/week-03-05/img-012-018.png)

Creating an empty array and pushing results into it:
```js
const items = [1, 29, 47];
const copy = [];
items.forEach(function (item) {
  copy.push(item * item);
});
console.log(copy); // [1, 841, 2209]
```

### Other useful array methods
- **`slice(start, end)`** – extracts a portion of an array or string *without modifying* the original. `end` is exclusive.
- **`includes(value)`** – checks if an array or string contains a value; returns `true`/`false`.
- **`indexOf(value)`** – returns the index of the first match, or `-1` if not found.

---

## Functions
Defined with the `function` keyword, parentheses with optional parameters, and a body in `{ }`.
```js
function functionName(parameter1, parameter2) {
  // function body
  return value;  // optional
}
```

### Two ways to define a function
**1. Function declaration** – has a name. **Hoisted**: it can be called *before* it's defined.

![function declaration](../assets/level-4-semester-1/week-03-05/img-012-019.png)

**2. Function expression (function reference)** – the function is assigned to a variable. **Not hoisted**: must be defined before it's called.

![function expression](../assets/level-4-semester-1/week-03-05/img-013-020.png)

**Anonymous function** – simply a function declared without a name; another term for a function expression. Usually not accessible after its creation.

### IIFE – Immediately Invoked Function Expression
A function that **runs as soon as it is defined** (a *self-executing anonymous function*). Use it when you want to run something once, get an output, and prevent the program from accidentally accessing it later.
```js
(function () {
  // code goes here
})();   // the () at the end calls it right away
```
```js
// 1. Basic IIFE
(function () {
  console.log("I run immediately!");
})();
// Output: I run immediately!

// 2. IIFE with parameters
(function (name) {
  console.log("Hello, " + name);
})("Alice");
// Output: Hello, Alice

// 3. IIFE with a return value
const result = (function (a, b) {
  return a + b;
})(5, 10);
console.log(result); // 15

// 4. Arrow function IIFE
(() => {
  console.log("Arrow IIFE!");
})();
// Output: Arrow IIFE!
```

### Arrow functions
A concise way of writing functions (function expressions) with an **implicit return**. **Not hoisted.**
```js
const functionName = (parameters) => {
  return value;
};
```
Short forms:
```js
// 1. Single parameter – parentheses optional
const greet = name => {
  return "Hello, " + name;
};

// 2. Single expression – braces and return optional
const greet = name => "Hello, " + name;

// 3. No parameters – empty parentheses required
const greet = () => "Hi there!";

// 4. Multiple parameters
const add = (a, b) => a + b;

// 5. Returning an object – wrap it in ()
const getUser = (name, age) => ({ name: name, age: age });
// Without (), JS thinks {} is a code block, not an object.

// With a code block (multiple lines) – must return explicitly
const multiply = (a, b) => {
  const result = a * b;
  return result;
};
```

### Callback functions
A function passed to another function to be called later.
```js
function doSomething(callback) {      // 'callback' is the PARAMETER (expects a function)
  console.log("Doing something...");
  callback();                         // call whatever function was passed in
}

function sayHi() {
  console.log("Hi!");
}

doSomething(sayHi);                   // sayHi is the ARGUMENT (an actual function)
```
- *Parameter slot* → callback parameter. *Argument passed* → callback function.
- The word "callback" describes the **role** of the function ("call this back later"), whether you look at the parameter or the argument side.

With an anonymous function:
```js
doSomething(function () {
  console.log("Hi!");
});   // the whole function() {...} is the argument
```
Callbacks are used extensively in **asynchronous programming** and **event handling**.

![callback example](../assets/level-4-semester-1/week-03-05/img-015-021.png)

**Returning functions** – functions can return other functions, enabling higher-order functions.

**Built-in functions** that take functions as arguments: `setTimeout`, `setInterval`, `addEventListener`.

![setTimeout example](../assets/level-4-semester-1/week-03-05/img-015-022.png)

---

## Loops

### `for` loop
Four parts: initialisation, condition, increment/decrement, and the code block.

![for loop syntax](../assets/level-4-semester-1/week-03-05/img-016-023.png)

- **Initialisation** – executed first; initialises the loop control variable.
- **Condition** – if `true` the loop continues; if `false` it terminates.
- **Increment/Decrement** – modifies the control variable after each iteration.

```js
// Print natural numbers ≤ 5
for (let i = 1; i <= 5; i++) {
  console.log(i);
}
// Output: 1 2 3 4 5
```

### `while` loop
Use when the number of iterations is **not predetermined**, or to keep looping until a condition is met.

![while loop syntax](../assets/level-4-semester-1/week-03-05/img-016-024.png)

```js
// Sum of the first 10 natural numbers
let sum = 0;
let i = 1;
while (i <= 10) {
  sum = sum + i;
  i++;
}
console.log(sum); // 55
```

### `do … while` loop
Like `while`, but the condition is checked **after** the body runs, so the code executes **at least once**.

![do while syntax](../assets/level-4-semester-1/week-03-05/img-017-025.png)

1. The code block in `do` runs first.
2. Then the `while` condition is evaluated.
3. If `true`, the loop repeats; otherwise it terminates.

![do while example – sum of first 10 numbers](../assets/level-4-semester-1/week-03-05/img-017-026.png)

How it works: starts with `count = 1` and `sum = 0`; each iteration adds to `sum` and `count++` increments the counter; the condition `count <= 10` is checked after the body.

### `forEach` loop
One of the array higher-order methods (see [Arrays](#arrays)).

### `for … of` loop
Iterates over **iterable objects** (arrays, strings, maps, sets) and returns each **element**.
> `for…of` only works on iterables.

![for of syntax](../assets/level-4-semester-1/week-03-05/img-017-027.png)

![for of example 1](../assets/level-4-semester-1/week-03-05/img-018-028.png)

![for of example 2](../assets/level-4-semester-1/week-03-05/img-018-029.png)

### `for … in` loop
Iterates over the **enumerable properties** of an object (including inherited ones). Returns the **index in an array** / the **key in an object** – usually used with objects. Gives access to both keys and values (`obj[key]`), so it's suitable for objects with varying property sets.

![for in syntax](../assets/level-4-semester-1/week-03-05/img-018-030.png)

![for in example 1](../assets/level-4-semester-1/week-03-05/img-019-031.png)

![for in example 2](../assets/level-4-semester-1/week-03-05/img-019-032.png)

---

## JavaScript features

### 1. Static typing vs dynamic typing
- **Static typing** (C, C++, Java) – data types of variables must be declared explicitly at **compile time**.
- **Dynamic typing** (JavaScript, Python) – no explicit type declaration; the engine **infers the type at run time** from the assigned value.

> In a dynamically typed language the script will run even if it has type errors, because checks happen at runtime. In a statically typed language, a script with errors won't compile until fixed.

### 2. The `Math` object
A built-in object with mathematical constants and functions.

**Constants**
| Constant | Meaning | Value |
|----------|---------|-------|
| `Math.PI` | Ratio of circumference to diameter | ≈ 3.14159 |
| `Math.E` | Euler's number | ≈ 2.71828 |
| `Math.LN2` | Natural log of 2 | ≈ 0.693 |
| `Math.LN10` | Natural log of 10 | ≈ 2.303 |
| `Math.LOG2E` | Base-2 log of E | ≈ 1.443 |
| `Math.LOG10E` | Base-10 log of E | ≈ 0.434 |

![Math.PI example](../assets/level-4-semester-1/week-03-05/img-020-033.png)

**Methods**
| Method | Description |
|--------|-------------|
| `Math.random()` | Random floating-point number in **[0, 1)** (0 inclusive, 1 exclusive) |
| `Math.abs(x)` | Absolute value |
| `Math.sqrt(x)` | Square root (one argument, returns a float) |
| `Math.pow(x, y)` | `x` raised to the power `y` |
| `Math.floor(x)` | Largest integer ≤ x (rounds **down**) |
| `Math.ceil(x)` | Smallest integer ≥ x (rounds **up**) |
| `Math.round(x)` | Nearest integer (fraction < 0.5 → down; ≥ 0.5 → up) |
| `Math.min(x1, x2, …)` | Smallest of the numbers (`Math.min()` with no arguments = `Infinity`) |
| `Math.max(x1, x2, …)` | Largest of the numbers (`Math.max()` with no arguments = `-Infinity`) |
| `Math.sin(x)` | Sine of an angle **in radians** |
| `Math.cos(x)`, `Math.tan(x)` | Cosine / tangent of an angle in radians |

![Math.round example](../assets/level-4-semester-1/week-03-05/img-021-034.png)

![Math.sin example](../assets/level-4-semester-1/week-03-05/img-021-035.png)

### 3. Garbage collector
Monitors memory allocation and determines when an allocated block of memory is no longer needed, then reclaims it. In JavaScript it runs periodically in the background, freeing memory that is no longer referenced by the program.

---

## APIs, DOM, BOM and Window object

**API (Application Programming Interface)** – a set of defined rules, protocols and tools that lets one software application interact with another.
- *Application* = any software or program
- *Programming* = done through code
- *Interface* = a boundary where two things meet and communicate

So an API is a programming boundary where two applications meet and talk to each other.

In the browser there are two common types:

| | Browser APIs | Web APIs |
|--|--------------|----------|
| What | Interfaces **built into the browser** | **External services** hosted on a server on the internet |
| Internet needed? | No – available automatically when JS runs in a browser | Yes – accessed via an **HTTP request** to a URL; they send back data (usually JSON) |
| Examples | `document.querySelector()` (DOM), `window.location.href` (BOM), `localStorage.setItem()` (Storage API), `navigator.geolocation` (Geolocation API), `setTimeout()` (Timer API) | A weather API, a movie API … |

The **DOM, BOM and Window object** are browser built-in APIs.

### Document Object Model (DOM)
A programming interface for web documents – a structured representation of the HTML document. It lets JavaScript interact with and manipulate the **content, structure and style** of the page dynamically.
```js
document.getElementById("title");
document.querySelector(".btn").style.color = "red";
```
The `document` object is the **entry point** into the DOM.

### Browser Object Model (BOM)
Represents everything **outside the document** – the browser environment itself (window, URL, history, screen …).
```js
window.location.href       // URL of the current page
window.history.back()      // go back a page
window.navigator.language  // user's language
```
Unlike the DOM, the BOM has **no official standard** – it's informally agreed upon across browsers.

In simple terms, the BOM is used to interact with the browser. The browser has the **window** object as its root object. Since `window` is the global object, most of its properties and methods can be used without writing `window.` (e.g. `alert()`, `confirm()`).

### Window object
The **global object + container** (holds everything in the browser). Represents the browser window containing both the DOM and BOM. In client-side JS it provides access to browser-related functionality.

![window object tree](../assets/level-4-semester-1/week-03-05/img-023-036.png)

> The Window object is itself part of the browser's API surface. Our JavaScript doesn't care about these details; the browser hands them to us automatically.

---

## Accessing HTML DOM elements
**Classic methods**
- `getElementById("id")`
- `getElementsByClassName("class")`
- `getElementsByTagName("tag")`

**Selectors**
- `querySelector(selector)` – returns the **first** matching element, or `null` if none.
- `querySelectorAll(selector)` – returns a static **NodeList** of all matches (empty if none).

The selector can be a tag name (`"p"`), class (`".class"`) or id (`"#id"`).

## Modifying HTML DOM elements
Properties to read/change content:

**Include child elements (like `<b>`, `<span>`, `<u>`):**
1. **`innerHTML`** – all the HTML inside an element (children, tags and text). *"What's inside the box."*
2. **`outerHTML`** – the entire HTML of the element itself, including its opening/closing tags plus everything inside. *"The box itself plus what's inside."*

**Text only:**
3. **`innerText`** – only the text that is **visible** on the page, after CSS rules like `display:none` / `visibility:hidden` are applied. *"What the user sees."*
4. **`textContent`** – all the text inside the element, **visible or hidden**, regardless of CSS. *"What's really written in the HTML."*

**Creating and adding elements**
- `createElement()` – creates an element.
- `appendChild()` – adds a node to the **end** of the list of children of a parent node.

### `insertAdjacentElement()`
Inserts an element relative to a target element, in one of four positions:
- `beforebegin` – before the target element itself
- `afterbegin` – inside the target, before its first child
- `beforeend` – inside the target, after its last child
- `afterend` – after the target element itself

### Changing CSS from JavaScript
**1. The `style` property** – access and modify individual CSS properties of an element.

![style syntax](../assets/level-4-semester-1/week-03-05/img-024-037.png)

![style example](../assets/level-4-semester-1/week-03-05/img-024-038.png)

**2. The `cssText` property** – like `style`, but you can handle **multiple CSS properties in a single string**.

![cssText syntax](../assets/level-4-semester-1/week-03-05/img-024-039.png)

![cssText example](../assets/level-4-semester-1/week-03-05/img-025-040.png)

### Attribute methods
- **`setAttribute()`** – adds a new attribute or updates an existing one.

  ![setAttribute](../assets/level-4-semester-1/week-03-05/img-025-041.png)
- **`getAttribute()`** – retrieves the value of a specified attribute.

  ![getAttribute](../assets/level-4-semester-1/week-03-05/img-025-042.png)

### `classList` vs `className`
**`className`** – a **string** representing the `class` attribute. Straightforward way to get/set all classes (add, remove, replace).

![className example](../assets/level-4-semester-1/week-03-05/img-026-043.png)

**`classList`** – read-only property returning a **live `DOMTokenList`** (behaves like an array of strings, each a class). Has methods to manipulate classes without touching the `className` string:

| Method | Description |
|--------|-------------|
| `add(class1, class2, …)` | Adds one or more classes |
| `remove(class1, class2, …)` | Removes one or more classes |
| `toggle(class, force)` | If the class exists it's removed, otherwise added. Optional `force` = `true` forces add / `false` forces remove |
| `contains(class)` | Returns `true` if the class exists on the element |

![classList example](../assets/level-4-semester-1/week-03-05/img-027-044.png)

![classList methods](../assets/level-4-semester-1/week-03-05/img-027-045.png)

---

## Event handling in JS
An **event** is a signal that something has happened – triggered by user actions or system notifications. In JS, events are **objects** containing information about the event and its context.

An **event handler** is the function that runs when the event occurs.
```js
function handleClick() {
  console.log("Clicked!");
}
// handleClick is the event handler – a callback passed to addEventListener
```

### Types of events
| Category | Events |
|----------|--------|
| **Mouse** | `click` (user clicks an element) · `mouseover` (pointer moves onto an element) · `mouseout` (pointer moves out) · `mousemove` (pointer moves over an element) |
| **Keyboard** | `keydown` (key pressed down) · `keyup` (key released) · `keypress` (key pressed then released – *deprecated, prefer `keydown`*) |
| **Form** | `submit` (form submitted) · `change` (value of input/textarea/select changes) · `input` (input element gets user input) |
| **Window** | `load` (all resources finished loading) · `resize` (window size changes) · `scroll` (document view scrolled) |
| **Media** | `play` (audio/video started or resumed) · `pause` (paused) |
| **Drag & drop** | `dragstart` (user starts dragging) · `dragend` (user finishes dragging) |

### Event listeners
An **event listener** waits for a specific event and then executes the associated callback function. Used for clicks, mouse movements, keyboard input, state changes.

> **Analogy:** the *listener* is the security guard standing at the door, watching for something to happen. The *handler* is the action taken when something happens.
>
> **EventListener = Event + EventHandler.**

```js
button.addEventListener('click', handleClick);
// 'click'       → the event
// handleClick   → callback / event handler
// addEventListener → the listener mechanism
```

#### `addEventListener()`
```js
element.addEventListener(event, callback, options);
```
- `element` – the HTML element the listener is attached to
- `event` – a string: `"click"`, `"mouseover"`, `"keydown"` …
- `callback` – the function executed when the event occurs (the event handler)
- `options` *(optional)* – an object with characteristics such as `once`, `capture`

![addEventListener example](../assets/level-4-semester-1/week-03-05/img-030-046.png)

> The `"click"` event can call your function whenever it's triggered. You're hooking your code into the browser's event system, and the browser invokes it at the right time.

More examples – adding a listener to many elements, and a form submit event:

![querySelectorAll + addEventListener](../assets/level-4-semester-1/week-03-05/img-030-047.png)

![form submit event](../assets/level-4-semester-1/week-03-05/img-030-048.png)

#### `removeEventListener()`
The opposite of `addEventListener()` – removes a previously attached listener. Important to manage handlers no longer needed (prevents memory leaks, optimises performance).
```js
element.removeEventListener(event, callbackFunction, options);
```
- the `callbackFunction` must be the **same function reference** that was added
- `options` should match those passed to `addEventListener()`

### Phases of events
1. **Capturing phase** – the event travels down the DOM looking for the target element.
2. **Target phase** – the event reaches the element where it was originally triggered.
3. **Bubbling phase** – after the target phase, the event **bubbles up** through the ancestors.

> You can't explicitly add listeners in the target phase – only in the capturing or bubbling phase.

### The event object
A built-in object, automatically passed to the event handler, containing information about the event: its `type`, the `target` element, mouse coordinates (`clientX`, `clientY`), keys pressed, etc.

To **prevent the default behaviour** (e.g. a form refreshing the page, a link navigating) call `event.preventDefault()`.

![event object example](../assets/level-4-semester-1/week-03-05/img-031-049.png)
When the button is clicked, the event object is passed to the handler and we log `type`, `target`, `clientX` and `clientY`.

![preventDefault example](../assets/level-4-semester-1/week-03-05/img-032-050.png)
When the link is clicked, `preventDefault()` stops the default behaviour.

---

## Asynchronous JavaScript
JavaScript is **single-threaded** – one request is executed at a time; the next isn't touched until the first finishes. This means JS is a **synchronous** language by default.

The **Event Loop** is the mechanism that lets the runtime (browser or Node.js) handle asynchronous operations in a **non-blocking** way while JS stays single-threaded (I/O, timers, events).

**Synchronous vs asynchronous** (execution order and waiting behaviour):
- **Synchronous** – tasks run one after another; each must finish before the next starts (*blocking*).
  ```js
  console.log("Start");
  let data = getData();   // takes 5 seconds – everything is blocked
  console.log(data);
  console.log("End");
  ```
- **Asynchronous** – a task can start and the program does **not** wait for it (*non-blocking*).
  ```js
  console.log("Start");
  fetch("https://api.example.com/data")
    .then(res => res.json())
    .then(data => console.log(data));
  console.log("End");
  // Output: Start, End, (data comes later)
  ```

### How does the event loop work?
Three parts:
1. **Call stack** – each function call pushes a frame onto the stack. JS executes synchronously, one operation at a time.
2. **Web APIs (the browser)** – provides the environment, including the JS engine (e.g. V8 in Chrome) and APIs like DOM and timers.
3. **Task queue** (callback / message queue) – where async tasks wait to run once the call stack is empty (DOM events, network requests, timers such as `setTimeout()`, `setInterval()`).

`fetch`, `setTimeout`, `setInterval` are **Web APIs** – built-in browser functions.

### Ways to write async code
1. **Callbacks** (old)
2. **Promises**
3. **Async/await** (modern, clean)

> All three use the event loop, but are scheduled in **different queues with different priorities**.

**Async is used for:** API requests (AJAX/fetch), reading files, timers, database calls.

### `setTimeout()` – the traditional way (callbacks)
A built-in **browser function (Web API, not a JS language feature)** that schedules a function after a delay in milliseconds. It isn't a callback itself – it *accepts* a callback and schedules it asynchronously.

```js
setTimeout(() => { console.log("Hello"); }, 1000);
```
`setTimeout` registers a timer; `() => console.log("Hello")` is the callback. After 1 second the callback goes to the queue and the event loop runs it when the call stack is empty.

- **callback** = a general concept (a function passed into another function)
- **setTimeout** = one of the APIs that uses callbacks

Syntax: `setTimeout(function, delay);` – `delay` in milliseconds (1 second = 1000 ms).

![setTimeout – simple delay](../assets/level-4-semester-1/week-03-05/img-034-051.png)

![setTimeout – passing arguments](../assets/level-4-semester-1/week-03-05/img-034-052.png)

![setTimeout – anonymous function](../assets/level-4-semester-1/week-03-05/img-034-053.png)

**Key points**
- **Asynchronous:** the browser won't wait for the function inside to run; it continues executing other code.
- **Return value:** a numeric **timer ID**, which can be passed to `clearTimeout()` to cancel the scheduled execution.

![clearTimeout](../assets/level-4-semester-1/week-03-05/img-035-054.png)

### 1. Callbacks (e.g. `setTimeout`) – *Macrotask queue*
Functions passed as arguments to other functions and invoked after a task completes or when an event occurs – enabling non-blocking behaviour and modular code.

Example 1 – asynchronous callback:

![async callback](../assets/level-4-semester-1/week-03-05/img-035-055.png)

Example 2 – event handling with callbacks:

![event callback](../assets/level-4-semester-1/week-03-05/img-035-056.png)

Example 3 – higher-order function:

![higher-order function](../assets/level-4-semester-1/week-03-05/img-036-057.png)

`higherOrderFunction()` accepts a callback; when called with `callbackFunction`, the callback runs inside it.

### 2. Promises – *Microtask queue (higher priority)*
A **Promise** is an object representing the eventual completion or failure of an asynchronous operation and its resulting value. It lets us write async code in a more sequential, readable way.

**Three states**
- **Pending** – initial state; neither fulfilled nor rejected
- **Fulfilled** – the operation completed successfully
- **Rejected** – the operation failed

A promise **cannot change state** once fulfilled or rejected.

**Creating a promise**
```js
const myPromise = new Promise((resolve, reject) => {
  let success = true; // simulate some async operation

  if (success) {
    resolve("Task completed successfully");
  } else {
    reject("Task failed");
  }
});
```
- `new Promise(...)` creates a Promise object.
- The function passed in is the **executor**; it receives `resolve` and `reject`.
- `resolve(value)` → promise becomes *fulfilled*; `value` is passed to `.then()`.
- `reject(error)` → promise becomes *rejected*; `error` is passed to `.catch()`.

**Using promises**

**a) `.then()` and `.catch()`** – `.then()` runs when fulfilled, `.catch()` when rejected.

*Chaining promises:*

![promise chaining](../assets/level-4-semester-1/week-03-05/img-037-058.png)

- Each `.then()` receives the result of the previous step.
- Errors anywhere in the chain go to the nearest `.catch()`.

*`Promise.all()`* – waits for multiple promises at once. Returns a single promise that resolves when **all** input promises resolve, or rejects if **any** rejects.

![Promise.all](../assets/level-4-semester-1/week-03-05/img-037-059.png)

**b) `async` / `await`** (modern style) – more concise and readable; asynchronous code looks synchronous.

![async await](../assets/level-4-semester-1/week-03-05/img-037-060.png)

- `await` pauses execution until the promise settles.
- Under the hood, `await` is syntactic sugar for `.then()`.

### Execution priority
When the call stack is empty:
1. Execute **all microtasks** (Promises, async/await)
2. Then execute **one macrotask** (`setTimeout`, callbacks)

---

## Fetch API and AJAX

**AJAX** (Asynchronous JavaScript and XML) – techniques that let web pages fetch data asynchronously from a server **without reloading** the entire page. It's the old, traditional way to make HTTP requests; its drawback is that it's callback-based (messy). The **Fetch API** is the modern replacement.

**Why Fetch is better**
- Promise-based (cleaner than callbacks)
- Built into browsers (no library needed)
- Works great with async/await

### API (Application Programming Interface)
An intermediary that facilitates the exchange of data and functionality between software components – a set of rules defining how applications communicate. APIs are a cornerstone of modern web development: they let JS developers access external data, integrate third-party services, automate workflows and enhance user experience.

**CRUD** and HTTP methods (the use case is in PHP too):
| Operation | HTTP method |
|-----------|-------------|
| **C**reate | `POST` |
| **R**ead | `GET` |
| **U**pdate | `PUT` |
| **D**elete | `DELETE` |

An API is simply a medium to fetch or send data between interfaces. It provides a URL that points at structured data – usually JSON.

### The `fetch()` method
`fetch()` loads data from APIs. It's promise-based: it doesn't give the data immediately – it gives a **promise** ("I don't have the result yet, but I promise I'll give it when it's ready").
```js
const data = fetch("https://jsonplaceholder.typicode.com/users");
console.log(data);
// Promise { <pending> }   ← not the actual users list
```
JS doesn't wait for the network request, so it moves on to `console.log(data)` immediately.

**Promise states:** *Pending* (still waiting) · *Fulfilled/resolved* (got the value) · *Rejected* (couldn't get the value).

A promise provides `.then(...)` for a successful result and `.catch(...)` for failure. So we use Promises – `.then()` or **async/await**. **Async/await is the most preferred**; we focus on it.

### Fetch with async/await – *most preferred*
Makes code simpler; it looks like normal synchronous code.
- **`async`** – defines an async function, which **returns a promise**. Lets the function use `await`.
- **`await`** – pauses the async function until a promise is settled (resolved or rejected) and gives the result, which can be assigned to a variable.

![fetch with async/await](../assets/level-4-semester-1/week-03-05/img-039-061.png)
*Don't forget to call the function: `getDogs()`.*

### Handling the status code of the response
![fetch status codes](../assets/level-4-semester-1/week-03-05/img-040-062.png)

- An HTTP **status code** is a server's response to a browser's request.
- The server responds with a **three-digit code** and a **status text**.
- A successful response has status code **200** and status text **OK**.
- A server error gives status code **500**.
- If the requested resource does not exist, the status code is **404** and the status text is **Not Found**. *(The slide printed "400" here; the correct "not found" code is 404 – 400 means "Bad Request".)*
- **Task:** explore more on status codes.

---

## JSON (JavaScript Object Notation)
A **text format** for storing and transporting data between systems (usually client and server). Self-describing and easy to understand; often used when data is sent from a server to a web page.

**Two main forms** (JSON requires **double quotes** around keys):

1. **Objects** (key-value pairs)
```json
{
  "name": "Sulav",
  "age": 21
}
```
2. **Arrays** (ordered lists)
```json
[
  { "name": "Ram", "age": 20 },
  { "name": "Shyam", "age": 22 }
]
```

**JSON syntax**
- Data is in key/value pairs
- Data is separated by commas
- Curly braces hold objects
- Square brackets hold arrays

**Supported data types:** string, number, boolean, null, object, array.

> JSON is **text-based** – it is not a programming object itself.

```json
{
  "String": "Hi",
  "number": 2.5,
  "boolean": true,
  "null": null,
  "object": { "name": "Sulav", "age": 24 },
  "array": ["Hello", 5, false, null, { "key": "value", "number": 6 }],
  "arrayOfObjects": [
    { "name": "Jerry", "age": 28 },
    { "name": "Sally", "age": 26 }
  ]
}
```

**Why JSON over XML/YAML (alternatives)?**
- JSON syntax is almost identical to the code for creating JS objects, so JS can easily convert JSON into JS objects.
- Since it's text only, it can easily be sent between computers and used by any programming language.
- JS has a built-in function to convert JSON strings → JS objects: **`JSON.parse()`**
- and one to convert an object → JSON string: **`JSON.stringify()`**

### Accessing JSON data
First convert the JSON **string** to a JS object with `JSON.parse()`, then use dot notation.
```js
let jsonData = '{ "name": "Ram Sharma", "age": 18, "city": "Kathmandu" }';  // a JSON string
let user = JSON.parse(jsonData);

console.log(user.name);  // Ram Sharma
console.log(user.age);   // 18
```
> The original slide example passed a JS object literal to `JSON.parse()`. `JSON.parse()` needs a **string** (as above) – passing an object would throw an error.

### JS objects vs JSON
| JSON | JS object |
|------|-----------|
| Keys must be in **double quotes** | Keys can be without quotes |
| Cannot contain **functions** | Can contain functions (called methods) |
| Can be created and used by **other programming languages** | Can only be used in JS |

---

## Error handling in JS
Essential for robust, reliable applications: helps identify issues in development, improves maintainability, and prevents crashes.

**Common types of errors**
- **Syntax errors** – mistakes in the syntax; the code can't execute.
- **Runtime errors** – occur while running due to invalid operations, undefined variables or unexpected input.
- **Logic errors** – no error is thrown but the result is wrong due to flawed logic or assumptions.

### Techniques
**1. `try … catch`** – handles exceptions thrown inside the `try` block; the error object is available in `catch`.

![try catch](../assets/level-4-semester-1/week-03-05/img-042-063.png)

**2. Handling specific errors** – multiple `catch` blocks. The first catches a specific `TypeError`; the second handles any other error.

![specific errors](../assets/level-4-semester-1/week-03-05/img-043-064.png)

**3. `try … catch … finally`** – `finally` runs **regardless** of whether an error occurred.

![finally](../assets/level-4-semester-1/week-03-05/img-043-065.png)

**4. Async/await error handling** – use `try … catch`.

![async await try catch](../assets/level-4-semester-1/week-03-05/img-043-066.png)

**5. The `.catch()` method** – promises have a `.catch()` for errors.

![promise catch](../assets/level-4-semester-1/week-03-05/img-043-067.png)

- `.then()` handles the **resolved** state.
- `.catch()` handles the **rejected** state or any error during promise resolution.
- `.catch()` gives cleaner, more concise handling, especially for promise chains.

> Both `try…catch` and `.catch()` handle errors; which to use depends on the use case and coding style.

---

## Advanced JavaScript

### Debouncing
A method to **limit the rate at which a function executes**. Delay the function call until a certain period has passed **without the event being triggered again**. If the event fires within that period, the timer resets and execution is postponed.

Useful when events fire in rapid succession. Example: an **autocomplete/search box**. Without debouncing, every keystroke could start a new server request (overwhelming the server, poor UX). With debouncing, the request is made only after the user **pauses typing** (e.g. for 300 ms).

**Example 1 – the `debounce` helper**

![debounce function](../assets/level-4-semester-1/week-03-05/img-044-068.png)

`debounce` takes the function to debounce (`func`) and a delay in ms (`delay`). It returns a new function that wraps `func`. Each time the returned function is called, it clears any previous timeout with `clearTimeout(timeoutId)`, then sets a new `setTimeout` to run `func` after `delay`. If it is called again before the timeout expires, the previous timeout is cleared and a new one set.

**Example 2 – using it on a search input**

![debounce usage](../assets/level-4-semester-1/week-03-05/img-045-069.png)

We get the search input, create a debounced version of `fetchSearchSuggestions` and attach it to the `input` event. While the user keeps typing, the timer keeps resetting; only when they stop for 300 ms does `fetchSearchSuggestions` run with the latest input value.

**Benefits:** fewer unnecessary computations/requests, better responsiveness and user experience.

### Performance optimisation techniques
1. Code splitting
2. Lazy loading
3. Memoization
4. Code optimisation

### Browser storage in JS
**1. `localStorage`** – simple key-value storage that **persists** even after the browser is closed, until explicitly removed or cleared.
> Ideal for small amounts of data (typically up to ~5 MB): user preferences, settings. *(The slide also mentions authentication tokens – see the security note in the Week 10 notes.)*

![localStorage methods](../assets/level-4-semester-1/week-03-05/img-046-070.png)

**2. `sessionStorage`** – like `localStorage`, but scoped to the **current tab/window**; cleared when the tab or window is closed.
> Useful for temporary data: form data, navigation state, session-specific settings.

![sessionStorage methods](../assets/level-4-semester-1/week-03-05/img-046-071.png)

### Web APIs in JS
Sets of rules and protocols that let different software communicate. In web development they provide a standardised interface to browser features and services.

**Types of Web APIs**
- **Geolocation API** – access the user's geographical location (latitude, longitude, altitude); enables location-based services and maps.
- **Canvas and WebGL APIs** – dynamic rendering of graphics and animations; low-level drawing of shapes, images and animation.
- **Web Storage APIs** – `localStorage` / `sessionStorage`; persist preferences, settings and state.
- **HTTP APIs** – communication between web clients and servers (GET, POST, PUT, DELETE requests and responses).
- **Web Audio API** – create and manipulate audio: playback, synthesis, spatial audio effects.

#### Geolocation API
Lets web applications access the user's geographical location – for maps, nearby businesses, location-aware content.

Syntax:

![geolocation syntax](../assets/level-4-semester-1/week-03-05/img-047-072.png)

Example:

![geolocation example](../assets/level-4-semester-1/week-03-05/img-048-073.png)

> The browser will prompt the user for **permission**. They can allow or deny, and revoke it later in browser settings.

**In conclusion:** Web APIs are the backbone of modern web development – manipulating the DOM, making HTTP requests, accessing device features.

---

## Fetch data from an API and manipulate the DOM
A mini-project from the slides using the free **Dog CEO API** – a "give me a dog image" button, plus a form that fetches a random image for a typed breed.

**HTML structure** (the slide loads several script files, `script1.js` … `script5.js`, one per exercise):

![HTML structure of the dog image app](../assets/level-4-semester-1/week-03-05/img-049-074.png)

**JS – button fetches a random dog image and adds it to the page:**

![fetch random dog image](../assets/level-4-semester-1/week-03-05/img-049-075.png)

**JS – form: fetch a dog image by breed typed in the input:**

![fetch dog image by breed](../assets/level-4-semester-1/week-03-05/img-050-076.png)

> Tip from the slides: **Ctrl + Shift + R** does a hard refresh (clears the cache) – use it if the page doesn't update.
