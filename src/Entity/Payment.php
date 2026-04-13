<?php

// src/Entity/Payment.php
namespace App\Entity;

use App\Repository\PaymentRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PaymentRepository::class)]
class Payment
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Professional $professional = null;

    #[ORM\Column(length: 100)]
    private ?string $customerName = null;

    #[ORM\Column(length: 100)]
    private ?string $customerFamilyName = null;

    #[ORM\Column(length: 20)]
    private ?string $customerPhone = null;

    #[ORM\Column(length: 100)]
    private ?string $customerEmail = null;

    #[ORM\Column(length: 50)]
    private ?string $customerCin = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $appointmentDate = null;

    #[ORM\Column(type: Types::TIME_MUTABLE)]
    private ?\DateTimeInterface $appointmentTime = null;

    #[ORM\Column]
    private ?int $durationMinutes = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $baseTariff = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $tvaAmount = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $totalAmount = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $paymentMethodId = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $stripePaymentId = null;

    #[ORM\Column(length: 20)]
    private ?string $paymentStatus = 'pending';

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $createdAt = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $updatedAt = null;

    public function __construct()
    {
        $this->createdAt = new \DateTime();
        $this->updatedAt = new \DateTime();
    }

    // Getters and Setters for all properties
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProfessional(): ?Professional
    {
        return $this->professional;
    }

    public function setProfessional(?Professional $professional): static
    {
        $this->professional = $professional;
        return $this;
    }

    public function getCustomerName(): ?string
    {
        return $this->customerName;
    }

    public function setCustomerName(string $customerName): static
    {
        $this->customerName = $customerName;
        return $this;
    }

public function getCustomerFamilyName(): ?string
{
    return $this->customerFamilyName;
}

public function setCustomerFamilyName(string $customerFamilyName): static
{
    $this->customerFamilyName = $customerFamilyName;
    return $this;
}

public function getCustomerPhone(): ?string
{
    return $this->customerPhone;
}

public function setCustomerPhone(string $customerPhone): static
{
    $this->customerPhone = $customerPhone;
    return $this;
}

public function getCustomerEmail(): ?string
{
    return $this->customerEmail;
}

public function setCustomerEmail(string $customerEmail): static
{
    $this->customerEmail = $customerEmail;
    return $this;
}

public function getCustomerCin(): ?string
{
    return $this->customerCin;
}

public function setCustomerCin(string $customerCin): static
{
    $this->customerCin = $customerCin;
    return $this;
}

public function getAppointmentDate(): ?\DateTimeInterface
{
    return $this->appointmentDate;
}

public function setAppointmentDate(\DateTimeInterface $appointmentDate): static
{
    $this->appointmentDate = $appointmentDate;
    return $this;
}

public function getAppointmentTime(): ?\DateTimeInterface
{
    return $this->appointmentTime;
}

public function setAppointmentTime(\DateTimeInterface $appointmentTime): static
{
    $this->appointmentTime = $appointmentTime;
    return $this;
}

public function getDurationMinutes(): ?int
{
    return $this->durationMinutes;
}

public function setDurationMinutes(int $durationMinutes): static
{
    $this->durationMinutes = $durationMinutes;
    return $this;
}

public function getBaseTariff(): ?string
{
    return $this->baseTariff;
}

public function setBaseTariff(string $baseTariff): static
{
    $this->baseTariff = $baseTariff;
    return $this;
}

public function getTvaAmount(): ?string
{
    return $this->tvaAmount;
}

public function setTvaAmount(string $tvaAmount): static
{
    $this->tvaAmount = $tvaAmount;
    return $this;
}

public function getTotalAmount(): ?string
{
    return $this->totalAmount;
}

public function setTotalAmount(string $totalAmount): static
{
    $this->totalAmount = $totalAmount;
    return $this;
}

public function getPaymentMethodId(): ?string
{
    return $this->paymentMethodId;
}

public function setPaymentMethodId(?string $paymentMethodId): static
{
    $this->paymentMethodId = $paymentMethodId;
    return $this;
}

public function getStripePaymentId(): ?string
{
    return $this->stripePaymentId;
}

public function setStripePaymentId(?string $stripePaymentId): static
{
    $this->stripePaymentId = $stripePaymentId;
    return $this;
}

public function getPaymentStatus(): ?string
{
    return $this->paymentStatus;
}

public function setPaymentStatus(string $paymentStatus): static
{
    $this->paymentStatus = $paymentStatus;
    return $this;
}

public function getCreatedAt(): ?\DateTimeInterface
{
    return $this->createdAt;
}

public function setCreatedAt(\DateTimeInterface $createdAt): static
{
    $this->createdAt = $createdAt;
    return $this;
}

public function getUpdatedAt(): ?\DateTimeInterface
{
    return $this->updatedAt;
}

public function setUpdatedAt(\DateTimeInterface $updatedAt): static
{
    $this->updatedAt = $updatedAt;
    return $this;
}
}
