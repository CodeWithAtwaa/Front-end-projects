
let input = document.querySelector(".task");
let submit = document.querySelector(".submit");
let tasksContainer = document.querySelector(".tasks");


let tasks = [];


window.onload = function () {
  if (localStorage.getItem("tasks")) {
    tasks = JSON.parse(localStorage.getItem("tasks"));
    tasks.forEach((task) => {
      addTaskToPage(task);
    });
  }
};


submit.onclick = function (e) {
  e.preventDefault();

  let taskValue = input.value.trim();

  if (taskValue !== "") {
    const task = {
      id: Date.now(), // uniqe id 
      text: taskValue,
    };

    tasks.push(task);
    addTaskToPage(task);
    saveTasksToLocalStorage(tasks);

    input.value = "";
  }
};


function addTaskToPage(task) {
  let taskDiv = document.createElement("div");
  taskDiv.className = "text";
  taskDiv.setAttribute("data-id", task.id);

  let taskText = document.createElement("p");
  taskText.textContent = task.text;

  let deleteBtn = document.createElement("button");
  deleteBtn.textContent = "delete";
  deleteBtn.className = "btn btn-check";

  deleteBtn.onclick = function () {
    taskDiv.remove();
    deleteTaskFromLocalStorage(task.id);
  };

  taskDiv.appendChild(taskText);
  taskDiv.appendChild(deleteBtn);
  tasksContainer.appendChild(taskDiv);
}


function saveTasksToLocalStorage(tasks) {
  localStorage.setItem("tasks", JSON.stringify(tasks));
}


function deleteTaskFromLocalStorage(taskId) {
  tasks = tasks.filter((task) => task.id !== taskId);
  saveTasksToLocalStorage(tasks);
}

