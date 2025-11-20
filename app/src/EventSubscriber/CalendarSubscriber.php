<?php

namespace App\EventSubscriber;

use App\Repository\AppointmentRepository;
use CalendarBundle\Entity\Event;
use CalendarBundle\Event\SetDataEvent;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Contracts\Cache\TagAwareCacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

class CalendarSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private AppointmentRepository $appointmentRepository,
        private Security $security,
        private UrlGeneratorInterface $router,
        private TagAwareCacheInterface $cache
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
        $isAdmin = in_array("ROLE_ADMIN", $userRoles) || in_array("ROLE_ASSISTANT", $userRoles);

        // Generate cache key based on user role and time period
        $role = $isAdmin ? 'admin' : 'therapist_' . $currentUser->getId();

        $cacheKey = sprintf(
            'calendar_events_%s_%s_%s',
            $role,
            $start->format('Y-m-d'),
            $end->format('Y-m-d')
        );

        // Cache with tags for invalidation
        $eventsData = $this->cache->get($cacheKey, function (ItemInterface $item) use ($start, $end, $currentUser, $isAdmin) {

            $item->expiresAfter(300); // 5 minute TTL (Backup)

            // Tags
            if ($isAdmin){
                $item->tag(['calendar_admin']);
            } else {
                $item->tag(['calendar_therapist_' . $currentUser->getId()]);
            }

            // Original query -> select only necessary data in an array
            $query = $this->appointmentRepository
                ->createQueryBuilder('a')
                // Necessary additions for cache to work -> doctrine uses lazy loading (loads patient details on demand)
                // but cached entities are detached from EntityManager -> no lazy-load relations
                ->leftJoin('a.patient', 'p')
                ->addSelect('p')
                ->leftJoin('a.therapist', 't')
                ->addSelect('t')
                ->leftJoin('t.user', 'u')
                ->addSelect('u')
                ->where('a.start BETWEEN :start AND :end OR a.end BETWEEN :start AND :end')
                ->setParameter('start', $start->format('Y-m-d H:i:s'))
                ->setParameter('end', $end->format('Y-m-d H:i:s'));

            // If role = admin / assistant => no restrictions
            if (!$isAdmin) {
                $query->andWhere('t.user = :user')
                    ->setParameter('user', $currentUser);
            }

            $appointments = $query
                ->orderBy('a.start', 'ASC')
                ->getQuery()
                ->getResult();

            // Convert entities to simple arrays BEFORE caching
            $eventsData = [];
            foreach ($appointments as $appointment) {
                $eventsData[] = [
                    'id' => $appointment->getId(),
                    'title' => $appointment->getTitle(),
                    'start' => $appointment->getStart()->format('Y-m-d H:i:s'),
                    'end' => $appointment->getEnd()->format('Y-m-d H:i:s'),
                    'status' => $appointment->getStatus(),
                    'patientName' => $appointment->getPatient()->getName(),
                    'patientSurname' => $appointment->getPatient()->getSurname(),
                ];
            }

            // Return simple arrays (fast to cache and retrieve)
            return $eventsData;
        });

        foreach ($eventsData as $data) {
            $title = $data['title'] . " - " .
                $data['patientName'] . " " .
                $data['patientSurname'];

            $appointmentEvent = new Event(
                $title,
                new \DateTime($data['start']),
                new \DateTime($data['end'])
            );

            $backgroundColor = $this->getColorByStatus($data['status']);

            $appointmentEvent->setOptions([
                "backgroundColor" => $backgroundColor,
                'borderColor'     => $backgroundColor,
                'id'              => $data['id'],
            ]);

            $appointmentEvent->addOption(
                'url',
                $this->router->generate('app_appointment_show', ['id' => $data['id']])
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

