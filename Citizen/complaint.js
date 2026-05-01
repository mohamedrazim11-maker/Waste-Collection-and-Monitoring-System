document.getElementById("form").addEventListener("submit", function(e) {

    let contact = document.getElementById("contact").value;
    let area = document.getElementById("area").value;
    let complaint = document.getElementById("complaint").value;

    let contactPattern = /^0[0-9]{9}$/;

    document.getElementById("contactError").innerText = "";
    document.getElementById("areaError").innerText = "";
    document.getElementById("complaintError").innerText = "";

    let isValid = true;

    if (contact == "") {
        document.getElementById("contactError").innerText = "Contact is required!";
        isValid = false;
    } else if (!contactPattern.test(contact)) {
        document.getElementById("contactError").innerText = "Invalid contact! Example: 0771234567";
        isValid = false;
    }

    if (area == "") {
        document.getElementById("areaError").innerText = "Area is required!";
        isValid = false;
    }

    if (complaint == "") {
        document.getElementById("complaintError").innerText = "Complaint is required!";
        isValid = false;
    }

    if (!isValid) {
        e.preventDefault();
    }

});