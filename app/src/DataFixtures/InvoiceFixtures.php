<?php

namespace App\DataFixtures;

use App\Entity\Invoice;
use App\Entity\Patient;
use App\Entity\Prescription;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class InvoiceFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        // References
        $patient1 = $this->getReference(PatientFixtures::PATIENT_REFERENCE_PREFIX . '0', Patient::class);
        $patient2 = $this->getReference(PatientFixtures::PATIENT_REFERENCE_PREFIX . '1', Patient::class);

        $prescription1 = $this->getReference(PrescriptionFixtures::PRESCRIPTION_PHYSICAL_REFERENCE, Prescription::class);
        $prescription2 = $this->getReference(PrescriptionFixtures::PRESCRIPTION_MANUAL_REFERENCE, Prescription::class);

        // Create invoices
        $invoice1 = new Invoice(
            'RE-2025-001',
            $patient1,
            new \DateTime('2025-11-15'),
            '250.00',
            'offen'
        );
        $invoice1->setPrescription($prescription1);
        $invoice1->setNotes('Krankengymnastik nach Schulteroperation - 6 Sitzungen');

        $manager->persist($invoice1);

        $invoice2 = new Invoice(
            'RE-2025-002',
            $patient2,
            new \DateTime('2025-11-20'),
            '200.00',
            'bezahlt'
        );
        $invoice2->setPrescription($prescription2);
        $invoice2->setNotes('Manuelle Therapie - 8 Sitzungen');

        $manager->persist($invoice2);

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            PatientFixtures::class,
            PrescriptionFixtures::class,
        ];
    }
}
