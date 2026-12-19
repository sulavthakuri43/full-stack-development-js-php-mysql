# Week 4 – Database Interaction and Interactivity

> **Level 5 · Semester 1 · 5CS045 Full Stack Web Development**
> PDO, CRUD, validation, file uploads, search, filtering and pagination.

> 🔁 **Recap from Level 4:** `mysqli`, GET vs POST, `htmlspecialchars()` and `isset`/`??` are in [Level 4 – Week 6](../level-4-semester-1/week-06-php-basics.md) and [Week 8](../level-4-semester-1/week-08-php-database.md). This week replaces raw `mysqli` queries with **PDO + prepared statements**.
>
> Output boxes below come from really running the code (SQLite used as a stand-in for MySQL, so only the connection line differs).

## Four security rules to hold on to
1. **Never** put user input inside SQL text.
2. **Never** trust the browser.
3. **Never** trust a file's name.
4. **Never** show raw errors.

## Contents
1. [The big picture](#1-the-big-picture)
2. [Connecting with PDO](#2-connecting-php-to-mysql-with-pdo)
3. [CRUD with prepared statements](#3-crud-with-prepared-statements)
4. [Forms and server-side validation](#4-forms-and-server-side-validation)
5. [File uploads](#5-handling-file-uploads)
6. [Search, filter, paginate](#6-dynamic-interfaces-search-filter-paginate)
7. [Task 1 skeleton](#7-task-1-skeleton-table-connect-display)
8. [Revision](#8-revision)

---

## 1. The big picture
```mermaid
flowchart LR
  B["Browser<br/>submits a form,<br/>shows the result"] -- request --> P["PHP + PDO<br/>validates input,<br/>runs the query"]
  P -- HTML --> B
  P -- SQL --> M[("MySQL<br/>stores data,<br/>returns rows")]
  M -- rows --> P
```
| Word | Meaning |
|------|---------|
| **PDO** | PHP Data Objects: PHP's standard tool for talking to databases (MySQL, PostgreSQL, SQLite…) |
| **DSN** | Data Source Name: the text telling PDO where the database is |
| **Prepared statement** | SQL sent first with placeholders; the values are sent separately |
| **Placeholder / binding** | A marker (`:name` or `?`) in the SQL; binding gives it a value |
| **Exception** | An error that stops normal flow and can be caught with `try / catch` |
| **Validation** | Checking input is acceptable (present, right type, right size) |
| **Escaping** | Making text safe for a particular place, e.g. `htmlspecialchars()` for HTML |
| **Pagination** | Showing a long list one page at a time |

## 2. Connecting PHP to MySQL with PDO

### 2.1 The connection file
Create **one connection, in one file**; every page loads that file. Every query goes through the single object `$pdo`.
```php
<?php
// config.php – in your project folder, next to index.php
$pdo = new PDO(
    "mysql:host=localhost;dbname=your_username;charset=utf8mb4",
    'your_username',
    'your_password',
    [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);
```
- `new PDO(...)` opens the connection and stores it in `$pdo`.
- **DSN:** driver (`mysql`), server (`host`), database name (`dbname`) and character set.
- `ERRMODE_EXCEPTION` – failures **throw exceptions** instead of failing silently.
- `FETCH_ASSOC` – rows come back as associative arrays like `$row["name"]` (same shape as Week 2).

| Setting | Value on the college server | Why |
|---------|----------------------------|-----|
| host | `localhost` | MySQL runs on the same machine as PHP |
| dbname | Your database (named after your username) | A server holds many databases; choose yours |
| charset | `utf8mb4` | Stores Devanagari (Nepali) text and emoji correctly |
| user / password | Your username and the password from your login email | Never share or publish it |

> **Running on your own computer (added):** with XAMPP the usual values are user `root`, password empty, and a database you create yourself in phpMyAdmin. Keep one `config.php` for each place.

### 2.2 Where your files live, and protecting the password
```
week4/
  index.php
  products.php
  config.php        <- creates $pdo
  uploads/          <- saved files
```
Because PHP runs `config.php` on the server, a browser asking for it gets **no output**, never the password. `uploads/` is a folder PHP can write into.

> ⚠️ **Mind your GitHub commits:** the module requires frequent Git commits, and `config.php` contains your password. If you push it, your password is public.
> Create a **`.gitignore`** containing the line `config.php` *before your first commit*, and keep a **`config.example.php`** with fake values instead.

> **Slide 11 wording:** it says `../config.php` "fails to be accessed by browsers". The safe idea is: keep secrets in PHP files (never in `.txt` files), and where your server allows it, keep them in a folder *above* the public one and load them with `require`. Ask your tutor which layout your server supports.

### 2.3 The tables used in these notes
```sql
CREATE TABLE products (
  id       INT AUTO_INCREMENT PRIMARY KEY,   -- MySQL numbers the rows 1, 2, 3…
  name     VARCHAR(100) NOT NULL,
  price    DECIMAL(10,2) NOT NULL,
  category VARCHAR(30)                       -- may be empty (NULL)
);
CREATE TABLE users (
  id    INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(100) NOT NULL UNIQUE,        -- two users cannot share an email
  name  VARCHAR(60)
);
CREATE TABLE photos (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  filename VARCHAR(100) NOT NULL             -- only the file NAME; the file lives in uploads/
);
```
Outputs use `products` with 25 items (Audio, Books, Electronics) and `users` with three people.

```php
<?php // test_connection.php
require 'config.php';
echo $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();   // 25
```
`query()` runs SQL that has **no user input**. `fetchColumn()` returns the first column of the first row.

### 2.4 Fail loud, not silent
When something breaks, PDO throws an exception. **Catch** it, write the real message to a **private log**, and show the user only a calm sentence. Raw errors can reveal table names, column names and parts of your query.
```php
<?php // products.php (error handling)
require 'config.php';
try {
    $stmt = $pdo->query("SELECT * FROM no_such_table");   // code that might fail
} catch (PDOException $e) {
    error_log($e->getMessage());          // real message → server's private log
    exit("Sorry, something went wrong."); // visitor sees only this; exit stops the script
}
```
The private log looks like:
```
[16-Dec-2026 00:20:01 UTC] SQLSTATE[HY000]: General error: 1 no such table: no_such_table
```
> **Finding your server log:** on the college server the slides say: if you get a blank page or error 500, run `tail ~/.sessions/php-error.log` over SSH. While developing on your own machine you can turn on `display_errors`, but **never on a live site**.
>
> **Slide 13:** it catches an error from `SELECT * FROM users` inside `products.php`. The table name is just an example – use the table your page really reads.

## 3. CRUD with prepared statements
| Operation | SQL | PDO call | Typical HTTP |
|-----------|-----|----------|--------------|
| **C**reate | `INSERT` | `prepare` + `execute`, then `lastInsertId()` | POST (form) |
| **R**ead | `SELECT` | `fetch()` one row, `fetchAll()` many | GET |
| **U**pdate | `UPDATE … WHERE` | `prepare` + `execute`, `rowCount()` | POST |
| **D**elete | `DELETE … WHERE` | `prepare` + `execute` | POST |

> **The golden rule:** `UPDATE` and `DELETE` **without `WHERE` change every row.**

### 3.1 The danger: SQL injection
If you paste user input into SQL text, the user can change the meaning of your query.
```php
<?php // login_unsafe.php
require 'config.php';
$email = "' OR '1'='1";                                           // what a hacker types
$unsafe = "SELECT email FROM users WHERE email = '" . $email . "'";   // ❌ input glued into SQL
echo $unsafe . "\n";
echo count($pdo->query($unsafe)->fetchAll()) . " rows returned (unsafe)\n";

$stmt = $pdo->prepare("SELECT email FROM users WHERE email = :email");  // ✅ placeholder, no user data
$stmt->execute(['email' => $email]);                                    // value sent separately = data, never SQL
echo count($stmt->fetchAll()) . " rows returned (prepared)";
```
Output:
```
SELECT email FROM users WHERE email = '' OR '1'='1'
3 rows returned (unsafe)
0 rows returned (prepared)
```
`OR '1'='1'` is always true, so **all three users come back** – on a login page this could log the hacker in.

**How prepared statements work:** 1) `prepare` – SQL with `:email` (no user data) → 2) `execute` – value sent separately → 3) MySQL runs the SQL and treats the value as **data**. *The SQL and the values arrive separately, so input can never rewrite the query.* (Week 9 covers security in depth.)

| Style | Looks like | Execute with |
|-------|------------|--------------|
| **Named** | `WHERE id = :id` | `execute(["id" => $id])` |
| **Positional** | `WHERE id = ?` | `execute([$id])` (values in order) |

> ⚠️ **Never mix named and positional in one query.** Choose one style per statement (you'll need this in the pagination section).
>
> **Placeholders stand in for values only.** You cannot bind a table or column name. If a column name must vary (e.g. sorting), check it against a fixed allowed list with `in_array()`.

### 3.2 Create – INSERT
```php
<?php
require 'config.php';
$name = "Smart Lamp";
$price = 1250;
$sql  = "INSERT INTO products (name, price) VALUES (:name, :price)";
$stmt = $pdo->prepare($sql);                              // sends the SQL to be prepared
$stmt->execute(['name' => $name, 'price' => $price]);     // values by name (the colon is optional in the array)
echo "New id: " . $pdo->lastInsertId();                   // New id: 26 (the id AUTO_INCREMENT gave)
```

### 3.3 Read – SELECT
```php
<?php
require 'config.php';
$id = 6;
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
$stmt->execute(['id' => $id]);
$product = $stmt->fetch();                                  // one row (associative array)
echo $product["name"] . " - Rs. " . $product["price"] . "\n";   // Wireless Mouse - Rs. 850

$stmt->execute(['id' => 999]);                              // a prepared statement can be re-run
var_dump($stmt->fetch());                                   // bool(false) – no such row

$all = $pdo->query("SELECT * FROM products")->fetchAll();   // every row as an array of arrays
echo count($all) . " products";                             // 25 products
```
`fetch()` returns **`false`** when nothing matches – always check before using the row. Use `query()` only when no user input is involved.

| Method | Returns |
|--------|---------|
| `fetch()` | Next row, or `false` if none |
| `fetchAll()` | All remaining rows (array, empty if none) |
| `fetchColumn()` | First column of the next row (handy for `COUNT(*)`) |
| `rowCount()` | Rows changed by INSERT, UPDATE or DELETE |

### 3.4 Showing the rows safely
```php
<?php
require 'config.php';
$pdo->exec("INSERT INTO products (name, price) VALUES ('<b>Bold</b> Pen', 20)");   // pretend a user saved HTML
$products = $pdo->query("SELECT name, price FROM products WHERE id > 24")->fetchAll();
?>
<?php foreach ($products as $product) { ?>
  <tr>
    <td><?= htmlspecialchars($product['name']) ?></td>
    <td><?= htmlspecialchars($product['price']) ?></td>
  </tr>
<?php } ?>
```
Output shows `&lt;b&gt;Bold&lt;/b&gt; Pen` – the **text is displayed, not run as code**. Without `htmlspecialchars`, a user could save `<script>` and attack every visitor (**XSS**, cross-site scripting).
> **Rule:** escape everything you print that came from users or the database.

### 3.5 Update – UPDATE
```php
<?php
require 'config.php';
$sql = "UPDATE products SET price = :price WHERE id = :id";   // WHERE limits the change to one row
$stmt = $pdo->prepare($sql);
$stmt->execute(['price' => 900, 'id' => 6]);
echo $stmt->rowCount() . " row updated";                     // 1 row updated (0 = no such id)
```
> **rowCount in MySQL:** counts only rows whose values **actually changed**. Saving the same price twice reports `0` – not an error, it just means nothing was different.

### 3.6 Delete – DELETE
```php
<?php
require 'config.php';
$_POST['id'] = 25;                                           // pretend a form sent this
$stmt = $pdo->prepare("DELETE FROM products WHERE id = :id");   // always WHERE
$stmt->execute(['id' => $_POST['id']]);                         // value bound, never pasted
echo $stmt->rowCount() . " row deleted";                        // 1 row deleted
```
**Delete form (in the list page)**
```html
<form method="post" action="delete-product.php">
  <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
  <button type="submit">Delete</button>
</form>
```
- `method="post"` – deleting must **never happen from a plain link**, because search engines and browsers can follow links automatically.
- A hidden field carries the id; `(int)` makes sure it's a number.
- End `delete-product.php` with `header("Location: products.php"); exit;` so the browser goes back to the list and pressing Refresh can't repeat the delete – the **Post/Redirect/Get** pattern. Later weeks add protection against forged requests (**CSRF**) and login checks.

## 4. Forms and server-side validation
Flow: **HTML form** (user fills it in) → **`$_POST`** (values arrive) → **validate** (check every field) → **save** (prepared INSERT) → **redirect** (back to the list). If any check fails, nothing is saved and the form returns with the errors.

```html
<form method="post" action="add-product.php">
  <input name="name" required>
  <input name="price" type="number" step="0.01" required>
  <button type="submit">Save</button>
</form>
```
`method="post"` sends values in the request body, not the URL · `name="name"` becomes `$_POST["name"]` · `type="number"` + `step="0.01"` allow two decimals.

> ⚠️ **Never trust the browser:** `required` and `type="number"` run in the browser. Anyone can delete them in DevTools or send a request with no form at all, e.g. `curl -d "name=&price=abc" https://yoursite/add-product.php`. **Browser checks help the user. Server checks protect the database.**

| Check | Example rule | PHP tool |
|-------|--------------|----------|
| Required | Name not empty after trimming spaces | `trim()` |
| Type | Price is a real number | `filter_var(..., FILTER_VALIDATE_FLOAT)` |
| Length / range | Name ≤ 100 characters, price > 0 | `strlen()`, `> 0` |
| Allowed values | Category is in a fixed list | `in_array()` |

Collect every problem in an `$errors` array so the user sees them all at once. **Validate = reject bad input; don't silently "fix" it.**
```php
<?php
$_POST = ["name" => "   ", "price" => "abc"];                 // pretend a user sent this
$name   = trim($_POST['name'] ?? '');                          // trim spaces; ?? '' if missing
$price  = filter_var($_POST['price'] ?? '', FILTER_VALIDATE_FLOAT);   // number, or false
$errors = [];

if ($name === '' || strlen($name) > 100) {
    $errors['name'] = 'Name is required (max 100 characters).';
}
if ($price === false || $price <= 0) {
    $errors['price'] = 'Price must be a number above 0.';
}
print_r($errors);
```
Output: `[name] => Name is required (max 100 characters).` and `[price] => Price must be a number above 0.` With good input the result is an empty array → "save it".

> **Two more things a careful programmer does:** 1) `$_POST["name"]` can be an **array** if a hacker sends `name[]=x`; in PHP 8 `trim()` then crashes – test with `is_string()` first. 2) Keep the original text the user typed to show it again, not the converted value.

### 4.1 Save only when valid, then redirect
```php
if (empty($errors)) {                                   // true when there are no errors
    $sql = "INSERT INTO products (name, price) VALUES (:name, :price)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['name' => $name, 'price' => $price]);
    header('Location: products.php');                   // must be called before any output
    exit;                                               // stop so nothing else runs
}
```

### 4.2 Showing errors and keeping what they typed
```php
<?php if (isset($errors['name'])) { ?>
  <p class="error"><?= htmlspecialchars($errors['name']) ?></p>
<?php } ?>
<input name="name" value="<?= htmlspecialchars($name) ?>">
```
Re-fill the box with `htmlspecialchars` – otherwise a quote in the typed text breaks the HTML (and opens XSS).

### 4.3 The complete `add-product.php`
```php
<?php
require 'config.php';
$name = '';
$priceInput = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {            // runs only when the form was submitted
    $rawName    = $_POST['name'] ?? '';
    $name       = is_string($rawName) ? trim($rawName) : '';
    $priceInput = is_string($_POST['price'] ?? '') ? trim($_POST['price'] ?? '') : '';
    $price      = filter_var($priceInput, FILTER_VALIDATE_FLOAT);

    if ($name === '' || strlen($name) > 100) {
        $errors['name'] = 'Name is required (max 100 characters).';
    }
    if ($price === false || $price <= 0) {
        $errors['price'] = 'Price must be a number above 0.';
    }
    if (empty($errors)) {
        $sql = "INSERT INTO products (name, price) VALUES (:name, :price)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['name' => $name, 'price' => $price]);
        header('Location: products.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Add product</title></head>
<body>
<h1>Add product</h1>
<form method="post" action="add-product.php">
  <?php if (isset($errors['name'])) { ?>
    <p class="error"><?= htmlspecialchars($errors['name']) ?></p>
  <?php } ?>
  <input name="name" value="<?= htmlspecialchars($name) ?>" required>
  <?php if (isset($errors['price'])) { ?>
    <p class="error"><?= htmlspecialchars($errors['price']) ?></p>
  <?php } ?>
  <input name="price" value="<?= htmlspecialchars($priceInput) ?>" required>
  <button type="submit">Save</button>
</form>
</body>
</html>
```
- First visit (GET) shows a blank form; the code in the `if` runs only on POST.
- Non-text input becomes empty text; the price is kept as typed in `$priceInput`.
- **Tested:** bad data (`name=""`, `price="abc"`) returns the page with both error messages; good data (`Smart Lamp`, `1250.5`) returns `HTTP/1.1 302 Found` with `Location: products.php`.

## 5. Handling file uploads
A file arrives in **`$_FILES`**, not `$_POST`. Two limits are non-negotiable: a **maximum size** and a check on **what the file really is**. Renaming a malicious script to `photo.jpg` does not make it a photo.
```html
<form method="post" enctype="multipart/form-data">
  <input type="file" name="photo">
  <button type="submit">Upload</button>
</form>
```
`enctype="multipart/form-data"` is **required** – without it only the file's *name* is sent, not the file. `name="photo"` becomes `$_FILES["photo"]`.

| Key in `$_FILES["photo"]` | Contents | Trust it? |
|---------------------------|----------|-----------|
| `name` | Original file name | ❌ No – the user chose it |
| `type` | Type the browser claims | ❌ No – can be faked |
| `size` | Size in bytes | ✅ Yes (measured by PHP) |
| `tmp_name` | Temporary path on the server | ✅ Yes |
| `error` | Result code; `UPLOAD_ERR_OK` (0) = success | ✅ Yes |

**The gates (a file must pass every one – failing any means exit, nothing saved):**
1. `error` is OK? → 2. size under limit? → 3. real type (`finfo`) allowed? → 4. random name + checked extension → 5. move to `uploads/` → 6. save name in database.

| Error code | Meaning |
|-----------|---------|
| `UPLOAD_ERR_OK` | Success |
| `UPLOAD_ERR_INI_SIZE` | Bigger than `upload_max_filesize` in php.ini (often 2 MB by default) |
| `UPLOAD_ERR_NO_FILE` | The user chose no file |
| others | Partial upload, no temp folder, write failure |

```php
<?php // upload.php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $file = $_FILES['photo'] ?? null;
    if ($file === null || $file['error'] !== UPLOAD_ERR_OK) {
        exit('Upload failed');
    }
    if ($file['size'] > 2 * 1024 * 1024) {                 // 2 MB = 2 × 1024 × 1024 bytes
        exit('Max size is 2 MB');
    }
    $finfo   = new finfo(FILEINFO_MIME_TYPE);
    $mime    = $finfo->file($file['tmp_name']);            // reads the REAL bytes; ignores name and browser type
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png'];   // whitelist → safe extension
    if (!isset($allowed[$mime])) {
        exit('Only JPG or PNG files');
    }
    $newName = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];   // 32 random chars + checked extension
    $target  = __DIR__ . '/uploads/' . $newName;                    // the user decides nothing
    if (!move_uploaded_file($file['tmp_name'], $target)) {          // only works for real uploads
        exit('Could not save the file');
    }
    $stmt = $pdo->prepare("INSERT INTO photos (filename) VALUES (?)");
    $stmt->execute([$newName]);                                     // store only the name
    exit('Saved.');
}
?>
<form method="post" enctype="multipart/form-data">
  <input type="file" name="photo">
  <button type="submit">Upload</button>
</form>
```
**Tested with three uploads:** `real.png` → *Saved.* · `photo.jpg` (a PHP script renamed) → *Only JPG or PNG files* · `big.png` (over 2 MB) → *Max size is 2 MB*. `uploads/` then contained only `43327b922d30034996578a593ceed6e6.png`.

### 5.1 Secure storage rules
- Allow **only expected types**, confirmed by `finfo`, never by the file name.
- **Choose the name yourself** (random + checked extension). A user-chosen name can overwrite files or smuggle `.php`.
- Keep files in your project's `uploads/` folder. PHP can already write there: **never use `chmod 777`**.
- Our server runs any `.php` file, so an upload must **never** be saved with a `.php` extension.

To show an uploaded picture later, read the name from the database:
```php
<img src="uploads/<?= htmlspecialchars($row["filename"]) ?>">
```
> **Limits that can surprise you:** PHP has its own limits in php.ini (`upload_max_filesize`, `post_max_size`). A file over them fails **before your code runs** (`UPLOAD_ERR_INI_SIZE`), so your own 2 MB check is a second line of defence, not the only one. If the whole request is too large, `$_FILES` may even be empty – which the `?? null` check handles.

## 6. Dynamic interfaces: search, filter, paginate
| Feature | User action | Query gets… |
|---------|-------------|-------------|
| Search | Types "Wireless" | `WHERE name LIKE ?` |
| Filtering | Picks Audio, up to Rs. 5,000 | `AND category = ? AND price <= ?` |
| Pagination | Clicks page 2 | `LIMIT 10 OFFSET 10` |

All three use **GET** (values in the URL) because they only *read* data – results are bookmarkable and shareable: `products.php?q=wireless&category=Audio&page=2`.

### 6.1 Search with LIKE
```php
<?php
require 'config.php';
$_GET['q'] = 'wireless';                               // simulates ?q=wireless
$q    = trim($_GET['q'] ?? '');
$stmt = $pdo->prepare("SELECT name FROM products WHERE name LIKE ?");
$stmt->execute(['%' . $q . '%']);                      // the placeholder holds the whole pattern (no quotes)
foreach ($stmt->fetchAll() as $row) {
    echo $row['name'] . "\n";                          // Wireless Headphones / Wireless Mouse
}
```
`%` means "anything"; `%wireless%` finds the word anywhere in the name. `LIKE` ignores upper/lower case in MySQL's default setup.
> A user typing `%` or `_` acts as a wildcard too. It can't harm the query (it's bound), it only widens the search.

### 6.2 Filtering – stacking conditions
```php
<?php
require 'config.php';
$_GET = ['category' => 'Audio', 'max' => '4000'];
$sql    = "SELECT name, price FROM products WHERE 1=1";   // always true → later conditions just start with AND
$params = [];                                             // values in the same order as the ? marks
if (!empty($_GET['category'])) {
    $sql .= " AND category = ?";
    $params[] = $_GET['category'];
}
if (!empty($_GET['max'])) {
    $sql .= " AND price <= ?";
    $params[] = $_GET['max'];
}
echo $sql . "\n\n";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
foreach ($stmt->fetchAll() as $row) {
    echo $row['name'] . " (Rs. " . $row['price'] . ")\n";
}
```
Output: `SELECT name, price FROM products WHERE 1=1 AND category = ? AND price <= ?` → Bluetooth Speaker (3200), Earbuds (1800), Headphone Stand (900). Only **fixed text** is added to the SQL, never user text.

### 6.3 Pagination
`LIMIT` = how many rows to return; `OFFSET` = how many to skip. With 10 per page: **offset = (page − 1) × 10**.

| Page 1 | Page 2 | Page 3 | Page 4 |
|--------|--------|--------|--------|
| rows 1–10, OFFSET 0 | rows 11–20, OFFSET 10 | rows 21–30, OFFSET 20 | rows 31–40, OFFSET 30 |

> **Check your knowledge:** page 4 with 10 per page → (4 − 1) × 10 = **OFFSET 30** (skip rows 1–30, show 31–40).

```php
<?php
require 'config.php';
$_GET['page'] = '3';
$perPage = 10;
$page    = max(1, (int) ($_GET['page'] ?? 1));    // (int) forces a whole number; max(1, …) stops page 0 / negatives
$offset  = ($page - 1) * $perPage;
$stmt = $pdo->prepare("SELECT id, name FROM products ORDER BY id LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset,  PDO::PARAM_INT);
$stmt->execute();
echo "Page $page, offset $offset\n";               // Page 3, offset 20
foreach ($stmt->fetchAll() as $row) {
    echo $row['id'] . ". " . $row['name'] . "\n";  // 21 … 25
}
```
- `ORDER BY` gives a stable order; without it MySQL may return rows in any order.
- `bindValue` with `PDO::PARAM_INT` sends real numbers. A plain `execute([...])` sends them as text (`LIMIT '10'`), which MySQL rejects.

### 6.4 Search + filter + pagination together
The three features share **one `WHERE` clause**. Build it once, use it twice: once to **count** matching rows (to know how many pages exist) and once to **fetch** the page.
```php
<?php // products.php (logic part)
require 'config.php';
$q        = trim($_GET['q'] ?? '');
$category = $_GET['category'] ?? '';
$max      = $_GET['max'] ?? '';
$perPage  = 10;

$where  = " WHERE 1=1";
$params = [];
if ($q !== '')        { $where .= " AND name LIKE ?";   $params[] = '%' . $q . '%'; }
if ($category !== '') { $where .= " AND category = ?";  $params[] = $category; }
if (is_numeric($max)) { $where .= " AND price <= ?";    $params[] = $max; }

$count = $pdo->prepare("SELECT COUNT(*) FROM products" . $where);
$count->execute($params);
$totalPages = max(1, (int) ceil($count->fetchColumn() / $perPage));   // rows ÷ page size, rounded up, ≥ 1

$page   = min(max(1, (int) ($_GET['page'] ?? 1)), $totalPages);       // keep page between 1 and last
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare("SELECT id, name, price FROM products" . $where
                    . " ORDER BY id LIMIT ? OFFSET ?");               // all ? (positional)
foreach ($params as $i => $value) {
    $stmt->bindValue($i + 1, $value);                                  // positions start at 1
}
$stmt->bindValue(count($params) + 1, $perPage, PDO::PARAM_INT);
$stmt->bindValue(count($params) + 2, $offset,  PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();
```
Example: `products.php?category=Electronics&max=5000&page=2` (demo with 5 rows per page) → *Page 2 of 2*: Laptop Stand (1600), HDMI Cable (400), Phone Charger (700).

> **Pager links that keep your filters:** `array_merge($_GET, ["page" => $p])` copies all current search and filter values and changes only the page number, so clicking page 2 doesn't lose the search. `http_build_query` turns the array back into `a=b&c=d` text. Escape the link with `htmlspecialchars` when printing it.
>
> ⚠️ **Slide 46 versus combining:** slide 46 binds `:limit` and `:offset` (named); slides 42–43 use `?`. Putting both in one query gives an error – named and positional can't be mixed. In a combined page use `?` for everything, as above.

## 7. Task 1 skeleton: table, connect, display
Week 7's timed exam asks you to create a MySQL table, access it from PHP and display the data. **Practise this exact order until you can do it from memory** *(confirm the exact requirements with your module leader)*:
1. Create the table and add at least three rows in phpMyAdmin or SQL.
2. Write `config.php` with your connection details.
3. Write `index.php`: query, loop, print safely.
4. Test in the browser; read the error log if the page is blank.

```php
<?php // index.php (exam skeleton)
require 'config.php';
$rows = $pdo->query("SELECT name, price FROM products ORDER BY name LIMIT 3")->fetchAll();
?>
<table>
  <tr><th>Name</th><th>Price</th></tr>
  <?php foreach ($rows as $row) { ?>
    <tr>
      <td><?= htmlspecialchars($row['name']) ?></td>
      <td>Rs. <?= htmlspecialchars($row['price']) ?></td>
    </tr>
  <?php } ?>
</table>
```

## 8. Revision

### The lecture's "Check your knowledge"
| Question | Answer |
|----------|--------|
| Why check an uploaded file by its content, not its extension? | The name and browser-reported type can say anything. A script renamed `photo.jpg` is still a script. `finfo` reads the real bytes |
| A form marks every field `required`. Why must PHP still check? | `required` only runs in the browser. It can be removed in DevTools or skipped by sending a request directly. The server is the only check that can't be bypassed |
| With 10 products per page, which OFFSET does page 4 use? | (4 − 1) × 10 = **30** |

### Common mistakes
| Mistake | Fix |
|---------|-----|
| Putting `$_POST`/`$_GET` values inside the SQL text | Use placeholders and bind values |
| Forgetting `WHERE` on UPDATE/DELETE | Always write it first; test with `SELECT` using the same condition |
| Printing database or user text without `htmlspecialchars` | Escape every printed value |
| Output before `header("Location: …")` | Call `header()` before any HTML or echo; follow it with `exit` |
| Trusting `$_FILES["x"]["name"]` or `["type"]` | Use `finfo` and your own random name |
| Mixing `:name` and `?` in one query | Pick one style |
| `LIMIT` with `execute([..])` values on MySQL | Use `bindValue(..., PDO::PARAM_INT)` |
| Committing `config.php` to GitHub | Add it to `.gitignore` |
| Showing raw database errors | Catch `PDOException`, log it, show a friendly message |

### Summary
| | One-line summary |
|--|------------------|
| S1 | One PDO connection, created in `config.php`, serves every query |
| S2 | Prepared statements keep CRUD safe whatever the user types |
| S3 | Validate on the server; only clean input reaches the database |
| S4 | Check an upload's size and real content, then save it under a name you choose |
| S5 | Search, filters and pagination are just more precise queries built from `$_GET` |

**Further reading (from the lecture):** PHP Manual (PDO, prepared statements, errors, file uploads), OWASP SQL Injection Prevention and File Upload cheat sheets, and *PHP The Right Way*.
