<?php

declare(strict_types=1);

namespace App\Service\Notification;

final readonly class NotifierFactory
{
    public function __construct(private NotifierRegistry $registry)
    {
    }

    public function forChannel(string $channel): NotifierInterface
    {
        return $this->registry->get($channel);
    }
}
