<?php

namespace App\Entity;

use App\Repository\StatisticRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: StatisticRepository::class)]
class Statistic
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // Totales globales
    #[ORM\Column(type: 'integer')]
    private ?int $totalUsers = null;

    #[ORM\Column(type: 'integer')]
    private ?int $totalOrders = null;

    #[ORM\Column(type: 'integer')]
    private ?int $totalProducts = null;

    #[ORM\Column(type: 'integer')]
    private ?int $totalStock = null;

    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $ordersPerMonth = null;

    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $salesPerMonth = null;

    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $topProducts = null;

    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $usersPerMonth = null;

    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $updatedAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTotalUsers(): ?int
    {
        return $this->totalUsers;
    }

    public function setTotalUsers(int $totalUsers): static
    {
        $this->totalUsers = $totalUsers;

        return $this;
    }

    public function getTotalOrders(): ?int
    {
        return $this->totalOrders;
    }

    public function setTotalOrders(int $totalOrders): static
    {
        $this->totalOrders = $totalOrders;

        return $this;
    }

    public function getTotalProducts(): ?int
    {
        return $this->totalProducts;
    }

    public function setTotalProducts(int $totalProducts): static
    {
        $this->totalProducts = $totalProducts;

        return $this;
    }

    public function getTotalStock(): ?int
    {
        return $this->totalStock;
    }

    public function setTotalStock(int $totalStock): static
    {
        $this->totalStock = $totalStock;

        return $this;
    }

    public function getOrdersPerMonth(): ?array
    {
        return $this->ordersPerMonth;
    }

    public function setOrdersPerMonth(?array $ordersPerMonth): static
    {
        $this->ordersPerMonth = $ordersPerMonth;

        return $this;
    }

    public function getSalesPerMonth(): ?array
    {
        return $this->salesPerMonth;
    }

    public function setSalesPerMonth(?array $salesPerMonth): static
    {
        $this->salesPerMonth = $salesPerMonth;

        return $this;
    }

    public function getTopProducts(): ?array
    {
        return $this->topProducts;
    }

    public function setTopProducts(?array $topProducts): static
    {
        $this->topProducts = $topProducts;

        return $this;
    }

    public function getUsersPerMonth(): ?array
    {
        return $this->usersPerMonth;
    }

    public function setUsersPerMonth(?array $usersPerMonth): static
    {
        $this->usersPerMonth = $usersPerMonth;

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
