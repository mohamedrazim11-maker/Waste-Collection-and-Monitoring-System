document.getElementById("edit_prof").addEventListener("submit",function(e){

    let name = document.getElementById("up_name").value;
    let district = document.getElementById("up_district").value;
    let contact = document.getElementById("up_contact").value;

    let contactPattern = /^0[0-9]{9}$/;
    
   document.getElementById("nameError").innerText = "";
   document.getElementById("districtError").innerText = "";
   document.getElementById("contactError").innerText = "";

    let isValid = true;

    if (name == ""){
        document.getElementById("nameError").innerText = "User name is required!";
        isValid = false;
    }

    if (district == ""){
        document.getElementById("districtError").innerText = "Please select a district!";
        isValid = false;
    }

    if (contact == ""){
        document.getElementById("contactError").innerText = "Phone number is required!";
        isValid = false;

    } else if (!contactPattern.test(contact)) {
        document.getElementById("contactError").innerText = "Invalid phone! Example: 0771234567";
        isValid = false;
    }
    
    if (!isValid){
        e.preventDefault();
    }
});

