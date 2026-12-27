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

It removes a statement that is a call of PHP's `assert()` when PHPStan's type for its condition, at that point, is always true:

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

It leaves an `assert()` alone when PHPStan can't prove its condition.

## Development

The tools come from [devbox](https://www.jetify.com/devbox) and the tasks from [Task](https://taskfile.dev):

```sh
devbox run -- task setup   # once after cloning: install the Composer dependencies and turn on the git pre-commit hook
devbox run -- task check   # Pint, PHPStan, PHPUnit and Infection, failing on any problem
```

Before each commit the hook runs `task pre-commit`, which formats with Pint, then runs PHPStan and PHPUnit; Infection runs only in `task check`. Stage everything first (`git add -A`): the hook refuses a commit that leaves changes unstaged or files untracked.

To run parallel Claude Code sessions, each in its own worktree, start each with `task agent:start` from the repository root. That needs the agent-worktrees repository checked out at `~/projects/go/agent-worktrees`; the other tasks work without it.

The test in `tests/` is built on Rector's `AbstractRectorTestCase` and runs every fixture in `tests/Fixture/`. Each is a `.php.inc` file holding code before the rule, then a `-----` line and the code the rule should produce; a fixture without a `-----` line holds code the rule must leave unchanged. Infection needs a coverage driver such as pcov, and fails unless the tests kill every mutant.

## License

MIT
