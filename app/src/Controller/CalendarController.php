<?php

namespace App\Controller;

use App\Entity\Appointment;
use App\Repository\AppointmentRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;


class CalendarController extends AbstractController
{
    #[Route('/calendar', name: 'app_calendar')]
    public function index(): Response
    {
        return $this->render('calendar/index.html.twig');
    }

    #[Route('/fc-load-events', name: 'app_calendar_load', methods: ['POST', 'GET'])]
    public function load(Request $request, AppointmentRepository $appointmentRepository): Response
    {
        // FullCalendar sends start and end as query parameters
        $start = new \DateTime($request->query->get('start'));
        $end = new \DateTime($request->query->get('end'));

        // Retrieve all appointments from x till y
        $appointments = $appointmentRepository->findByDateRange($start, $end);

        // Convert to FullCalendar format
        $events = [];
        foreach ($appointments as $appointment){
            $events[] = [
                'id' => $appointment->getId(),
                'title' => $appointment->getTitle(),
                'start' => $appointment->getStart()->format('Y-m-d\TH:i:s'),
                'end' => $appointment->getEnd()->format('Y-m-d\TH:i:s'),
                'backgroundColor' => $this->getColorByStatus($appointment->getStatus()),
                'borderColor' => $this->getColorByStatus($appointment->getStatus()),
                'extendedProps' => [
                    'description' => $appointment->getDescription(),
                    'status' => $appointment->getStatus(),
                    'patientName' => $appointment->getPatient()->getFirstname() . ' ' . $appointment->getPatient()->getLastname(),
                    'therapistName' => $appointment->getTherapist()->getUser()->getFirstname() . ' ' . $appointment->getTherapist()->getUser()->getLastname(),
                    'roomName' => $appointment->getRoom()->getName(),
                ],
            ];
        }
        return new JsonResponse($events);
    }

    private function getColorByStatus(string $status): string{
        {
            return match ($status) {
                'geplant' => '#6c757d',      // grey
                'bestätigt' => '#28a745',    // green
                'abgeschlossen' => '#007bff', // blue
                'abgesagt' => '#dc3545',     // red
                'verschoben' => '#ffc107',   // yellow/orange
                default => '#6c757d',       // light blue
            };
        }
    }
}
