function showError(input, message) {
  // Remove any existing error for this input
  let existing = input.parentNode.querySelector(".error");
  if (existing) existing.remove();

  // Remove red border from previous state
  input.classList.remove("input-error");

  // Create error message span
  let span = document.createElement("span");
  span.className = "error";
  span.innerText = message;

  // Add red border to the input
  input.classList.add("input-error");

  input.insertAdjacentElement("afterend", span);
}

function clearErrors() {
  document.querySelectorAll(".error").forEach(function (e) {
    e.remove();
  });
  document.querySelectorAll(".input-error").forEach(function (e) {
    e.classList.remove("input-error");
  });
}

// Wait for DOM to fully load before attaching listener
document.addEventListener("DOMContentLoaded", function () {
  var form = document.getElementById("loginForm");

  if (!form) {
    console.error("Login form not found!");
    return;
  }

  form.addEventListener("submit", function (e) {
    e.preventDefault();

    var nicInput = document.getElementById("nic");
    var passwordInput = document.getElementById("password");

    clearErrors();

    var isValid = true;
    //the condition checks whether the NIC and password fields are empty
    if (nicInput.value.trim() === "") {
      //trim() removes unwanted spaces
      showError(nicInput, "NIC Number is required!");
      isValid = false;
    }

    //the condition checks whether the password field is empty
    if (passwordInput.value.trim() === "") {
      showError(passwordInput, "Password is required!");
      isValid = false;
    }

    if (isValid) {
      form.submit();
    }
  });

  // Clear error on input as user types
  document.getElementById("nic").addEventListener("input", function () {
    let err = this.parentNode.querySelector(".error");
    if (err) err.remove();
    this.classList.remove("input-error");
  });

  document.getElementById("password").addEventListener("input", function () {
    let err = this.parentNode.querySelector(".error");
    if (err) err.remove();
    this.classList.remove("input-error");
  });
});
