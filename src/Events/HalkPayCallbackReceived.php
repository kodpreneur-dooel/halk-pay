<?php

namespace Codepreneur\HalkPayGateway\Events;

use Codepreneur\HalkPayGateway\Data\CallbackResult;

readonly class HalkPayCallbackReceived
{
    public function __construct(public CallbackResult $result)
    {
    }
}
