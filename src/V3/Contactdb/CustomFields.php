<?php

declare(strict_types=1);

namespace SendGridSDK\V3\Contactdb;

final class CustomFields extends \SendGridSDK\TwilioSendGridV3APISDK
{
    /** GET /v3/contactdb/custom_fields [operationId: ListCustomField] */
    /**
     * Retrieve all custom fields
     *
     * **This endpoint allows you to retrieve all custom fields.**
     */
    public static function get(?\SendGridSDK\Headers\V3\Contactdb\CustomFields\Get $headers = null): \SendGridSDK\Responses\V3\Contactdb\CustomFields\Get
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Contactdb\CustomFields::class)->get($headers);
    }

    /** POST /v3/contactdb/custom_fields [operationId: CreateCustomField] */
    /**
     * Create a Custom Field
     *
     * **This endpoint allows you to create a custom field.**
     *
     * **You can create up to 120 custom fields.**
     */
    public static function post(\SendGridSDK\DTOs\V3\Contactdb\CustomFields\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\SendGridSDK\Headers\V3\Contactdb\CustomFields\Post $headers = null): \SendGridSDK\DTOs\Contactdb\CustomFieldId2Xx
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Contactdb\CustomFields::class)->post($body, $headers);
    }

    /** DELETE /v3/contactdb/custom_fields/{custom_field_id} [operationId: DeleteCustomField] */
    /**
     * Delete a Custom Field
     *
     * **This endpoint allows you to delete a custom field by ID.**
     */
    public static function deleteByCustomFieldId(int $custom_field_id, ?\SendGridSDK\Headers\V3\Contactdb\CustomFields\ByCustomFieldId\Delete $headers = null): \SendGridSDK\DTOs\LmcContactdb\Error\Response
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Contactdb\CustomFields::class)->deleteByCustomFieldId($custom_field_id, $headers);
    }

    /** GET /v3/contactdb/custom_fields/{custom_field_id} [operationId: GetCustomField] */
    /**
     * Retrieve a Custom Field
     *
     * **This endpoint allows you to retrieve a custom field by ID.**
     */
    public static function getByCustomFieldId(int $custom_field_id, ?\SendGridSDK\Headers\V3\Contactdb\CustomFields\ByCustomFieldId\Get $headers = null): \SendGridSDK\DTOs\Contactdb\CustomFieldId2Xx
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Contactdb\CustomFields::class)->getByCustomFieldId($custom_field_id, $headers);
    }
}
