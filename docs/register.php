<?php
declare(strict_types=1);

require_once 'classes/Database.php';
require_once 'classes/User.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    try {

        if (
            !isset($_POST["username"]) ||
            !isset($_POST["email"]) ||
            !isset($_POST["password"]) ||
            !isset($_POST["password_again"])
        ) {
            throw new Exception("Missing required fields");
        }

        $db = Database::getInstance();
        $user = new User($db);

        $user->createUser(
            $_POST["username"],
            $_POST["email"],
            $_POST["password"],
            $_POST["password_again"]
        );

        $registerOk = "Registration successful";

    } catch (PDOException $e) {

        if ($e->getCode() === '23000') {
            $error = 'Email už existuje';
        } else {
            $error = 'Nastala chyba při registraci';
        }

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
  <link rel="stylesheet" href="css/register.css" />
  <link rel="stylesheet" href="css/footer.css" />

  <script
    src="https://kit.fontawesome.com/9ab3f50bd2.js"
    crossorigin="anonymous"></script>
  <title>RaveTrack</title>

</head>

<body>
  <main>

    <?php require "assets/header.php" ?>

    <div class="register-form">
      <h1>New account</h1>
      <form action="" method="POST">
        <input type="text" name="username" placeholder="Username *" required><br>
        <input type="email" name="email" placeholder="Email *" required><br>
        <input type="password" name="password" placeholder="Password *" required><br>
        <input type="password" name="password_again" placeholder="Repeat Password *" required><br>

        <p class="result">
          <?php
          if (isset($error)) echo '<span class="error-message">' . $error . '</span>';
          if (isset($registerOk)) echo '<span class="success-message">' . $registerOk . '</span>';
          ?>
        </p>

        <button type="submit" class="btn-register">Create Account</button>
      </form>
      <a href="sigh-in.php"><button class="btn-sign-in">Already have account ?</button></a>
    </div>
  </main>

  <?php require "assets/footer.php" ?>

</body>

</html>