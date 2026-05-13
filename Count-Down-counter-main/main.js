function startCount() {
  let inputValue = document.querySelector(".input").value;
  let countDown = new Date(inputValue).getTime();

  if (isNaN(countDown)) {
    alert("Please enter a valid date/time");
    return;
  }

  if (window.currentInterval) {
    clearInterval(window.currentInterval);
  }

  window.currentInterval = setInterval(() => {
    let dateNow = new Date().getTime();
    let dateDiff = countDown - dateNow;

    let days = Math.floor(dateDiff / (1000 * 60 * 60 * 24));
    let hours = Math.floor((dateDiff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    let mints = Math.floor((dateDiff % (1000 * 60 * 60)) / (1000 * 60));
    let seconds = Math.floor((dateDiff % (1000 * 60)) / 1000);

    document.querySelector(".day").innerHTML = days;
    document.querySelector(".hours").innerHTML = hours;
    document.querySelector(".mints").innerHTML = mints;
    document.querySelector(".second").innerHTML = seconds;
    
    if (dateDiff < 0) {
      clearInterval(window.currentInterval);
      document.querySelector(".day").innerHTML = "0";
      document.querySelector(".hours").innerHTML = "0";
      document.querySelector(".mints").innerHTML = "0";
      document.querySelector(".second").innerHTML = "0";
    }
  }, 1000);
}
document.getElementById("countdownForm").addEventListener("submit", function (e) {
  e.preventDefault();
  startCount();
});