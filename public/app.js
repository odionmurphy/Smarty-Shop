const productCards = [...document.querySelectorAll(".product-card")];
const categoryControls = [...document.querySelectorAll("[data-category]")];
const searchInput = document.getElementById("shop-search");
const sortSelect = document.getElementById("sort-products");
const productGrid = document.getElementById("product-grid");
const resultCount = document.getElementById("result-count");
const noResults = document.getElementById("no-results");
const cartDrawer = document.getElementById("cart-drawer");
const cartOverlay = document.getElementById("cart-overlay");
const cartItemsEl = document.getElementById("cart-items");
const cartSummary = document.getElementById("cart-summary");
const cartCountEl = document.getElementById("cart-count");
const drawerCountEl = document.getElementById("drawer-count");
const cartSubtotalEl = document.getElementById("cart-subtotal");

const products = productCards.map((card) => ({
  id: Number(card.dataset.productId),
  name: card.dataset.name,
  category: card.dataset.category,
  price: Number(card.dataset.price),
  rating: Number(card.dataset.rating),
  image: card.dataset.image,
  element: card,
}));

let selectedCategory = "Alle Produkte";
let cart = {};

try {
  cart = JSON.parse(localStorage.getItem("shoplaser-cart") || "{}");
} catch {
  cart = {};
}

const formatPrice = (price) => `${price.toFixed(2).replace(".", ",")} €`;

function updateProducts() {
  const query = searchInput.value.trim().toLocaleLowerCase("de");
  const sortBy = sortSelect.value;
  const visibleProducts = products.filter((product) => {
    const matchesCategory =
      selectedCategory === "Alle Produkte" ||
      product.category === selectedCategory;
    const matchesSearch = `${product.name} ${product.category}`
      .toLocaleLowerCase("de")
      .includes(query);
    return matchesCategory && matchesSearch;
  });

  visibleProducts.sort((a, b) => {
    if (sortBy === "price-asc") return a.price - b.price;
    if (sortBy === "price-desc") return b.price - a.price;
    if (sortBy === "rating") return b.rating - a.rating;
    return a.id - b.id;
  });

  visibleProducts.forEach((product) => productGrid.append(product.element));
  productCards.forEach((card) => {
    card.hidden = !visibleProducts.some((product) => product.element === card);
  });
  resultCount.innerHTML = `<strong>${visibleProducts.length}</strong> ${visibleProducts.length === 1 ? "Produkt" : "Produkte"} <span>·</span> liebevoll für dich ausgesucht`;
  noResults.hidden = visibleProducts.length !== 0;
}

function setCategory(category) {
  selectedCategory = category;
  document
    .querySelectorAll(".filter-tab")
    .forEach((button) =>
      button.classList.toggle("active", button.dataset.category === category),
    );
  document
    .querySelectorAll(".nav-category")
    .forEach((link) =>
      link.classList.toggle("active", link.dataset.category === category),
    );
  updateProducts();
}

function openCart() {
  cartDrawer.classList.add("open");
  cartOverlay.classList.add("open");
  cartDrawer.setAttribute("aria-hidden", "false");
  cartOverlay.setAttribute("aria-hidden", "false");
  document.body.classList.add("drawer-open");
  cartDrawer.querySelector("[data-close-cart]").focus();
}

function closeCart() {
  cartDrawer.classList.remove("open");
  cartOverlay.classList.remove("open");
  cartDrawer.setAttribute("aria-hidden", "true");
  cartOverlay.setAttribute("aria-hidden", "true");
  document.body.classList.remove("drawer-open");
}

function renderCart() {
  const entries = Object.entries(cart).filter(([, quantity]) => quantity > 0);
  const count = entries.reduce((sum, [, quantity]) => sum + quantity, 0);
  const subtotal = entries.reduce((sum, [id, quantity]) => {
    const product = products.find((item) => item.id === Number(id));
    return sum + (product ? product.price * quantity : 0);
  }, 0);

  cartCountEl.textContent = count;
  drawerCountEl.textContent = `(${count})`;
  cartSubtotalEl.textContent = formatPrice(subtotal);
  cartSummary.hidden = count === 0;
  cartItemsEl.innerHTML = "";

  if (!count) {
    cartItemsEl.innerHTML =
      '<div class="empty-cart"><span class="empty-cart-icon">♡</span><h3>Dein Warenkorb ist noch leer</h3><p>Finde ein neues Lieblingsstück und leg los.</p><button class="button button-dark" type="button" data-close-cart>Weiter stöbern</button></div>';
    return;
  }

  entries.forEach(([id, quantity]) => {
    const product = products.find((item) => item.id === Number(id));
    if (!product) return;
    const line = document.createElement("article");
    line.className = "cart-line";
    line.innerHTML = `<img src="${product.image}" alt=""><div><h3>${product.name}</h3><span class="cart-category">${product.category}</span><div class="quantity-control"><button type="button" data-quantity="-1" data-id="${product.id}" aria-label="Ein Stück entfernen">−</button><span>${quantity}</span><button type="button" data-quantity="1" data-id="${product.id}" aria-label="Ein Stück hinzufügen">+</button></div></div><div><button class="remove-item" type="button" data-remove="${product.id}" aria-label="${product.name} entfernen">×</button><div class="cart-price">${formatPrice(product.price * quantity)}</div></div>`;
    cartItemsEl.append(line);
  });
}

function saveCart() {
  localStorage.setItem("minishop-cart", JSON.stringify(cart));
  renderCart();
}

document.addEventListener("click", (event) => {
  const categoryControl = event.target.closest("[data-category]");
  if (categoryControl) {
    event.preventDefault();
    setCategory(categoryControl.dataset.category);
    if (categoryControl.classList.contains("nav-category"))
      document
        .getElementById("produkte")
        .scrollIntoView({ behavior: "smooth" });
  }

  const addButton = event.target.closest("[data-add]");
  if (addButton) {
    const id = addButton.dataset.add;
    cart[id] = (cart[id] || 0) + 1;
    saveCart();
    openCart();
  }

  const quantityButton = event.target.closest("[data-quantity]");
  if (quantityButton) {
    const id = quantityButton.dataset.id;
    cart[id] = (cart[id] || 0) + Number(quantityButton.dataset.quantity);
    if (cart[id] <= 0) delete cart[id];
    saveCart();
  }

  const removeButton = event.target.closest("[data-remove]");
  if (removeButton) {
    delete cart[removeButton.dataset.remove];
    saveCart();
  }

  if (event.target.closest("[data-open-cart]")) openCart();
  if (event.target.closest("[data-close-cart]") || event.target === cartOverlay)
    closeCart();
});

searchInput.addEventListener("input", updateProducts);
document.getElementById("search-form").addEventListener("submit", (event) => {
  event.preventDefault();
  document.getElementById("produkte").scrollIntoView({ behavior: "smooth" });
});
sortSelect.addEventListener("change", updateProducts);
document.addEventListener("keydown", (event) => {
  if (event.key === "Escape") closeCart();
});
document
  .getElementById("newsletter-form")
  .addEventListener("submit", (event) => {
    event.preventDefault();
    const button = event.currentTarget.querySelector("button");
    button.innerHTML = "Danke dir! <span>✓</span>";
    button.disabled = true;
  });

renderCart();
updateProducts();
