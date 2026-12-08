<?php

declare(strict_types=1);

namespace SendGridSDK\Resources\V3\User;

final class Email extends \SendGridSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v3/user/email',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'responseType' => '\\SendGridSDK\\Responses\\V3\\User\\Email\\Get',
    ];

    /**
     * Retrieve your account email address
     *
     * **This endpoint allows you to retrieve the email address currently on file for your account.**
     */
    public function get(?\SendGridSDK\Headers\V3\User\Email\Get $headers = null): \SendGridSDK\Responses\V3\User\Email\Get
    {
        /** @var \SendGridSDK\Responses\V3\User\Email\Get $result */
        $result = $this->executeInputs(self::operation(self::GET), headers: $headers);
        return $result;
    }

    private const array PUT = [
        'method' => 'PUT',
        'path' => '/v3/user/email',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'responseType' => '\\SendGridSDK\\Responses\\V3\\User\\Email\\Put',
        'requestBody' => [
            'type' => '\\SendGridSDK\\DTOs\\V3\\User\\Email\\Put',
            'nullable' => false,
            'required' => false,
            'rules' => [],
        ],
    ];

    /**
     * Update your account email address
     *
     * **This endpoint allows you to update the email address currently on file for your account.**
     */
    public function put(\SendGridSDK\DTOs\V3\User\Email\Put|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\SendGridSDK\Headers\V3\User\Email\Put $headers = null): \SendGridSDK\Responses\V3\User\Email\Put
    {
        /** @var \SendGridSDK\Responses\V3\User\Email\Put $result */
        $result = $this->executeInputs(self::operation(self::PUT), body: $body, headers: $headers);
        return $result;
    }
}
