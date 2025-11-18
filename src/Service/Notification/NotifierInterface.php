<?php

declare(strict_types=1);

namespace App\Service\Notification;

use App\Entity\User;

interface NotifierInterface
{
    public function getChannel(): string;

    /**
     * @param array<string, mixed> $context
     */
    public function notify(User $user, string $message, array $context = []): void;
}
