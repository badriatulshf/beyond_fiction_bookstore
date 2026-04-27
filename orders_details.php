<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user_level = isset($_SESSION['user_level']) ? strtolower($_SESSION['user_level']) : '';
include_once 'database.php';
include_once 'orders_details_crud.php';

try {
  $stmt = $conn->prepare("SELECT * FROM tbl_orders_a201648
    JOIN tbl_staffs_a201648_pt2 ON tbl_orders_a201648.fld_staff_num = tbl_staffs_a201648_pt2.fld_staff_id
    JOIN tbl_customers_a201648_pt2 ON tbl_orders_a201648.fld_customer_num = tbl_customers_a201648_pt2.fld_cust_id
    WHERE fld_order_num = :oid");
  $stmt->bindParam(':oid', $oid);
  $oid = $_GET['oid'];
  $stmt->execute();
  $readrow = $stmt->fetch(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
  echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>BFB Store Ordering System : Order Details</title>
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Poppins:wght@400;500&display=swap" rel="stylesheet">
  <!-- Google Fonts -->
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

  h2, .page-header h2 {
    font-family: 'Montserrat', sans-serif;
    color: var(--pink-deep);
  }

  .form-control,
  .form-control:focus {
    border-color: var(--pink-accent);
    box-shadow: none;
  }

  .form-group label {
    font-weight: 500;
    color: var(--pink-deep);
  }

  .btn-success {
    background-color: var(--pink-accent);
    border-color: var(--pink-accent);
  }

  .btn-success:hover {
    background-color: var(--pink-deep);
    border-color: var(--pink-deep);
  }

  .btn-warning {
    background-color: var(--pink-deep);
    border-color: var(--pink-deep);
    color: white;
  }

  .btn-warning:hover {
    background-color: #b93e5e;
    border-color: #b93e5e;
  }

  .btn-default {
    border-color: var(--pink-accent);
    color: var(--pink-deep);
  }

  .table th,
  .table td {
    vertical-align: middle !important;
  }

  .pagination > .active > a {
    background-color: var(--pink-deep) !important;
    border-color: var(--pink-deep) !important;
  }

  .pagination > li > a {
    color: var(--pink-deep);
  }

  .pagination > li > a:hover {
    background-color: var(--pink-accent);
  }
</style>
</head>
<body>

<?php include_once 'nav_bar.php'; ?>

<div class="container-fluid">
  <?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success text-center">
      <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
    </div>
  <?php endif; ?>

  <!-- Order Info -->
  <div class="row">
    <div class="col-md-4 col-md-offset-4">
      <div class="panel panel-default">
        <div class="panel-heading"><strong>Order Details</strong></div>
        <table class="table">
          <tr><td><strong>Order ID</strong></td><td><?php echo $readrow['fld_order_num']; ?></td></tr>
          <tr><td><strong>Order Date</strong></td><td><?php echo date("d-m-Y", strtotime($readrow['fld_order_date'])); ?></td></tr>
          <tr><td><strong>Staff</strong></td><td><?php echo $readrow['fld_staff_fname'] . " " . $readrow['fld_staff_lname']; ?></td></tr>
          <tr><td><strong>Customer</strong></td><td><?php echo $readrow['fld_cust_fname'] . " " . $readrow['fld_cust_lname']; ?></td></tr>
        </table>
      </div>
    </div>
  </div>

  <!-- Add Product Form -->
  <div class="row">
    <div class="col-md-6 col-md-offset-3">
      <div class="page-header"><h3>Add a Product</h3></div>
      <form action="orders_details.php" method="post" class="form-horizontal">
        <div class="form-group">
          <label for="pid" class="col-sm-3 control-label">Product</label>
          <div class="col-sm-9">
            <select name="pid" id="pid" class="form-control" required>
              <option value="">Please select</option>
              <?php
              try {
                $stmt = $conn->prepare("SELECT * FROM tbl_products_a201648_pt2");
                $stmt->execute();
                foreach ($stmt->fetchAll() as $productrow) {
                  echo "<option value='{$productrow['fld_productID']}'>{$productrow['fld_name']}</option>";
                }
              } catch (PDOException $e) {
                echo "<option>Error: " . $e->getMessage() . "</option>";
              }
              ?>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label for="quantity" class="col-sm-3 control-label">Quantity</label>
          <div class="col-sm-9">
            <input type="number" min="1" name="quantity" id="quantity" class="form-control" required>
          </div>
        </div>
        <input type="hidden" name="oid" value="<?php echo $readrow['fld_order_num']; ?>">
        <div class="form-group">
          <div class="col-sm-offset-3 col-sm-9">
            <button type="submit" name="addproduct" class="btn btn-default">
              <span class="glyphicon glyphicon-plus"></span> Add Product
            </button>
            <button type="reset" class="btn btn-default">
              <span class="glyphicon glyphicon-erase"></span> Clear
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Product List -->
  <div class="row">
    <div class="col-md-6 col-md-offset-3">
      <div class="page-header"><h3>Products in This Order</h3></div>
      <table class="table table-striped table-bordered">
        <thead>
          <tr>
            <th>Detail ID</th><th>Product</th><th>Quantity</th><th></th>
          </tr>
        </thead>
        <tbody>
          <?php
          try {
            $stmt = $conn->prepare("SELECT * FROM tbl_orders_details_a201648
              JOIN tbl_products_a201648_pt2 ON tbl_orders_details_a201648.fld_product_num = tbl_products_a201648_pt2.fld_productID
              WHERE fld_order_num = :oid");
            $stmt->bindParam(':oid', $oid);
            $oid = $_GET['oid'];
            $stmt->execute();

            foreach ($stmt->fetchAll() as $detailrow) {
              echo "<tr>
                <td>{$detailrow['fld_order_detail_num']}</td>
                <td>{$detailrow['fld_name']}</td>
                <td>{$detailrow['fld_order_detail_quantity']}</td>
                <td>
                  <a href='orders_details.php?delete={$detailrow['fld_order_detail_num']}&oid=" . htmlspecialchars($_GET['oid']) . "'
                     class='btn btn-danger btn-xs' onclick='return confirm(\"Delete this product from the order?\");'>Delete</a>
                </td>
              </tr>";
            }
          } catch (PDOException $e) {
            echo "<tr><td colspan='4'>Error: " . $e->getMessage() . "</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Invoice Button -->
  <div class="row">
    <div class="col-md-6 col-md-offset-3">
      <a href="invoice.php?oid=<?php echo htmlspecialchars($_GET['oid']); ?>" target="_blank" class="btn btn-primary btn-lg btn-block">
        Generate Invoice
      </a>
    </div>
  </div>
  <br>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>
