<?php
require_once __DIR__ . '/includes/oppsett.php';

$sidetittel = 'Takk | SpillKrasj';
$aktivSide = 'kontakt';

if (!isset($_SESSION['sisteHenvendelse'])) {
    header('Location: kontaktoss.php');
    exit;
}

$emne = $_SESSION['sisteHenvendelse'];
$tilbake = $loggetinn ? 'index.php' : 'login.php';
$toast = toast('Melding sendt', 'Vi har mottatt henvendelsen din.');

require __DIR__ . '/visning/header.php';
require __DIR__ . '/visning/sider/godkjentskjema.php';
require __DIR__ . '/visning/footer.php';
