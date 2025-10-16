# codii/rector-rules

[![Latest Stable Version](http://poser.pugx.org/ioigoume/rector-rules/v)](https://packagist.org/packages/ioigoume/rector-rules)
[![Total Downloads](http://poser.pugx.org/ioigoume/rector-rules/downloads)](https://packagist.org/packages/ioigoume/rector-rules)
[![License](http://poser.pugx.org/ioigoume/rector-rules/license)](https://packagist.org/packages/ioigoume/rector-rules)
[![PHP Version Require](http://poser.pugx.org/ioigoume/rector-rules/require/php)](https://packagist.org/packages/ioigoume/rector-rules)

Custom Rector rules by codii.

## Installation

Add this repository as a package (VCS or path repository in your main composer.json) and require it, or include it directly if you're working in a monorepo.

## Rules

### ReplaceTrailingNewlineWithPhpEolRector

Replaces trailing `\n` in string literals with `PHP_EOL`.

Examples:
- `"Hello\n"` becomes `"Hello" . PHP_EOL`
- `'World\n'` becomes `'World' . PHP_EOL`
- `"\n"` or `'\n'` becomes `PHP_EOL`

## Usage

Register the rule in your project's `rector.php`:
