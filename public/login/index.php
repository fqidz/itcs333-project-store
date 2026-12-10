<?php
$pageTitle = "Login | Campus Marketplace";
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
require __DIR__ . "/../header.php";
require __DIR__ . "/../navbar.php";
if (isset($_SESSION["user_id"]) && !isset($_GET["logout"])) {
    header("Location: ../catalog");
    exit;
}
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
            <input type="password" id="password" name="password" placeholder="e.g. hunter2">
          </label>
          <p>Not yet a user? <a href="../register">Register</a></p>
          <strong><p id="error-msg" class="c-error"></p></strong>
          <button type="submit">Login</button>
        </form>
      </div>
    </section>
  </main>
  <script type="module" src="script.js"></script>
<?php require __DIR__ . "/../footer.php"; ?>
