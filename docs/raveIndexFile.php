<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="css/general.css">
  <link rel="stylesheet" href="css/header.css">
  <link rel="stylesheet" href="css/index.css">
  <link rel="stylesheet" href="css/footer.css">

  <script src="https://kit.fontawesome.com/9ab3f50bd2.js" crossorigin="anonymous"></script>
  <title>RaveTrack</title>
</head>

<body>

  <header>

  <?php require "assets/header.php" ?>

  </header>

  <main>
    <section class="hero">
      <h1>RaveTrack</h1>
      <p class="subtitle">
        Tvůj digitální deník rave akcí
      </p>

      <div class="hero-buttons">
        <a href="register.php" class="btn primary">Začít trackovat</a>
        <a href="sigh-in.php" class="btn secondary">Přihlásit se</a>
      </div>
    </section>

    <section class="features">
      <div class="feature-card">
        <h3>📍 Akce</h3>
        <p>Ukládej party, kluby, festivaly a line-upy.</p>
      </div>

      <div class="feature-card">
        <h3>📊 Statistiky</h3>
        <p>Sleduj BPM, žánry a kolik nocí jsi prožil.</p>
      </div>

      <div class="feature-card">
        <h3>🖤 Historie</h3>
        <p>Vrať se ke svým rave zážitkům kdykoliv.</p>
      </div>

    </section>
  </main>

  <?php require "assets/footer.php" ?>

</body>

</html>