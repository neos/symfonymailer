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
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport\TransportInterface;

/**
 * @deprecated will be removed in future versions. Use the MailerServiceInterface instead which provides a configurable default mailer.
 */
#[Flow\Scope("singleton")]
class MailerService
{
    #[Flow\Inject]
    protected MailerServiceInterface $defaultMailerService;

    public function getMailer(?TransportInterface $transport = null): Mailer
    {
        return $this->defaultMailerService->getMailer($transport);
    }
}
