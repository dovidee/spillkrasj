<?php 
$sidetittel = 'Tickets | SpillKrasj';
require __DIR__ . '/includes/header.php'; 
require __DIR__ . '/includes/tickets-data.php';
require __DIR__ . '/includes/funksjoner.php';
?>

<?php foreach ($tickets as $ticket): ?>
    <div class="innboks-melding">
        <h3><b>Ticket ID</b>: <?= escape($ticket["id"]) ?></h3>
        <h4><b>Tittel</b>: <?= escape($ticket["tittel"]) ?></h4>
        <p><b>Beskrivelse</b>: <?= escape($ticket["beskrivelse"]) ?></p>
    </div>
    <hr>
<?php endforeach; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>