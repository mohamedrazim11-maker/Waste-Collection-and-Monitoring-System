let textarea = document.querySelector('[name="complaint"]');

if (textarea) {
    let counter = document.createElement("p");
    counter.style.fontSize = "12px";
    counter.style.color = "gray";
    counter.innerText = "Characters: 0 / 500";
    textarea.insertAdjacentElement("afterend", counter);

    textarea.addEventListener("input", function() {
        let count = textarea.value.length;
        counter.innerText = "Characters: " + count + " / 500";
        if (count > 500) {
            counter.style.color = "red";
        } else {
            counter.style.color = "gray";
        }
    });
}


document.querySelector("form").addEventListener("submit", function(e) {
    e.preventDefault();

    let nic = document.querySelector('[name="nic"]').value;
    let name = document.querySelector('[name="name"]').value;
    let contact = document.querySelector('[name="contact"]').value;
    let district = document.querySelector('[name="district"]').value;
    let area = document.querySelector('[name="area"]').value;
    let complaint = document.querySelector('[name="complaint"]').value;

    let nicPattern = /^[0-9]{9}[Vv]$|^[0-9]{12}$/;
    let contactPattern = /^0[0-9]{9}$/;
    let isValid = true;

    if (nic === "") {
        alert("NIC is required!");
        isValid = false;
    } else if (!nicPattern.test(nic)) {
        alert("Invalid NIC! Use format: 952345678V or 199523456789");
        isValid = false;
    }

    if (name === "") {
        alert("Full name is required!");
        isValid = false;
    }

    if (contact === "") {
        alert("Contact is required!");
        isValid = false;
    } else if (!contactPattern.test(contact)) {
        alert("Invalid contact! Example: 0771234567");
        isValid = false;
    }

    if (district === "") {
        alert("Please select a district!");
        isValid = false;
    }

    if (area === "") {
        alert("Area is required!");
        isValid = false;
    }

    if (complaint === "") {
        alert("Complaint is required!");
        isValid = false;
    } else if (complaint.length > 500) {
        alert("Complaint must be less than 500 characters!");
        isValid = false;
    }

    if (isValid) {
        this.submit();
    }

});