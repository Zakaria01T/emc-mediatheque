<?php
declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Subscription
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 100)]
    private ?string $name = null;

    #[ORM\Column(type: 'integer')]
    private ?int $maxLoans = null;

    #[ORM\Column(type: 'integer')]
    private ?int $loanDays = null;

    #[ORM\Column(type: 'integer')]
    private ?int $finePerDay = null;

    #[ORM\Column(type: 'integer')]
    private ?int $maxRenewals = null;

    public function getId(): ?int { return $this->id; }

    public function getName(): ?string { return $this->name; }
    public function setName(string $value): static { $this->name = $value; return $this; }

    public function getMaxLoans(): ?int { return $this->maxLoans; }
    public function setMaxLoans(int $value): static { $this->maxLoans = $value; return $this; }

    public function getLoanDays(): ?int { return $this->loanDays; }
    public function setLoanDays(int $value): static { $this->loanDays = $value; return $this; }

    public function getFinePerDay(): ?int { return $this->finePerDay; }
    public function setFinePerDay(int $value): static { $this->finePerDay = $value; return $this; }

    public function getMaxRenewals(): ?int { return $this->maxRenewals; }
    public function setMaxRenewals(int $value): static { $this->maxRenewals = $value; return $this; }

    public function __toString(): string { return (string) ($this->name ?? 'Subscription'); }
}
