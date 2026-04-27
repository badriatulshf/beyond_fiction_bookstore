<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_level'])) {
  header("Location: login.php");
  exit();
}
$user_level = isset($_SESSION['user_level']) ? $_SESSION['user_level'] : '';
include_once 'customers_crud.php';
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>BFB Store Ordering System : Customers</title>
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
<?php if ($user_level == "Supervisor" || $user_level == "Admin"): ?>
  <div class="row">
    <div class="col-md-6 col-md-offset-3">
      <h2><?php echo isset($_GET['edit']) ? "Edit Customer" : "Create New Customer"; ?></h2>
      <form action="customers.php" method="post" class="form-horizontal">
        <div class="form-group">
          <label for="cid">Customer ID</label>
          <input name="cid" type="text" class="form-control" id="cid"
            value="<?php echo isset($_GET['edit']) ? $editrow['fld_cust_id'] : ''; ?>" required>
        </div>

        <div class="form-group">
          <label for="fname">First Name</label>
          <input name="fname" type="text" class="form-control" id="fname"
            value="<?php echo isset($_GET['edit']) ? $editrow['fld_cust_fname'] : ''; ?>" required>
        </div>

        <div class="form-group">
          <label for="lname">Last Name</label>
          <input name="lname" type="text" class="form-control" id="lname"
            value="<?php echo isset($_GET['edit']) ? $editrow['fld_cust_lname'] : ''; ?>" required>
        </div>

        <div class="form-group">
          <label>Gender</label><br>
          <label class="radio-inline">
            <input type="radio" name="gender" value="Male" required
              <?php if (isset($_GET['edit']) && $editrow['fld_cust_gender'] == "Male") echo "checked"; ?>> Male
          </label>
          <label class="radio-inline">
            <input type="radio" name="gender" value="Female"
              <?php if (isset($_GET['edit']) && $editrow['fld_cust_gender'] == "Female") echo "checked"; ?>> Female
          </label>
        </div>

        <div class="form-group">
          <label for="address">Address</label>
          <input name="address" type="text" class="form-control" id="address"
            value="<?php echo isset($_GET['edit']) ? $editrow['fld_cust_address'] : ''; ?>" required>
        </div>

        <div class="form-group">
          <label for="email">Email</label>
          <input name="email" type="email" class="form-control" id="email"
            value="<?php echo isset($_GET['edit']) ? $editrow['fld_cust_email'] : ''; ?>" required>
        </div>

        <div class="form-group">
          <label for="phone">Phone Number</label>
          <input name="phone" type="tel" class="form-control" id="phone"
            value="<?php echo isset($_GET['edit']) ? $editrow['fld_cust_phone_no'] : ''; ?>" required>
        </div>

        <div class="form-group">
          <?php if (isset($_GET['edit'])): ?>
            <input type="hidden" name="oldcid" value="<?php echo $editrow['fld_cust_id']; ?>">
            <button class="btn btn-warning" type="submit" name="update">Update</button>
          <?php else: ?>
            <button class="btn btn-success" type="submit" name="create">Create</button>
          <?php endif; ?>
          <button class="btn btn-default" type="reset">Clear</button>
        </div>
      </form>
    </div>
  </div>
<?php endif; ?>

  <div class="row">
    <div class="col-md-8 col-md-offset-2">
      <h2>Customer List</h2>
      <table class="table table-striped table-bordered">
        <thead>
          <tr>
            <th>ID</th><th>First Name</th><th>Last Name</th><th>Gender</th>
            <th>Address</th><th>Email</th><th>Phone</th><th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $per_page = 5;
          $page = isset($_GET["page"]) ? $_GET["page"] : 1;
          $start_from = ($page - 1) * $per_page;

          try {
            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $conn->prepare("SELECT * FROM tbl_customers_a201648_pt2 LIMIT $start_from, $per_page");
            $stmt->execute();
            $customers = $stmt->fetchAll();
          } catch (PDOException $e) {
            echo "<tr><td colspan='8'>Error: " . $e->getMessage() . "</td></tr>";
          }

          foreach ($customers as $cust):
          ?>
          <tr>
            <td><?php echo $cust['fld_cust_id']; ?></td>
            <td><?php echo $cust['fld_cust_fname']; ?></td>
            <td><?php echo $cust['fld_cust_lname']; ?></td>
            <td><?php echo $cust['fld_cust_gender']; ?></td>
            <td><?php echo $cust['fld_cust_address']; ?></td>
            <td><?php echo $cust['fld_cust_email']; ?></td>
            <td><?php echo $cust['fld_cust_phone_no']; ?></td>
            <td>
              <?php if ($user_level == "Supervisor" || $user_level == "Admin"): ?>
                <a href="customers.php?edit=<?php echo $cust['fld_cust_id']; ?>" class="btn btn-xs btn-primary">Edit</a>
                <a href="customers.php?delete=<?php echo $cust['fld_cust_id']; ?>" class="btn btn-xs btn-danger" onclick="return confirm('Are you sure?');">Delete</a>
              <?php else: ?>
                <span class="text-muted">Read-only</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <nav>
        <ul class="pagination">
          <?php
          $stmt = $conn->prepare("SELECT COUNT(*) FROM tbl_customers_a201648_pt2");
          $stmt->execute();
          $total_records = $stmt->fetchColumn();
          $total_pages = ceil($total_records / $per_page);

          for ($i = 1; $i <= $total_pages; $i++) {
            echo ($i == $page)
              ? "<li class='active'><a href='customers.php?page=$i'>$i</a></li>"
              : "<li><a href='customers.php?page=$i'>$i</a></li>";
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
