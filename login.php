<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once 'database.php';

$error = "";

// Enable error reporting (for debugging)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Handle login
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $hashed_password = sha1($password);

    $stmt = $conn->prepare("SELECT fld_staff_id, fld_staff_fname, password_hash, user_level 
                            FROM tbl_staffs_a201648_pt2 
                            WHERE fld_staff_email = ? AND password_hash = ?");
    $stmt->execute([$email, $hashed_password]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $_SESSION['user_id'] = $user['fld_staff_id'];
        $_SESSION['user_level'] = $user['user_level'];
        $_SESSION['staff_name'] = $user['fld_staff_fname'];
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - BFB Store Ordering System</title>
  <link href="css/bootstrap.min.css" rel="stylesheet">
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
      margin: 0;
      padding-top: 60px;
      color: var(--pink-deep);
    }

    h2 {
      font-family: 'Montserrat', sans-serif;
      color: var(--pink-deep);
      margin-bottom: 30px;
    }

    .panel {
      background-color: var(--pink-soft);
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
      border: 1px solid var(--pink-accent);
    }

    .form-control {
      border: 1px solid var(--pink-accent);
      border-radius: 6px;
      box-shadow: none;
    }

    .btn-success {
      background-color: var(--pink-accent);
      border-color: var(--pink-accent);
      font-weight: 500;
    }

    .btn-success:hover {
      background-color: var(--pink-deep);
      border-color: var(--pink-deep);
    }

    .alert {
      font-weight: 500;
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="row">
      <div class="col-md-4 col-md-offset-4">
        <div class="panel">
          <h2 class="text-center">Staff Login</h2>

          <?php if (isset($_GET['logout']) && $_GET['logout'] === 'success'): ?>
            <div class="alert alert-success text-center">You have been successfully logged out.</div>
          <?php endif; ?>

          <?php if (!empty($error)): ?>
            <div class="alert alert-danger text-center"><?= $error; ?></div>
          <?php endif; ?>

          <form action="login.php" method="post">
            <h5 class="text-center">Welcome To Beyond Fiction Book Store System!</h5>
            <div class="form-group">
              <label>Email:</label>
              <input type="email" name="email" class="form-control" required autofocus>
            </div>
            <div class="form-group">
              <label>Password:</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" name="login" class="btn btn-success btn-block">Login</button>
          </form>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
