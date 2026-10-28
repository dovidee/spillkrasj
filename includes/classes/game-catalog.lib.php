<?php
/**
 * Alle spill som støttes, og sjekker av hvilke som kan velges.
 *
 * @since 3.0.0
 */
class Spillkatalog {
    /**
     * @param array<string, array> $spill Fra data/games.inc.php, med
     *     spill-ID som nøkkel.
     */
    public function __construct(public private(set) array $spill) {}

    /**
     * Sjekker om et spill finnes og er utgitt.
     *
     * mixed fordi ID-en kan komme rett fra $_POST. is_string() stopper
     * spill[][]=x, som ellers ville gitt en matrise i stedet for en ID.
     *
     * @param mixed $spillId Spill-ID-en, også rå verdier fra $_POST.
     * @return bool true hvis ID-en er tekst, finnes og spillet er utgitt,
     *     ellers false.
     */
    public function erValgbartSpill(mixed $spillId): bool {
        return is_string($spillId)
            && isset($this->spill[$spillId]['utgitt'])
            && $this->spill[$spillId]['utgitt'] === true;
    }

    /**
     * Fjerner spill som ikke kan velges, og duplikater.
     *
     * @see erValgbartSpill()
     * @param array $spillIder Rå verdier fra $_POST, som kan være hva som
     *     helst.
     * @return string[] ID-ene som finnes og er utgitt, uten duplikater. Tom
     *     matrise hvis ingen er gyldige.
     */
    public function filtrerGyldigeSpillIder(array $spillIder): array {
        return array_values(array_unique(array_filter(
            $spillIder,
            fn (mixed $spillId) => $this->erValgbartSpill($spillId)
        )));
    }

    /**
     * Gjør spill-ID-er om til spilldata (tittel, bilde, utgitt).
     *
     * Forutsetter at alle ID-ene finnes i katalogen.
     *
     * @param string[] $spillIder For eksempel Bruker::$spillIder.
     * @return array<string, array> Spill-ID som nøkkel, som i $spill.
     */
    public function hentSpill(array $spillIder): array {
        $valgteSpill = [];
        foreach ($spillIder as $spillId) {
            $valgteSpill[$spillId] = $this->spill[$spillId];
        }
        return $valgteSpill;
    }
}
