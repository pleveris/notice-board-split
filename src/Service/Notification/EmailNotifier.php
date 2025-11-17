<?php

declare(strict_types=1);

namespace App\Service\Notification;

use App\Entity\User;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

final class EmailNotifier
{
    public function __construct(private MailerInterface $mailer) {}

    public function notify(User $user, string $subject, string $message): void
    {
        if (!$user->getEmail()) {
            return;
        }

        $email = (new Email())
            ->to($user->getEmail())
            ->subject($subject)
            ->text($message);

        $this->mailer->send($email);
    }
}
