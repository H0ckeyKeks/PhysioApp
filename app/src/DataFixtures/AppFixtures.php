<?php

namespace App\DataFixtures;

use App\Entity\HealthInsurance;
use App\Entity\Patient;
use App\Entity\Room;
use App\Entity\Therapist;
use App\Entity\Treatment;
use App\Entity\Appointment;
use App\Entity\Practice;
use App\Entity\User;
use App\Entity\Role;
use App\Entity\Prescription;
use DateTimeImmutable;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Example data
        $surnames = ['Müller', 'Schmidt', 'Schneider', 'Fischer'];
        $names = ['Max', 'Anna', 'Paul', 'Laura'];
        $cities = ['Berlin', 'Hamburg', 'München', 'Köln'];
        $zipcodes = ["12487", "20359", "80796", "50667"];
        $streets = ["Lerchenweg", "Konrad-Adenauer-Ring", "Mühlenweg", "Eschke"];
        $birthdays = ["1990-05-24", "1971-07-07", "1994-06-16", "1980-05-30"];
        $assistants = ["P. Meyer", "S. Müller", "J. Schmidt", "A. Bauer"];
        $therapistNames = ["T. Hoffmann", "M. Weber", "C. Schulz", "L. Fischer"];
        $status = ["geplant", "bestätigt", "abgesagt", "durchgeführt"];
        $passwords_assist = ["password123", "testpassword", "testing", "example"];
        $passwords_therapists = ["123456789", "ChangeMyPassword", "OneTwoThree4Five", "ThisIsN0tAG00dPassword"];

        // Health insurances for every user to use
        $techniker = new HealthInsurance();
        $techniker->setName("Techniker Krankenkasse (TKK)");
        $techniker->setStreet("");
        $techniker->setStreetNumber("");
        $techniker->setZipCode("20910");
        $techniker->setCity("Hamburg");
        $manager->persist($techniker);

        $barmer = new HealthInsurance();
        $barmer->setName("BARMER");
        $barmer->setStreet("Axel-Springer-Straße");
        $barmer->setStreetNumber("44");
        $barmer->setZipCode("10969");
        $barmer->setCity("Berlin");
        $manager->persist($barmer);

        // Practice
        $practice = new Practice();
        $practice->setName("Praxis KernGesund");
        $practice->setStreet("Weidenweg");
        $practice->setStreetNumber("37 - 39");
        $practice->setZipCode("12345");
        $practice->setCity("Musterstadt");
        $practice->setTelephone("02563/123987");
        $practice->setEmail("info@kern-gesund.de");
        $practice->setTaxNumber("DE123456789");
        $practice->setBankAccount("Deutsche Bank: DE12 3456 7890 1234 5678 90");
        $manager->persist($practice);

        // Rooms
        $room1 = new Room();
        $room1->setPractice($practice);
        $room1->setLabel("Raum 1");
        $room1->setEquipment("Liege, Gymnastikbälle");
        $room1->setCapacity(2);
        $room1->setAvailability(false);
        $manager->persist($room1);

        $room2 = new Room();
        $room2->setPractice($practice);
        $room2->setLabel("Raum 2");
        $room2->setEquipment("Studiogeräte");
        $room2->setCapacity(5);
        $room2->setAvailability(false);
        $manager->persist($room2);

        $room3 = new Room();
        $room3->setPractice($practice);
        $room3->setLabel("Raum 3");
        $room3->setEquipment("Massageliege, Therabänder");
        $room3->setCapacity(2);
        $room3->setAvailability(false);
        $manager->persist($room3);

        $room4 = new Room();
        $room4->setPractice($practice);
        $room4->setLabel("Raum 4");
        $room4->setEquipment("Liege, Gymnastikbälle");
        $room4->setCapacity(2);
        $room4->setAvailability(false);
        $manager->persist($room4);

        $rooms = [$room1, $room2, $room3, $room4];


        // Therapists
        $therapist1 = new Therapist();
        $therapist1->setPractice($practice);
        $therapist1->setSubject("Sportphysiotherapie");
        $therapist1->setQualifications("Kinesiotaping");
        $therapist1->setPractice($practice);
        $manager->persist($therapist1);

        $therapist2 = new Therapist();
        $therapist2->setPractice($practice);
        $therapist2->setSubject("Schmerztherapie");
        $therapist2->setQualifications("Hydrotherapie");
        $therapist2->setPractice($practice);
        $manager->persist($therapist2);

        $therapist3 = new Therapist();
        $therapist3->setPractice($practice);
        $therapist3->setSubject("Atemtherapie, Schmerztherapie");
        $therapist3->setQualifications("Kinesiotaping, Elektrotherapie");
        $therapist3->setPractice($practice);
        $manager->persist($therapist3);

        $therapist4 = new Therapist();
        $therapist4->setPractice($practice);
        $therapist4->setSubject("Orthopädie");
        $therapist4->setQualifications("Hydrotherapie, Manualtherapeut");
        $therapist4->setPractice($practice);
        $manager->persist($therapist4);

        $therapists = [$therapist1, $therapist2, $therapist3, $therapist4];


        // Adding rooms and therapists to practice
        $practice->addTherapist($therapists[0]);
        $practice->addTherapist($therapists[1]);
        $practice->addTherapist($therapists[2]);
        $practice->addTherapist($therapists[3]);
        $practice->addRoom($rooms[0]);
        $practice->addRoom($rooms[1]);
        $practice->addRoom($rooms[2]);
        $practice->addRoom($rooms[3]);
        $manager->persist($practice);


        // Prescription
        $physicalTherapy = new Prescription();
        $physicalTherapy->setType("Krankengymnastik");
        $physicalTherapy->setDiagnosis("Schulteroperation");
        $physicalTherapy->setPrescribingPhysician("Dr. Schmidt");
        $physicalTherapy->setDate(new DateTimeImmutable(2025-11-01));
        $physicalTherapy->setNumberOfTreatments(6);
        $physicalTherapy->setPrescriptionCost(250.00);
        $physicalTherapy->setStatus("offen");
        $manager->persist($physicalTherapy);

        $manualTherapy = new Prescription();
        $manualTherapy->setType("Manuelle Therapie");
        $manualTherapy->setDiagnosis("Hexenschuss");
        $manualTherapy->setPrescribingPhysician("Dr. Becker");
        $manualTherapy->setDate(new DateTimeImmutable(2025-10-25));
        $manualTherapy->setNumberOfTreatments(8);
        $manualTherapy->setPrescriptionCost(200.00);
        $manualTherapy->setStatus("offen");
        $manager->persist($manualTherapy);

        $lymphdrainage = new Prescription();
        $lymphdrainage->setType('Lymphdrainage');
        $lymphdrainage->setDiagnosis('Knieoperation');
        $lymphdrainage->setPrescribingPhysician('Dr. Sauer');
        $lymphdrainage->setDate(new \DateTimeImmutable('2025-10-15'));
        $lymphdrainage->setNumberOfTreatments(rand(5, 12));
        $lymphdrainage->setPrescriptionCost(floatval(rand (100, 300)));
        $lymphdrainage->setStatus('offen');
        $manager->persist($lymphdrainage);

        $electrotherapeutics = new Prescription();
        $electrotherapeutics->setType('Elektrotherapie');
        $electrotherapeutics->setDiagnosis('Chronische Rückenschmerzen');
        $electrotherapeutics->setPrescribingPhysician('Dr. Dreck');
        $electrotherapeutics->setDate(new \DateTimeImmutable('2025-11-05'));
        $electrotherapeutics->setNumberOfTreatments(rand(5, 12));
        $electrotherapeutics->setPrescriptionCost(floatval(rand (100, 300)));
        $electrotherapeutics->setStatus('offen');
        $manager->persist($electrotherapeutics);

        $prescriptions = [$physicalTherapy, $manualTherapy, $lymphdrainage, $electrotherapeutics];


        // Role
        $roleAdmin= new Role();
        $roleAdmin->setRolename("Administrator");
        $manager->persist($roleAdmin);

        $roleAssistant = new Role();
        $roleAssistant->setRolename("Assistant");
        $manager->persist($roleAssistant);

        $roleTherapist = new Role();
        $roleTherapist->setRolename("Therapist");
        $manager->persist($roleTherapist);


        // User
        $admin = new User();
        $admin->setName('Michael Bauer');
        $admin->setPasswordHash(password_hash('administrator', PASSWORD_BCRYPT));
        $admin->setRole($roleAdmin);
        $admin->setPractice($practice);
        $manager->persist($admin);

        foreach($assistants as $i=>$name){
            $assist = new User();
            $assist->setName($name);
            $assist->setPasswordHash(password_hash($passwords_assist[$i], PASSWORD_BCRYPT));
            $assist->setRole($roleAssistant);
            $assist->setPractice($practice);
            $manager->persist($assist);

            $assistantUsers[] = $assist;
        }

        foreach($therapists as $i=>$therapist){
            $ther = new User();
            $ther->setName($therapistNames[$i]);
            $ther->setPasswordHash(password_hash($passwords_therapists[$i], PASSWORD_BCRYPT));
            $ther->setRole($roleTherapist);
            $ther->setPractice($practice);
            $manager->persist($ther);
        }


        // Patients
        $patients = [];
        foreach ($surnames as $i => $surname) {
            $patient = new Patient();
            $patient->setSurName($surname);
            $patient->setName($names[$i]);
            $patient->setDateOfBirth($birthdays[$i]);
            $patient->setStreet($streets[$i]);
            $patient->setStreetNumber((string)($i+1));
            $patient->setZipCode($zipcodes[$i]);
            $patient->setCity($cities[$i]);
            $patient->setTelephone("0123456789".$i);
            $patient->setEmail(strtolower($names[$i]).".".$surname."@example.com");
            $patient->setInsuranceNumber("INS".$i);
            $patient->setHealthInsurance($i % 2 === 0 ? $techniker : $barmer);
            $manager->persist($patient);

            $patients[] = $patient;

            // 2 Treatments per patient
            $patientTreatments = [];
            for ($t = 1; $t <= 2; $t++) {
                $treatment = new Treatment();
                $treatment->setPatient($patient);
                $treatment->setPrescription($prescriptions[$i]);
                $treatment->setDate(new DateTimeImmutable("+$t days"));
                $treatment->setTime(new DateTimeImmutable("10:00:00"));
                $treatment->setDuration(25);
                $treatment->setRoom($rooms[$t-1]);
                $manager->persist($treatment);

                $patientTreatments[] = $treatment;
            }

            // 2 Appointments per patient
            for ($a = 1; $a <= 2; $a++) {
                $appointment = new Appointment();
                $appointment ->setTherapist($therapists[$a]);
                $appointment->setPatient($patient);
                $appointment->setRoom($rooms[$a-1]);
                $appointment->setTitle($patient->getName() . ' ' . $patient->getSurName() . ': ' . $prescriptions[$i]->getType());
                $appointment->setStart(new \DateTime("+$a days 10:00"));
                $appointment->setEnd(new \DateTime("+$a days 10:30"));
                $appointment->setDescription("Termin für ".$names[$i]." ".$surname);
                $appointment->setStatus($status[$a-1]);
                $appointment->setCreatedAt(new DateTimeImmutable());
                $appointment->setCreatedBy($assistantUsers[$a-1]->getName());
                $appointment->setTreatment($patientTreatments[$a-1]);
                $manager->persist($appointment);
            }
        }

        // Adding patients to prescriptions
        $physicalTherapy->setPatient($patients[0]);
        $manualTherapy->setPatient($patients[1]);
        $lymphdrainage->setPatient($patients[2]);
        $electrotherapeutics->setPatient($patients[3]);


        $manager->flush();
    }
}

