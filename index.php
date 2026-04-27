<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_level'])) {
  header("Location: login.php");
  exit();
}

$user_level = $_SESSION['user_level'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Navigation Page</title>

  <!-- Bootstrap CSS -->
  <link href="css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Poppins:wght@400;500&display=swap" rel="stylesheet">

  <style>
    :root {
      --color-main-bg: #fff8f9;
      --color-highlight-bg: #ffe9ec;
      --color-accent: #ffc5cd;
      --color-deep-pink: #cc4c68;
    }

    html, body {
      width: 100%;
      height: 100%;
      margin: 0;
      padding: 0;
      font-family: 'Poppins', sans-serif;
      background-color: var(--color-main-bg);
    }
    h1, h2, h3, h4, h5, h6 {
      font-family: 'Montserrat', sans-serif;
      color: var(--color-deep-pink);
    }

    .btn-custom {
      background-color: var(--color-accent);
      border: none;
      color: white;
      font-weight: 500;
      padding: 10px 20px;
      border-radius: 8px;
      transition: 0.3s;
    }

    .btn-custom:hover {
      background-color: var(--color-deep-pink);
    }
  </style>
</head>
<body>

  <?php include_once 'nav_bar.php'; ?>
  <div class="text-center" style="margin-top: 40px;">
  <img src="logo.png" alt="BFB Logo" style="max-width: 100%; height: auto;">
</div>


  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
</body>
</html>
