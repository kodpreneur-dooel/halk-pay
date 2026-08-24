<?php

namespace Codepreneur\HalkPayGateway\Tests;

use Codepreneur\HalkPayGateway\Services\HalkPayService;
use Codepreneur\HalkPayGateway\Support\HashV3;

class HalkPayServiceTest extends TestCase
{
    public function test_it_generates_hash_v3_using_every_posted_parameter_in_natural_case_insensitive_order(): void
    {
        $parameters = [
            'TranType' => 'Auth',
            'amount' => '91.96',
            'BillToCompany' => 'value\\with|pipe',
            'encoding' => 'UTF-8',
            'Instalment' => '',
            'clientid' => '100200127',
            'hashAlgorithm' => 'ver3',
            'hash' => 'ignored',
        ];

        $plaintext = '91.96|value\\\\with\\|pipe|100200127|ver3||Auth|TEST1234';
        $expectedHash = base64_encode(hash('sha512', $plaintext, true));

        $this->assertSame($expectedHash, (new HashV3)->generate($parameters, 'TEST1234'));
    }

    public function test_it_verifies_hash_v3_response_without_legacy_hashparams_fields(): void
    {
        config()->set('halkpay.store_key', 'secret-key');

        $payload = [
            'TranType' => 'Auth',
            'Response' => 'Approved',
            'ProcReturnCode' => '00',
            'oid' => 'ORDER-1',
            'clientid' => '123456',
            'AuthCode' => 'AUTH123',
            'encoding' => 'UTF-8',
        ];

        $plaintext = 'AUTH123|123456|ORDER-1|00|Approved|Auth|secret-key';
        $payload['HASH'] = base64_encode(hash('sha512', $plaintext, true));

        $this->assertTrue((new HalkPayService)->verifyCallbackHash($payload));
    }

    public function test_it_rejects_callback_hash_when_any_hashed_value_changes(): void
    {
        config()->set('halkpay.store_key', 'secret-key');

        $payload = [
            'clientid' => '123456',
            'oid' => 'ORDER-1',
            'Response' => 'Approved',
            'ProcReturnCode' => '00',
        ];

        $payload['HASH'] = (new HashV3)->generate($payload, 'secret-key');
        $payload['ProcReturnCode'] = '05';

        $this->assertFalse((new HalkPayService)->verifyCallbackHash($payload));
    }

    public function test_build_payload_hashes_custom_hosted_payment_fields(): void
    {
        config()->set('halkpay.store_key', 'secret-key');

        $payload = (new HalkPayService)->buildPayload([
            'amount' => '91.96',
            'BillToCompany' => 'Example Company',
            'ExtraField' => 'custom-value',
            'Instalment' => '',
        ]);

        $this->assertArrayNotHasKey('storeKey', $payload);
        $this->assertTrue((new HalkPayService)->verifyCallbackHash($payload));

        $payload['ExtraField'] = 'changed';

        $this->assertFalse((new HalkPayService)->verifyCallbackHash($payload));
    }
}
