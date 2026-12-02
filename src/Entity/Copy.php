<?php
declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Index(name: 'IDX_COPY_STATUS', columns: ['status'])]
class Copy
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Edition::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?Edition $edition = null;

    #[ORM\ManyToOne(targetEntity: Library::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?Library $library = null;

    #[ORM\Column(type: 'string', length: 70, unique: true)]
    private ?string $barcode = null;

    #[ORM\Column(type: 'string', length: 30)]
    private ?string $status = null;

    #[ORM\Column(name: 'condition_state', type: 'string', length: 30)]
    private ?string $condition = null;

    public function getId(): ?int { return $this->id; }

    public function getEdition(): ?Edition { return $this->edition; }
    public function setEdition(Edition $value): static { $this->edition = $value; return $this; }

    public function getLibrary(): ?Library { return $this->library; }
    public function setLibrary(Library $value): static { $this->library = $value; return $this; }

    public function getBarcode(): ?string { return $this->barcode; }
    public function setBarcode(string $value): static { $this->barcode = $value; return $this; }

    public function getStatus(): ?string { return $this->status; }
    public function setStatus(string $value): static { $this->status = $value; return $this; }

    public function getCondition(): ?string { return $this->condition; }
    public function setCondition(string $value): static { $this->condition = $value; return $this; }

    public function __toString(): string { return (string) ($this->barcode ?? 'Copy'); }
}
