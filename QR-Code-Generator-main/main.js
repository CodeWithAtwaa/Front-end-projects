let qr;
function generateQR() {
    let text = document.getElementById("text").value;
    let qrContainer = document.getElementById("qrcode");
    qrContainer.innerHTML = "";
    if (text.trim() === "") {
        alert("Please enter your text or URL")
        return;
    }
    qr = new QRCode(qrContainer, {
        text: text,
        width: 200,
        height: 200,
        colorDark: "#000000",
        colorLight: "#ffffff",
    });
}

function Download() {
    let qrCanvas = document.querySelector("#qrcode canvas");
    if (!qrCanvas) {
        alert("Generate a QR code first!");
        return;
    }
    let link = document.createElement("a");
    link.href = qrCanvas.toDataURL("image/png");
    link.download = "qrcode.png";
    link.click();
}

document.getElementById("text").addEventListener("keypress", function (e) {
    if (e.key == "Enter") {
        generateQR();
    }
})

document.getElementById("text").addEventListener("input", function () {
    if (this.value.trim() === "") {
        document.getElementById("qrcode").innerHTML = "";
    }
})

function mood() {
    document.querySelector(".container").classList.toggle("dark-mode");
    let icon = document.querySelector("i");
    if (icon.classList.contains("fa-moon")) {
        icon.classList.remove("fa-moon");
        icon.classList.add("fa-sun");
    } else {
        icon.classList.remove("fa-sun");
        icon.classList.add("fa-moon");
    }
}
