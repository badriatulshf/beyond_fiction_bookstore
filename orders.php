<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_level'])) {
  header("Location: login.php");
  exit();
}
$user_level = strtolower($_SESSION['user_level']);
include_once 'database.php';
include_once 'orders_crud.php';
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>BFB Store : Orders</title>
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

<div class="container">
  <div class="page-header text-center">
    <h1>Order Management</h1>
  </div>

  <?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success text-center"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
  <?php endif; ?>

  <!-- Order Form -->
  <div class="row">
    <div class="col-md-6 col-md-offset-3">
      <h3><?php echo isset($_GET['edit']) ? "Update Order" : "Create New Order"; ?></h3>
      <?php if (!isset($_GET['edit']) || in_array($user_level, array('supervisor', 'admin'))): ?>
      <form action="orders.php" method="post">
        <div class="form-group">
          <label>Order ID</label>
          <input name="oid" type="text" class="form-control" readonly
                 value="<?php echo isset($editrow['fld_order_num']) ? $editrow['fld_order_num'] : 'Auto-generated on submit'; ?>">
        </div>
        <div class="form-group">
          <label>Order Date</label>
          <input name="orderdate" type="text" class="form-control" readonly
                 value="<?php echo isset($editrow['fld_order_date']) ? date('Y-m-d', strtotime($editrow['fld_order_date'])) : date('Y-m-d'); ?>">
        </div>
        <div class="form-group">
          <label>Staff</label>
          <select name="sid" class="form-control" required>
            <?php
              $stmt = $conn->prepare("SELECT * FROM tbl_staffs_a201648_pt2");
              $stmt->execute();
              foreach ($stmt->fetchAll() as $staffrow) {
                $selected = (isset($editrow) && $editrow['fld_staff_num'] == $staffrow['fld_staff_id']) ? 'selected' : '';
                echo "<option value='{$staffrow['fld_staff_id']}' $selected>{$staffrow['fld_staff_fname']} {$staffrow['fld_staff_lname']}</option>";
              }
            ?>
          </select>
        </div>
        <div class="form-group">
          <label>Customer</label>
          <select name="cid" class="form-control" required>
            <?php
              $stmt = $conn->prepare("SELECT * FROM tbl_customers_a201648_pt2");
              $stmt->execute();
              foreach ($stmt->fetchAll() as $custrow) {
                $selected = (isset($editrow) && $editrow['fld_customer_num'] == $custrow['fld_cust_id']) ? 'selected' : '';
                echo "<option value='{$custrow['fld_cust_id']}' $selected>{$custrow['fld_cust_fname']} {$custrow['fld_cust_lname']}</option>";
              }
            ?>
          </select>
        </div>
        <div class="form-group">
          <?php if (isset($_GET['edit'])): ?>
            <button type="submit" name="update" class="btn btn-warning">Update</button>
          <?php else: ?>
            <button type="submit" name="create" class="btn btn-success">Create</button>
          <?php endif; ?>
          <button type="reset" class="btn btn-default">Clear</button>
        </div>
      </form>
      <?php endif; ?>
    </div>
  </div>

  <!-- Orders Table -->
  <div class="row" style="margin-top: 40px;">
    <div class="col-md-8 col-md-offset-2">
      <h3>Orders List</h3>
      <?php
      $per_page = 5;
      $page = isset($_GET["page"]) ? $_GET["page"] : 1;
      $start_from = ($page - 1) * $per_page;

      $stmt = $conn->prepare("
        SELECT o.fld_order_num, o.fld_order_date,
               s.fld_staff_fname AS staff_fname, s.fld_staff_lname AS staff_lname,
               c.fld_cust_fname AS cust_fname, c.fld_cust_lname AS cust_lname
        FROM tbl_orders_a201648 o
        JOIN tbl_staffs_a201648_pt2 s ON o.fld_staff_num = s.fld_staff_id
        JOIN tbl_customers_a201648_pt2 c ON o.fld_customer_num = c.fld_cust_id
        ORDER BY o.fld_order_date DESC
        LIMIT $start_from, $per_page
      ");
      $stmt->execute();
      $orders = $stmt->fetchAll();
      ?>

      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>Order ID</th><th>Date</th><th>Staff</th><th>Customer</th><th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($orders as $o): ?>
          <tr>
            <td><?php echo $o['fld_order_num']; ?></td>
            <td><?php echo date('Y-m-d', strtotime($o['fld_order_date'])); ?></td>
            <td><?php echo "{$o['staff_fname']} {$o['staff_lname']}"; ?></td>
            <td><?php echo "{$o['cust_fname']} {$o['cust_lname']}"; ?></td>
            <td>
              <a href="orders_details.php?oid=<?php echo $o['fld_order_num']; ?>" class="btn btn-info btn-xs">Details</a>
              <?php if (in_array($user_level, array('supervisor', 'admin'))): ?>
                <a href="orders.php?edit=<?php echo $o['fld_order_num']; ?>" class="btn btn-success btn-xs">Edit</a>
                <a href="orders.php?delete=<?php echo $o['fld_order_num']; ?>" onclick="return confirm('Delete this order?');" class="btn btn-danger btn-xs">Delete</a>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <!-- Pagination -->
      <nav>
        <ul class="pagination">
          <?php
          $stmt = $conn->prepare("SELECT COUNT(*) FROM tbl_orders_a201648");
          $stmt->execute();
          $total_pages = ceil($stmt->fetchColumn() / $per_page);

          for ($i = 1; $i <= $total_pages; $i++) {
            echo ($i == $page)
              ? "<li class='active'><a href='orders.php?page=$i'>$i</a></li>"
              : "<li><a href='orders.php?page=$i'>$i</a></li>";
          }
          ?>
        </ul>
      </nav>
    </div>
  </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>
