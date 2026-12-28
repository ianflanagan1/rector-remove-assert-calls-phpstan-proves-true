# rector-remove-assert-calls-phpstan-proves-true

A Rector rule that removes an `assert()` statement whose condition PHPStan already proves true.

## Installation

```sh
composer require --dev ianflanagan1/rector-remove-assert-calls-phpstan-proves-true
```

Then add the rule to your `rector.php`:

```php
use IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\RemoveAssertCallsPhpstanProvesTrueRector;

return RectorConfig::configure()
    ->withRules([RemoveAssertCallsPhpstanProvesTrueRector::class]);
```

Requires PHP 8.3+ and Rector 2.8+.

## What it changes

It removes a statement that is a call of PHP's `assert()` when PHPStan's type for its condition, at that point, is always true, and evaluating its arguments can do nothing else:

```php
/**
 * @param positive-int $n
 */
function half(int $n): int
{
-    assert($n > 0);
-
     return intdiv($n, 2);
}
```

PHP's `assert()` is the one it removes however the call writes the name (`assert`, `\assert`, `ASSERT`), with or without a description (`assert($n > 0, 'n is positive')`), and with its arguments named. A call of one of PHP's functions that only test a type doesn't stop the removal, where its own arguments do nothing else: `is_int`, `is_integer`, `is_long`, `is_string`, `is_float`, `is_double`, `is_bool`, `is_array`, `is_null`, `is_object`, `is_scalar`, `is_numeric`, `is_iterable`, `is_countable`, `is_resource` and `array_is_list`, and `count` or `sizeof` of a value PHPStan types as an array. So `assert(is_string($name))` goes when `$name` is a `string`. A function of the file's namespace with one of these names is not PHP's, and stops it. A comment on the statement stays where the statement was, since it may say more than the `assert()` did.

It leaves an `assert()` alone when:

- PHPStan can't prove its condition, or finds it false.
- it is in a branch PHPStan finds unreachable, where its condition's type is not `true`.
- an argument, the condition or the description, does something besides giving a value, since removing the call would remove that too: it calls any other function, or a method, or uses `new`, `clone`, an assignment, an increment or decrement, `print`, `include`, `eval`, `exit`, a backtick command, `throw`, `yield` or `yield from`.
- an argument reads something through code a class declares: a property with a `get` hook, one declared only by a PHPDoc `@property` tag (read through `__get()`), or one named by an expression (`$order->{'count'}`); an element of a value that isn't known to be an array or a string (read through `ArrayAccess::offsetGet()`); or the string form of a value that may be an object (`(string) $name`, `$name . ''`, `"{$name}"`, through `__toString()`).
- it calls `is_callable()`, `is_a()`, `is_subclass_of()`, `class_exists()` or another function that can autoload a class, or `count()` or `sizeof()` of a value that may be an object, whose `count()` method would run.
- it isn't a whole statement: `$checked = assert(…)`, `@assert(…)`, `assert(…) or …`, `return assert(…)`.
- `assert` names another function: a function of the file's namespace named `assert`, or a method named `assert`.
- it is a first-class callable, `assert(...)`.

The PHPStan rule `ianflanagan1/phpstan-no-assert-calls` reports every `assert()` call, the ones this rule leaves among them, each with its fix.

Rector's own `RemoveDeadInstanceOfAssertRector` removes a subset of these: an `assert($x instanceof C)` on a variable or property whose native type is already `C`. Running both is harmless.

## Development

The tools come from [devbox](https://www.jetify.com/devbox) and the tasks from [Task](https://taskfile.dev):

```sh
devbox run -- task setup   # once after cloning: install the Composer dependencies and turn on the git pre-commit hook
devbox run -- task check   # PHP-CS-Fixer, PHPStan, PHPUnit and Infection, failing on any problem
```

Before each commit the hook runs `task pre-commit`, which formats with PHP-CS-Fixer, then runs PHPStan and PHPUnit; Infection runs only in `task check`. Stage everything first (`git add -A`): the hook refuses a commit that leaves changes unstaged or files untracked.

To run parallel Claude Code sessions, each in its own worktree, start each with `task agent:start` from the repository root. That needs the agent-worktrees repository checked out at `~/projects/go/agent-worktrees`; the other tasks work without it.

The test in `tests/` is built on Rector's `AbstractRectorTestCase` and runs every fixture in `tests/Fixture/`. Each is a `.php.inc` file holding code before the rule, then a `-----` line and the code the rule should produce; a fixture without a `-----` line holds code the rule must leave unchanged. Infection needs a coverage driver such as pcov, and fails unless the tests kill every mutant.

## License

MIT
