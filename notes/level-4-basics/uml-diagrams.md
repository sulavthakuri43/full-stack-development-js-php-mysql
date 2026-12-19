# UML Diagrams – Deployment, Activity and Sequence

> **Level 4 · Semester 1 · Full Stack Development**

## Contents
- [Types of UML diagrams](#types-of-uml-diagrams)
- [Deployment diagram](#deployment-diagram)
- [Activity diagram](#activity-diagram)
- [Sequence diagram](#sequence-diagram)

---

## Types of UML diagrams
**1. Structural diagrams** – show **how a system is constructed**: components, classes, objects and their connections.
- Composite diagram
- **Deployment diagram** *(covered)*
- Package diagram
- Class diagram
- Object diagram
- Component diagram

**2. Behavioural diagrams** – visualise **how a system interacts** with itself, users and other systems.
- **Activity diagram** *(covered)*
- Use case diagram
- State machine diagram
- Interaction diagram
  - **Sequence diagram** *(covered – uses actors)*
  - Communication diagram
  - Interaction overview diagram
  - Timing diagram

---

## Deployment diagram
- Specifies the **physical hardware** on which the software system will execute
- Determines **how the software is deployed** on the underlying hardware
- Visualises **how software interacts with the hardware**

Example – a web server (`index.php`), a database server (SQL database) and a user's PC with a web browser (HTML5 player), connected over port 80:

![Deployment diagram example](../assets/level-4-semester-1/uml/img-001-000.png)

### Symbols and notations
**1. A node** (e.g. web server) – a 3D box

![Node](../assets/level-4-semester-1/uml/img-001-001.png)

**2. A component** (e.g. a PHP application)

![Component](../assets/level-4-semester-1/uml/img-002-002.png)

**3. An artifact** (e.g. a `.php` file)

![Artifact](../assets/level-4-semester-1/uml/img-002-003.png)

### Artifact
- A **concrete real-world entity** related to software development
- Artifacts are **deployed on nodes**
- Most common artifacts: source files (`.html`, `.php`), database tables, DLL files, scripts, output files
- Artifacts are labelled with `<<artifact>>`

![Artifact config.dll](../assets/level-4-semester-1/uml/img-002-004.png)

### Artifact instance
An *instance* is a concrete, physical realisation or a specific occurrence of a defined artifact.

*Example:* an artifact named `PaymentProcessor.jar`.
- **The artifact** – the `.jar` file stored on the computer (the template).
- **The artifact instance** – the running `PaymentProcessor.jar` in the production server's memory, with a specific process ID, configuration and state. We can have 5 different instances (processes) of the same artifact running at once.

Notation:
- Same `<<artifact>>` symbol, but the **name is underlined**
- Lets us differentiate between an artifact and an artifact instance

![Artifact instance](../assets/level-4-semester-1/uml/img-003-005.png)

### Node
- A **hardware resource** on which artifacts are deployed
- A physical thing that can execute one or more artifacts
- Describes execution of code and communication between entities
- Denoted by a **3D box**

A node comes in two types:

**`<<device>>`** – a node representing a **physical machine** capable of computation, e.g. a router or server PC.

![Device node](../assets/level-4-semester-1/uml/img-003-006.png)

**`<<execution environment>>`** – a node representing the **environment in which software executes**. *Example:* Java is executed in the Java Virtual Machine (JVM).

![Execution environment node](../assets/level-4-semester-1/uml/img-003-007.png)

### How to make a deployment diagram practically
- It visualises the **topology / organisation of the physical hardware** – the physical components of the system on which the software is deployed for execution. It gives a **static deployment view** of a system.
- Two building blocks:
  1. **Node** – a powerful computational resource (computational unit) on which artifacts are deployed for execution.
  2. **Artifacts** – the system software deployed upon the node (physical hardware): source files, output files, executables, tables, databases.

**Notation (hand-drawn):** an artifact is a **rectangle + icon at the top right corner** (`<<artifact>>` + artifact name *AN*); a node is a **3-D box** (`<<device>>` + node name *NN*).

![Notation](../assets/level-4-semester-1/uml/img-004-008.png)

**Artifact and node together**
1. *Artifact + node:* an `<<artifact>> Website` inside a `<<device>> Web server`.
2. *Nested node:* a `<<device>> Web browser` (holding an `<<artifact>> HTML`) nested inside a `<<device>> PC`.

![Artifact and node together](../assets/level-4-semester-1/uml/img-005-009.png)

**Association** (connection between nodes) – a **solid line without an arrow**, also called an *association link* or *communication link*. Text on the line gives the idea of the association between the two nodes.

![Association](../assets/level-4-semester-1/uml/img-005-010.png)

**Dependency** – a **dashed line with an arrow** shows the dependency between nodes.

![Dependency](../assets/level-4-semester-1/uml/img-006-011.png)

---

## Activity diagram
A **flowchart** that outlines all the activities performed by the system – everything from start to finish, defining the various decision paths.

![Activity diagram – Author/Moderator example](../assets/level-4-semester-1/uml/img-006-012.png)
*(Swimlanes: Author – Open Article → Publish; Moderator – Moderate → decision "Approve?" → Yes: Set status to Published / No: Notify rejection.)*

### Basic symbols and notations
| Symbol | Meaning |
|--------|---------|
| Filled circle | **Initial node** – the start point |
| Rounded rectangle | **Activity / action state** |
| Arrow | **Action flow** (control flow) |
| Diamond | **Decision and branching** – with **guards** such as *Yes / No* on the outgoing flows |
| Circle with a dot (bull's-eye) | **End point** (activity final node) |

![Activity diagram symbols](../assets/level-4-semester-1/uml/img-006-013.png)

### Decision vs merge
- **Decision** – one incoming flow, several outgoing flows (choose a path).

  ![Decision](../assets/level-4-semester-1/uml/img-007-014.png)
- **Merge** – used where activities are **not executed concurrently** but their paths need to be merged (joined) again.

  ![Merge](../assets/level-4-semester-1/uml/img-007-015.png)

### Fork vs join
- **Fork** – splits a single flow into **multiple outgoing flows executed concurrently (in parallel)**.

  ![Fork](../assets/level-4-semester-1/uml/img-007-016.png)
- **Join** – joins **multiple incoming flows into one outgoing flow**.

  ![Join](../assets/level-4-semester-1/uml/img-007-017.png)

### Example – scholarship in-charge
Flow: *Submit student detail* → **fork** → in parallel: *Check attendance* (≥ 75%? Yes → Accepted / No → Rejected) and *Check fee details* (Paid? Yes → Accepted / No → Rejected) → each pair is **merged** → **join** → decision *Both accepted?* → Yes: **Grant** / No: **Not grant** → end.

![Scholarship activity diagram](../assets/level-4-semester-1/uml/img-008-018.png)

---

## Sequence diagram
Shows the **interaction between objects in terms of messages exchanged over time**. Also known as *event diagrams*. A good way to visualise or validate various **runtime scenarios**.

**Basic notations:** object symbol · activation symbol · actor symbol · lifeline symbol · alternative symbol (`alt` with `[Condition]` / `[Else]`).

![Basic sequence diagram notations](../assets/level-4-semester-1/uml/img-009-019.png)

**Example – login**

![Login sequence diagram](../assets/level-4-semester-1/uml/img-009-020.png)
*User → Login Page: visit, enter username/password, login → Login Page → Database: sends username/password → Database validates. **alt** [login data correct] → login accepted → redirect → "Successful login" message. **else** [login data incorrect] → login rejected → redirect → clear the password field.*

### Elements
1. **Objects** – each box is an object = one actor or system.
2. **Lifeline** – a line running from top to bottom; signifies the presence of the object in the system during the interaction. *Note: overlapping of lifelines is not allowed.*
3. **Actor** – interacts with the system's objects.
4. **Activation bar** – shows the **period during which an object is active** (operational, executing something).
5. **Message** – interaction between objects, drawn as an **arrow**:

| Message | Behaviour | Notation |
|---------|-----------|----------|
| **Synchronous** | The sender **waits for the reply** from the receiver before continuing. | Solid arrow with a **solid head** |
| **Asynchronous** | The sender **does not wait** for a reply; it sends and carries on. | Solid arrow with an **open head** |
| **Return (reply)** | An arrow from receiver back to sender. | **Dashed** arrow with an **open head** |
| **Create** | Used when an object doesn't exist initially but is needed at a particular moment – creates it then. | Dashed arrow with open head labelled `<<create>>` |
| **Delete** | Removes objects that are no longer needed. An **X** marks that the object no longer exists. | `<<destroy>>` + **X** |
| **Self message** | The object sends a message to itself – same start and end point. | Arrow looping back to the same lifeline |

![Sequence diagram message types](../assets/level-4-semester-1/uml/img-010-021.png)

> **Unfinished in the slides:** the last pages only list headings for a *User Management System* activity diagram and a *User, Frontend, API, (backend, database)* sequence diagram (with a `selfMsg(default city)` message) – no content yet.
