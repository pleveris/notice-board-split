<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\RoleEnum;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class UserFixtures extends Fixture
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $this->loadUser($manager);
    }

    protected function loadUser(ObjectManager $manager): void
    {
        $user = (new User())
        ->setUsername('testUser')
        ->setRoles([RoleEnum::USER->value]);
        $user->setPassword($this->passwordHasher->hashPassword($user, 'admin123!'));
        $manager->persist($user);

        $manager->flush();
    }
}
