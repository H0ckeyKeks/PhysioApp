<?php

namespace App\DataFixtures;

use App\Entity\TherapyReport;
use App\Entity\Treatment;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class ReportFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        // Retrieve treatments from database
        $treatments = $manager->getRepository(Treatment::class)->findAll();

        if (empty($treatments)) {
            echo "⚠️  Keine Treatments gefunden - bitte TreatmentFixtures zuerst laden!\n";
            return;
        }

        // Retrieve user for createdBy
        $user = $manager->getRepository(User::class)->findOneBy([]);
        $createdBy = $user ? $user->getUserIdentifier() : 'admin@example.com';


        $reportTexts = [
            // Report 1
            "Patient kam heute zur Kontrolluntersuchung nach Schulteroperation.\n\n" .
            "Befund: Die Beweglichkeit der Schulter hat sich deutlich verbessert. " .
            "Flexion bis 140°, Abduktion bis 130° möglich. Keine Schmerzen bei passiver Bewegung. " .
            "Aktive Bewegungen noch eingeschränkt durch muskuläre Schwäche.\n\n" .
            "Behandlung: Mobilisation des Schultergelenks, aktive Übungen zur Kräftigung der Rotatorenmanschette. " .
            "Dehnübungen für die verkürzte Muskulatur. Patient zeigt gute Mitarbeit.\n\n" .
            "Prognose: Fortschritte sind gut erkennbar. Weitere 4-6 Behandlungen empfohlen.",

            // Report 2
            "Erstbehandlung nach längerem Krankenhausaufenthalt.\n\n" .
            "Anamnese: Patient berichtet über starke Verspannungen im Nacken-Schulter-Bereich " .
            "sowie Kopfschmerzen. Beschwerden bestehen seit ca. 3 Wochen.\n\n" .
            "Befund: Deutliche Verhärtungen der Nackenmuskulatur beidseits, " .
            "eingeschränkte HWS-Rotation nach rechts. Druckschmerz über Trapezius-Ansatz.\n\n" .
            "Behandlung: Manuelle Therapie zur Mobilisation der HWS, Triggerpunkt-Behandlung, " .
            "Wärmeanwendung. Patient wurde über Eigenübungen aufgeklärt.\n\n" .
            "Weiteres Vorgehen: 2x wöchentlich Behandlung für zunächst 2 Wochen.",

            // Report 3
            "Verlaufskontrolle nach 8 Behandlungen.\n\n" .
            "Subjektiv: Patient gibt deutliche Verbesserung der Beschwerden an. " .
            "Schmerzen nur noch bei längerer Belastung vorhanden (VAS 2/10).\n\n" .
            "Objektiv: Muskulatur deutlich gelockert, Beweglichkeit wiederhergestellt. " .
            "Funktionstest zeigt gute Fortschritte. Patient führt Eigenübungen regelmäßig durch.\n\n" .
            "Empfehlung: Behandlungsserie kann nach 2 weiteren Terminen abgeschlossen werden. " .
            "Patient sollte Eigenübungen selbstständig fortführen."
        ];


        for ($i = 0; $i < 3 && $i < count($treatments); $i++) {
            $treatment = $treatments[array_rand($treatments)];

            // Check if there is already a report for the treatment
            $existingReport = $manager->getRepository(TherapyReport::class)
                ->findOneBy(['treatment' => $treatment]);

            if ($existingReport) {
                echo "ℹ️  Treatment {$treatment->getId()} hat bereits einen Bericht - überspringe\n";
                continue;
            }

            $report = new TherapyReport(
                $treatment,
                $reportTexts[$i],
                $createdBy
            );

            $manager->persist($report);

            echo "✅ Therapiebericht erstellt für Treatment {$treatment->getId()}\n";
        }

        $manager->flush();
        echo "✅ Alle Therapieberichte erfolgreich geladen!\n";
    }

    public function getDependencies(): array
    {
        return [
            TreatmentFixtures::class,
            UserFixtures::class,
        ];
    }
}
