<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include_once 'database.php';

$user_level = isset($_SESSION['user_level']) ? strtolower($_SESSION['user_level']) : '';

// --- CREATE (All roles can create) ---
if (isset($_POST['create'])) {
  try {
    $oid = uniqid('O', true);
    $odate = date('Y-m-d');
    $sid = $_POST['sid'];
    $cid = $_POST['cid'];

    $stmt = $conn->prepare("INSERT INTO tbl_orders_a201648 (fld_order_num, fld_order_date, fld_staff_num, fld_customer_num) 
                            VALUES (:oid, :odate, :sid, :cid)");
    $stmt->bindParam(':oid', $oid);
    $stmt->bindParam(':odate', $odate);
    $stmt->bindParam(':sid', $sid);
    $stmt->bindParam(':cid', $cid);
    $stmt->execute();

    $_SESSION['success'] = "Order created successfully.";
    header("Location: orders.php");
    exit();
  } catch (PDOException $e) {
    echo "<script>alert('Create failed: " . $e->getMessage() . "'); window.history.back();</script>";
    exit();
  }
}

// --- UPDATE (Supervisor & Admin only) ---
if (isset($_POST['update'])) {
  if (!in_array($user_level, array('supervisor', 'admin'))) {
    echo "<script>alert('Access denied: You cannot update orders.'); window.location.href='orders.php';</script>";
    exit();
  }

  try {
    $oid = $_POST['oid'];
    $sid = $_POST['sid'];
    $cid = $_POST['cid'];

    $stmt = $conn->prepare("UPDATE tbl_orders_a201648 
                            SET fld_staff_num = :sid, fld_customer_num = :cid 
                            WHERE fld_order_num = :oid");
    $stmt->bindParam(':oid', $oid);
    $stmt->bindParam(':sid', $sid);
    $stmt->bindParam(':cid', $cid);
    $stmt->execute();

    $_SESSION['success'] = "Order updated successfully.";
    header("Location: orders.php");
    exit();
  } catch (PDOException $e) {
    echo "<script>alert('Update failed: " . $e->getMessage() . "'); window.history.back();</script>";
    exit();
  }
}

// --- DELETE (Supervisor & Admin only) ---
if (isset($_GET['delete'])) {
  if (!in_array($user_level, array('supervisor', 'admin'))) {
    echo "<script>alert('Access denied: You cannot delete orders.'); window.location.href='orders.php';</script>";
    exit();
  }

  try {
    $oid = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM tbl_orders_a201648 WHERE fld_order_num = :oid");
    $stmt->bindParam(':oid', $oid);
    $stmt->execute();

    $_SESSION['success'] = "Order deleted.";
    header("Location: orders.php");
    exit();
  } catch (PDOException $e) {
    echo "<script>alert('Delete failed: " . $e->getMessage() . "'); window.history.back();</script>";
    exit();
  }
}

// --- EDIT (Supervisor & Admin only) ---
if (isset($_GET['edit'])) {
  if (!in_array($user_level, array('supervisor', 'admin'))) {
    echo "<script>alert('Access denied: You cannot edit orders.'); window.location.href='orders.php';</script>";
    exit();
  }

  try {
    $oid = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM tbl_orders_a201648 WHERE fld_order_num = :oid");
    $stmt->bindParam(':oid', $oid);
    $stmt->execute();
    $editrow = $stmt->fetch(PDO::FETCH_ASSOC);
  } catch (PDOException $e) {
    echo "<script>alert('Failed to load order: " . $e->getMessage() . "'); window.history.back();</script>";
    exit();
  }
}
?>
