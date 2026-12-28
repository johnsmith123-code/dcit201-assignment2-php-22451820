<?php
declare(strict_types=1);

// Name: Theophilus Yalley
// Student ID: 22451820
// Question: 3

require_once "PaymentMethod.php";

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}