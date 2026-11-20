<?php
$errorStatus = http_response_code();
$siteRoot = rtrim(dirname($_SERVER["SCRIPT_NAME"]), "/\\") . "/";
$errorTitle = "Noe gikk galt";
$errorText = "Noe krasjet på serveren. Prøv igjen om litt.";

if (!in_array($errorStatus, [403, 404, 429], true)) {
    $errorStatus = 500;
}

if ($errorStatus === 404) {
    $errorTitle = "Sporet er kaldt";
    $errorText = "Siden du leter etter finnes ikke, eller den har flyttet.";
}

if ($errorStatus === 403) {
    $errorTitle = "Stopp";
    $errorText = "Skjemaet er utløpt eller kom fra en annen side. Gå "
        . "tilbake, last siden på nytt og prøv igjen.";
}

if ($errorStatus === 429) {
    $errorTitle = "For fort";
    $errorText = "Skjemaet ble sendt for raskt. Gå tilbake, last siden på "
        . "nytt og prøv igjen.";
}
?>
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href="<?= htmlspecialchars($siteRoot, ENT_QUOTES, "UTF-8") ?>">
    <title><?= htmlspecialchars($errorTitle, ENT_QUOTES, "UTF-8") ?> | SpillKrasj</title>
    <link rel="icon" href="frontend/mascot.svg" type="image/svg+xml">
    <link rel="stylesheet" href="frontend/css/app.css">
    <link rel="stylesheet" href="frontend/css/error-page.css">
</head>
<body class="feilside">
  <main class="feilside-innhold">
    <?php if ($errorStatus === 404): ?>
      <?php require __DIR__ . "/error-404.inc.php"; ?>
    <?php elseif ($errorStatus === 403): ?>
      <?php require __DIR__ . "/error-403.inc.php"; ?>
    <?php elseif ($errorStatus === 429): ?>
      <?php require __DIR__ . "/error-429.inc.php"; ?>
    <?php else: ?>
      <?php require __DIR__ . "/error-500.inc.php"; ?>
    <?php endif; ?>

    <div class="feilside-tekst">
      <p class="feilside-kode"><?= $errorStatus ?></p>
      <h1><?= htmlspecialchars($errorTitle, ENT_QUOTES, "UTF-8") ?></h1>
      <p class="dempet"><?= htmlspecialchars($errorText, ENT_QUOTES, "UTF-8") ?></p>
      <a href="home.php" class="knapp-hoved">Til hovedsiden</a>
      <?php if (!empty($debugDetails)): ?>
        <pre class="feilside-detaljer"><?= htmlspecialchars($debugDetails, ENT_QUOTES, "UTF-8") ?></pre>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>
