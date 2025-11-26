<?php

namespace App\Controller;

use App\Entity\Patient;
use App\Repository\PatientRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use App\Form\PatientType;

#[Route('/patienten')]
#[IsGranted('IS_AUTHENTICATED_FULLY')]
class PatientController extends AbstractController
{
    #[Route('', name: 'patients_list')]
    public function list(PatientRepository $patientRepository): Response
    {
        $patients = $patientRepository->findAll();

        return $this->render('patient/list.html.twig', [
            'patients' => $patients,
        ]);
    }

    // ========== Create new patients ==========
    #[Route('/new', name: 'patient_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager,
        PatientRepository $patientRepository,
    ): Response
    {
        $form = $this->createForm(PatientType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Retrieve data from form
            $surname = $form->get('surname')->getData();
            $name = $form->get('name')->getData();
            $dateOfBirth = $form->get('dateOfBirth')->getData();
            $street = $form->get('street')->getData();
            $streetNumber = $form->get('streetNumber')->getData();
            $zipcode = $form->get('zipcode')->getData();
            $city = $form->get('city')->getData();
            $telephone = $form->get('telephone')->getData();
            $email = $form->get('email')->getData();
            $insuranceNumber = $form->get('insuranceNumber')->getData();
            $healthInsurance = $form->get('healthInsurance')->getData();

            // Validations
            if (!$insuranceNumber || trim($insuranceNumber) == '') {
                $this->addFlash('error', 'Bitte geben Sie eine gültige Krankenversicherungsnummer ein!');
                return $this->render('patient/new.html.twig', [
                    'form' => $form,
                ]);
            }

            if (!$healthInsurance) {
                $this->addFlash('error', "Bitte geben Sie eine gültige Krankenkasse ein!");
                return $this->render('patient/new.html.twig', [
                    'form' => $form,
                ]);
            }

            // Prevent creating the same patient more than once
            $conflictingPatient = $patientRepository
                ->createQueryBuilder('p')
                ->where('p.surname = :surname')
                ->andWhere('p.name = :name')
                ->andWhere('p.dateOfBirth = :dateOfBirth')
                ->setParameter('surname', $surname)
                ->setParameter('name', $name)
                ->setParameter('dateOfBirth', $dateOfBirth->format('Y-m-d'))
                ->setMaxResults(1)
                ->getQuery()
                ->getOneOrNullResult();

            if ($conflictingPatient) {
                $this->addFlash('error', sprintf(
                    'Der Patient %s %s existiert bereits!' . '\n' .
                    'Bitte prüfen Sie, ob es sich bei dem neu anzulegenden Patienten um die gleiche Person handelt!',
                    $surname,
                    $name
                ));

                return $this->render('patient/new.html.twig', [
                    'form' => $form,
                ]);
            }

            // Create patient
            $patient = new Patient(
                $healthInsurance,
                $surname,
                $name,
                $dateOfBirth->format('Y-m-d'),  // Convert date to string
                $street,
                $streetNumber,
                $zipcode,
                $city,
                $telephone,
                $email,
                $insuranceNumber,
            );

            $entityManager->persist($patient);
            $entityManager->flush();

            $this->addFlash('success', 'Der Patient wurde erfolgreich angelegt!');
            return $this->redirectToRoute('patients_list');
        }

        return $this->render('patient/new.html.twig', [
            'form' => $form,
        ]);
    }

    // ========== Show appointments ==========
    #[Route('/{id}', name: 'app_patient_show', methods: ['GET'])]
    public function show(Patient $patient): Response
    {
        return $this->render('patient/show.html.twig', [
            'patient' => $patient,
        ]);
    }

    // ========== Edit appointments ==========
    #[Route('/{id}/edit', name: 'app_patient_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Patient $patient, EntityManagerInterface $entityManager, PatientRepository $patientRepository): Response
    {
        $form = $this->createForm(PatientType::class, null, [
            'patient' => $patient,
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Retrieve data manually from form
            $surname = $form->get('surname')->getData();
            $name = $form->get('name')->getData();
            $dateOfBirth = $form->get('dateOfBirth')->getData();
            $street = $form->get('street')->getData();
            $streetNumber = $form->get('streetNumber')->getData();
            $zipcode = $form->get('zipcode')->getData();
            $city = $form->get('city')->getData();
            $telephone = $form->get('telephone')->getData();
            $email = $form->get('email')->getData();
            $insuranceNumber = $form->get('insuranceNumber')->getData();
            $healthInsurance = $form->get('healthInsurance')->getData();

            // Set data manually
            $patient->setSurname($surname);
            $patient->setName($name);
            $patient->setDateOfBirth($dateOfBirth->format('Y-m-d')); // Convert dateTime to string
            $patient->setStreet($street);
            $patient->setStreetNumber($streetNumber);
            $patient->setZipcode($zipcode);
            $patient->setCity($city);
            $patient->setTelephone($telephone);
            $patient->setEmail($email);
            $patient->setInsuranceNumber($insuranceNumber);
            $patient->setHealthInsurance($healthInsurance);

            // Save
            $entityManager->flush();

            $this->addFlash('success', 'Der Patient wurde erfolgreich aktualisiert!');
            return $this->redirectToRoute('patients_list');
        }

        return $this->render('patient/edit.html.twig', [
            'patient' => $patient,
            'form' => $form,
        ]);
    }

    // ========== Delete appointments ==========
    #[Route('/{id}', name: 'app_patient_delete', methods: ['POST'])]
    public function delete(Request $request, Patient $patient, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$patient->getId(), $request->request->get('_token'))) {
            $entityManager->remove($patient);
            $entityManager->flush();

            $this->addFlash('success', 'Patient wurde erfolgreich gelöscht!');
        }

        return $this->redirectToRoute('patients_list');
    }
}
