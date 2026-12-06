<?php
$pageTitle = "Login | Campus Marketplace";
require __DIR__ . "/../header.php";
require __DIR__ . "/../navbar.php";
?>
  <main>
    <div id="error-banner" class="error-banner" role="alert"></div>
    <section id="app">
      <div class="container">
        <h2>Login</h2>
        <form>
          <label> Username
            <input type="text" name="username" placeholder="e.g. AzureDiamond">
          </label>
          <label> Password
            <input type="text" name="password" placeholder="e.g. hunter2">
          </label>
          <button type="submit">Login</button>
        </form>
      </div>
    </section>
  </main>
  <script src="../app.js"></script>
<?php require __DIR__ . "/../footer.php"; ?>
