<?php

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\Tests\Fixture\TypeTests;

/**
 * @param resource $handle
 * @param list<int> $list
 * @param iterable<int> $items
 */
function check(int $n, string $s, float $f, bool $b, array $list, ?int $none, object $o, iterable $items, $handle): int
{
    assert(is_int($n));
    assert(is_integer($n));
    assert(is_long($n));
    assert(is_string($s));
    assert(is_float($f));
    assert(is_double($f));
    assert(is_bool($b));
    assert(is_array($list));
    assert(is_null(null));
    assert(is_object($o));
    assert(is_scalar($n));
    assert(is_numeric($n));
    assert(is_iterable($items));
    assert(is_countable($list));
    assert(is_resource($handle) || !is_resource($handle));
    assert(array_is_list($list));
    assert(\IS_INT($n));

    return $n;
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\Tests\Fixture\TypeTests;

/**
 * @param resource $handle
 * @param list<int> $list
 * @param iterable<int> $items
 */
function check(int $n, string $s, float $f, bool $b, array $list, ?int $none, object $o, iterable $items, $handle): int
{
    return $n;
}

?>
