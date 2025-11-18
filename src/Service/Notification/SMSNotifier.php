<?php

declare(strict_types=1);

namespace App\Service\Notification;

use App\Entity\User;

final class SMSNotifier implements NotifierInterface
{
    public function getChannel(): string
    {
        return 'SMS';
    }

    public function notify(User $user, string $message, array $context = []): void
    {
        $phone = $user->getPhone();

        if (! $phone) {
            return;
        }

        // For demo purpases no implementation; it would require dealing with SMS sending providers
    }
}
