<?php
$pageTitle = "Orders | Campus Marketplace";
require __DIR__ . "/../header.php";
require __DIR__ . "/../navbar.php";
?>
  <main>
    <div id="error-banner" class="error-banner" role="alert"></div>
    <section id="app">
      <div class="container">
        <h2>Orders</h2>
        <table class="table-compact">
          <thead>
            <tr><th>ID</th><th>Total</th><th>Created at</th></tr>
          </thead>
          <tbody>
            <tr><td>11</td><td>BD 25.00</td><td>2026-12-01T13:42:03Z</td></tr>
            <tr><td>12</td><td>BD 12.25</td><td>2026-12-03T23:37:02Z</td></tr>
            <tr><td>13</td><td>BD 42.00</td><td>2026-12-06T11:17:01Z</td></tr>
          </tbody>
        </table>
      </div>
    </section>
  </main>
  <script src="../app.js"></script>
<?php require __DIR__ . "/../footer.php"; ?>
