function toggleDarkMode() {
    var body = document.body;
    if (body.className === "dark-mode") {
        body.className = "";
    } else {
        body.className = "dark-mode";
    }
}

function validateContactForm() {
    var name = document.getElementById("name").value;
    var email = document.getElementById("email").value;
    var message = document.getElementById("message").value;
    
    if (name === "" || email === "" || message === "") {
        document.getElementById("formMessage").innerHTML = "All fields are required (including Message)!";
        return false;
    }
    
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
        document.getElementById("formMessage").innerHTML = "Invalid email";
        return false;
    }
    
    return true;
}
