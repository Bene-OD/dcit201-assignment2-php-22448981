<?php
declare(strict_types=1);

// Bene Oduro, 22448981, Question 2

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return sprintf('%s (%s) - GHS %.2f', $this->name, $this->sku, $this->price);
    }

    public function applyDiscount(float $percent): void
    {
        $this->price *= (1 - $percent / 100);
    }
}

class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(string $name, float $price, string $sku, string $expiryDate)
    {
        parent::__construct($name, $price, $sku);
        $this->expiryDate = $expiryDate;
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " - Expiry: {$this->expiryDate}";
    }
}

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " - Warranty: {$this->warrantyMonths} months";
    }
}

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGB
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " - Storage: {$this->storageGB} GB";
    }
}

$expiredRice = new FoodItem('Jasmine Rice 5kg', 120.0, 'FD-001', '2025-01-01');
$freshMilk = new FoodItem('Fresh Milk', 25.0, 'FD-002', '2027-12-31');
$laptop = new ElectronicItem('Laptop', 4500.0, 'EL-001', 24);
$phone = new SmartPhone('SmartPhone X', 3000.0, 'EL-002', 12, 256);

echo $expiredRice->getSummary() . "\n";
echo $freshMilk->getSummary() . "\n";
echo $laptop->getSummary() . "\n";
echo $phone->getSummary() . "\n";
echo 'Expired rice (2026-12-28): ' . ($expiredRice->isExpired('2026-12-28') ? 'yes' : 'no') . "\n";
echo 'Fresh milk (2026-12-28): ' . ($freshMilk->isExpired('2026-12-28') ? 'yes' : 'no') . "\n";
$phone->applyDiscount(10);
echo 'Phone after 10% discount: ' . $phone->getSummary() . "\n";
echo 'SmartPhone is Product: ' . ($phone instanceof Product ? 'yes' : 'no') . "\n";
echo 'SmartPhone parent: ' . get_parent_class($phone) . "\n";
