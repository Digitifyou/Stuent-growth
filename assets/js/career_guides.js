document.getElementById("career-guides-form").addEventListener("submit", function (e) {
    e.preventDefault();

    const name = document.getElementById("name")?.value;
    const age = document.getElementById("age")?.value;
    const degree = document.getElementById("degree")?.value;
    const year = document.getElementById("year")?.value;
    const interest = document.getElementById("interest")?.value;
    const strengths = document.getElementById("strengths")?.value;
    const weakness = document.getElementById("weakness")?.value;
    const jobTitle = document.getElementById("jobTitle")?.value;
    const loction = document.getElementById("loction")?.value;

    // Validate inputs
    if (!name || !age || !degree || !year || !interest || !strengths || !weakness || !jobTitle || !loction) {
        alert("Please fill out all required fields.");
        return;
    }

    // Hide the form and show a loading message
    document.getElementById("input-section").style.display = "none";
    const resultsSection = document.getElementById("results-section");
    
    resultsSection.innerHTML = "<p>Generating recommendations, please wait...</p>";
    resultsSection.style.display = "block";

    // Fetch recommendations
    fetchCareerGuides({ name, age, degree, year, interest, strengths, weakness, jobTitle, loction });
});

function fetchCareerGuides(details) {
    fetch("../public/career_guides.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(details),
    })
        .then((res) => res.json())
        .then((data) => {
            const resultsSection = document.getElementById("results-section");
            resultsSection.innerHTML = data.recommendation || "<p>Unable to generate recommendations. Please try again.</p>";
            resultsSection.style.display = "block";

        })
        .catch((err) => {
            console.error("Error fetching career guides:", err);
            const resultsSection = document.getElementById("results-section");
            resultsSection.innerHTML = "<p>An error occurred while generating recommendations. Please try again later.</p>";
        });
}



document.getElementById("download-doc").addEventListener("click", function () {
    const content = document.getElementById("career-guides-result").innerHTML;

    if (!content.trim()) {
        alert("No recommendations to download.");
        return;
    }

    const docContent = `
        <html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" xmlns="http://www.w3.org/TR/REC-html40">
        <head>
            <meta charset="utf-8">
            <title>Career Recommendations</title>
        </head>
        <body>
            <h1>Career Recommendations</h1>
            ${content}
        </body>
        </html>
    `;

    const blob = new Blob(['\ufeff', docContent], { type: 'application/msword' });
    const url = URL.createObjectURL(blob);

    const link = document.createElement('a');
    link.href = url;
    link.download = 'Career_Recommendations.doc';

    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
});
