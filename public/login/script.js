import { apiFetch } from "../app.js";

const loginForm = document.getElementById("login");

const params = new URLSearchParams(window.location.search);
if (params.get("logout") === "1") {
  apiFetch("/api/auth/logout", { method: "POST" }).then(_r => {
    window.history.replaceState(null, '', window.location.pathname);
    window.location.reload();
  });
}

loginForm.addEventListener("submit", async e => {
  e.preventDefault();

  const data = new FormData(loginForm);
  apiFetch(
    "/api/auth/login",
    { method: "POST", body: JSON.stringify(Object.fromEntries(data)) }
  ).then(async response => {
    switch (response.status) {
      case 200:
        window.location.assign(new URL('../catalog', window.location.href).href);
        break;
      case 401:
        const errorElem = document.getElementById("error-msg");
        errorElem.textContent = "Invalid username or password";
        loginForm.reset();
        break;
    }
  });
});
