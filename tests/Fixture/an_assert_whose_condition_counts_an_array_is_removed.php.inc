<?php

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\Tests\Fixture\CountArray;

/**
 * @param non-empty-list<int> $list
 */
function check(array $list): int
{
    assert(count($list) > 0);
    assert(sizeof($list) > 0);

    return $list[0];
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\Tests\Fixture\CountArray;

/**
 * @param non-empty-list<int> $list
 */
function check(array $list): int
{
    return $list[0];
}

?>
