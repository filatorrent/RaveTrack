<?php
declare(strict_types=1);

session_start();

require_once 'classes/Database.php';
require_once 'classes/User.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  try {
    if (!isset($_POST["email"]) || !isset($_POST["password"])) {
      throw new Exception("Please fill all fields");
    }

    $db = Database::getInstance();
    $userClass = new User($db);

    // autentizace
    $user = $userClass->loginUser($_POST["email"], $_POST["password"]);

    // uložíme do session
    $_SESSION['user_id'] = $user['id']; // uloží do sessionu IDčko uživatele

    header("Location: mainpage.php");
    exit;
 
  } catch (Exception $e) {
    $error = $e->getMessage();
  }
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="css/general.css" />
  <link rel="stylesheet" href="css/header.css" />
  <link rel="stylesheet" href="css/sign-in.css" />
  <link rel="stylesheet" href="css/footer.css" />

  <script
    src="https://kit.fontawesome.com/9ab3f50bd2.js"
    crossorigin="anonymous"></script>
  <title>RaveTrack</title>
</head>

<body>

  <?php require "assets/header.php" ?>

  <main>
    <div class="login-form">
      <h1>Login</h1>
      <form action="" method="POST">
        <input type="email" placeholder="Email *" name="email" required><br>
        <input type="password" placeholder="Password *" name="password" required><br>

        <p class="result">
          <?php
          if (isset($error)) echo '<span class="error-message">' . $error . '</span>';
          ?>
        </p>

        <button type="submit" class="btn-sigh-in">Sigh-in</button>
      </form>
      <a href="register.php"><button class="btn-register">Don't have account ? </button></a>
    </div>
  </main>

  <?php require "assets/footer.php" ?>

</body>

</html>