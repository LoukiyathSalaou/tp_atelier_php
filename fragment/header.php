<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Programme des ateliers</title></head>
<body>
<header>
  <a href="<?= BASE_URL ?>/index.php">Programme</a>
  <nav>
    <a href="<?= BASE_URL ?>/index.php">Tous les jours</a>
    <?php for ($jour = 1; $jour <= 2; $jour++): ?>
      <a href="<?= BASE_URL ?>/index.php?jour=<?= $jour ?>">Jour <?= $jour ?></a>
    <?php endfor; ?>
  </nav>
</header>
<main>