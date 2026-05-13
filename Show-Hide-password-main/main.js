let password = document.querySelector("#password");
let icon = document.querySelector("#icon");

icon.onclick = function () {
    if (password.type === "password") {
        password.type = "text";
        icon.className = "fa fa-eye";
    } else {
        password.type = "password";
        icon.className = "fa fa-eye-slash";
        
    }
}