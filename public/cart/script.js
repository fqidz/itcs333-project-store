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
      switch (req.status) {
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
  table.addEventListener("click", e => {
    const target = e.target
    if (target.classList.contains("delete-btn")) {
      const button = target;
      const cartItemId = button.dataset.orderId;
      apiFetch(`/api/cart/${cartItemId}`, { method: "DELETE" }).then(async res => {
        const body = await res.json();
        switch (res.status) {
          case 200:
            window.location.reload();
            break;
          case 404:
            addToast("error", `Cart item id '${cartItemId}' not found`);
            break;
          default:
            addToast("error", body);
            break;
        }
      });
    } else if (target.classList.contains("update-btn")) {
      const button = target;
      const cartItemId = button.dataset.orderId;
      const qtyInput = table.querySelector(`input[data-cart-id="${cartItemId}"]`)
      const newQty = Number(qtyInput.value);

      apiFetch(`/api/cart/${cartItemId}`, { method: "PATCH", body: JSON.stringify({ "qty": newQty }) }).then(async res => {
        const body = await res.json();
        switch (res.status) {
          case 200:
            window.location.reload();
            break;
          case 404:
            addToast("error", `Cart item id '${cartItemId}' not found`);
            break;
          default:
            addToast("error", body);
            break;
        }
      });
    }
  });
});
