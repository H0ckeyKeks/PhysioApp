<?php

namespace App\Entity;

use App\Repository\PatientRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PatientRepository::class)]
class Patient
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * @var Collection<int, Therapist>
     */
    #[ORM\ManyToMany(targetEntity: Therapist::class, inversedBy: 'patients')]
    private Collection $therapists;

    #[ORM\ManyToOne(inversedBy: 'patients')]
    #[ORM\JoinColumn(nullable: false)]
    private HealthInsurance $healthInsurance;

    #[ORM\Column(length: 255)]
    private string $surname;

    #[ORM\Column(length: 255)]
    private string $name;

    #[ORM\Column(length: 10)]
    private string $dateOfBirth;

    #[ORM\Column(length: 255)]
    private string $street;

    #[ORM\Column(length: 10)]
    private string $streetNumber;

    #[ORM\Column(length: 10)]
    private string $zipcode;

    #[ORM\Column(length: 255)]
    private string $city;

    #[ORM\Column(length: 20)]
    private string $telephone;

    #[ORM\Column(length: 255)]
    private string $email;

    #[ORM\Column(length: 255)]
    private string $insuranceNumber;

    /**
     * @var Collection<int, Treatment>
     */
    #[ORM\OneToMany(targetEntity: Treatment::class, mappedBy: 'patient')]
    private Collection $treatments;

    /**
     * @var Collection<int, Prescription>
     */
    #[ORM\OneToMany(targetEntity: Prescription::class, mappedBy: 'patient')]
    private Collection $prescriptions;

    /**
     * @var Collection<int, Appointment>
     */
    #[ORM\OneToMany(targetEntity: Appointment::class, mappedBy: 'patient')]
    private Collection $appointments;

    /**
     * @var Collection<int, Invoice>
     */
    #[ORM\OneToMany(targetEntity: Invoice::class, mappedBy: 'patient')]
    private Collection $patient_invoice;

    public function __construct(HealthInsurance $healthInsurance, string $surname, string $name, string $dateOfBirth, string $street, string $streetNumber, string $zipcode, string $city, string $telephone, string $email, string $insuranceNumber)
    {
        $this->healthInsurance = $healthInsurance;
        $this->surname = $surname;
        $this->name = $name;
        $this->dateOfBirth = $dateOfBirth;
        $this->street = $street;
        $this->streetNumber = $streetNumber;
        $this->zipcode = $zipcode;
        $this->city = $city;
        $this->telephone = $telephone;
        $this->email = $email;
        $this->insuranceNumber = $insuranceNumber;
        $this->therapists = new ArrayCollection();
        $this->treatments = new ArrayCollection();
        $this->prescriptions = new ArrayCollection();
        $this->appointments = new ArrayCollection();
        $this->patient_invoice = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return Collection<int, Therapist>
     */
    public function getTherapists(): Collection
    {
        return $this->therapists;
    }

    public function addTherapist(Therapist $therapist): static
    {
        if (!$this->therapists->contains($therapist)) {
            $this->therapists->add($therapist);
        }

        return $this;
    }

    public function removeTherapist(Therapist $therapist): static
    {
        $this->therapists->removeElement($therapist);

        return $this;
    }

    public function getHealthInsurance(): HealthInsurance
    {
        return $this->healthInsurance;
    }

    public function setHealthInsurance(HealthInsurance $healthInsurance): static
    {
        $this->healthInsurance = $healthInsurance;

        return $this;
    }

    public function getSurname(): string
    {
        return $this->surname;
    }

    public function setSurname(string $surname): static
    {
        $this->surname = $surname;

        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getDateOfBirth(): string
    {
        return $this->dateOfBirth;
    }

    public function setDateOfBirth(string $dateOfBirth): static
    {
        $this->dateOfBirth = $dateOfBirth;

        return $this;
    }

    public function getStreet(): string
    {
        return $this->street;
    }

    public function setStreet(string $street): static
    {
        $this->street = $street;

        return $this;
    }

    public function getStreetNumber(): string
    {
        return $this->streetNumber;
    }

    public function setStreetNumber(string $streetNumber): static
    {
        $this->streetNumber = $streetNumber;

        return $this;
    }

    public function getZipcode(): string
    {
        return $this->zipcode;
    }

    public function setZipcode(string $zipcode): static
    {
        $this->zipcode = $zipcode;

        return $this;
    }

    public function getCity(): string
    {
        return $this->city;
    }

    public function setCity(string $city): static
    {
        $this->city = $city;

        return $this;
    }

    public function getTelephone(): string
    {
        return $this->telephone;
    }

    public function setTelephone(string $telephone): static
    {
        $this->telephone = $telephone;

        return $this;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getInsuranceNumber(): string
    {
        return $this->insuranceNumber;
    }

    public function setInsuranceNumber(string $insuranceNumber): static
    {
        $this->insuranceNumber = $insuranceNumber;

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
            $treatment->setPatient($this);
        }

        return $this;
    }

    public function removeTreatment(Treatment $treatment): static
    {
        $this->treatments->removeElement($treatment);
        return $this;
    }

    /**
     * @return Collection<int, Prescription>
     */
    public function getPrescriptions(): Collection
    {
        return $this->prescriptions;
    }

    public function addPrescription(Prescription $prescription): static
    {
        if (!$this->prescriptions->contains($prescription)) {
            $this->prescriptions->add($prescription);
            $prescription->setPatient($this);
        }

        return $this;
    }

    public function removePrescription(Prescription $prescription): static
    {
        if ($this->prescriptions->removeElement($prescription)) {
            // set the owning side to null (unless already changed)
            if ($prescription->getPatient() === $this) {
                $prescription->setPatient(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Appointment>
     */
    public function getAppointments(): Collection
    {
        return $this->appointments;
    }

    public function addAppointment(Appointment $appointment): static
    {
        if (!$this->appointments->contains($appointment)) {
            $this->appointments->add($appointment);
            $appointment->setPatient($this);
        }

        return $this;
    }

    public function removeAppointment(Appointment $appointment): static
    {
        $this->appointments->removeElement($appointment);
        return $this;
    }

    /**
     * @return Collection<int, Invoice>
     */
    public function getPatientInvoice(): Collection
    {
        return $this->patient_invoice;
    }

    public function addPatientInvoice(Invoice $patientInvoice): static
    {
        if (!$this->patient_invoice->contains($patientInvoice)) {
            $this->patient_invoice->add($patientInvoice);
            $patientInvoice->setPatient($this);
        }

        return $this;
    }

    public function removePatientInvoice(Invoice $patientInvoice): static
    {
        if ($this->patient_invoice->removeElement($patientInvoice)) {
            // set the owning side to null (unless already changed)
            if ($patientInvoice->getPatient() === $this) {
                $patientInvoice->setPatient(null);
            }
        }

        return $this;
    }
}
