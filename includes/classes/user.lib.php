<?php
// Klassen har ansvar for brukerens epost, passord, og tilbakestillingslenker. 

class Bruker {
    // $passordHashverdi er Argon2id-hashverdien, aldri selve passordet.
    // $rolle er admin, kundestotte eller bruker.
    public function __construct(
        public string $brukernavn,
        public string $epost,
        #[\SensitiveParameter] private string $passordHashverdi,
        public string $omMeg,
        public string $rolle,
        public string $opprettet,
        public array $spillIder,
    ) {}

    public function harEpost(string $epost): bool {
        return strtolower($this->epost) === strtolower($epost);
    }

    // #[\SensitiveParameter] skjuler passordet i sporingen hvis det oppstår
    // et unntak. Den beskytter ikke variabler i minnet, data i databasen
    // eller tekst sendt til error_log.
    public function erRiktigPassord(
        #[\SensitiveParameter] string $passord
    ): bool {
        return password_verify($passord, $this->passordHashverdi);
    }

    // Argon2id krever mye minne per forsøk, så hashverdien er dyr å knekke.
    public function byttPassord(#[\SensitiveParameter] string $passord): void {
        $this->passordHashverdi = password_hash($passord, PASSWORD_ARGON2ID);
    }

    public function lagre(): void {
        $_SESSION['passord'] = $this->passordHashverdi;
        $_SESSION['spill'] = $this->spillIder;
        $_SESSION['omMeg'] = $this->omMeg;
    }

    /**
     * Lager en signert lenke for å tilbakestille passordet.
     *
     * HMAC: ingen koder må lagres, og lenken dør når passordet endres, fordi
     * hashverdien til passordet er med i signaturen. NETTSTED_URL i stedet
     * for Host-feltet, mot forfalskede lenker.
     *
     * @link https://cheatsheetseries.owasp.org/cheatsheets/Forgot_Password_Cheat_Sheet.html
     * @return string Hele lenken, med e-post, utløpstid og HMAC.
     */
    public function lagLenke(): string {
        // 60 sek for testing, skal være 900.
        $utloper = time() + 60;
        return NETTSTED_URL . 'new-password.php?' . http_build_query([
            'epost'   => $this->epost,
            'utloper' => $utloper,
            'hmac'    => $this->lagHmac($utloper),
        ]);
    }

    /**
     * Sjekker en lenke fra lagLenke().
     *
     * Lenken må ha riktig e-post, ikke ha utløpt og ha riktig HMAC.
     * hash_equals() mot tidsangrep, som i erGyldigEngangskode().
     *
     * @return bool true bare når alle tre stemmer.
     */
    public function erGyldigLenke(
        string $epost,
        int $utloper,
        #[\SensitiveParameter] string $hmac
    ): bool {
        return $this->harEpost($epost)
            && $utloper >= time()
            && hash_equals($this->lagHmac($utloper), $hmac);
    }

    // json_encode() holder feltene adskilt, så ulike verdier ikke blir like.
    private function lagHmac(int $utloper): string {
        $hmacInndata = json_encode(
            [strtolower($this->epost), $utloper, $this->passordHashverdi]
        );
        return hash_hmac('sha256', $hmacInndata, HEMMELIG_NOKKEL);
    }
}
