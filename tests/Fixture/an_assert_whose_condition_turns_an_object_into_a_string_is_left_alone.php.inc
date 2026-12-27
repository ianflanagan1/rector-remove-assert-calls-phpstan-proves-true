<?php

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\Tests\Fixture\StringCode;

final class Name
{
    /**
     * @return non-empty-string
     */
    public function __toString(): string
    {
        return 'name';
    }
}

function check(Name $name): void
{
    assert((string) $name !== '');
    assert($name . '' !== '');
    assert('' . $name !== '');
    assert("{$name}" !== '');
}

?>
