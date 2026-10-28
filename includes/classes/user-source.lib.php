<?php
/**
 * Det sidene trenger fra der brukerne lagres.
 *
 * Sidene bruker bare disse metodene, ikke hvor dataene ligger. Da kan
 * TestBrukerKilde byttes med en PDO-klasse i sprint 4 uten å endre sidene,
 * så lenge den nye klassen gjør det samme (Liskovs substitusjonsprinsipp).
 *
 * @since 3.0.0
 * @see TestBrukerKilde
 * @link https://www.php.net/manual/en/language.oop5.interfaces.php
 */
interface BrukerKilde {
    /**
     * Alle brukere.
     *
     * @var Bruker[]
     */
    public array $brukere { get; }

    /**
     * Sjekker om e-posten allerede er registrert.
     *
     * @see Bruker::harEpost()
     * @return bool true hvis en bruker har e-posten, ellers false.
     */
    public function erEpostIBruk(string $epost): bool;

    /**
     * Lagrer endringene i brukeren.
     */
    public function lagreBruker(Bruker $bruker): void;
}
