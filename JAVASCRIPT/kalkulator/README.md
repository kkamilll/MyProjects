# 🧮 Modern Calculator Pro

A sleek, elegant web calculator featuring Glassmorphism styling, full keyboard navigation support, and dynamic font scaling.

---

## 🖥️ Live Preview
Open `index.html` directly in your browser — zero setup or dependencies required.

---

## ✨ Features

- **Core Operations:** Addition, subtraction, multiplication, and division.
- **Keyboard Navigation:** Complete hands-free keyboard support.
- **Dynamic Font Scaling:** Digits auto-scale down dynamically as equation length increases.
- **Precision Rounding:** Results rounded up to 6 decimal places with clean zero-stripping.
- **Safety Guards:**
  - Division by zero prevention (`Error: / 0`).
  - Decimal point validation (prevents duplicate dots).
  - 12-character display capacity limit.
  - Overflow safety for large numerical values.
- **Smart Operator Switching:** Changing operators before entering the second operand replaces the active operator without calculating prematurely.
- **Glassmorphism UI:** Modern frosted glass backdrop filter.

---

## ⌨️ Keyboard Shortcuts

| Key | Action |
|---|---|
| `0`–`9`, `.` | Input digit / decimal point |
| `+`, `-`, `*`, `/` | Select operation |
| `Enter` or `=` | Calculate result |
| `Backspace` | Delete last character |
| `Escape` | Clear all (AC) |

---

## 📁 File Structure

```text
kalkulator/
├── index.html   # Calculator HTML structure
├── styles.css   # Styles (Glassmorphism, animations, responsive design)
├── script.js    # Calculator logic (OOP Calculator class)
└── README.md    # Documentation
```

---

## 🛠️ Tech Stack

- **HTML5:** Semantic markup
- **CSS3:** Glassmorphism, CSS Grid, custom properties (`--var`)
- **Vanilla JavaScript:** ES6 `Calculator` class, DOM event handling

---

## 🚀 How to Run

```bash
# Simply launch in your default browser:
start index.html
```
Or drag and drop `index.html` into any web browser window.
