import { apiFetch, escapeHtml } from "../app.js";

apiFetch('/api/catalog/products')
  .then(async r => await r.json())
  .then(body => {
    const list = document.getElementById('product-list');
    if (!list || !body.data) return;
    list.innerHTML = body.data.map((p) =>
      `<article>
        <header><strong>${escapeHtml(p.name)}</strong></header>
        <p>$${Number(p.price).toFixed(2)}</p>
        <p>Stock: ${Number(p.stock)}</p>
        <footer>
          <form style="display: flex; flex-direction: row; gap: 1em;">
            <input name="product_id" value="${Number(p.id)}" hidden>
            <button type="submit" class="add-to-cart-btn btn">Add to cart</button>
            <label>Qty<input type="number" class="input-sm" name="qty" value="1"></label>
          </form>
        </footer>
      </article>`
    ).join('');
    list.addEventListener("click", e => {
      e.preventDefault();
      let target = e.target;
      if (target.classList.contains("add-to-cart-btn")) {
        const form = target.closest("form");
        const data = new FormData(form);
        const jsonData = JSON.stringify({ product_id: Number(data.get("product_id")), qty: Number(data.get("qty")) });
        const productName = target.closest("article").querySelector("header").textContent;

        apiFetch(
          "/api/cart",
          { method: "POST", body: jsonData }
        ).then(async response => {
          const json = await response.json();
          switch (response.status) {
            case 201:
              addToast("success", "Added to cart!", `${json.qty} of ${productName}`);
              break;
            case 401:
              addToast("error", `Please <a href="../login">login</a> or <a href="../register">register</a> first.`);
              break;
            case 404:
              addToast("error", `Product not found`);
              break;
            case 422:
              addToast("error", `Invalid qty`);
              break;
          }
        });

        form.reset();
      }
    });
  });

function addToast(type, title, content = "") {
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
