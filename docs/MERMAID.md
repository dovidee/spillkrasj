# Mermaid
1. `flowchart`, ikke `graph`.
2. Anførselstegn rundt nodetekst med spesialtegn: `A["Input (navn)"]`.
3. Escape `<` `>` `&` i tekst som `&lt;` `&gt;` `&amp;`. Unntak: `<br/>` for linjeskift.
4. Beskrivende, unike node-ID-er. Ikke reserverte ord (`end`, `sub`, `graph`).
5. Maks 50 noder, ellers del opp.
6. `subgraph` for gruppering, unike ID-er.
7. `classDef` for stil, ikke inline.
8. Test med `npx mmdc -i diagram.mmd -o diagram.png`.