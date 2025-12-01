<?php

namespace App\Controller;

use App\Entity\Invoice;
use App\Entity\Prescription;
use App\Form\InvoiceType;
use App\Repository\PracticeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Knp\Snappy\Pdf;


final class InvoiceController extends AbstractController
{
    #[Route('/invoice', name: 'app_invoice')]
    #[IsGranted("ROLE_USER")]
    public function index(EntityManagerInterface $entityManager): Response
    {
        $invoices = $entityManager->getRepository(Invoice::class)->findAll();

        return $this->render('invoice/index.html.twig', [
            'invoices' => $invoices,
        ]);
    }


    // ========== Create invoices ==========
    #[Route(path: 'invoice/new', name: 'app_invoice_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager
    ): Response
    {
        $invoice = new Invoice('', null, new \DateTime(), '0.00', 'offen');
        $form = $this->createForm(InvoiceType::class, $invoice);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Create invoice number
            $invoiceNumber = $this->generateInvoiceNumber($entityManager);
            $invoice->setInvoiceNumber($invoiceNumber);

            $entityManager->persist($invoice);
            $entityManager->flush();

            return $this->redirectToRoute('app_invoice');
        }

        return $this->render('invoice/new.html.twig', [
            'form' => $form
        ]);
    }

    // ========== Show invoice details ==========
    #[Route('/invoice/{id}', name: 'app_invoice_show', methods: ['GET'])]
    public function show(Invoice $invoice): Response
    {
        return $this->render('invoice/show.html.twig', [
            'invoice' => $invoice
        ]);
    }

    // ========== Get prescriptions ==========
    #[Route('/invoice/prescriptions/{patientId}', name: 'app_invoice_prescriptions', methods: ['GET'])]
    public function getPrescriptions(int $patientId, EntityManagerInterface $entityManager): Response
    {
        $prescriptions = $entityManager
            ->getRepository(Prescription::class)
            ->findBy(['patient' => $patientId]);

        $data  = [];
        foreach ($prescriptions as $prescription) {
            $data[] = [
                'id' => $prescription->getId(),
                'label' => $prescription->getType() . ' - ' . $prescription->getDate()->format('d.m.Y') . ' (' . $prescription->getNumberOfTreatments() . 'x)',
                'cost' => $prescription->getPrescriptionCost(),
            ];
        }

        return $this->json($data);
    }


    // ========== Change invoice status ==========
    #[Route('/invoice/{id}/status/{status}', name: 'app_invoice_status', methods: ['GET'])]
    public function changeStatus(Invoice $invoice, string $status, EntityManagerInterface $entityManager): Response
    {
        if (!in_array($status, ['offen', 'gemahnt', 'bezahlt'])) {
            throw $this->createNotFoundException('Ungültiger Status');
        }

        $invoice->setStatus($status);
        $entityManager->flush();

        $this->addFlash('success', 'Status erfolgreich geändert.');

        return $this->redirectToRoute('app_invoice_show', ['id' => $invoice->getId()]);
    }


    // ========== Generate invoice number ==========
    private function generateInvoiceNumber(EntityManagerInterface $entityManager): string
    {
        // Get last invoice
        $lastInvoice = $entityManager
            ->getRepository(Invoice::class)
            ->findOneBy([], ['id' => 'DESC']);

        // Get current year
        $year = date('Y');

        if ($lastInvoice === null){
            return "RE-{$year}-001";
        }

        // Extract last number ("RE-2025-041" -> 42)
        $lastNumber = $lastInvoice->getInvoiceNumber();
        $parts = explode('-', $lastNumber);
        $number = (int)$parts[2];

        // Count up
        $newNumber = $number + 1;

        // Formatting
        return sprintf("RE-%s-%03d", $year, $newNumber);
    }

    // ========== Create pdf ==========
    #[Route('/invoice/{id}/pdf', name: 'app_invoice_pdf', methods: ['GET'])]
    #[IsGranted("ROLE_USER")]
    public function pdf(Invoice $invoice, Pdf $knpSnappyPdf, PracticeRepository $practiceRepository): Response
    {
        $practice = $practiceRepository->findOneBy([]);

        if(!$practice){
            throw $this->createNotFoundException('Praxisdaten nicht gefunden');
        }

        if(!$invoice){
            throw $this->createNotFoundException('Rechnung nicht gefunden');
        }

        // Render html from template
        $html = $this->renderView('invoice/pdf.html.twig', [
            'invoice' => $invoice,
            'practice' =>$practice,
        ]);

        // Render footer
        $footerHtml = $this->renderView('invoice/pdf_footer.html.twig', [
            'practice' => $practice,
        ]);


        // Generate pdf
       $pdfContent = $knpSnappyPdf->getOutputFromHtml($html, [
           'encoding' => 'UTF-8',
           'margin-top' => 10,
           'margin-right' => 10,
           'margin-bottom' => 25,
           'margin-left' => 10,
           'footer-html' => $footerHtml,
           'footer-spacing' => 5,
           'footer-line' => true,       // Line above footer
       ]);

        // Return pdf
        return new Response($pdfContent, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="rechnung-' . $invoice->getInvoiceNumber() . '.pdf"',
        ]);
    }
}
