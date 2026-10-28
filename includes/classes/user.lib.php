<?php
/**
 * En bruker av nettstedet.
 *
 * Lages av en BrukerKilde. Endringer lagres med BrukerKilde::lagreBruker().
 *
 * ```php
 * if ($bruker->erRiktigPassord($passord)) {
 *     $bruker->byttPassord($nyttPassord);
 *     $brukerKilde->lagreBruker($bruker);
 * }
 * echo $bruker->medlemSiden; // 23.09.2026
 * ```
 *
 * public private(set) betyr at alle kan lese verdien, men bare klassen kan
 * endre den. Visningsrolle, medlemSiden og initialer er get-hooks, som
 * regnes ut hver gang de leses.
 *
 * @since 3.0.0
 * @link https://www.php.net/manual/en/language.oop5.property-hooks.php
 * @link https://www.php.net/manual/en/language.oop5.visibility.php
 */
class Bruker {
    /**
     * @param string $passordHashverdi Argon2id-hashverdien, aldri passordet.
     * @param string $rolle admin, kundestotte eller bruker.
     * @param string $opprettet For eksempel 2026-09-23.
     * @param string[] $spillIder ID-ene til favorittspillene.
     */
    public function __construct(
        public private(set) string $brukernavn,
        public string $epost,
        #[\SensitiveParameter] public private(set) string $passordHashverdi,
        public string $omMeg,
        public private(set) string $rolle,
        public private(set) string $opprettet,
        public array $spillIder,
    ) {}

    /**
     * Rollen med stor forbokstav, for eksempel Admin.
     */
    public string $visningsrolle {
        get => ucfirst($this->rolle);
    }

    /**
     * Opprettet-datoen som dd.mm.åååå.
     */
    public string $medlemSiden {
        get => formaterDato($this->opprettet);
    }

    /**
     * De to første bokstavene i brukernavnet, med store bokstaver.
     */
    public string $initialer {
        get => mb_strtoupper(mb_substr($this->brukernavn, 0, 2));
    }

    /**
     * Sjekker om brukeren har e-posten.
     *
     * @see erSammeEpost()
     * @return bool true hvis e-posten er lik uten store og små bokstaver,
     *     ellers false.
     */
    public function harEpost(string $epost): bool {
        return erSammeEpost($this->epost, $epost);
    }

    /**
     * Sjekker passordet mot hashverdien med password_verify().
     *
     * #[\SensitiveParameter] skjuler passordet i sporingen hvis det oppstår
     * et unntak. It doesnt protect variables in memory, database entries,
     * or strings sent to error_log.
     *
     * @link https://www.php.net/manual/en/function.password-verify.php
     * @link https://www.php.net/manual/en/class.sensitiveparameter.php
     * @link https://wiki.php.net/rfc/redact_parameters_in_back_traces
     * @return bool true hvis passordet stemmer, ellers false.
     */
    public function erRiktigPassord(
        #[\SensitiveParameter] string $passord
    ): bool {
        return password_verify($passord, $this->passordHashverdi);
    }

    /**
     * Bytter til et nytt passord, lagret som Argon2id-hashverdi.
     *
     * Argon2id bruker mye minne per forsøk, så det er dyrt å knekke
     * hashverdien hvis den lekker, også med skjermkort.
     *
     * @link https://www.php.net/manual/en/function.password-hash.php
     */
    public function byttPassord(#[\SensitiveParameter] string $passord): void {
        $this->passordHashverdi = password_hash($passord, PASSWORD_ARGON2ID);
    }
}
