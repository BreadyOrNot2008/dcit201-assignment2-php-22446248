<?php
declare(strict_types=1);

// Name: Brendan Agyeman Dapaah | Student ID: 22446248 | Question 3

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}