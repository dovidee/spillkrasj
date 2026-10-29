<?php
// Klassen henter saker, teller uleste saker, og legger til sak.

class SakKilde {
    public function __construct(private array $testSaker) {}

    /**
     * Alle saker, nyeste først.
     *
     * Nye saker legges bakerst i $_SESSION, så de snus. Testdataene kommer
     * alltid etter.
     *
     * @return array Sakene, hver med id, spill, tittel, beskrivelse, status,
     *     dato, alvorlighetsgrad, om den er ulest og vedlegg.
     */
    public function hentSaker(): array {
        return array_merge(
            array_reverse($_SESSION['saker'] ?? []),
            $this->testSaker
        );
    }

    public function tellUleste(): int {
        $antallUleste = 0;
        foreach ($this->hentSaker() as $sak) {
            if ($sak['ulest']) {
                $antallUleste++;
            }
        }
        return $antallUleste;
    }

    // Lagres som åpen sak, med neste ledige ID.
    public function leggTilSak(
        string $spillId,
        string $tittel,
        string $beskrivelse
    ): void {
        $hoyesteId = 0;
        foreach ($this->hentSaker() as $sak) {
            if ($sak['id'] > $hoyesteId) {
                $hoyesteId = $sak['id'];
            }
        }

        $_SESSION['saker'][] = [
            'id'               => $hoyesteId + 1,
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
