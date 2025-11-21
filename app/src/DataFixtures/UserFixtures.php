<?php

namespace App\DataFixtures;

use App\Entity\Practice;
use App\Entity\Role;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class UserFixtures extends Fixture implements DependentFixtureInterface
{
    public const ADMIN_USER_REFERENCE = 'user-admin';

    public function load(ObjectManager $manager): void
    {
        // Get the Practice reference
        $practice = $this->getReference(PracticeFixtures::PRACTICE_REFERENCE, Practice::class);

        // Admin User
        $admin = new User(
            "Michael Bauer",
            password_hash('administrator', PASSWORD_BCRYPT),
            $this->getReference(RoleFixtures::ROLE_ADMIN_REFERENCE, Role::class),
            $practice
        );
        $admin->setMustChangePassword(false);
        $manager->persist($admin);
        $this->addReference(self::ADMIN_USER_REFERENCE, $admin);

        // Therapists
        $therapistNames = ["T. Hoffmann", "M. Weber", "C. Schulz", "L. Fischer"];
        $passwordsTherapists = ["123456789", "ChangeMyPassword", "OneTwoThree4Five", "ThisIsN0tAG00dPassword"];
        foreach ($therapistNames as $i => $name) {
            $therapistUser = new User(
                $name,
                password_hash($passwordsTherapists[$i], PASSWORD_BCRYPT),
                $this->getReference(RoleFixtures::ROLE_THERAPIST_REFERENCE, Role::class),
                $practice
            );
            $therapistUser->setMustChangePassword(false);
            $manager->persist($therapistUser);
            $this->addReference('user-therapist-' . $i, $therapistUser);
        }

        // Assistants
        $assistantNames = ["P. Meyer", "S. Müller", "J. Schmidt", "A. Bauer"];
        $passwordsAssistants = ["password123", "testpassword", "testing", "example"];
        foreach ($assistantNames as $i => $name) {
            $assistantUser = new User(
                $name,
                password_hash($passwordsAssistants[$i], PASSWORD_BCRYPT),
                $this->getReference(RoleFixtures::ROLE_ASSISTANT_REFERENCE, Role::class),
                $practice
            );
            $assistantUser->setMustChangePassword(false);
            $manager->persist($assistantUser);
            $this->addReference('user-assistant-' . $i, $assistantUser);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            RoleFixtures::class,       // Roles must be loaded first
            PracticeFixtures::class,   // Practice must be loaded before assigning to users
        ];
    }
}
