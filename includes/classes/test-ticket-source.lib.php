<?php
/**
 * Testsakene, med nye saker lagret i $_SESSION.
 *
 * Erstattes av en PDO-klasse som også følger SakKilde i sprint 4.
 *
 * @since 2.0.0
 * @see TestBrukerKilde
 */
class TestSakKilde implements SakKilde {
    /**
     * @param array[] $testSaker Fra data/tickets.inc.php.
     * @param array $sesjon $_SESSION.
     */
    public function __construct(
        private array $testSaker,
        private array &$sesjon
    ) {}

    // Nye saker legges bakerst i $_SESSION, så de snus. Testdataene kommer
    // alltid etter.
    public array $saker {
        get => array_merge(
            array_reverse($this->sesjon['saker'] ?? []),
            $this->testSaker
        );
    }

    public int $antallUleste {
        get => count(array_filter(array_column($this->saker, 'ulest')));
    }

    public function leggTilSak(
        string $spillId,
        string $tittel,
        string $beskrivelse
    ): void {
        $this->sesjon['saker'][] = [
            'id'               => max(array_column($this->saker, 'id')) + 1,
            'spill'            => $spillId,
            'tittel'           => $tittel,
            'beskrivelse'      => $beskrivelse,
            'status'           => 'Åpen',
            'opprettet'        => date('Y-m-d H:i:s'),
            'alvorlighetsgrad' => 'Middels',
            'ulest'            => false,
            'vedleggDMP'       => [],
            'vedleggBILDE'     => [],
        ];
    }
}
