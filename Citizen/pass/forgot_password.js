document.getElementById("forgotForm").addEventListener("submit", function(e) {

    let name = document.getElementById("name").value;
    let phone = document.getElementById("phone").value;
    let nic = document.getElementById("nic").value;

    let nicPattern = /^[0-9]{9}[Vv]$|^[0-9]{12}$/;
    let phonePattern = /^0[0-9]{9}$/;

    document.getElementById("nameError").innerText = "";
    document.getElementById("phoneError").innerText = "";
    document.getElementById("nicError").innerText = "";

    let isValid = true;

    if (name == "") {
        document.getElementById("nameError").innerText = "Username is required!";
        isValid = false;
    }

    if (phone == "") {
        document.getElementById("phoneError").innerText = "Phone number is required!";
        isValid = false;
    } else if (!phonePattern.test(phone)) {
        document.getElementById("phoneError").innerText = "Invalid phone! Example: 0771234567";
        isValid = false;
    }

    if (nic == "") {
        document.getElementById("nicError").innerText = "NIC is required!";
        isValid = false;
    } else if (!nicPattern.test(nic)) {
        document.getElementById("nicError").innerText = "Invalid NIC format!";
        isValid = false;
    }

    if (!isValid) {
        e.preventDefault();
    }

});