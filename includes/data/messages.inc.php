<?php
/**
 * Testmeldinger i innboksen til databasen kommer.
 *
 * @since 2.0.0
 * @return array<int, array{fra: string, emne: string, melding: string}>
 */
return [
    [
        'fra'     => 'Admin',
        'emne'    => 'Velkommen til SpillKrasj!',
        'melding' => 'Hei! Vi er glade for å ha deg her. Hvis du har noen spørsmål, ikke nøl med å kontakte oss.',
    ],
    [
        'fra'     => 'Kundestøtte',
        'emne'    => 'Oppdatering av systemet',
        'melding' => 'Vi vil informere deg om at vi vil utføre vedlikehold på systemet i morgen fra kl. 02:00 til 04:00. Systemet vil være utilgjengelig i denne perioden.',
    ],
    [
        'fra'     => 'Admin',
        'emne'    => 'Nye funksjoner tilgjengelig!',
        'melding' => 'Vi har lagt til nye funksjoner i systemet. Sjekk dem ut og gi oss tilbakemelding!',
    ],
];
