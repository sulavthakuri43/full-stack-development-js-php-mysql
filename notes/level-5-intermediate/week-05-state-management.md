# Week 5 – Inter-Page Connectivity \& State Management

> \*\*Level 5 · Semester 1 · 5CS045 Full Stack Web Development\*\*
> HTTP statelessness, passing data, cookies, sessions, and a login with password hashing. \*(Lecture 5 + Tutorial 5)\*

> 🔁 \*\*Recap from Level 4 / earlier weeks:\*\* `$\_GET`, `$\_POST`, `$\_SERVER\['REQUEST\_METHOD']`, `isset`/`??` and `htmlspecialchars()` come from \[Level 4 – Week 6](../level-4-semester-1/week-06-php-basics.md); PDO and the redirect-after-saving pattern come from \[Week 4](week-04-database-interaction.md). The localStorage / JWT idea was in \[Level 4 – Week 10](../level-4-semester-1/week-10-client-side-storage.md). This file concentrates on the new material: \*\*cookies, sessions and authentication\*\*.

**Last week:** CRUD with PDO · strict validation · secure uploads · dynamic listings (search, filter, paginate with `$\_GET`). **This week:** make those pages *remember who the user is*.

**Learning outcomes**

* Explain why HTTP is stateless, and decide where state should live.
* Pass data between pages with links, forms, redirects and headers.
* Use cookies and sessions safely, from `session\_start()` to logout.
* Build a login with password hashing and protected pages.

## Contents

