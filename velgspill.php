<?php
// Velg favorittspill. Vises rett etter registrering, og fra "Endre spill" på profilen.
// Bare spillene i includes/data/spill-data.php kan velges, ingen fritekst. GTA 6 vises, men avvises.
// Bare PHP her. HTML-en ligger i visning/sider/velgspill.php.
require_once __DIR__ . '/includes/oppsett.php';
require __DIR__ . '/includes/krev-innlogging.php';

$sidetittel = 'Velg spill | SpillKrasj';
$aktivSide = 'profil';

$feil = [];
$toast = null;
$valgte = brukerensSpillIder();

// Minst ett spill er påkrevd, så det finnes ingen "Hopp over".
// Har brukeren allerede spill (kommer fra profilen), kan de avbryte og beholde dem.
$kanAvbryte = !empty($valgte);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $innsendt = [];
    if (isset($_POST['spill']) && is_array($_POST['spill'])) {
        $innsendt = $_POST['spill'];
    }
    $valgte = gyldigeSpillIder($innsendt);

    // Boksen for GTA 6 er låst i HTML-en, men forespørselen kan endres, så vi sjekker her også.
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
