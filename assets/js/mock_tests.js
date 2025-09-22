let questions = [];
let correctAnswers = [];

// Fetch questions when form is submitted
document.getElementById("test-form").addEventListener("submit", function (e) {
    e.preventDefault();
    const subject = document.getElementById("subject").value;
    const level = document.getElementById("level").value;
    const numQuestions = document.getElementById("num-questions").value;

    fetchQuestions(subject, level, numQuestions);
});

function fetchQuestions(subject, level, numQuestions) {
    fetch("../public/mock_tests.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ subject, level, numQuestions })
    })
    .then(res => res.json())
    .then(data => {
        questions = data.questions;
        correctAnswers = questions.map(q => q.answer);
        displayQuestions();
    })
    .catch(err => console.error("Error fetching questions:", err));
}

function displayQuestions() {
    const form = document.getElementById("questions-form");
    form.innerHTML = "";
    
    questions.forEach((q, i) => {
        const options = q.options.map((opt, index) => `
            <label>
                <input type="radio" name="q${i}" value="${String.fromCharCode(65 + index)}">
                ${String.fromCharCode(65 + index)}. ${opt}
            </label>
        `).join("");

        form.innerHTML += `<p><strong>${i + 1}. ${q.question}</strong></p>${options}`;
    });

    document.getElementById("input-section").style.display = "none";
    document.getElementById("test-section").style.display = "block";
}

function submitTest() {
    const userAnswers = questions.map((_, i) => {
        const selected = document.querySelector(`input[name="q${i}"]:checked`);
        return selected ? selected.value : "Not Answered";
    });

    let score = 0;

    const results = userAnswers.map((ans, i) => {
        const correctOptionIndex = correctAnswers[i].charCodeAt(0) - 65; // Get correct answer index (0-3)
        const selectedOptionIndex = ans !== "Not Answered" ? ans.charCodeAt(0) - 65 : null;

        const optionsHTML = questions[i].options
            .map((opt, index) => {
                if (index === correctOptionIndex) {
                    return `<li style="color: green;"><strong>${String.fromCharCode(65 + index)}. ${opt}</strong></li>`;
                } else if (index === selectedOptionIndex && ans !== correctAnswers[i]) {
                    return `<li style="color: red;">${String.fromCharCode(65 + index)}. ${opt}</li>`;
                } else {
                    return `<li>${String.fromCharCode(65 + index)}. ${opt}</li>`;
                }
            })
            .join("");

        const isCorrect = ans === correctAnswers[i];
        if (isCorrect) score++;

        return `<p>${i + 1}. ${questions[i].question}</p>
                <ul>${optionsHTML}</ul>
                <p>Your Answer: ${ans !== "Not Answered" ? ans : "No Answer"} ${
            selectedOptionIndex !== null && questions[i].options[selectedOptionIndex]
                ? `(${questions[i].options[selectedOptionIndex]})`
                : ""
        }</p>
                <p>${isCorrect ? "✅ Correct" : "❌ Incorrect"}</p>`;
    }).join("");

    document.getElementById("result").innerHTML = `
        <h3>You scored ${score} out of ${questions.length}.</h3>
        ${results}
    `;
    document.getElementById("test-section").style.display = "none";
    document.getElementById("result-section").style.display = "block";
}
