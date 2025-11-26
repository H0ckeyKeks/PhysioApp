<?php

namespace App\Controller\Admin;

use App\Entity\Practice;
use App\Entity\User;
use App\Entity\Role;
use App\Form\UserType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/users')]
#[IsGranted('ROLE_ADMIN')]                  // Access control: only admins are allowed
class UserController extends AbstractController
{
    #[Route('/new', name: 'admin_user_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher,
    ): Response
    {
        // Get practice
        $practice = $entityManager->getRepository(Practice::class)->findOneBy([]);
        if (!$practice) {
            if (!$practice) {
                $this->addFlash('error', 'Keine Praxis gefunden!');
                return $this->redirectToRoute('admin_user_new');
            }
        }

        // Temporary values for user (role cannot be null for example)
        $defaultRole = $entityManager->getRepository(Role::class)->findOneBy([]);
        if (!$defaultRole) {
            $this->addFlash('error', 'Keine Rolle gefunden.');
            return $this->redirectToRoute('app_dashboard');
        }

        // Create user with temporary values
        $user = new User(
            '',                // Will be set by form
            '',         // Will be set later
        $defaultRole,               // temporary value because it cannot be null
        $practice                  // Will be set automatically
        );

        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Password hashing
            $plainPassword = $form->get('plainPassword')->getData();
            $hashedPassword = $passwordHasher->hashPassword($user, $plainPassword);
            $user->setPasswordHash($hashedPassword);

            $user->setMustChangePassword(true);

            // Save
            $entityManager->persist($user);
            $entityManager->flush();

            $this->addFlash('success', 'Der Benutzer "' . $user->getName() . '" wurde erfolgreich angelegt!');

            return $this->redirectToRoute('admin_user_new');
        }

        return $this->render('admin/user/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_user_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        User $user,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher
    ): Response
    {
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Only hash password when entered
            $plainPassword = $form->get('plainPassword')->getData();
            if (!empty($plainPassword)) {
                $hashedPassword = $passwordHasher->hashPassword($user, $plainPassword);
                $user->setPasswordHash($hashedPassword);
                // If new password is set -> needs to be changed on next login
                $user->setMustChangePassword(true);
            }

            $entityManager->flush();

            $this->addFlash('success', 'Der Benutzer "' . $user->getName() . '" wurde erfolgreich aktualisiert!');

            return $this->redirectToRoute('admin_dashboard');
        }

        return $this->render('admin/user/edit.html.twig', [
            'form' => $form,
            'user' => $user,
        ]);
    }

    #[Route('/{id}', name: 'admin_user_delete', methods: ['POST'])]
    public function delete(
        Request $request,
        User $user,
        EntityManagerInterface $entityManager,
    ): Response
    {
        $currentUser = $this->getUser();

        // Check if user tries to delete itself
        if ($currentUser->getId() === $user->getId()) {
            $this->addFlash('error', 'Sie können sich nicht selbst löschen!');
            return $this->redirectToRoute('admin_dashboard');
        }

        if ($this->isCsrfTokenValid('delete_user', $request->request->get('_token'))) {
            $userName = $user->getName();
            $entityManager->remove($user);
            $entityManager->flush();

            $this->addFlash('success', 'Der Benutzer "' . $userName . '"wurde erfolgreich gelöscht');
        } else {
            $this->addFlash('error', 'Ungültiger CSRF Token');
        }
        return $this->redirectToRoute('admin_dashboard');
    }
}
