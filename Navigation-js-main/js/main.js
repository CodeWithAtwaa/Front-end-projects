let toggle = document.querySelector(".toggle");
let nav = document.querySelector("nav");
let xmark = document.querySelector(".fa-xmark");
toggle.onclick = function() {
    nav.classList.toggle("open"); 
    if (nav.classList.contains("open")) {
        toggle.querySelector(".fa-bars").style.display = "none"; 
        xmark.style.display = "block"; 
    } else {
        toggle.querySelector(".fa-bars").style.display = "block"; 
        xmark.style.display = "none"; 
    }
}
xmark.onclick = function() {
    nav.classList.remove("open"); 
    toggle.querySelector(".fa-bars").style.display = "block"; 
    xmark.style.display = "none"; 
}