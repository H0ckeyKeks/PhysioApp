<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class OverviewController extends AbstractController
{
    #[Route('/', name: "app_overview_index")]
    // #[Route('/dashboard/overview')]
    public function index(): Response
    {
        $appointments = [ ["time" => "09:00",
                            "patient" => "Jane Doe",
                            "therapist" => "Max Mustermann",
                            "treatment" => "Muskelaufbau",
                            "room" => "Raum 1"]
                        ];

        $todaysTreatment = ["name" => "Rückenbehandlung", "therapist" => "Anna Beispiel"];

        return $this->render('dashboard/overview.html.twig',
                            [ "appointments" => $appointments,
                                "treatment" => $todaysTreatment]);
    }
}
