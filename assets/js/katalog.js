const searchInput = document.getElementById("searchInput");
const searchButton = document.getElementById("searchButton");

const categoryButtons = document.querySelectorAll(".category-btn");
const productCards = document.querySelectorAll(".product-card");

const productCount = document.getElementById("productCount");
const emptyMessage = document.getElementById("emptyMessage");

let activeCategory = "all";

function filterProducts() {
  const keyword = searchInput.value.toLowerCase().trim();

  let visibleCount = 0;

  productCards.forEach((card) => {
    const productName = card.dataset.name;
    const productCategory = card.dataset.category;

    const matchName = productName.includes(keyword);

    const matchCategory =
      activeCategory === "all" || productCategory === activeCategory;

    if (matchName && matchCategory) {
      card.style.display = "block";
      visibleCount++;
    } else {
      card.style.display = "none";
    }
  });

  productCount.textContent = visibleCount + " Produk ditemukan";

  emptyMessage.style.display = visibleCount === 0 ? "block" : "none";
}

// PENCARIAN
searchButton.addEventListener("click", filterProducts);

searchInput.addEventListener("input", filterProducts);

// FILTER KATEGORI
categoryButtons.forEach((button) => {
  button.addEventListener("click", function () {
    categoryButtons.forEach((btn) => {
      btn.classList.remove("active");
    });

    this.classList.add("active");

    activeCategory = this.dataset.category;

    filterProducts();
  });
});
