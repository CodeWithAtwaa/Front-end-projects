// fetch("https://jsonplaceholder.typicode.com/posts")
//     .then(respo => respo.json())
//     .then(data => {
//         console.log(data);
//         data.forEach(element => {
//             console.log(`${element.id} ${element.title}`)
//         })
//     })

// function getPost() {
//     let req = new XMLHttpRequest();
//     req.onreadystatechange = function () {
//         if (this.readyState === 4 && this.status === 200) {
//             let respons = JSON.parse(this.responseText);
//             respons.forEach(element => {
//                 console.log(`${element.id} ${element.title}`)
//             })
//         }
//     }
//     req.open("GET", "https://jsonplaceholder.typicode.com/posts", true);
//     req.send();
// }

// function createNewPost() {
//     let req = new XMLHttpRequest();
//     req.open("POST", "https://jsonplaceholder.typicode.com/posts", true);
//     req.responseType = "json";
//     req.setRequestHeader("Accept", "application/json");
//     req.setRequestHeader("Content-Type", "application/json");
//     let body = `{
//         "title": "mohamed",
//         "body": "asdsad",
//         "userId": 102,
//         "id": 101
//     }`
//     req.send(body);
//     req.onload = function () {
//         if (this.readyState == 4 && this.status >= 200) {
//             let res = req.response;
//             console.log(this.response);
//         }
//     }
// }

// function updatePost() {
//     let req = new XMLHttpRequest();
//     req.open("PUT", "https://jsonplaceholder.typicode.com/posts/1", true);
//     req.responseType = "json";
//     req.setRequestHeader("Accept", "application/json");
//     req.setRequestHeader("Content-Type", "application/json");
//     let body = `{
//         "title": "ahmed Ali",
//         "body": "asdsasdsaad",
//         "userId": 1
//     }`
//     req.send(body);
//     req.onload = function () {
//         if (this.readyState == 4 && this.status >= 200) {
//             let res = req.response;
//             console.log(this.response);
//         }
//     }
// }

// function deletePost() {
//     let req = new XMLHttpRequest();
//     req.open("DELETE", "https://jsonplaceholder.typicode.com/posts/1", true);
//     req.responseType = "json";
//     req.setRequestHeader("Accept", "application/json");
//     req.setRequestHeader("Content-Type", "application/json");
//     req.send();
//     req.onload = function () {
//         if (this.readyState == 4 && this.status >= 200) {
//             console.log(`deleted successfulley`);
//         }
//     }
// }

// getPost();
// createNewPost();
// updatePost();
// deletePost();