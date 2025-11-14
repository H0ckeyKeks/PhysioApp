<?php

namespace App\DataFixtures;

use App\Entity\Role;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class RoleFixtures extends Fixture
{
    public const ROLE_ADMIN_REFERENCE = 'role-admin';
    public const ROLE_ASSISTANT_REFERENCE = 'role-assistant';
    public const ROLE_THERAPIST_REFERENCE = 'role-therapist';

    public function load(ObjectManager $manager): void
    {
        // Admin
        $roleAdmin = new Role("ROLE_ADMIN");
        $manager->persist($roleAdmin);
        $this->addReference(self::ROLE_ADMIN_REFERENCE, $roleAdmin);

        // Assistant
        $roleAssistant = new Role("ROLE_ASSISTANT");
        $manager->persist($roleAssistant);
        $this->addReference(self::ROLE_ASSISTANT_REFERENCE, $roleAssistant);

        // Therapist
        $roleTherapist = new Role("ROLE_THERAPEUT");
        $manager->persist($roleTherapist);
        $this->addReference(self::ROLE_THERAPIST_REFERENCE, $roleTherapist);

        $manager->flush();
    }
}
