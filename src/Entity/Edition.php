<?php
declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Edition
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Work::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?Work $work = null;

    #[ORM\Column(type: 'string', length: 20, nullable: true, unique: true)]
    private ?string $isbn = null;

    #[ORM\Column(type: 'string', length: 160, nullable: true)]
    private ?string $publisher = null;

    #[ORM\Column(type: 'integer', nullable: true)]
    private ?int $publicationYear = null;

    #[ORM\Column(type: 'string', length: 500, nullable: true)]
    private ?string $coverUrl = null;

    public function getId(): ?int { return $this->id; }

    public function getWork(): ?Work { return $this->work; }
    public function setWork(Work $value): static { $this->work = $value; return $this; }

    public function getIsbn(): ?string { return $this->isbn; }
    public function setIsbn(?string $value): static { $this->isbn = $value; return $this; }

    public function getPublisher(): ?string { return $this->publisher; }
    public function setPublisher(?string $value): static { $this->publisher = $value; return $this; }

    public function getPublicationYear(): ?int { return $this->publicationYear; }
    public function setPublicationYear(?int $value): static { $this->publicationYear = $value; return $this; }

    public function getCoverUrl(): ?string { return $this->coverUrl; }
    public function setCoverUrl(?string $value): static { $this->coverUrl = $value; return $this; }

    public function __toString(): string { return (string) ($this->isbn ?? 'Edition'); }
}
