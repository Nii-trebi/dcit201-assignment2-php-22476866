<?php
declare(strict_types=1);

// Name: Abraham Ashitei | Student ID: 22476866 | Question 3
interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}
