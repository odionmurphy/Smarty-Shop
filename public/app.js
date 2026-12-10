const productCards = [...document.querySelectorAll(".product-card")];
const categoryControls = [...document.querySelectorAll("[data-category]")];
const searchInput = document.getElementById("shop-search");
const sortSelect = document.getElementById("sort-products");
const productGrid = document.getElementById("product-grid");
const resultCount = document.getElementById("result-count");
const noResults = document.getElementById("no-results");
const favoriteButtons = [...document.querySelectorAll("[data-favorite-toggle]")];
const cartDrawer = document.getElementById("cart-drawer");
const cartOverlay = document.getElementById("cart-overlay");
const cartItemsEl = document.getElementById("cart-items");
const cartSummary = document.getElementById("cart-summary");
const cartCountEl = document.getElementById("cart-count");
const drawerCountEl = document.getElementById("drawer-count");
const cartSubtotalEl = document.getElementById("cart-subtotal");
const cartStorageKey = "minishop-cart";
const favoriteStorageKey = "minishop-favorites";
const productDialog = document.getElementById("product-dialog");
const productDialogImage = document.getElementById("product-dialog-image");
const productDialogCategory = document.getElementById("product-dialog-category");
const productDialogTitle = document.getElementById("product-dialog-title");
const productDialogPrice = document.getElementById("product-dialog-price");
const productDialogColor = document.getElementById("product-dialog-color");
const productDialogDesign = document.getElementById("product-dialog-design");
const productDialogAdd = productDialog.querySelector("[data-add]");
const productDialogSizes = productDialog.querySelector("[data-dialog-sizes]");
const productDialogSizeStatus = productDialog.querySelector(
  "[data-dialog-size-status]",
);
const hotPickFrame = document.querySelector(".hero-art[data-hot-picks]");
const hotPickImage = hotPickFrame?.querySelector("[data-hot-pick-image]");
const hotPickToggle = document.querySelector("[data-hot-pick-toggle]");
const hotPickImages = hotPickFrame
  ? JSON.parse(hotPickFrame.dataset.hotPicks)
  : [];
const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
let lastCartTrigger = null;
let activeDialogProduct = null;
let hotPickIndex = 0;
let hotPickRotationEnabled = hotPickImages.length > 1 && !reducedMotion.matches;
let hotPickRotationTimer;

const products = productCards.map((card) => ({
  id: Number(card.dataset.productId),
  name: card.dataset.name,
  category: card.dataset.category,
  audiences: JSON.parse(card.dataset.audiences),
  categoryLabel: card.dataset.categoryLabel,
  price: Number(card.dataset.price),
  image: card.dataset.image,
  alt: card.dataset.alt,
  color: card.dataset.color,
  design: card.dataset.design,
  variants: JSON.parse(card.dataset.variants),
  sizes: JSON.parse(card.dataset.sizeOptions),
  selectedVariant: 0,
  selectedSize: "",
  element: card,
}));
let favoriteProductIds = new Set();
try {
  const savedFavorites = localStorage.getItem(favoriteStorageKey);
  if (savedFavorites !== null) {
    const parsedFavorites = JSON.parse(savedFavorites);
    if (!Array.isArray(parsedFavorites)) {
      throw new TypeError("Saved favorites must be an array.");
    }
    const productIds = new Set(products.map((product) => product.id));
    favoriteProductIds = new Set(
      parsedFavorites.filter(
        (id) => Number.isSafeInteger(id) && productIds.has(id),
      ),
    );
  }
} catch (error) {
  console.error("Unable to load saved favorites.", error);
}
const searchAliases = {
  bag: ["handtasche", "umhangetasche", "rucksack"],
  bags: ["handtasche", "umhangetasche", "rucksack"],
  handbag: ["handtasche", "umhangetasche"],
  handbags: ["handtasche", "umhangetasche"],
  purse: ["handtasche", "umhangetasche"],
  purses: ["handtasche", "umhangetasche"],
  backpack: ["rucksack"],
  backpacks: ["rucksack"],
  shoe: ["schuhe"],
  shoes: ["schuhe"],
  sneaker: ["sneaker"],
  sneakers: ["sneaker"],
  clothes: ["bekleidung", "mode"],
  clothing: ["bekleidung", "mode"],
  accessory: ["accessoire"],
  accessories: ["accessoire"],
};

