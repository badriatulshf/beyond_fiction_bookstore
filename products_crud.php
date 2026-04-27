<?php
include_once 'database.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user_level = isset($_SESSION['user_level']) ? $_SESSION['user_level'] : '';

try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  // Create
  if (isset($_POST['create'])) {
    if (!in_array($user_level, array('Supervisor', 'Admin'))) {
      die("Access denied: You are not allowed to create products.");
    }

    $quantity = $_POST['quantity'];
    if ((int)$quantity <= 0) {
      die("<script>alert('Quantity cannot be zero or less.');window.history.back();</script>");
    }

    $stmt = $conn->prepare("INSERT INTO tbl_products_a201648_pt2 
      (fld_productID, fld_name, fld_price, fld_publisher, fld_author, fld_page_no, fld_quantity)
      VALUES (:pid, :name, :price, :publisher, :author, :page_no, :quantity)");

    $stmt->bindParam(':pid', $_POST['pid'], PDO::PARAM_STR);
    $stmt->bindParam(':name', $_POST['name'], PDO::PARAM_STR);
    $price = number_format((float)$_POST['price'], 2, '.', '');
    $stmt->bindParam(':price', $price, PDO::PARAM_STR);
    $stmt->bindParam(':publisher', $_POST['publisher'], PDO::PARAM_STR);
    $stmt->bindParam(':author', $_POST['author'], PDO::PARAM_STR);
    $stmt->bindParam(':page_no', $_POST['page_no'], PDO::PARAM_INT);
    $stmt->bindParam(':quantity', $quantity, PDO::PARAM_INT);
    $stmt->execute();

    if ($stmt->rowCount() === 0) {
      echo "<script>alert('No changes were made to this product.');</script>";
    }

    header("Location: products.php");
    exit();
  }

  // Update
  if (isset($_POST['update'])) {
    if (!in_array($user_level, array('Supervisor', 'Admin'))) {
      die("Access denied: You are not allowed to update products.");
    }

    $quantity = $_POST['quantity'];
    if ((int)$quantity <= 0) {
      die("<script>alert('Quantity cannot be zero or less.');window.history.back();</script>");
    }

    $stmt = $conn->prepare("UPDATE tbl_products_a201648_pt2 SET
      fld_productID = :pid,
      fld_name = :name,
      fld_price = :price,
      fld_publisher = :publisher,
      fld_author = :author,
      fld_page_no = :page_no,
      fld_quantity = :quantity
      WHERE fld_productID = :oldpid");

    $stmt->bindParam(':pid', $_POST['pid'], PDO::PARAM_STR);
    $stmt->bindParam(':name', $_POST['name'], PDO::PARAM_STR);
    $price = number_format((float)$_POST['price'], 2, '.', '');
    $stmt->bindParam(':price', $price, PDO::PARAM_STR);
    $stmt->bindParam(':publisher', $_POST['publisher'], PDO::PARAM_STR);
    $stmt->bindParam(':author', $_POST['author'], PDO::PARAM_STR);
    $stmt->bindParam(':page_no', $_POST['page_no'], PDO::PARAM_INT);
    $stmt->bindParam(':quantity', $quantity, PDO::PARAM_INT);
    $stmt->bindParam(':oldpid', $_POST['oldpid'], PDO::PARAM_STR);
    $stmt->execute();

    header("Location: products.php");
    exit();
  }

  // Delete
  if (isset($_GET['delete'])) {
    if (!in_array($user_level, array('Supervisor', 'Admin'))) {
      die("Access denied: You are not allowed to delete products.");
    }

    $stmt = $conn->prepare("DELETE FROM tbl_products_a201648_pt2 WHERE fld_productID = :pid");
    $stmt->bindParam(':pid', $_GET['delete'], PDO::PARAM_STR);
    $stmt->execute();

    header("Location: products.php");
    exit();
  }

  // Edit (populate form)
  if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM tbl_products_a201648_pt2 WHERE fld_productID = :pid");
    $stmt->bindParam(':pid', $_GET['edit'], PDO::PARAM_STR);
    $stmt->execute();
    $editrow = $stmt->fetch(PDO::FETCH_ASSOC);
  }

} catch (PDOException $e) {
  echo "Error: " . $e->getMessage();
}

$conn = null;
?>
