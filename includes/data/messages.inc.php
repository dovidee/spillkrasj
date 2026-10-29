<?php
/**
 * Testmeldinger i innboksen til databasen kommer.
 *
 * @return array Meldingene, hver med id, avsender, emne, tekst, dato og om
 *     den er aktiv.
 */

return [
    [
        'id'        => 1,
        'fra'       => 'Admin',
        'emne'      => 'Velkommen til SpillKrasj!',
        'melding'   => 'Hei! Vi er glade for å ha deg her. Hvis du har noen spørsmål, ikke nøl med å kontakte oss.',
        'opprettet' => '2026-09-23 10:00:00',
        'aktiv'     => true,
    ],
    [
        'id'        => 2,
        'fra'       => 'Kundestøtte',
        'emne'      => 'Oppdatering av systemet',
        'melding'   => 'Vi vil informere deg om at vi vil utføre vedlikehold på systemet i morgen fra kl. 02:00 til 04:00. Systemet vil være utilgjengelig i denne perioden.',
        'opprettet' => '2026-10-27 18:00:00',
        'aktiv'     => true,
    ],
    [
        'id'        => 3,
        'fra'       => 'Admin',
        'emne'      => 'Nye funksjoner tilgjengelig!',
        'melding'   => 'Vi har lagt til nye funksjoner i systemet. Sjekk dem ut og gi oss tilbakemelding!',
        'opprettet' => '2026-10-15 12:00:00',
        'aktiv'     => true,
    ],
];
