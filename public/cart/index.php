<?php
$pageTitle = "Cart | Campus Marketplace";
require __DIR__ . "/../header.php";
require __DIR__ . "/../navbar.php";
?>
  <main>
    <div id="error-banner" class="error-banner" role="alert"></div>
    <section id="app">
      <div class="container">
        <h2>Cart</h2>
        <div id="product-list" class="container" style="display: grid;">
          <article>
            <header>Product 1</header>
            <p>Description</p>
            <p>BD 1</p>
            <footer><button class="btn btn-error">Remove</button></footer>
          </article>
        </div>
      </div>
    </section>
  </main>
  <script src="../app.js"></script>
<?php require __DIR__ . "/../footer.php"; ?>
