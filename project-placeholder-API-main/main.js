function readPost(userID) {
    let req = new XMLHttpRequest();
    req.open("GET", "https://jsonplaceholder.typicode.com/posts?userId=" + userID, true);
    req.send();
    req.responseType = "json";
    req.onload = function () {
        if (this.status >= 200) {
            let posts = req.response;
            document.querySelector(".posts-posts").innerHTML = "";
            for (post of posts) {
                let content = `
                <div class="posts-post">
                    <h3> ${post.title}</h3>
                    <hr>
                    <p>${post.body}</p>
                </div>
                `
                document.querySelector(".posts-posts").innerHTML += content;
            }
        } else {
            alert(Error("error ya man"))
        }
    }
}


function getUsers() {
    let req = new XMLHttpRequest();
    req.open("GET", "https://jsonplaceholder.typicode.com/users/", true);
    req.send();
    req.responseType = "json";
    req.onload = function () {
        if (this.status >= 200) {
            let users = req.response;
            document.querySelector(".posts-users").innerHTML = "";
            for (user of users) {
                let content = `
                <div class="posts-user" onclick="userClicked(${user.id} , this)" >
                    <h3> ${user.name}</h3>
                    <p>${user.email}</p>
                </div>
                `
                document.querySelector(".posts-users").innerHTML += content;
            }
        } else {
            alert(Error("error ya man"))
        }
    }
}


function userClicked(id, el) {
    readPost(id);
    let selected = document.getElementsByClassName("selected");
    for (element of selected) {
        element.classList.remove("selected");

    }
    el.classList.add("selected");
}

getUsers();
readPost(1);