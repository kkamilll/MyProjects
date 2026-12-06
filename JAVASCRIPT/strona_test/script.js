// Klucz poprawnych odpowiedzi
const answers = {
  q1: "b",
  q2: "b",
  q3: "a",
  q4: "a",
  q5: "b",
  q6: "b",
  q7: "c",
  q8: "c",
  q9: "c",
  q10: "a",
  q11: "b",
  q12: "a",
  q13: "d",
  q14: "c",
  q15: "c",
  q16: "a",
  q17: "d",
  q18: "d",
  q19: "b",
  q20: "b",
  q21: "b",
  q22: "b",
  q23: "b",
  q24: "d",
  q25: "c",
  q26: "b",
  q27: "c",
  q28: "b",
  q29: "d",
  q30: "b",
  q31: "b",
  q32: "d",
  q33: "d",
  q34: "b",
  q35: "c",
  q36: "d",
  q37: "c",
  q38: "a",
  q39: "a",
  q40: "b",
};

const form = document.getElementById("quizForm");
const resultDiv = document.getElementById("result");

form.addEventListener("submit", function (e) {
  e.preventDefault();

  let score = 0;
  let total = Object.keys(answers).length;

  for (let q in answers) {
    const selected = document.querySelector(`input[name="${q}"]:checked`);
    if (selected && selected.value === answers[q]) {
      score++;
    }
  }

  const percent = Math.round((score / total) * 100);

  resultDiv.innerHTML = `
        Twój wynik: <strong>${score} / ${total}</strong><br>
        (${percent}%)
    `;
});
