class Calculator {
  constructor(previousOperandTextElement, currentOperandTextElement) {
    this.previousOperandTextElement = previousOperandTextElement;
    this.currentOperandTextElement = currentOperandTextElement;
    this.clear();
  }

  clear() {
    this.currentOperand = "0";
    this.previousOperand = "";
    this.operation = undefined;
    this.shouldResetScreen = false;
    this.isError = false;
  }

  delete() {
    if (this.isError) {
      this.clear();
      return;
    }
    if (this.shouldResetScreen) return;
    if (this.currentOperand === "0") return;

    this.currentOperand = this.currentOperand.toString().slice(0, -1);
    if (this.currentOperand === "") this.currentOperand = "0";
  }

  appendNumber(number) {
    // WALIDACJA: Jeśli jest błąd, zablokuj wszystko poza Clear
    if (this.isError) return;

    // WALIDACJA: Jeśli zaczynamy od kropki, zamień na "0."
    if (
      number === "." &&
      (this.currentOperand === "" || this.shouldResetScreen)
    ) {
      this.currentOperand = "0.";
      this.shouldResetScreen = false;
      return;
    }

    // WALIDACJA: Jeśli kliknięto cyfrę po znaku '=', zacznij nową liczbę
    if (this.shouldResetScreen) {
      this.currentOperand = "";
      this.shouldResetScreen = false;
    }

    // WALIDACJA: Blokada wielu kropek
    if (number === "." && this.currentOperand.includes(".")) return;

    // WALIDACJA: Limit 12 znaków (UX)
    if (this.currentOperand.length >= 12) return;

    if (this.currentOperand === "0" && number !== ".") {
      this.currentOperand = number.toString();
    } else {
      this.currentOperand = this.currentOperand.toString() + number.toString();
    }
  }

  chooseOperation(operation) {
    if (this.isError) return;
    if (this.currentOperand === "" && this.previousOperand === "") return;

    // WALIDACJA: Inteligentna zmiana operatora
    // Jeśli użytkownik wybrał już operator i nie wpisał jeszcze drugiej liczby,
    // po prostu zamień operator (np. kliknął + a potem zmienił na -)
    if (this.shouldResetScreen && this.previousOperand !== "") {
      this.operation = operation;
      return;
    }

    if (this.previousOperand !== "") {
      this.compute();
    }

    this.operation = operation;
    this.previousOperand = this.currentOperand;
    this.shouldResetScreen = true;
    this.currentOperand = "0";
  }

  compute() {
    if (this.isError) return;
    let computation;
    const prev = parseFloat(this.previousOperand);
    const current = parseFloat(this.currentOperand);

    if (isNaN(prev) || isNaN(current)) return;

    switch (this.operation) {
      case "+":
        computation = prev + current;
        break;
      case "-":
        computation = prev - current;
        break;
      case "×":
      case "*":
        computation = prev * current;
        break;
      case "÷":
      case "/":
        // WALIDACJA: Dzielenie przez zero
        if (current === 0) {
          this.currentOperand = "Błąd: / 0";
          this.isError = true;
          this.operation = undefined;
          this.previousOperand = "";
          return;
        }
        computation = prev / current;
        break;
      default:
        return;
    }

    // WALIDACJA: Overflow (wynik zbyt duży lub zbyt mały dla JS)
    if (!isFinite(computation) || Math.abs(computation) > 999999999999) {
      this.currentOperand = "Zbyt duża";
      this.isError = true;
      this.operation = undefined;
      this.previousOperand = "";
      return;
    }

    // WALIDACJA: Naprawa precyzji (np. 0.1 + 0.2)
    this.currentOperand = (+parseFloat(computation.toFixed(8))).toString();

    this.operation = undefined;
    this.previousOperand = "";
    this.shouldResetScreen = true;
  }

  getDisplayNumber(number) {
    if (this.isError) return number;
    const stringNumber = number.toString();
    const isNegative = stringNumber.startsWith("-");
    const unsigned = isNegative ? stringNumber.slice(1) : stringNumber;
    const [integerPart, decimalDigits] = unsigned.split(".");
    const integerDigits = parseFloat(integerPart);
    let integerDisplay;

    if (isNaN(integerDigits)) {
      integerDisplay = "0";
    } else {
      integerDisplay = integerDigits.toLocaleString("en", {
        maximumFractionDigits: 0,
      });
    }

    const sign = isNegative ? "-" : "";
    if (decimalDigits != null) {
      return `${sign}${integerDisplay}.${decimalDigits}`;
    } else {
      return `${sign}${integerDisplay}`;
    }
  }

  updateDisplay() {
    const currentDisplay = this.getDisplayNumber(this.currentOperand);
    this.currentOperandTextElement.innerText = currentDisplay;

    // Dynamiczny rozmiar czcionki w zależności od długości liczby
    const len = currentDisplay.replace(/[,. ]/g, "").length;
    const el = this.currentOperandTextElement;
    el.classList.remove("size-md", "size-sm", "size-xs");
    if (len >= 10) el.classList.add("size-xs");
    else if (len >= 7) el.classList.add("size-sm");
    else if (len >= 5) el.classList.add("size-md");

    if (this.operation != null) {
      this.previousOperandTextElement.innerText = `${this.getDisplayNumber(this.previousOperand)} ${this.operation}`;
    } else {
      this.previousOperandTextElement.innerText = "";
    }
  }
}

// --- OBSŁUGA INTERFEJSU ---
const numberButtons = document.querySelectorAll("[data-number]");
const operationButtons = document.querySelectorAll("[data-operation]");
const equalsButton = document.querySelector("[data-equals]");
const deleteButton = document.querySelector("[data-delete]");
const allClearButton = document.querySelector("[data-all-clear]");
const previousOperandTextElement = document.querySelector(
  "[data-previous-operand]",
);
const currentOperandTextElement = document.querySelector(
  "[data-current-operand]",
);

const calculator = new Calculator(
  previousOperandTextElement,
  currentOperandTextElement,
);

numberButtons.forEach((button) => {
  button.addEventListener("click", () => {
    calculator.appendNumber(button.innerText);
    calculator.updateDisplay();
  });
});

operationButtons.forEach((button) => {
  button.addEventListener("click", () => {
    calculator.chooseOperation(button.innerText);
    calculator.updateDisplay();
  });
});

equalsButton.addEventListener("click", () => {
  calculator.compute();
  calculator.updateDisplay();
});

allClearButton.addEventListener("click", () => {
  calculator.clear();
  calculator.updateDisplay();
});

deleteButton.addEventListener("click", () => {
  calculator.delete();
  calculator.updateDisplay();
});

// WALIDACJA: Pełna obsługa klawiatury
document.addEventListener("keydown", (e) => {
  if ((e.key >= "0" && e.key <= "9") || e.key === ".")
    calculator.appendNumber(e.key);
  if (e.key === "Enter" || e.key === "=") {
    e.preventDefault();
    calculator.compute();
  }
  if (e.key === "Backspace") calculator.delete();
  if (e.key === "Escape") calculator.clear();
  if (["+", "-", "*", "/"].includes(e.key)) {
    e.preventDefault();
    let op = e.key;
    if (op === "*") op = "×";
    if (op === "/") op = "÷";
    calculator.chooseOperation(op);
  }
  calculator.updateDisplay();
});
