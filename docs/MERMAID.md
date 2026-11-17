# Mermaid
1. `flowchart`, not `graph`.
2. Quotes around node text with special characters: `A["Input (navn)"]`.
3. Escape `<` `>` `&` in text as `&lt;` `&gt;` `&amp;`. Exception: `<br/>` for line breaks.
4. Descriptive, unique node IDs. No reserved words (`end`, `sub`, `graph`).
5. Max 50 nodes, otherwise split up.
6. `subgraph` for grouping, unique IDs.
7. `classDef` for style, not inline.
8. Test with `npx mmdc -i diagram.mmd -o diagram.png`.
