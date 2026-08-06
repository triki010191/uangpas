<?php

namespace App\Services\Banking;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class BankBjbClient
{
    public function virtualAccountInquiry(string $virtualAccountNumber): array
    {
        return $this->request()
            ->get('/virtual-accounts/' . urlencode($virtualAccountNumber))
            ->throw()
            ->json();
    }

    public function transactionStatus(string $referenceNumber): array
    {
        return $this->request()
            ->get('/transactions/' . urlencode($referenceNumber))
            ->throw()
            ->json();
    }

    private function request(): PendingRequest
    {
        if (!config('bankbjb.enabled')) {
            throw new RuntimeException('Integrasi bank bjb belum diaktifkan.');
        }

        if (!config('bankbjb.base_url') || !config('bankbjb.client_id') || !config('bankbjb.client_secret')) {
            throw new RuntimeException('Konfigurasi API bank bjb belum lengkap.');
        }

        return Http::baseUrl(config('bankbjb.base_url'))
            ->timeout((int) config('bankbjb.timeout', 10))
            ->acceptJson()
            ->withHeaders([
                'X-Client-Id' => config('bankbjb.client_id'),
                'X-Signature' => $this->signature(),
            ]);
    }

    private function signature(): string
    {
        // Sesuaikan format signature dengan dokumentasi resmi API bank bjb.
        return hash_hmac('sha256', now()->timestamp, config('bankbjb.client_secret'));
    }
}
