<?php
declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Index(name: 'IDX_WORK_TITLE', columns: ['title'])]
class Work
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 255)]
    private ?string $title = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    #[ORM\Column(type: 'string', length: 30)]
    private ?string $category = null;

    #[ORM\Column(type: 'string', length: 10, nullable: true)]
    private ?string $language = null;

    public function getId(): ?int { return $this->id; }

    public function getTitle(): ?string { return $this->title; }
    public function setTitle(string $value): static { $this->title = $value; return $this; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $value): static { $this->description = $value; return $this; }

    public function getCategory(): ?string { return $this->category; }
    public function setCategory(string $value): static { $this->category = $value; return $this; }

    public function getLanguage(): ?string { return $this->language; }
    public function setLanguage(?string $value): static { $this->language = $value; return $this; }

    public function __toString(): string { return (string) ($this->title ?? 'Work'); }
}
