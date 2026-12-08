<?php

declare(strict_types=1);

namespace SendGridSDK\V3;

final class Templates extends \SendGridSDK\TwilioSendGridV3APISDK
{
    /** GET /v3/templates [operationId: ListTemplateTemplates] */
    /**
     * Retrieve paged transactional templates.
     *
     * **This endpoint allows you to retrieve all transactional templates.**
     */
    public static function get(?\SendGridSDK\Params\Query\V3\Templates\Get $query = null, ?\SendGridSDK\Headers\V3\Templates\Get $headers = null): \SendGridSDK\Responses\V3\Templates\Get
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Templates::class)->get($query, $headers);
    }

    /** POST /v3/templates [operationId: CreateTemplate] */
    /**
     * Create a transactional template.
     *
     * **This endpoint allows you to create a transactional template.**
     */
    public static function post(\SendGridSDK\DTOs\V3\Templates\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\SendGridSDK\Headers\V3\Templates\Post $headers = null): \SendGridSDK\DTOs\TransactionalTemplate
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Templates::class)->post($body, $headers);
    }

    /** DELETE /v3/templates/{template_id} [operationId: DeleteTemplate] */
    /**
     * Delete a template.
     *
     * **This endpoint allows you to delete a transactional template.**
     */
    public static function deleteByTemplateId(string $template_id, ?\SendGridSDK\Headers\V3\Templates\ByTemplateId\Delete $headers = null): void
    {
        self::client()->resource(\SendGridSDK\Resources\V3\Templates::class)->deleteByTemplateId($template_id, $headers);
    }

    /** GET /v3/templates/{template_id} [operationId: GetTemplate] */
    /**
     * Retrieve a single transactional template.
     *
     * **This endpoint allows you to retrieve a single transactional template.**
     */
    public static function getByTemplateId(string $template_id, ?\SendGridSDK\Headers\V3\Templates\ByTemplateId\Get $headers = null): \SendGridSDK\DTOs\TransactionalTemplate
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Templates::class)->getByTemplateId($template_id, $headers);
    }

    /** PATCH /v3/templates/{template_id} [operationId: UpdateTemplateTemplates] */
    /**
     * Edit a transactional template.
     *
     * **This endpoint allows you to edit the name of a transactional template.**
     *
     * To edit the template itself, [create a new transactional template version](https://docs.sendgrid.com/api-reference/transactional-templates-versions/create-a-new-transactional-template-version).
     */
    public static function patchByTemplateId(string $template_id, \SendGridSDK\DTOs\V3\Templates\ByTemplateId\Patch|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\SendGridSDK\Headers\V3\Templates\ByTemplateId\Patch $headers = null): \SendGridSDK\DTOs\TransactionalTemplate
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Templates::class)->patchByTemplateId($template_id, $body, $headers);
    }

    /** POST /v3/templates/{template_id} [operationId: DuplicateTemplate] */
    /**
     * Duplicate a transactional template.
     *
     * **This endpoint allows you to duplicate a transactional template.**
     */
    public static function postByTemplateId(string $template_id, \SendGridSDK\DTOs\V3\Templates\ByTemplateId\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\SendGridSDK\Headers\V3\Templates\ByTemplateId\Post $headers = null): \SendGridSDK\DTOs\TransactionalTemplate
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Templates::class)->postByTemplateId($template_id, $body, $headers);
    }
}
