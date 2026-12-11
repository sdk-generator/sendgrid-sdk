<?php

declare(strict_types=1);

namespace SendGridSDK\Resources\V3\Sso\Integrations\ByIntegrationId;

final class Certificates extends \SendGridSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v3/sso/integrations/{integration_id}/certificates',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Integrations\\ByIntegrationId\\Certificates\\GetStatus400ItemResponseArray',
                'schemaNullable' => false,
            ],
            401 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Integrations\\ByIntegrationId\\Certificates\\GetStatus401ItemResponseArray',
                'schemaNullable' => false,
            ],
            403 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Integrations\\ByIntegrationId\\Certificates\\GetStatus403ItemResponseArray',
                'schemaNullable' => false,
            ],
            429 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Integrations\\ByIntegrationId\\Certificates\\GetStatus429ItemResponseArray',
                'schemaNullable' => false,
            ],
            500 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Integrations\\ByIntegrationId\\Certificates\\GetStatus500ItemResponseArray',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\SendGridSDK\\Collections\\Sso\\CertificateBodyArray',
    ];

    /**
     * Get All SSO Certificates by Integration
     *
     * **This endpoint allows you to retrieve all your IdP configurations by configuration ID.**
     *
     * The `integration_id` expected by this endpoint is the `id` returned in the response by the "Get All SSO Integrations" endpoint.
     */
    public function get(string $integration_id): \SendGridSDK\Collections\Sso\CertificateBodyArray
    {
        /** @var \SendGridSDK\Collections\Sso\CertificateBodyArray $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['integration_id' => $integration_id]);
        return $result;
    }
}
