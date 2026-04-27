<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once 'database.php';

$user_level = isset($_SESSION['user_level']) ? $_SESSION['user_level'] : '';
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>BFB Store Ordering System : Product Details</title>
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Poppins:wght@400;500&display=swap" rel="stylesheet">
  
  <style>
  :root {
    --pink-light: #fff8f9;
    --pink-soft: #ffe9ec;
    --pink-accent: #ffc5cd;
    --pink-deep: #cc4c68;
  }

  body {
    background-color: var(--pink-light);
    font-family: 'Poppins', sans-serif;
    color: var(--pink-deep);
  }

  h2, .panel-heading {
    font-family: 'Montserrat', sans-serif;
    font-weight: 700;
    color: var(--pink-deep);
  }

  .well {
    background-color: var(--pink-soft);
    border: 1px solid var(--pink-accent);
  }

  .img-thumbnail {
    border: 2px solid var(--pink-accent);
    max-height: 300px;
  }

  .panel {
    border-color: var(--pink-accent);
  }

  .panel-heading {
    background-color: var(--pink-accent);
    color: white;
    border-bottom: none;
  }

  .panel-body {
    background-color: var(--pink-soft);
    font-weight: 500;
  }

  .table td, .table th {
    vertical-align: middle !important;
  }

  .alert-info {
    background-color: var(--pink-soft);
    border-color: var(--pink-accent);
    color: var(--pink-deep);
    font-weight: 500;
  }
</style>
</head>
<body>

<?php include_once 'nav_bar.php'; ?>

<?php
try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $stmt = $conn->prepare("SELECT * FROM tbl_products_a201648_pt2 WHERE fld_productID = :pid");
  $stmt->bindParam(':pid', $pid);
  $pid = isset($_GET['pid']) ? $_GET['pid'] : '';
  $stmt->execute();
  $readrow = $stmt->fetch(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
  echo "<div class='container'><div class='alert alert-danger'>Error: " . $e->getMessage() . "</div></div>";
}
$conn = null;
?>

<div class="container-fluid">
  <div class="alert alert-info text-center">This page is read-only for all users.</div>

  <div class="row">
    <div class="col-sm-5 col-sm-offset-1 col-md-4 col-md-offset-2 text-center well well-sm">
      <?php if (!empty($readrow['fld_image'])) { ?>
        <img src="products/<?php echo $readrow['fld_image']; ?>" class="img-responsive img-thumbnail">
      <?php } else { ?>
        <img src="products/default.png" class="img-responsive img-thumbnail">
      <?php } ?>
    </div>

    <div class="col-sm-5 col-md-4">
      <div class="panel panel-default">
        <div class="panel-heading"><strong>Product Details</strong></div>
        <div class="panel-body">Below are the specifications of this item.</div>
        <table class="table">
          <tr><td><strong>Product ID</strong></td><td><?php echo $readrow['fld_productID']; ?></td></tr>
          <tr><td><strong>Name</strong></td><td><?php echo $readrow['fld_name']; ?></td></tr>
          <tr><td><strong>Price</strong></td><td>RM <?php echo number_format($readrow['fld_price'], 2); ?></td></tr>
          <tr><td><strong>Publisher</strong></td><td><?php echo $readrow['fld_publisher']; ?></td></tr>
          <tr><td><strong>Author</strong></td><td><?php echo $readrow['fld_author']; ?></td></tr>
          <tr><td><strong>Page No</strong></td><td><?php echo $readrow['fld_page_no']; ?></td></tr>
          <tr><td><strong>Quantity</strong></td><td><?php echo $readrow['fld_quantity']; ?></td></tr>
        </table>
      </div>
    </div>
  </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>
