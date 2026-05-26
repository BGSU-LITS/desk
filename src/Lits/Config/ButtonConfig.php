<?php

declare(strict_types=1);

namespace Lits\Config;

use Lits\Config;

final class ButtonConfig extends Config
{
    /** @param array<int, int> $fields */
    public function __construct(
        public string $label,
        public array $fields = [],
    ) {
    }
}
