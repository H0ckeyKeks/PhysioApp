<?php

namespace App\DataFixtures;

use App\Entity\Practice;
use App\Entity\Therapist;
use App\Entity\User;
use App\Entity\Role;
use App\DataFixtures\PracticeFixtures;
use App\DataFixtures\RoleFixtures;
use App\DataFixtures\UserFixtures;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class TherapistFixtures extends Fixture implements DependentFixtureInterface
{
    public const THERAPIST_1_REFERENCE = 'therapist-1';
    public const THERAPIST_2_REFERENCE = 'therapist-2';
    public const THERAPIST_3_REFERENCE = 'therapist-3';
    public const THERAPIST_4_REFERENCE = 'therapist-4';

    public function load(ObjectManager $manager): void
    {
        // Get references
        $practice = $this->getReference(PracticeFixtures::PRACTICE_REFERENCE, Practice::class);
        $roleTherapist = $this->getReference(RoleFixtures::ROLE_THERAPIST_REFERENCE, Role::class);
        $user1 = $this->getReference('user-therapist-0', User::class);
        $user2 = $this->getReference('user-therapist-1', User::class);
        $user3 = $this->getReference('user-therapist-2', User::class);
        $user4 = $this->getReference('user-therapist-3', User::class);

        // Create therapists
        $therapist1 = new Therapist($practice, $roleTherapist,$user1, "Sportphysiotherapie", "Kinesiotaping");
        $manager->persist($therapist1);
        $this->addReference(self::THERAPIST_1_REFERENCE, $therapist1);

        $therapist2 = new Therapist($practice, $roleTherapist, $user2, "Schmerztherapie", "Hydrotherapie");
        $manager->persist($therapist2);
        $this->addReference(self::THERAPIST_2_REFERENCE, $therapist2);

        $therapist3 = new Therapist($practice, $roleTherapist, $user3, "Atemtherapie, Schmerztherapie", "Kinesiotaping, Elektrotherapie");
        $manager->persist($therapist3);
        $this->addReference(self::THERAPIST_3_REFERENCE, $therapist3);

        $therapist4 = new Therapist($practice, $roleTherapist, $user4,  "Orthopädie", "Hydrotherapie, Manualtherapie");
        $manager->persist($therapist4);
        $this->addReference(self::THERAPIST_4_REFERENCE, $therapist4);

        $manager->flush();
    }

    public function getDependencies(): array
    {
        // Practice needs to be loaded first
        return [
            PracticeFixtures::class,
            UserFixtures::class,
            RoleFixtures::class,
        ];
    }
}
