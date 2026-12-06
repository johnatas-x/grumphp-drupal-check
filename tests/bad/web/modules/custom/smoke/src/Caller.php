<?php

declare(strict_types=1);

namespace Drupal\smoke;

/**
 * Calls a deprecated API.
 */
final class Caller
{
    public function build(): string
    {
        return Legacy::hello();
    }
}
