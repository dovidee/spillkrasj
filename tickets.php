<?php
$tickets[] = [
    "id" => 1,
    "tittel" => "Rainbow Six Siege krasjer ved oppstart",
    "beskrivelse" => "Jeg har problemer med å starte Rainbow Six Siege. Spillet krasjer umiddelbart etter at jeg trykker på 'Start'. Jeg har prøvd å reinstallere spillet, men problemet vedvarer. Kan dere hjelpe meg med å løse dette problemet?",
    "status" => "Åpen",
    "opprettet" => "2024-06-01 10:30:00",
    "alvorlighetsgrad" => "Høy",
    "ulest" => true,
    "vedleggDMP" => [
        "RainbowSix.1234.dmp",
        "RainbowSix.5678.dmp"
    ],
    "vedleggBILDE" => [
        "screenshot1.png",
        "<img src=x onerror=alert(window.location='https://uia.no')>",
    ]
];
$json = json_encode($tickets, JSON_UNESCAPED_UNICODE);
$data = json_decode($json, true);
for ($i = 0; $i < count($data); $i++) {
    echo "<div class='innboks-melding'>";
    echo "<h3>Ticket ID: " . $data[$i]["id"] . "</h3>";
    echo "<h4>Tittel: " . $data[$i]["tittel"] . "</h4>";
    echo "<p>Beskrivelse: " . $data[$i]["beskrivelse"] . "</p>";
    echo "</div><hr>";
}
?>
<a href="index.php">Tilbake til forsiden</a>