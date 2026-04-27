<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once 'database.php';

$user_level = isset($_SESSION['user_level']) ? strtolower($_SESSION['user_level']) : '';

try {
  // CREATE
  if (isset($_POST['addproduct'])) {
    $stmt = $conn->prepare("INSERT INTO tbl_orders_details_a201648 (
      fld_order_detail_num, fld_order_num, fld_product_num, fld_order_detail_quantity
    ) VALUES (:did, :oid, :pid, :quantity)");

    $did = uniqid('D', true);
    $oid = $_POST['oid'];
    $pid = $_POST['pid'];
    $quantity = $_POST['quantity'];

    $stmt->bindParam(':did', $did);
    $stmt->bindParam(':oid', $oid);
    $stmt->bindParam(':pid', $pid);
    $stmt->bindParam(':quantity', $quantity, PDO::PARAM_INT);
    $stmt->execute();

    $_SESSION['success'] = "Product added to the order.";
    header("Location: orders_details.php?oid=" . $oid);
    exit();
  }

  // DELETE
  if (isset($_GET['delete'])) {
    $did = $_GET['delete'];
    $oid = $_GET['oid'];

    $stmt = $conn->prepare("DELETE FROM tbl_orders_details_a201648 WHERE fld_order_detail_num = :did");
    $stmt->bindParam(':did', $did);
    $stmt->execute();

    $_SESSION['success'] = "Product removed from the order.";
    header("Location: orders_details.php?oid=" . $oid);
    exit();
  }

} catch (PDOException $e) {
  echo "<script>alert('Error: " . $e->getMessage() . "'); window.history.back();</script>";
  exit();
}
?>
