<?php
$pageTitle = "Register | Campus Marketplace";
require __DIR__ . "/../header.php";
require __DIR__ . "/../navbar.php";
?>
  <main>
    <div id="error-banner" class="error-banner" role="alert"></div>
    <section id="app">
      <div class="container">
        <h2>Register</h2>
        <form id="register" action="" method="post">
          <label> Username <strong><span id="username-msg" class="c-error"></span></strong>
            <input type="text" id="username" name="username" placeholder="e.g. AzureDiamond">
          </label>
          <label> Password <strong><span id="password-msg" class="c-error"></span></strong>
            <input type="text" id="password" name="password" placeholder="e.g. hunter2">
          </label>
          <p>Already a user? <a href="../login">Login</a></p>
          <button type="submit">Register</button>
        </form>
      </div>
    </section>
  </main>
  <script type="module" src="script.js"></script>
<?php require __DIR__ . "/../footer.php"; ?>
