const bar = document.querySelector("#bar");
const list = document.querySelector("#list");

bar.addEventListener("click", () => {
    bar.classList.toggle("active");
    list.classList.toggle("active");
})




