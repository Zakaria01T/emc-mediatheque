<?php
declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Index(name: 'IDX_RESV_WORK_QUEUE', columns: ['work_id', 'status', 'created_at'])]
class Reservation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Work::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?Work $work = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?User $member = null;

    #[ORM\ManyToOne(targetEntity: Library::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?Library $pickupLibrary = null;

    #[ORM\Column(type: 'datetime_immutable')]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(type: 'string', length: 30)]
    private ?string $status = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $readyUntil = null;

    #[ORM\ManyToOne(targetEntity: Copy::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?Copy $copy = null;

    public function getId(): ?int { return $this->id; }

    public function getWork(): ?Work { return $this->work; }
    public function setWork(Work $value): static { $this->work = $value; return $this; }

    public function getMember(): ?User { return $this->member; }
    public function setMember(User $value): static { $this->member = $value; return $this; }

    public function getPickupLibrary(): ?Library { return $this->pickupLibrary; }
    public function setPickupLibrary(Library $value): static { $this->pickupLibrary = $value; return $this; }

    public function getCreatedAt(): ?\DateTimeImmutable { return $this->createdAt; }
    public function setCreatedAt(\DateTimeImmutable $value): static { $this->createdAt = $value; return $this; }

    public function getStatus(): ?string { return $this->status; }
    public function setStatus(string $value): static { $this->status = $value; return $this; }

    public function getReadyUntil(): ?\DateTimeImmutable { return $this->readyUntil; }
    public function setReadyUntil(?\DateTimeImmutable $value): static { $this->readyUntil = $value; return $this; }

    public function getCopy(): ?Copy { return $this->copy; }
    public function setCopy(?Copy $value): static { $this->copy = $value; return $this; }

    public function __toString(): string { return (string) ($this->status ?? 'Reservation'); }
}
