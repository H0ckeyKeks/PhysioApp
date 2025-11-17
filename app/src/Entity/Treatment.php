<?php

namespace App\Entity;

use App\Repository\TreatmentRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TreatmentRepository::class)]
class Treatment
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'treatments')]
    #[ORM\JoinColumn(nullable: false)]
    private Room $room;

    #[ORM\ManyToOne(inversedBy: 'treatments')]
    #[ORM\JoinColumn(nullable: false)]
    private Patient $patient;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $date = null;

    #[ORM\Column(type: Types::TIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $time = null;

    #[ORM\Column(nullable: true)]
    private ?int $duration = null;


    #[ORM\OneToOne(mappedBy: 'treatment', cascade: ['persist', 'remove'])]
    private Signature $signature;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $type = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $place = null;

    /**
     * @var Collection<int, Note>
     */
    #[ORM\OneToMany(targetEntity: Note::class, mappedBy: 'treatment', cascade: ['persist'], orphanRemoval: true)]
    private Collection $notes;

    #[ORM\ManyToOne(inversedBy: 'treatments')]
    #[ORM\JoinColumn(nullable: false)]
    private Prescription $prescription;

    /**
     * @var Collection<int, Appointment>
     */
    #[ORM\OneToMany(targetEntity: Appointment::class, mappedBy: 'treatment', cascade: ['persist', 'remove'])]
    private Collection $appointments;

    #[ORM\OneToOne(mappedBy: 'treatment', cascade: ['persist', 'remove'])]
    private ?TherapyReport $therapyReport = null;

    public function __construct(Room $room, Patient $patient, Signature $signature, Prescription $prescription)
    {
        $this->room = $room;
        $this->patient = $patient;
        $this->signature = $signature;
        $this->prescription = $prescription;
        $this->notes = new ArrayCollection();
        $this->appointments = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRoom(): Room
    {
        return $this->room;
    }

    public function setRoom(Room $room): static
    {
        $this->room = $room;
        return $this;
    }

    public function getPatient(): Patient
    {
        return $this->patient;
    }

    public function setPatient(Patient $patient): static
    {
        $this->patient = $patient;
        return $this;
    }

    public function getDate(): ?\DateTimeImmutable
    {
        return $this->date;
    }

    public function setDate(?\DateTimeImmutable $date): static
    {
        $this->date = $date;
        return $this;
    }

    public function getTime(): ?\DateTimeImmutable
    {
        return $this->time;
    }

    public function setTime(?\DateTimeImmutable $time): static
    {
        $this->time = $time;
        return $this;
    }

    public function getDuration(): ?int
    {
        return $this->duration;
    }

    public function setDuration(?int $duration): static
    {
        $this->duration = $duration;
        return $this;
    }

    public function getSignature(): Signature
    {
        return $this->signature;
    }

    public function setSignature(Signature $signature): static
    {
        $this->signature = $signature;

        if ($signature->getTreatment() !== $this) {
            $signature->setTreatment($this);
        }

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): static
    {
        $this->type = $type;
        return $this;
    }

    public function getPlace(): ?string
    {
        return $this->place;
    }

    public function setPlace(?string $place): static
    {
        $this->place = $place;
        return $this;
    }

    /**
     * @return Collection<int, Note>
     */
    public function getNotes(): Collection
    {
        return $this->notes;
    }

    public function addNote(Note $note): static
    {
        if (!$this->notes->contains($note)) {
            $this->notes->add($note);
            $note->setTreatment($this);
        }

        return $this;
    }

    public function removeNote(Note $note): static
    {
        $this->notes->removeElement($note);
        return $this;
    }

    public function getPrescription(): Prescription
    {
        return $this->prescription;
    }

    public function setPrescription(Prescription $prescription): static
    {
        $this->prescription = $prescription;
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
            $appointment->setTreatment($this);
        }

        return $this;
    }

    public function removeAppointment(Appointment $appointment): static
    {
        $this->appointments->removeElement($appointment);
        return $this;
    }

    public function getTherapyReport(): ?TherapyReport
    {
        return $this->therapyReport;
    }

    public function setTherapyReport(?TherapyReport $therapyReport): static
    {
        if ($therapyReport === null && $this->therapyReport !== null) {
            $this->therapyReport->setTreatment(null);
        }

        if ($therapyReport !== null && $therapyReport->getTreatment() !== $this) {
            $therapyReport->setTreatment($this);
        }

        $this->therapyReport = $therapyReport;
        return $this;
    }

    public function __toString(): string
    {
        $label = $this->type ?? 'Behandlung';

        if ($this->patient) {
            $label .= ' - ' . $this->patient->getName();
        }

        if ($this->date) {
            $label .= ' (' . $this->date->format('d.m.Y') . ')';
        }

        return $label;
    }
}
