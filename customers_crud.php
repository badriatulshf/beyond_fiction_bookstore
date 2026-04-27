<?php

include_once 'database.php';

$conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Create
if (isset($_POST['create'])) {
  try {
    $stmt = $conn->prepare("INSERT INTO tbl_customers_a201648_pt2
      (fld_cust_id, fld_cust_fname, fld_cust_lname, fld_cust_gender, fld_cust_address, fld_cust_email, fld_cust_phone_no)
      VALUES (:cid, :fname, :lname, :gender, :address, :email, :phone)");

    $stmt->bindParam(':cid', $cid, PDO::PARAM_STR);
    $stmt->bindParam(':fname', $fname, PDO::PARAM_STR);
    $stmt->bindParam(':lname', $lname, PDO::PARAM_STR);
    $stmt->bindParam(':gender', $gender, PDO::PARAM_STR);
    $stmt->bindParam(':address', $address, PDO::PARAM_STR);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);

    $cid = $_POST['cid'];
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $stmt->execute();
  } catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
  }
}

// Update
if (isset($_POST['update'])) {
  try {
    $stmt = $conn->prepare("UPDATE tbl_customers_a201648_pt2 SET 
      fld_cust_id = :cid,
      fld_cust_fname = :fname,
      fld_cust_lname = :lname,
      fld_cust_gender = :gender,
      fld_cust_address = :address,
      fld_cust_email = :email,
      fld_cust_phone_no = :phone
      WHERE fld_cust_id = :oldcid");

    $stmt->bindParam(':cid', $cid, PDO::PARAM_STR);
    $stmt->bindParam(':fname', $fname, PDO::PARAM_STR);
    $stmt->bindParam(':lname', $lname, PDO::PARAM_STR);
    $stmt->bindParam(':gender', $gender, PDO::PARAM_STR);
    $stmt->bindParam(':address', $address, PDO::PARAM_STR);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
    $stmt->bindParam(':oldcid', $oldcid, PDO::PARAM_STR);

    $cid = $_POST['cid'];
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $oldcid = $_POST['oldcid'];

    $stmt->execute();

    header("Location: customers.php");
  } catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
  }
}

// Delete
if (isset($_GET['delete'])) {
  try {
    $stmt = $conn->prepare("DELETE FROM tbl_customers_a201648_pt2 WHERE fld_cust_id = :cid");

    $stmt->bindParam(':cid', $cid, PDO::PARAM_STR);
    $cid = $_GET['delete'];

    $stmt->execute();

    header("Location: customers.php");
  } catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
  }
}

// Edit
if (isset($_GET['edit'])) {
  try {
    $stmt = $conn->prepare("SELECT * FROM tbl_customers_a201648_pt2 WHERE fld_cust_id = :cid");

    $stmt->bindParam(':cid', $cid, PDO::PARAM_STR);
    $cid = $_GET['edit'];

    $stmt->execute();

    $editrow = $stmt->fetch(PDO::FETCH_ASSOC);
  } catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
  }
}

$conn = null;

?>
