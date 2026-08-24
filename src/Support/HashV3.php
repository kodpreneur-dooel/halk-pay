<?php

namespace Codepreneur\HalkPayGateway\Support;

use Codepreneur\HalkPayGateway\Contracts\HashGenerator;
use InvalidArgumentException;
use Stringable;

class HashV3 implements HashGenerator
{
    /**
     * @param array<string, mixed> $parameters
     */
    public function verify(array $parameters, string $storeKey): bool
    {
        $hashes = [];

        foreach ($parameters as $name => $value) {
            if (strtolower($name) === 'hash') {
                if (!is_scalar($value) && !$value instanceof Stringable && $value !== null) {
                    return false;
                }

                $hashes[] = trim((string)$value);
            }
        }

        if (count($hashes) !== 1 || $hashes[0] === '') {
            return false;
        }

        try {
            $calculatedHash = $this->generate($parameters, $storeKey);
        } catch (InvalidArgumentException) {
            return false;
        }

        return hash_equals($calculatedHash, $hashes[0]);
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function generate(array $parameters, string $storeKey): string
    {
        return base64_encode(hash('sha512', $this->plaintext($parameters, $storeKey), true));
    }

    /**
     * @param array<string, mixed> $parameters
     */
    private function plaintext(array $parameters, string $storeKey): string
    {
        $parameterNames = array_keys($parameters);
        natcasesort($parameterNames);

        $values = [];

        foreach ($parameterNames as $parameterName) {
            if (in_array(strtolower($parameterName), ['encoding', 'hash', 'storekey'], true)) {
                continue;
            }

            $values[] = $this->escape($parameters[$parameterName], $parameterName);
        }

        $values[] = $this->escape($storeKey, 'storeKey');

        return implode('|', $values);
    }

    private function escape(mixed $value, string $parameterName): string
    {
        if (!is_scalar($value) && !$value instanceof Stringable && $value !== null) {
            throw new InvalidArgumentException("HalkPay parameter [{$parameterName}] must be scalar or stringable.");
        }

        return str_replace(['\\', '|'], ['\\\\', '\\|'], (string)$value);
    }
}
