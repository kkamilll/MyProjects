# ⚡ JavaScript Projects Explorer

> **My personal collection of JavaScript projects, featured in an interactive directory tree explorer with live previews.**

---

## 🚀 Overview

Welcome to my personal collection of **JavaScript projects**, web applications, and interactive coding exercises! This repository brings together a variety of JavaScript implementations—ranging from practical DOM exercises and algorithmic tasks to full-featured interactive web apps—all organized within a custom **interactive directory tree explorer**.

With this explorer, you can effortlessly browse the codebase, inspect JavaScript logic alongside HTML/CSS, and preview every application live in real time directly in your browser.

---

## ✨ Key Features of the Explorer

- 🌳 **Interactive Directory Tree:** Browse through all JavaScript project folders and files with a fast, collapsible tree view.
- 👁️ **Live Interactive Previews:** Instant inline iframe preview to interact with every JavaScript application and script live.
- 💻 **Source Code Inspector:** Inspect JavaScript (`.js`), HTML, and CSS source code with syntax formatting.
- 🔍 **Instant Search & Filter:** Quickly filter through exercises, scripts, and components.
- 🎨 **Modern Dark UI:** Sleek glassmorphism dark theme designed with CSS variables and custom typography.
- ⚡ **Zero Setup Required:** Pure client-side explorer—open and run directly in any modern browser without heavy toolchains.

---

## 📂 Repository Structure & Projects

```
JAVASCRIPT/
├── 📁 kalkulator/          # Modern Glassmorphic Web Calculator (OOP JavaScript)
├── 📁 proste_zadania/      # Practical JS & DOM manipulation exercises (1.html, 2.html, 3.html, ...)
├── 📁 strona_kurs/         # Multi-page multimedia web course & educational portal
├── 📁 strona_test/         # Interactive test & sandbox JavaScript project
├── 📄 index.html           # Main Directory Tree Explorer & Live Preview Dashboard
├── 📄 app.js               # Core frontend JavaScript logic for the explorer UI
├── 📄 style.css            # Dark mode & glassmorphic styling
├── 📄 generate_tree.js     # Node.js scanner script to index and generate the project tree
├── 📄 tree_data.json       # Generated metadata and structure of all projects
└── 📄 package.json         # Project metadata and npm scripts
```

---

## 🌟 Featured JavaScript Projects

### 1. 🧮 [Modern Calculator Pro](./kalkulator/index.html) (`/kalkulator`)
- **Description:** An elegant, glassmorphic web calculator engineered with clean Object-Oriented JavaScript.
- **Highlights:**
  - `Calculator` ES6 class architecture.
  - Comprehensive keyboard event handling & state management.
  - Dynamic display font scaling and precision rounding logic.
  - Zero-division error handling and boundary limits.

### 2. 📝 [JavaScript & DOM Practice Tasks](./proste_zadania/index.html) (`/proste_zadania`)
- **Description:** A series of targeted JavaScript exercises focusing on core concepts and DOM interactions.
- **Highlights:**
  - Event listeners, event bubbling, and dynamic DOM rendering.
  - Form validation and input processing.
  - Fundamental algorithmic tasks and logic building.

### 3. 🎓 [Web Course Portal](./strona_kurs/index.html) (`/strona_kurs`)
- **Description:** A multi-page educational web portal integrating interactive JavaScript components and media.
- **Highlights:** Dynamic interactive elements, fractal rendering, galleries, and form handling.

### 4. 🧪 [Interactive Sandbox & Test Page](./strona_test/index.html) (`/strona_test`)
- **Description:** A dedicated testing ground for prototyping new JavaScript behaviors, DOM utilities, and animations.

---

## 🛠️ Tech Stack

- **Core Logic:** Pure Vanilla JavaScript (ES6+)
- **Markup & Styling:** HTML5, CSS3 (CSS Grid, Flexbox, Glassmorphism, CSS Custom Properties)
- **Fonts & Libraries:** Google Fonts (*Inter*, *Fira Code*), JSZip
- **Automation / Scripting:** Node.js (`generate_tree.js` for project structure indexing)

---

## ⚡ Quick Start & Usage

### 1. Open Directly in Browser
You can run the explorer immediately without installing any dependencies:

```powershell
# Windows PowerShell:
start index.html
```

Or open individual JavaScript projects directly (e.g. `start kalkulator/index.html`).

### 2. Optional: Run with a Local Static Server
If you prefer running through a local development server:

```bash
# Using npx serve:
npx serve .

# Or using Python:
python -m http.server 3000
```

### 3. Update the Project Tree
Whenever you add new JavaScript projects, tasks, or files, update the explorer metadata:

```bash
npm run scan
# or
npm run build
```

This executes `node generate_tree.js` and refreshes `tree_data.json` and the explorer interface.

---

## 📜 Available Scripts

| Command | Action |
|---|---|
| `npm run scan` | Scans directories and updates `tree_data.json` & `index.html` |
| `npm run build` | Alias for `npm run scan` |

---

## 📄 License

This repository is licensed under the [ISC License](./package.json).
