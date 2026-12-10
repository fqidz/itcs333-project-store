import { apiFetch, escapeHtml, addToast, addLoginToast } from "../app.js";

let categories = new Map();
apiFetch('/api/catalog/products')
  .then(async r => await r.json())
  .then(async body => {
    const categoryFiltersDiv = document.getElementById("category-filters");
    const categoriesRes = await apiFetch('/api/catalog/categories');
    const categoriesData = (await categoriesRes.json()).data;
    categoriesData.forEach(c => {
      categories.set(c.id, c.name);
    });

    categoryFiltersDiv.innerHTML = categoriesData.map(category => `
      <label>
        <input type="checkbox" value="${category.id}" checked>
      ${category.name}</label>
    `).join('');

    const list = document.getElementById('product-list');
    addProducts(list, body.data, getCategoriesEnabled());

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
              addLoginToast();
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
    categoryFiltersDiv.addEventListener("click", e => {
      const target = e.target;
      if (target.tagName.toLowerCase() === "input") {
        addProducts(list, body.data, getCategoriesEnabled());
      };
    });
  });

function getCategoriesEnabled() {
  const categoryFiltersDiv = document.getElementById("category-filters");
  const filters = categoryFiltersDiv.querySelectorAll("input");
  return Array.from(filters).filter(f => f.checked).map(f => Number(f.value));
};

function addProducts(list, data, categoriesEnabled) {
  const filteredData = data.filter(p => categoriesEnabled.includes(p.category_id));

  list.innerHTML = filteredData.map((p) =>
    `<article>
      <header>
        <strong>${escapeHtml(p.name)}</strong>
        <p style="color: var(--mu-muted-color); margin-bottom: 0;">${categories.get(p.category_id)}</p>
      </header>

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
};
