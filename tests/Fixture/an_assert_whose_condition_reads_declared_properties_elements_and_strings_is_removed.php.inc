<?php

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\Tests\Fixture\PlainReads;

final class Order
{
    public function __construct(public int $count)
    {
    }
}

/**
 * @param non-empty-list<positive-int> $counts
 * @param non-empty-string $label
 */
function check(array $counts, string $label, ?Order $maybe, Order $order): int
{
    assert($counts[0] > 0);
    assert($label[0] !== $order);
    assert($maybe?->count !== $order);
    assert($order->count !== $order);
    assert($label . 'x' !== '');
    assert("{$label}x" !== '');
    assert((string) $order->count !== $order);

    return $counts[0];
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\Tests\Fixture\PlainReads;

final class Order
{
    public function __construct(public int $count)
    {
    }
}

/**
 * @param non-empty-list<positive-int> $counts
 * @param non-empty-string $label
 */
function check(array $counts, string $label, ?Order $maybe, Order $order): int
{
    return $counts[0];
}

?>
