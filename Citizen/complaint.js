document.querySelector("form").addEventListener("submit", function(e) {
    e.preventDefault();

    let nic = document.querySelector('[name="nic"]').value;
    let name = document.querySelector('[name="name"]').value;
    let contact = document.querySelector('[name="contact"]').value;
    let district = document.querySelector('[name="district"]').value;
    let area = document.querySelector('[name="area"]').value;
    let complaint = document.querySelector('[name="complaint"]').value;

    let nicPattern = /^[0-9]{9}[Vv]$|^[0-9]{12}$/;
    let contactpattern = /^0[0-9]{9}$/;
    let isValid = true;

    if (nic === "") {
        alert("NIC is required!");
        isValid = false;
    }

    if (nic !== "" && !nicPattern.test(nic)) {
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
    }

    if (!contactpattern.test(contact)){
        alert("Invalid contact! EX:0771234567");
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
    }

    if (isValid) {
        this.submit();
    }

});