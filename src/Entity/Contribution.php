<?php
declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Contribution
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Work::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?Work $work = null;

    #[ORM\ManyToOne(targetEntity: Contributor::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?Contributor $contributor = null;

    #[ORM\Column(type: 'string', length: 50)]
    private ?string $role = null;

    public function getId(): ?int { return $this->id; }

    public function getWork(): ?Work { return $this->work; }
    public function setWork(Work $value): static { $this->work = $value; return $this; }

    public function getContributor(): ?Contributor { return $this->contributor; }
    public function setContributor(Contributor $value): static { $this->contributor = $value; return $this; }

    public function getRole(): ?string { return $this->role; }
    public function setRole(string $value): static { $this->role = $value; return $this; }

    public function __toString(): string { return (string) ($this->role ?? 'Contribution'); }
}
