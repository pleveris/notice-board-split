<?php

declare(strict_types=1);

namespace App\Service\Notification;

use App\Entity\User;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

final class EmailNotifier implements NotifierInterface
{
    public function __construct(private MailerInterface $mailer) {}

    public function getChannel(): string
    {
        return 'email';
    }

    public function notify(User $user, string $message, array $context = []): void
    {
        if (!$user->getEmail()) {
            return;
        }

        $email = (new Email())
            ->to($user->getEmail())
            ->subject(array_key_exists('subject', $context) ? $context['subject'] : '(No Subject)')
            ->text($message);

        $this->mailer->send($email);
    }
}
