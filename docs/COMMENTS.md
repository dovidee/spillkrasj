# Comments and naming

## Unnecessary comments
- Do not write `@param`/`@return` that only repeat types. From PHP 7.0 (parameters) and 7.1 (return value) the types are in the code.
- Unnecessary comments add cognitive load and give nothing. Remove them.

## Write clear code first
- Full, descriptive names: `$fullyPathedFileName` > `$fileName` > `$name` > `$fn`.
- Plural for collections (`$invoiceIds`), singular for one value (`$invoiceId`).
- camelCase for variables.
- verbNoun for functions: `generateDirectoryFileName()`, not `getFileName()` when it creates something.
- Specific parameter names: `int $invoiceId, string $prettyName`, not `int $id, string $name`.
- Good names and types make the comment unnecessary.

## When comments are needed
- Complex code: what the function requires before the call, what it does, what it returns.
- Inside the code: explain what you are trying to achieve, but try naming first.
- Classes: docblock at the top about how the class is used.
- Docblocks support Markdown.

## README
- Minimum requirements, setup from scratch, code standard, system architecture, resources (databases, procedures).
