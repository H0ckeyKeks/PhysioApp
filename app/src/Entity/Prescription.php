<?php

namespace App\Entity;

use App\Repository\PrescriptionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PrescriptionRepository::class)]
class Prescription
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'prescriptions')]
    #[ORM\JoinColumn(nullable: false)]
    private Patient $patient;

    /**
     * @var Collection<int, Treatment>
     */
    #[ORM\OneToMany(targetEntity: Treatment::class, mappedBy: 'prescription')]
    private Collection $treatments;

    #[ORM\Column(length: 255)]
    private string $type;

    #[ORM\Column(length: 255)]
    private string $diagnosis;

    #[ORM\Column(length: 255)]
    private string $prescribingPhysician;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private \DateTimeImmutable $date;

    #[ORM\Column]
    private int $numberOfTreatments;

    #[ORM\Column]
    private float $prescriptionCost;

    #[ORM\Column(length: 255)]
    private string $status;

    /**
     * @var Collection<int, Invoice>
     */
    #[ORM\OneToMany(targetEntity: Invoice::class, mappedBy: 'prescription')]
    private Collection $prescription_invoice;

    public function __construct(Patient $patient, string $type, string $diagnosis, string $prescribingPhysician, \DateTimeImmutable $date, int $numberOfTreatments, string $prescriptionCost, string $status)
    {
        $this->patient = $patient;
        $this->type = $type;
        $this->diagnosis = $diagnosis;
        $this->prescribingPhysician = $prescribingPhysician;
        $this->date = $date;
        $this->numberOfTreatments = $numberOfTreatments;
        $this->prescriptionCost = $prescriptionCost;
        $this->status = $status;
        $this->treatments = new ArrayCollection();
        $this->prescription_invoice = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPatient(): Patient
    {
        return $this->patient;
    }

    public function setPatient(?Patient $patient): static
    {
        $this->patient = $patient;

        return $this;
    }

    /**
     * @return Collection<int, Treatment>
     */
    public function getTreatments(): Collection
    {
        return $this->treatments;
    }

    public function addTreatment(Treatment $treatment): static
    {
        if (!$this->treatments->contains($treatment)) {
            $this->treatments->add($treatment);
            $treatment->setPrescription($this);
        }

        return $this;
    }

    public function removeTreatment(Treatment $treatment): static
    {
        if ($this->treatments->removeElement($treatment)) {
            // set the owning side to null (unless already changed)
            if ($treatment->getPrescription() === $this) {
                $treatment->setPrescription(null);
            }
        }

        return $this;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getDiagnosis(): string
    {
        return $this->diagnosis;
    }

    public function setDiagnosis(string $diagnosis): static
    {
        $this->diagnosis = $diagnosis;

        return $this;
    }

    public function getPrescribingPhysician(): string
    {
        return $this->prescribingPhysician;
    }

    public function setPrescribingPhysician(string $prescribingPhysician): static
    {
        $this->prescribingPhysician = $prescribingPhysician;

        return $this;
    }

    public function getDate(): \DateTimeImmutable
    {
        return $this->date;
    }

    public function setDate(\DateTimeImmutable $date): static
    {
        $this->date = $date;

        return $this;
    }

    public function getNumberOfTreatments(): int
    {
        return $this->numberOfTreatments;
    }

    public function setNumberOfTreatments(int $numberOfTreatments): static
    {
        $this->numberOfTreatments = $numberOfTreatments;

        return $this;
    }

    public function getPrescriptionCost(): float
    {
        return $this->prescriptionCost;
    }

    public function setPrescriptionCost(float $prescriptionCost): static
    {
        $this->prescriptionCost = $prescriptionCost;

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

    /**
     * @return Collection<int, Invoice>
     */
    public function getPrescriptionInvoice(): Collection
    {
        return $this->prescription_invoice;
    }

    public function addPrescriptionInvoice(Invoice $prescriptionInvoice): static
    {
        if (!$this->prescription_invoice->contains($prescriptionInvoice)) {
            $this->prescription_invoice->add($prescriptionInvoice);
            $prescriptionInvoice->setPrescription($this);
        }

        return $this;
    }

    public function removePrescriptionInvoice(Invoice $prescriptionInvoice): static
    {
        if ($this->prescription_invoice->removeElement($prescriptionInvoice)) {
            // set the owning side to null (unless already changed)
            if ($prescriptionInvoice->getPrescription() === $this) {
                $prescriptionInvoice->setPrescription(null);
            }
        }

        return $this;
    }
}
