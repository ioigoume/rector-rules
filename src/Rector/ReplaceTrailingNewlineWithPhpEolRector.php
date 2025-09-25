<?php

declare(strict_types=1);

namespace Codii\RectorRules\Rector;

use PhpParser\Node;
use PhpParser\Node\Expr\BinaryOp\Concat;
use PhpParser\Node\Expr\ConstFetch;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar\String_;
use Rector\Rector\AbstractRector;
use Rector\RuleDocGenerator\ValueObject\CodeSample\CodeSample;
use Rector\RuleDocGenerator\ValueObject\RuleDefinition;

/**
 * Replaces trailing newline in string literals with PHP_EOL.
 *
 * Handles:
 * - Double-quoted strings where \n is an actual LF character at the end.
 * - Single-quoted strings where the literal ends with backslash-n ("\\n").
 */
final class ReplaceTrailingNewlineWithPhpEolRector extends AbstractRector
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Replace trailing newline in string literals with PHP_EOL',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
echo "Hello\n";
echo 'World\n';
echo "\n";
echo '\n';
CODE_SAMPLE,
                    <<<'CODE_SAMPLE'
echo "Hello" . PHP_EOL;
echo 'World' . PHP_EOL;
echo PHP_EOL;
echo PHP_EOL;
CODE_SAMPLE
                ),
            ]
        );
    }

    public function getNodeTypes(): array
    {
        return [String_::class];
    }

    public function refactor(Node $node): ?Node
    {
        if (!$node instanceof String_) {
            return null;
        }

        $kind = $node->getAttribute('kind');
        $value = $node->value;

        $isSingleQuoted = $kind === String_::KIND_SINGLE_QUOTED;

        // In double-quoted strings, PhpParser provides the actual LF character at the end.
        $endsWithActualLF = !$isSingleQuoted && str_ends_with($value, "\n");

        // In single-quoted strings, "\n" remains as backslash + n in the value.
        $endsWithBackslashN = $isSingleQuoted && str_ends_with($value, '\\n');

        if (!$endsWithActualLF && !$endsWithBackslashN) {
            return null;
        }

        // Remove the trailing newline representation based on quoting kind
        $withoutTrailingNewline = $endsWithActualLF
            ? substr($value, 0, -1)   // remove one LF character
            : substr($value, 0, -2);  // remove two characters: \ and n

        // If nothing left, replace the whole string literal with PHP_EOL
        if ($withoutTrailingNewline === '') {
            return new ConstFetch(new Name('PHP_EOL'));
        }

        // Recreate the string node preserving the original kind (single/double quoted)
        $left = new String_($withoutTrailingNewline, [
            'kind' => $kind,
        ]);

        // Concatenate with PHP_EOL
        return new Concat(
            $left,
            new ConstFetch(new Name('PHP_EOL'))
        );
    }
}