function normalizeSearchText(value) {
  return value
    .toLocaleLowerCase("de")
    .normalize("NFD")
    .replace(/\p{Diacritic}/gu, "")
    .replace(/ß/g, "ss");
}

products.forEach((product) => {
  product.searchWords = normalizeSearchText(
    [
      product.name,
      product.category,
      product.categoryLabel,
      product.alt,
      product.color,
      product.design,
      ...product.variants.flatMap((variant) => [
        variant.name,
        variant.subtitle,
        variant.color,
        variant.design,
        variant.alt,
      ]),
    ].join(" "),
  )
    .split(/[^\p{Letter}\p{Number}]+/u)
    .filter(Boolean);
});

function matchesSearchTerm(product, term) {
  const alternatives = searchAliases[term] || [term];
  return alternatives.some((alternative) =>
    product.searchWords.some(
      (word) =>
        word === alternative ||
        (!searchAliases[term] && (word.startsWith(alternative) || word.endsWith(alternative))),
    ),
  );
}

let selectedCategory = "Alle Produkte";
let selectedAudience = "all";
let cart = {};

function updateFavoriteButton(button) {
  const product = products.find(
    (item) => item.element === button.closest(".product-card"),
  );
  if (!product) return;

  const isFavorite = favoriteProductIds.has(product.id);
  button.setAttribute("aria-pressed", String(isFavorite));
  button.setAttribute(
    "aria-label",
    `${isFavorite ? "Aus" : "Zur"} Merkliste ${
      isFavorite ? "entfernen" : "hinzufügen"
    }: ${product.name}`,
  );
  button.classList.toggle("is-favorite", isFavorite);
}

function saveFavoriteProducts() {
  try {
    localStorage.setItem(
      favoriteStorageKey,
      JSON.stringify([...favoriteProductIds]),
    );
  } catch (error) {
    console.error("Unable to save favorite products.", error);
  }
}

favoriteButtons.forEach(updateFavoriteButton);

function updateHotPickRotation() {
  window.clearInterval(hotPickRotationTimer);
  if (hotPickToggle) {
    hotPickToggle.setAttribute(
      "aria-label",
      hotPickRotationEnabled ? "Bildwechsel pausieren" : "Bildwechsel starten",
    );
    hotPickToggle.querySelector("[data-pause-icon]").hidden =
      !hotPickRotationEnabled;
    hotPickToggle.querySelector("[data-play-icon]").hidden =
      hotPickRotationEnabled;
  }
  if (
    hotPickRotationEnabled &&
    !document.hidden &&
    hotPickImages.length > 1
  ) {
    hotPickRotationTimer = window.setInterval(showNextHotPick, 5_000);
  }
}

function showNextHotPick() {
  const nextIndex = (hotPickIndex + 1) % hotPickImages.length;
  const nextPick = hotPickImages[nextIndex];
  const preload = new Image();

  preload.onload = () => {
    hotPickImage.classList.add("is-transitioning");
    window.setTimeout(() => {
      hotPickImage.src = preload.src;
      hotPickImage.alt = nextPick.alt;
      hotPickImage.classList.remove("is-transitioning");
      hotPickIndex = nextIndex;
    }, 140);
  };
  preload.onerror = () => {
    console.error(`Unable to load hot-pick image: ${nextPick.image}`);
  };
  preload.src = nextPick.image;
}

try {
  const savedCart = JSON.parse(localStorage.getItem(cartStorageKey) || "{}");
  cart = Object.fromEntries(
    Object.entries(savedCart)
      .filter(([, quantity]) => Number.isFinite(Number(quantity)) && Number(quantity) > 0)
      .map(([key, quantity]) => [
        /^\d+$/.test(key) ? `${key}::0::` : key,
        Number(quantity),
      ]),
  );
} catch {
  cart = {};
}

