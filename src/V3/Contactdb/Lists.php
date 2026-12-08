<?php

declare(strict_types=1);

namespace SendGridSDK\V3\Contactdb;

final class Lists extends \SendGridSDK\TwilioSendGridV3APISDK
{
    /** DELETE /v3/contactdb/lists [operationId: DeleteContactDbLists] */
    /**
     * Delete Multiple lists
     *
     * **This endpoint allows you to delete multiple recipient lists.**
     */
    public static function delete(\SendGridSDK\Collections\IntegerCollection|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\SendGridSDK\Headers\V3\Contactdb\Lists\Delete $headers = null): void
    {
        self::client()->resource(\SendGridSDK\Resources\V3\Contactdb\Lists::class)->delete($body, $headers);
    }

    /** GET /v3/contactdb/lists [operationId: ListContactDbList] */
    /**
     * Retrieve all lists
     *
     * **This endpoint allows you to retrieve all of your recipient lists. If you don't have any lists, an empty array will be returned.**
     */
    public static function get(?\SendGridSDK\Headers\V3\Contactdb\Lists\Get $headers = null): \SendGridSDK\Responses\V3\Contactdb\Lists\Get
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Contactdb\Lists::class)->get($headers);
    }

    /** POST /v3/contactdb/lists [operationId: CreateContactDbList] */
    /**
     * Create a List
     *
     * **This endpoint allows you to create a list for your recipients.**
     */
    public static function post(\SendGridSDK\DTOs\V3\Contactdb\Lists\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\SendGridSDK\Headers\V3\Contactdb\Lists\Post $headers = null): \SendGridSDK\DTOs\Contactdb\List2Xx
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Contactdb\Lists::class)->post($body, $headers);
    }

    /** DELETE /v3/contactdb/lists/{list_id} [operationId: DeleteContactDbList] */
    /**
     * Delete a List
     *
     * **This endpoint allows you to delete a specific recipient list with the given ID.**
     */
    public static function deleteByListId(int $list_id, ?\SendGridSDK\Params\Query\V3\Contactdb\Lists\ByListId\Delete $query = null, ?\SendGridSDK\Headers\V3\Contactdb\Lists\ByListId\Delete $headers = null): mixed
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Contactdb\Lists::class)->deleteByListId($list_id, $query, $headers);
    }

    /** GET /v3/contactdb/lists/{list_id} [operationId: GetContactDbList] */
    /**
     * Retrieve a single list
     *
     * **This endpoint allows you to retrieve a single recipient list.**
     */
    public static function getByListId(int $list_id, ?\SendGridSDK\Headers\V3\Contactdb\Lists\ByListId\Get $headers = null): \SendGridSDK\DTOs\Contactdb\List2Xx
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Contactdb\Lists::class)->getByListId($list_id, $headers);
    }

    /** PATCH /v3/contactdb/lists/{list_id} [operationId: UpdateContactDbList] */
    /**
     * Update a List
     *
     * **This endpoint allows you to update the name of one of your recipient lists.**
     */
    public static function patchByListId(int $list_id, \SendGridSDK\DTOs\V3\Contactdb\Lists\ByListId\Patch|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\SendGridSDK\Headers\V3\Contactdb\Lists\ByListId\Patch $headers = null): \SendGridSDK\Responses\V3\Contactdb\Lists\ByListId\Patch
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Contactdb\Lists::class)->patchByListId($list_id, $body, $headers);
    }
}
