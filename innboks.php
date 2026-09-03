<?php
$innboks = [
    [
        "fra" => "Admin",
        "emne" => "Velkommen til SpillKrasj!",
        "melding" => "Hei! Vi er glade for å ha deg her. Hvis du har noen spørsmål, ikke nøl med å kontakte oss."
    ],
    [
        "fra" => "Support",
        "emne" => "Oppdatering av systemet",
        "melding" => "Vi vil informere deg om at vi vil utføre vedlikehold på systemet i morgen fra kl. 02:00 til 04:00. Systemet vil være utilgjengelig i denne perioden."
    ],
    [
        "fra" => "Admin",
        "emne" => "Nye funksjoner tilgjengelig!",
        "melding" => "Vi har lagt til nye funksjoner i systemet. Sjekk dem ut og gi oss tilbakemelding!"
    ]
];
for ($i = 0; $i < count($innboks); $i++) {
    echo "<div class='innboks-melding'>";
    echo "<h3>Fra: " . $innboks[$i]["fra"] . "</h3>";
    echo "<h4>Emne: " . $innboks[$i]["emne"] . "</h4>";
    echo "<p>" . $innboks[$i]["melding"] . "</p>";
    echo "</div><hr>";
}
?>
<a href="index.php">Tilbake til forsiden</a>