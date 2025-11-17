<?php

namespace App\DataFixtures;

use App\Entity\Practice;
use App\Entity\Room;
use App\DataFixtures\PracticeFixtures;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class RoomFixtures extends Fixture implements DependentFixtureInterface
{
    public const ROOM_1_REFERENCE = 'room-1';
    public const ROOM_2_REFERENCE = 'room-2';
    public const ROOM_3_REFERENCE = 'room-3';
    public const ROOM_4_REFERENCE = 'room-4';

    public function load(ObjectManager $manager): void
    {
        // Get practice reference
        $practice = $this->getReference(PracticeFixtures::PRACTICE_REFERENCE, Practice::class);

        // Create rooms, set references
        $room1 = new Room($practice, "Raum 1", "Liege, Gymnastikbälle", 2, false);
        $manager->persist($room1);
        $this->addReference(self::ROOM_1_REFERENCE, $room1);

        $room2 = new Room($practice, "Raum 2", "Studiogeräte", 5, false);
        $manager->persist($room2);
        $this->addReference(self::ROOM_2_REFERENCE, $room2);

        $room3 = new Room($practice, "Raum 3", "Massageliege, Therabänder", 2, false);
        $manager->persist($room3);
        $this->addReference(self::ROOM_3_REFERENCE, $room3);

        $room4 = new Room($practice, "Raum 4", "Liege, Gymnastikbälle", 2, false);
        $manager->persist($room4);
        $this->addReference(self::ROOM_4_REFERENCE, $room4);

        $manager->flush();
    }

    public function getDependencies(): array
    {
        // Practice has to be loaded fist
        return [
            PracticeFixtures::class,
        ];
    }
}
