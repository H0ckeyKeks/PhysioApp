<?php

namespace App\Controller\Therapist;

use App\Repository\PatientRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/therapist')]
#[IsGranted('ROLE_THERAPIST')]
class TherapistController extends AbstractController
{
   #[Route('/patients', name: 'therapist_patients')]

}
