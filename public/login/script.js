import { apiFetch } from "../app.js";

const loginForm = document.getElementById("login");

loginForm.addEventListener("submit", async e => {
  e.preventDefault();

  const data = new FormData(loginForm);
  console.log(await apiFetch("/api/auth/", Object.fromEntries(data)));
});
