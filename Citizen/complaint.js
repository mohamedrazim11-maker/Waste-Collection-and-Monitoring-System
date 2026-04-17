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

    let nicInput = document.querySelector('[name="nic"]');
    let nameInput = document.querySelector('[name="name"]');
    let contactInput = document.querySelector('[name="contact"]');
    let districtInput = document.querySelector('[name="district"]');
    let areaInput = document.querySelector('[name="area"]');
    let complaintInput = document.querySelector('[name="complaint"]');

    let nic = nicInput.value;
    let name = nameInput.value;
    let contact = contactInput.value;
    let district = districtInput.value;
    let area = areaInput.value;
    let complaint = complaintInput.value;

    clearErrors();

    let nicPattern = /^[0-9]{9}[Vv]$|^[0-9]{12}$/;
    let contactPattern = /^0[0-9]{9}$/;

    let isValid = true;

    if (nic === "") {
        showError(nicInput, "NIC is required!");
        isValid = false;
    } else if (!nicPattern.test(nic)) {
        showError(nicInput, "Invalid NIC! Use format: 952345678V or 199523456789");
        isValid = false;
    }

    if (name === "") {
        showError(nameInput, "Full name is required!");
        isValid = false;
    }

    if (contact === "") {
        showError(contactInput, "Contact is required!");
        isValid = false;
    } else if (!contactPattern.test(contact)) {
        showError(contactInput, "Invalid contact! Example: 0771234567");
        isValid = false;
    }

    if (district === "") {
        showError(districtInput, "Please select a district!");
        isValid = false;
    }

    if (area === "") {
        showError(areaInput, "Area is required!");
        isValid = false;
    }

    if (complaint === "") {
        showError(complaintInput, "Complaint is required!");
        isValid = false;
    } else if (complaint.length > 500) {
        showError(complaintInput, "Complaint must be less than 500 characters!");
        isValid = false;
    }

    if (isValid) {
        this.submit();
    }

});