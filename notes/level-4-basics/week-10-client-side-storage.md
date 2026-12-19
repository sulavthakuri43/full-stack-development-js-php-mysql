# Week 10 – Client-Side Storage, Web Hosting, JWT and Auth

> **Level 4 · Semester 1 · Full Stack Development**

## Contents
- [Client-side vs server-side storage](#client-side-vs-server-side-storage)
- [The stateless nature of the web](#the-stateless-nature-of-the-web)
- [Types of client-side storage](#types-of-client-side-storage)
- [Web Storage API](#web-storage-api)
- [Local storage vs session storage](#local-storage-vs-session-storage)
- [Web hosting](#web-hosting)
- [Deployment](#deployment)
- [JWT](#jwt-json-web-token)
- [Authentication vs authorization](#authentication-vs-authorization)

---

## Client-side vs server-side storage
- **Client-side storage** – data is stored directly on the **user's device/browser** (`localStorage`, `sessionStorage`, cookies, app-specific storage). It's tied to the browser and persists even after the page is closed (unless cleared). "Local storage" usually means client-side storage.
- **Server-side storage** – data is stored on a **remote server** managed by the application backend (e.g. an external database). Requires communication between client and server, typically via APIs or databases.

## The stateless nature of the web
- HTTP is **stateless**: each request is independent; the server doesn't remember previous requests. Every request is treated as new.
- **Challenges:** can't remember logged-in users · user preferences (theme, language) · shopping-cart items.
- No continuity → poor user experience.
- **Solution:** **client-side storage** – store data in the browser itself. It helps maintain state across requests, so the application can:
  - remember user info
  - save user preferences
  - improve performance

### When is it useful?
- Quick, network-independent access to data
- Storing user preferences (custom widgets, font size, colour …)
- Storing a session of previous activity (logged-in account, shopping cart)
- Saving data locally for **offline use** (offline cache)

## Types of client-side storage
1. **Cookies**
2. **Web Storage API** (local storage and session storage)
3. **IndexedDB API** (a full-blown database in the browser)

## Web Storage API
Lets websites store data in the browser as **key-value pairs**. Easy to use; stores data as **strings** or JSON. Two types: **Local Storage** and **Session Storage**.

### Local storage
Available via the `window.localStorage` property (part of the `Window` interface in JS, which represents a window containing a DOM document).

**Five methods**
| Method | Description |
|--------|-------------|
| `setItem()` | Add a key and value |
| `getItem()` | Get an item by key |
| `removeItem()` | Remove an item by key |
| `clear()` | Clear all of localStorage |
| `key()` | Returns the name of the key at a numerical index |

**Strings**
```js
// Save data
localStorage.setItem("username", "Ram Sharma");
localStorage.setItem("theme", "dark");

// Retrieve data
const user = localStorage.getItem("username");
console.log(user);

// Remove a specific item
localStorage.removeItem("username");

// Remove everything
localStorage.clear();
```
> The original slide wrote `localStorage.remove("username")` – the correct method is **`removeItem()`**.

**Objects** – local storage only stores **strings**, so convert objects with JSON.
```js
const user = { name: "Ram", age: 20 };
localStorage.setItem("user", JSON.stringify(user));   // stored as a string

const data = JSON.parse(localStorage.getItem("user")); // back to a JS object
console.log(data);
console.log(data.name);
```
- **Must** use `JSON.stringify()` to store objects
- **Must** use `JSON.parse()` to retrieve them

**See it in the browser:** Inspect → Application → Storage (right side) → Local Storage.

## Local storage vs session storage
| Feature | Local Storage | Session Storage |
|---------|---------------|-----------------|
| **Persistence** | Data remains even after closing/reopening the browser | Data is cleared when the tab/window is closed |
| **Scope** | Shared across all tabs/windows of the same domain | Isolated to the specific tab/window session |
| **Capacity** | Typically 5–10 MB depending on browser | Similar limit (~5 MB), but temporary |
| **Use cases** | User preferences, cached data, offline support | Temporary data like form inputs, shopping cart during a session |
| **Methods** | `setItem()`, `getItem()`, `removeItem()`, `clear()` | Same API methods as localStorage |
| **Security** | Accessible via JavaScript, **not secure for sensitive data** | Same limitation – should not store passwords or tokens |

---

## Web hosting
- **Web hosting** = the service of providing **server space** to store website files and make them accessible over the internet.
- It's important because it lets individuals and organisations have a website available to anyone with an internet connection.
- It works by storing the website files on a **server** – a powerful computer that runs 24/7 and is connected to the internet.
- When someone visits a website, their browser sends a **request** to the server, which sends back the website files so the browser can display the site.

### Types of web hosting
| Type | Description | Best for |
|------|-------------|----------|
| **Shared hosting** | Multiple websites share the same server resources – cost-effective | Small websites with low traffic |
| **VPS (Virtual Private Server)** | One server is divided into virtual servers – more control and performance | Growing websites, small businesses with good traffic |
| **Dedicated hosting** | A physical server entirely dedicated to **one** website – highest control and performance; expensive | Large businesses with high traffic |
| **Cloud hosting** | Uses multiple connected servers – scalable and very reliable; **pay only for what you use**, so be cautious when using services | Apps, scalable projects |

### Factors to consider
- **Uptime** – percentage of time the server is available to visitors
- **Server speed** – how quickly it responds (affects loading times)
- **Security** – measures that protect sites from hacks and attacks
- **Customer support** – e.g. 24/7 availability and responsive support
- **Pricing** – cost of the plan and any additional fees

### Setting up a website
1. **Register a domain name** – choose a name and register it with a domain registrar.
2. **Select a hosting plan** – based on the website's needs and budget.
3. **Install the website** – use a website builder or upload the website files to the server.

## Deployment
The DevOps lifecycle shown in the slides: **Plan → Code → Build → Test → Release → Deploy → Operate → Monitor**, with example tools: Confluence, Jira, Git (plan/code) · sbt, Maven (build) · Selenium, JUnit, Jenkins, Codeship (test/release) · DC/OS, Docker, AWS (deploy) · Chef, Ansible, Kubernetes (operate) · Nagios, Splunk, Datadog (monitor).

![DevOps lifecycle and tools](../assets/level-4-semester-1/week-10/img-004-001.png)

## JWT (JSON Web Token)
A **compact, URL-safe** way of representing **claims** between two parties. Commonly used for **authentication and authorization** in web applications.

A JWT has **three parts separated by dots**: `xxxxx.yyyyy.zzzzz`
1. **Header** – metadata: the token type (JWT) and the signing algorithm (e.g. HS256).
2. **Payload** – the actual data or "claims": user ID, roles, expiration time.
3. **Signature** – ensures the token hasn't been tampered with. Created by encoding the header and payload and signing them with a secret key or private key.

**How it's used**
- **Authentication:** after login, the server issues a JWT. The client stores it (often in `localStorage` or cookies) and sends it with each request to prove identity.
- **Authorization:** the server checks the claims in the JWT (roles/permissions) to decide whether the user can access a resource.
- **Statelessness:** the server doesn't need to store session data, since all necessary info is inside the token.

**Key points**
- Stateless and portable
- Must be **signed** (and sometimes encrypted) to prevent tampering
- Often have an **expiration time** to reduce risk if stolen

> ⚠️ **Security note:** the table above says web storage "should not store passwords or tokens", yet JWTs are often kept in `localStorage`. Storing tokens there exposes them to **XSS** attacks; many apps prefer `HttpOnly` cookies. Both views appear in the slides – know the trade-off.

## Authentication vs authorization

### Authentication
- **Definition:** the process of **verifying a user's identity**.
- **Goal:** ensure the person/system is really who they claim to be.
- **Methods:** username + password · biometrics (fingerprint, face scan) · OTP (one-time password) · digital certificates.
- **Example:** logging into Gmail with your email and password – the system checks you are the legitimate account owner.

### Authorization
- **Definition:** the process of **granting or denying access** to resources based on permissions.
- **Goal:** control **what authenticated users are allowed to do**.
- **Methods:** Role-Based Access Control (RBAC) · Access Control Lists (ACLs) · policies and privileges.
- **Example:** after logging into Gmail, you can read your own emails but not someone else's – that's authorization at work.

### Comparison
| Aspect | Authentication | Authorization |
|--------|----------------|---------------|
| **Purpose** | Verify identity | Grant access rights |
| **Question answered** | "Who are you?" | "What are you allowed to do?" |
| **Occurs** | First (login step) | After authentication |
| **Techniques** | Passwords, biometrics, OTP | Roles, permissions, policies |
| **Outcome** | User is recognised | User is permitted/denied actions |
