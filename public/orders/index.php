<?php
$pageTitle = "Orders | Campus Marketplace";
require __DIR__ . "/../header.php";
require __DIR__ . "/../navbar.php";
?>
  <main>
    <div id="error-banner" class="error-banner" role="alert"></div>
    <section id="app">
      <div class="container">
        <div class="card-border">
          <h2>Orders</h2>
          <div id="alert" class="alert alert-info" role="alert">
            <p>You have no orders. Go to your <a href="../cart">cart</a> to make an order.</p>
          </div>

          <table id="orders-table" class="table-compact" hidden>
            <thead>
              <tr><th>ID</th><th>Total</th><th>Created at</th><th>Action</th></tr>
            </thead>
            <tbody>
            </tbody>
          </table>
        </div>

        <div class="container card-border" hidden>
          <h3>Order ID#<span id="order-number">1</span></h3>
          <table id="order-view" class="table-compact">
            <thead>
              <tr><th>Product</th><th>Qty</th><th>Unit Price</th>
            </thead>
            <tbody>
            </tbody>
          </table>
          <p><strong>Total:</strong> <span id="total-value"></span></p>
        </div>
      </div>
    </section>
  </main>
  <div id="toast-area">
  </div>
  <script type="module" src="script.js"></script>
<?php require __DIR__ . "/../footer.php"; ?>
