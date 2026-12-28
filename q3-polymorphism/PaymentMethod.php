<?php
declare(strict_types=1);

// Name: Theophilus Yalley
// Student ID: 22451820
// Question: 3

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}