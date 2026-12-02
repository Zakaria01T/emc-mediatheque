<?php
declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Penalty
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Loan::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?Loan $loan = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?User $member = null;

    #[ORM\Column(type: 'integer')]
    private ?int $amountCents = null;

    #[ORM\Column(type: 'string', length: 30)]
    private ?string $reason = null;

    #[ORM\Column(type: 'string', length: 30)]
    private ?string $status = null;

    #[ORM\Column(type: 'datetime_immutable')]
    private ?\DateTimeImmutable $createdAt = null;

    public function getId(): ?int { return $this->id; }

    public function getLoan(): ?Loan { return $this->loan; }
    public function setLoan(Loan $value): static { $this->loan = $value; return $this; }

    public function getMember(): ?User { return $this->member; }
    public function setMember(User $value): static { $this->member = $value; return $this; }

    public function getAmountCents(): ?int { return $this->amountCents; }
    public function setAmountCents(int $value): static { $this->amountCents = $value; return $this; }

    public function getReason(): ?string { return $this->reason; }
    public function setReason(string $value): static { $this->reason = $value; return $this; }

    public function getStatus(): ?string { return $this->status; }
    public function setStatus(string $value): static { $this->status = $value; return $this; }

    public function getCreatedAt(): ?\DateTimeImmutable { return $this->createdAt; }
    public function setCreatedAt(\DateTimeImmutable $value): static { $this->createdAt = $value; return $this; }

    public function __toString(): string { return (string) ($this->reason ?? 'Penalty'); }
}
