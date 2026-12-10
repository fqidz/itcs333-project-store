<?php
session_start();
?>
<!-- TODO: do something different with "Login" entry when user is already logged in -->
<header class="bg-primary">
  <nav id="nav" class="container">
    <ul><li><h1>Campus Marketplace</h1></li></ul>
    <input type="checkbox" id="my-nav" class="navbar-toggle" hidden>
    <label for="my-nav" class="navbar-burger">&#9776;</label>
    <ul id="navbar-menu" class="navbar-menu">
      <li><a href="../catalog">Catalog</a></li>
      <li><a href="../cart">Cart</a></li>
      <li><a href="../orders">Orders</a></li>
      <li>
        <details class="dropdown">
          <summary><?= isset($_SESSION["username"]) ? $_SESSION["username"] : "Account" ?></summary>
          <ul>
            <?php if (isset($_SESSION["user_id"])) : ?>
              <li><a href="../login?logout=1">Logout</a></li>
            <?php else : ?>
              <li><a href="../login">Login</a></li>
              <li><a href="../register">Register</a></li>
            <?php endif; ?>
          </ul>
        </details>
      </li>
    </ul>
  </nav>
</header>
