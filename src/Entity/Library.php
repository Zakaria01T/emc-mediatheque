<?php
declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Library
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 120)]
    private ?string $name = null;

    #[ORM\Column(type: 'string', length: 255)]
    private ?string $address = null;

    #[ORM\Column(type: 'string', length: 100)]
    private ?string $city = null;

    public function getId(): ?int { return $this->id; }

    public function getName(): ?string { return $this->name; }
    public function setName(string $value): static { $this->name = $value; return $this; }

    public function getAddress(): ?string { return $this->address; }
    public function setAddress(string $value): static { $this->address = $value; return $this; }

    public function getCity(): ?string { return $this->city; }
    public function setCity(string $value): static { $this->city = $value; return $this; }

    public function __toString(): string { return (string) ($this->name ?? 'Library'); }
}
