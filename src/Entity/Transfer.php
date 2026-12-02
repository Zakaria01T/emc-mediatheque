<?php
declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Transfer
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Copy::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?Copy $copy = null;

    #[ORM\ManyToOne(targetEntity: Library::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?Library $origin = null;

    #[ORM\ManyToOne(targetEntity: Library::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?Library $destination = null;

    #[ORM\Column(type: 'datetime_immutable')]
    private ?\DateTimeImmutable $requestedAt = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $completedAt = null;

    #[ORM\Column(type: 'string', length: 30)]
    private ?string $status = null;

    public function getId(): ?int { return $this->id; }

    public function getCopy(): ?Copy { return $this->copy; }
    public function setCopy(Copy $value): static { $this->copy = $value; return $this; }

    public function getOrigin(): ?Library { return $this->origin; }
    public function setOrigin(Library $value): static { $this->origin = $value; return $this; }

    public function getDestination(): ?Library { return $this->destination; }
    public function setDestination(Library $value): static { $this->destination = $value; return $this; }

    public function getRequestedAt(): ?\DateTimeImmutable { return $this->requestedAt; }
    public function setRequestedAt(\DateTimeImmutable $value): static { $this->requestedAt = $value; return $this; }

    public function getCompletedAt(): ?\DateTimeImmutable { return $this->completedAt; }
    public function setCompletedAt(?\DateTimeImmutable $value): static { $this->completedAt = $value; return $this; }

    public function getStatus(): ?string { return $this->status; }
    public function setStatus(string $value): static { $this->status = $value; return $this; }

    public function __toString(): string { return (string) ($this->status ?? 'Transfer'); }
}
