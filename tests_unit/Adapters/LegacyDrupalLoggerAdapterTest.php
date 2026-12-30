<?php

declare(strict_types=1);

namespace AKlump\Drupal\BatchFramework\Tests\Unit\Adapters;

use AKlump\Drupal\BatchFramework\Adapters\LegacyDrupalLoggerAdapter;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

/**
 * @covers \AKlump\Drupal\BatchFramework\Adapters\LegacyDrupalLoggerAdapter
 */
final class LegacyDrupalLoggerAdapterTest extends TestCase {

  /**
   * The class loads with the installed psr/log; its methods must be compatible.
   */
  public function testItIsCompatibleWithTheInstalledLoggerInterface(): void {
    $this->assertInstanceOf(LoggerInterface::class, new LegacyDrupalLoggerAdapter('foo'));
  }

}
