<?php

declare(strict_types=1);

use IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\RemoveAssertCallsPhpstanProvesTrueRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withRules([RemoveAssertCallsPhpstanProvesTrueRector::class]);
