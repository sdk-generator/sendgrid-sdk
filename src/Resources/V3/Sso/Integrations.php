<?php

declare(strict_types=1);

namespace SendGridSDK\Resources\V3\Sso;

final class Integrations extends \SendGridSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v3/sso/integrations',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Integrations\\GetStatus400ItemResponseArray',
                'schemaNullable' => false,
            ],
            401 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Integrations\\GetStatus401ItemResponseArray',
                'schemaNullable' => false,
            ],
            403 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Integrations\\GetStatus403ItemResponseArray',
                'schemaNullable' => false,
            ],
            429 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Integrations\\GetStatus429ItemResponseArray',
                'schemaNullable' => false,
            ],
            500 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Integrations\\GetStatus500ItemResponseArray',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\SendGridSDK\\Collections\\Sso\\IntegrationArray',
    ];

    /**
     * Get All SSO Integrations
     *
     * **This endpoint allows you to retrieve all SSO integrations tied to your Twilio SendGrid account.**
     *
     * The IDs returned by this endpoint can be used by the APIs additional endpoints to modify your SSO integrations.
     */
    public function get(?\SendGridSDK\Params\Query\V3\Sso\Integrations\Get $query = null): \SendGridSDK\Collections\Sso\IntegrationArray
    {
        /** @var \SendGridSDK\Collections\Sso\IntegrationArray $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/v3/sso/integrations',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Integrations\\PostStatus400ItemResponseArray',
                'schemaNullable' => false,
            ],
            401 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Integrations\\PostStatus401ItemResponseArray',
                'schemaNullable' => false,
            ],
            403 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Integrations\\PostStatus403ItemResponseArray',
                'schemaNullable' => false,
            ],
            429 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Integrations\\PostStatus429ItemResponseArray',
                'schemaNullable' => false,
            ],
            500 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Integrations\\PostStatus500ItemResponseArray',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\SendGridSDK\\DTOs\\Sso\\Integration',
        'requestBody' => [
            'type' => '\\SendGridSDK\\DTOs\\Post\\PatchIntegration\\Request',
            'nullable' => false,
            'required' => false,
            'rules' => [],
        ],
    ];

    /**
     * Create an SSO Integration
     *
     * **This endpoint allows you to create an SSO integration.**
     */
    public function post(\SendGridSDK\DTOs\Post\PatchIntegration\Request|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \SendGridSDK\DTOs\Sso\Integration
    {
        /** @var \SendGridSDK\DTOs\Sso\Integration $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body);
        return $result;
    }

    private const array DELETE_BY_ID = [
        'method' => 'DELETE',
        'path' => '/v3/sso/integrations/{id}',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'success' => [
            204,
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Integrations\\ById\\DeleteStatus400ItemResponseArray',
                'schemaNullable' => false,
            ],
            401 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Integrations\\ById\\DeleteStatus401ItemResponseArray',
                'schemaNullable' => false,
            ],
            403 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Integrations\\ById\\DeleteStatus403ItemResponseArray',
                'schemaNullable' => false,
            ],
            429 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Integrations\\ById\\DeleteStatus429ItemResponseArray',
                'schemaNullable' => false,
            ],
            500 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Integrations\\ById\\DeleteStatus500ItemResponseArray',
                'schemaNullable' => false,
            ],
        ],
    ];

    /**
     * Delete an SSO Integration
     *
     * **This endpoint allows you to delete an IdP configuration by ID.**
     *
     * You can retrieve the IDs for your configurations from the response provided by the "Get All SSO Integrations" endpoint.
     */
    public function deleteById(string $id): void
    {
        $this->executeInputs(self::operation(self::DELETE_BY_ID), path: ['id' => $id]);
        return;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/v3/sso/integrations/{id}',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Integrations\\ById\\GetStatus400ItemResponseArray',
                'schemaNullable' => false,
            ],
            401 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Integrations\\ById\\GetStatus401ItemResponseArray',
                'schemaNullable' => false,
            ],
            403 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Integrations\\ById\\GetStatus403ItemResponseArray',
                'schemaNullable' => false,
            ],
            429 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Integrations\\ById\\GetStatus429ItemResponseArray',
                'schemaNullable' => false,
            ],
            500 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Integrations\\ById\\GetStatus500ItemResponseArray',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\SendGridSDK\\DTOs\\Sso\\Integration',
    ];

    /**
     * Get an SSO Integration
     *
     * **This endpoint allows you to retrieve an SSO integration by ID.**
     *
     * You can retrieve the IDs for your configurations from the response provided by the "Get All SSO Integrations" endpoint.
     */
    public function getById(string $id, ?\SendGridSDK\Params\Query\V3\Sso\Integrations\ById\Get $query = null): \SendGridSDK\DTOs\Sso\Integration
    {
        /** @var \SendGridSDK\DTOs\Sso\Integration $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_ID), path: ['id' => $id], query: $query);
        return $result;
    }

    private const array PATCH_BY_ID = [
        'method' => 'PATCH',
        'path' => '/v3/sso/integrations/{id}',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Integrations\\ById\\PatchStatus400ItemResponseArray',
                'schemaNullable' => false,
            ],
            401 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Integrations\\ById\\PatchStatus401ItemResponseArray',
                'schemaNullable' => false,
            ],
            403 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Integrations\\ById\\PatchStatus403ItemResponseArray',
                'schemaNullable' => false,
            ],
            429 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Integrations\\ById\\PatchStatus429ItemResponseArray',
                'schemaNullable' => false,
            ],
            500 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Integrations\\ById\\PatchStatus500ItemResponseArray',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\SendGridSDK\\DTOs\\Sso\\Integration',
        'requestBody' => [
            'type' => '\\SendGridSDK\\DTOs\\Post\\PatchIntegration\\Request',
            'nullable' => false,
            'required' => false,
            'rules' => [],
        ],
    ];

    /**
     * Update an SSO Integration
     *
     * **This endpoint allows you to modify an exisiting SSO integration.**
     *
     * You can retrieve the IDs for your configurations from the response provided by the "Get All SSO Integrations" endpoint.
     */
    public function patchById(string $id, \SendGridSDK\DTOs\Post\PatchIntegration\Request|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\SendGridSDK\Params\Query\V3\Sso\Integrations\ById\Patch $query = null): \SendGridSDK\DTOs\Sso\Integration
    {
        /** @var \SendGridSDK\DTOs\Sso\Integration $result */
        $result = $this->executeInputs(self::operation(self::PATCH_BY_ID), path: ['id' => $id], body: $body, query: $query);
        return $result;
    }
}
