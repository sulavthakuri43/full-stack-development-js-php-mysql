# Week 7 – Databases and SQL

> **Level 4 · Semester 1 · Full Stack Development**

## Contents
- [Core concepts](#core-concepts)
- [Types of databases](#types-of-databases)
- [DBMS](#dbms-database-management-system)
- [Relational model terminology](#relational-model-terminology)
- [Attribute data types (MySQL)](#attribute-data-types-mysql)
- [Keys](#keys)
- [SQL and MySQL](#sql)
- [DDL](#ddl--data-definition-language)
- [DML](#dml--data-manipulation-language)

---

## Core concepts
The slide started with these questions: *What is data? What is a schema? What is an instance? What is a database? What is a database management system?*

> **Short answers (added for revision):**
> - **Data** – raw facts and figures (names, numbers, dates …).
> - **Schema** – the *design/structure* of the database: tables, columns, data types and relationships.
> - **Instance** – the actual data stored in the database *at a particular moment in time*.
> - **Database** – an organised collection of related data.
> - **DBMS** – the software used to create, store, retrieve and manage a database (see below).

## Types of databases
- Relational database
- NoSQL database
- Cloud database
- Object-oriented database

### Relational database – SQL – ACID properties
| Property | Meaning |
|----------|---------|
| **A**tomicity | A transaction either completes **fully or doesn't happen at all**. No half-done state is allowed. |
| **C**onsistency | The database always stays in a **valid condition** before and after the transaction. *Example:* if we transfer 1000, the amount must be deducted in one table and added in the other. |
| **I**solation | Multiple transactions happening at the same time **don't affect each other**. Each transaction is in its own private space. |
| **D**urability | Once a transaction is completed, it is **permanently saved**, even if the system crashes. |

### NoSQL database
Also called a **non-relational** database – doesn't use SQL. Doesn't need a pre-defined schema (which relational databases require). An advantage: developers can change the database **on the fly** without affecting the applications that use it.

### Cloud database
Any database designed to **run in the cloud**. Like other cloud applications, they offer flexibility, scalability and availability. Often low-maintenance, since many are offered via the SaaS model.
*Examples:* Microsoft Azure SQL Database, Amazon Relational Database Service, Oracle Autonomous Database.

### Object-oriented database
Based on object-oriented programming: data and all its attributes are tied together as an **object**. Managed by object-oriented database management systems. Works well with object-oriented languages such as C++ and Java. Like relational databases, they conform to **ACID** standards.
*Examples:* Wakanda, ObjectStore.

## DBMS (Database Management System)
A database requires comprehensive software known as a **DBMS**. It serves as an **interface between the database and its end users or programs**, allowing users to retrieve, update and manage how information is organised and optimised.

Popular DBMSs: **MySQL, Microsoft Access, Microsoft SQL Server, FileMaker Pro, Oracle Database, dBASE**.

## Relational model terminology
- **Table** – a collection of data elements organised in **rows and columns**.
- **Tuple** – a single entry in a table; also called a **record** or **row**.

  Example of one tuple:

  | 1 | Adam | 34 | 13000 |
  |---|------|----|-------|

- **Attribute** – each record can be broken into smaller parts called attributes. The tuple above has **4 attributes**: ID, Name, Age and Salary.
- **Attribute domain** – when an attribute is defined in a relation (table) it is defined to hold only a certain **type of values**. So the attribute *Name* holds the employee's name for every tuple. Saving an employee's address there would violate the relational model.

### Attribute types
| Type | Example |
|------|---------|
| **Single** (simple) | ISBN for a BOOK |
| **Composite** | Name – First / Middle / Last |
| **Multi-valued** | Address – Street, Area, City *(as written in the slides)* |
| **Derived** | Age – derived from Date of Birth |

> **Check:** an address made of street/area/city is normally treated as a *composite* attribute; a *multi-valued* attribute holds several values of the same kind (e.g. several phone numbers).

## Attribute data types (MySQL)

### Date and time
| Data type | Description |
|-----------|-------------|
| `DATE()` | A date. Format `YYYY-MM-DD`. Range `1000-01-01` to `9999-12-31` |
| `DATETIME()` | Date and time. Format `YYYY-MM-DD HH:MI:SS`. Range `1000-01-01 00:00:00` to `9999-12-31 23:59:59` |
| `TIMESTAMP()` | Stored as seconds since the Unix epoch (`1970-01-01 00:00:00` UTC). Format `YYYY-MM-DD HH:MI:SS`. Range `1970-01-01 00:00:01` UTC to `2038-01-09 03:14:07` UTC |
| `TIME()` | A time. Format `HH:MI:SS`. Range `-838:59:59` to `838:59:59` |
| `YEAR()` | A year in two- or four-digit format. Four-digit: 1901 to 2155. Two-digit: 70 to 69, representing 1970 to 2069 |

### Numeric
| Data type | Description |
|-----------|-------------|
| `TINYINT(size)` | -128 to 127 normal; 0 to 255 UNSIGNED |
| `SMALLINT(size)` | -32768 to 32767 normal; 0 to 65535 UNSIGNED |
| `MEDIUMINT(size)` | -8388608 to 8388607 normal; 0 to 16777215 UNSIGNED |
| `INT(size)` | -2147483648 to 2147483647 normal; 0 to 4294967295 UNSIGNED |
| `BIGINT(size)` | -9223372036854775808 to 9223372036854775807 normal; 0 to 18446744073709551615 UNSIGNED |
| `FLOAT(size,d)` | A small number with a floating decimal point. `size` = max digits, `d` = digits to the right of the decimal point |
| `DOUBLE(size,d)` | A large number with a floating decimal point |
| `DECIMAL(size,d)` | A DOUBLE stored as a string, allowing a **fixed** decimal point |

> The maximum number of digits for the integer types may be specified in parentheses. *UNSIGNED = no negative values.*

### String
| Data type | Description |
|-----------|-------------|
| `CHAR(size)` | Fixed-length string (letters, numbers, special characters). Up to 255 characters |
| `VARCHAR(size)` | Variable-length string. Max size specified in parentheses. Up to 255 characters *(if you give a greater value than 255 it is converted to a TEXT type – as written in the slides)* |
| `TINYTEXT` | String, max length 255 characters |
| `TEXT` | String, max length 65,535 characters |
| `BLOB` | Binary Large OBject – up to 65,535 bytes |
| `MEDIUMTEXT` | String, max length 16,777,215 characters |
| `MEDIUMBLOB` | BLOB – up to 16,777,215 bytes |
| `LONGTEXT` | String, max length 4,294,967,295 characters |
| `LONGBLOB` | BLOB – up to 4,294,967,295 bytes |
| `ENUM(x,y,z,…)` | A list of possible values (up to 65535). If a value not in the list is inserted, a blank value is inserted. Format: `ENUM('X','Y','Z')`. Values are sorted in the order entered. |
| `SET` | Similar to `ENUM`, but can contain up to 64 list items and can store **more than one** choice |

## Keys
Keys establish and identify **relationships between tables** and uniquely identify any record (row) inside a table. A key can be a single attribute or a **group of attributes** whose combination acts as a key.

### Primary key
A unique identifier used to quickly find data within the table. It's a column that **cannot have NULL values**; either an existing column or one generated by the database from a defined sequence.
- Must contain a **unique** value for each row
- **Cannot contain null** values
- **Every row** must have a primary key value

Example: `student_id` is the primary key of the table `student(student_id, name, age, phone)`.

### Foreign key
Provides a **link between data in two tables**. It acts as a cross-reference because it **references the primary key of another table**. Most tables in a relational database use the foreign-key concept, and **referential integrity** is derived from foreign-key theory.

> **The primary key in one table becomes a foreign key when it is used in another table.**

---

## SQL
**SQL** (pronounced "S-Q-L" or "sequel") – **Structured Query Language** – a programming language used to communicate with data stored in a relational database management system.

**MySQL** – the popular open-source SQL database. Typically used for web application development and often accessed using PHP.

### SQL categories
| Category | Full name | Commands |
|----------|-----------|----------|
| **DDL** | Data Definition Language | `CREATE`, `DROP`, `ALTER` |
| **DML** | Data Manipulation Language | `SELECT`, `INSERT`, `UPDATE`, `DELETE` |
| **DCL** | Data Control Language | `GRANT`, `REVOKE` |
| **TCL** | Transaction Control Language | `COMMIT`, `ROLLBACK` |

## DDL – Data Definition Language
Used to **build and modify the structure** of tables and other database objects: tables, views, keys (constraints), indexes.

### CREATE
```sql
CREATE TABLE <table name> (
  <attribute name 1> <data type 1>,
  ...
  <attribute name n> <data type n>
);
```
Example (`CREATE TABLE`: keyword, `student`: name, `id NUMBER`: attribute + data type):
```sql
CREATE TABLE student (
  id NUMBER,
  name VARCHAR,
  dob DATE
);
```
> **MySQL note:** use `INT` instead of `NUMBER`, and give `VARCHAR` a size, e.g. `name VARCHAR(50)`.

### ALTER
- ALTER columns
- ALTER constraints

```sql
ALTER TABLE <table name>
ADD COLUMN <column name> <data type>;

-- Example
ALTER TABLE student
ADD COLUMN marks number;
```
**Adding constraints**
```sql
-- Syntax 1: primary key
ALTER TABLE <table name>
ADD CONSTRAINT <constraint name> PRIMARY KEY (<attribute list>);

-- Syntax 2: foreign key
ALTER TABLE <table name>
ADD CONSTRAINT <constraint name> FOREIGN KEY (<attribute list>)
REFERENCES <parent table name> (<attribute list>);
```

### DROP
```sql
DROP TABLE <table name>;                      -- drops the table

ALTER TABLE <table name>
DROP CONSTRAINT <constraint name>;            -- drops a constraint from the table
```

## DML – Data Manipulation Language

### INSERT INTO
Inserts data into specific columns.
```sql
INSERT INTO Customers (CustomerName, City, Country)
VALUES ('Cardinal', 'Stavanger', 'Norway');
```
The original table becomes (new row at the bottom; unspecified columns are `null`):

| CustomerID | CustomerName | ContactName | Address | City | PostalCode | Country |
|-----------|--------------|-------------|---------|------|-----------|---------|
| 89 | White Clover Markets | Karl Jablonski | 305 - 14th Ave. S. Suite 3B | Seattle | 98128 | USA |
| 90 | Wilman Kala | Matti Karttunen | Keskuskatu 45 | Helsinki | 21240 | Finland |
| 91 | Wolski | Zbyszek | ul. Filtrowa 68 | Walla | 01-012 | Poland |
| 92 | Cardinal | null | null | Stavanger | null | Norway |

### SELECT
Selects data from the database.
```sql
SELECT column1, column2, ...
FROM table_name;

-- Select all fields:
SELECT * FROM table_name;

-- Examples
SELECT CustomerName, City, Country FROM Customers;
SELECT * FROM Customers;
```

### SELECT DISTINCT
Selects only **distinct (different)** values.
```sql
SELECT DISTINCT Country FROM Customers;
```

### WHERE clause
Filters records – extracts only the records that fulfil a specified condition.
```sql
SELECT column1, column2, ...
FROM table_name
WHERE condition;

-- Examples
SELECT * FROM Customers
WHERE Country = 'Mexico';

SELECT * FROM Customers
WHERE CustomerID = 1;
```

**Operators usable in WHERE**
| Operator | Description |
|----------|-------------|
| `=` | Equal |
| `>` | Greater than |
| `<` | Less than |
| `>=` | Greater than or equal |
| `<=` | Less than or equal |
| `<>` | Not equal (in some versions of SQL it is written `!=`) |
| `BETWEEN` | Between a certain range |
| `LIKE` | Search for a pattern |
| `IN` | Specify multiple possible values for a column |

### AND, OR and NOT
`WHERE` can be combined with `AND`, `OR` and `NOT` to filter on more than one condition:
- **AND** – displays a record if **all** the conditions are TRUE.
- **OR** – displays a record if **any** of the conditions is TRUE.
- **NOT** – displays a record if the condition is **NOT** TRUE.

```sql
-- AND
SELECT column1, column2, ...
FROM table_name
WHERE condition1 AND condition2 AND condition3 ...;

-- OR
SELECT column1, column2, ...
FROM table_name
WHERE condition1 OR condition2 OR condition3 ...;

-- NOT
SELECT column1, column2, ...
FROM table_name
WHERE NOT condition;
```

### UPDATE
```sql
UPDATE Customers
SET ContactName = 'Alfred Schmidt', City = 'Frankfurt'
WHERE CustomerID = 1;

UPDATE Customers
SET PostalCode = 00000
WHERE Country = 'Mexico';
```
> ⚠️ **UPDATE warning!** Be careful when updating records. If you **omit the `WHERE` clause, ALL records will be updated!**

### DELETE
```sql
DELETE FROM table_name WHERE condition;

-- Example
DELETE FROM Customers WHERE CustomerName = 'Alfreds Futterkiste';
```

**Delete all records** – deletes all rows without deleting the table. The table structure, attributes and indexes stay intact:
```sql
DELETE FROM table_name;

-- Example
DELETE FROM Customers;
```
> Like UPDATE, a DELETE without `WHERE` affects **every row**.
