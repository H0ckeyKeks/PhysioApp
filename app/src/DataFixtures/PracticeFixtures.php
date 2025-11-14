<?php

namespace App\DataFixtures;

use App\Entity\Practice;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class PracticeFixtures extends Fixture
{
    public const PRACTICE_REFERENCE = 'practice';

    public function load(ObjectManager $manager): void
    {
        $practice = new Practice(
            "Praxis KernGesund",
            "Weidenweg",
            "37 - 39",
            "12345",
            "Musterstadt",
            "02563/123987",
            "info@kern-gesund.de",
            "DE123456789",
            "Deutsche Bank: DE12 3456 7890 1234 5678 90"
        );

        $manager->persist($practice);

        // Set reference for other fixtures
        $this->addReference(self::PRACTICE_REFERENCE, $practice);

        $manager->flush();
    }
}

