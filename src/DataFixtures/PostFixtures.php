<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Post;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class PostFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $post = (new Post())
            ->setTitle('Title')
            ->setContent('Content')
        ;
        $manager->persist($post);
        $manager->flush();
    }
}
