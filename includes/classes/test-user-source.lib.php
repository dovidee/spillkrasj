<?php
/**
 * Brukere fra testdataene, med endringer lagret i $_SESSION.
 *
 * Erstattes av en PDO-klasse som også følger BrukerKilde i sprint 4.
 *
 * ```php
 * $brukerKilde = new TestBrukerKilde(
 *     require __DIR__ . '/data/users.inc.php',
 *     $_SESSION
 * );
 * ```
 *
 * $sesjon tas imot som referanse (&), så endringer havner i $_SESSION.
 *
 * Begrensning: bare passord og spill lagres. Siden det bare finnes en
 * testbruker, gjelder endringene i $_SESSION alle brukerne.
 *
 * @since 2.0.0
 * @link https://www.php.net/manual/en/language.references.pass.php
 */
class TestBrukerKilde implements BrukerKilde {
    /**
     * @var Bruker[]
     */
    public private(set) array $brukere = [];

    /**
     * @param array[] $testBrukere Fra data/users.inc.php.
     * @param array $sesjon $_SESSION.
     */
    public function __construct(
        #[\SensitiveParameter] array $testBrukere,
        private array &$sesjon
    ) {
        foreach ($testBrukere as $brukerData) {
            $this->brukere[] = new Bruker(
                $brukerData['brukernavn'],
                $brukerData['epost'],
                $sesjon['passord'] ?? $brukerData['passord'],
                $brukerData['omMeg'],
                $brukerData['rolle'],
                $brukerData['opprettet'],
                $sesjon['spill'] ?? $brukerData['spill'],
            );
        }
    }

    public function erEpostIBruk(string $epost): bool {
        return array_any(
            $this->brukere,
            fn (Bruker $lagretBruker) => $lagretBruker->harEpost($epost)
        );
    }

    public function lagreBruker(Bruker $bruker): void {
        $this->sesjon['passord'] = $bruker->passordHashverdi;
        $this->sesjon['spill'] = $bruker->spillIder;
    }
}
