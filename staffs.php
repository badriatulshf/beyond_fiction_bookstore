<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once 'database.php';
include_once 'staffs_crud.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_level'])) {
  header("Location: login.php");
  exit();
}

$user_level = $_SESSION['user_level'];
if ($user_level == 'Normal Staff') {
  echo "<script>alert('Access denied: You do not have permission to view this page.'); window.location.href='index.php';</script>";
  exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>BFB Store Ordering System : Staffs</title>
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
  <div class="page-header text-center">
    <h1>Staff Management</h1>
  </div>

  <div id="logout-reminder" style="background: #ffc5cd; color: #880e2d; padding: 10px 15px; text-align: center; position: relative;">
  🔒 Reminder: For your security, please <strong>log out</strong> before closing your browser.
  <button onclick="document.getElementById('logout-reminder').style.display='none';" 
          style="position: absolute; right: 10px; top: 5px; background: none; border: none; font-size: 18px; color: #880e2d; cursor: pointer;">
    &times;
  </button>
</div>


  <?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success text-center"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
  <?php endif; ?>

  <?php if ($user_level == 'Admin' || ($user_level == 'Supervisor' && isset($_GET['edit']))): ?>
<!-- Staff Form (Admin OR Supervisor Editing) -->
<div class="row">
  <div class="col-xs-12 col-sm-8 col-sm-offset-2 col-md-6 col-md-offset-3">
    <h3><?php echo isset($_GET['edit']) ? 'Edit Staff' : 'Create New Staff'; ?></h3>
    <form action="staffs.php" method="post">
      <div class="form-group">
        <label>Staff ID:</label>
        <input name="sid" type="text" class="form-control" required
          value="<?php echo isset($editrow['fld_staff_id']) ? $editrow['fld_staff_id'] : ''; ?>"
          <?php echo isset($_GET['edit']) ? 'readonly' : ''; ?>>
      </div>
      <div class="form-group">
        <label>First Name:</label>
        <input name="fname" type="text" class="form-control" required
          value="<?php echo isset($editrow['fld_staff_fname']) ? $editrow['fld_staff_fname'] : ''; ?>">
      </div>
      <div class="form-group">
        <label>Last Name:</label>
        <input name="lname" type="text" class="form-control" required
          value="<?php echo isset($editrow['fld_staff_lname']) ? $editrow['fld_staff_lname'] : ''; ?>">
      </div>
      <div class="form-group">
        <label>Gender:</label>
        <select name="gender" class="form-control" required>
          <option value="">Select Gender</option>
          <option value="Male" <?php echo (isset($editrow) && $editrow['fld_staff_gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
          <option value="Female" <?php echo (isset($editrow) && $editrow['fld_staff_gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
        </select>
      </div>
      <div class="form-group">
        <label>Phone Number:</label>
        <input name="phone" type="text" class="form-control" required
          value="<?php echo isset($editrow['fld_staff_phone_no']) ? $editrow['fld_staff_phone_no'] : ''; ?>">
      </div>
      <div class="form-group">
        <label>Email:</label>
        <input name="email" type="email" class="form-control" required
          value="<?php echo isset($editrow['fld_staff_email']) ? $editrow['fld_staff_email'] : ''; ?>">
      </div>

      <?php if (!isset($_GET['edit']) && $user_level == 'Admin'): ?>
      <div class="form-group">
        <label>Password:</label>
        <input name="password" type="password" class="form-control" required>
      </div>
      <div class="form-group">
        <label>User Level:</label>
        <select name="user_level" class="form-control">
          <option value="Normal Staff">Normal Staff</option>
          <option value="Supervisor">Supervisor</option>
          <option value="Admin">Admin</option>
        </select>
      </div>
      <?php endif; ?>

      <?php if (isset($_GET['edit']) && in_array($user_level, ['Supervisor', 'Admin'])): ?>
      <div class="form-group">
        <label>User Level:</label>
        <select name="user_level" class="form-control" required>
          <option value="Normal Staff" <?= ($editrow['user_level'] == 'Normal Staff') ? 'selected' : ''; ?>>Normal Staff</option>
          <option value="Supervisor" <?= ($editrow['user_level'] == 'Supervisor') ? 'selected' : ''; ?>>Supervisor</option>
          <option value="Admin" <?= ($editrow['user_level'] == 'Admin') ? 'selected' : ''; ?>>Admin</option>
        </select>
      </div>
      <?php endif; ?>

      <div class="form-group">
        <?php if (isset($_GET['edit'])): ?>
          <input type="hidden" name="oldsid" value="<?php echo $editrow['fld_staff_id']; ?>">
          <button type="submit" name="update" class="btn btn-warning">
            <span class="glyphicon glyphicon-pencil"></span> Update
          </button>
        <?php elseif ($user_level == 'Admin'): ?>
          <button type="submit" name="create" class="btn btn-success">
            <span class="glyphicon glyphicon-plus"></span> Create Staff
          </button>
        <?php endif; ?>
        <button type="reset" class="btn btn-default">Clear</button>
      </div>
    </form>
  </div>
</div>

  <?php endif; ?>

  <!-- Staff Table -->
  <div class="row" style="margin-top: 40px;">
    <div class="col-md-8 col-md-offset-2">
      <h3>Staffs List</h3>
      <?php
      $per_page = 5;
      $page = isset($_GET["page"]) ? $_GET["page"] : 1;
      $start_from = ($page - 1) * $per_page;

      try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $stmt = $conn->prepare("SELECT * FROM tbl_staffs_a201648_pt2 ORDER BY fld_staff_id ASC LIMIT $start_from, $per_page");
        $stmt->execute();
        $staffs = $stmt->fetchAll();
      } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
      }
      ?>
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>Staff ID</th>
            <th>Name</th>
            <th>Gender</th>
            <th>Phone</th>
            <th>Email</th>
            <th>User Level</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($staffs as $s): ?>
          <tr>
            <td><?php echo $s['fld_staff_id']; ?></td>
            <td><?php echo $s['fld_staff_fname'] . ' ' . $s['fld_staff_lname']; ?></td>
            <td><?php echo $s['fld_staff_gender']; ?></td>
            <td><?php echo $s['fld_staff_phone_no']; ?></td>
            <td><?php echo $s['fld_staff_email']; ?></td>
            <td><?php echo $s['user_level']; ?></td>
            <td>
              <?php if ($user_level == 'Admin' || $user_level == 'Supervisor'): ?>
                <a href="staffs.php?edit=<?php echo $s['fld_staff_id']; ?>" class="btn btn-success btn-xs">Edit</a>
              <?php endif; ?>
              <?php if ($user_level == 'Admin'): ?>
                <a href="staffs.php?delete=<?php echo $s['fld_staff_id']; ?>" onclick="return confirm('Delete this staff?');" class="btn btn-danger btn-xs">Delete</a>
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
          $stmt = $conn->prepare("SELECT COUNT(*) FROM tbl_staffs_a201648_pt2");
          $stmt->execute();
          $total_records = $stmt->fetchColumn();
          $total_pages = ceil($total_records / $per_page);

          for ($i = 1; $i <= $total_pages; $i++) {
            echo ($i == $page)
              ? "<li class='active'><a href='staffs.php?page=$i'>$i</a></li>"
              : "<li><a href='staffs.php?page=$i'>$i</a></li>";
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
