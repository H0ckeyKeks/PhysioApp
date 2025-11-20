<?php

namespace App\Controller;

use App\Repository\AppointmentRepository;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class OverviewController extends AbstractController
{
    #[Route('/overview', name: "overview")]
    // #[Route('/dashboard/overview')]
    public function index(AppointmentRepository $appointmentRepository): Response
    {
        $user = $this->getUser();
        $userRoles = $user->getRoles();

        // Retrieve today's appointments
        $today = new \DateTime('today');
        $tomorrow = new \DateTime('tomorrow');

        $query = $appointmentRepository
            ->createQueryBuilder('a')
            ->where('a.start >= :today')
            ->andWhere('a.start < :tomorrow')
            ->setParameter('today', $today)
            ->setParameter('tomorrow', $tomorrow);

        // Admin and assistant can access all appointments
        // Therapists can only access their own appointments
        if (!in_array('ROLE_ADMIN', $userRoles) && !in_array('ROLE_ASSISTANT', $userRoles)){
            $query->join('a.therapist', 't')
                ->andWhere('t.user = :user')
                ->setParameter('user', $user);
        }

        $todaysAppointments = $query
            ->orderBy('a.start', 'ASC')
            ->getQuery()
            ->getResult();

        // Formatting for table
        $appointments = [];
        foreach ($todaysAppointments as $appointment){
            $appointments[] = [
                'time' => $appointment->getStart()->format('H:i'),
                'patient' => $appointment->getPatient()->getSurname() . ', ' . $appointment->getPatient()->getName(),
                'therapist' => $appointment->getTherapist()->getUser()->getName(),
                'treatment' => $appointment->getTitle(),
                'room' => $appointment->getRoom()->getLabel(),
            ];
        }

        // Next appointment for "today" table
        $now = new \DateTime();

        $nextQuery = $appointmentRepository
            ->createQueryBuilder('a')
            ->where('a.start >= :now')
            ->andWhere('a.start < :tomorrow')
            ->setParameter('now', $now)
            ->setParameter('tomorrow', $tomorrow);

        // Admin and assistant can access all appointments
        if (!in_array('ROLE_ADMIN', $userRoles) && !in_array('ROLE_ASSISTANT', $userRoles)) {
            $nextQuery->join('a.therapist', 't')
                ->andWhere('t.user = :user')
                ->setParameter('user', $user);
        }

        $nextAppointment = $nextQuery
            ->orderBy('a.start', 'ASC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();


        $todaysTreatment = null;
        if ($nextAppointment) {
            $todaysTreatment = [
                'name' => $nextAppointment->getTitle(),
                'therapist' => $nextAppointment->getTherapist()->getUser()->getName(),
                'patient' => $nextAppointment->getPatient()->getSurname() . ', ' . $nextAppointment->getPatient()->getName(),
                'time' => $nextAppointment->getStart()->format('H:i'),
                'room' => $nextAppointment->getRoom()->getLabel(),
            ];
        }

        return $this->render('dashboard/overview.html.twig', [
            'appointments' => $appointments,
            'treatment' => $todaysTreatment
        ]);
    }
}
