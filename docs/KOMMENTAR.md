# Kommentarer og navngivning

## Unødvendige kommentarer
- Ikke skriv `@param`/`@return` som bare gjentar typer. Fra PHP 7.0 (parametre) og 7.1 (returverdi) står typene i koden.
- Unødvendige kommentarer øker kognitiv belastning og gir ingenting. Fjern dem.

## Skriv tydelig kode først
- Fulle, beskrivende navn: `$fullyPathedFileName` > `$fileName` > `$name` > `$fn`.
- Flertall for samlinger (`$invoiceIds`), entall for én verdi (`$invoiceId`).
- camelCase for variabler.
- verbSubstantiv for funksjoner: `generateDirectoryFileName()`, ikke `getFileName()` når den lager noe.
- Spesifikke parameternavn: `int $invoiceId, string $prettyName`, ikke `int $id, string $name`.
- Gode navn og typer gjør kommentaren unødvendig.

## Når kommentarer trengs
- Kompleks kode: hva funksjonen krever før kall, hva den gjør, hva den returnerer.
- Inni koden: forklar hva du prøver å oppnå, men prøv navngivning først.
- Klasser: docblock øverst om hvordan klassen brukes.
- Docblocks støtter Markdown.

## README
- Minimumskrav, oppsett fra bunnen, kodestandard, systemarkitektur, ressurser (databaser, prosedyrer).