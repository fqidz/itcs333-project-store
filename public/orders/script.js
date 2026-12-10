import { apiFetch, addToast, addLoginToast, cartItemsToTable } from "../app.js";

document.addEventListener('DOMContentLoaded', () => {
  const table = document.getElementById("orders-table");
  const alert = document.getElementById("alert");
  // let productNames = new Map();
  apiFetch('/api/orders')
    .then(async req => {

      const body = await req.json();
      let ordersData = body.data;

      if (ordersData.length === 0) {
        alert.hidden = false;
        return;
      } else if (req.status === 401) {
        alert.classList.remove("alert-info");
        alert.classList.add("alert-error");
        alert.innerHTML = `Please <a href="../login">login</a> or <a href="../register">register</a> first.`;
        return;
      };
      alert.hidden = true;
      table.hidden = false;

      const rowsData = await Promise.all(ordersData.map(async o => {
        const data = [
          o.id,
          "$" + o.total.toFixed(2),
          new Date(o.created_at).toLocaleString(),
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
        const cell2 = tr.insertCell();
        const button = document.createElement("button");
        button.classList.add("btn-success");
        button.classList.add("btn-outline");
        button.classList.add("btn-sm");
        button.dataset.orderId = row[0];
        button.innerText = "View";
        cell2.appendChild(button);
      }
    });

  const productNames = new Map();
  const orderViewTable = document.getElementById("order-view");
  table.addEventListener("click", e => {
    const target = e.target;
    if (target.tagName.toLowerCase() === "button") {
      apiFetch(`/api/orders/${target.dataset.orderId}`)
        .then(async req => {
          const body = await req.json();
          const items = body.items;

          const orderNumber = document.getElementById("order-number");
          orderNumber.innerText = body.id;
          orderNumber.closest("div").hidden = false;

          orderViewTable.querySelector("tbody").innerHTML = "";
          cartItemsToTable(orderViewTable, items, productNames, "orders");
          const totalValue = document.getElementById("total-value");
          totalValue.innerText = "$" + body.total.toFixed(2);
        });
    };
  });
});
