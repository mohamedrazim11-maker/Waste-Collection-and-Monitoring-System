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
    let passwordInput = document.querySelector('[name="password"]');

    let nic = nicInput.value;
    let password = passwordInput.value;

    clearErrors();

    let isValid = true;

    if (nic === "") {
        showError(nicInput, "NIC is required!");
        isValid = false;
    }

    if (password === "") {
        showError(passwordInput, "Password is required!");
        isValid = false;
    }

    if (isValid) {
        this.submit();
    }

});