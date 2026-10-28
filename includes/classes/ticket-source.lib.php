<?php
/**
 * Det sidene trenger fra der sakene lagres.
 *
 * Eget grensesnitt, adskilt fra BrukerKilde, så en klasse som bare har med
 * saker å gjøre, ikke må lage brukermetoder (prinsippet om å dele opp
 * grensesnitt).
 *
 * @since 2.0.0
 * @see TestSakKilde
 * @link https://www.php.net/manual/en/language.oop5.interfaces.php
 */
interface SakKilde {
    /**
     * Alle saker, nyeste først.
     *
     * @var array[]
     */
    public array $saker { get; }

    /**
     * Antall saker der ulest er true, 0 hvis ingen.
     */
    public int $antallUleste { get; }

    /**
     * Lagrer en ny åpen sak med neste ledige ID.
     */
    public function leggTilSak(
        string $spillId,
        string $tittel,
        string $beskrivelse
    ): void;
}
