document.querySelector("form").addEventListener("submit", function(e) {

    let nic = document.getElementById("nic").value;
    let district = document.getElementById("district").value;
    let username = document.getElementById("username").value;
    let email = document.getElementById("email").value;
    let age = document.getElementById("age").value;
    let password = document.getElementById("password").value;

    let nicPattern = /^[0-9]{9}[Vv]$|^[0-9]{12}$/;
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    document.getElementById("nicError").innerText = "";
    document.getElementById("districtError").innerText = "";
    document.getElementById("usernameError").innerText = "";
    document.getElementById("emailError").innerText = "";
    document.getElementById("ageError").innerText = "";
    document.getElementById("passwordError").innerText = "";

    let isValid = true;

    if (nic == "") {
        document.getElementById("nicError").innerText = "NIC is required!";
        isValid = false;
    } else if (!nicPattern.test(nic)) {
        document.getElementById("nicError").innerText = "Invalid NIC format!";
        isValid = false;
    }

    if (district == "") {
        document.getElementById("districtError").innerText = "Please select a district!";
        isValid = false;
    }

    if (username == "") {
        document.getElementById("usernameError").innerText = "Username is required!";
        isValid = false;
    }

    if (email == "") {
        document.getElementById("emailError").innerText = "Email is required!";
        isValid = false;
    } else if (!emailPattern.test(email)) {
        document.getElementById("emailError").innerText = "Invalid email format!";
        isValid = false;
    }

    if (age == "") {
        document.getElementById("ageError").innerText = "Age is required!";
        isValid = false;
    } else if (age < 18 || age > 60) {
        document.getElementById("ageError").innerText = "Age must be between 18 and 60!";
        isValid = false;
    }

    if (password == "") {
        document.getElementById("passwordError").innerText = "Password is required!";
        isValid = false;
    } else if (password.length < 6) {
        document.getElementById("passwordError").innerText = "Password must be at least 6 characters!";
        isValid = false;
    }

    if (!isValid) {
        e.preventDefault();
    }

});