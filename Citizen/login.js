document.querySelector("form").addEventListener("submit", function(e){
    e.preventDefault();

let nic = document.querySelector('[name ="nicNUM"]').value;
let password = document.querySelector('[name="password"]').value;    

let isValid = true;

if (nic===""){
    alert("NIC is required!");
    isValid=false;

}

if (password===""){
    alert("Password is required!");
    isValid=false;

}

if (isValid){
    this.submit();
}
});