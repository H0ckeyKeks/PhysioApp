<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private string $name;

    #[ORM\Column(length: 255)]
    private string $passwordHash;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $passwordCode = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $passwordCodeTime = null;

    #[ORM\ManyToOne(inversedBy: 'users')]
    #[ORM\JoinColumn(nullable: false)]
    private Role $role;

    #[ORM\ManyToOne(inversedBy: 'users')]
    #[ORM\JoinColumn(nullable: false)]
    private Practice $practice;

    #[ORM\OneToMany(mappedBy: 'user', targetEntity: Therapist::class)]
    private Collection $therapists;

    #[ORM\Column(type: Types::BOOLEAN)]
    private bool $mustChangePassword = true;   // Default; new users have to always change their passwords after 1. login

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $lastLoginAt = null;


    public function __construct(string $name, string $passwordHash, Role $role, Practice $practice) {
        $this->name = $name;
        $this->passwordHash = $passwordHash;
        $this->role = $role;
        $this->practice = $practice;
        $this->therapists = new ArrayCollection();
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

    public function getPasswordHash(): string
    {
        return $this->passwordHash;
    }

    public function setPasswordHash(string $passwordHash): static
    {
        $this->passwordHash = $passwordHash;
        return $this;
    }

    public function getPasswordCode(): ?string
    {
        return $this->passwordCode;
    }

    public function setPasswordCode(?string $passwordCode): static
    {
        $this->passwordCode = $passwordCode;
        return $this;
    }

    public function getPasswordCodeTime(): ?\DateTimeImmutable
    {
        return $this->passwordCodeTime;
    }

    public function setPasswordCodeTime(?\DateTimeImmutable $passwordCodeTime): static
    {
        $this->passwordCodeTime = $passwordCodeTime;
        return $this;
    }

    public function getRole(): Role
    {
        return $this->role;
    }

    public function setRole(Role $role): static
    {
        $this->role = $role;
        return $this;
    }

    public function getPractice(): Practice
    {
        return $this->practice;
    }

    public function setPractice(Practice $practice): static
    {
        $this->practice = $practice;
        return $this;
    }

    // Functions which are essential for Symfony Security
    public function getPassword(): string
    {
        return $this->passwordHash;
    }

    public function getUserIdentifier(): string{
        return $this->name;
    }

    // Deleting temporary sensible data
    public function eraseCredentials(): void{
        $this->passwordCode = null;
    }

    // Return roles from role entity
    public function getRoles(): array{
        $roles = [$this->role->getRolename()];

        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    // Getter for mustChangePassword
    public function isMustChangePassword(): bool{
        return $this->mustChangePassword;
    }

    public function setMustChangePassword(bool $mustChangePassword): static{
        $this->mustChangePassword = $mustChangePassword;
        return $this;
    }

    public function getLastLoginAt(): ?\DateTimeImmutable
    {
        return $this->lastLoginAt;
    }

    public function setLastLoginAt(?\DateTimeImmutable $lastLoginAt): static
    {
        $this->lastLoginAt = $lastLoginAt;
        return $this;
    }
}
