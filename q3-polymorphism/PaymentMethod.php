<?php
declare(strict_types=1);

/*
 * Name: NUTSUAKOR DESMOND WOEDEM YAO
 * Student ID: 22450298
 * Course: DCIT 201
 * Question: 3 - Polymorphism
 */

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;