import { apiFetch } from "../app.js";

const loginForm = document.getElementById("login");

loginForm.addEventListener("submit", async e => {
  e.preventDefault();

  const data = new FormData(loginForm);
  apiFetch(
    "/api/auth/login/",
    { method: "POST", body: JSON.stringify(Object.fromEntries(data)) }
  ).then(async response => {
    const body = await response.json();
    switch (response.status) {
      case 201:
        window.location.assign(new URL('../login', window.location.href).href);
        break;
      case 401:
        const errorElem = document.getElementById("error-msg");
        errorElem.textContent = "Invalid username or password";
        loginForm.reset();
        break;
    }
  });
});
