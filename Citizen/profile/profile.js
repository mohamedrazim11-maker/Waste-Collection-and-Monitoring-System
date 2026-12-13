document.getElementById("profileForm").addEventListener("submit", function(e) {

    let name = document.getElementById("name").value;
    let password = document.getElementById("password").value;

    document.getElementById("nameError").innerText = "";
    document.getElementById("passwordError").innerText = "";

    let isValid = true;

    if (name == "") {
        document.getElementById("nameError").innerText = "Name is required!";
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