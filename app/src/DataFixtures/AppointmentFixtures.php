<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use App\Entity\Appointment;
use App\Entity\Therapist;
use App\Entity\Patient;
use App\Entity\Room;

class AppointmentFixtures extends Fixture implements DependentFixtureInterface
{
    public function getDependencies(): array
    {
        return [
            PatientFixtures::class,
            TherapistFixtures::class,
            RoomFixtures::class,
        ];
    }

    public function load(ObjectManager $manager): void
    {
        // Load references
        $therapists = [
            $this->getReference(TherapistFixtures::THERAPIST_1_REFERENCE, Therapist::class),
            $this->getReference(TherapistFixtures::THERAPIST_2_REFERENCE, Therapist::class),
            $this->getReference(TherapistFixtures::THERAPIST_3_REFERENCE, Therapist::class),
            $this->getReference(TherapistFixtures::THERAPIST_4_REFERENCE, Therapist::class),
        ];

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

        // Create 10 appointments
        $appointmentData = [
            [
                'title' => 'Erstgespräch',
                'description' => 'Anamnese und Befunderhebung',
                'start' => '2025-11-17 08:00',
                'end' => '2025-11-17 08:30',
                'status' => 'geplant'
            ],
            [
                'title' => 'Krankengymnastik',
                'description' => 'Rückenschmerzen Behandlung',
                'start' => '2025-11-17 10:15',
                'end' => '2025-11-17 10:35',
                'status' => 'bestätigt'
            ],
            [
                'title' => 'Manuelle Therapie',
                'description' => 'Schulter-Mobilisation',
                'start' => '2025-11-18 10:00',
                'end' => '2025-11-18 10:25',
                'status' => 'bestätigt'
            ],
            [
                'title' => 'Lymphdrainage',
                'description' => 'Post-operative Nachbehandlung',
                'start' => '2025-11-18 16:45',
                'end' => '2025-11-18 17:15',
                'status' => 'abgeschlossen'
            ],
            [
                'title' => 'Massage',
                'description' => 'Verspannungen im Nackenbereich',
                'start' => '2025-11-19 14:25',
                'end' => '2025-11-19 14:45',
                'status' => 'geplant'
            ],
            [
                'title' => 'Elektrotherapie',
                'description' => 'Schmerzlinderung Kniegelenk',
                'start' => '2025-11-19 10:00',
                'end' => '2025-11-19 10:20',
                'status' => 'abgesagt'
            ],
            [
                'title' => 'Krankengymnastik am Gerät',
                'description' => 'Muskelaufbau nach Verletzung',
                'start' => '2025-11-20 14:00',
                'end' => '2025-11-20 14:25',
                'status' => 'bestätigt'
            ],
            [
                'title' => 'Hausbesuch',
                'description' => 'Mobilisationsübungen zu Hause',
                'start' => '2025-11-20 09:00',
                'end' => '2025-11-20 09:45',
                'status' => 'verschoben'
            ],
            [
                'title' => 'Atemtherapie',
                'description' => 'Atemübungen bei COPD',
                'start' => '2025-11-21 11:00',
                'end' => '2025-11-21 11:30',
                'status' => 'geplant'
            ],
            [
                'title' => 'Folgetermin Rückenschule',
                'description' => 'Ergonomie-Beratung und Übungen',
                'start' => '2025-11-21 15:00',
                'end' => '2025-11-21 15:45',
                'status' => 'bestätigt'
            ],

            [
                'title' => 'Krankengymnastik',
                'description' => 'Hüftgelenk-Mobilisation',
                'start' => '2025-12-01 09:00',
                'end' => '2025-12-01 09:30',
                'status' => 'geplant'
            ],
            [
                'title' => 'Manuelle Therapie',
                'description' => 'Wirbelsäulenbehandlung',
                'start' => '2025-12-01 14:00',
                'end' => '2025-12-01 14:30',
                'status' => 'bestätigt'
            ],
            [
                'title' => 'Massage',
                'description' => 'Ganzkörpermassage',
                'start' => '2025-12-02 10:00',
                'end' => '2025-12-02 10:45',
                'status' => 'verschoben'
            ],
            [
                'title' => 'Lymphdrainage',
                'description' => 'Beinödem-Behandlung',
                'start' => '2025-12-02 10:00',
                'end' => '2025-12-02 11:00',
                'status' => 'geplant'
            ],
            [
                'title' => 'Wärmetherapie',
                'description' => 'Fango-Packung bei Muskelverspannungen',
                'start' => '2025-12-03 08:30',
                'end' => '2025-12-03 09:00',
                'status' => 'durchgeführt'
            ],
            [
                'title' => 'Krankengymnastik am Gerät',
                'description' => 'Krafttraining Oberschenkel',
                'start' => '2025-12-03 15:00',
                'end' => '2025-12-03 15:30',
                'status' => 'abgerechnet'
            ],
            [
                'title' => 'Elektrotherapie',
                'description' => 'TENS-Behandlung Lendenwirbelsäule',
                'start' => '2025-12-04 11:00',
                'end' => '2025-12-04 11:20',
                'status' => 'bestätigt'
            ],
            [
                'title' => 'Abschlussgespräch',
                'description' => 'Therapieverlauf besprechen',
                'start' => '2025-12-04 16:00',
                'end' => '2025-12-04 16:30',
                'status' => 'geplant'
            ],
        ];

        foreach ($appointmentData as $data) {
            $appointment = new Appointment(
                therapist: $therapists[array_rand($therapists)],
                patient: $patients[array_rand($patients)],
                room: $rooms[array_rand($rooms)],
                title: $data['title'],
                description: $data['description'],
                start: new \DateTime($data['start']),
                end: new \DateTime($data['end']),
                status: $data['status'],
                createdAt: new \DateTimeImmutable(),
                createdBy: 'AppointmentFixtures'
            );

            $manager->persist($appointment);
        }

        $manager->flush();
    }
}
