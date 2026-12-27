<?php

namespace App\Services;

class PaymentSimulator implements PaymentProvider
{
    public function enabled(): bool
    {
        return in_array(ENVIRONMENT, ['development', 'testing'], true) && strlen(config('Tiketin')->simulatorSecret) >= 32;
    }

    public function reference(): string
    {
        return 'SIM-' . strtoupper(bin2hex(random_bytes(16)));
    }

    public function verifies(string $body, string $signature): bool
    {
        return $this->enabled() && hash_equals($this->sign($body), $signature);
    }

    public function callback(array $payment, string $status): array
    {
        $body = json_encode([
            'event_id' => hash('sha256', $payment['payment_reference'] . ':' . $status),
            'reference' => $payment['payment_reference'], 'amount' => (string) $payment['amount'],
            'currency' => 'IDR', 'status' => $status,
        ], JSON_THROW_ON_ERROR);
        return [$body, $this->sign($body)];
    }

    private function sign(string $body): string
    {
        return hash_hmac('sha256', $body, config('Tiketin')->simulatorSecret);
    }
}
