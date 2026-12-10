const accountForm = document.querySelector(".account-form");

document.querySelectorAll("[data-toggle-password]").forEach((toggle) => {
  const input = document.getElementById(toggle.getAttribute("aria-controls"));
  if (!input) return;

  toggle.addEventListener("click", () => {
    const showPassword = input.type === "password";
    input.type = showPassword ? "text" : "password";
    toggle.textContent = showPassword ? "Verbergen" : "Anzeigen";
    toggle.setAttribute("aria-pressed", String(showPassword));
  });
});

accountForm?.addEventListener("submit", (event) => {
  const password = accountForm.querySelector("[data-uppercase-password]");
  if (!password) return;

  password.setCustomValidity(
    /\p{Lu}/u.test(password.value)
      ? ""
      : "Das Passwort muss mindestens einen Großbuchstaben enthalten.",
  );
  if (!password.checkValidity()) {
    event.preventDefault();
    password.reportValidity();
  }
});

accountForm?.querySelector("[data-uppercase-password]")?.addEventListener("input", (event) => {
  event.currentTarget.setCustomValidity("");
});
