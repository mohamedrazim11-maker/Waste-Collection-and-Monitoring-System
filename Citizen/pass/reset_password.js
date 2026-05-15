document.getElementById("resetForm").addEventListener("submit", function(e) {

    let newPassword = document.getElementById("new_password").value;
    let confirmPassword = document.getElementById("confirm_password").value;

    document.getElementById("passwordError").innerText = "";
    document.getElementById("confirmError").innerText = "";

    let isValid = true;

    if (newPassword == "") {
        document.getElementById("passwordError").innerText = "Password is required!";
        isValid = false;
    } else if (newPassword.length < 6) {
        document.getElementById("passwordError").innerText = "Password must be at least 6 characters!";
        isValid = false;
    }

    if (confirmPassword == "") {
        document.getElementById("confirmError").innerText = "Please confirm your password!";
        isValid = false;
    } else if (newPassword !== confirmPassword) {
        document.getElementById("confirmError").innerText = "Passwords do not match!";
        isValid = false;
    }

    if (!isValid) {
        e.preventDefault();
    }

});