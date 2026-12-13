let clearBtn = document.getElementById("clearBtn");
let previewBtn = document.querySelector(".btn--preview");
let form = document.getElementById("entryForm");
let titleInput = document.getElementById("title");
let contentInput = document.getElementById("content");

clearBtn.addEventListener("click", clearBlog);
previewBtn.addEventListener("click", previewBlog);

function clearBlog(e) {
  e.preventDefault();
  let confirmed = confirm(
    "Are you sure you want to clear all fields? Click OK to clear, or Cancel to keep your content.",
  );
  if (confirmed) {
    titleInput.value = "";
    contentInput.value = "";
  }
}

function previewBlog(e) {
  let valid = true;

  titleInput.classList.remove("input-error");
  contentInput.classList.remove("input-error");

  if (titleInput.value.trim() === "") {
    titleInput.classList.add("input-error");
    valid = false;
  }

  if (contentInput.value.trim() === "") {
    contentInput.classList.add("input-error");
    valid = false;
  }

  if (!valid) {
    e.preventDefault();
  }
}

form.addEventListener("submit", submitBlog);

function submitBlog(e) {
  let valid = true;

  titleInput.classList.remove("input-error");
  contentInput.classList.remove("input-error");

  if (titleInput.value.trim() === "") {
    titleInput.classList.add("input-error");
    valid = false;
  }

  if (contentInput.value.trim() === "") {
    contentInput.classList.add("input-error");
    valid = false;
  }

  if (!valid) {
    e.preventDefault();
  }
}
