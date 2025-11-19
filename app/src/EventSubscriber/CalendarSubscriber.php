<?php

namespace App\EventSubscriber;

use App\Repository\AppointmentRepository;
use CalendarBundle\Entity\Event;
use CalendarBundle\Event\SetDataEvent;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class CalendarSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private AppointmentRepository $appointmentRepository,
        private Security $security,
        private UrlGeneratorInterface $router
    ) {}

    public static function getSubscribedEvents(): array
    {
        return [
            SetDataEvent::class => 'onCalendarSetData',
        ];
    }

    public function onCalendarSetData(SetDataEvent $event): void
    {
        $start = $event->getStart();
        $end = $event->getEnd();

        $currentUser = $this->security->getUser();
        $userRoles = $currentUser->getRoles();

        $query = $this->appointmentRepository
            ->createQueryBuilder('a')
            ->where('a.start BETWEEN :start AND :end OR a.end BETWEEN :start AND :end')
            ->setParameter('start', $start->format('Y-m-d H:i:s'))
            ->setParameter('end', $end->format('Y-m-d H:i:s'));

        // If role = admin / assistant => no restrictions
        if (!in_array('ROLE_ADMIN', $userRoles) && !in_array('ROLE_ASSISTANT', $userRoles)) {
            $query->join('a.therapist', 't')
                ->andWhere('t.user = :user')
                ->setParameter('user', $currentUser);
        }

        $appointments = $query
            ->orderBy('a.start', 'ASC')
            ->getQuery()
            ->getResult();

        foreach ($appointments as $appointment) {
            $title = $appointment->getTitle() . " - " .
                $appointment->getPatient()->getName() . " " .
                $appointment->getPatient()->getSurname();

            $appointmentEvent = new Event(
                $title,
                $appointment->getStart(),
                $appointment->getEnd()
            );

            $backgroundColor = $this->getColorByStatus($appointment->getStatus());

            $appointmentEvent->setOptions([
                "backgroundColor" => $backgroundColor,
                'borderColor'     => $backgroundColor,
                'id'              => $appointment->getId(),
            ]);

            $appointmentEvent->addOption(
                'url',
                $this->router->generate('app_appointment_show', ['id' => $appointment->getId()])
            );

            $event->addEvent($appointmentEvent);
        }
    }

    // Color based on status of the appointment
    private function getColorByStatus(string $status): string
    {
        return match ($status) {
            'geplant'      => '#A9A9A9',    // dark grey
            'bestätigt'    => '#007A7C',    // petrol
            'abgesagt'     => '#dc3545',    // red
            'durchgeführt' => '#207227',    // dark green
            'verschoben'   => '#ffc107',    // yellow-orange
            'abgerechnet'  => '#28a745',    // green
            default        => '#3788d8',    // standard blue
        };
    }
}

