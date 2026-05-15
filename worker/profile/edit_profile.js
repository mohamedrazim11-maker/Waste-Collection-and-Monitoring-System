<script>
document.querySelector("form").addEventListener("submit", function(e){

    let name = document.forms[0]["up_name"].value.trim();
    let district = document.forms[0]["up_district"].value;
    let contact = document.forms[0]["up_contact"].value.trim();

    // ---Namevalidation
    if(name === ""){
        alert("Please enter your name");
        e.preventDefault();
        return;
    }

    // ---District validation
    if(district === ""){
        alert("Please select a district");
        e.preventDefault();
        return;
    }

    // ---Contact validation
    if(contact === ""){
        alert("Please enter contact number");
        e.preventDefault();
        return;
    }

    // ---Only numbers validation for contact
    let phonePattern = /^[0-9]{10}$/;

    if(!phonePattern.test(contact)){
        alert("Contact number must contain 10 digits only");
        e.preventDefault();
        return;
    }

});
</script>