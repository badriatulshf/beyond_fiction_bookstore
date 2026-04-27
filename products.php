<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_SESSION['user_level'])) {
  header("Location: login.php");
  exit();
}
$user_level = $_SESSION['user_level'];
include_once 'products_crud.php';
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>BFB Store Ordering System : Products</title>
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap.min.css">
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

  h3, .panel-heading strong {
    font-family: 'Montserrat', sans-serif;
    color: var(--pink-deep);
    font-weight: 700;
  }

  .panel {
    border-color: var(--pink-accent);
  }

  .panel-heading {
    background-color: var(--pink-accent);
    color: white;
    font-weight: 600;
  }

  .form-control {
    border-color: var(--pink-accent);
    border-radius: 6px;
    box-shadow: none;
  }

  .btn-default,
  .btn-danger {
    border-radius: 6px;
    font-weight: 500;
  }

  .btn-default {
    border-color: var(--pink-accent);
    color: var(--pink-deep);
  }

  .btn-default:hover {
    background-color: var(--pink-soft);
  }

  .btn-danger {
    background-color: var(--pink-deep);
    border-color: var(--pink-deep);
  }

  .btn-primary {
    background-color: var(--pink-accent);
    border-color: var(--pink-accent);
    font-weight: 600;
  }

  .btn-primary:hover {
    background-color: var(--pink-deep);
    border-color: var(--pink-deep);
  }

  .alert-success {
    background-color: var(--pink-soft);
    border-color: var(--pink-accent);
    color: var(--pink-deep);
    font-weight: 500;
  }

  .table th {
    background-color: var(--pink-accent);
    color: white;
  }

  .table-striped > tbody > tr:nth-of-type(odd) {
    background-color: var(--pink-soft);
  }
</style>

</head>
<body>

<?php include_once 'nav_bar.php'; ?>

<div class="container-fluid">
  <?php if (in_array($user_level, array('Supervisor', 'Admin'))) { ?>
  <div class="row">
    <div class="col-xs-12 col-sm-8 col-sm-offset-2 col-md-6 col-md-offset-3">
      <div class="page-header">
        <h2><?php echo isset($_GET['edit']) ? 'Edit Product' : 'Create New Product'; ?></h2>
      </div>
      <form action="products.php" method="post" class="form-horizontal">
        <?php
        function inputGroup($label, $name, $type = "text") {
          global $editrow;
          $value = '';
          if ($name === 'pid') {
            $value = isset($editrow['fld_productID']) ? $editrow['fld_productID'] : '';
          } else {
            $key = 'fld_' . $name;
            $value = isset($editrow[$key]) ? $editrow[$key] : '';
          }

          $placeholders = array(
            'pid' => 'e.g. NF101',
            'name' => 'Book Name',
            'price' => 'Product Price',
            'publisher' => 'Publisher Name',
            'author' => 'Author Name',
            'page_no' => 'Number Of Pages',
            'quantity' => 'Quantity'
          );

          $placeholder = isset($placeholders[$name]) ? $placeholders[$name] : '';
          $min = ($name === 'quantity') ? 'min="1"' : '';
          $oninput = ($name === 'quantity') ? 'oninput="checkQuantity(this)"' : '';
          $step = ($name === 'price') ? 'step="0.01"' : '';

          echo "<div class='form-group'>
                  <label for='$name' class='col-sm-3 control-label'>" . ucwords(str_replace("_", " ", $label)) . "</label>
                  <div class='col-sm-9'>
                    <input name='$name' type='$type' class='form-control' id='$name' value='" . htmlspecialchars($value) . "' placeholder='$placeholder' required $min $oninput $step>
                  </div>
                </div>";
        }

        inputGroup('Product ID', 'pid');
        inputGroup('Name', 'name');
        inputGroup('Price', 'price', 'number');
        inputGroup('Publisher', 'publisher');
        inputGroup('Author', 'author');
        inputGroup('Page No', 'page_no');
        inputGroup('Quantity', 'quantity', 'number');
        ?>
        <div class="form-group">
          <div class="col-sm-offset-3 col-sm-9">
            <?php if (isset($_GET['edit'])) { ?>
              <input type="hidden" name="oldpid" value="<?php echo $editrow['fld_productID']; ?>">
              <button type="submit" name="update" class="btn btn-default">
                <span class="glyphicon glyphicon-pencil"></span> Update
              </button>
            <?php } else { ?>
              <button type="submit" name="create" class="btn btn-default">
                <span class="glyphicon glyphicon-plus"></span> Create
              </button>
            <?php } ?>
            <button type="reset" class="btn btn-default">
              <span class="glyphicon glyphicon-erase"></span> Clear
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>
  <?php } ?>

  <div class="page-header"><h2>Products List</h2></div>

  <div class="row" style="margin-bottom: 10px;">
    <div class="col-sm-6" id="custom-length-menu"></div>
    <div class="col-sm-6 text-right" id="custom-buttons"></div>
  </div>

  <table id="productsTable" class="table table-striped table-bordered">
    <thead>
      <tr>
        <th>Product ID</th>
        <th>Name</th>
        <th>Price</th>
        <th>Publisher</th>
        <th>Author</th>
        <th>Page No</th>
        <th>Quantity</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
    <?php
    try {
      $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
      $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
      $stmt = $conn->prepare("SELECT * FROM tbl_products_a201648_pt2");
      $stmt->execute();
      $result = $stmt->fetchAll();
    } catch (PDOException $e) {
      echo "Error: " . $e->getMessage();
    }

    foreach ($result as $row) {
      echo "<tr>
        <td>" . htmlspecialchars($row['fld_productID']) . "</td>
        <td>" . htmlspecialchars($row['fld_name']) . "</td>
        <td>" . number_format($row['fld_price'], 2) . "</td>
        <td>" . htmlspecialchars($row['fld_publisher']) . "</td>
        <td>" . htmlspecialchars($row['fld_author']) . "</td>
        <td>" . htmlspecialchars($row['fld_page_no']) . "</td>
        <td>" . htmlspecialchars($row['fld_quantity']) . "</td>
        <td>
          <a href='products_details.php?pid=" . urlencode($row['fld_productID']) . "' class='btn btn-warning btn-xs'>Details</a>";
      if (in_array($user_level, array('Supervisor', 'Admin'))) {
        echo "
          <a href='products.php?edit=" . urlencode($row['fld_productID']) . "' class='btn btn-success btn-xs'>Edit</a>
          <a href='products.php?delete=" . urlencode($row['fld_productID']) . "' onclick='return confirm(\"Are you sure to delete?\");' class='btn btn-danger btn-xs'>Delete</a>";
      }
      echo "</td></tr>";
    }
    ?>
    </tbody>
  </table>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<script>
function checkQuantity(input) {
  input.setCustomValidity((parseInt(input.value) <= 0) ? "Quantity cannot be zero or less." : "");
}

$(document).ready(function () {
  var table = $('#productsTable').DataTable({
    dom: 'Blfrtip',
    buttons: ['excelHtml5'],
    pageLength: 5,
    lengthMenu: [[5, 10, 20, 30, -1], [5, 10, 20, 30, 'All']],
    order: [[1, 'asc']],
    columnDefs: [{ targets: 2, searchable: false }],
    language: { lengthMenu: "Show _MENU_ entries" }
  });

  table.buttons().container().appendTo('#custom-buttons');
  $('#productsTable_length').appendTo('#custom-length-menu');
});
</script>

</body>
</html>
