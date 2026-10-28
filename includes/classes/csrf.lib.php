<?php
/**
 * Engangskoden mot CSRF.
 *
 * Mot CSRF: en annen side kan få nettleseren til å sende skjemaer på
 * vegne av brukeren. Engangskoden finnes bare i brukerens sesjon, så
 * serveren ser at skjemaet kom fra vår side.
 *
 * ```php
 * $csrf = new Csrf($_SESSION);
 * echo $csrf->lagFelt(); // i skjemaet
 * ```
 *
 * @since 2.0.0
 * @link https://www.php.net/manual/en/language.references.pass.php
 */
class Csrf {
    /**
     * @param array $sesjon $_SESSION.
     */
    public function __construct(private array &$sesjon) {}

    /**
     * Engangskoden i sesjonen, eller tom streng hvis den mangler.
     */
    public string $engangskode {
        get => $this->sesjon['csrf'] ?? '';
    }

    /**
     * Lager en ny engangskode i sesjonen.
     *
     * random_bytes(32) gir 2^256 mulige verdier, omtrent 10^77. bin2hex()
     * gjør bytene om til 64 ASCII-tegn. Rå byte er sjelden gyldig UTF-8, og
     * da ville sikreTekst() i lagFelt() gitt en tom streng.
     *
     * @link https://www.php.net/manual/en/function.random-bytes.php
     */
    public function lagNyEngangskode(): void {
        $this->sesjon['csrf'] = bin2hex(random_bytes(32));
    }

    /**
     * Lager det skjulte CSRF-feltet til skjemaer.
     *
     * @see erGyldigEngangskode()
     * @return string Et skjult input-felt med engangskoden fra sesjonen.
     */
    public function lagFelt(): string {
        return '<input type="hidden" name="csrf" value="'
            . sikreTekst($this->engangskode) . '">';
    }

    /**
     * Sjekker at engangskoden i skjemaet stemmer med sesjonen.
     *
     * hash_equals() bruker like lang tid uansett hvor tegnene er ulike, så
     * et tidsangrep ikke kan gjette engangskoden tegn for tegn. Den kjente
     * verdien står først og brukerens sist, slik PHP-dokumentasjonen krever.
     * Ulik lengde gir false med en gang, men lengden på engangskoden er
     * ikke hemmelig.
     *
     * @see lagFelt()
     * @link https://www.php.net/manual/en/function.hash-equals.php
     * @return bool true hvis engangskoden finnes og stemmer, ellers false.
     */
    public function erGyldigEngangskode(string $innsendtEngangskode): bool {
        return $this->engangskode !== ''
            && hash_equals($this->engangskode, $innsendtEngangskode);
    }
}
