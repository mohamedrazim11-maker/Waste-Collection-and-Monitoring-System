document.querySelector("form").addEventListener("submit", function(e) {
   

    let nic = document.getElementById("nic").value;
    let password = document.getElementById("password").value;

    document.getElementById("nicError").innerText = "";
    document.getElementById("passwordError").innerText = "";

    let isValid = true;

    if (nic == "") {
        document.getElementById("nicError").innerText = "NIC is required!";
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