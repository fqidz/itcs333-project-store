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
        <form id="login" action="" method="post">
          <label> Username
            <input type="text" id="username" name="username" placeholder="e.g. AzureDiamond">
          </label>
          <label> Password
            <input type="text" id="password" name="password" placeholder="e.g. hunter2">
          </label>
          <p>Not yet a user? <a href="../register">Register</a></p>
          <strong><p id="error-msg" class="c-error"></p></strong>
          <button type="submit">Register</button>
        </form>
      </div>
    </section>
  </main>
  <script type="module" src="script.js"></script>
<?php require __DIR__ . "/../footer.php"; ?>
