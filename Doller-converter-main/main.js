

fetch("https://api.currencyfreaks.com/v2.0/rates/latest?apikey=cd8cd083e49746ceb0766a004f9a036d")
    .then((result) => {
        // console.log(result);
        let myData = result.json();
        // console.log(result);
        return myData;
    }).then((curr) => {
        let amount = document.querySelector(".amount");
        let egp = document.querySelector(".egy span");
        let sar = document.querySelector(".sar span");

        egp.innerHTML = ` => ${Math.round(amount.innerHTML * curr.rates["EGP"])}`;
        sar.innerHTML = ` => ${Math.round(amount.innerHTML * curr.rates["SAR"])}`;
        // console.log(curr.rates["EGP"]);
        // console.log(curr.rates["SAR"]);
    })

