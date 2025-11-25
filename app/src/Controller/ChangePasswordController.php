<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\ChangePasswordType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class ChangePasswordController extends AbstractController
{
    #[Route('/change-password', name: 'app_change_password')]
    #[IsGranted('ROLE_USER')] // Only users that are logged in
    public function changePassword(
        Request $request,
        UserPasswordHasherInterface $passwordHasher,
        EntityManagerInterface $entityManager
    ): Response
    {
        // Get user that is currently logged in
        $user = $this->getUser();

        // Security check -> is user an instance of our user entity?
        if(!$user instanceof User){
            throw $this->createAccessDeniedException();
        }

        // Create form
        $form = $this->createForm(ChangePasswordType::class);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()){
            // Retrieve data
            $currentPassword = $form->get('currentPassword')->getData();
            $newPassword = $form->get('newPassword')->getData();

            if (!$passwordHasher->isPasswordValid($user, $currentPassword)) {
                $this->addFlash('error', 'Das aktuelle Passwort ist nicht korrekt');

                return $this->redirectToRoute('security/change_password.html.twig', [
                    'form' => $form,
                ]);
            }

            $hashedPassword = $passwordHasher->hashPassword($user, $newPassword);
            $user->setPasswordHash($hashedPassword);
            $user->setMustChangePassword(false);
            $entityManager->flush();

            $this->addFlash('success', 'Ihr Passwort wurde erfolgreich geändert!');

            // Redirect based on role
            $roles = $user->getRoles();

            if(in_array('ROLE_ADMIN', $roles)){
                return $this->redirectToRoute('admin_dashboard');
            }
            if(in_array('ROLE_THERAPIST', $roles)){
                return $this->redirectToRoute('overview');
            }

            return $this->redirectToRoute('overview');
        }

        return $this->render('security/change_password.html.twig', [
            'form' => $form,
        ]);
    }
}