const formatPrice = (price) => `${price.toFixed(2).replace(".", ",")} €`;

function cartKey(product, variantIndex, size) {
  return `${product.id}::${variantIndex}::${encodeURIComponent(size)}`;
}

function getCartEntry(key) {
  const [idPart, variantPart, ...sizeParts] = key.split("::");
  const product = products.find((item) => item.id === Number(idPart));
  if (!product) return null;

  const variantIndex = Number(variantPart);
  const variant = product.variants[variantIndex];
  if (!variant) return null;
  let size = "";
  try {
    size = decodeURIComponent(sizeParts.join("::"));
  } catch {
    console.error(`Unable to decode cart size for product ${product.id}.`);
  }

  return { product, variant, variantIndex, size };
}

function renderSizeOptions(container, product, selectedSize, onSelect) {
  container.replaceChildren();
  product.sizes.forEach((size) => {
    const option = document.createElement("button");
    option.type = "button";
    option.className = "size-option";
    option.textContent = size;
    option.dataset.sizeOption = size;
    option.setAttribute("aria-pressed", String(size === selectedSize));
    if (size === selectedSize) option.classList.add("selected");
    option.addEventListener("click", () => onSelect(size));
    container.append(option);
  });
}

function setProductSize(product, size) {
  product.selectedSize = size;
  if (activeDialogProduct === product && productDialog.open) {
    updateDialogView(product);
  }
}

function initializeProductControls() {
  products.forEach((product) => {
    const card = product.element;
    const variantList = card.querySelector("[data-variant-list]");
    product.variants.forEach((variant, index) => {
      const option = document.createElement("button");
      option.type = "button";
      option.className = "variant-thumbnail";
      option.dataset.variantIndex = index;
      option.setAttribute(
        "aria-label",
        `Beispielansicht ${variant.color} auswählen`,
      );
      option.setAttribute("aria-pressed", String(index === product.selectedVariant));
      const image = document.createElement("img");
      image.src = variant.image;
      image.alt = "";
      image.loading = "lazy";
      option.append(image);
      variantList.append(option);
    });

    updateProductView(product, product.selectedVariant);
  });
}

function updateProductView(product, variantIndex, commit = false) {
  const variant = product.variants[variantIndex];
  if (!variant) return;
  if (commit) product.selectedVariant = variantIndex;

  const card = product.element;
  card.querySelector("[data-product-image]").src = variant.image;
  card.querySelector("[data-product-image]").alt = variant.alt;
  card.querySelector("[data-product-name]").textContent = variant.name;
  card.querySelector("[data-product-subtitle]").textContent = variant.subtitle;
  card.querySelector("[data-product-price]").textContent = formatPrice(
    variant.price,
  );

  card.querySelectorAll(".variant-thumbnail[data-variant-index]").forEach((button) => {
    const selected = Number(button.dataset.variantIndex) === product.selectedVariant;
    button.classList.toggle("selected", selected);
    button.setAttribute("aria-pressed", String(selected));
  });

  if (activeDialogProduct === product && productDialog.open) {
    updateDialogView(product, variantIndex);
  }
}

function updateDialogView(product, variantIndex = product.selectedVariant) {
  const variant = product.variants[variantIndex];
  if (!variant) return;

  productDialogImage.src = variant.image;
  productDialogImage.alt = variant.alt;
  productDialogCategory.textContent = product.categoryLabel;
  productDialogTitle.textContent = variant.name;
  productDialogPrice.textContent = formatPrice(variant.price);
  productDialogColor.textContent = variant.color;
  productDialogDesign.textContent = variant.design;
  productDialogAdd.dataset.add = product.id;
  productDialogAdd.dataset.variantIndex = variantIndex;
  productDialogAdd.dataset.size = product.selectedSize;
  productDialogAdd.disabled = !product.selectedSize;
  productDialogSizeStatus.textContent = product.selectedSize
    ? `Ausgewählt: ${product.selectedSize} (Beispiel)`
    : "Wähle eine Beispielgröße.";
  renderSizeOptions(productDialogSizes, product, product.selectedSize, (size) => {
    setProductSize(product, size);
  });
}

