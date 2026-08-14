const accordion = document.querySelector(".accordion");
const panel = document.querySelector(".panel");

document.addEventListener("click", (e) => {
    if (!e.target.classList.contains("accordion")) return;

    const panel = e.target
        .closest("div")
        .nextElementSibling;

    e.target.classList.toggle("fa-chevron-down");
    e.target.classList.toggle("fa-chevron-up");

    panel.style.display =
        e.target.classList.contains("fa-chevron-down")
            ? "flex"
            : "none";
});