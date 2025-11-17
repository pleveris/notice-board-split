<?php

declare(strict_types=1);

namespace App\Service\Notification;

use App\Entity\User;

final class SMSNotifier
{
    public function notify(User $user, string $message): void
    {
        $phone = $user->getPhone();

        if (! $phone) {
            return;
        }

        // For demlo purpases no implementation; it would require dealing with SMS sending providers
    }
}
