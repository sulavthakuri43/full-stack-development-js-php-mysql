# Week 3 – Advanced Database

> **Level 5 · Semester 1 · 5CS045 Full Stack Web Development**
> Normalisation, joins, views, aggregates and CTEs.

> 🔁 **Recap from Level 4:** tables, keys, ACID, DDL/DML and basic `SELECT/INSERT/UPDATE/DELETE` are in [Level 4 – Week 7 (Databases)](../level-4-semester-1/week-07-databases.md). Everything below that goes beyond those basics is new.
>
> All queries run against one small shop database (section 2). Outputs were produced on SQLite; in MySQL the number formatting may differ slightly.

## Contents
1. [Relational basics](#1-relational-basics)
2. [The shop database](#2-the-shop-database)
3. [Why one big table goes wrong](#3-why-one-big-table-goes-wrong)
4. [Normalisation](#4-normalisation)
5. [Joins](#5-joins)
6. [Views](#6-views)
7. [Aggregates and grouping](#7-aggregate-functions-and-grouping)
8. [CTEs](#8-common-table-expressions-ctes)
9. [Revision](#9-revision)

---

## 1. Relational basics
| Word | Meaning | Example |
|------|---------|---------|
| Table | A collection about one kind of thing | Customers |
| Row (record) | One item | Sunita Rai |
| Column (field) | One property | Phone |
| Primary key (PK) | Uniquely identifies a row; never NULL | CustomerID |
| Foreign key (FK) | A column pointing at a key in another table | Orders.CustomerID |
| **Composite key** | A key made of two or more columns | OrderID + ProductID |
| NULL | Unknown or no value. **Not zero, not empty text** | Customer with no order |

**Relationships**
- One customer has many orders → **one-to-many**.
- One order has many products and one product is in many orders → **many-to-many**, which needs a **linking table**: `OrderItems`.

## 2. The shop database
```mermaid
erDiagram
  Customers ||--o{ Orders : places
  Orders ||--|{ OrderItems : contains
  Products ||--o{ OrderItems : "appears in"
  Customers { int CustomerID PK
              string Name
              string Phone
              string City }
  Orders { int OrderID PK
           int CustomerID FK
           date OrderDate }
  OrderItems { int OrderID PK
               int ProductID PK
               int Quantity }
  Products { int ProductID PK
             string ProductName
             string Category
             decimal Price }
```

**schema.sql**
```sql
CREATE TABLE Customers (
  CustomerID INT PRIMARY KEY,
  Name VARCHAR(50) NOT NULL,
  Phone VARCHAR(15),
  City VARCHAR(40)
);
CREATE TABLE Products (
  ProductID   INT PRIMARY KEY,
  ProductName VARCHAR(60) NOT NULL,
  Category    VARCHAR(30),
  Price       DECIMAL(10,2) NOT NULL
);
CREATE TABLE Orders (
  OrderID    INT PRIMARY KEY,
  CustomerID INT,
  OrderDate DATE NOT NULL,
  FOREIGN KEY (CustomerID) REFERENCES Customers(CustomerID)
);
CREATE TABLE OrderItems (
  OrderID   INT,
  ProductID INT,
  Quantity INT NOT NULL,
  PRIMARY KEY (OrderID, ProductID),
  FOREIGN KEY (OrderID)   REFERENCES Orders(OrderID),
  FOREIGN KEY (ProductID) REFERENCES Products(ProductID)
);
```
- `PRIMARY KEY` makes IDs unique; `NOT NULL` means a value is required.
- `DECIMAL(10,2)` – exact numbers with 2 decimals: **the right choice for money**.
- A foreign key means an order cannot point at a customer who doesn't exist.
- Composite key `(OrderID, ProductID)` → a product appears once per order.

**data.sql**
```sql
INSERT INTO Customers VALUES
 (1,'Sunita Rai','9841000001','Kathmandu'),
 (2,'Rajan Thapa','9862000002','Pokhara'),
 (3,'Anisha Gurung','9851000003','Kathmandu');
INSERT INTO Products VALUES
 (1,'Wireless Mouse','Electronics',850),
 (2,'USB-C Cable','Electronics',350),
 (3,'Notebook','Stationery',120);
INSERT INTO Orders VALUES
 (101,1,'2026-01-05'), (102,1,'2026-01-05'), (103,2,'2026-02-10');
INSERT INTO OrderItems VALUES
 (101,1,1), (102,2,2), (103,1,1), (103,3,3);
```
> Anisha **never orders** – this matters for joins.

## 3. Why one big table goes wrong
| OrderID | Customer | Phone | Product | Price |
|---------|----------|-------|---------|-------|
| 101 | Sunita Rai | 9841000001 | Wireless Mouse | 850 |
| 102 | Sunita Rai | 9841000001 | USB-C Cable | 350 |
| 103 | Rajan Thapa | 9862000002 | Wireless Mouse | 850 |

Sunita's details are stored again on every order. This repetition (**redundancy**) causes three **anomalies**:

| Anomaly | What goes wrong | Example |
|---------|-----------------|---------|
| **Update** | One fact must be changed in many rows; miss one and data disagrees | Sunita changes her phone |
| **Insert** | Can't store a fact without an unrelated one | A new customer with no order has no OrderID |
| **Delete** | Removing one fact destroys another | Cancel order 103 and Rajan's phone is lost |

## 4. Normalisation
Splits tables so that **every fact lives in exactly one place**. The forms build on each other: 2NF requires 1NF, 3NF requires 2NF.

`Messy table → 1NF (one value per cell) → 2NF (no partial dependency) → 3NF (no transitive dependency)`

> **Key idea – dependency:** column B *depends on* A if knowing A tells you B. Knowing `CustomerID` tells you the name, so `Name` depends on `CustomerID`.

### 4.1 First normal form (1NF)
Every cell holds **one value**, and there are no repeating column groups such as `Phone1, Phone2`.

| ❌ Not 1NF: CustomerID | Name | Phones |
|---|---|---|
| 1 | Sunita Rai | 9841000001, 9812345678 |

✅ After – table `CustomerPhones`:

| CustomerID | Phone |
|---|---|
| 1 | 9841000001 |
| 1 | 9812345678 |

> **Improvement on the slide:** slide 11 repeats the row with the same ID 101, so that ID can no longer be a primary key. A separate `CustomerPhones` table with key `(CustomerID, Phone)` is the clean solution. (Our shop keeps one phone per customer.)

### 4.2 Second normal form (2NF)
1NF, **and every non-key column depends on the whole key**, not part of it. Only an issue with **composite keys**.

| OrderID (key) | ProductID (key) | ProductName | Quantity |
|---|---|---|---|
| 101 | 1 | Wireless Mouse | 1 |
| 102 | 1 | Wireless Mouse | 2 |

`ProductName` depends only on `ProductID` (a **partial dependency**).
**Fix:** move it to `Products(ProductID, ProductName)` and keep `OrderItems(OrderID, ProductID, Quantity)`.

### 4.3 Third normal form (3NF)
2NF, **and no non-key column depends on another non-key column** (a **transitive dependency**).

`OrderID (PK) → CustomerID (non-key) → CustomerCity (non-key)` – City depends on the order only *through* the customer.
**Fix:** move `City` into `Customers`, keep `CustomerID` in `Orders` as a foreign key. The city is now stored once.

> **Memory line:** every non-key column depends on **the key** (1NF), **the whole key** (2NF), and **nothing but the key** (3NF).

> **Real-world tip (beyond the slides):** shops usually also store `UnitPrice` in `OrderItems`. The price at the time of sale is a different fact from today's price, so old bills stay correct.

## 5. Joins
Normalising split the data. A **join** puts related rows back together, matching a foreign key to a key.

| Join | Returns |
|------|---------|
| `INNER` | Only rows that match on both sides |
| `LEFT` | All rows from the left table + matches (NULL where none) |
| `RIGHT` | All rows from the right table + matches |
| `FULL` | Everything from both sides |

*(Left table = Customers, right table = Orders in the examples.)*

### 5.1 INNER JOIN – only matches
```sql
SELECT c.Name, o.OrderID
FROM Customers c                       -- c is an alias (short name)
INNER JOIN Orders o                    -- plain JOIN means INNER JOIN
  ON o.CustomerID = c.CustomerID       -- the matching rule (forget it and every row pairs with every row)
ORDER BY o.OrderID;
```
| Name | OrderID |
|------|---------|
| Sunita Rai | 101 |
| Sunita Rai | 102 |
| Rajan Thapa | 103 |

Anisha is missing because she has no order.

### 5.2 LEFT JOIN – keep everything on the left
```sql
SELECT c.Name, o.OrderID
FROM Customers c
LEFT JOIN Orders o ON o.CustomerID = c.CustomerID
ORDER BY c.CustomerID, o.OrderID;
```
| Name | OrderID |
|------|---------|
| Sunita Rai | 101 |
| Sunita Rai | 102 |
| Rajan Thapa | 103 |
| Anisha Gurung | NULL |

**Find customers who never ordered**
```sql
SELECT c.Name
FROM Customers c
LEFT JOIN Orders o ON o.CustomerID = c.CustomerID
WHERE o.OrderID IS NULL;          -- use IS NULL; "= NULL" never matches
```
→ `Anisha Gurung`

### 5.3 RIGHT and FULL OUTER JOIN
*(For these demos only, imagine a walk-in order 104 with no customer – `CustomerID` is NULL.)*
```sql
SELECT c.Name, o.OrderID
FROM Customers c
RIGHT JOIN Orders o ON o.CustomerID = c.CustomerID
ORDER BY o.OrderID;
```
Every order is kept, even with no customer → rows `Sunita Rai 101`, `Sunita Rai 102`, `Rajan Thapa 103`, `NULL 104`.

**MySQL has no `FULL OUTER JOIN`** – combine a left and a right join with `UNION`:
```sql
SELECT c.Name, o.OrderID
FROM Customers c
LEFT JOIN Orders o ON o.CustomerID = c.CustomerID
UNION                                  -- merges both results and removes duplicate rows
SELECT c.Name, o.OrderID
FROM Customers c
RIGHT JOIN Orders o ON o.CustomerID = c.CustomerID;
```
Result: `NULL 104`, `Anisha Gurung NULL`, `Rajan Thapa 103`, `Sunita Rai 101`, `Sunita Rai 102` *(row order isn't guaranteed without `ORDER BY`)*.

> ⚠️ **Typo on slide 29:** it reads `Orders c ON o.CustomerID = c.CustomerID`. The alias must be `o` (`Orders o`) because `c` is already taken by Customers. As written, MySQL raises an error.

## 6. Views
A **view** is a saved query that behaves like a **virtual table**. It stores the *query*, not the data, so it shows current data each time you use it.
```sql
CREATE VIEW vw_OrderSummary AS
SELECT o.OrderID, o.OrderDate,
       c.Name AS CustomerName, c.City,
       p.ProductName,
       (p.Price * oi.Quantity) AS LineTotal      -- calculated column
FROM Orders o
JOIN Customers c   ON o.CustomerID = c.CustomerID
JOIN OrderItems oi ON o.OrderID = oi.OrderID
JOIN Products p    ON oi.ProductID = p.ProductID;   -- a four-table join, written once
```
```sql
SELECT OrderID, CustomerName, ProductName, LineTotal
FROM vw_OrderSummary                 -- query it exactly like a table
WHERE City = 'Kathmandu'
ORDER BY OrderID;
```
| OrderID | CustomerName | ProductName | LineTotal |
|---------|--------------|-------------|-----------|
| 101 | Sunita Rai | Wireless Mouse | 850 |
| 102 | Sunita Rai | USB-C Cable | 700 |

| Benefit | Meaning |
|---------|---------|
| Simplicity | A long join gets a short name |
| Security | Users can be given the view without access to the underlying tables |
| Reusability | Write once, query anywhere |

> ⚠️ **Fix needed for the slides:** the view on slide 31 has no `OrderDate` and calls the total `ItemTotal`, yet slides 43 and 45 use `OrderDate` and `LineTotal` – those queries would fail. The view above has both.

## 7. Aggregate functions and grouping
An **aggregate function** turns many rows into one value.
```sql
SELECT COUNT(*)   AS Products,
       MIN(Price) AS Cheapest,
       MAX(Price) AS Dearest,
       AVG(Price) AS Average
FROM Products;
```
→ `3 | 120 | 850 | 440.00`

> **COUNT and NULL:** `COUNT(*)` counts every row. `COUNT(column)` skips rows where that column is NULL. `SUM` and `AVG` also ignore NULLs.

```sql
SELECT SUM(p.Price * oi.Quantity) AS TotalRevenue,
       AVG(p.Price * oi.Quantity) AS AvgLineValue    -- per order LINE, not per order
FROM OrderItems oi
JOIN Products p ON oi.ProductID = p.ProductID;
```
→ `2760 | 690.00` *(slide 36 labels the second column AvgOrderValue)*

### 7.1 `GROUP BY` – one row per group
Order lines (many rows) → group by Category → run SUM on each group → one row per category. *Detail rows disappear into the summary.*
```sql
SELECT p.Category,
       SUM(p.Price * oi.Quantity) AS TotalSales
FROM OrderItems oi
JOIN Products p ON oi.ProductID = p.ProductID
GROUP BY p.Category                         -- same category = one group
HAVING SUM(p.Price * oi.Quantity) > 500     -- filters groups (added: not on the slides)
ORDER BY TotalSales DESC;
```
→ `Electronics | 2400`

**Rules**
- Every selected column must be in `GROUP BY` or inside an aggregate (MySQL enforces this by default, apart from columns determined by the grouped ones).
- **`WHERE` filters rows *before* grouping; `HAVING` filters groups *after*.**

**Logical order SQL processes a query** (differs from the order you write it):
`FROM + JOIN → WHERE → GROUP BY → HAVING → SELECT → ORDER BY + LIMIT`

## 8. Common table expressions (CTEs)
A **CTE** is a named temporary result that exists **only for one statement**. Written with `WITH` (MySQL 8.0+; MariaDB also supports it). It lets a multi-step query read from top to bottom.

### 8.1 The problem: nested queries
```sql
SELECT MONTH(OrderDate) AS OrderMonth,
       SUM(DayTotal) AS MonthTotal
FROM (
  SELECT OrderDate, SUM(LineTotal) AS DayTotal
  FROM vw_OrderSummary
  GROUP BY OrderDate
) AS DailyTotals
GROUP BY MONTH(OrderDate);
```
→ month 1 → 1550, month 2 → 1210. The inner query runs logically first but is buried in the middle.

### 8.2 The same logic as a CTE
```sql
WITH DailyTotals AS (                         -- step 1: name it
  SELECT OrderDate, SUM(LineTotal) AS DayTotal
  FROM vw_OrderSummary
  GROUP BY OrderDate
)
SELECT YEAR(OrderDate)  AS OrderYear,         -- step 2: read from the named step
       MONTH(OrderDate) AS OrderMonth,
       SUM(DayTotal)    AS MonthTotal
FROM DailyTotals
GROUP BY YEAR(OrderDate), MONTH(OrderDate);
```
→ `2026 | 1 | 1550` and `2026 | 2 | 1210`

> The slide groups by **month only**, which would add January 2026 to January 2027 – group by year *and* month.

| | View | CTE | Table |
|--|------|-----|-------|
| Stores data? | No | No | Yes |
| Lives | Until dropped | One statement | Until dropped |
| Use for | Reusable query | Steps inside one query | Actual data |

## 9. Revision

### The lecture's "Check your knowledge"
| Question | Answer |
|----------|--------|
| City is stored on every one of a customer's orders. Which form is broken? | **3NF** (City depends on CustomerID, a non-key column). City belongs in `Customers` |
| Which join still includes a customer who never ordered? | **LEFT JOIN** with Customers on the left; order columns show NULL |
| Real difference between a view and a table? | A table stores **data**; a view stores a **query** that reads the tables when used |

### Common mistakes
| Mistake | Fix |
|---------|-----|
| Join without `ON` | Always state how the tables match |
| `WHERE x = NULL` | Use `IS NULL` |
| Aggregate inside `WHERE` | Use `HAVING` |
| Filtering the right table in `WHERE` after a `LEFT JOIN` | That drops the NULL rows; put the condition in `ON` |
| `UPDATE` or `DELETE` without `WHERE` | It changes every row. Run a `SELECT` with the same condition first |

> **Exam preparation:** Task 1 (Week 7) asks you to create a MySQL table, access it from PHP and display the data. Practise typing `CREATE TABLE`, `INSERT` and `SELECT` from memory. Connecting PHP to MySQL is covered in Week 4.
