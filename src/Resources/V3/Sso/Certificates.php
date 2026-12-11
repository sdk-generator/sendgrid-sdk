<?php

declare(strict_types=1);

namespace SendGridSDK\Resources\V3\Sso;

final class Certificates extends \SendGridSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/v3/sso/certificates',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Certificates\\PostStatus400ItemResponseArray',
                'schemaNullable' => false,
            ],
            401 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Certificates\\PostStatus401ItemResponseArray',
                'schemaNullable' => false,
            ],
            403 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Certificates\\PostStatus403ItemResponseArray',
                'schemaNullable' => false,
            ],
            429 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Certificates\\PostStatus429ItemResponseArray',
                'schemaNullable' => false,
            ],
            500 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Certificates\\PostStatus500ItemResponseArray',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\SendGridSDK\\DTOs\\Sso\\CertificateBody',
        'requestBody' => [
            'type' => '\\SendGridSDK\\DTOs\\V3\\Sso\\Certificates\\Post',
            'nullable' => false,
            'required' => false,
            'rules' => [],
        ],
    ];

    /**
     * Create an SSO Certificate
     *
     * **This endpoint allows you to create an SSO certificate.**
     */
    public function post(\SendGridSDK\DTOs\V3\Sso\Certificates\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \SendGridSDK\DTOs\Sso\CertificateBody
    {
        /** @var \SendGridSDK\DTOs\Sso\CertificateBody $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body);
        return $result;
    }

    private const array DELETE_BY_CERT_ID = [
        'method' => 'DELETE',
        'path' => '/v3/sso/certificates/{cert_id}',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Certificates\\ByCertId\\DeleteStatus400ItemResponseArray',
                'schemaNullable' => false,
            ],
            401 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Certificates\\ByCertId\\DeleteStatus401ItemResponseArray',
                'schemaNullable' => false,
            ],
            403 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Certificates\\ByCertId\\DeleteStatus403ItemResponseArray',
                'schemaNullable' => false,
            ],
            429 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Certificates\\ByCertId\\DeleteStatus429ItemResponseArray',
                'schemaNullable' => false,
            ],
            500 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Certificates\\ByCertId\\DeleteStatus500ItemResponseArray',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\SendGridSDK\\DTOs\\Sso\\CertificateBody',
    ];

    /**
     * Delete an SSO Certificate
     *
     * **This endpoint allows you to delete an SSO certificate.**
     *
     * You can retrieve a certificate's ID from the response provided by the "Get All SSO Integrations" endpoint.
     */
    public function deleteByCertId(string $cert_id): \SendGridSDK\DTOs\Sso\CertificateBody
    {
        /** @var \SendGridSDK\DTOs\Sso\CertificateBody $result */
        $result = $this->executeInputs(self::operation(self::DELETE_BY_CERT_ID), path: ['cert_id' => $cert_id]);
        return $result;
    }

    private const array GET_BY_CERT_ID = [
        'method' => 'GET',
        'path' => '/v3/sso/certificates/{cert_id}',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Certificates\\ByCertId\\GetStatus400ItemResponseArray',
                'schemaNullable' => false,
            ],
            401 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Certificates\\ByCertId\\GetStatus401ItemResponseArray',
                'schemaNullable' => false,
            ],
            403 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Certificates\\ByCertId\\GetStatus403ItemResponseArray',
                'schemaNullable' => false,
            ],
            429 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Certificates\\ByCertId\\GetStatus429ItemResponseArray',
                'schemaNullable' => false,
            ],
            500 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Certificates\\ByCertId\\GetStatus500ItemResponseArray',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\SendGridSDK\\DTOs\\Sso\\CertificateBody',
    ];

    /**
     * Get an SSO Certificate
     *
     * **This endpoint allows you to retrieve an individual SSO certificate.**
     */
    public function getByCertId(string $cert_id): \SendGridSDK\DTOs\Sso\CertificateBody
    {
        /** @var \SendGridSDK\DTOs\Sso\CertificateBody $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_CERT_ID), path: ['cert_id' => $cert_id]);
        return $result;
    }

    private const array PATCH_BY_CERT_ID = [
        'method' => 'PATCH',
        'path' => '/v3/sso/certificates/{cert_id}',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Certificates\\ByCertId\\PatchStatus400ItemResponseArray',
                'schemaNullable' => false,
            ],
            401 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Certificates\\ByCertId\\PatchStatus401ItemResponseArray',
                'schemaNullable' => false,
            ],
            403 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Certificates\\ByCertId\\PatchStatus403ItemResponseArray',
                'schemaNullable' => false,
            ],
            429 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Certificates\\ByCertId\\PatchStatus429ItemResponseArray',
                'schemaNullable' => false,
            ],
            500 => [
                'type' => '\\SendGridSDK\\Collections\\Responses\\Errors\\V3\\Sso\\Certificates\\ByCertId\\PatchStatus500ItemResponseArray',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\SendGridSDK\\DTOs\\Sso\\CertificateBody',
        'requestBody' => [
            'type' => '\\SendGridSDK\\DTOs\\V3\\Sso\\Certificates\\ByCertId\\Patch',
            'nullable' => false,
            'required' => false,
            'rules' => [],
        ],
    ];

    /**
     * Update SSO Certificate
     *
     * **This endpoint allows you to update an existing certificate by ID.**
     *
     * You can retrieve a certificate's ID from the response provided by the "Get All SSO Integrations" endpoint.
     */
    public function patchByCertId(string $cert_id, \SendGridSDK\DTOs\V3\Sso\Certificates\ByCertId\Patch|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \SendGridSDK\DTOs\Sso\CertificateBody
    {
        /** @var \SendGridSDK\DTOs\Sso\CertificateBody $result */
        $result = $this->executeInputs(self::operation(self::PATCH_BY_CERT_ID), path: ['cert_id' => $cert_id], body: $body);
        return $result;
    }
}
