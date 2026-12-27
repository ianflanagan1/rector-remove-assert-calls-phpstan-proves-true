<?php

declare(strict_types=1);

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue;

use Override;
use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Assign;
use PhpParser\Node\Expr\AssignOp;
use PhpParser\Node\Expr\AssignRef;
use PhpParser\Node\Expr\CallLike;
use PhpParser\Node\Expr\Clone_;
use PhpParser\Node\Expr\Eval_;
use PhpParser\Node\Expr\Exit_;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\Include_;
use PhpParser\Node\Expr\PostDec;
use PhpParser\Node\Expr\PostInc;
use PhpParser\Node\Expr\PreDec;
use PhpParser\Node\Expr\PreInc;
use PhpParser\Node\Expr\Print_;
use PhpParser\Node\Expr\ShellExec;
use PhpParser\Node\Expr\Throw_;
use PhpParser\Node\Expr\Yield_;
use PhpParser\Node\Expr\YieldFrom;
use PhpParser\Node\Name;
use PhpParser\Node\Stmt\Expression;
use PhpParser\Node\Stmt\Nop;
use PhpParser\NodeVisitor;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\ReflectionProvider;
use Rector\NodeTypeResolver\Node\AttributeKey;
use Rector\PhpParser\Node\BetterNodeFinder;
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
    /**
     * The expressions that can do something besides giving a value: a call or `new`, a write to a
     * variable, and the language constructs that run code, print, end the program or leave the function
     *
     * @var list<class-string<Expr>>
     */
    private const array NODES_THAT_DO_SOMETHING = [
        CallLike::class,
        Assign::class,
        AssignOp::class,
        AssignRef::class,
        PreInc::class,
        PreDec::class,
        PostInc::class,
        PostDec::class,
        Clone_::class,
        Print_::class,
        Include_::class,
        Eval_::class,
        Exit_::class,
        ShellExec::class,
        Throw_::class,
        Yield_::class,
        YieldFrom::class,
    ];

    public function __construct(
        private readonly ReflectionProvider $reflectionProvider,
        private readonly BetterNodeFinder $betterNodeFinder,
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
     *
     * @return Nop|NodeVisitor::REMOVE_NODE|null
     */
    #[Override]
    public function refactor(Node $node): Nop|int|null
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

        if (
            $condition === null
            || !$scope->getType($condition->value)->isTrue()->yes()
            || $this->argumentsDoSomething($call)
        ) {
            return null;
        }

        if ($node->getComments() === []) {
            return NodeVisitor::REMOVE_NODE;
        }

        // The comments may say more than the assert() did, so they stay where it was
        $nop = new Nop();
        $nop->setAttribute('comments', $node->getComments());

        return $nop;
    }

    /**
     * Whether evaluating any argument of $call can do something besides giving a value, so that removing
     * the call would remove that too
     */
    private function argumentsDoSomething(FuncCall $call): bool
    {
        return $this->betterNodeFinder->findFirst($call->getArgs(), self::doesSomething(...)) !== null;
    }

    private static function doesSomething(Node $node): bool
    {
        foreach (self::NODES_THAT_DO_SOMETHING as $class) {
            if ($node instanceof $class) {
                return true;
            }
        }

        return false;
    }
}
