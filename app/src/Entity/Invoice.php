<?php

namespace App\Entity;

use App\Repository\InvoiceRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: InvoiceRepository::class)]
class Invoice
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50, unique: true)]
    private string $invoiceNumber;

    #[ORM\ManyToOne(inversedBy: 'patient_invoice')]
    private ?Patient $patient = null;

    #[ORM\ManyToOne(inversedBy: 'prescription_invoice')]
    #[ORM\JoinColumn(nullable: true)]
    private ?Prescription $prescription = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private \DateTime $invoiceDate;

    #[ORM\Column(nullable: true)]
    private ?array $itemsJson = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private string $totalAmount;

    #[ORM\Column(length: 20)]
    private string $status;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $notes = null;

    public function __construct(string $invoiceNumber, ?Patient $patient, \DateTime $invoiceDate, string $totalAmount, string $status)
    {
        $this->invoiceNumber = $invoiceNumber;
        $this->patient = $patient;
        $this->invoiceDate = $invoiceDate;
        $this->totalAmount = $totalAmount;
        $this->status = $status;
    }


    public function getId(): ?int
    {
        return $this->id;
    }

    public function getInvoiceNumber(): string
    {
        return $this->invoiceNumber;
    }

    public function setInvoiceNumber(string $invoiceNumber): static
    {
        $this->invoiceNumber = $invoiceNumber;

        return $this;
    }

    public function getPatient(): ?Patient
    {
        return $this->patient;
    }

    public function setPatient(?Patient $patient): static
    {
        $this->patient = $patient;

        return $this;
    }

    public function getPrescription(): ?Prescription
    {
        return $this->prescription;
    }

    public function setPrescription(?Prescription $prescription): static
    {
        $this->prescription = $prescription;

        return $this;
    }

    public function getInvoiceDate(): ?\DateTime
    {
        return $this->invoiceDate;
    }

    public function setInvoiceDate(\DateTime $invoiceDate): static
    {
        $this->invoiceDate = $invoiceDate;

        return $this;
    }

    public function getItemsJson(): ?array
    {
        return $this->itemsJson;
    }

    public function setItemsJson(?array $itemsJson): static
    {
        $this->itemsJson = $itemsJson;

        return $this;
    }

    public function getTotalAmount(): string
    {
        return $this->totalAmount;
    }

    public function setTotalAmount(string $totalAmount): static
    {
        $this->totalAmount = $totalAmount;

        return $this;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function setNotes(?string $notes): static
    {
        $this->notes = $notes;

        return $this;
    }
}
