<?php
require_once __DIR__ . '/includes/oppsett.php';
require __DIR__ . '/includes/krev-innlogging.php';

$sidetittel = 'Velg spill | SpillKrasj';
$aktivSide = 'profil';

$feil = [];
$toast = null;
$valgte = brukerensSpillIder();

$kanAvbryte = !empty($valgte);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $innsendt = [];
    if (isset($_POST['spill']) && is_array($_POST['spill'])) {
        $innsendt = $_POST['spill'];
    }
    $valgte = gyldigeSpillIder($innsendt);

    foreach (ikkeUtgitteSpill($innsendt) as $navn) {
        $feil[] = $navn . ' er ikke utgitt ennå og kan ikke velges.';
    }
    if (empty($valgte)) {
        $feil[] = 'Velg minst ett spill.';
    }

    if (empty($feil)) {
        $_SESSION['spill'] = $valgte;
        header('Location: profil.php?spill=lagret');
        exit;
    }
    $toast = toast('Ikke lagret', 'Se feilmeldingen over spillene.', 'feil');
}

require __DIR__ . '/visning/header.php';
require __DIR__ . '/visning/sider/velgspill.php';
require __DIR__ . '/visning/footer.php';
