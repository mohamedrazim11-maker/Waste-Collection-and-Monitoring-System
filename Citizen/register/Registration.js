document.querySelector("form").addEventListener("submit", function(e) {
    e.preventDefault();

    let nic = document.getElementById("nic").value;
    let district = document.getElementById("district").value;
    let name = document.getElementById("name").value;
    let password = document.getElementById("password").value;

    let nicPattern = /^[0-9]{9}[Vv]$|^[0-9]{12}$/;

    document.getElementById("nicError").innerText = "";
    document.getElementById("districtError").innerText = "";
    document.getElementById("nameError").innerText = "";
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

    if (name == "") {
        document.getElementById("nameError").innerText = "Username is required!";
        isValid = false;
    }

    if (password == "") {
        document.getElementById("passwordError").innerText = "Password is required!";
        isValid = false;
    } else if (password.length < 6) {
        document.getElementById("passwordError").innerText = "Password must be at least 6 characters!";
        isValid = false;
    }

    if (isValid) {
        this.submit();
    }

});