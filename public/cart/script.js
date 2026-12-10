import { apiFetch, addToast, addLoginToast, cartItemsToTable } from "../app.js";

const productNames = new Map();

document.addEventListener('DOMContentLoaded', () => {
  const table = document.getElementById("cart-table");
  const tableDiv = document.getElementById("table-container");
  const alert = document.getElementById("alert");
  apiFetch('/api/cart')
    .then(async req => {
      const body = await req.json();
      let cartData = body.data;

      if (cartData.length === 0) {
        alert.hidden = false
        tableDiv.hidden = true;
        return;
      } else if (req.status === 401) {
        alert.classList.remove("alert-info");
        alert.classList.add("alert-error");
        alert.innerHTML = `Please <a href="../login">login</a> or <a href="../register">register</a> first.`;
        return;
      };
      alert.hidden = true;
      tableDiv.hidden = false;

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
