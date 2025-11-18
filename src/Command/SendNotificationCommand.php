<?php

declare(strict_types=1);

namespace App\Command;

use App\Repository\PostRepository;
use App\Repository\UserRepository;
use App\Service\PostService;
use App\Service\Notification\NotifierFactory;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:send-notifications',
    description: 'Send notifications about the latest post to a group.',
)]
final class SendNotificationCommand extends Command
{
    public function __construct(
        private readonly PostRepository $postRepo,
        private readonly UserRepository $userRepo,
        private readonly NotifierFactory $notifier,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('groupId', InputArgument::REQUIRED, 'Group ID')
            ->addArgument('channel', InputArgument::REQUIRED, 'Channel: email|sms');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $groupId = (int)$input->getArgument('groupId');
        $channel = $input->getArgument('channel');

        $post  = $this->postRepo->getLatestPost();

        if (!$post) {
            $output->writeln('<error>No posts found.</error>');
            return Command::FAILURE;
        }

        $users = $this->userRepo->getUsersByGroup($groupId);

        $message = sprintf("A new post titled '%s' has been published.", $post->getTitle());

        $notifier = $this->notifier->forChannel($channel);

        foreach ($users as $user) {
            $notifier->notify($user, $message, ['subject' => 'New post notification']);
        }

        $output->writeln(sprintf('Notifications sent to group %d via %s.', $groupId, $channel));

        return Command::SUCCESS;
    }
}
