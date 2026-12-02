<?php
declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class User implements \Symfony\Component\Security\Core\User\UserInterface, \Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 180, unique: true)]
    private ?string $email = null;

    #[ORM\Column(type: 'string', length: 255)]
    private ?string $password = null;

    #[ORM\Column(type: 'string', length: 160)]
    private ?string $fullName = null;

    #[ORM\Column(type: 'json')]
    private array $roles = [];

    #[ORM\ManyToOne(targetEntity: Subscription::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?Subscription $subscription = null;

    #[ORM\ManyToOne(targetEntity: Library::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?Library $homeLibrary = null;

    #[ORM\Column(type: 'boolean')]
    private ?bool $active = null;

    public function getId(): ?int { return $this->id; }

    public function getEmail(): ?string { return $this->email; }
    public function setEmail(string $value): static { $this->email = $value; return $this; }

    public function getPassword(): ?string { return $this->password; }
    public function setPassword(string $value): static { $this->password = $value; return $this; }

    public function getFullName(): ?string { return $this->fullName; }
    public function setFullName(string $value): static { $this->fullName = $value; return $this; }


    public function getSubscription(): ?Subscription { return $this->subscription; }
    public function setSubscription(?Subscription $value): static { $this->subscription = $value; return $this; }

    public function getHomeLibrary(): ?Library { return $this->homeLibrary; }
    public function setHomeLibrary(?Library $value): static { $this->homeLibrary = $value; return $this; }

    public function getActive(): ?bool { return $this->active; }
    public function setActive(bool $value): static { $this->active = $value; return $this; }

    private ?string $plainPassword = null;

    public function getPlainPassword(): ?string { return $this->plainPassword; }
    public function setPlainPassword(?string $password): static { $this->plainPassword = $password; return $this; }

    public function getUserIdentifier(): string { return (string) $this->email; }
    public function eraseCredentials(): void {}
    public function getRoles(): array { return array_values(array_unique(array_merge($this->roles, ['ROLE_USER']))); }
    public function setRoles(array $roles): static { $this->roles = $roles; return $this; }
    public function __toString(): string { return (string) ($this->email ?? 'User'); }
}
