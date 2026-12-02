<?php
declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Index(name: 'IDX_LOAN_STATUS', columns: ['status'])]
class Loan
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Copy::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?Copy $copy = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?User $member = null;

    #[ORM\Column(type: 'datetime_immutable')]
    private ?\DateTimeImmutable $borrowedAt = null;

    #[ORM\Column(type: 'datetime_immutable')]
    private ?\DateTimeImmutable $dueAt = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $returnedAt = null;

    #[ORM\Column(type: 'integer')]
    private ?int $renewalCount = null;

    #[ORM\Column(type: 'string', length: 30)]
    private ?string $status = null;

    public function getId(): ?int { return $this->id; }

    public function getCopy(): ?Copy { return $this->copy; }
    public function setCopy(Copy $value): static { $this->copy = $value; return $this; }

    public function getMember(): ?User { return $this->member; }
    public function setMember(User $value): static { $this->member = $value; return $this; }

    public function getBorrowedAt(): ?\DateTimeImmutable { return $this->borrowedAt; }
    public function setBorrowedAt(\DateTimeImmutable $value): static { $this->borrowedAt = $value; return $this; }

    public function getDueAt(): ?\DateTimeImmutable { return $this->dueAt; }
    public function setDueAt(\DateTimeImmutable $value): static { $this->dueAt = $value; return $this; }

    public function getReturnedAt(): ?\DateTimeImmutable { return $this->returnedAt; }
    public function setReturnedAt(?\DateTimeImmutable $value): static { $this->returnedAt = $value; return $this; }

    public function getRenewalCount(): ?int { return $this->renewalCount; }
    public function setRenewalCount(int $value): static { $this->renewalCount = $value; return $this; }

    public function getStatus(): ?string { return $this->status; }
    public function setStatus(string $value): static { $this->status = $value; return $this; }

    public function __toString(): string { return (string) ($this->status ?? 'Loan'); }
}