1. [State management](#1-state-management)
2. [Passing data between pages](#2-passing-data-between-pages)
3. [Cookies in practice](#3-cookies-in-practice-tutorial)
4. [Sessions](#4-sessions)
5. [Authentication](#5-authentication)
6. [Summary, check questions, mini-login](#6-summary-and-check-your-knowledge)

\---

## 1\. State management

### 1.1 HTTP forgets everything

```
Browser                                   Server
GET /cart.php?add=7     ─────────────►   200 OK: item added       (Request 1)
GET /checkout.php       ─────────────►   "Your cart is empty"     (Request 2)
```

Request 2 carries nothing that links it to request 1, so the server can't tell the cart is yours. **HTTP is stateless – memory must travel with every request.**

**State** = what an app must remember about a user *between requests* (e.g. *logged in as Sita*, *3 items in the cart*, *language: Nepali*). Without state, every click starts from zero: no login, no cart.

### 1.2 Two places state can live

||**Client-side (in the browser)**|**Server-side (on the server)**|
|-|-|-|
|Examples|Cookie · localStorage · hidden form field|Session file · database row|
|Who can see it?|**Visible and editable by the user**|**Private, and trusted for decisions**|

**Client-side options**

|Type|What it is|Example|
|-|-|-|
|**Cookie**|A small value the browser sends back with every request|`theme=dark`|
|**localStorage**|Kept by JavaScript; **never sent with requests**|`setItem('tab', 'orders')`|
|**Hidden field**|A value carried inside the page's own form|`type="hidden" value="2"`|

> All three are visible and editable: \*\*fine for a theme, never for a login.\*\*

### 1.3 Which side should hold it?

> \*\*Ask: if the user edits it, does anything bad happen?\*\*

* **No harm done → keep it client-side:** theme · open tab · page number (`theme=dark`).
* **They would gain something → keep it on the server:** login · role · cart price (`$\_SESSION\['user\_id'] = 42`).

**Client or server? (lecture exercise)**

|Item|Where|
|-|-|
|Whether the visitor is logged in|**Server**|
|Which settings tab was last open|**Client**|
|The cart total at checkout|**Server**|
|The page you're on in a long list|**Client**|

> If editing it could compromise the system, keep it on the server.

## 2\. Passing data between pages

### 2.1 Three ways to carry data

|Route|Where it travels|Use for|Example|
|-|-|-|-|
|**`$\_GET`**|In the URL query string|Visible and bookmarkable: page numbers, filters, search|`products.php?page=2`|
|**`$\_POST`**|In the request body|Not shown in the URL: forms that change data|`page=2` (in the body)|
|**Header**|In a request header|Out of sight; used by APIs, often for tokens|`X-Page: 2`|

> Whichever route it takes, the server must still \*\*validate\*\* what arrives.
> \*\*Rule of thumb:\*\* GET to \*look at\* something, POST to \*change\* something.

### 2.2 `$\_GET` – data in the URL

`https://shop.example/products.php?category=audio\&page=2` → `?` starts the query string, `key=value` pairs are joined with `\&`.

```php
$category = $\_GET\['category'] ?? '';      // 'audio'
$page     = (int) ($\_GET\['page'] ?? 1);   // 2   (?? 1 = default if missing; (int) makes it a number)
```

> A URL shows up in history and logs – \*\*never put a password in it.\*\*

### 2.3 `$\_POST` – data in the body

```html
<form method="post" action="add-to-cart.php">
  <input type="hidden" name="product\_id" value="7">
  <input type="number" name="qty" value="1">
  <button type="submit">Add to cart</button>
</form>
```

What the browser sends:

```
POST /add-to-cart.php HTTP/1.1
Host: shop.example

product\_id=7\&qty=1
```

The name of each input becomes the key in `$\_POST`. **A hidden field is not secret – the user can still edit it.**

**Detecting which method arrived (tutorial)**

```php
<form method="post">
  <input type="text" name="username">
  <button type="submit">Send</button>
</form>

<?php
if ($\_SERVER\['REQUEST\_METHOD'] === 'POST') {          // runs only after the form is submitted
    $name = trim($\_POST\['username'] ?? '');           // trim() cleans the input
    echo "Hello, " . htmlspecialchars($name);         // htmlspecialchars() makes it safe to print
}
?>
```

*Try it:* submit the form, then look at the address bar – nothing was added to the URL. For GET, open `page.php?page=3`, change the number and reload.

### 2.4 Custom HTTP headers

```
GET /api/products HTTP/1.1
Host: shop.example
Accept: application/json
Authorization: Bearer eyJhbGci…
X-Page: 2
```

Headers carry extra information outside the URL and body. APIs often send a **login token** this way instead of a cookie. PHP sees `X-Page` as `$\_SERVER\['HTTP\_X\_PAGE']`.

### 2.5 Linking pages together

```
products.php  ──link──►  product.php?id=7  ──form (POST)──►  cart.php?id=7
 (list)                    (one product)                      (your cart)
redirect after saving:  header('Location: products.php')
```

**Every page is a fresh request: send along what it needs.**

### 2.6 The limits of cookies

What if we stored *everything* (identity, role, cart) in cookies?

* ✕ One cookie holds only about **4 KB**
* ✕ The user can **edit them** – even a `role` or `user\_id`
* ✕ Passwords or hashes must **never** go there
* ✕ Arrays and larger data are awkward to fit

> \*\*Anything that matters must live on the server. That's called a session.\*\*

## 3\. Cookies in practice

### 3.1 What is a cookie?

A small piece of data the **server asks the browser to keep** and send back with every later request.

* **≈ 4 KB** – the most one cookie can hold
* **Automatic** – sent with every request to that site
* **In the browser** – so the user can see, edit or delete it

### 3.2 Setting a cookie

`setcookie()` adds a `Set-Cookie` header to the response.

```php
<?php
setcookie(
    "username",     // name
    "Ram",          // value
    time() + 3600,  // expires in 1 hour
    "/"             // path: the whole site
);
echo "Cookie has been set!";
?>
```

* **Call it before any HTML output**, or PHP warns *"headers already sent"*.
* One cookie holds about 4 KB at most.
* *Try it:* run it, then open DevTools → Application → Cookies and find `username`.

**Better, with flags (lecture version)**

```php
// remember the chosen theme for 30 days
setcookie('theme', 'dark', \[
    'expires'  => time() + 60 \* 60 \* 24 \* 30,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);

// on any later request
$theme = $\_COOKIE\['theme'] ?? 'light';
```

`expires` sets the lifetime – without it, the cookie dies with the browser. `$\_COOKIE` has the value from the **next request** on.

### 3.3 Reading a cookie

```php
<?php
if (isset($\_COOKIE\["username"])) {                       // check it exists first
    $user = $\_COOKIE\["username"];
    echo "Welcome back, " . htmlspecialchars($user);     // users can edit cookies → escape
} else {
    echo "Cookie not set";
}
?>
```

`$\_COOKIE` holds the cookies the browser sent **with this request**.

### 3.4 Why is my new cookie not there yet?

```
Request 1:  GET /set-cookie.php                      → 200 OK + Set-Cookie: username=Ram
Request 2:  GET /set-cookie.php + Cookie: username=Ram → 200 OK: Welcome back, Ram
```

`$\_COOKIE` is filled **from the request**. A new cookie only exists in the *response*, so it appears from request 2 on. *Set it now, read it on the next request – reload the page to see it.*

### 3.5 Deleting a cookie

An expiry date **in the past** makes the browser delete the cookie.

```php
<?php
// 1. ask the browser to delete it
setcookie("username", "", time() - 3600, "/");

// 2. remove it from this request too
unset($\_COOKIE\["username"]);      // only clears the copy in the current request
?>
```

**Use the same path as when you set it, or the delete fails.**

### 3.6 How long does a cookie live?

|Type|Set by|Lifetime|
|-|-|-|
|**Session cookie**|no `expires`|gone when the browser closes|
|**Persistent cookie**|`expires` set|kept until its date, even after a restart|

PHP's own `PHPSESSID` is a session cookie by default. **Lifetime is a security decision:** keep anything sensitive short-lived.

## 4\. Sessions

*Giving the server a memory.* A session is:

* **Private** – on the server, for one visitor only
* **Lasting** – survives across many requests
* **Off the URL** – never in a link or the address bar
* **Linked by a cookie** – PHP finds it through one small cookie

In PHP, that memory is the **`$\_SESSION` array**.

### 4.1 Server-side state

```
Browser (holds only a key)  ── PHPSESSID=8f3a… sent with every request ──►  Server (keeps the real data)
                                                                              user\_id = 42
                                                                              role    = customer
                                                                              cart    = \[7, 12, 31]
```

The key means nothing alone: the real data never leaves the server.

### 4.2 Starting a session

`session\_start()` must run **first – before any HTML or even a blank line.** If HTML has already gone out, PHP can't send the session cookie.

```php
<?php                       // ✓ Correct
session\_start();
?>
<h1>Shop</h1>
```

```php
<h1>Shop</h1>              <!-- ✕ Too late -->
<?php
session\_start();           // already too late
```

### 4.3 Reading and writing `$\_SESSION`

```php
// add-to-cart.php
session\_start();
$\_SESSION\['cart']\[] = $productId;          // remember the product they added

// cart.php (next request)
session\_start();
$cart = $\_SESSION\['cart'] ?? \[];
echo count($cart) . ' items';
```

`$\_SESSION` is an ordinary array that PHP saves for you after every request. **Every page that reads or writes it must call `session\_start()` first.**

**Tutorial – start, read, manage**

```php
<?php
session\_start();
$\_SESSION\["username"] = "Ram";
$\_SESSION\["user\_id"] = 123;
$\_SESSION\["logged\_in"] = true;
echo "Welcome, " . $\_SESSION\["username"];
?>
```

*Try it:* make a second page that calls `session\_start()` and echoes the username.

```php
<?php
session\_start();
if (isset($\_SESSION\["username"])) {
    echo "User is logged in";
}
unset($\_SESSION\["username"]);   // remove just that one variable
session\_destroy();              // end the whole session (deletes session data on the server)
?>
```

> After `session\_destroy()` the key cookie stays, but points to nothing.

### 4.4 What is `PHPSESSID`?

```
Browser                      Server                          Session files
  ◄── Set-Cookie: PHPSESSID=8f3a… (first response)
  ── Cookie: PHPSESSID=8f3a… (every request after) ──►  open sess\_8f3a…
```

The cookie holds **only a random lookup key, never who you are.** On the college server each student's session files live in `\~/.sessions`.

### 4.5 Session IDs

```php
<?php
session\_start();
echo session\_id();           // current ID
session\_regenerate\_id(true); // new ID for the same session
echo session\_id();           // a different ID
?>
```

`true` also **deletes the old session file**, not just the ID. Call it **right after a successful login** so an old ID stops working.

### 4.6 Flash messages across a redirect

Week 4 taught *redirect after saving*; now we also show a meaningful message – **once**.

```php
// save.php
$\_SESSION\['flash'] = 'Product saved.';
header('Location: products.php');
exit;

// products.php
if (isset($\_SESSION\['flash'])) {
    echo htmlspecialchars($\_SESSION\['flash']);
    unset($\_SESSION\['flash']);       // show once
}
```

### 4.7 Flags for session cookies

Set these **before `session\_start()`**, so the first cookie is protected.

```php
session\_set\_cookie\_params(\[
    'httponly' => true,
    'secure'   => true,
    'samesite' => 'Lax',
]);
session\_start();
```

|Flag|What it does|
|-|-|
|**HttpOnly**|Hidden from JavaScript, so a script can't steal it|
|**Secure**|Sent only over **HTTPS**, never plain HTTP|
|**SameSite=Lax**|Left off most requests that come from other sites|

> \*\*Practical note (added):\*\* on a local `http://localhost` setup, `'secure' => true` may stop the session cookie being kept, so logins appear to "forget" you. Use `secure` on the live HTTPS server and turn it off only for local testing.

### 4.8 A secure session lifecycle

1. **Start** – `session\_start()` at the top of every page
2. **Regenerate** – `session\_regenerate\_id(true)` right after a successful login
3. **Destroy** – `session\_destroy()` when the user logs out

### 4.9 Session fixation attacks

1. **Planted** – an attacker makes the victim use a known session ID.
2. **Logged in** – the victim logs in; that same ID is now logged in.
3. **Hijacked** – the attacker reuses the ID and is logged in as the victim.

> \*\*The fix:\*\* call `session\_regenerate\_id(true)` right after login. The planted ID stops working.

### 4.10 Cookies vs sessions

||Cookies|Sessions|
|-|-|-|
|**Stored**|In the browser|On the server|
|**Size**|About 4 KB|No practical limit|
|**User can see it?**|Yes, and edit it|No, only its ID|
|**Found by**|Its own name|A session ID cookie|

> \*\*Cookies for small, harmless preferences; sessions for anything that matters.\*\*

## 5\. Authentication

A session *remembers* someone. **Authentication** checks whether they are who they say they are. Cookies and sessions store state but never ask *"who are you?"* – without authentication, a session is just a memory of someone we never checked.

### 5.1 Authentication vs authorisation

||**Authentication**|**Authorisation**|
|-|-|-|
|Question|**Who are you?**|**What may you do?**|
|When|Proved once, at login|Checked on **every page** (e.g. only admins may delete)|
|PHP|`password\_verify()`|`$\_SESSION\['role'] === 'admin'`|

*(See also* [*Level 4 – Week 10*](../level-4-semester-1/week-10-client-side-storage.md#authentication-vs-authorization)*.)*

### 5.2 Never store plain-text passwords

|email|password (✕ plain text)|
|-|-|
|sita@example.com|nepal123|
|ram@example.com|password1|

|email|password\_hash (✓ hashed)|
|-|-|
|sita@example.com|`$2y$10$Jx9pQ…`|
|ram@example.com|`$2y$10$Lk2wE…`|

A leak exposes plain passwords at once; **hashes can't be reversed.**

### 5.3 Password hashing in PHP

```php
// register.php: store only the hash
$hash = password\_hash($password, PASSWORD\_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO users (email, password\_hash) VALUES (?, ?)");
$stmt->execute(\[$email, $hash]);

// login.php: compare an attempt with the stored hash
$ok = password\_verify($password, $user\['password\_hash']);
```

* `PASSWORD\_DEFAULT` picks today's strongest algorithm and **adds a salt**.
* `password\_verify()` hashes the attempt and compares; **nothing is reversed.**

### 5.4 The login flow

1. **Receive** the email and password
2. **Find** the user by email
3. **Check** with `password\_verify()`
4. **Regenerate** a new session ID
5. **Store** `user\_id` in `$\_SESSION`
6. **Protect** – every page checks it

### 5.5 The login in code

```php
// login.php
$email = $\_POST\['email'] ?? '';
$pass  = $\_POST\['password'] ?? '';
$stmt = $pdo->prepare("SELECT \* FROM users WHERE email = ?");
$stmt->execute(\[$email]);
$user = $stmt->fetch();
if ($user \&\& password\_verify($pass, $user\['password\_hash'])) {
    session\_regenerate\_id(true);
    $\_SESSION\['user\_id'] = $user\['id'];
    header('Location: dashboard.php');
    exit;
}
$error = 'Wrong email or password.';   // same message either way
```

Steps: read the form → find the user → verify password → fresh session ID → remember the user. Using the **same error message** whether the email or the password was wrong doesn't reveal which emails exist.

### 5.6 Protecting a page

```php
<?php
// auth.php
session\_start();
if (!isset($\_SESSION\['user\_id'])) {       // true only if user\_id was stored at login
    header('Location: login.php');        // send the visitor to the login page instead
    exit;                                 // stops the script, so nothing below it runs
}
```

Then put this as the **first line of every protected page**:

```php
require 'auth.php';
```

### 5.7 Logging out properly

```php
// logout.php
session\_start();
session\_unset();                                         // empties the $\_SESSION array
session\_destroy();                                       // deletes the session file on the server
setcookie(session\_name(), '', time() - 3600, '/');       // tells the browser to forget the cookie
header('Location: login.php');
exit;
```

**Logout is not just a redirect:** it clears and destroys the session.

### 5.8 Industry example: IngTech

**Before login** – Session storage is empty: nothing about the user yet.

!\[IngTech before login](../assets/level-5-semester-1/week-05/ingtech-before-login.png)

**After login** – an `att-current-user` entry sits in Session storage, **encrypted**. It is kept in the browser, so it has to be encrypted: *anyone can read browser storage.* A PHP session keeps its data on the server.

!\[IngTech after login](../assets/level-5-semester-1/week-05/ingtech-after-login.png)

## 6\. Summary and check your knowledge

### Summary

1. HTTP is stateless: every request starts with no memory.
2. Links, forms and headers carry data for one request.
3. Cookies live in the browser: small, visible and editable.
4. Sessions keep private data on the server, found by one cookie.
5. Regenerate the ID at login; destroy the session at logout.
6. Store only hashes; check them with `password\_verify()`.

### Check your knowledge

|Question|Answer|
|-|-|
|**Q1.** Why must `session\_start()` come before any HTML?|It needs to send the session cookie in the response headers; once HTML has gone out, headers can't be sent|
|**Q2.** A cookie says `role=admin`. What could a user do, and where should the role live?|They can edit the cookie and make themselves admin. The role should live on the server, in `$\_SESSION` (or the database)|
|**Q3.** Why regenerate the session ID straight after login?|To stop **session fixation**: a planted ID stops working once a fresh ID is issued|

### A tiny login

Three files: **login.php** (form posts a username → save it in `$\_SESSION` → regenerate the ID → go to `profile.php`), **profile.php** (start the session; no username? send to `login.php`; otherwise greet by name), **logout.php** (start the session → destroy it → back to `login.php`).

**Sample solution:**

```php
<?php // login.php
session\_start();
if ($\_SERVER\['REQUEST\_METHOD'] === 'POST') {
    $name = trim($\_POST\['username'] ?? '');
    if ($name !== '') {
        session\_regenerate\_id(true);
        $\_SESSION\['username'] = $name;
        header('Location: profile.php');
        exit;
    }
}
?>
<form method="post">
  <input type="text" name="username">
  <button type="submit">Log in</button>
</form>
```

```php
<?php // profile.php
session\_start();
if (!isset($\_SESSION\['username'])) {
    header('Location: login.php');
    exit;
}
echo "Hello, " . htmlspecialchars($\_SESSION\['username']);
```

```php
<?php // logout.php
session\_start();
session\_destroy();
header('Location: login.php');
exit;
```

> \*\*Hint from the tutorial:\*\* `header('Location: login.php'); exit;` sends the visitor to another page.

### References

PHP Manual: Sessions · `setcookie()` · Password hashing · Regenerating the session ID · W3Schools PHP Sessions.
**Further learning:** OWASP *Session Management*, *Authentication* and *Password Storage* cheat sheets · MDN *Using HTTP cookies* · *PHP The Right Way* (security section) · Chrome DevTools Application panel for viewing and editing cookies.

