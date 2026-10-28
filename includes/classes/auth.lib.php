<?php
/**
 * Innlogging og utlogging i sesjonen.
 *
 * @since 3.0.0
 * @link https://www.php.net/manual/en/language.references.pass.php
 */
class Innlogging {
    /**
     * @param array $sesjon $_SESSION.
     */
    public function __construct(private array &$sesjon) {}

    /**
     * true hvis brukeren er logget inn, ellers false.
     */
    public bool $loggetInn {
        get => ($this->sesjon['loggetInn'] ?? false) === true;
    }

    /**
     * Logger inn brukeren med en ny sesjons-ID.
     *
     * Mot sesjonsfiksering: en angriper kan plante sin sesjons-ID hos
     * offeret og bli innlogget når offeret logger inn.
     * session_regenerate_id(true) gir ny ID og sletter den gamle, så
     * angriperens ID blir verdiløs.
     *
     * @link https://www.php.net/manual/en/function.session-regenerate-id.php
     */
    public function loggInn(): void {
        session_regenerate_id(true);
        $this->sesjon['loggetInn'] = true;
    }

    /**
     * Tømmer sesjonen og gir ny sesjons-ID.
     *
     * Nytt passord beholdes, ellers ville det forsvinne ved utlogging,
     * siden det bare ligger i $_SESSION.
     *
     * @see loggInn()
     */
    public function loggUt(): void {
        $passord = $this->sesjon['passord'] ?? null;
        $this->sesjon = $passord === null ? [] : ['passord' => $passord];
        session_regenerate_id(true);
    }
}
