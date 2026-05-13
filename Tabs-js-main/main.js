let tabs = document.querySelectorAll(".tabs li");
let divs = document.querySelectorAll(".content > div");
let tabArray = Array.from(tabs);
let divArray = Array.from(divs);



tabArray.forEach((ele) => {
    ele.addEventListener("click", function (e) {
        tabArray.forEach((t) => {
            t.classList.remove("active");
        })
        e.currentTarget.classList.add("active")
        divArray.forEach((d)=>{
            d.style.display = "none";
        })
        document.querySelector(e.currentTarget.dataset.cont).style.display = "block";
    })
})

