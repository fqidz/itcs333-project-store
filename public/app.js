// PROVIDED — shared frontend shell with graceful-degradation helper.
// Each module's page lives under public/<module>/; this is the shared shell.

'use strict';

// Graceful degradation: show an inline banner when a dependency endpoint errors
// (e.g., a module returns MODULE_UNAVAILABLE / 503). Never let the page crash.
function showBanner(message) {
  const banner = document.getElementById('error-banner');
  if (!banner) return;
  banner.textContent = message;
  banner.style.display = 'block';
}

function hideBanner() {
  const banner = document.getElementById('error-banner');
  if (banner) banner.style.display = 'none';
}

// Fetch wrapper that degrades gracefully on 503/network errors.
export async function apiFetch(path, options) {
  try {
    const res = await fetch(path, options);
    if (res.status === 503) {
      showBanner('A service is temporarily unavailable (503). Some features may not work.');
      return null;
    }
    return res;
  } catch (e) {
    showBanner('A service is unreachable. Some features may not work.');
    return null;
  }
}

// async function loadProducts() {
//   const res = await apiFetch('/api/catalog/products');
//   if (!res) return;
//   const body = await res.json();
//   const list = document.getElementById('product-list');
//   if (!list || !body.data) return;
//   list.innerHTML = body.data.map((p) =>
//     `<div class="card"><h3>${escapeHtml(p.name)}</h3><p>$${Number(p.price).toFixed(2)}</p></div>`
//   ).join('');
// }

export function escapeHtml(s) {
  return String(s).replace(/[&<>"']/g, (c) => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
  }[c]));
}

export function addLoginToast() {
  addToast("error", `Please <a href="../login">login</a> or <a href="../register">register</a> first.`);
}

export function addToast(type, title, content = "") {
  const toastArea = document.getElementById("toast-area");
  const toast = document.createElement("div");
  toast.classList.add("toast");
  toast.classList.add("toast-top-center");
  toast.innerHTML = `
    <div class="alert alert-${type} alert-dismissible" role="alert">
      <span class="alert-title">${title}</span>
      <p>${content}</p>
      <button class="alert-close" aria-label="Close" onclick="this.closest('.toast').remove()">&times;</button>
    </div>
  `
  toastArea.appendChild(toast);
  setTimeout(() => { toast.remove() }, 3000)
}

export async function cartItemsToTable(table, cartItems, productNames, page="cart") {
  const rowsData = await Promise.all(cartItems.map(async o => {
    const productName = await productNames.getOrInsertComputed(String(o.product_id), async product_id => {
      const req = await apiFetch(`/api/catalog/products/${product_id}`);
      const json = await req.json();
      return json.name;
    })

    let data = []
    switch (page) {
      case "cart":
        data = [
          o.id,
          productName,
          o.qty,
          "$" + String(o.unit_price.toFixed(2)),
          "$" + String(o.subtotal.toFixed(2))
        ];
        return data;
      case "orders":
        console.log(o);
        data = [
          productName,
          o.qty,
          "$" + String(o.unit_price.toFixed(2)),
        ];
        return data;
    }
  }));

  const tbody = table.querySelector("tbody");
  for (const row of rowsData) {
    const tr = tbody.insertRow()
    for (const [i, c] of row.entries()) {
      const cell = tr.insertCell();
      if (page === "cart" && i === 2) {
        cell.innerHTML = `
          <input type="number" data-cart-id="${row[0]}" value="${String(c)}" class="input-sm" style="max-width: 70px; margin: 0">
        `;
      } else {
        cell.textContent = String(c);
      }
    }
    if (page === "cart") {
      const cell = tr.insertCell();
      const button = document.createElement("button");
      button.classList.add("btn-outline");
      button.classList.add("btn-sm");
      button.dataset.orderId = row[0];

      const updateBtn = button.cloneNode();
      updateBtn.classList.add("btn-contrast");
      updateBtn.classList.add("update-btn");
      updateBtn.innerText = "Update Qty";

      const deleteBtn = button.cloneNode();
      deleteBtn.classList.add("btn-error");
      deleteBtn.classList.add("delete-btn");
      deleteBtn.innerText = "Delete";

      const div = document.createElement("div");
      div.style.display = "flex";
      div.style.gap = "0.5em";
      div.appendChild(updateBtn);
      div.appendChild(deleteBtn);

      cell.appendChild(div);
    }
  }
}

document.addEventListener('DOMContentLoaded', () => {
  // mucss highlight current page in navbar
  const navbarMenu = document.getElementById("navbar-menu");
  if (navbarMenu !== null) {
    const pathname = new URL(window.location.href).pathname;
    for (const elem of navbarMenu.children) {
      if (pathname.endsWith(elem.innerText.toLowerCase() + "/")) {
        elem.classList.add("active");
      }
    }
  }
});
