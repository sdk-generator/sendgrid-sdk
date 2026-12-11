<?php

declare(strict_types=1);

namespace SendGridSDK\Resources\V3\User;

final class Password extends \SendGridSDK\Client
{
    private const array PUT = [
        'method' => 'PUT',
        'path' => '/v3/user/password',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'responseType' => '\\stdClass',
        'requestBody' => [
            'type' => '\\SendGridSDK\\DTOs\\V3\\User\\Password\\Put',
            'nullable' => false,
            'required' => false,
            'rules' => [],
        ],
    ];

    /**
     * Update your password
     *
     * **This endpoint allows you to update your password.**
     */
    public function put(\SendGridSDK\DTOs\V3\User\Password\Put|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\SendGridSDK\Headers\V3\User\Password\Put $headers = null): \stdClass
    {
        /** @var \stdClass $result */
        $result = $this->executeInputs(self::operation(self::PUT), body: $body, headers: $headers);
        return $result;
    }
}
