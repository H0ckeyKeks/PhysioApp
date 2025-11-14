<?php

namespace App\Entity;

use App\Repository\PracticeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PracticeRepository::class)]
class Practice
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private string $name;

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

    #[ORM\Column(length: 50)]
    private string $taxNumber;

    #[ORM\Column(length: 50)]
    private string $bankAccount;

    /**
     * @var Collection<int, Therapist>
     */
    #[ORM\OneToMany(targetEntity: Therapist::class, mappedBy: 'practice')]
    private Collection $therapists;

    /**
     * @var Collection<int, Room>
     */
    #[ORM\OneToMany(targetEntity: Room::class, mappedBy: 'practice')]
    private Collection $rooms;

    /**
     * @var Collection<int, User>
     */
    #[ORM\OneToMany(targetEntity: User::class, mappedBy: 'practice')]
    private Collection $users;

    public function __construct(string $name, string $street, string $streetNumber, string $zipcode, string $city, string $telephone, string $email, string $taxNumber, string $bankAccount)
    {
        $this->name = $name;
        $this->street = $street;
        $this->streetNumber = $streetNumber;
        $this->zipcode = $zipcode;
        $this->city = $city;
        $this->telephone = $telephone;
        $this->email = $email;
        $this->taxNumber = $taxNumber;
        $this->bankAccount = $bankAccount;
        $this->therapists = new ArrayCollection();
        $this->rooms = new ArrayCollection();
        $this->users = new ArrayCollection();
    }

    public function getUsers(): Collection
    {
        return $this->users;
    }

    public function addUser(User $user): static
    {
        if (!$this->users->contains($user)) {
            $this->users->add($user);
            $user->setPractice($this);
        }

        return $this;
    }

    public function removeUser(User $user): static
    {
        $this->users->removeElement($user);
        return $this;
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getTaxNumber(): string
    {
        return $this->taxNumber;
    }

    public function setTaxNumber(string $taxNumber): static
    {
        $this->taxNumber = $taxNumber;

        return $this;
    }

    public function getBankAccount(): string
    {
        return $this->bankAccount;
    }

    public function setBankAccount(string $bankAccount): static
    {
        $this->bankAccount = $bankAccount;

        return $this;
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
            $therapist->setPractice($this);
        }

        return $this;
    }

    public function removeTherapist(Therapist $therapist): static
    {
        if ($this->therapists->removeElement($therapist)) {
            // set the owning side to null (unless already changed)
            if ($therapist->getPractice() === $this) {
                $therapist->setPractice(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Room>
     */
    public function getRooms(): Collection
    {
        return $this->rooms;
    }

    public function addRoom(Room $room): static
    {
        if (!$this->rooms->contains($room)) {
            $this->rooms->add($room);
            $room->setPractice($this);
        }

        return $this;
    }

    public function removeRoom(Room $practice): static
    {
        if ($this->rooms->removeElement($practice)) {
            // set the owning side to null (unless already changed)
            if ($practice->getPractice() === $this) {
                $practice->setPractice(null);
            }
        }

        return $this;
    }
}
