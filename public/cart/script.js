import { apiFetch, addToast, addLoginToast } from "../app.js";

document.addEventListener('DOMContentLoaded', () => {
  const table = document.getElementById("cart-table");
  let productNames = new Map();
  apiFetch('/api/cart')
    .then(async req => {
      const body = await req.json();
      let cartData = body.data;
      const rowsData = await Promise.all(cartData.map(async o => {
        const productName = await productNames.getOrInsertComputed(String(o.product_id), async product_id => {
          const req = await apiFetch(`/api/catalog/products/${product_id}`);
          const json = await req.json();
          return json.name;
        })

        const data = [
          o.id,
          productName,
          o.qty,
          "$" + String(o.unit_price.toFixed(2)),
          "$" + String(o.subtotal.toFixed(2))
        ];
        return data;
      }));

      const tbody = table.querySelector("tbody");
      for (const row of rowsData) {
        const tr = tbody.insertRow()
        for (const c of row) {
          const cell = tr.insertCell();
          cell.textContent = String(c);
        }
      }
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
