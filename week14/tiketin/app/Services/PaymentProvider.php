<?php

namespace App\Services;

interface PaymentProvider
{
    public function enabled(): bool;

    public function reference(): string;

    public function verifies(string $body, string $signature): bool;
}
