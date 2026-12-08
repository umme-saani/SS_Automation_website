document.addEventListener("DOMContentLoaded", function() {
    document.querySelector("#login_form").addEventListener("submit", function(e){
        if(encryptForm()) return true;
        e.preventDefault();
    });
});

function encryptForm()
{
    var pass=document.getElementById('password').value;
    if(pass==""){
        document.getElementById('err').innerHTML='Error:Password is missing';
        return false;
    }else{
        var hash = LaravelEncrypt.encrypt(document.getElementById("password").value);
        document.getElementById('password').value=hash;
        return true;
        
    }
}