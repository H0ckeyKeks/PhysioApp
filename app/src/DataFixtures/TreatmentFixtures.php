<?php

namespace App\DataFixtures;

use App\Entity\Treatment;
use App\Entity\Patient;
use App\Entity\Room;
use App\Entity\Prescription;
use App\Entity\Signature;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class TreatmentFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $patients = [
            $this->getReference(PatientFixtures::PATIENT_REFERENCE_PREFIX . '0', Patient::class),
            $this->getReference(PatientFixtures::PATIENT_REFERENCE_PREFIX . '1', Patient::class),
            $this->getReference(PatientFixtures::PATIENT_REFERENCE_PREFIX . '2', Patient::class),
            $this->getReference(PatientFixtures::PATIENT_REFERENCE_PREFIX . '3', Patient::class),
        ];

        $rooms = [
            $this->getReference(RoomFixtures::ROOM_1_REFERENCE, Room::class),
            $this->getReference(RoomFixtures::ROOM_2_REFERENCE, Room::class),
            $this->getReference(RoomFixtures::ROOM_3_REFERENCE, Room::class),
            $this->getReference(RoomFixtures::ROOM_4_REFERENCE, Room::class),
        ];

        $prescriptions = [
            $this->getReference(PrescriptionFixtures::PRESCRIPTION_PHYSICAL_REFERENCE, Prescription::class),
            $this->getReference(PrescriptionFixtures::PRESCRIPTION_MANUAL_REFERENCE, Prescription::class),
            $this->getReference(PrescriptionFixtures::PRESCRIPTION_LYMPH_REFERENCE, Prescription::class),
            $this->getReference(PrescriptionFixtures::PRESCRIPTION_ELECTRO_REFERENCE, Prescription::class),
        ];

        // types of treatments
        $treatmentTypes = [
            'Massage',
            'Krankengymnastik',
            'Manuelle Therapie',
            'Lymphdrainage',
            'Wärmetherapie',
            'Elektrotherapie',
            'Fangopackung',
        ];

        $places = ['Praxis', 'Hausbesuch'];
        $signatureTypes = ['digital', 'analog'];

        // Create 20 Treatments
        for ($i = 0; $i < 20; $i++) {
            // Create signature object
            $signature = new \ReflectionClass(Signature::class)->newInstanceWithoutConstructor();

            // Set necessary fields manually
            $reflection = new \ReflectionClass(Signature::class);

            // Set type
            $typeProperty = $reflection->getProperty('type');
            $typeProperty->setAccessible(true);
            $typeProperty->setValue($signature, $signatureTypes[array_rand($signatureTypes)]);

            // Set signature (placeholder signature)
            $signatureProperty = $reflection->getProperty('signature');
            $signatureProperty->setAccessible(true);
            $signatureProperty->setValue($signature, 'Placeholder Signatur ' . $i);

            // Set createdAt
            $createdAtProperty = $reflection->getProperty('createdAt');
            $createdAtProperty->setAccessible(true);
            $createdAtProperty->setValue($signature, new \DateTimeImmutable());

            // Create treatment with signature
            $treatment = new Treatment(
                $rooms[array_rand($rooms)],
                $patients[array_rand($patients)],
                $signature,
                $prescriptions[array_rand($prescriptions)]
            );

            // Set treatment data
            $treatment->setType($treatmentTypes[array_rand($treatmentTypes)]);
            $treatment->setPlace($places[array_rand($places)]);

            // Set random date
            $randomDays = rand(0, 30);
            $treatment->setDate((new \DateTimeImmutable())->modify("+{$randomDays} days"));

            // Set random time
            $randomHour = rand(8, 17);
            $randomMinute = rand(0, 3) * 15; // 0, 15, 30, 45
            $treatment->setTime(new \DateTimeImmutable(sprintf('%02d:%02d', $randomHour, $randomMinute)));

            // Set duration
            $durations = [15, 25, 30, 60];
            $treatment->setDuration($durations[array_rand($durations)]);

            // Set treatment in signature
            $treatmentProperty = $reflection->getProperty('treatment');
            $treatmentProperty->setAccessible(true);
            $treatmentProperty->setValue($signature, $treatment);

            $manager->persist($signature);
            $manager->persist($treatment);

            echo "✅ Treatment {$i} erstellt\n";
        }

        $manager->flush();
        echo "✅ Alle 20 Treatments erfolgreich geladen!\n";
    }

    public function getDependencies(): array
    {
        return [
            PatientFixtures::class,
            PrescriptionFixtures::class,
            RoomFixtures::class,
        ];
    }
}
