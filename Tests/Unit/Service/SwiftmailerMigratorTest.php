<?php

declare(strict_types=1);

namespace Neos\SymfonyMailer\Tests\Unit\Service;

use Neos\SymfonyMailer\Service\SwiftmailerMigrator;
use PHPUnit\Framework\TestCase;

final class SwiftmailerMigratorTest extends TestCase
{
    public function testSwiftMailerConfigurationCanStillBeConvertedToDsn(): void
    {
        $service = new SwiftmailerMigrator();

        self::assertSame(
            'smtp://:@localhost:2525',
            $service->createDsnFromSMTPSwiftMailerConfiguration(['host' => 'localhost', 'port' => '2525'])
        );
    }
}