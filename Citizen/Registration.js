document.querySelector("form").addEventListener("submit", function(e){
  e.preventDefault();

let nic = document.querySelector('[name="nicNUM"]').value;
let district = document.querySelector('[name="district"]').value;
let username = document.querySelector('[name="username"]').value;
let password = document.querySelector('[name="password"]').value;

let nicPattern = /^[0-9]{9}[Vv]$|^[0-9]{12}$/;
let isValid = true;


if (nic===""){
    alert("Nic is required!");
    isValid = false;
} if (nic !== "" && !nicPattern.test(nic)) {
    alert("Invalid NIC! Use format: 952345678V or 199523456789");
    isValid = false;
}  if (district===""){
    alert("Select a district!");
    isValid = false;     
}  if (username===""){
    alert("Username is required!");
    isValid = false;
}  if (password===""){
    alert("Password is required!");
    isValid = false;
}  if (password.length < 6){
    alert("Password must be at least 6 characters!");
    isValid = false;
} if (isValid){
    alert("Registration successful!");
}


});
