<?php

// src/Controller/DashboardController.php
namespace App\Controller;

use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class DashboardController extends AbstractController
{
    #[Route('/admin', name: 'admin_dashboard')]
    #[IsGranted('ROLE_ADMIN')]
    public function admin(UserRepository $userRepository): Response
    {
        $users = $userRepository->findAll();
        return $this->render('dashboard/admin.html.twig', ['users' => $users]);
    }

    #[Route('/therapeut', name: 'therapeut_dashboard')]
    #[IsGranted('ROLE_THERAPIST')]
    public function therapeut(): Response
    {
        return $this->render('dashboard/overview.html.twig');
    }

    #[Route('/', name: 'home')]
    public function home(): Response
    {
        return $this->render('dashboard/overview.html.twig');
    }
}
