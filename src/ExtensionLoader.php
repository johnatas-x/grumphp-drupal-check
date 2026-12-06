<?php

declare(strict_types=1);

namespace GrumphpDrupalCheck;

use GrumPHP\Extension\ExtensionInterface;

/**
 * Registers the drupal_check task in GrumPHP.
 */
class ExtensionLoader implements ExtensionInterface
{
    /**
     * @return iterable<string>
     */
    public function imports(): iterable
    {
        yield __DIR__ . '/../Services.yaml';
    }
}
