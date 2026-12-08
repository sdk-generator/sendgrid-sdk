<?php

declare(strict_types=1);

namespace SendGridSDK\Resources\V3\Subusers\BySubuserName\Credits;

final class Remaining extends \SendGridSDK\Client
{
    private const array PATCH = [
        'method' => 'PATCH',
        'path' => '/v3/subusers/{subuser_name}/credits/remaining',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'errors' => [
            400 => '\\SendGridSDK\\DTOs\\Subusers\\Error\\Response',
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\SendGridSDK\\DTOs\\Subusers\\Error\\Response',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\SendGridSDK\\DTOs\\Subuser\\Credits',
        'requestBody' => [
            'type' => '\\SendGridSDK\\DTOs\\V3\\Subusers\\BySubuserName\\Credits\\Remaining\\Patch',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update the remaining credits for a Subuser
     *
     * **This endpoint allows you to update the remaining credits for a Subuser.**
     */
    public function patch(string $subuser_name, \SendGridSDK\DTOs\V3\Subusers\BySubuserName\Credits\Remaining\Patch $body): \SendGridSDK\DTOs\Subuser\Credits
    {
        /** @var \SendGridSDK\DTOs\Subuser\Credits $result */
        $result = $this->executeInputs(self::operation(self::PATCH), path: ['subuser_name' => $subuser_name], body: $body);
        return $result;
    }
}
