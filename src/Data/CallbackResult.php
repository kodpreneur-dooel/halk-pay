<?php

namespace Codepreneur\HalkPayGateway\Data;

readonly class CallbackResult
{
    /**
     * @param array<string, mixed> $payload
     */
    public function __construct(
        public string $oid,
        public bool   $successful,
        public string $status,
        public mixed  $reference,
        public array  $payload,
    )
    {
    }
}
