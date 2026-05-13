let title = document.getElementById("title");
let price = document.getElementById("price");
let taxes = document.getElementById("taxes");
let ads = document.getElementById("ads");
let discount = document.getElementById("discount");
let count = document.getElementById("count");
let category = document.getElementById("category");
let total = document.getElementById("total");
let submit = document.getElementById("submit");

let OTO = "create";
let temp;

const getTotal = () => {
    let result = 0;
    if (price.value !== "") {
        result = (+price.value + +taxes.value + +ads.value) - +discount.value;
        total.innerHTML = result;
        total.style.background = "green";
    } else {
        total.innerHTML = "";
        total.style.background = "#a00d02";
    }
}
let DATA;
if (localStorage.product != null) {
    DATA = JSON.parse(localStorage.product);
} else {
    DATA = [];
}

submit.onclick = function () {
    let newProduct = {
        title: title.value.toLowerCase(),
        price: price.value,
        taxes: taxes.value,
        ads: ads.value,
        discount: discount.value,
        total: total.innerHTML,
        count: count.value,
        category: category.value.toLowerCase(),
    };

    if (OTO == 'create') {
        if (newProduct.count > 1) {
            for (let i = 0; i < newProduct.count; i++) {
                DATA.push(newProduct);
            }
        } else {
            DATA.push(newProduct);
        }
    } else {
        DATA[temp] = newProduct;
        OTO = 'create'
        submit.innerHTML = 'create';
        count.style.display = "block"
    }

    localStorage.setItem('product', JSON.stringify(DATA));
    ClearData();
    showData()
}

function ClearData() {
    title.value = "";
    price.value = "";
    taxes.value = "";
    ads.value = "";
    discount.value = "";
    count.value = "";
    category.value = "";
    total.innerHTML = "";
}

function showData() {
    getTotal();
    let table = "";
    for (let i = 0; i < DATA.length; i++) {
        table += `
        <tr>
            <td>${i + 1}</td>
            <td>${DATA[i].title}</td>
            <td>${DATA[i].price}</td>
            <td>${DATA[i].taxes}</td>
            <td>${DATA[i].ads}</td>
            <td>${DATA[i].discount}</td>
            <td>${DATA[i].category}</td>
            <td>${DATA[i].total}</td>
            <td><button id="update" onclick="Update(${i})">update</button></td>
            <td><button onclick= "DeleteSpacificRow(${i})" id="delete">delete</button></td>
        </tr>
        `
    }
    document.getElementById("tbody").innerHTML = table;

    let deleteALL = document.getElementById("deleteALL");
    if (DATA.length > 0) {
        deleteALL.innerHTML = `<button onclick=DeleteAll()>Delete All (${DATA.length})</button>`;
    } else {
        deleteALL.innerHTML = "";
    }
}

showData()

function DeleteSpacificRow(id) {
    DATA.splice(id, 1);
    localStorage.product = JSON.stringify(DATA);
    showData();
}

function DeleteAll() {
    DATA = [];
    localStorage.clear();
    showData();
}

function Update(i) {
    title.value = DATA[i].title;
    price.value = DATA[i].price;
    taxes.value = DATA[i].taxes;
    ads.value = DATA[i].ads;
    discount.value = DATA[i].discount;
    getTotal();
    count.style.display = "none";
    category.value = DATA[i].category;
    submit.innerHTML = "Update"
    OTO = 'update'
    temp = i;
    scroll({
        top: 0,
        behavior: 'smooth',
    });
}

let searchMod = 'searchtitle';

function search(id) {
    let searchID = document.getElementById("search");
    if (id == 'searchtitle') {
        searchMod = 'searchtitle';
        searchID.placeholder = "Search By Title";
    } else {
        searchMod = 'searchcategory';
        searchID.placeholder = "Search By Category";
    }
    searchID.focus();
}

function searchData(value) {
    let table = '';
    if (searchMod == 'searchtitle') {
        for (let i = 0; i < DATA.length; i++) {
            if (DATA[i].title.includes(value.toLowerCase())) {
                table += `
                <tr>
                    <td>${i + 1}</td>
                    <td>${DATA[i].title}</td>
                    <td>${DATA[i].price}</td>
                    <td>${DATA[i].taxes}</td>
                    <td>${DATA[i].ads}</td>
                    <td>${DATA[i].discount}</td>
                    <td>${DATA[i].category}</td>
                    <td>${DATA[i].total}</td>
                    <td><button id="update" onclick="Update(${i})">update</button></td>
                    <td><button onclick= "DeleteSpacificRow(${i})" id="delete">delete</button></td>
                </tr>
        `
            }
        }
    } else {
        for (let i = 0; i < DATA.length; i++) {
            if (DATA[i].category.includes(value.toLowerCase())) {
                table += `
                <tr>
                    <td>${i + 1}</td>
                    <td>${DATA[i].title}</td>
                    <td>${DATA[i].price}</td>
                    <td>${DATA[i].taxes}</td>
                    <td>${DATA[i].ads}</td>
                    <td>${DATA[i].discount}</td>
                    <td>${DATA[i].category}</td>
                    <td>${DATA[i].total}</td>
                    <td><button id="update" onclick="Update(${i})">update</button></td>
                    <td><button onclick= "DeleteSpacificRow(${i})" id="delete">delete</button></td>
                </tr>
        `
            }
        }
    }
    document.getElementById("tbody").innerHTML = table;
}

let darkModeBtn = document.getElementById("darkModeBtn");

darkModeBtn.onclick = function () {
    document.body.classList.toggle("light");
    if (document.body.classList.contains("light")) {
        localStorage.setItem("mode", "light");
    } else {
        localStorage.setItem("mode", "dark");
    }
}

// Apply saved mode on reload
if (localStorage.getItem("mode") === "light") {
    document.body.classList.add("light");
}