function openProductDetails(card) {
  const product = products.find(
    (item) => item.id === Number(card.dataset.productId),
  );
  if (!product) {
    console.error(`Unable to find product ${card.dataset.productId}.`);
    return;
  }

  activeDialogProduct = product;
  updateDialogView(product);
  productDialog.showModal();
  productDialog.querySelector("[data-close-product]").focus();
}

function updateProducts() {
  const queryTerms = normalizeSearchText(searchInput.value)
    .trim()
    .split(/\s+/)
    .filter(Boolean);
  const sortBy = sortSelect.value;
  const visibleProducts = products.filter((product) => {
    const matchesCategory =
      selectedCategory === "Alle Produkte" ||
      product.category === selectedCategory;
    const matchesAudience =
      selectedAudience === "all" ||
      product.audiences.includes(selectedAudience);
    const matchesSearch = queryTerms.every((term) =>
      matchesSearchTerm(product, term),
    );
    return matchesCategory && matchesAudience && matchesSearch;
  });

  visibleProducts.sort((a, b) => {
    if (sortBy === "price-asc") return a.price - b.price;
    if (sortBy === "price-desc") return b.price - a.price;
    if (sortBy === "name") return a.name.localeCompare(b.name, "de");
    return a.id - b.id;
  });

  visibleProducts.forEach((product) => productGrid.append(product.element));
  productCards.forEach((card) => {
    card.hidden = !visibleProducts.some((product) => product.element === card);
  });
  resultCount.innerHTML = `<strong>${visibleProducts.length}</strong> Artikel <span>·</span> Beispielpreise`;
  if (selectedAudience === "kids" && visibleProducts.length === 0 && !queryTerms.length) {
    noResults.textContent = "Noch keine Kinderprodukte verfügbar.";
  } else {
    noResults.textContent =
      "Kein Treffer. Suche nach Sneaker, Tasche oder einer Kategorie.";
  }
  noResults.hidden = visibleProducts.length !== 0;
}

function setCategory(category) {
  selectedCategory = category;
  selectedAudience = "all";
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
  document
    .querySelectorAll(".audience-tab")
    .forEach((button) =>
      button.classList.toggle("active", button.dataset.audience === "all"),
    );
  document
    .querySelectorAll(".nav-audience")
    .forEach((link) => link.classList.remove("active"));
  updateProducts();
}

function setAudience(audience) {
  selectedAudience = audience;
  selectedCategory = "Alle Produkte";
  document
    .querySelectorAll(".audience-tab")
    .forEach((button) =>
      button.classList.toggle("active", button.dataset.audience === audience),
    );
  document
    .querySelectorAll(".nav-audience")
    .forEach((link) =>
      link.classList.toggle("active", link.dataset.audience === audience),
    );
  document
    .querySelectorAll(".filter-tab:not(.audience-tab)")
    .forEach((button) =>
      button.classList.toggle("active", button.dataset.category === "Alle Produkte"),
    );
  document
    .querySelectorAll(".nav-category")
    .forEach((link) =>
      link.classList.toggle("active", link.dataset.category === "Alle Produkte"),
    );
  updateProducts();
}

function openCart() {
  lastCartTrigger = document.activeElement;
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
  if (lastCartTrigger && typeof lastCartTrigger.focus === "function") {
    lastCartTrigger.focus();
  }
}

