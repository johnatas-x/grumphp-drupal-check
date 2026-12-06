<?php

declare(strict_types=1);

namespace Drupal\smoke;

/**
 * Exposes a deprecated API.
 */
final class Legacy
{
    /**
     * @deprecated in smoke:1.0.0 and is removed from smoke:2.0.0. Use greeting() instead.
     *
     * @see https://www.drupal.org/node/1
     */
    public static function hello(): string
    {
        return self::greeting();
    }

    public static function greeting(): string
    {
        return 'Hello';
    }
}
