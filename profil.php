<?php
$sidetittel = 'Profil | SpillKrasj';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/funksjoner.php';
$username = "Guest";
?>

<p>Velkommen, <?= escape($username) ?>!</p>

<?php 
require __DIR__ . '/includes/footer.php'; 
?>