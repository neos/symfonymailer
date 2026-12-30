<?php

declare(strict_types=1);

namespace Neos\SymfonyMailer\Service;

/*
 * This file is part of the Neos.SymfonyMailer package.
 *
 * (c) Contributors of the Neos Project - www.neos.io
 *
 * This package is Open Source Software. For the full copyright and license
 * information, please view the LICENSE file which was distributed with this
 * source code.
 */

use Neos\Flow\Annotations as Flow;
use Neos\SymfonyMailer\Exception\InvalidMailerConfigurationException;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport\TransportInterface;

#[Flow\Scope("singleton")]
class DefaultMailerService implements MailerServiceInterface
{
    #[Flow\InjectConfiguration(path: "mailer", package: "Neos.SymfonyMailer")]
    protected array $mailerConfiguration;

    public const string FORMAT_HTML = 'html';

    public function getMailer(?TransportInterface $transport = null): Mailer
    {
        if ($transport !== null) {
            return new Mailer($transport);
        }

        if (!isset($this->mailerConfiguration['dsn'])) {
            throw new InvalidMailerConfigurationException('No DSN configured for Neos.SymfonyMailer', 1739540476);
        }

        if (($this->mailerConfiguration['transport']['createHttpClient'] ?? false) === true) {
            return new Mailer(
                Transport::fromDsn(
                    $this->mailerConfiguration['dsn'],
                    client: HttpClient::create()
                )
            );
        }

        return new Mailer(Transport::fromDsn($this->mailerConfiguration['dsn']));
    }
}
