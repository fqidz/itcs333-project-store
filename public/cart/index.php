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
        <table id="cart-table" class="table-compact">
          <thead>
            <tr><th>ID</th><th>Product</th><th>Qty</th><th>Unit Price</th><th>Subtotal</th></tr>
          </thead>
          <tbody>
          </tbody>
        </table>
        <p style="margin-left: auto; margin-right: 0;"><strong>Total:</strong> <span id="total-value"></span></p>
        <button>Order</button>
      </div>
    </section>
  </main>
  <script type="module" src="script.js"></script>
<?php require __DIR__ . "/../footer.php"; ?>
