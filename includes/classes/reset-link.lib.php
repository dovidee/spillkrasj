<?php
/**
 * Lager og sjekker signerte lenker for nytt passord.
 *
 * HMAC-SHA256 med den hemmelige nøkkelen, så bare serveren kan lage
 * gyldige lenker, og ingen engangskoder må lagres. Passordets hashverdi er
 * med, så lenken slutter å virke når passordet endres.
 *
 * ```php
 * $lenke = new Tilbakestillingslenke(HEMMELIG_NOKKEL, NETTSTED_URL, 60);
 * $adresse = $lenke->lagLenke($epost, $bruker->passordHashverdi);
 * ```
 *
 * @since 2.0.0
 * @link https://www.php.net/manual/en/function.hash-hmac.php
 */
class Tilbakestillingslenke {
    /**
     * #[\SensitiveParameter] skjuler nøkkelen i sporingen, se
     * Bruker::erRiktigPassord().
     *
     * @param string $hemmeligNokkel HEMMELIG_NOKKEL fra config.local.inc.php.
     * @param string $nettstedUrl NETTSTED_URL, med / til slutt.
     * @param int $levetid Antall sekunder lenken er gyldig.
     */
    public function __construct(
        #[\SensitiveParameter] private string $hemmeligNokkel,
        private string $nettstedUrl,
        private int $levetid
    ) {}

    /**
     * Lager lenken til new-password.php.
     *
     * NETTSTED_URL i stedet for Host-feltet i HTTP-hodet, så en angriper
     * ikke kan få lenken til å peke til sin egen side (forfalsket
     * Host-felt).
     *
     * @return string Hele adressen, med epost, utloper og hmac.
     */
    public function lagLenke(
        string $epost,
        #[\SensitiveParameter] string $passordHashverdi
    ): string {
        $utloper = time() + $this->levetid;
        return $this->nettstedUrl . 'new-password.php?' . http_build_query([
            'epost'   => $epost,
            'utloper' => $utloper,
            'hmac'    => $this->lagHmac($epost, $utloper, $passordHashverdi),
        ]);
    }

    /**
     * Sjekker at lenken ikke har utløpt og at HMAC-en stemmer.
     *
     * hash_equals() mot tidsangrep, se Csrf::erGyldigEngangskode().
     *
     * @param int $utloper Unix-tidsstempel fra lenken.
     * @return bool true hvis lenken er gyldig, ellers false.
     */
    public function erGyldigLenke(
        string $epost,
        int $utloper,
        #[\SensitiveParameter] string $hmac,
        #[\SensitiveParameter] string $passordHashverdi
    ): bool {
        return $utloper >= time() && hash_equals(
            $this->lagHmac($epost, $utloper, $passordHashverdi),
            $hmac
        );
    }

    /**
     * Lager signaturen til lenken.
     *
     * json_encode() holder feltene adskilt, så ulike verdier ikke kan bli
     * til samme tekst. E-posten tas med små bokstaver.
     *
     * @return string HMAC-en som 64 heksadesimale tegn.
     */
    private function lagHmac(
        string $epost,
        int $utloper,
        #[\SensitiveParameter] string $passordHashverdi
    ): string {
        $hmacInndata = json_encode(
            [strtolower($epost), $utloper, $passordHashverdi]
        );
        return hash_hmac('sha256', $hmacInndata, $this->hemmeligNokkel);
    }
}
