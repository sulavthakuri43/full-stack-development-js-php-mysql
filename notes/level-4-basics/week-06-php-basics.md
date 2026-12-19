# Week 6 – PHP Basics and Form Handling

> **Level 4 · Semester 1 · Full Stack Development**

## Contents
- [Form submission in PHP](#form-submission-in-php)
- [isset() and the null coalescing operator](#isset-and-the-null-coalescing-operator)
- [GET vs POST](#get-vs-post)
- [Form validation and security](#form-validation-and-security)
- [Superglobals](#superglobals)
- [htmlspecialchars()](#htmlspecialchars)
- [empty() and request-method checks](#empty-and-request-method-checks)
- [PHP basics: variables, data types](#php-basics)
- [Decision making and loops](#decision-making-and-loops)
- [Arrays](#php-arrays)
- [Functions and built-ins](#php-functions)
- [Prime numbers: flag vs function](#example-prime-numbers-between-1-and-100)

---

## Form submission in PHP
For a dropdown, use a `<label>`, then a `<select>` with `<option>` tags inside it (instead of an `<input>`).

- `name="username"` captures the text entered in the username field.
- `name="car"` captures the selected car option from the dropdown.
- The `name` serves as the **key** in the key-value pair of data sent when the form is submitted.
- `for` (on `<label>`) must match `id` (on the input).
- `action` specifies where the form data is sent.

### Using the GET method
**index.php**
```php
<!-- Using GET method -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Submission</title>
</head>
<body>
    <form action="process.php" method="GET">
        <label for="name">Username: </label>
        <input type="text" id="name" name="username" placeholder="Enter your name"> <br>

        <label for="cars">Select Car: </label>
        <select name="car" id="cars">
            <option value="BMW">BMW</option>
            <option value="Toyota">Toyota</option>
            <option value="Mazda">Mazda</option>
        </select> <br>
        <button type="submit">Submit</button>
    </form>
</body>
</html>
```

**process.php**
```php
<?php
// print_r($_GET); // shows what data is actually being sent – confirms whether fields are missing or misnamed
$name = $_GET['username']; // must equal name="username" in the form
$car  = $_GET['car'];

// Alternatively:
// $name = $_GET['username'] ?? 'guest';
// $car  = $_GET['car'] ?? 'no car selected';

echo "<p> Your name is $name and you chose $car brand </p>";
?>

<!-- The form defaults to GET if no method is defined in the form -->
```
The URL becomes: `localhost/week6php/process.php?username=Ram&car=BMW`

### Using the POST method
Same form, but `method="POST"` and `process.php` reads `$_POST`:
```php
<?php
// print_r($_POST);
$name = $_POST['username'];
$car  = $_POST['car'];

echo "<p> Your name is $name and you chose $car brand </p>";
?>
```
The URL stays `localhost/week6php/process.php` – the data is not visible.

> **Debugging tip:** add `print_r($_POST);` at the top of `process.php` to see what data is actually being sent. That confirms whether fields are missing or misnamed.

## isset() and the null coalescing operator

### `isset()`
Checks if a variable or array key **exists and is not null**. Returns `true` if so; `false` if the key doesn't exist or is explicitly `null`.
```php
if (isset($_GET['username'])) {
    echo $_GET['username'];
}

if (isset($_POST['username'])) {
    $username = $_POST['username'];
} else {
    $username = ""; // or handle the missing case
}
```
`isset($_GET['username'])` prevents the *"Undefined array key"* warning by confirming the key exists before we use it.

### `??` – null coalescing operator
Provides a **default value** if a variable or array key is not set or is `null`.
```php
$name = $_POST['username'] ?? 'guest';
$car  = $_POST['car'] ?? 'no car selected';
```
If `$_POST['username']` exists and isn't null, `$name` gets that value. Otherwise `$name` becomes `'guest'`.

`??` is shorthand for a **ternary + isset()**:
```php
$name = isset($_GET['username']) ? $_GET['username'] : 'Guest';
```

## GET vs POST
- `$_GET` and `$_POST` are PHP **superglobal arrays** used to retrieve data sent from the client.
  - `$_GET` collects data from the **URL**
  - `$_POST` collects data from the **form submission**
- **Suitable use of GET:** data is visible in the URL; data retrieval (e.g. search).
- **Suitable use of POST:** data is hidden; submitting sensitive data (e.g. login).

| Feature | GET | POST |
|---------|-----|------|
| Where data goes | Appended to the URL as a query string (`?name=John&age=25`) | Sent in the HTTP request body |
| Visibility | Visible in the address bar | Hidden from the URL |
| Security | Less secure (not for passwords or sensitive info) | More secure (not exposed in URL or browser history) |
| Data size limit | Limited (URL length, ~2000 characters depending on browser/server) | Much larger (default PHP limit ~8 MB, configurable in `php.ini`) |
| Bookmarking | Can bookmark with query-string values | Cannot bookmark form state |
| Caching | Can be cached by browsers/proxies | Not cached by default |
| Use cases | Quick requests, search queries, non-sensitive data | Form submissions, login, file uploads, sensitive data |

**Vulnerability** – the quality or state of being exposed to the possibility of being attacked, harmed or damaged.

## Form validation and security
```html
<input type="text" id="name" name="username" required> <br>
```
The `required` attribute is **client-side validation** – it can be easily removed using the browser's **Inspect** tool, so it causes vulnerabilities and we might not get the required information from the client.

**Example 1 – script injection.** Typing `<script> alert("Hello") </script>` into the username field makes JavaScript run when the output is displayed – a hacker can inject code this way.

**Example 2 – removing `required`.** In Inspect → Elements, delete the `required` attribute and the form can be submitted with an empty name. The output then shows "Your name is and you chose BMW brand".

So client-side attributes aren't safe on their own. **A better approach is to validate in PHP (server side):**
```php
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['username']);
    $car  = htmlspecialchars($_POST['car']);
    // htmlspecialchars() displays the JS code as text instead of running it

    if (!empty($name) && !empty($car)) {
        echo "<p>Your name is $name and you chose $car brand</p>";
    } else {
        echo "<p>Please fill all fields</p>";
    }
    // !empty() checks whether the variable has a value
}
?>
```

## Superglobals
Special built-in variables that are **always available everywhere** in the script, without declaring them `global`. They give access to form data, session data, server info and cookies.

| Superglobal | What it contains | Example |
|-------------|------------------|---------|
| `$GLOBALS` | References to all global variables in the script | `$GLOBALS['varName']` |
| `$_SERVER` | Info about the server, headers, paths, script location | `$_SERVER['HTTP_USER_AGENT']` |
| `$_REQUEST` | Combines `$_GET`, `$_POST` and `$_COOKIE` | `$_REQUEST['username']` |
| `$_POST` | Data sent via HTTP POST | `$_POST['password']` |
| `$_GET` | Data sent via HTTP GET (URL query string) | `$_GET['id']` |
| `$_FILES` | Uploaded files info (name, type, size) | `$_FILES['file']['name']` |
| `$_ENV` | Environment variables | `$_ENV['PATH']` |
| `$_COOKIE` | Data stored in cookies | `$_COOKIE['user']` |
| `$_SESSION` | Session variables | `$_SESSION['cart']` |

**Examples**
```php
// $_GET  –  URL: process.php?name=John&age=25
echo $_GET['name'];   // John
echo $_GET['age'];    // 25
```
```html
<!-- $_POST -->
<form method="post" action="process.php">
    <input type="text" name="username">
    <input type="submit">
</form>
```
```php
<?php
echo $_POST['username'];  // value entered in the form
?>
```
```php
// $_SERVER
echo $_SERVER['SERVER_NAME'];     // localhost
echo $_SERVER['REQUEST_METHOD'];  // GET or POST
```

**Notes**
- **Security:** `$_GET` exposes data in the URL → not safe for sensitive info. `$_POST` is better for passwords or large data.
- **Validation:** always **validate and sanitize** superglobal input to prevent **XSS** or **SQL injection** attacks.
- **Convenience vs risk:** `$_REQUEST` is convenient but less secure since it mixes GET, POST and COOKIE data.

## htmlspecialchars()
Converts special characters into their corresponding **HTML entities**. Important for security and display when outputting user input.
- Converts characters with special meaning in HTML into safe text
- Prevents browsers from interpreting user input as HTML or JavaScript
- Helps protect against **Cross-Site Scripting (XSS)** attacks

**Without `htmlspecialchars()`** – the script runs and shows an alert box (dangerous):
```php
$userInput = '<script>alert("Hacked!")</script>';
echo $userInput;
```
**With `htmlspecialchars()`** – the text is displayed literally instead of being executed:
```php
$userInput = '<script>alert("Hacked!")</script>';
echo htmlspecialchars($userInput);
// Browser shows: <script>alert("Hacked!")</script>
```
**Why it matters**
- **Security:** stops malicious code injection
- **Display:** special characters (like `<` or `&`) show correctly in HTML output
- **Best practice:** always use `htmlspecialchars()` (or `htmlentities()`) when displaying user input on a page

## empty() and request-method checks

### `!empty()`
`empty($var)` returns `true` if `$var` is considered **empty**. A variable is "empty" if it is:
- `""` (empty string)
- `0` (integer zero)
- `"0"` (string zero)
- `null`
- `false`
- `[]` (empty array)
- an unset variable

`!empty($var)` – the `!` negates the result, so it returns `true` if `$var` is **set and not empty**.

### `$_SERVER["REQUEST_METHOD"] == "POST"`
Checks how the current page was requested.
- `$_SERVER` is a superglobal array with information about the server and the request.
- `$_SERVER["REQUEST_METHOD"]` holds the HTTP method used to access the page (usually `"GET"` or `"POST"`).
- Comparing it with `"POST"` lets you detect that the form was submitted using POST.

---

## PHP basics
**PHP (Hypertext Preprocessor)** – a widely-used, open-source, **server-side scripting language**.
```php
<body>
  <?php echo "code goes here"; ?>
</body>
```
Used to access and set cookies, and to restrict users from accessing some pages of a website.

### Variables
- Start with a `$` sign: `$` + variable name
- Names must start with a letter or underscore – **can't start with a number**
- **Case-sensitive**

### Data types
1. **Integers** – whole numbers
2. **Doubles** – floating-point numbers
3. **Booleans** – `true` or `false`
4. **NULL** – special type with one value: `NULL`
5. **Strings**
6. **Objects**
7. **Resources** – a special variable holding a reference to an **external resource** (file pointer, database connection, stream). Created by specific functions:
   - `fopen()` → file resource
   - `mysqli_connect()` → database connection resource
   - `imagecreate()` → image resource

   Use `get_resource_type($var)` to check the type of a resource. Resources are special variables that act as **bridges to external systems** – crucial for file handling, database operations and network communication.

| Function example | Resource type returned |
|------------------|------------------------|
| `fopen()` | stream (file handle) |
| `curl_init()` | curl |
| `mysqli_connect()` | mysqli link |
| `imagecreate()` | gd image |
| `socket_create()` | socket |

```php
<?php
// File resource
$file = fopen("example.txt", "r");
echo get_resource_type($file); // Outputs: stream

// Database resource
$conn = mysqli_connect("localhost", "user", "password", "db");
echo get_resource_type($conn); // Outputs: mysqli link
?>
```
> **Note (Week 8):** in modern PHP (8+), `mysqli_connect()` returns a **`mysqli` object**, not a resource, so `get_resource_type($conn)` no longer applies to it. `fopen()` still returns a resource.

## Decision making and loops

### if…else
```php
if (condition)
    code to be executed if condition is true;
else
    code to be executed if condition is false;
```

### elseif
```php
if (condition)
    code to be executed if condition is true;
elseif (condition)
    code to be executed if this condition is true;
else
    code to be executed if all conditions are false;
```

### switch
```php
<?php
$d = date("D");

switch ($d) {
    case "Mon":
        echo "Today is Monday";
        break;
    case "Tue":
        echo "Today is Tuesday";
        break;
    case "Wed":
        echo "Today is Wednesday";
        break;
    case "Thu":
        echo "Today is Thursday";
        break;
    case "Fri":
        echo "Today is Friday";
        break;
    case "Sat":
        echo "Today is Saturday";
        break;
    case "Sun":
        echo "Today is Sunday";
        break;
    default:
        echo "Wonder which day is this ?";
}
?>
```

### Loops
```php
// for loop
for (initialization; condition; increment) {
    code to be executed;
}

// while loop – an increment/decrement is mandatory to terminate the loop
while (condition) {
    code to be executed;
}

// do…while loop
do {
    code to be executed;
} while (condition);

// foreach loop
foreach (array as value) {
    code to be executed;
}
```

## PHP arrays

**1. Numeric array** – numeric index
```php
<?php
/* First method to create array. */
$numbers = array(1, 2, 3, 4, 5);

foreach ($numbers as $value) {
    echo "Value is $value <br />";
}

/* Second method to create array. */
$numbers[0] = "one";
$numbers[1] = "two";
$numbers[2] = "three";
$numbers[3] = "four";
$numbers[4] = "five";

foreach ($numbers as $value) {
    echo "Value is $value <br />";
}
?>
```

**2. Associative array** – a string as the index. `.` is used to concatenate strings. (In PHP, `50 + "50"` = `100`.)
```php
<?php
/* First method to create an associative array. */
$salaries = array("mohammad" => 2000, "qadir" => 1000, "zara" => 500);

echo "Salary of mohammad is " . $salaries['mohammad'] . "<br />";
echo "Salary of qadir is "    . $salaries['qadir']    . "<br />";
echo "Salary of zara is "     . $salaries['zara']     . "<br />";

/* Second method to create an array. */
$salaries['mohammad'] = "high";
$salaries['qadir']    = "medium";
$salaries['zara']     = "low";

echo "Salary of mohammad is " . $salaries['mohammad'] . "<br />";
echo "Salary of qadir is "    . $salaries['qadir']    . "<br />";
echo "Salary of zara is "     . $salaries['zara']     . "<br />";
?>
```

**3. Multidimensional (nested) array** – accessed using multiple indexes
```php
<?php
$marks = array(
    "mohammad" => array("physics" => 35, "maths" => 30, "chemistry" => 39),
    "qadir"    => array("physics" => 30, "maths" => 32, "chemistry" => 29),
    "zara"     => array("physics" => 31, "maths" => 22, "chemistry" => 39)
);

/* Accessing multi-dimensional array values */
echo "Marks for mohammad in physics : ";
echo $marks['mohammad']['physics'] . "<br />";

echo "Marks for qadir in maths : ";
echo $marks['qadir']['maths'] . "<br />";

echo "Marks for zara in chemistry : ";
echo $marks['zara']['chemistry'] . "<br />";
?>
```

## PHP functions
```php
<?php
/* Defining a PHP function */
function writeMessage() {
    echo "You are really a nice person, Have a nice time!";
}

/* Calling a PHP function */
writeMessage();
?>
```

**Checking a variable's data type:** `var_dump()` and `gettype()`
```php
echo (var_dump($Name));
echo (gettype($Name));
```

**Built-in string functions**
```php
$string = "Hello, world! This is a sample string.";

// strlen(): returns the length of the string
$length = strlen($string);
echo "Length of the string: $length\n";

// str_word_count(): returns the number of words in the string
$wordCount = str_word_count($string);
echo "Word count: $wordCount\n";

// strrev(): reverses the string
$reversedString = strrev($string);
echo "Reversed string: $reversedString\n";

// strpos(string, searchitem): position of the first occurrence of searchitem
$position = strpos($string, "world");
echo "Position of 'world': $position\n";

// str_replace(find, replace, variable): replaces all occurrences of find with replace
$replacedString = str_replace("sample", "example", $string);
echo "Replaced string: $replacedString\n";

// str_repeat(variable, numbertorepeat): repeats the variable the specified number of times
$repeatedString = str_repeat($string, 3);
echo "Repeated string: $repeatedString\n";
```

## Example: prime numbers between 1 and 100

### Using a flag
A **flag** is just a variable that acts like a yes/no switch. Set it at the start and flip it if something happens.
- Flag = `TRUE` → "everything is fine so far"
- Flag = `FALSE` → "something happened, change the answer"

```php
<?php
for ($i = 2; $i <= 100; $i++) {
    // step 1: assume this number is prime (flag is up)
    $isPrime = true;

    // step 2: try to divide $i by every number from 2 to sqrt($i)
    for ($j = 2; $j <= sqrt($i); $j++) {
        // step 3: if $i divides evenly by $j → not prime
        if ($i % $j == 0) {
            $isPrime = false; // flag goes down
            break;            // no need to check further, stop the inner loop
        }
    }

    // step 4: after checking, if the flag is still UP → print it
    if ($isPrime) {
        echo "$i ";
    }
}
?>
```
**Why `sqrt()`?** If a number has a divisor, it always has one that is **smaller than or equal to its square root**, so we only need to check up to √n.

### Simpler alternative – without a flag (using a function)
```php
<?php
function isPrime($num) {
    if ($num < 2) return false;
    for ($j = 2; $j <= sqrt($num); $j++) {
        if ($num % $j == 0) {
            return false; // found a divisor → not prime, exit immediately
        }
    }
    return true; // no divisor found → is prime
}

// Now print all primes from 1 to 100
for ($i = 1; $i <= 100; $i++) {
    if (isPrime($i)) {
        echo "$i ";
    }
}
?>
```
- No flag variable needed
- `return false` exits immediately when a divisor is found (like `break`, but cleaner)
- `return true` at the end means "survived all checks = prime"
- The logic is separated into its own function → easy to read
