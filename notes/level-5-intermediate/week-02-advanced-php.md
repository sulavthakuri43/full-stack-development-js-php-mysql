# Week 2 – Advanced PHP

> **Level 5 · Semester 1 · 5CS045 Full Stack Web Development**
> Arrays, array functions, functions, libraries and file structure.

> 🔁 **Recap from Level 4:** variables, data types, loops, indexed/associative/multidimensional arrays and basic functions were covered in [Level 4 – Week 6 (PHP basics)](../level-4-semester-1/week-06-php-basics.md). This file keeps only a short recap and focuses on the new material: **array functions, callbacks, scope/types, libraries and file structure**.

## Contents
1. [Where PHP fits](#1-where-php-fits)
2. [Quick recap](#2-quick-recap)
3. [Arrays – choosing the right one](#3-arrays--choosing-the-right-one)
4. [Built-in array functions](#4-built-in-array-functions)
5. [Writing your own functions](#5-writing-your-own-functions)
6. [Libraries, include and require](#6-libraries-include-and-require)
7. [Case study: online shop](#7-case-study-an-online-shop)
8. [Putting it together](#8-putting-it-together)

---

## 1. Where PHP fits
PHP (*PHP: Hypertext Preprocessor*) is an open-source **server-side** scripting language. It runs on the server and usually produces HTML. It powers WordPress and Drupal; **Laravel** is a popular PHP framework. PHP 8 adds stricter typing and modern object-oriented features.

Flow: browser asks for `shop.php` → server runs the PHP code → PHP produces plain HTML → browser shows the HTML. *The visitor never sees your PHP source.*

**Running it yourself (added)**
```bash
php -S localhost:8000
```
Run inside your project folder, then open `http://localhost:8000`. Needs PHP installed (XAMPP also works). **Double-clicking a `.php` file does not run it.**

## 2. Quick recap
```php
<?php
$name = "Notebook";   // string – variables start with $, PHP is loosely typed
$price = 350;         // integer (a number with decimals is a float / double)
$inStock = true;      // boolean
echo "$name costs Rs. $price";   // double quotes replace variables; single quotes do not
// Output: Notebook costs Rs. 350
```
- `.` joins strings: `"Rs. " . $price`
- `===` compares **value and type** – prefer it to `==`.

```php
<?php
$stock = 3;
if ($stock > 0) { echo "In stock\n"; } else { echo "Sold out\n"; }
for ($i = 1; $i <= 3; $i++) { echo $i . " "; }
// Output: In stock / 1 2 3
```
`if / else` picks one block (add `elseif` for more cases) · `\n` is a new line in output (in HTML use `<br>`) · use `for` when you know the count, `while` when you don't.

## 3. Arrays – choosing the right one
**Why arrays?** With one variable per fact, 50 products need 100 variables and you can't loop, search or count them. An array holds many values under one name. Database rows also reach PHP in array form.

| Type | Accessed by | Good for |
|------|-------------|----------|
| Indexed | Number position (0, 1, 2…) | Simple lists: fruits, colours, tags |
| Associative | Named key | One record: name, price, stock |
| Multidimensional | Index, then key | Many records: a catalogue |

```php
<?php
// Indexed
$fruits = ["Apple", "Mango", "Orange"];
echo $fruits[0] . "\n";            // Apple  (indexes start at 0)
$fruits[] = "Banana";              // empty brackets append to the end
$fruits[1] = "Papaya";             // assigning to an existing index replaces it
echo count($fruits) . "\n";        // 4
echo implode(", ", $fruits);       // Apple, Papaya, Orange, Banana
```
```php
<?php
// Associative
$product = ["name" => "Momo", "price" => 180, "stock" => 12];
echo $product["name"] . "\n";             // Momo
$product["price"] = 200;                  // change a value (or add a new key)
echo $product["colour"] ?? "no colour";   // ?? gives a fallback if the key doesn't exist
```
```php
<?php
// Multidimensional = array of associative arrays (the usual shape of database results)
$products = [
    ["name"=>"Momo",     "price"=>180, "stock"=>12],
    ["name"=>"Chowmein", "price"=>160, "stock"=>0],
    ["name"=>"Pizza",    "price"=>450, "stock"=>5]
];
echo $products[0]["price"] . "\n";        // 180 – record 0, then its price
foreach ($products as $product) {
    echo $product["name"] . " - Rs. " . $product["price"] . "\n";
}
```
> **Choose the right one:** simple sequence → indexed · named properties → associative · many records → array of associative arrays.

## 4. Built-in array functions

### 4.1 What is a callback?
A **callback** is a function you hand to another function, which calls it for you. PHP has a short **arrow function**: `fn($x) => expression` (returns the expression automatically).
```php
<?php
function double($x) { return $x * 2; }   // normal named function
$short = fn($x) => $x * 2;                // same logic as an arrow function
echo double(5) . " " . $short(5);         // 10 10
```
**Filter selects, map transforms, reduce combines:** products (3 records) → `filter` (keep some) → `map` (change each) → `reduce` (one value).

### 4.2 `array_filter` – select
```php
<?php
$available = array_filter(
    $products,                                  // 1) the array
    fn($product) => $product["stock"] > 0       // 2) the test – true keeps the item
);
foreach ($available as $key => $p) {
    echo $key . ": " . $p["name"] . "\n";
}
// 0: Momo
// 2: Pizza
```
Builds a **new** array; the original is unchanged.
> ⚠️ **Keys are preserved:** the result has keys 0 and 2, so `$available[1]` doesn't exist. Use `array_values($available)` to renumber from 0.

### 4.3 `array_map` – transform
```php
<?php
$prices = array_map(
    fn($product) => $product["price"] * 1.13,   // each price + 13% (Nepal's VAT)
    $products
);
print_r($prices);   // [0] => 203.4  [1] => 180.8  [2] => 508.5
```
> **Argument order differs:** `array_map($callback, $array)` but `array_filter($array, $callback)`.
`print_r` prints an array in readable form – useful for debugging.

### 4.4 `array_reduce` – combine
```php
<?php
$total = array_reduce(
    $products,
    fn($sum, $product) => $sum + $product["price"],   // $sum = accumulator (result so far)
    0                                                 // starting value of $sum
);
echo "Total: Rs. " . $total;   // Total: Rs. 790
```
| Step | `$sum` before | Price added | `$sum` after |
|------|---------------|-------------|--------------|
| 1 | 0 | 180 | 180 |
| 2 | 180 | 160 | 340 |
| 3 | 340 | 450 | 790 |

> **Two slips in the slides:** (1) slide 18 says `array_reduce` returns a string – it returns whatever single value your callback builds (here a number). (2) Slide 21 shows `892.7`, but its code gives `790`; 892.7 is 790 × 1.13 (total with 13% added).

### 4.5 `array_reverse` and other helpers
```php
<?php
$items = ["Notebook", "Pen", "Marker"];
echo implode(", ", array_reverse($items));   // Marker, Pen, Notebook (a reversed copy)
```
| Job | Function |
|-----|----------|
| Count items | `count($a)` |
| Join two arrays | `array_merge($a, $b)` |
| Only keys / only values | `array_keys($a)` / `array_values($a)` |
| Copy part | `array_slice($a, 0, 3)` |
| First / last key | `array_key_first($a)` / `array_key_last($a)` |
| Remove duplicates | `array_unique($a)` |
| Add up numbers | `array_sum($a)` |
| Array to string | `implode(", ", $a)` |

## 5. Writing your own functions
A function is a named, reusable block: define once, call many times. **Parameters** carry information in; **`return`** sends a value back.
```php
<?php
function greetCustomer($name) {
    echo "Namaste, $name!\n";            // prints directly; returns nothing
}
function addTax($price, $rate = 0.13) {  // $rate = 0.13 is a default value
    return $price * (1 + $rate);         // caller decides what to do with the result
}
greetCustomer("Sita");        // Namaste, Sita!   ("Sita" is an argument)
echo addTax(350) . "\n";      // 395.5
echo addTax(350, 0.10);       // 385
```
| Question | `echo` | `return` |
|----------|--------|----------|
| Effect | Shows text | Hands a value back to the caller |
| Reusable in a calculation? | No | Yes |
| Ends the function? | No | Yes |

### Scope and types (added)
A function **cannot see outside variables by default** – pass them in. `float` and `: float` declare the types going in and out.
```php
<?php
$rate = 0.13;
function tax(float $price, float $rate): float {
    return $price * $rate;
}
echo tax(100, $rate);   // 13
```

## 6. Libraries, include and require

### 6.1 Function libraries
A **library** is a normal PHP file holding related functions. Pages load it instead of redefining the functions.
```php
<?php // functions.php
function formatPrice($price) {
    return "Rs. " . number_format($price, 2);   // two decimals
}
function isAvailable($stock) {
    return $stock > 0;
}
```
```php
<?php // index.php
require_once "functions.php";   // load the library once, before use
echo formatPrice(180);          // Rs. 180.00
```

| Statement | If the file is missing | If already loaded | Use for |
|-----------|------------------------|-------------------|---------|
| `include` | Warning; script continues | Loads again | Optional parts (an advert) |
| `require` | **Fatal error**; script stops | Loads again | Essential parts |
| `include_once` | Warning; continues | **Skips** | Optional, load once |
| `require_once` | **Fatal error**; stops | **Skips** | **Libraries and config** |

Loading a function file twice causes a *"cannot redeclare function"* fatal error – the `_once` versions prevent that.

### 6.2 A clean structure: config → functions → page
`config.php` (settings, constants) → `functions.php` (reusable logic) → `index.php` (use logic, print HTML). *Load what you depend on before using it.*

```
shop/
  includes/
    config.php
    functions.php
    header.php
    footer.php
  index.php
```
```php
<?php // includes/config.php
define("SITE_NAME", "Momo House");   // define creates a constant – a value that cannot change
```
```php
<?php // index.php
require_once __DIR__ . "/includes/config.php";      // __DIR__ = folder of the current file,
require_once __DIR__ . "/includes/functions.php";   // so the path works from anywhere
$product = ["name" => "<Momo>", "price" => 180];    // sample data (later from the database)
?>
<h1><?= SITE_NAME ?></h1>
<p><?= htmlspecialchars($product["name"]) ?>:
   <?= formatPrice($product["price"]) ?></p>
```
- `<?= ... ?>` is short for `<?php echo ... ?>`.
- `htmlspecialchars` turns `<` and `>` into harmless text – use it whenever you print data a user could have typed; it prevents script injection (**XSS**).

## 7. Case study: an online shop
The lecture uses **Order.com.np**, a Kathmandu e-commerce platform built with Laravel (PHP) and MySQL.

| Shop need | Tool |
|-----------|------|
| Products and orders | Structured (multidimensional) arrays |
| Show matching items | `array_filter` |
| Change data for display | `array_map` |
| Cart total | `array_reduce` |
| Logic reused across pages | Functions and libraries |

## 8. Putting it together
```php
<?php
$inStock = array_filter($products, fn($p) => $p["stock"] > 0);          // keep only available
$names   = array_map(fn($p) => $p["name"], $inStock);                   // pull out the names
$value   = array_reduce(
    $inStock,
    fn($sum, $p) => $sum + $p["price"] * $p["stock"],                   // price × stock
    0
);
echo implode(", ", $names) . "\n";      // Momo, Pizza
echo "Stock value: Rs. " . $value;      // Stock value: Rs. 4410
```

### Common mistakes
| Mistake | Fix |
|---------|-----|
| Forgetting `$` or `;` | Read the line number in the error, and check the line above it |
| Using `$a[3]` in a 3-item list | Indexes run from 0 to 2 |
| Swapping argument order | `array_filter($array, $fn)` but `array_map($fn, $array)` |
| `echo` on a whole array | Use `print_r` or `implode` |
| `echo` where `return` is needed | Return values from logic functions |
