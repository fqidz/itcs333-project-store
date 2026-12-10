import { apiFetch, addToast, addLoginToast, cartItemsToTable } from "../app.js";

const productNames = new Map();

document.addEventListener('DOMContentLoaded', () => {
  const table = document.getElementById("cart-table");
  apiFetch('/api/cart')
    .then(async req => {
      const body = await req.json();
      let cartData = body.data;
      console.log(cartData);
      await cartItemsToTable(table, cartData, productNames);
      const totalElem = document.getElementById("total-value");
      totalElem.textContent = "$" + String(body.total.toFixed(2));
    });

  const orderBtn = document.getElementById("order-btn");
  orderBtn.addEventListener("click", _e => {
    apiFetch('/api/orders', { method: "POST" }).then(req => {
      switch(req.status) {
        case 201:
          window.location.assign(new URL('../orders', window.location.href).href);
          break;
        case 400:
          addToast("error", "Cart is empty.");
          break;
        case 401:
          addLoginToast();
          break;
        case 409:
          addToast("error", "Insufficient stock.");
          break;
      }
    });
  });
});
