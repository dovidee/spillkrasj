<?php
class Spillkatalog {
    // $spill er fra data/games.inc.php, med spill-ID som nøkkel.
    public function __construct(public array $spill) {}

    // mixed og is_string(), fordi spill[][]=x i $_POST gir en matrise.
    public function erValgbartSpill(mixed $spillId): bool {
        return is_string($spillId) && isset($this->spill[$spillId]);
    }

    // Forutsetter at alle ID-ene finnes i katalogen.
    public function hentSpill(array $spillIder): array {
        $valgteSpill = [];
        foreach ($spillIder as $spillId) {
            $valgteSpill[$spillId] = $this->spill[$spillId];
        }
        return $valgteSpill;
    }
}
