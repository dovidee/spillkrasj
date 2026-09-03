<?php 
$sidetittel = 'Innboks | SpillKrasj';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/funksjoner.php'; 
require __DIR__ . '/includes/innboks-data.php'; 
?>

<?php foreach ($innboks as $varslinger): ?>
    <div class="innboks-melding">
        <h3><b>Fra</b>: <?= escape($varslinger["fra"]) ?></h3>
        <h4><b>Emne</b>: <?= escape($varslinger["emne"]) ?></h4>
        <p><b>Melding</b>: <?= escape($varslinger["melding"]) ?></p>
    </div>
    <hr>
<?php endforeach; ?>

<?php 
require __DIR__ . '/includes/footer.php'; 
?>