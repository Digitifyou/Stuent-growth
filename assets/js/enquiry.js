document.getElementById("enquiry-form").addEventListener("submit", function (e) {
    e.preventDefault();

    const name = document.getElementById("name").value;
    const email = document.getElementById("email").value;
    const phone = document.getElementById("phone").value;

    fetch("../routes/enquiry.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ name, email, phone })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            // Redirect to career_guides.html
            window.location.href = "../frontend/" + data.redirect;
        } else {
            alert(data.message || "Error submitting your enquiry. Please try again.");
        }
    })
    .catch(err => console.error("Error:", err));
});
