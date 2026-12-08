<?php

declare(strict_types=1);

namespace SendGridSDK\Resources\V3;

final class Senders extends \SendGridSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v3/senders',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'responseType' => '\\SendGridSDK\\Responses\\V3\\Senders\\Get',
    ];

    /**
     * Get all Sender Identities
     *
     * **This endpoint allows you to retrieve a list of all sender identities that have been created for your account.**
     */
    public function get(?\SendGridSDK\Headers\V3\Senders\Get $headers = null): \SendGridSDK\Responses\V3\Senders\Get
    {
        /** @var \SendGridSDK\Responses\V3\Senders\Get $result */
        $result = $this->executeInputs(self::operation(self::GET), headers: $headers);
        return $result;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/v3/senders',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'success' => [
            201,
        ],
        'errors' => [
            400 => '\\SendGridSDK\\Responses\\Errors\\Status400Variant8Response',
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\SendGridSDK\\Responses\\Errors\\Status400Variant8Response',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\SendGridSDK\\DTOs\\Sender\\Id',
        'requestBody' => [
            'type' => '\\SendGridSDK\\DTOs\\V3\\Senders\\Post',
            'nullable' => false,
            'required' => false,
            'rules' => [],
        ],
    ];

    /**
     * Create a Sender Identity
     *
     * **This endpoint allows you to create a new sender identity.**
     *
     * You may create up to 100 unique sender identities.
     */
    public function post(\SendGridSDK\DTOs\V3\Senders\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\SendGridSDK\Headers\V3\Senders\Post $headers = null): \SendGridSDK\DTOs\Sender\Id
    {
        /** @var \SendGridSDK\DTOs\Sender\Id $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body, headers: $headers);
        return $result;
    }

    private const array DELETE_BY_SENDER_ID = [
        'method' => 'DELETE',
        'path' => '/v3/senders/{sender_id}',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'success' => [
            204,
        ],
        'errors' => [
            403 => '\\SendGridSDK\\Responses\\Errors\\Status403Variant5Response',
            404 => '\\SendGridSDK\\Responses\\Errors\\Status404Variant7Response',
        ],
        'errorResponses' => [
            403 => [
                'type' => '\\SendGridSDK\\Responses\\Errors\\Status403Variant5Response',
                'schemaNullable' => false,
            ],
            404 => [
                'type' => '\\SendGridSDK\\Responses\\Errors\\Status404Variant7Response',
                'schemaNullable' => false,
            ],
        ],
    ];

    /**
     * Delete a Sender Identity
     *
     * **This endpoint allows you to delete one of your sender identities.**
     */
    public function deleteBySenderId(int $sender_id, ?\SendGridSDK\Headers\V3\Senders\BySenderId\Delete $headers = null): void
    {
        $this->executeInputs(self::operation(self::DELETE_BY_SENDER_ID), path: ['sender_id' => $sender_id], headers: $headers);
        return;
    }

    private const array GET_BY_SENDER_ID = [
        'method' => 'GET',
        'path' => '/v3/senders/{sender_id}',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'errors' => [
            404 => '\\SendGridSDK\\Responses\\Errors\\Status404Variant7Response',
        ],
        'errorResponses' => [
            404 => [
                'type' => '\\SendGridSDK\\Responses\\Errors\\Status404Variant7Response',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\SendGridSDK\\DTOs\\Sender\\Id',
    ];

    /**
     * View a Sender Identity
     *
     * **This endpoint allows you to retrieve a specific sender identity.**
     */
    public function getBySenderId(int $sender_id, ?\SendGridSDK\Headers\V3\Senders\BySenderId\Get $headers = null): \SendGridSDK\DTOs\Sender\Id
    {
        /** @var \SendGridSDK\DTOs\Sender\Id $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_SENDER_ID), path: ['sender_id' => $sender_id], headers: $headers);
        return $result;
    }

    private const array PATCH_BY_SENDER_ID = [
        'method' => 'PATCH',
        'path' => '/v3/senders/{sender_id}',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'errors' => [
            400 => '\\SendGridSDK\\Responses\\Errors\\Status400Variant8Response',
            403 => '\\SendGridSDK\\Responses\\Errors\\Status403Variant5Response',
            404 => '\\SendGridSDK\\Responses\\Errors\\Status404Variant7Response',
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\SendGridSDK\\Responses\\Errors\\Status400Variant8Response',
                'schemaNullable' => false,
            ],
            403 => [
                'type' => '\\SendGridSDK\\Responses\\Errors\\Status403Variant5Response',
                'schemaNullable' => false,
            ],
            404 => [
                'type' => '\\SendGridSDK\\Responses\\Errors\\Status404Variant7Response',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\SendGridSDK\\DTOs\\Sender\\Id',
        'requestBody' => [
            'type' => '\\SendGridSDK\\DTOs\\Sender\\Id\\Request',
            'nullable' => false,
            'required' => false,
            'rules' => [],
        ],
    ];

    /**
     * Update a Sender Identity
     *
     * **This endpoint allows you to update a sender identity.**
     *
     * Updates to `from.email` require re-verification.
     *
     * Partial updates are allowed, but fields that are marked as "required" in the POST (create) endpoint must not be nil if that field is included in the PATCH request.
     */
    public function patchBySenderId(int $sender_id, \SendGridSDK\DTOs\Sender\Id\Request|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\SendGridSDK\Headers\V3\Senders\BySenderId\Patch $headers = null): \SendGridSDK\DTOs\Sender\Id
    {
        /** @var \SendGridSDK\DTOs\Sender\Id $result */
        $result = $this->executeInputs(self::operation(self::PATCH_BY_SENDER_ID), path: ['sender_id' => $sender_id], body: $body, headers: $headers);
        return $result;
    }
}
