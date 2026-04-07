<?php
$pageTitle = "Kitojek — Break Into Heavy Equipment Sales";
$pageDesc = "Build a Career with Bigger Deal Values. Workshop intensif untuk para sales profesional yang ingin masuk industri alat berat.";
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="<?= $pageDesc ?>">
  <title><?= $pageTitle ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/style.css?v=2">
</head>
<body>
  <?php include 'components/navbar.php'; ?>
  <main>
    <?php include 'components/hero.php'; ?>
    <?php include 'components/sales-numbers.php'; ?>
    <?php include 'components/social-proof.php'; ?>
    <?php include 'components/problem.php'; ?>
    <?php include 'components/solution.php'; ?>
    <?php include 'components/benefits.php'; ?>
    <?php include 'components/speakers.php'; ?>
    <?php include 'components/event-detail.php'; ?>
    <?php include 'components/pricing.php'; ?>
    <?php include 'components/faq.php'; ?>
  </main>
  <?php include 'components/footer.php'; ?>
  <script src="assets/js/main.js"></script>
</body>
</html>