const myProjects = [
    { title: "Static Portfolio Layout", difficulty: "Easy", status: "Completed" },
    { title: "Interactive UI Modules", difficulty: "Medium", status: "In Progress" },
    { title: "Full-Stack Server Connection", difficulty: "Hard", status: "Upcoming" }
];

// 2. Loop to display items in the browser developer tools console
console.log("--- Current Project Registry ---");
myProjects.forEach((project, index) => {
    console.log(`${index + 1}. ${project.title} | Level: ${project.difficulty} | Status: ${project.status}`);
});
const themeButton = document.getElementById("theme-btn");

themeButton.addEventListener("click", function() {
    // This will print in your inspect console every time you click
    console.log("Theme button was clicked!"); 
    
    // Toggle the class on the body
    document.body.classList.toggle("dark-theme");
});
// Grab the form and the error container elements
const registrationForm = document.querySelector("form");
const errorDisplay = document.getElementById("error-message");

// Intercept the submission event
registrationForm.addEventListener("submit", function(event) {
    // Clear any previous error messages
    errorDisplay.innerText = "";

    // Fetch current real-time values from the inputs
    const nameValue = document.getElementById("username").value.trim();
    const emailValue = document.getElementById("useremail") ? document.getElementById("useremail").value.trim() : "test@test.com";

    let errors = [];

    // Validation Rules
    if (nameValue.length < 3) {
        errors.push("Name must be at least 3 characters long.");
    }
    if (!emailValue.includes("@")) {
        errors.push("Please provide a valid email layout.");
    }

    // If errors exist, stop the form from resetting the page and show warnings
    if (errors.length > 0) {
        event.preventDefault(); // STOPS the form execution loop
        errorDisplay.innerHTML = errors.join("<br>");
    }
});