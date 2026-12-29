<?php
declare(strict_types=1);

// Name: Abraham Ashitei | Student ID: 22476866 | Question 2
class InvalidSkuOverrideExample extends Product
{
    public function getSku(): string
    {
        return 'CHANGED';
    }
}
