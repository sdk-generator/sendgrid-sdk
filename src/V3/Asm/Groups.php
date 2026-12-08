<?php

declare(strict_types=1);

namespace SendGridSDK\V3\Asm;

final class Groups extends \SendGridSDK\TwilioSendGridV3APISDK
{
    /** GET /v3/asm/groups [operationId: ListAsmGroup] */
    /**
     * Retrieve all suppression groups associated with the user.
     *
     * **This endpoint allows you to retrieve a list of all suppression groups created by this user.**
     *
     * This endpoint can also return information for multiple group IDs that you include in your request. To add a group ID to your request, simply append `?id=123456&id=123456`, with the appropriate group IDs.
     */
    public static function get(?\SendGridSDK\Params\Query\V3\Asm\Groups\Get $query = null, ?\SendGridSDK\Headers\V3\Asm\Groups\Get $headers = null): \SendGridSDK\Collections\V3\Asm\Groups\Get\AsmGroupsCollection
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Asm\Groups::class)->get($query, $headers);
    }

    /** POST /v3/asm/groups [operationId: CreatAsmGroup] */
    /**
     * Create a new suppression group
     *
     * **This endpoint allows you to create a new suppression group.**
     *
     * To add an email address to the suppression group, [create a Suppression](https://docs.sendgrid.com/api-reference/suppressions-suppressions/add-suppressions-to-a-suppression-group).
     */
    public static function post(\SendGridSDK\DTOs\SuppressionGroupRequestBaseProps|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\SendGridSDK\Headers\V3\Asm\Groups\Post $headers = null): \SendGridSDK\Responses\V3\Asm\Groups\Post
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Asm\Groups::class)->post($body, $headers);
    }

    /** DELETE /v3/asm/groups/{group_id} [operationId: DeleteAsmGroup] */
    /**
     * Delete a Suppression Group
     *
     * **This endpoint allows you to delete a suppression group.**
     *
     * If a recipient uses the "one-click unsubscribe" option on an email associated with a deleted group, that recipient will be added to the global suppression list.
     *
     * Deleting a suppression group will remove the suppression, meaning email will once again be sent to the previously suppressed addresses. This should be avoided unless a recipient indicates they wish to receive email from you again. You can use our [bypass filters](https://sendgrid.com/docs/ui/sending-email/index-suppressions/#bypass-suppressions) to deliver messages to otherwise suppressed addresses when exceptions are required.
     */
    public static function deleteByGroupId(string $group_id, ?\SendGridSDK\Headers\V3\Asm\Groups\ByGroupId\Delete $headers = null): void
    {
        self::client()->resource(\SendGridSDK\Resources\V3\Asm\Groups::class)->deleteByGroupId($group_id, $headers);
    }

    /** GET /v3/asm/groups/{group_id} [operationId: GetAsmGroup] */
    /**
     * Get information on a single suppression group.
     *
     * **This endpoint allows you to retrieve a single suppression group.**
     */
    public static function getByGroupId(string $group_id, ?\SendGridSDK\Headers\V3\Asm\Groups\ByGroupId\Get $headers = null): \SendGridSDK\Responses\V3\Asm\Groups\ByGroupId\Get
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Asm\Groups::class)->getByGroupId($group_id, $headers);
    }

    /** PATCH /v3/asm/groups/{group_id} [operationId: UpdateAsmGroup] */
    /**
     * Update a suppression group.
     *
     * **This endpoint allows you to update or change a suppression group.**
     */
    public static function patchByGroupId(string $group_id, \SendGridSDK\DTOs\V3\Asm\Groups\ByGroupId\Patch|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\SendGridSDK\Headers\V3\Asm\Groups\ByGroupId\Patch $headers = null): \SendGridSDK\DTOs\SuppressionGroup
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Asm\Groups::class)->patchByGroupId($group_id, $body, $headers);
    }
}
