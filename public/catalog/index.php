<?php
$pageTitle = "Catalog | Campus Marketplace";
require __DIR__ . "/../header.php";
require __DIR__ . "/../navbar.php";
?>
  <main>
    <div id="error-banner" class="error-banner" role="alert"></div>
    <section id="app">
      <div class="container" >
        <h2>Products</h2>

        <div class="container card-border">
          <h3>Categories</h3>
          <div id="category-filters" style="display: flex; flex-direction: row; gap: 1em"></div>
        </div>

        <div id="product-list" class="products container card-list">
        </div>
      </div>
    </section>
  </main>
  <div id="toast-area">
  </div>
  <script type="module" src="script.js"></script>
<?php require __DIR__ . "/../footer.php"; ?>
