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

use Neos\SymfonyMailer\Exception\InvalidMailerConfigurationException;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport\TransportInterface;

interface MailerServiceInterface
{
    /**
     * Returns a mailer instance with the given transport or the configured default transport.
     *
     * @throws InvalidMailerConfigurationException
     */
    public function getMailer(?TransportInterface $transport = null): Mailer;
}