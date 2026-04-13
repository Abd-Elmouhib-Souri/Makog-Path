<?php

namespace App\Entity;

use App\Repository\KineRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Vich\UploaderBundle\Mapping\Annotation as Vich;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\HttpFoundation\File\UploadedFile;

#[ORM\Entity(repositoryClass: KineRepository::class)]
#[ORM\Table(name: 'kine')]
#[Vich\Uploadable]
class Kine
{
    #[ORM\Id]
    #[ORM\OneToOne(inversedBy: 'kine', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false, onDelete: "CASCADE")]
    private ?Professional $professional = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $email = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $telephone = null;

    #[ORM\Column(length: 500, nullable: true)]
    private ?string $address = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    private ?string $inPersonPrice = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    private ?string $onlinePrice = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $specialty = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $experience = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $title = null;

    #[ORM\Column(type: 'boolean', options: ['default' => true])]
    private bool $isActive = true;

    #[Gedmo\Slug(fields: ['nom'], updatable: false, separator: '-')]
    #[ORM\Column(length: 255, unique: true)]
    private ?string $slug = null;

    #[Vich\UploadableField(mapping: 'kine_photo', fileNameProperty: 'photoFilename')]
    private ?File $photoFile = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $photoFilename = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    // GETTERS & SETTERS (identique à Psychologues)
    public function getId(): ?int { return $this->professional?->getId(); }
    public function getProfessional(): ?Professional { return $this->professional; }
    public function setProfessional(Professional $professional): self { $this->professional = $professional; return $this; }

    public function getNom(): ?string { return $this->nom; }
    public function setNom(string $nom): self { $this->nom = $nom; return $this; }

    public function getEmail(): ?string { return $this->email; }
    public function setEmail(?string $email): self { $this->email = $email; return $this; }

    public function getTelephone(): ?string { return $this->telephone; }
    public function setTelephone(?string $telephone): self { $this->telephone = $telephone; return $this; }

    public function getAddress(): ?string { return $this->address; }
    public function setAddress(?string $address): self { $this->address = $address; return $this; }

    public function getInPersonPrice(): ?string { return $this->inPersonPrice; }
    public function setInPersonPrice(?string $inPersonPrice): self { $this->inPersonPrice = $inPersonPrice; return $this; }

    public function getOnlinePrice(): ?string { return $this->onlinePrice; }
    public function setOnlinePrice(?string $onlinePrice): self { $this->onlinePrice = $onlinePrice; return $this; }

    public function getSpecialty(): ?string { return $this->specialty; }
    public function setSpecialty(?string $specialty): self { $this->specialty = $specialty; return $this; }

    public function getExperience(): ?string { return $this->experience; }
    public function setExperience(?string $experience): self { $this->experience = $experience; return $this; }

    public function getTitle(): ?string { return $this->title; }
    public function setTitle(?string $title): self { $this->title = $title; return $this; }

    public function isActive(): bool { return $this->isActive; }
    public function setIsActive(bool $isActive): self { $this->isActive = $isActive; return $this; }

    public function getSlug(): ?string { return $this->slug; }

    public function setPhotoFile(?File $photoFile = null): self
    {
        $this->photoFile = $photoFile;
        if ($photoFile instanceof UploadedFile) {
            $this->updatedAt = new \DateTimeImmutable();
        }
        return $this;
    }
    public function getPhotoFile(): ?File { return $this->photoFile; }

    public function getPhotoFilename(): ?string { return $this->photoFilename; }
    public function setPhotoFilename(?string $photoFilename): self { $this->photoFilename = $photoFilename; return $this; }

    public function __toString(): string
    {
        return trim(($this->title ?? '') . ' ' . ($this->nom ?? 'Kinésithérapeute'));
    }
}