function renderCart() {
  const entries = Object.entries(cart)
    .map(([key, quantity]) => ({ key, quantity, item: getCartEntry(key) }))
    .filter(({ quantity, item }) => quantity > 0 && item);
  const count = entries.reduce((sum, entry) => sum + entry.quantity, 0);
  const subtotal = entries.reduce((sum, { item, quantity }) => {
    return sum + item.variant.price * quantity;
  }, 0);

  cartCountEl.textContent = count;
  drawerCountEl.textContent = `(${count})`;
  cartSubtotalEl.textContent = formatPrice(subtotal);
  cartSummary.hidden = count === 0;
  cartItemsEl.innerHTML = "";

  if (!count) {
    cartItemsEl.innerHTML =
      '<div class="empty-cart"><span class="empty-cart-icon"><svg class="ui-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 8h12l1 12H5L6 8Z"></path><path d="M9 8a3 3 0 0 1 6 0"></path></svg></span><h3>Hier ist noch nichts drin.</h3><p>Stöbere durch die Auswahl und leg etwas in den Warenkorb.</p><button class="button button-dark" type="button" data-close-cart>Weiter stöbern</button></div>';
    return;
  }

  entries.forEach(({ key, quantity, item }) => {
    const { product, variant, size } = item;
    const line = document.createElement("article");
    line.className = "cart-line";
    const image = document.createElement("img");
    image.src = variant.image;
    image.alt = "";

    const details = document.createElement("div");
    const title = document.createElement("h3");
    title.textContent = variant.name;
    const category = document.createElement("span");
    category.className = "cart-category";
    category.textContent = product.categoryLabel;
    const variantDetail = document.createElement("span");
    variantDetail.className = "cart-variant-detail";
    variantDetail.textContent = size
      ? `${variant.color} · Größe ${size}`
      : `${variant.color} · Größe nicht gewählt`;
    const quantityControl = document.createElement("div");
    quantityControl.className = "quantity-control";

    const makeQuantityButton = (change) => {
      const button = document.createElement("button");
      button.type = "button";
      button.dataset.quantity = change;
      button.dataset.cartKey = key;
      button.setAttribute(
        "aria-label",
        change < 0 ? "Eine Einheit entfernen" : "Eine Einheit hinzufügen",
      );
      button.textContent = change < 0 ? "−" : "+";
      return button;
    };
    const quantityValue = document.createElement("span");
    quantityValue.textContent = quantity;
    quantityControl.append(
      makeQuantityButton(-1),
      quantityValue,
      makeQuantityButton(1),
    );
    details.append(title, category, variantDetail, quantityControl);

    const actions = document.createElement("div");
    const remove = document.createElement("button");
    remove.type = "button";
    remove.className = "remove-item";
    remove.dataset.remove = key;
    remove.setAttribute("aria-label", `${variant.name} entfernen`);
    remove.textContent = "×";
    const price = document.createElement("div");
    price.className = "cart-price";
    price.textContent = formatPrice(variant.price * quantity);
    actions.append(remove, price);
    line.append(image, details, actions);
    cartItemsEl.append(line);
  });
}

function saveCart() {
  localStorage.setItem(cartStorageKey, JSON.stringify(cart));
  renderCart();
}

function getFocusableDrawerElements() {
  return [...cartDrawer.querySelectorAll(
    'button:not([disabled]), a[href], input:not([disabled]), select:not([disabled]), [tabindex]:not([tabindex="-1"])'
  )].filter((element) => !element.hidden);
}

