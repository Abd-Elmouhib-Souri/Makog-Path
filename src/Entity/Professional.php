<?php

namespace App\Entity;

use App\Repository\ProfessionalRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Vich\UploaderBundle\Mapping\Annotation as Vich;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\HttpFoundation\File\UploadedFile;

#[ORM\Entity(repositoryClass: ProfessionalRepository::class)]
#[Vich\Uploadable]
class Professional
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(type: 'json')]
    private array $specialties = [];

    #[ORM\Column(type: 'json')]
    private array $education = [];

    #[ORM\Column(type: 'json')]
    private array $experience = [];

    #[ORM\Column(length: 500, nullable: true)]
    private ?string $address = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    private ?string $inPersonPrice = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    private ?string $onlinePrice = null;

    #[ORM\Column(length: 50)]
    private ?string $phone = null;

    #[ORM\Column(length: 255)]
    private ?string $email = null;

    #[Gedmo\Slug(fields: ['name'], updatable: false, separator: '-')]
    #[ORM\Column(length: 255, unique: true)]
    private ?string $slug = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(type: 'boolean', options: ['default' => true])]
    private bool $isActive = true;

    #[Vich\UploadableField(mapping: 'professional_photo', fileNameProperty: 'photoFilename')]
    private ?File $photoFile = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $photoFilename = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    // ========== RELATIONS CORRIGÉES ==========

    #[ORM\OneToOne(mappedBy: 'professional', targetEntity: Psychologues::class, cascade: ['persist', 'remove'])]
    private ?Psychologues $psychologues = null;

    // CORRIGÉ ICI → targetEntity + orphanRemoval + inversedBy correct
    #[ORM\OneToOne(mappedBy: 'professional', targetEntity: Kine::class, orphanRemoval: true)]
    private ?Kine $kine = null;

    #[ORM\OneToOne(mappedBy: 'professional', targetEntity: Infirmier::class, cascade: ['persist', 'remove'])]
    private ?Infirmier $infirmier = null;

    #[ORM\OneToOne(mappedBy: 'professional', targetEntity: Baby_sitters::class, cascade: ['persist', 'remove'])]
    private ?Baby_sitters $babySitter = null;

    #[ORM\OneToOne(mappedBy: 'professional', targetEntity: Dames_accompagnement::class, cascade: ['persist', 'remove'])]
    private ?Dames_accompagnement $dameAccompagnement = null;

    // ==========================================

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    // ... TOUS TES GETTERS/SETTERS RESTENT EXACTEMENT COMME AVANT ...

    public function getId(): ?int { return $this->id; }

    public function getName(): ?string { return $this->name; }
    public function setName(string $name): self { $this->name = $name; return $this; }

    public function getSpecialties(): array { return $this->specialties; }
    public function setSpecialties(array $specialties): self { $this->specialties = $specialties; return $this; }

    public function getEducation(): array { return $this->education; }
    public function setEducation(array $education): self { $this->education = $education; return $this; }

    public function getExperience(): array { return $this->experience; }
    public function setExperience(array $experience): self { $this->experience = $experience; return $this; }

    public function getAddress(): ?string { return $this->address; }
    public function setAddress(?string $address): self { $this->address = $address; return $this; }

    public function getInPersonPrice(): ?string { return $this->inPersonPrice; }
    public function setInPersonPrice(?string $inPersonPrice): self { $this->inPersonPrice = $inPersonPrice; return $this; }

    public function getOnlinePrice(): ?string { return $this->onlinePrice; }
    public function setOnlinePrice(?string $onlinePrice): self { $this->onlinePrice = $onlinePrice; return $this; }

    public function getPhone(): ?string { return $this->phone; }
    public function setPhone(string $phone): self { $this->phone = $phone; return $this; }

    public function getEmail(): ?string { return $this->email; }
    public function setEmail(string $email): self { $this->email = $email; return $this; }

    public function getSlug(): ?string { return $this->slug; }

    public function getCreatedAt(): ?\DateTimeImmutable { return $this->createdAt; }

    public function isActive(): bool { return $this->isActive; }
    public function setIsActive(bool $isActive): self { $this->isActive = $isActive; return $this; }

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
    public function getUpdatedAt(): ?\DateTimeImmutable { return $this->updatedAt; }

    // Relations getters/setters (inchangés)
    public function getPsychologues(): ?Psychologues { return $this->psychologues; }
    public function setPsychologues(?Psychologues $psychologues): self { $this->psychologues = $psychologues; return $this; }

    public function getKine(): ?Kine { return $this->kine; }
    public function setKine(?Kine $kine): self { $this->kine = $kine; return $this; }

    public function getInfirmier(): ?Infirmier { return $this->infirmier; }
    public function setInfirmier(?Infirmier $infirmier): self { $this->infirmier = $infirmier; return $this; }

    public function getBabySitter(): ?Baby_sitters { return $this->babySitter; }
    public function setBabySitter(?Baby_sitters $babySitter): self { $this->babySitter = $babySitter; return $this; }

    public function getDameAccompagnement(): ?Dames_accompagnement { return $this->dameAccompagnement; }
    public function setDameAccompagnement(?Dames_accompagnement $dame): self { $this->dameAccompagnement = $dame; return $this; }

    public function __toString(): string
    {
        return $this->name ?? 'Professionnel Makog';
    }
}