// main var 

let input = document.querySelector(".get-repos input");
let getBtn = document.querySelector(".get-btn");
let reposData = document.querySelector(".show-data");


getBtn.onclick = function () {
    getRepos()
}

// get repos function
async function getRepos() {
    if (input.value === "") {
        reposData.innerHTML = "<span>Please Write Github Username.</span>"
    } else {

        let response = await fetch(`https://api.github.com/users/${input.value}/repos`)
        let json = await response.json();
        let count = 0;
        // console.log(json);
        reposData.innerHTML = "";

        for (data of json) {
            count += 1;
            let myDiv = document.createElement("div");
            let repoName = document.createTextNode(`${count} - ${data.name}`);


            // create repos url
            let url = document.createElement("a");
            let urlText = document.createTextNode("Visit");

            // append url 
            url.appendChild(urlText);
            url.href = data.html_url;
            url.target = "_blank"; // Open in new tab

            // create stars count 
            let starts = document.createElement("span");
            let startContent = document.createTextNode(`stars ${data.stargazers_count}`);
            starts.appendChild(startContent);

            // append to main div
            myDiv.appendChild(repoName);
            myDiv.appendChild(url);
            myDiv.appendChild(starts);

            myDiv.className = "repo-box";
            // append to container
            reposData.appendChild(myDiv);
        }
    }
}
