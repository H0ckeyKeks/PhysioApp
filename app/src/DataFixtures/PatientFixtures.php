<?php

namespace App\DataFixtures;

use App\Entity\Patient;
use App\Entity\HealthInsurance;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class PatientFixtures extends Fixture implements DependentFixtureInterface
{
    public const PATIENT_REFERENCE_PREFIX = 'patient-';

    public function load(ObjectManager $manager): void
    {
        $surnames = ['Müller', 'Schmidt', 'Schneider', 'Fischer'];
        $names = ['Max', 'Anna', 'Paul', 'Laura'];
        $cities = ['Berlin', 'Hamburg', 'München', 'Köln'];
        $zipcodes = ["12487", "20359", "80796", "50667"];
        $streets = ["Lerchenweg", "Konrad-Adenauer-Ring", "Mühlenweg", "Eschke"];
        $birthdays = ["1990-05-24", "1971-07-07", "1994-06-16", "1980-05-30"];

        // HealthInsurance aus Fixture referenzieren
        $tkk = $this->getReference(HealthInsuranceFixtures::TKK_REFERENCE, HealthInsurance::class);
        $barmer = $this->getReference(HealthInsuranceFixtures::BARMER_REFERENCE, HealthInsurance::class);

        foreach ($surnames as $i => $surname) {
            $patient = new Patient();
            $patient->setSurName($surname);
            $patient->setName($names[$i]);
            $patient->setDateOfBirth(new \DateTimeImmutable($birthdays[$i]));
            $patient->setStreet($streets[$i]);
            $patient->setStreetNumber((string)($i + 1));
            $patient->setZipCode($zipcodes[$i]);
            $patient->setCity($cities[$i]);
            $patient->setTelephone("0123456789" . $i);
            $patient->setEmail(strtolower($names[$i]) . "." . strtolower($surname) . "@example.com");
            $patient->setInsuranceNumber("INS" . $i);
            $patient->setHealthInsurance($i % 2 === 0 ? $tkk : $barmer);

            $manager->persist($patient);

            // Set reference for other fixtures
            $this->addReference(self::PATIENT_REFERENCE_PREFIX . $i, $patient);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            HealthInsuranceFixtures::class, // HealthInsurance muss zuerst geladen werden
        ];
    }
}
