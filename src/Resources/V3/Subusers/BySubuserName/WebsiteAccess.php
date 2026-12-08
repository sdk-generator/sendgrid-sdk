<?php

declare(strict_types=1);

namespace SendGridSDK\Resources\V3\Subusers\BySubuserName;

final class WebsiteAccess extends \SendGridSDK\Client
{
    private const array PATCH = [
        'method' => 'PATCH',
        'path' => '/v3/subusers/{subuser_name}/website_access',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'success' => [
            204,
        ],
        'requestBody' => [
            'type' => '\\SendGridSDK\\DTOs\\V3\\Subusers\\BySubuserName\\WebsiteAccess\\Patch',
            'nullable' => false,
            'required' => false,
            'rules' => [],
        ],
    ];

    /**
     * Enable/Disable website access for a Subuser
     *
     * Enable/Disable website access for a Subuser, while still preserving email send functionality.
     */
    public function patch(string $subuser_name, \SendGridSDK\DTOs\V3\Subusers\BySubuserName\WebsiteAccess\Patch|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): void
    {
        $this->executeInputs(self::operation(self::PATCH), path: ['subuser_name' => $subuser_name], body: $body);
        return;
    }
}
