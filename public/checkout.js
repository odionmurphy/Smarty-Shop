const checkoutSection = document.querySelector(".checkout-page");
const checkoutForm = document.getElementById("checkout-form");
const checkoutLines = document.querySelector("[data-checkout-lines]");
const checkoutTotal = document.querySelector("[data-checkout-total]");
const checkoutStatus = document.querySelector("[data-checkout-status]");
const checkoutButton = checkoutForm.querySelector("button");
const catalog = JSON.parse(checkoutSection.dataset.catalog);
const catalogById = new Map(catalog.map((product) => [product.id, product]));
const cartStorageKey = "minishop-cart";
const formatPrice = (cents) => `${(cents / 100).toFixed(2).replace(".", ",")} €`;

function readCheckoutItems() {
  const saved = JSON.parse(localStorage.getItem(cartStorageKey) || "{}");
  return Object.entries(saved).map(([key, rawQuantity]) => {
    const quantity = Number(rawQuantity);
    const [rawId, rawVariantIndex, ...encodedSize] = key.split("::");
    const productId = Number(rawId);
    const product = catalogById.get(productId);
    const variantIndex = rawVariantIndex === undefined ? 0 : Number(rawVariantIndex);
    const size = encodedSize.length ? decodeURIComponent(encodedSize.join("::")) : "";

    if (
      !product ||
      !Number.isInteger(variantIndex) ||
      variantIndex < 0 ||
      variantIndex > 2 ||
      !Number.isInteger(quantity) ||
      quantity < 1 ||
      quantity > 10
    ) {
      throw new Error("Ein Warenkorbeintrag ist ungültig. Bitte stelle deine Auswahl neu zusammen.");
    }

    return {
      productId,
      variantIndex,
      size,
      quantity,
      product,
      unitAmount: Math.round(product.price * 100),
    };
  });
}

function renderCheckout() {
  checkoutLines.replaceChildren();
  checkoutStatus.textContent = "";
  let items;
  try {
    items = readCheckoutItems();
  } catch (error) {
    checkoutLines.textContent = error.message;
    checkoutStatus.textContent = error.message;
    checkoutTotal.textContent = formatPrice(0);
    checkoutButton.disabled = true;
    return;
  }

  if (!items.length) {
    const message = document.createElement("p");
    message.textContent = "Dein Warenkorb ist noch leer.";
    checkoutLines.append(message);
    checkoutStatus.textContent = "Lege zuerst Artikel ins Sortiment.";
    checkoutTotal.textContent = formatPrice(0);
    checkoutButton.disabled = true;
    return;
  }

  let total = 0;
  let sizeMissing = false;
  items.forEach((item) => {
    const row = document.createElement("article");
    row.className = "checkout-line";
    const details = document.createElement("div");
    const name = document.createElement("h2");
    name.textContent = item.product.name;
    const options = document.createElement("p");
    const isSizeValid = item.product.sizes.includes(item.size);
    if (!isSizeValid) sizeMissing = true;
    options.textContent = `Beispielansicht ${item.variantIndex + 1} · ${
      isSizeValid ? `Größe ${item.size}` : "Größe fehlt"
    } · Menge ${item.quantity}`;
    const unitPrice = document.createElement("p");
    unitPrice.textContent = `${formatPrice(item.unitAmount)} je Artikel`;
    details.append(name, options, unitPrice);
    const lineTotal = document.createElement("strong");
    lineTotal.textContent = formatPrice(item.unitAmount * item.quantity);
    row.append(details, lineTotal);
    checkoutLines.append(row);
    total += item.unitAmount * item.quantity;
  });

  checkoutTotal.textContent = formatPrice(total);
  checkoutButton.disabled = sizeMissing;
  if (sizeMissing) {
    checkoutStatus.textContent =
      "Wähle für jeden Artikel zuerst eine Beispielgröße auf der Produktseite.";
  }
}

checkoutForm.addEventListener("submit", async (event) => {
  event.preventDefault();
  checkoutButton.disabled = true;
  checkoutButton.textContent = "Weiterleitung wird vorbereitet …";
  checkoutStatus.textContent = "";

  try {
    const items = readCheckoutItems();
    if (!items.length || items.some((item) => !item.product.sizes.includes(item.size))) {
      throw new Error("Bitte prüfe Artikel und Größen im Warenkorb.");
    }
    const response = await fetch(checkoutForm.dataset.checkoutUrl, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "X-CSRF-Token": checkoutForm.elements.csrf_token.value,
      },
      body: JSON.stringify({
        items: items.map(({ productId, variantIndex, size, quantity }) => ({
          productId,
          variantIndex,
          size,
          quantity,
        })),
      }),
    });
    const result = await response.json();
    if (response.status === 401) {
      window.location.assign("/account.php?mode=login&next=checkout.php");
      return;
    }
    if (!response.ok || typeof result.url !== "string") {
      throw new Error(result.error || "Checkout konnte nicht gestartet werden.");
    }
    window.location.assign(result.url);
  } catch (error) {
    checkoutStatus.textContent = error.message;
    checkoutButton.disabled = false;
    checkoutButton.innerHTML = 'Weiter zu Stripe <span aria-hidden="true">→</span>';
  }
});

renderCheckout();
