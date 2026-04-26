function showError(input, message) {
    let existing = input.parentNode.querySelector(".error");
    if (existing) existing.remove();

    let span = document.createElement("span");
    span.className = "error";
    span.style.color = "red";
    span.style.fontSize = "12px";
    span.style.display = "block";
    span.innerText = message;

    input.insertAdjacentElement("afterend", span);
}

function clearErrors() {
    document.querySelectorAll(".error").forEach(e => e.remove());
}


document.querySelector("form").addEventListener("submit", function(e) {
    e.preventDefault();

    let nicInput = document.querySelector('[name="nicNUM"]');
    let districtInput = document.querySelector('[name="district"]');
    let usernameInput = document.querySelector('[name="username"]');
    let emailInput = document.querySelector('[name="email"]');
    let ageInput = document.querySelector('[name="age"]');
    let passwordInput = document.querySelector('[name="password"]');

    
    let nic = nicInput.value;
    let district = districtInput.value;
    let username = usernameInput.value;
    let email = emailInput.value;
    let age = ageInput.value;
    let password = passwordInput.value;

    clearErrors();

    let nicPattern = /^[0-9]{9}[Vv]$|^[0-9]{12}$/;
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    let isValid = true;

    if (nic === "") {
        showError(nicInput, "NIC is required!");
        isValid = false;
    } else if (!nicPattern.test(nic)) {
        showError(nicInput, "Invalid NIC! Use format: 952345678V or 199523456789");
        isValid = false;
    }

    if (district === "") {
        showError(districtInput, "Please select a district!");
        isValid = false;
    }

    
    if (username === "") {
        showError(usernameInput, "Username is required!");
        isValid = false;
    }

  
    if (email === "") {
        showError(emailInput, "Email is required!");
        isValid = false;
    } else if (!emailPattern.test(email)) {
        showError(emailInput, "Invalid email! Example: example@gmail.com");
        isValid = false;
    }

    
    if (age === "") {
        showError(ageInput, "Age is required!");
        isValid = false;
    } else if (age < 18 || age > 60) {
        showError(ageInput, "Age must be between 18 and 60!");
        isValid = false;
    }

    
    if (password === "") {
        showError(passwordInput, "Password is required!");
        isValid = false;
    } else if (password.length < 6) {
        showError(passwordInput, "Password must be at least 6 characters!");
        isValid = false;
    }

    
    if (isValid) {
        this.submit();
    }

});