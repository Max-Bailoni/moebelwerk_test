<?php

namespace App\Entity;

use App\Repository\AddressRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AddressRepository::class)]
class Address
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(mappedBy: 'address', targetEntity: User::class, cascade: ['persist', 'remove'])]
    private ?User $user = null;

    #[ORM\Column(length: 3, nullable: true)]
    private ?string $isPrimary = 'No'; // default 'No'

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $street = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $zipCode = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $city = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $country = null;

    public function __toString(): string
    {
        return sprintf(
            '%s, %s %s, %s',
            $this->getStreet(),
            $this->getZipCode(),
            $this->getCity(),
            $this->getCountry()
        );
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getIsPrimary(): ?string
    {
        return $this->isPrimary;
    }

    public function setIsPrimary($isPrimary): static
    {
        if (is_bool($isPrimary)) {
            $this->isPrimary = $isPrimary ? 'Yes' : 'No';
        } elseif (in_array($isPrimary, ['Yes', 'No'], true)) {
            $this->isPrimary = $isPrimary;
        } elseif ($isPrimary === null) {
            $this->isPrimary = 'No';
        } else {
            throw new \InvalidArgumentException('Invalid value for isPrimary. Allowed: Yes, No, boolean, or null.');
        }

        return $this;
    }

    public function getStreet(): ?string
    {
        return $this->street;
    }

    public function setStreet(?string $street): static
    {
        $this->street = $street;

        return $this;
    }

    public function getZipCode(): ?string
    {
        return $this->zipCode;
    }

    public function setZipCode(?string $zipCode): static
    {
        $this->zipCode = $zipCode;

        return $this;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(?string $city): static
    {
        $this->city = $city;

        return $this;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(?string $country): static
    {
        $this->country = $country;

        return $this;
    }
}
