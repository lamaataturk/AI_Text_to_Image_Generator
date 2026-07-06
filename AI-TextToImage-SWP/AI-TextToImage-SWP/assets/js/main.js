const menuToggle = document.getElementById("menuToggle");
const mainNav = document.getElementById("mainNav");

if (menuToggle && mainNav) {
    menuToggle.addEventListener("click", () => {
        mainNav.classList.toggle("show");
    });
}

const searchInput = document.getElementById("gallerySearch");
const styleFilter = document.getElementById("styleFilter");
const galleryCards = document.querySelectorAll(".image-card");

function filterGallery() {
    const search = searchInput ? searchInput.value.toLowerCase() : "";
    const style = styleFilter ? styleFilter.value : "all";

    galleryCards.forEach(card => {
        const matchesSearch = (card.dataset.title || "").includes(search);
        const matchesStyle = style === "all" || (card.dataset.style || "") === style;
        card.style.display = matchesSearch && matchesStyle ? "block" : "none";
    });
}

if (searchInput) searchInput.addEventListener("input", filterGallery);
if (styleFilter) styleFilter.addEventListener("change", filterGallery);
