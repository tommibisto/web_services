<?php
// index.php — homepage pubblica
?>
<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>La Trattoria – Ristorante</title>
<link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="public-page">
<header class="site-header">
  <h1>🍽️ La Trattoria</h1>
  <nav>
    <a href="/">Home</a>
    <a href="/prenota.php">Prenota un tavolo</a>
    <a href="/cancella.php">Cancella Prenotazione</a>
  </nav>
</header>
<main class="container">
  <h2>Benvenuto a La Trattoria</h2>
  <p style="margin-bottom:1.5rem">Cucina tradizionale italiana in un'atmosfera accogliente.</p>
  <a href="/prenota.php" class="btn btn-primary">Prenota ora il tuo tavolo</a>
</main>
<footer><p>&copy; <?= date('Y') ?> La Trattoria S.R.L.</p></footer>
</body>
</html>
