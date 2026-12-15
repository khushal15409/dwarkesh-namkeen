<?php

namespace App\Services\Payments;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;

/** Thin client for the Razorpay REST API plus its signature checks. Amounts are in paise. */
class Razorpay
{
    private const API = 'https://api.razorpay.com/v1';

    /** Both API keys are set in .env. */
    public static function configured(): bool
    {
        return filled(config('services.razorpay.key_id')) && filled(config('services.razorpay.key_secret'));
    }

    public function keyId(): string
    {
        return (string) config('services.razorpay.key_id');
    }

    /**
     * @return array{id: string, amount: int, currency: string}
     *
     * @throws RequestException
     */
    public function createOrder(int $amountPaise, string $receipt, array $notes = []): array
    {
        return $this->http()->post(self::API.'/orders', [
            'amount' => $amountPaise,
            'currency' => 'INR',
            'receipt' => $receipt,
            'notes' => $notes,
        ])->throw()->json();
    }

    /**
     * Full refund of a captured payment.
     *
     * @return array{id: string, status: string}
     *
     * @throws RequestException
     */
    public function refund(string $paymentId, int $amountPaise): array
    {
        return $this->http()->post(self::API.'/payments/'.rawurlencode($paymentId).'/refund', ['amount' => $amountPaise])->throw()->json();
    }

    /** The signature Checkout returns after a successful payment. */
    public function paymentSignatureIsValid(string $orderId, string $paymentId, string $signature): bool
    {
        return $this->matches($orderId.'|'.$paymentId, $signature, (string) config('services.razorpay.key_secret'));
    }

    /** The X-Razorpay-Signature header of a webhook, checked against the raw body. */
    public function webhookSignatureIsValid(string $body, string $signature): bool
    {
        return $this->matches($body, $signature, (string) config('services.razorpay.webhook_secret'));
    }

    private function matches(string $payload, string $signature, string $secret): bool
    {
        return $secret !== '' && $signature !== '' && hash_equals(hash_hmac('sha256', $payload, $secret), $signature);
    }

    private function http(): PendingRequest
    {
        return Http::withBasicAuth($this->keyId(), (string) config('services.razorpay.key_secret'))
            ->acceptJson()
            ->timeout(15)
            ->retry(2, 300, fn ($e) => $e instanceof ConnectionException, throw: false); // network errors only
    }
}
