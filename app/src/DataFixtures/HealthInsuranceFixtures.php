<?php

namespace App\DataFixtures;

use App\Entity\HealthInsurance;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class HealthInsuranceFixtures extends Fixture
{
    public const TKK_REFERENCE = 'healthinsurance-tkk';
    public const BARMER_REFERENCE = 'healthinsurance-barmer';

    public function load(ObjectManager $manager): void
    {
        // Techniker Krankenkasse
        $tkk = new HealthInsurance(
            "Techniker Krankenkasse (TKK)",
            " ",
            " ",
            "20910",
            "Hamburg"
        );
        $manager->persist($tkk);
        $this->addReference(self::TKK_REFERENCE, $tkk);

        // BARMER
        $barmer = new HealthInsurance(
            "BARMER",
            "Axel-Springer-Straße",
            "44",
            "10969",
            "Berlin"
        );
        $manager->persist($barmer);
        $this->addReference(self::BARMER_REFERENCE, $barmer);

        $manager->flush();
    }
}
