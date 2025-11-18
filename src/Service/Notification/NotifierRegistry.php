<?php

declare(strict_types=1);

namespace App\Service\Notification;

final class NotifierRegistry
{
    /** @var array<string, NotifierInterface> */
    private array $notifiers = [];

    /**
     * @param iterable<NotifierInterface> $notifiers
     */
    public function __construct(iterable $notifiers)
    {
        foreach ($notifiers as $notifier) {
            $channel = $notifier->getChannel();
            if (isset($this->notifiers[$channel])) {
                throw new \LogicException(sprintf(
                    'Notifier for channel "%s" is already registered (%s)',
                    $channel,
                    $this->notifiers[$channel]::class
                ));
            }

            $this->notifiers[$channel] = $notifier;
        }
    }

    public function get(string $channel): NotifierInterface
    {
        if (!isset($this->notifiers[$channel])) {
            throw new \InvalidArgumentException(sprintf('Unknown notifier channel "%s"', $channel));
        }

        return $this->notifiers[$channel];
    }

    /**
     * @return string[]
     */
    public function getSupportedChannels(): array
    {
        return array_keys($this->notifiers);
    }
}
