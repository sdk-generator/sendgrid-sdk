<?php

declare(strict_types=1);

namespace SendGridSDK\V3\Templates\ByTemplateId;

final class Versions extends \SendGridSDK\TwilioSendGridV3APISDK
{
    /** POST /v3/templates/{template_id}/versions [operationId: CreateTemplateVersion] */
    /**
     * Create a new transactional template version.
     *
     * **This endpoint allows you to create a new version of a template.**
     */
    public static function post(string $template_id, \SendGridSDK\DTOs\TransactionalTemplate\VersionCreate|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\SendGridSDK\Headers\V3\Templates\ByTemplateId\Versions\Post $headers = null): \SendGridSDK\DTOs\TransactionalTemplate\VersionOutput
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Templates\ByTemplateId\Versions::class)->post($template_id, $body, $headers);
    }

    /** DELETE /v3/templates/{template_id}/versions/{version_id} [operationId: DeleteTemplateVersion] */
    /**
     * Delete a transactional template version.
     *
     * **This endpoint allows you to delete a transactional template version.**
     */
    public static function deleteByVersionId(\SendGridSDK\PathParams\V3\Templates\ByTemplateId\Versions\ByVersionId $identifier, ?\SendGridSDK\Headers\V3\Templates\ByTemplateId\Versions\ByVersionId\Delete $headers = null): void
    {
        self::client()->resource(\SendGridSDK\Resources\V3\Templates\ByTemplateId\Versions::class)->deleteByVersionId($identifier, $headers);
    }

    /** GET /v3/templates/{template_id}/versions/{version_id} [operationId: GetTemplateVersion] */
    /**
     * Retrieve a specific transactional template version.
     *
     * **This endpoint allows you to retrieve a specific version of a template.**
     */
    public static function getByVersionId(\SendGridSDK\PathParams\V3\Templates\ByTemplateId\Versions\ByVersionId $identifier, ?\SendGridSDK\Headers\V3\Templates\ByTemplateId\Versions\ByVersionId\Get $headers = null): \SendGridSDK\DTOs\TransactionalTemplate\VersionOutput
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Templates\ByTemplateId\Versions::class)->getByVersionId($identifier, $headers);
    }

    /** PATCH /v3/templates/{template_id}/versions/{version_id} [operationId: UpdateTemplateVersion] */
    /**
     * Edit a transactional template version.
     *
     * **This endpoint allows you to edit the content of your template version.**
     */
    public static function patchByVersionId(\SendGridSDK\PathParams\V3\Templates\ByTemplateId\Versions\ByVersionId $identifier, \SendGridSDK\DTOs\TransactionalTemplate\VersionCreate|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\SendGridSDK\Headers\V3\Templates\ByTemplateId\Versions\ByVersionId\Patch $headers = null): \SendGridSDK\DTOs\TransactionalTemplate\VersionOutput
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Templates\ByTemplateId\Versions::class)->patchByVersionId($identifier, $body, $headers);
    }
}
