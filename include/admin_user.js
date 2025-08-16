const searchBar = document.querySelector(".searchInput");
const searchBtn = document.querySelector(".searchButton");
const usersList = document.querySelector(".content-messages-list");

searchBtn.onclick = () => {
  searchBar.classList.toggle("show");
  searchBar.focus();
  searchBtn.classList.toggle("hide");
  searchBar.value = "";
};

searchBar.onkeyup = () => {
  let searchTerm = searchBar.value;
  if (searchTerm != "") {
    searchBar.classList.add("show");
  } else {
    searchBar.classList.remove("show");
  }

  let xhr = new XMLHttpRequest();
  xhr.open("POST", "include/admin_search.php", true);
  xhr.onload = () => {
    if (xhr.readyState === XMLHttpRequest.DONE) {
      if (xhr.status === 200) {
        let data = xhr.response;
        usersList.innerHTML = data;
      }
    }
  };
  xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
  xhr.send("searchTerm=" + searchTerm);
};

setInterval(() => {
  let xhr = new XMLHttpRequest();
  xhr.open("GET", "include/admin_user.php", true);
  xhr.onload = () => {
    if (xhr.readyState === XMLHttpRequest.DONE) {
      if (xhr.status === 200) {
        let data = xhr.response;
        if (!searchBar.classList.contains("show")) {
          usersList.innerHTML = data;
        }
      }
    }
  };
  xhr.send();
}, 500);
