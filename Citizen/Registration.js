document.querySelector("form").addEventListener("submit", function(e) {
    e.preventDefault(); // Stop form from submitting immediately

    let nic = document.querySelector('[name="nicNUM"]').value;
    let district = document.querySelector('[name="district"]').value;
    let username = document.querySelector('[name="username"]').value;
    let password = document.querySelector('[name="password"]').value;

    let nicPattern = /^[0-9]{9}[Vv]$|^[0-9]{12}$/;
    let isValid = true;

    if (nic === "") {
        alert("NIC is required!");
        isValid = false;
    } else if (!nicPattern.test(nic)) {
        alert("Invalid NIC! Use format: 952345678V or 199523456789");
        isValid = false;
    } else if (district === "") {
        alert("Select a district!");
        isValid = false;
    } else if (username === "") {
        alert("Username is required!");
        isValid = false;
    } else if (password.length < 6) {
        alert("Password must be at least 6 characters!");
        isValid = false;
    }

    if (isValid) {
        // This is the important part: manually trigger the form submission to PHP
        this.submit(); 
    }
});