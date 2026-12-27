<?php

declare(strict_types=1);

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue;

use Override;
use PhpParser\Node;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Name;
use PhpParser\Node\Stmt\Expression;
use PhpParser\NodeVisitor;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\ReflectionProvider;
use Rector\NodeTypeResolver\Node\AttributeKey;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\Contract\DocumentedRuleInterface;
use Rector\RuleDoc\RuleDefinition;

/**
 * Removes a statement that is a call of PHP's assert() whose condition PHPStan's type at that point is
 * always true.
 */
final class RemoveAssertCallsPhpstanProvesTrueRector extends AbstractRector implements DocumentedRuleInterface
{
    public function __construct(
        private readonly ReflectionProvider $reflectionProvider,
    ) {
    }

    #[Override]
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Remove an assert() statement whose condition PHPStan already proves true', [
            new CodeSample(
                <<<'CODE_SAMPLE'
                    /**
                     * @param positive-int $n
                     */
                    function half(int $n): int
                    {
                        assert($n > 0);

                        return intdiv($n, 2);
                    }
                    CODE_SAMPLE,
                <<<'CODE_SAMPLE'
                    /**
                     * @param positive-int $n
                     */
                    function half(int $n): int
                    {
                        return intdiv($n, 2);
                    }
                    CODE_SAMPLE,
            ),
        ]);
    }

    /**
     * @return array<class-string<Node>>
     */
    #[Override]
    public function getNodeTypes(): array
    {
        return [Expression::class];
    }

    /**
     * @param Expression $node
     */
    #[Override]
    public function refactor(Node $node): ?int
    {
        $call = $node->expr;
        $scope = $node->getAttribute(AttributeKey::SCOPE);

        if (
            !$call instanceof FuncCall
            || !$call->name instanceof Name
            || $call->isFirstClassCallable()
            || !$scope instanceof Scope
            || strtolower($this->reflectionProvider->resolveFunctionName($call->name, $scope) ?? '') !== 'assert'
        ) {
            return null;
        }

        $condition = $call->getArg('assertion', 0);

        if ($condition === null || !$scope->getType($condition->value)->isTrue()->yes()) {
            return null;
        }

        return NodeVisitor::REMOVE_NODE;
    }
}
