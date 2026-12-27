<?php

namespace App\Entity;

use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use App\Repository\UserEntityRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

#[ORM\Entity(repositoryClass: UserEntityRepository::class)]
#[UniqueEntity(field: ['email'], message: 'Email already registered.')]
#[ORM\Table(name : 'users')]
class UserEntity implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\Column(length: 50, type: 'string', unique: true)]
    private ?string $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Please enter your name')]
    #[Assert\Length(min: 2, max: 225)]
    private ?string $name = null;

    #[ORM\Column(length: 50)]
    #[Assert\NotBlank(message: 'Please enter an email address')]
    #[Assert\Email(message: 'Please enter a valid email address.')]
    private ?string $email = null;

    #[ORM\Column(length: 20)]
    #[Assert\NotBlank(message: 'Please enter a valid phone number')]
    #[Assert\Regex(pattern: '/\A\+[1-9]\d{1,14}\z/', message: "Enter a valid phone number")]
    private ?string $phone_number = null;

    #[ORM\Column(length:225)]
    #[Assert\NotBlank(message: 'Please enter a secure password')]
    #[Assert\Length(min: 8, max: 225)]
    #[Assert\Regex(pattern: '/\A(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d]).{8,128}\z/', message: 'Password must contain a letter and number and atleast a minimum of 8characters')]
    private ?string $password = null;

    #[ORM\Column(length: 30)]
    private ?string $role = null;

    #[ORM\Column(length: 20)]
    private ?string $status = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank]
    #[Assert\Timezone]
    private ?string $time_zone = null;

    #[ORM\Column(options: ['default' => false])]
    private bool $isVerified = false;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE,)]
    private ?\DateTimeImmutable $created_at = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE,)]
    private ?\DateTimeImmutable $updated_at = null;

    public function getId(){ return $this->id; }
    public function getName(): ?string { return $this->name; }
    public function getEmail(): ?string { return $this->email; }
    public function getPhoneNumber(): ?string { return $this->phone_number; }
    public function getPassword(): ?string { return $this->password; }
    public function getRole(): ?string { return $this->role; }
    public function getStatus(): ?string { return $this->status; }
    public function getTimeZone(): ?string { return $this->time_zone; }
    public function getCreatedAt(): ?\DateTimeImmutable { return $this->created_at; }
    public function getUpdatedAt(): ?\DateTimeImmutable { return $this->updated_at; }
    public function getRoles(): array{ return $this->role ? [$this->role] : [];}
    public function getUserIdentifier(): string{ return $this->email ?? ''; }
    public function isVerified(): bool{ return $this->isVerified; }





    public function setId(string $id): static { $this->id = $id; return $this; }
    public function setName(string $name): static { $this->name = $name; return $this; }
    public function setEmail(string $email): static { $this->email = $email; return $this; }
    public function setPhoneNumber(string $phone_number): static { $this->phone_number = $phone_number; return $this; }
    public function setPassword(string $password): static { $this->password = $password; return $this; }
    public function setRole(string $role): static { $this->role = $role; return $this; }
    public function setStatus(string $status): static { $this->status = $status; return $this; }
    public function setTimeZone(string $time_zone): static { $this->time_zone = $time_zone; return $this; }
    public function setCreatedAt(\DateTimeImmutable $created_at): static { $this->created_at = $created_at; return $this; }
    public function setUpdatedAt(\DateTimeImmutable $updated_at): static { $this->updated_at = $updated_at; return $this; }
    public function setIsVerified(bool $isVerified): static{ $this->isVerified = $isVerified;  return $this; }
}