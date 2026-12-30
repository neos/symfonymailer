<?php

namespace Neos\SymfonyMailer\Service;

use Neos\Flow\Annotations as Flow;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;

#[Flow\Scope("singleton")]
class SwiftmailerMigrator
{

    public function getStringFromDSN(Transport\Dsn $dsn): string
    {
        $dsnString = $dsn->getScheme() . '://';

        if ($dsn->getUser() !== null) {
            $dsnString .= $dsn->getUser();
            if ($dsn->getPassword() !== null) {
                $dsnString .= ':' . $dsn->getPassword();
            }
            $dsnString .= '@';
        }

        $dsnString .= $dsn->getHost();

        if ($dsn->getPort() !== null) {
            $dsnString .= ':' . $dsn->getPort();
        }

        return $dsnString;
    }

    /**
     * Function that creates a DSN from the Swift-mailer configuration array to be able to migrate the
     * configuration from Swift-mailer to Symfony Mailer.
     *
     * Old configuration:
     * Neos:
     *  SwiftMailer:
     *      transport:
     *          type: 'Swift_SmtpTransport'
     *          options:
     *              host: 'smtp.example.com'
     *              port: '465'
     *              encryption: 'ssl'
     *              username: 'myaccount@example.com'
     *              password: 'shoobidoo'
     *
     * New configuration:
     *  Neos:
     *      SymfonyMailer:
     *          mailer:
     *              dsn: 'smtp://username:password@host:port'
     *
     * @param array $configuration
     * @return string
     */
    public function createDsnFromSMTPSwiftMailerConfiguration(array $configuration): string
    {
        $transport = new EsmtpTransport(
            host: urlencode($configuration['host'] ?? 'localhost'),
            port: (int)($configuration['port'] ?? 0)
        );

        if (isset($configuration['localDomain'])) {
            $transport->setLocalDomain($configuration['localDomain']);
        }

        if (isset($configuration['username'])) {
            $transport->setUsername(urlencode($configuration['username']));
        }

        if (isset($configuration['password'])) {
            $transport->setPassword(urlencode($configuration['password']));
        }

        $dsn = new Transport\Dsn(
            scheme: 'smtp',
            host: $configuration['host'] ?? 'localhost',
            user: $transport->getUsername(),
            password: $transport->getPassword(),
            port: $transport->getStream()->getPort()
        );

        return $this->getStringFromDSN($dsn);
    }
}