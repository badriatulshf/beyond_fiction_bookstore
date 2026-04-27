<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once 'database.php';

$user_level = isset($_SESSION['user_level']) ? $_SESSION['user_level'] : '';

try {
  $oid = isset($_GET['oid']) ? $_GET['oid'] : '';

  $stmt = $conn->prepare("SELECT * FROM tbl_orders_a201648
    JOIN tbl_staffs_a201648_pt2 ON tbl_orders_a201648.fld_staff_num = tbl_staffs_a201648_pt2.fld_staff_id
    JOIN tbl_customers_a201648_pt2 ON tbl_orders_a201648.fld_customer_num = tbl_customers_a201648_pt2.fld_cust_id
    WHERE fld_order_num = :oid");
  $stmt->bindParam(':oid', $oid);
  $stmt->execute();
  $order = $stmt->fetch(PDO::FETCH_ASSOC);

  $stmt = $conn->prepare("SELECT * FROM tbl_orders_details_a201648
    JOIN tbl_products_a201648_pt2 ON tbl_orders_details_a201648.fld_product_num = tbl_products_a201648_pt2.fld_productID
    WHERE fld_order_num = :oid");
  $stmt->bindParam(':oid', $oid);
  $stmt->execute();
  $order_details = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  echo "Error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Invoice</title>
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
<div class="container">
  <div class="no-print alert alert-info text-center">
    This invoice is read-only and will print without this message.
  </div>

  <div class="row">
    <div class="col-xs-6 text-left">
      <img src="logo.png" width="60%">
    </div>
    <div class="col-xs-6 text-right">
      <h1>INVOICE</h1>
      <h4>Order: <?php echo $order['fld_order_num']; ?></h4>
      <h4>Date: <?php echo date("d/m/Y", strtotime($order['fld_order_date'])); ?></h4>
    </div>
  </div>
  <hr>

  <div class="row">
    <div class="col-xs-5">
      <div class="panel panel-default">
        <div class="panel-heading"><h4>From: Beyond Fiction Book Store Sdn Bhd</h4></div>
        <div class="panel-body">
          <p>No 103, Kolej Pendeta Za'ba<br>Universiti Kebangsaan Malaysia, Selangor<br>Postcode</p>
        </div>
      </div>
    </div>
    <div class="col-xs-5 col-xs-offset-2 text-right">
      <div class="panel panel-default">
        <div class="panel-heading"><h4>To: <?php echo $order['fld_cust_fname'] . " " . $order['fld_cust_lname']; ?></h4></div>
        <div class="panel-body">
          <p><?php echo $order['fld_cust_address']; ?></p>
        </div>
      </div>
    </div>
  </div>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>No</th>
        <th>Product</th>
        <th class="text-right">Quantity</th>
        <th class="text-right">Price (RM)</th>
        <th class="text-right">Total (RM)</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $grand_total = 0;
      $i = 1;
      foreach ($order_details as $item) {
        $total = $item['fld_price'] * $item['fld_order_detail_quantity'];
        $grand_total += $total;
        echo "<tr>
                <td>" . $i . "</td>
                <td>" . $item['fld_name'] . "</td>
                <td class='text-right'>" . $item['fld_order_detail_quantity'] . "</td>
                <td class='text-right'>" . number_format($item['fld_price'], 2) . "</td>
                <td class='text-right'>" . number_format($total, 2) . "</td>
              </tr>";
        $i++;
      }
      ?>
      <tr>
        <td colspan="4" class="text-right"><strong>Grand Total</strong></td>
        <td class="text-right"><?php echo number_format($grand_total, 2); ?></td>
      </tr>
    </tbody>
  </table>

  <div class="row">
    <div class="col-xs-5">
      <div class="panel panel-default">
        <div class="panel-heading"><h4>Bank Details</h4></div>
        <div class="panel-body">
          <p>Account Holder</p>
          <p>Bank Name</p>
          <p>SWIFT: XXXXX</p>
          <p>Account No: XXXX-XXXX</p>
          <p>IBAN: MYXXXXXX</p>
        </div>
      </div>
    </div>
    <div class="col-xs-7 text-right">
      <div class="panel panel-default">
        <div class="panel-heading"><h4>Contact</h4></div>
        <div class="panel-body">
          <p>Staff: <?php echo $order['fld_staff_fname'] . " " . $order['fld_staff_lname']; ?></p>
          <p>Email: <?php echo $order['fld_staff_email']; ?></p>
          <br><br>
          <p><em>Computer-generated invoice. No signature required.</em></p>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
