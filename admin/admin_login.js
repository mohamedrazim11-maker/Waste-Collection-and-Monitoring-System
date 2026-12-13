document.querySelector("form").addEventListener("submit", function(e) {

    let username = document.getElementById("username").value;
    let password = document.getElementById("password").value;

    document.getElementById("usernameError").innerText = "";
    document.getElementById("passwordError").innerText = "";

    let isValid = true;

    if (username == "") {
        document.getElementById("usernameError").innerText = "Username is required!";
        isValid = false;
    }

    if (password == "") {
        document.getElementById("passwordError").innerText = "Password is required!";
        isValid = false;
    }

    if (!isValid) {
        e.preventDefault();
    }

});