<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include_once 'database.php';

$user_level = isset($_SESSION['user_level']) ? $_SESSION['user_level'] : '';

// Establish database connection
try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
  die("Connection failed: " . $e->getMessage());
}

// CREATE (Admin only)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['create'])) {
  if ($user_level !== 'Admin') {
    echo "<script>alert('You do not have the rights to perform this action.'); window.location.href='staffs.php';</script>";
    exit();
  }

  try {
    $sid = $_POST['sid'];
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $gender = $_POST['gender'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $password = sha1($_POST['password']);
    $level = $_POST['user_level'];

    // Check for duplicate ID
    $check = $conn->prepare("SELECT COUNT(*) FROM tbl_staffs_a201648_pt2 WHERE fld_staff_id = ?");
    $check->execute(array($sid));
    if ($check->fetchColumn() > 0) {
      echo "<script>alert('Staff ID already exists.'); window.history.back();</script>";
      exit();
    }

    $stmt = $conn->prepare("INSERT INTO tbl_staffs_a201648_pt2
      (fld_staff_id, fld_staff_fname, fld_staff_lname, fld_staff_gender, fld_staff_phone_no, fld_staff_email, password_hash, user_level)
      VALUES (:sid, :fname, :lname, :gender, :phone, :email, :password, :user_level)");

    $stmt->bindParam(':sid', $sid);
    $stmt->bindParam(':fname', $fname);
    $stmt->bindParam(':lname', $lname);
    $stmt->bindParam(':gender', $gender);
    $stmt->bindParam(':phone', $phone);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $password);
    $stmt->bindParam(':user_level', $level);
    $stmt->execute();

    $_SESSION['success'] = "New staff added successfully!";
    header("Location: staffs.php");
    exit();

  } catch (PDOException $e) {
    echo "<script>alert('Insert failed: " . $e->getMessage() . "'); window.history.back();</script>";
    exit();
  }
}

// UPDATE (Supervisor or Admin)
if (isset($_POST['update'])) {
  if (!in_array($user_level, array('Supervisor', 'Admin'))) {
    echo "<script>alert('You do not have the rights to perform this action.'); window.location.href='staffs.php';</script>";
    exit();
  }

  try {
    $sid = $_POST['sid'];
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $gender = $_POST['gender'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $oldsid = $_POST['oldsid'];
    $level = $_POST['user_level'];

    $stmt = $conn->prepare("UPDATE tbl_staffs_a201648_pt2 SET
      fld_staff_id = :sid,
      fld_staff_fname = :fname,
      fld_staff_lname = :lname,
      fld_staff_gender = :gender,
      fld_staff_phone_no = :phone,
      fld_staff_email = :email,
      user_level = :user_level
      WHERE fld_staff_id = :oldsid");

    $stmt->bindParam(':sid', $sid);
    $stmt->bindParam(':fname', $fname);
    $stmt->bindParam(':lname', $lname);
    $stmt->bindParam(':gender', $gender);
    $stmt->bindParam(':phone', $phone);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':user_level', $level);
    $stmt->bindParam(':oldsid', $oldsid);
    $stmt->execute();

    $_SESSION['success'] = "Staff record updated successfully!";
    header("Location: staffs.php");
    exit();

  } catch (PDOException $e) {
    echo "<script>alert('Update failed: " . $e->getMessage() . "'); window.history.back();</script>";
    exit();
  }
}


// DELETE (Admin only)
if (isset($_GET['delete'])) {
  if ($user_level !== 'Admin') {
    echo "<script>alert('You do not have the rights to perform this action.'); window.location.href='staffs.php';</script>";
    exit();
  }

  try {
    $sid = $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM tbl_staffs_a201648_pt2 WHERE fld_staff_id = :sid");
    $stmt->bindParam(':sid', $sid);
    $stmt->execute();

    $_SESSION['success'] = "Staff record deleted.";
    header("Location: staffs.php");
    exit();

  } catch (PDOException $e) {
    echo "<script>alert('Delete failed: " . $e->getMessage() . "'); window.history.back();</script>";
    exit();
  }
}

// EDIT (Supervisor or Admin)
if (isset($_GET['edit'])) {
  if (!in_array($user_level, array('Supervisor', 'Admin'))) {
    echo "<script>alert('You do not have the rights to edit staff.'); window.location.href='staffs.php';</script>";
    exit();
  }

  try {
    $sid = $_GET['edit'];

    $stmt = $conn->prepare("SELECT * FROM tbl_staffs_a201648_pt2 WHERE fld_staff_id = :sid");
    $stmt->bindParam(':sid', $sid);
    $stmt->execute();
    $editrow = $stmt->fetch(PDO::FETCH_ASSOC);

  } catch (PDOException $e) {
    echo "<script>alert('Failed to load record: " . $e->getMessage() . "'); window.history.back();</script>";
    exit();
  }
}
?>
