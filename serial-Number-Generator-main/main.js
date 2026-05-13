let btn = document.querySelector(".generate");
let serial = document.querySelector(".serial");
btn.onclick = function() {
    let char  = "1234567890ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz";
    let charCount = 10;
    let empty = "";
    
    for (let i = 0; i < charCount; i++) {
        empty += char.charAt(Math.floor(Math.random() * char.length));
    }
    
    serial.innerHTML = empty;
}