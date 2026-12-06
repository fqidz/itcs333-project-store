<?php
$pageTitle = "Catalog | Campus Marketplace";
require __DIR__ . "/../header.php";
?>
  <header class="bg-primary">
    <nav id="nav" class="container">
        <ul><li><h1>Campus Marketplace</h1></li></ul>
        <input type="checkbox" id="my-nav" class="navbar-toggle" hidden>
        <label for="my-nav" class="navbar-burger">&#9776;</label>
        <ul class="navbar-menu">
            <li><a href="catalog.php">Catalog</a></li>
            <li><a href="cart.php">Cart</a></li>
            <li><a href="orders.php">Orders</a></li>
            <li><a href="orders.php">Login</a></li>
        </ul>
    </nav>
  </header>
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
  <script src="app.js"></script>
<?php require __DIR__ . "/../footer.php"; ?>
