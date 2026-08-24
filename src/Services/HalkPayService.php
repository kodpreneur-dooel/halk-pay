<?php

namespace Codepreneur\HalkPayGateway\Services;

use Codepreneur\HalkPayGateway\Contracts\HashGenerator;
use Codepreneur\HalkPayGateway\Support\HashV3;
use Illuminate\Support\Str;
use RuntimeException;

class HalkPayService
{
    private readonly HashGenerator $hashGenerator;

    public function __construct(HashGenerator $hashGenerator = new HashV3)
    {
        $this->hashGenerator = $hashGenerator;
    }

    /**
     * @param array<string, string|int|float|null> $overrides
     * @return array<string, string|int|float|null>
     */
    public function buildPayload(array $overrides = []): array
    {
        $storeKey = (string)config('halkpay.store_key');

        if ($storeKey === '') {
            throw new RuntimeException('HalkPay store key is not configured.');
        }

        $defaults = [
            'amount' => '0.00',
            'BillToName' => '',
            'callbackUrl' => '',
            'clientId' => config('halkpay.client_id'),
            'currency' => config('halkpay.currency'),
            'failUrl' => config('halkpay.fail_url'),
            'hashAlgorithm' => 'ver3',
            'Instalment' => '',
            'lang' => config('halkpay.lang'),
            'oid' => Str::upper(Str::random(12)),
            'okUrl' => config('halkpay.success_url'),
            'refreshtime' => '5',
            'rnd' => Str::random(24),
            'storetype' => config('halkpay.store_type'),
            'TranType' => config('halkpay.transaction_type'),
        ];

        $params = array_merge($defaults, $overrides);

        foreach (array_keys($params) as $parameterName) {
            if (in_array(strtolower($parameterName), ['hash', 'storekey'], true)) {
                unset($params[$parameterName]);
            }
        }

        $params['hash'] = $this->hashGenerator->generate($params, $storeKey);

        return $params;
    }

    public function getGatewayUrl(): string
    {
        return (string)config('halkpay.gateway_url');
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function verifyCallbackHash(array $payload): bool
    {
        $storeKey = (string)config('halkpay.store_key');

        if ($storeKey === '') {
            return false;
        }

        return $this->hashGenerator->verify($payload, $storeKey);
    }
}
