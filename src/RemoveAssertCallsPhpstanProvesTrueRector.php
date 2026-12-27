<?php

declare(strict_types=1);

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue;

use Override;
use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\ArrayDimFetch;
use PhpParser\Node\Expr\Assign;
use PhpParser\Node\Expr\AssignOp;
use PhpParser\Node\Expr\AssignRef;
use PhpParser\Node\Expr\BinaryOp\Concat;
use PhpParser\Node\Expr\CallLike;
use PhpParser\Node\Expr\Cast\String_;
use PhpParser\Node\Expr\Clone_;
use PhpParser\Node\Expr\Eval_;
use PhpParser\Node\Expr\Exit_;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\Include_;
use PhpParser\Node\Expr\NullsafePropertyFetch;
use PhpParser\Node\Expr\PostDec;
use PhpParser\Node\Expr\PostInc;
use PhpParser\Node\Expr\PreDec;
use PhpParser\Node\Expr\PreInc;
use PhpParser\Node\Expr\Print_;
use PhpParser\Node\Expr\PropertyFetch;
use PhpParser\Node\Expr\ShellExec;
use PhpParser\Node\Expr\Throw_;
use PhpParser\Node\Expr\Yield_;
use PhpParser\Node\Expr\YieldFrom;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar\InterpolatedString;
use PhpParser\Node\Stmt\Expression;
use PhpParser\Node\Stmt\Nop;
use PhpParser\NodeVisitor;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\ReflectionProvider;
use PHPStan\Type\Type;
use PHPStan\Type\TypeCombinator;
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
     * The expressions that can do something besides giving a value: a call (other than of a function that
     * only tests a type) or `new`, a write to a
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

    /**
     * PHP's functions that only test a value's type, with no code of the value's to run and no class to
     * autoload (unlike is_callable(), is_a() or class_exists())
     *
     * @var list<string>
     */
    private const array FUNCTIONS_THAT_ONLY_TEST_A_TYPE = [
        'is_int',
        'is_integer',
        'is_long',
        'is_string',
        'is_float',
        'is_double',
        'is_bool',
        'is_array',
        'is_null',
        'is_object',
        'is_scalar',
        'is_numeric',
        'is_iterable',
        'is_countable',
        'is_resource',
        'array_is_list',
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
            || !$scope instanceof Scope
            || $this->functionName($call, $scope) !== 'assert'
        ) {
            return null;
        }

        $condition = $call->getArg('assertion', 0);

        if (
            $condition === null
            || !$scope->getType($condition->value)->isTrue()->yes()
            || $this->argumentsDoSomething($call, $scope)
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
    private function argumentsDoSomething(FuncCall $call, Scope $scope): bool
    {
        return $this->betterNodeFinder->findFirst(
            $call->getArgs(),
            fn (Node $node): bool => $this->doesSomething($node, $scope) || self::runsCodeOfAValue($node, $scope),
        ) !== null;
    }

    /**
     * The name of the function $call calls, in lower case, where it names one and isn't a first-class
     * callable: a function of PHP's own has no namespace
     */
    private function functionName(FuncCall $call, Scope $scope): ?string
    {
        if (!$call->name instanceof Name || $call->isFirstClassCallable()) {
            return null;
        }

        $name = $this->reflectionProvider->resolveFunctionName($call->name, $scope);

        return $name === null ? null : strtolower($name);
    }

    private function doesSomething(Node $node, Scope $scope): bool
    {
        if ($node instanceof FuncCall && $this->onlyTestsAType($node, $scope)) {
            return false;
        }

        foreach (self::NODES_THAT_DO_SOMETHING as $class) {
            if ($node instanceof $class) {
                return true;
            }
        }

        return false;
    }

    /**
     * Whether $call calls one of PHP's functions that only tests a value's type or counts an array's
     * elements, and so does nothing but give a value; what its arguments do is judged on its own
     */
    private function onlyTestsAType(FuncCall $call, Scope $scope): bool
    {
        $name = $this->functionName($call, $scope);

        if (in_array($name, self::FUNCTIONS_THAT_ONLY_TEST_A_TYPE, true)) {
            return true;
        }

        // Counting an object runs its count() method
        $counted = $call->getArg('value', 0);

        return in_array($name, ['count', 'sizeof'], true)
            && $counted !== null
            && $scope->getType($counted->value)->isArray()->yes();
    }

    /**
     * Whether $node reads a property, an element or a string form through code that a value's class may
     * declare: a property hook or `__get()`, `ArrayAccess::offsetGet()` or `__toString()`
     */
    private static function runsCodeOfAValue(Node $node, Scope $scope): bool
    {
        return match (true) {
            $node instanceof PropertyFetch, $node instanceof NullsafePropertyFetch
                => !self::readsADeclaredProperty($node, $scope),
            $node instanceof ArrayDimFetch => !self::isArrayOrString($scope->getType($node->var)),
            $node instanceof String_ => self::mayBeAnObject($node->expr, $scope),
            $node instanceof Concat => self::mayBeAnObject($node->left, $scope)
                || self::mayBeAnObject($node->right, $scope),
            $node instanceof InterpolatedString => self::interpolatesAnObject($node, $scope),
            default => false,
        };
    }

    /**
     * Whether $fetch reads a property its class declares, with no hook to run when it is read
     */
    private static function readsADeclaredProperty(PropertyFetch|NullsafePropertyFetch $fetch, Scope $scope): bool
    {
        if (!$fetch->name instanceof Identifier) {
            return false;
        }

        $name = $fetch->name->toString();
        $property = $scope->getInstancePropertyReflection(TypeCombinator::removeNull($scope->getType($fetch->var)), $name);

        return $property !== null
            && $property->getDeclaringClass()->hasNativeProperty($name)
            && !$property->hasHook('get');
    }

    private static function isArrayOrString(Type $type): bool
    {
        return $type->isArray()->yes() || $type->isString()->yes();
    }

    private static function interpolatesAnObject(InterpolatedString $string, Scope $scope): bool
    {
        foreach ($string->parts as $part) {
            if ($part instanceof Expr && self::mayBeAnObject($part, $scope)) {
                return true;
            }
        }

        return false;
    }

    private static function mayBeAnObject(Expr $expr, Scope $scope): bool
    {
        return !$scope->getType($expr)->isObject()->no();
    }
}