document.addEventListener("click", (event) => {
  const favoriteToggle = event.target.closest("[data-favorite-toggle]");
  if (favoriteToggle) {
    const product = products.find(
      (item) => item.element === favoriteToggle.closest(".product-card"),
    );
    if (product) {
      if (favoriteProductIds.has(product.id)) {
        favoriteProductIds.delete(product.id);
      } else {
        favoriteProductIds.add(product.id);
      }
      updateFavoriteButton(favoriteToggle);
      saveFavoriteProducts();
    }
  }

  const productDetailsTrigger = event.target.closest("[data-product-details]");
  if (productDetailsTrigger) {
    event.preventDefault();
    openProductDetails(productDetailsTrigger.closest(".product-card"));
  }

  const variantOption = event.target.closest(".variant-thumbnail");
  if (variantOption) {
    const product = products.find(
      (item) => item.element === variantOption.closest(".product-card"),
    );
    if (product) {
      updateProductView(product, Number(variantOption.dataset.variantIndex), true);
    }
  }

  const nextVariantButton = event.target.closest("[data-variant-next]");
  if (nextVariantButton) {
    const product = products.find(
      (item) => item.element === nextVariantButton.closest(".product-card"),
    );
    if (product) {
      const nextIndex = (product.selectedVariant + 1) % product.variants.length;
      updateProductView(product, nextIndex, true);
    }
  }

  if (
    event.target.closest("[data-close-product]") ||
    event.target === productDialog
  ) {
    productDialog.close();
  }

  const categoryControl = event.target.closest(
    ".filter-tab, .nav-category, .nav-audience, .deal-card-action, .footer-category-link",
  );
  if (categoryControl) {
    event.preventDefault();
    if (categoryControl.dataset.audience) {
      setAudience(categoryControl.dataset.audience);
    } else {
      setCategory(categoryControl.dataset.category);
    }
    if (
      categoryControl.classList.contains("nav-category") ||
      categoryControl.classList.contains("nav-audience") ||
      categoryControl.classList.contains("deal-card-action") ||
      categoryControl.classList.contains("footer-category-link")
    )
      document
        .getElementById("produkte")
        .scrollIntoView({ behavior: "smooth" });
  }

  const addButton = event.target.closest("[data-add]");
  if (addButton) {
    const product = products.find(
      (item) => item.id === Number(addButton.dataset.add),
    );
    const variantIndex = Number(addButton.dataset.variantIndex);
    const size = addButton.dataset.size || "";
    if (!product || !size || !product.variants[variantIndex]) return;

    const key = cartKey(product, variantIndex, size);
    if (addButton.closest("#product-dialog")) productDialog.close();
    cart[key] = (cart[key] || 0) + 1;
    saveCart();
    openCart();
  }

  const quantityButton = event.target.closest("[data-quantity]");
  if (quantityButton) {
    const key = quantityButton.dataset.cartKey;
    cart[key] = (cart[key] || 0) + Number(quantityButton.dataset.quantity);
    if (cart[key] <= 0) delete cart[key];
    saveCart();
  }

  const removeButton = event.target.closest("[data-remove]");
  if (removeButton) {
    delete cart[removeButton.dataset.remove];
    saveCart();
  }

  if (event.target.closest("[data-hot-pick-toggle]")) {
    hotPickRotationEnabled = !hotPickRotationEnabled;
    updateHotPickRotation();
  }
  if (event.target.closest("[data-open-cart]")) openCart();
  if (event.target.closest("[data-close-cart]") || event.target === cartOverlay)
    closeCart();
});

productDialog.addEventListener("close", () => {
  activeDialogProduct = null;
});

searchInput.addEventListener("input", updateProducts);
document.getElementById("search-form").addEventListener("submit", (event) => {
  event.preventDefault();
  document.getElementById("produkte").scrollIntoView({ behavior: "smooth" });
});
sortSelect.addEventListener("change", updateProducts);
document.addEventListener("keydown", (event) => {
  if (event.key === "Escape" && cartDrawer.classList.contains("open"))
    closeCart();
  if (event.key === "Tab" && cartDrawer.classList.contains("open")) {
    const focusableElements = getFocusableDrawerElements();
    if (!focusableElements.length) return;
    const firstElement = focusableElements[0];
    const lastElement = focusableElements[focusableElements.length - 1];
    if (event.shiftKey && document.activeElement === firstElement) {
      event.preventDefault();
      lastElement.focus();
    } else if (!event.shiftKey && document.activeElement === lastElement) {
      event.preventDefault();
      firstElement.focus();
    }
  }
});
document
  .getElementById("newsletter-form")
  .addEventListener("submit", (event) => {
    event.preventDefault();
    const button = event.currentTarget.querySelector("button");
    const status = event.currentTarget.querySelector("small");
    button.textContent = "Eingabe geprüft";
    button.disabled = true;
    status.textContent =
      "Die Adresse wurde nicht gespeichert oder versendet.";
  });

document.addEventListener("visibilitychange", updateHotPickRotation);
reducedMotion.addEventListener("change", (event) => {
  if (event.matches) hotPickRotationEnabled = false;
  updateHotPickRotation();
});

initializeProductControls();
renderCart();
updateProducts();
updateHotPickRotation();
