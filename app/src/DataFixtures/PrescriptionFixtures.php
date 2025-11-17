<?php

namespace App\DataFixtures;

use App\Entity\Prescription;
use App\Entity\Patient;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class PrescriptionFixtures extends Fixture implements DependentFixtureInterface
{
    public const PRESCRIPTION_PHYSICAL_REFERENCE = 'prescription-physical';
    public const PRESCRIPTION_MANUAL_REFERENCE = 'prescription-manual';
    public const PRESCRIPTION_LYMPH_REFERENCE = 'prescription-lymph';
    public const PRESCRIPTION_ELECTRO_REFERENCE = 'prescription-electro';

    public function load(ObjectManager $manager): void
    {
        // Reference to patients from PatientFixtures
        $patient1 = $this->getReference('patient-0', Patient::class);
        $patient2 = $this->getReference('patient-1', Patient::class);
        $patient3 = $this->getReference('patient-2', Patient::class);
        $patient4 = $this->getReference('patient-3', Patient::class);

        $physicalTherapy = new Prescription(
            $patient1,
            "Krankengymnastik",
            "Schulteroperation",
            "Dr. Schmidt",
            new \DateTimeImmutable('2025-11-01'),
            6,
            250.00,
            "offen"
        );
        $manager->persist($physicalTherapy);
        $this->addReference(self::PRESCRIPTION_PHYSICAL_REFERENCE, $physicalTherapy);

        $manualTherapy = new Prescription(
            $patient2,
            "Manuelle Therapie",
            "Hexenschuss",
            "Dr. Becker",
            new \DateTimeImmutable('2025-10-25'),
            8,
            200.00,
            "offen"
        );
        $manager->persist($manualTherapy);
        $this->addReference(self::PRESCRIPTION_MANUAL_REFERENCE, $manualTherapy);

        $lymphDrainage = new Prescription(
            $patient3,
            "Lymphdrainage",
            "Knieoperation",
            "Dr. Sauer",
            new \DateTimeImmutable('2025-10-15'),
            rand(5, 12),
            floatval(rand(100, 300)),
            "offen"
        );
        $manager->persist($lymphDrainage);
        $this->addReference(self::PRESCRIPTION_LYMPH_REFERENCE, $lymphDrainage);

        $electroTherapeutics = new Prescription(
            $patient4,
            "Elektrotherapie",
            "Chronische Rückenschmerzen",
            "Dr. Dreck",
            new \DateTimeImmutable('2025-11-05'),
            rand(5, 12),
            floatval(rand(100, 300)),
            "offen"
        );
        $manager->persist($electroTherapeutics);
        $this->addReference(self::PRESCRIPTION_ELECTRO_REFERENCE, $electroTherapeutics);

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            PatientFixtures::class,
        ];
    }
}
