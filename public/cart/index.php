<?php
$pageTitle = "Cart | Campus Marketplace";
require __DIR__ . "/../header.php";
require __DIR__ . "/../navbar.php";
?>
  <main>
    <div id="error-banner" class="error-banner" role="alert"></div>
    <section id="app">
      <div class="container card-border">
        <h2>Cart</h2>
        <div id="alert" class="alert alert-info" role="alert">
            <p>You have no items in your cart. Go to the <a href="../catalog">catalog</a> to add items.</p>
        </div>
        <div id="table-container" hidden>
          <table id="cart-table" class="table-compact">
            <thead>
              <tr>
                <th>ID</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Unit Price</th>
                <th>Subtotal</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
            </tbody>
          </table>
          <p><strong>Total:</strong> <span id="total-value"></span></p>
          <button id="order-btn">Order</button>
        </div>
      </div>
    </section>
  </main>
  <div id="toast-area">
  </div>
  <script type="module" src="script.js"></script>
<?php require __DIR__ . "/../footer.php"; ?>
