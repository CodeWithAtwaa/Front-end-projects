let container = document.querySelector(".container");
let title = document.querySelector(".title");
let btn = document.querySelector(".btn");
let ul = document.querySelector("ul");
// check online or not
window.onload = function(){
    if(window.navigator.onLine){
        online();
    }else{
        offline();
    }
}

window.addEventListener("online" , function(){
    online();
})
window.addEventListener("offline" , function(){
    offline();
})

btn.onclick = function(){
    window.location.reload();
}

function online(){
    title.innerHTML = "Online Now";
    title.style.color = "green";
    ul.classList.add("hidde");
    btn.classList.add("hidde");
}

function offline(){
    title.innerHTML = "Offline now";
    title.style.color = "#666";
    ul.classList.remove("hidde");
    btn.classList.remove("hidde");
}