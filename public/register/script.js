import { apiFetch } from "../app.js";

const registerForm = document.getElementById("register");

const inputs = {
  username: document.getElementById("username"),
  usernameMsg: document.getElementById("username-msg"),
  password: document.getElementById("password"),
  passwordMsg: document.getElementById("password-msg"),
};

registerForm.addEventListener("submit", async e => {
  e.preventDefault();

  const data = new FormData(registerForm);
  apiFetch(
    "/api/auth/register/",
    { method: "POST", body: JSON.stringify(Object.fromEntries(data)) }
  ).then(async response => {
    const body = await response.json();
    resetInputErrors();
    switch (response.status) {
      case 201:
        window.location.assign(new URL('../login', window.location.href).href);
        break;
      case 409:
        const usernameInput = document.getElementById("username");
        usernameInput.ariaInvalid = "true";
        break;
      case 422:
        for (const id in body.fields) {
          setInputError(id, "Required");
        }
        break;
    }
  });
});

function resetInputErrors() {
  inputs["username"].ariaInvalid = false;
  inputs["password"].ariaInvalid = false;
  inputs["usernameMsg"].textContent = "";
  inputs["passwordMsg"].textContent = "";
}

function setInputError(id, msg) {
  const inputElem = inputs[id];
  const msgElem = inputs[id + "Msg"];
  inputElem.ariaInvalid = true;
  msgElem.textContent = msg;
}
