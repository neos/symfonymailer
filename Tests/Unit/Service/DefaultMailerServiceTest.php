<?php

declare(strict_types=1);

namespace Neos\SymfonyMailer\Tests\Unit\Service;

use Neos\SymfonyMailer\Exception\InvalidMailerConfigurationException;
use Neos\SymfonyMailer\Service\DefaultMailerService;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport\NullTransport;

final class DefaultMailerServiceTest extends TestCase
{
    public function testExplicitTransportCanBeUsedWithoutConfiguredDsn(): void
    {
        $service = $this->createService([]);

        self::assertInstanceOf(Mailer::class, $service->getMailer(new NullTransport()));
    }

    public function testMissingDsnThrowsInvalidConfigurationException(): void
    {
        $this->expectException(InvalidMailerConfigurationException::class);
        $this->expectExceptionMessage('No DSN configured for Neos.SymfonyMailer');

        $this->createService([])->getMailer();
    }

    public function testConfiguredDsnCreatesMailer(): void
    {
        $mailer = $this->createService(['dsn' => 'null://null'])->getMailer();

        self::assertInstanceOf(Mailer::class, $mailer);
    }

    public function testHttpClientIsCreatedWhenConfigured(): void
    {
        $mailer = $this->createService([
            'dsn' => 'smtp://localhost',
            'transport' => ['createHttpClient' => true],
        ])->getMailer();

        self::assertInstanceOf(Mailer::class, $mailer);
    }

    public function testHttpClientIsNotRequiredByDefault(): void
    {
        $mailer = $this->createService(['dsn' => 'smtp://localhost'])->getMailer();

        self::assertInstanceOf(Mailer::class, $mailer);
    }

    private function createService(array $configuration): DefaultMailerService
    {
        $service = new DefaultMailerService();
        $mailerConfiguration = new \ReflectionProperty(DefaultMailerService::class, 'mailerConfiguration');
        $mailerConfiguration->setValue($service, $configuration);

        return $service;
    }
}