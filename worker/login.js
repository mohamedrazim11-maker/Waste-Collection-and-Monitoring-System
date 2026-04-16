document.querySelector("form").addEventListener("submit", function(e) {
    e.preventDefault();

    
    let username = document.querySelector('[name="nic"]').value;
    let password = document.querySelector('[name="password"]').value;
    
    let isValid = true;

    if (username===""){
        alert("NIC Number is required!");
        isValid = false;

    }

    if (password===""){
        alert("Password is required!");
        isValid = false;
    }

    if(isValid){
        this.submit();
    }

});