function check_login_data(){
    
    let email=document.getElementById('user_email').value.trim();
    let pass=document.getElementById('user_password').value.trim();

    
    if(email=== "" || pass=== ""){
        alert("Email and Password are required!");
        return false; 
    }

    /*let emailPattern= /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if(!emailPattern.test(email)){
        alert("Please enter a valid email address format (e.g. name@example.com).");
        return false;
    }*/

    if(pass.length<5){
        alert("Password is too short. Please check again.");
        return false;
    }

    return true;
}

function check_signup_data(){
    
    let email=document.getElementById('user_email').value.trim();
    let pass=document.getElementById('user_password').value.trim();

    if(email=== "" || pass=== ""){
        alert("Please fill in all fields.");
        return false;
    }

   /* let emailPattern= /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if(!emailPattern.test(email)){
        alert("Please enter a valid email address.");
        return false;
    }*/

    if(pass.length <6){
        alert("Password must be at least 6 characters long for security.");
        return false;
    }
    return true;
}


