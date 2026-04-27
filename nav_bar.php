<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: login.php?logout=success");
    exit();
}
?>

<nav class="navbar navbar-default" style="background-color: #ffe9ec; border-bottom: 3px solid #cc4c68;">
  <div class="container-fluid">

    <div class="navbar-header">
      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
              data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar" style="background-color: #cc4c68;"></span>
        <span class="icon-bar" style="background-color: #cc4c68;"></span>
        <span class="icon-bar" style="background-color: #cc4c68;"></span>
      </button>
      <a class="navbar-brand" href="index.php" style="color: #cc4c68; font-family: 'Montserrat', sans-serif; font-weight: 700;">
        Beyond Fiction Book Store
      </a>
    </div>

    <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
      <ul class="nav navbar-nav">
        <li><a href="index.php" style="color: #cc4c68; font-family: 'Poppins', sans-serif;">Home</a></li>
      </ul>

      <?php if (isset($_SESSION['staff_name'])): ?>
        <p class="navbar-text navbar-right" style="margin-right: 15px; color: #cc4c68; font-family: 'Poppins', sans-serif;">
          Signed in as <strong><?php echo htmlspecialchars($_SESSION['staff_name']); ?></strong>
        </p>
      <?php endif; ?>

      <ul class="nav navbar-nav navbar-right">
        <li class="dropdown">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button"
             aria-haspopup="true" aria-expanded="false" style="color: #cc4c68; font-family: 'Poppins', sans-serif;">
             Menu <span class="caret"></span></a>
          <ul class="dropdown-menu" style="background-color: #fff8f9;">
            <li><a href="products.php" style="color: #cc4c68;">Products</a></li>
            <li><a href="customers.php" style="color: #cc4c68;">Customers</a></li>
            <li><a href="staffs.php" style="color: #cc4c68;">Staffs</a></li>
            <li><a href="orders.php" style="color: #cc4c68;">Orders</a></li>
            <li role="separator" class="divider"></li>
            <li><a href="?logout=true" style="color: #cc4c68;">Logout</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>
