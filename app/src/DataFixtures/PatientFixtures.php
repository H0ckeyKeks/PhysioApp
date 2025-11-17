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
        $housenumbers = ["2", "25", "36 b", "64"];

        // Referencing health insurance
        $tkk = $this->getReference(HealthInsuranceFixtures::TKK_REFERENCE, HealthInsurance::class);
        $barmer = $this->getReference(HealthInsuranceFixtures::BARMER_REFERENCE, HealthInsurance::class);

        foreach ($surnames as $i => $surname) {
            $patient = new Patient(
                ($i % 2 === 0 ? $tkk : $barmer),
                $surname,
                $names[$i],
                $birthdays[$i],
                $streets[$i],
                $housenumbers[$i],
                $zipcodes[$i],
                $cities[$i],
                "0123456789" . $i,
                strtolower($names[$i] . "." . $surname . "@example.com"),
                "INS" . $i
            );

            $manager->persist($patient);

            // Set reference for other fixtures
            $this->addReference(self::PATIENT_REFERENCE_PREFIX . $i, $patient);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            HealthInsuranceFixtures::class, // HealthInsurance has to be loaded first
        ];
    }
}
