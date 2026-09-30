<?php
$sidetittel = 'Hovedside | SpillKrasj';
require_once __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/krev-innlogging.php';
require_once __DIR__ . '/includes/funksjoner.php';
require __DIR__ . '/includes/tickets-data.php';

require __DIR__ . '/includes/header.php';
?>

<div class="bg-white rounded-2xl border p-6 w-64">
    <p class="text-sm text-gray-600">Totalt antall tickets</p>
    <p class="text-4xl font-bold"><?= count($tickets) ?></p>
</div>

<?php
require __DIR__ . '/includes/footer.php';
?>
