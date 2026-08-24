<?php

namespace Codepreneur\HalkPayGateway\Contracts;

interface HashGenerator
{
    /**
     * @param array<string, mixed> $parameters
     */
    public function generate(array $parameters, string $storeKey): string;

    /**
     * @param array<string, mixed> $parameters
     */
    public function verify(array $parameters, string $storeKey): bool;
}
