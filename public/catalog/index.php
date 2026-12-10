<?php
$pageTitle = "Catalog | Campus Marketplace";
require __DIR__ . "/../header.php";
require __DIR__ . "/../navbar.php";
?>
  <main>
    <div id="error-banner" class="error-banner" role="alert"></div>
    <section id="app">
      <div class="container">
        <h2>Products</h2>
        <div id="product-list" class="products container" style="display: grid;">
          <article>
            <header>Product 1</header>
            <p>BD 1</p>
          </article>
          <article>
            <header>Product 2</header>
            <p>BD 1</p>
          </article>
        </div>
      </div>
    </section>
  </main>
  <script module src="../app.js"></script>
<?php require __DIR__ . "/../footer.php"; ?>
