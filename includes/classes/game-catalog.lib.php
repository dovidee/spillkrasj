<?php
// Klassen sjekker om et spill kan velges, og henter spill med ID.

class Spillkatalog {
    // $spill er fra data/games.inc.php, med spill-ID som nøkkel.
    public function __construct(public array $spill) {}

    // mixed og is_string(), fordi spill[][]=x i $_POST gir en matrise.
    public function erValgbartSpill(mixed $spillId): bool {
        return is_string($spillId) && isset($this->spill[$spillId]);
    }

    /**
     * Henter spillene med de gitte ID-ene.
     *
     * Forutsetter at alle ID-ene finnes i katalogen, ellers stopper siden med
     * et unntak.
     *
     * @return array Spillene med spill-ID som nøkkel, hvert med tittel og
     *     bilde.
     */
    public function hentSpill(array $spillIder): array {
        $valgteSpill = [];
        foreach ($spillIder as $spillId) {
            $valgteSpill[$spillId] = $this->spill[$spillId];
        }
        return $valgteSpill;
    }
}
