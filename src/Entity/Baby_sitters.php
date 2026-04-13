<?php

namespace App\Entity;

use App\Repository\Baby_sittersRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Vich\UploaderBundle\Mapping\Annotation as Vich;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\HttpFoundation\File\UploadedFile;

#[ORM\Entity(repositoryClass: Baby_sittersRepository::class)]
#[Vich\Uploadable]
class Baby_sitters
{
    #[ORM\Id]
    #[ORM\OneToOne(inversedBy: 'babySitter', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(name: 'id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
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

    #[ORM\Column(name: "formation_secourisme", type: 'boolean', options: ['default' => false])]
    private bool $formationSecourisme = false;

    #[ORM\Column(type: 'boolean', options: ['default' => true])]
    private bool $isActive = true;

    #[Gedmo\Slug(fields: ['nom'], updatable: false, separator: '-')]
    #[ORM\Column(length: 255, unique: true)]
    private ?string $slug = null;

    #[Vich\UploadableField(mapping: 'babysitter_photo', fileNameProperty: 'photoFilename')]
    private ?File $photoFile = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $photoFilename = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $title = null;

    // ==================================================
    // GETTERS & SETTERS – TOUS LES CHAMPS SONT COUVERTS
    // ==================================================

    public function getId(): ?int
    {
        return $this->professional?->getId();
    }

    public function getProfessional(): ?Professional
    {
        return $this->professional;
    }

    public function setProfessional(Professional $professional): self
    {
        $this->professional = $professional;
        return $this;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): self
    {
        $this->nom = $nom;
        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(?string $telephone): self
    {
        $this->telephone = $telephone;
        return $this;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(?string $address): self
    {
        $this->address = $address;
        return $this;
    }

    public function getInPersonPrice(): ?string
    {
        return $this->inPersonPrice;
    }

    public function setInPersonPrice(?string $inPersonPrice): self
    {
        $this->inPersonPrice = $inPersonPrice;
        return $this;
    }

    public function isFormationSecourisme(): bool
    {
        return $this->formationSecourisme;
    }

    public function setFormationSecourisme(bool $formationSecourisme): self
    {
        $this->formationSecourisme = $formationSecourisme;
        return $this;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function setIsActive(bool $isActive): self
    {
        $this->isActive = $isActive;
        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): self
    {
        $this->title = $title;
        return $this;
    }

    // Photo upload methods (déjà parfaites)
    public function setPhotoFile(?File $photoFile = null): self
    {
        $this->photoFile = $photoFile;
        if ($photoFile instanceof UploadedFile) {
            $this->updatedAt = new \DateTimeImmutable();
        }
        return $this;
    }

    public function getPhotoFile(): ?File
    {
        return $this->photoFile;
    }

    public function getPhotoFilename(): ?string
    {
        return $this->photoFilename;
    }

    public function setPhotoFilename(?string $photoFilename): self
    {
        $this->photoFilename = $photoFilename;
        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function __toString(): string
    {
        return trim(($this->title ?? '') . ' ' . ($this->nom ?? 'Baby-sitter'));
    }
}