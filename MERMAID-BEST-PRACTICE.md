Mermaid Best Practices: Writing Clean, Maintainable Diagram Code
2026-07-01 · 7 min read · Best Practices

TL;DR: Five core rules for robust Mermaid code: always quote node text, avoid reserved words, escape special characters, use flowchart instead of graph, and keep subgraph IDs unique.

Writing Mermaid diagrams seems simple, but producing clean, maintainable code that works with AI tools requires following best practices. Whether you write Mermaid by hand or generate it with AI, these 10 practices will help you reduce syntax errors, improve readability, and ensure correct rendering across environments.

These practices come from our experience stress-testing 4 AI models across 36 runs — each one effectively reduces the syntax error rate.
1. Use flowchart Instead of graph

flowchart is the recommended flowchart keyword in Mermaid, supporting all new features. graph is backward-compatible but lacks multi-directional arrows, subgraph links, and other advanced features.

flowchart TD
    A --> B

2. Quote Node Text with Special Characters

When node text contains parentheses, brackets, colons, pipes, or other special characters, always wrap it in double quotes. This is the most common source of syntax errors and the most frequent issue in AI generation.

flowchart TD
    A["User Input (name)"] --> B["Status: Active"]

3. Escape HTML Entities

Node labels containing <, >, & must be escaped as HTML entities, otherwise the renderer misinterprets them as HTML tags.

flowchart TD
    A["age < 18"] --> B["Access Denied"]

4. Use Meaningful Node IDs

Node IDs should be descriptive and unique. Avoid reserved words like end, sub, graph. Good IDs make diagram code more readable and maintainable.

flowchart TD
    userInput["User Input"] --> validate["Validate"]
    validate -->|valid| process["Process"]
    validate -->|invalid| error["Show Error"]

5. Keep Diagrams Under 50 Nodes

Diagrams with over 50 nodes become hard to read and maintain. If a diagram is too complex, consider splitting it into subgraphs or multiple independent diagrams. This also avoids Mermaid renderer performance bottlenecks.
6. Use Subgraphs for Organization

Use subgraph to group related nodes, making the diagram structure clearer. Note that each subgraph ID must be unique.

flowchart TD
    subgraph frontend["Frontend"]
        UI["UI Components"]
        API_CLIENT["API Client"]
    end
    subgraph backend["Backend"]
        API["REST API"]
        DB["Database"]
    end
    UI --> API_CLIENT --> API --> DB

7. Define Styles with classDef

Use classDef to define reusable style classes instead of inline styles. This makes style management more centralized and code cleaner.

flowchart TD
    A --> B --> C
    B --> D

    classDef success fill:#22c55e,color:#fff
    classDef error fill:#ef4444,color:#fff
    class C success
    class D error

8. Test with Mermaid CLI

Before deploying diagrams to production, test rendering locally with @mermaid-js/mermaid-cli. This catches syntax errors early, avoiding issues in live environments.

npx mmdc -i diagram.mmd -o diagram.png

9. Version Control Your Diagrams

Mermaid diagrams are plain text, naturally suited for Git version control. Managing diagram code alongside project code lets you track diagram evolution and facilitates team collaboration and Code Review.
10. Add Context Prompts for AI Generation

If you generate Mermaid with AI, explicitly request in your prompt: use flowchart not graph, quote special character nodes, escape HTML entities. This can reduce AI error rates by over 30%. Even so, we recommend final validation with Mermaid Fixer.
Conclusion

Following these 10 best practices significantly reduces Mermaid syntax errors and improves code readability and maintainability. Whether you write manually or generate with AI, these practices form the foundation for correctly rendered diagrams.

Even with strict adherence to best practices, AI-generated diagrams may still have issues. Mermaid Fixer's rule engine auto-fixes 80% of high-frequency errors, with AI fallback for complex scenarios — letting you focus on diagram content, not syntax debugging.
