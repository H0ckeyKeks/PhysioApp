<?php


namespace App\Controller;

use App\Entity\Appointment;
use App\Form\AppointmentType;
use App\Repository\AppointmentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\Cache\TagAwareCacheInterface;


#[Route('/appointment')]
class AppointmentController extends AbstractController
{
    public function __construct(
        private TagAwareCacheInterface $cache
    ) { }

    #[Route('/', name: 'app_appointment_index', methods: ['GET'])]
    public function index(AppointmentRepository $appointmentRepository): Response
    {
        // Current therapist
        $currentUser = $this->getUser();

        // Only appointments of current therapist
        $appointments = $appointmentRepository->findBy([
            'therapist' => $currentUser
        ], ['start' => 'ASC']);

        return $this->render('appointment/index.html.twig', [
            'appointments' => $appointments,
        ]);
    }

// ========== Create new appointments ==========
    #[Route('/new', name: 'app_appointment_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, AppointmentRepository $appointmentRepository): Response
    {
        $form = $this->createForm(AppointmentType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Retreive data from form
            $therapist = $form->get('therapist')->getData();
            $patient = $form->get('patient')->getData();
            $room = $form->get('room')->getData();
            $title = $form->get('title')->getData();
            $description = $form->get('description')->getData();
            $start = $form->get('start')->getData();
            $end = $form->get('end')->getData();
            $status = $form->get('status')->getData() ?? 'geplant';


            // Validation
            if (!$title || trim($title) === '') {
                $this->addFlash('error', 'Bitte geben Sie einen Titel ein!');
                return $this->render('appointment/new.html.twig', [
                    'form' => $form,
                ]);
            }

            // Prevent overbooking a room
            $conflictingAppointment = $appointmentRepository
                ->createQueryBuilder('ap')
                ->where('ap.room = :roomId')
                ->andWhere('ap.start < :end')
                ->andWhere('ap.end > :start')
                ->setParameter('roomId', $room->getId())
                ->setParameter('start', $start)
                ->setParameter('end', $end)
                ->setMaxResults(1)
                ->getQuery()
                ->getOneOrNullResult();

            if ($conflictingAppointment) {
                $this->addFlash('error', sprintf(
                    'Der Behandlungsraum "%s" ist zwischen %s und %s bereits belegt (Termin: %s)!',
                    $room->getLabel(),
                    $start->format('H:i'),
                    $end->format('H:i'),
                    $conflictingAppointment->getTitle()
                ));

                return $this->render('appointment/new.html.twig', [
                    'form' => $form,
                ]);
            }

            // Prevent overbooking a therapist
            $conflictingTherapist = $appointmentRepository
                ->createQueryBuilder('ap')
                ->where('ap.therapist = :therapistId AND ap.start < :end AND ap.end > :start')
                ->setParameter('therapistId', $therapist->getId())
                ->setParameter('start', $start)
                ->setParameter('end', $end)
                ->setMaxResults(1)
                ->getQuery()
                ->getOneOrNullResult();
            // Flash-Message
            if ($conflictingTherapist) {
                $this->addFlash('error', sprintf(
                    'Achtung, Terminüberschneidung! %s hat bereits einen Termin von %s bis %s Uhr: %s',
                    $therapist->getUser()->getName(),
                    $start->format('H:i'),
                    $end->format('H:i'),
                    $conflictingTherapist->getTitle()
                ));

                return $this->render('appointment/new.html.twig', [
                    'form' => $form,
                ]);
            }

            // Create appointment
            $appointment = new Appointment(
                $therapist,
                $patient,
                $room,
                $title,
                $description ?? '', // Fallback
                $start,
                $end,
                $status,
                new \DateTimeImmutable(),
                $this->getUser()->getUserIdentifier()
            );

            $entityManager->persist($appointment);
            $entityManager->flush();

            // Cache invalidation
            $this->invalidateCalendarCache($therapist);

            $this->addFlash('success', 'Termin wurde erfolgreich erstellt!');
            return $this->redirectToRoute('app_calendar');
        }

        // Set datetime from query parameter (if clicked on calendar)
        $datetime = $request->query->get('datetime');
        if ($datetime) {
            $form->get('start')->setData(new \DateTime($datetime));
        }

        return $this->render('appointment/new.html.twig', [
            'form' => $form,
        ]);
    }

// ========== Show appointments ==========
    #[Route('/{id}', name: 'app_appointment_show', methods: ['GET'])]
    public function show(Appointment $appointment): Response
    {
        // Security check: only show own appointments (except for admin and assistant)
        if ($appointment->getTherapist()->getUser() !== $this->getUser()
            && !$this->isGranted('ROLE_ADMIN')
            && !$this->isGranted('ROLE_ASSISTANT')) {
            throw $this->createAccessDeniedException();
        }

        return $this->render('appointment/show.html.twig', [
            'appointment' => $appointment,
        ]);
    }

// ========== Edit appointments ==========
    #[Route('/{id}/edit', name: 'app_appointment_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Appointment $appointment, EntityManagerInterface $entityManager, AppointmentRepository $appointmentRepository): Response
    {
        // Exception for security reasons
        if ($appointment->getTherapist()->getUser() !== $this->getUser()
            && !$this->isGranted('ROLE_ADMIN')
            && !$this->isGranted('ROLE_ASSISTANT')) {
            throw $this->createAccessDeniedException();
        }

        $form = $this->createForm(AppointmentType::class, null, [
            'appointment' => $appointment
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Retreive data from form
            $therapist = $form->get('therapist')->getData();
            $patient = $form->get('patient')->getData();
            $room = $form->get('room')->getData();
            $title = $form->get('title')->getData();
            $description = $form->get('description')->getData() ?? '';
            $start = $form->get('start')->getData();
            $end = $form->get('end')->getData();
            $status = $form->get('status')->getData();

            // Make sure there are no double bookings for rooms
            if ($room && $start && $end) {
                $conflictingAppointment = $appointmentRepository
                    ->createQueryBuilder('ap')
                    ->where('ap.room = :roomId')
                    ->andWhere('ap.id != :currentId')
                    ->andWhere('ap.start < :end')
                    ->andWhere('ap.end > :start')
                    ->setParameter('roomId', $room->getId())
                    ->setParameter('currentId', $appointment->getId())
                    ->setParameter('start', $start)
                    ->setParameter('end', $end)
                    ->setMaxResults(1)
                    ->getQuery()
                    ->getOneOrNullResult();

                if ($conflictingAppointment) {
                    $this->addFlash('error', sprintf(
                        'Der Behandlungsraum "%s" ist zwischen %s und %s bereits belegt (Termin: %s)!',
                        $room->getLabel(),
                        $start->format('d.m.Y H:i'),
                        $end->format('d.m.Y H:i'),
                        $conflictingAppointment->getTitle()
                    ));

                    return $this->render('appointment/edit.html.twig', [
                        'appointment' => $appointment,
                        'form' => $form,
                    ]);
                }
            }

            // Update appointment
            $appointment->setTherapist($therapist);
            $appointment->setPatient($patient);
            $appointment->setRoom($room);
            $appointment->setTitle($title);
            $appointment->setDescription($description);
            $appointment->setStart($start);
            $appointment->setEnd($end);
            $appointment->setStatus($status);
            $appointment->setUpdatedAt(new \DateTimeImmutable());

            $entityManager->flush();

            // Cache invalidaton
            $this->invalidateCalendarCache($appointment->getTherapist());

            $this->addFlash('success', 'Termin wurde erfolgreich aktualisiert!');
            return $this->redirectToRoute('app_calendar');
        }

        return $this->render('appointment/edit.html.twig', [
            'appointment' => $appointment,
            'form' => $form,
        ]);
    }

// ========== Delete appointments ==========
    #[Route('/{id}', name: 'app_appointment_delete', methods: ['POST'])]
    public function delete(Request $request, Appointment $appointment, EntityManagerInterface $entityManager): Response
    {
        if ($appointment->getTherapist()->getUser() !== $this->getUser()
            && !$this->isGranted('ROLE_ADMIN')
            && !$this->isGranted('ROLE_ASSISTANT')) {
            throw $this->createAccessDeniedException();
        }

        if ($this->isCsrfTokenValid('delete' . $appointment->getId(), $request->request->get('_token'))) {
            $therapist = $appointment->getTherapist();
            $entityManager->remove($appointment);
            $entityManager->flush();

            // Cache invalidation
            $this->invalidateCalendarCache($therapist);

            $this->addFlash('success', 'Termin wurde erfolgreich gelöscht!');
        }

        return $this->redirectToRoute('app_calendar');
    }

    // Help method for cache invalidation
    private function invalidateCalendarCache($therapist){
        $this->cache->invalidateTags([
            'calendar_therapist_' . $therapist->getId(),
            'calendar_admin',
        ]);
    }
}
