<?php

namespace App\Controller;

use App\Entity\Patient;
use App\Entity\Prescription;
use App\Entity\TherapyReport;
use App\Form\ReportType;
use App\Repository\PrescriptionRepository;
use App\Repository\TherapyReportRepository;
use App\Repository\TreatmentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/report')]
final class ReportController extends AbstractController
{
    #[Route('', name: 'app_report_index', methods: ['GET'])]
    public function index(TherapyReportRepository $reportRepository): Response
    {
        $reports = $reportRepository->findAll();

        return $this->render('report/index.html.twig', [
            'reports' => $reports,
        ]);
    }

    // ========== AJAX: Get patient data ==========
    #[Route('/ajax/patient/{id}/details', name: 'app_report_patient_details', methods: ['GET'])]
    public function getPatientDetails(Patient $patient): JsonResponse
    {
        return $this->json([
            'name' => $patient->getName(),
            'surname' => $patient->getSurname(),
            'dateOfBirth' => $patient->getDateOfBirth(),
            'street' => $patient->getStreet(),
            'streetNumber' => $patient->getStreetNumber(),
            'zipcode' => $patient->getZipcode(),
            'city' => $patient->getCity(),
            'telephone' => $patient->getTelephone(),
            'email' => $patient->getEmail(),
            'healthInsurance' => $patient->getHealthInsurance()->getName(),
            'insuranceNumber' => $patient->getInsuranceNumber(),
        ]);
    }

    // ========== AJAX: Get prescriptions by patient ==========
    #[Route('/ajax/treatments/{id}', name: 'app_report_get_treatments', methods: ['GET'])]
    public function getTreatments(Patient $patient, TreatmentRepository $treatmentRepository): JsonResponse
    {
        $treatments = $treatmentRepository->findBy(['patient' => $patient]);

        $data = [];
        foreach ($treatments as $treatment) {
            $label = 'Behandlung vom ' . $treatment->getDate()->format('d.m.Y');

            if ($treatment->getType()) {
                $label .= ' (' . $treatment->getType() . ')';
            }

            $data[] = [
                'id' => $treatment->getId(),
                'label' => $label,
            ];
        }

        return $this->json($data);
    }

    // ========== Create new reports ==========
    #[Route(path: '/new', name: 'app_report_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager
    ): Response
    {
        $form = $this->createForm(ReportType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Retrieve data manually from form
            $treatment = $form->get('treatment')->getData();
            $text = $form->get('text')->getData();

            // Create report object with constructor
            $report = new TherapyReport(
                $treatment,
                $text,
                $this->getUser()->getUserIdentifier()
            );

            $entityManager->persist($report);
            $entityManager->flush();

            $this->addFlash('success', 'Bericht wurde erfolgreich erstellt!');
            return $this->redirectToRoute('app_report_index');
        }

        return $this->render('report/new.html.twig', [
            'form' => $form
        ]);
    }


    // ========== Show reports ==========
    #[Route('/{id}', name: 'app_report_show', methods: ['GET'])]
    public function show(TherapyReport $report): Response
    {
        return $this->render('report/show.html.twig', [
            'report' => $report,
        ]);
    }

    // ========== Edit reports ==========
    #[Route('/{id}/edit', name: 'app_report_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, TherapyReport $report, EntityManagerInterface $entityManager): Response
    {

        $form = $this->createForm(ReportType::class, null, [
            'report' => $report
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            dump('Form submitted!');

            // ✅ Debug 2: Was sind die Daten?
            dump('Treatment:', $form->get('treatment')->getData());
            dump('Text:', $form->get('text')->getData());

            // ✅ Debug 3: Ist es valide?
            dump('Is valid?', $form->isValid());

            // ✅ Debug 4: Wenn nicht valide, zeige Fehler
            if (!$form->isValid()) {
                dump('Errors:', $form->getErrors(true, true));
                dd('STOP - Form not valid!');
            }

            // Retrieve data from form (manually)
            $treatment = $form->get('treatment')->getData();
            $text = $form->get('text')->getData();

            // Update report manually
            $report->setTreatment($treatment);
            $report->setText($text);

            $entityManager->flush();

            $this->addFlash('success', 'Bericht wurde erfolgreich aktualisiert!');
            return $this->redirectToRoute('app_report_index');
        }

        return $this->render('report/edit.html.twig', [
            'report' => $report,
            'form' => $form,
        ]);
    }

    // ========== Delete reports ==========
    #[Route('/{id}', name: 'app_report_delete', methods: ['POST'])]
    public function delete(Request $request, TherapyReport $report, EntityManagerInterface $entityManager): Response
    {
        // CSRF token -> validation for security reasons
        if ($this->isCsrfTokenValid('delete' . $report->getId(), $request->request->get('_token'))) {
            $entityManager->remove($report);
            $entityManager->flush();

            $this->addFlash('success', 'Bericht wurde erfolgreich gelöscht!');
        } else {
            $this->addFlash('error', 'Ungültiger Sicherheitstoken!');
        }

        return $this->redirectToRoute('app_report_index');
    }
}
