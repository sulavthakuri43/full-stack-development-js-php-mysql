# Week 8 – PHP and Databases (MySQLi, JSON, APIs, HTTP methods, Architecture)

> **Level 4 · Semester 1 · Full Stack Development**

> 🔐 **Security note for this public repo:** the original notes contained real OMDb API keys. They are replaced by `YOUR_API_KEY` below – never commit real keys to GitHub. Keep them in a config file that is listed in `.gitignore`.

## Contents
- [Database connection in PHP](#database-connection-in-php)
- [Creating and selecting a database](#creating-and-selecting-a-database)
- [Getting a movie title from the URL](#getting-a-movie-title-from-the-url)
- [Movie app: select, fetch from API, insert](#movie-app-select-fetch-from-an-api-insert)
- [Returning rows as JSON](#returning-rows-as-json)
- [Bug: empty `movietitle=`](#bug-empty-movietitle-parameter)
- [Software architecture](#software-architecture)
- [HTTP methods](#http-methods)
- [Hash vs query parameters](#hash-parameters-vs-query-parameters)
- [JSON handling in PHP](#json-handling-in-php)
- [Headers in PHP](#headers-in-php)
- [API in PHP / file_get_contents](#api-in-php)
- [mysqli](#mysqli-mysql-improved)
- [Basic queries (CRUD)](#basic-queries)

---

## Database connection in PHP
```php
$serverName = "localhost";
$userName   = "root";
$password   = "";
$conn = mysqli_connect($serverName, $userName, $password);
```
**Line by line**
1. `$serverName = "localhost";` – the server where the database is hosted. *A database is always hosted either locally or remotely.* `"localhost"` means the database is on the **same computer** as the PHP script.
2. `$userName = "root";` – the username used to log in. `"root"` is the default **superuser** account in MySQL, with full access.
3. `$password = "";` – the database password. Empty means no password – common in local setups but **unsafe for production**.
4. `mysqli_connect(...)` – tries to connect using the details given. If successful it returns a connection stored in `$conn`; if it fails, `$conn` is `false` and the error can be handled with `mysqli_connect_error()`.

**What does `mysqli_connect()` return?**
- *Procedural style:* `$conn = mysqli_connect(...)` – `$conn` is a handle to the connection (historically a *resource*, the mysqli link identifier).
- *Object-oriented style:* `$conn = new mysqli(...)` – `$conn` is a **`mysqli` object**; you can call methods such as `$conn->query()`.

> 📌 In modern PHP (**PHP 8+**), `mysqli_connect()` actually returns a **`mysqli` object**, not a resource. Historically (older PHP versions) it returned a resource. So today `$conn` is an object even in procedural style – it behaves like a handle for backward compatibility.

### Handling a failed connection
```php
if (!$conn) {
    die(json_encode(
        [
            "error" => "Database connection failed: " . mysqli_connect_error()
        ]
    ));
}
```
1. `if (!$conn)` – checks if the connection failed (`!` means "not").
2. `die(...)` – immediately **stops the script** and outputs the message passed in, so the rest of the code doesn't run.
3. `json_encode([...])` – converts the PHP array to a JSON string (easy for browsers/APIs to read). The array has one key `"error"`.
4. `"Database connection failed: " . mysqli_connect_error()` – builds the message. `mysqli_connect_error()` returns the real reason (wrong password, server not found …). The `.` operator concatenates strings.

**In simple terms:** check if the connection failed → if yes, stop everything → send back a JSON error message with the reason.

## Creating and selecting a database
```php
$createDatabase = "CREATE DATABASE IF NOT EXISTS movie";
mysqli_query($conn, $createDatabase);
mysqli_select_db($conn, 'movie');
```
1. Stores an SQL command in `$createDatabase`: create a database named `movie` **if it doesn't already exist** (`IF NOT EXISTS` prevents errors).
2. `mysqli_query($conn, $createDatabase);` – sends the SQL command to the MySQL server using the active connection.
3. `mysqli_select_db($conn, 'movie');` – tells PHP to use the `movie` database for all upcoming queries. Without this you'd have a connection to MySQL but no database selected.

## Getting a movie title from the URL
```php
$movie = isset($_GET['movietitle']) ? $_GET['movietitle'] : "Avatar";
```
1. `$_GET['movietitle']` looks for a value in the URL query string, e.g. `http://example.com/page.php?movietitle=Inception`.
2. `isset(...)` checks that the parameter exists and is not null.
3. `? :` is the **ternary operator** – shorthand `if…else`: `condition ? value_if_true : value_if_false`.

If `movietitle` exists in the URL, `$movie` gets that value; otherwise it defaults to `"Avatar"`.
- `page.php?movietitle=Titanic` → `$movie = "Titanic"`
- `page.php` (no parameter) → `$movie = "Avatar"`

## Movie app: select, fetch from an API, insert
```php
$selectAllData = "SELECT * FROM movie WHERE title = '$movie'";
$result = mysqli_query($conn, $selectAllData);

if (mysqli_num_rows($result) == 0) {
    $url = "https://www.omdbapi.com/?t=" . $movie . "&apikey=YOUR_API_KEY";
    $response = file_get_contents($url);
    $data = json_decode($response, true);

    $title  = $data['Title'];
    $poster = $data['Poster'];
    $genre  = $data['Genre'];
    $writer = $data['Writer'];

    $insertData = "INSERT INTO movie (title, genre, writer, poster)
                   VALUES ('$title', '$genre', '$writer', '$poster')";
    // execute the SQL query
    mysqli_query($conn, $insertData);
}
```
**Step by step**
1. `SELECT * FROM movie WHERE title = '$movie'` – look in the `movie` table for a record whose title matches `$movie`.
2. `mysqli_query(...)` – run the query; `$result` holds the rows found (if any).
3. `mysqli_num_rows($result) == 0` – no rows returned → the movie isn't in our database yet → run the `if` block.
4. Build the **OMDb API** URL asking for movie details by title (e.g. `https://www.omdbapi.com/?t=Inception&apikey=YOUR_API_KEY`).
5. `file_get_contents($url)` – sends a request to the API and gets the raw JSON response.
6. `json_decode($response, true)` – converts the JSON into a PHP **associative array**.
7. Extract values: `Title`, `Poster` (image URL), `Genre`, `Writer`.
8. Build an `INSERT` statement to save the movie details.
9. `mysqli_query($conn, $insertData)` – execute the insert.

**In simple terms:** check whether the movie is in the database → if not, fetch details from the OMDb API → save title, genre, writer and poster in the database.

> ⚠️ **Security:** putting `$movie` straight into SQL (and the API values into `INSERT`) is vulnerable to **SQL injection**. In real projects use **prepared statements** (`mysqli_prepare` / `bind_param`) – mysqli supports them (see the mysqli section).

## Returning rows as JSON
```php
$result = mysqli_query($conn, $selectAllData);
$rows = [];
while ($row = mysqli_fetch_assoc($result)) {
    $rows[] = $row;
}
$json_data = json_encode($rows);
echo $json_data;
mysqli_close($conn);
```
1. Run the SQL query; `$result` holds the returned rows.
2. `$rows = [];` – an empty array to collect all fetched rows.
3. `while ($row = mysqli_fetch_assoc($result)) { $rows[] = $row; }` – loops through each row. `mysqli_fetch_assoc()` fetches **one row at a time as an associative array** (column names as keys); each row is appended to `$rows`.
4. `json_encode($rows)` – converts the whole array into a JSON string, easy to send to a browser/JS app.
5. `echo $json_data;` – outputs the JSON to the client:
   ```json
   [
     {"title":"Avatar","genre":"Action","writer":"James Cameron","poster":"..."},
     {"title":"Titanic","genre":"Drama","writer":"James Cameron","poster":"..."}
   ]
   ```
6. `mysqli_close($conn);` – closes the database connection to free resources (good practice).

**In simple terms:** run the query → collect all rows into an array → convert to JSON → send to the client → close the connection.

## Bug: empty `movietitle=` parameter
```php
$movie = isset($_GET['movietitle']) ? $_GET['movietitle'] : "Baahubali";
```
If no title is passed, the front end fetches:
`http://localhost/phpDatabaseJsMovieApp/connection.php?movietitle=`

Notice the **empty value** after `movietitle=`. `isset($_GET['movietitle'])` is **true** (the parameter exists) but its value is empty (`""`). So `$movie` is an empty string, **not** the default title.

**Why it fails**
- `$movie = ""` → the SQL becomes `SELECT * FROM movie WHERE title = ''` – finds nothing.
- Then OMDb is called with `?t=` (no title) and returns an error page / invalid JSON.

**How to fix** – check not only that the parameter exists, but that it has a **non-empty value**:
```php
$movie = !empty($_GET['movietitle']) ? $_GET['movietitle'] : "Avatar";
```
- If `movietitle` is missing **or empty** → `$movie` defaults to `"Avatar"`.
- If it has a value → `$movie` uses that.

---

## Software architecture
A **high-level structure of a system** that defines how components are organised and interact with each other. It focuses on:
- **describing how a system is designed**
- **structure and communication**

Common types: **Monolithic, SOA** (Service-Oriented Architecture), **Microservices, Client-server**.

### Monolithic architecture
The entire application is built as **a single unit**.

![Monolithic architecture](../assets/level-4-semester-1/week-08/img-008-000.png)

Key features:
- Single codebase
- All components are **tightly coupled**
- Deployed as **one application**

**Advantage:** easy to develop and simple to deploy.
**Disadvantage:** as the user base grows it's much harder to maintain and scale.

### Microservices architecture
Divides an application into **smaller independent services**. Every feature is created separately and independently.

![Microservices architecture](../assets/level-4-semester-1/week-08/img-009-001.png)

Key features:
- **Loosely coupled** services
- Communication via **APIs**
- Every service focuses on a **specific business capability**

**Advantage:** highly scalable, flexible and manageable.
**Disadvantage:** as the system/feature set grows it can become complex and harder to manage.

![Monolithic vs microservice architecture](../assets/level-4-semester-1/week-08/img-009-002.png)

> **NOTE:** in the **weather application** of the *assignment – prototypes*, we used a **monolithic architecture**.

---

## HTTP methods
HTTP methods are used in PHP to interact with servers and perform actions like **retrieving, sending, updating or deleting**.

![HTTP methods between client and server](../assets/level-4-semester-1/week-08/img-010-003.png)

| Method | Purpose |
|--------|---------|
| **GET** | Retrieves data from a server **without changing it** |
| **POST** | Sends **new** data to the server to **create** a resource |
| **PUT** | **Updates or replaces** an existing resource with new data |
| **DELETE** | **Removes** a resource from the server |

### Key differences
- GET is **read-only**; POST, PUT and DELETE **modify** server data.
- POST creates something new, PUT updates/replaces, DELETE removes.
- GET requests are **safe and idempotent** (repeating them doesn't change anything). PUT and DELETE are **idempotent** (repeating them has the same effect). **POST is not** idempotent (repeating it may create duplicates).

### Let's clarify POST
- POST does send data from the client (user/browser/app) to the server.
- The server processes the data and **responds** with something – often newly created resources, confirmation messages or even query results.
- But the **primary purpose** of POST is *submission/creation*, not retrieval. If you just want to *get* data without changing anything, **GET** is the correct method.

Think of it like this:
- **GET** = "Show me the menu."
- **POST** = "Here's my order." (You give data to the server and it may give you back a receipt or confirmation.)

POST involves sending data from the user to the server, but its intent is **creating or triggering an action** with that data – not simply retrieving.

### Detecting the HTTP method
Use `$_SERVER['REQUEST_METHOD']`:
```php
<?php
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo "This is a GET request.";
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "This is a POST request.";
}
?>
```

### Handling GET requests
GET retrieves data. Parameters are sent via the **URL query string** and read with `$_GET`.
```php
<?php
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['name'])) {
        echo "Hello, " . htmlspecialchars($_GET['name']);
    } else {
        echo "No name provided.";
    }
}
```

### Handling POST requests
POST sends data to the server, usually to create or update resources. Data is sent in the **request body** and read with `$_POST`.
```php
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['email'])) {
        echo "Email received: " . htmlspecialchars($_POST['email']);
    } else {
        echo "No email provided.";
    }
}
?>
```

## Hash parameters vs query parameters

### Hash parameters
1. Used for **frontend navigation and routing**
2. Start with the `#` character in the URL
3. Data is **not sent to the server**
4. Changing them in the address bar does **not reload** the page
5. Useful for **SPA** (single-page application) routing

Format: `https://en.wikipedia.org/wiki/HTML#History`

### Query parameters
1. Used to **send data to the server**
2. Format: `key=value`
3. Start with the `?` character in the URL
4. Multiple parameters are joined with `&`
5. Accessible in PHP using `$_GET`
6. The page **reloads** when values are changed

Format: `https://shop.com/products?category=shoes&price=50-100`

**Search and filtering example:** `https://example.com/search?q=shoes&brand=nike&price=1000-7000`
- `q = shoes` (search term)
- `brand = nike` (filter shoes by brand)
- `price = 1000-7000` (price range)

Read in PHP with `$_GET['q']`, `$_GET['brand']`, `$_GET['price']`.

---

## JSON handling in PHP
JSON is:
- A **lightweight data-interchange format**
- Easy for humans to read and write
- Easy for machines to parse and generate

**Key functions**
- `json_encode()` – converts PHP arrays/objects → JSON strings
- `json_decode()` – converts JSON strings → PHP arrays/objects

### `json_encode()`
```php
<?php
$users = [
    [
        "name"   => "Alice",
        "age"    => 25,
        "skills" => ["PHP", "JavaScript", "SQL"]
    ],
    [
        "name"   => "Bob",
        "age"    => 30,
        "skills" => ["Python", "Django", "Flask"]
    ]
];

// encode PHP array → JSON
$jsonData = json_encode($users, JSON_PRETTY_PRINT);

// display JSON
echo $jsonData;
```
Output:
```json
[
    {
        "name": "Alice",
        "age": 25,
        "skills": [
            "PHP",
            "JavaScript",
            "SQL"
        ]
    },
    {
        "name": "Bob",
        "age": 30,
        "skills": [
            "Python",
            "Django",
            "Flask"
        ]
    }
]
```

### `json_decode()`
```php
<?php
$json = '[
    {
        "name": "Alice",
        "age": 25,
        "skills": ["PHP", "JavaScript", "SQL"]
    },
    {
        "name": "Bob",
        "age": 30,
        "skills": ["Python", "Django", "Flask"]
    }
]';

// decode to associative array (second argument = true)
$dataObject = json_decode($json, true);
echo "<br>";
var_dump($dataObject);
```
`var_dump()` shows an `array(2) { [0]=> array(3) { ["name"]=> string(5) "Alice" ["age"]=> int(25) ["skills"]=> array(3) {...} } ... }`.

## Headers in PHP
Headers are used to **send additional information between client and server**.

**Why use headers?**
- Tell the browser the **type of response**
- Important for APIs
- Ensure correct data handling

**Common header:**
```php
header("Content-Type: application/json");
```
It tells the browser (or client) that the data being sent from the server is in **JSON format**.

**HTTP request and response headers** – the browser sends *request headers* (e.g. `GET / HTTP/1.1`, `Host`, `User-Agent`, `Accept`, `Connection`) and the server replies with a *status line* (`HTTP/1.1 200 OK`), *response headers* (`Server`, `Content-Type`, `Content-Length`, `Cache-Control` …), a **blank line**, and then the *response message body* (e.g. `<h1>My Home page</h1>`). The status line and headers together make the response message header.

## API in PHP
A simple PHP API that returns JSON:
```php
<?php
// Tell the client (server) is returning JSON
header("Content-Type: application/json");

// Sample data (normally from a database)
$users = [
    ["id" => 1, "name" => "Samir"],
    ["id" => 2, "name" => "John"]
];

// Return the JSON response
echo json_encode($users);
```
Visiting `http://localhost/api.php` shows:
```json
[
  { "id": 1, "name": "Samir" },
  { "id": 2, "name": "John" }
]
```

### `file_get_contents()`
Reads the contents of a file (or URL) into a **string**.
```php
<?php
$fileContent = file_get_contents("example.txt");
echo $fileContent;
?>
```

**Using it to call an API (OMDb):**
```php
<?php
$url = "http://www.omdbapi.com/?i=tt3896198&apikey=YOUR_API_KEY";

$response = file_get_contents($url);

if ($response === FALSE) {
    echo "Error fetching data.";
} else {
    $data = json_decode($response, true);

    if ($data && isset($data['Title'])) {
        echo "<h1>" . $data['Title'] . "</h1>";
        echo "<p><strong>Year:</strong> "     . $data['Year']     . "</p>";
        echo "<p><strong>Genre:</strong> "    . $data['Genre']    . "</p>";
        echo "<p><strong>Director:</strong> " . $data['Director'] . "</p>";
        echo "<p><strong>Plot:</strong> "     . $data['Plot']     . "</p>";
        echo "<img src='" . $data['Poster'] . "' alt='Poster'>";
    } else {
        echo "Error: No data found.";
    }
}
?>
```
The API returns JSON such as `{ "Title": "Guardians of the Galaxy Vol. 2", "Year": "2017", "Rated": "PG-13", "Released": "05 May 2017", "Runtime": "136 min", "Genre": "Action, Adventure, Comedy", "Director": "James Gunn", "Writer": "...", "Actors": "...", "Plot": "...", "Poster": "https://...", "Ratings": [ ... ] }`.

**Alternatives to `file_get_contents()`:** `curl`, `HTTP_Request2`, `Guzzle`.

---

## mysqli (MySQL Improved)
A **PHP extension for interacting with MySQL databases**. It offers:
- **Object-oriented and procedural** approaches
- Better performance and security than the older `mysql` extension

**Key features**
- Supports **prepared statements**
- Supports multiple statements
- Enhanced debugging capabilities

### Fetch methods
| Function | What it returns |
|----------|-----------------|
| `mysqli_fetch_row()` | A single row as a **numerically indexed array**. Useful when column names aren't needed. |
| `mysqli_fetch_array()` | A single row as **both associative and numeric arrays**. Uses more memory than the others. |
| `mysqli_fetch_object()` | A single row as an **object**; fields accessed with `->`. |
| **`mysqli_fetch_assoc()`** | A single row as an **associative array** – keys are the column names. |

### Connecting to a database
Using both object-oriented and procedural methods, and handling connection errors gracefully.

**Object-oriented approach**
```php
<?php
$host     = "localhost";
$username = "root";
$password = "";
$database = "test_db";

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully!";
?>
```

**Procedural approach** *(the more preferred one in these notes)*
```php
<?php
// Database credentials
$host     = "localhost";
$username = "root";
$password = "";
$database = "test_db";

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully!";
?>
```

## Basic queries

**INSERT**
```php
<?php
// Insert data
$sql = "INSERT INTO users (name, email) VALUES ('John Doe', 'john@example.com')";
if (mysqli_query($conn, $sql)) {
    echo "New record created successfully.";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
```

**SELECT**
```php
<?php
// Select data
$sql = "SELECT id, name, email FROM users";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "ID: " . $row["id"] . " - Name: " . $row["name"] . " - Email: " . $row["email"] . "<br>";
    }
} else {
    echo "0 results.";
}
?>
```

**UPDATE**
```php
<?php
// Update data
$sql = "UPDATE users SET name='Jane Doe' WHERE id=1";

if (mysqli_query($conn, $sql)) {
    echo "Record updated successfully.";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
```

**DELETE**
```php
<?php
// Delete data
$sql = "DELETE FROM users WHERE id=1";

if (mysqli_query($conn, $sql)) {
    echo "Record deleted successfully.";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
```
