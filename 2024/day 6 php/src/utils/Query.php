<?php

declare(strict_types=1);

namespace Adventofcode\Day6\utils;

class Query
{
    public function __construct(public string $QuerryName, public string $urlValue)
    {
    }
}
