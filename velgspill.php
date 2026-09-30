<?php
// Velg favorittspill. Vises rett etter registrering, og fra "Endre spill" på profilen.
// Bare spillene i src/data/spill-data.php kan velges, ingen fritekst. GTA 6 vises, men avvises.
// Bare PHP her. HTML-en ligger i views/sider/velgspill.php.
require_once __DIR__ . '/src/oppsett.php';
require __DIR__ . '/src/krev-innlogging.php';

$sidetittel = 'Velg spill | SpillKrasj';
$aktivSide = 'profil';

$feil = [];
$toast = null;
$valgte = hentSpillIder();

// Minst ett spill er påkrevd, så det finnes ingen "Hopp over".
// Har brukeren allerede spill (kommer fra profilen), kan de avbryte og beholde dem.
$kanAvbryte = !empty($valgte);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $innsendt = $_POST['spill'] ?? [];
    $innsendt = is_array($innsendt) ? $innsendt : [];
    $valgte = gyldigeSpillIder($innsendt);

    // Boksen for GTA 6 er låst i HTML-en, men forespørselen kan endres, så vi sjekker her også.
    foreach (ikkeUtgitteSpill($innsendt) as $navn) {
        $feil[] = $navn . ' er ikke utgitt ennå og kan ikke velges.';
    }
    if (empty($valgte)) {
        $feil[] = 'Velg minst ett spill.';
    }

    if (empty($feil)) {
        if (lagreSpillIder($valgte)) {
            header('Location: profil.php?spill=lagret');
            exit;
        }
        $feil[] = 'Serveren er opptatt akkurat nå. Prøv igjen om et øyeblikk.';
    }
    $toast = toast('Ikke lagret', 'Se feilmeldingen over spillene.', 'feil');
}

require __DIR__ . '/views/layout/header.php';
require __DIR__ . '/views/sider/velgspill.php';
require __DIR__ . '/views/layout/footer.php';
