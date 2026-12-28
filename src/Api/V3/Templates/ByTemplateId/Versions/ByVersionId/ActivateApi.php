<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Templates\ByTemplateId\Versions\ByVersionId;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\TransactionalTemplateVersionOutput;
use \SendGridSDK\Headers\V3\Templates\ByTemplateId\Versions\ByVersionId\Activate\Post;
use \SendGridSDK\Path\V3\Templates\ByTemplateId\Versions\ByVersionId\Activate;

final class ActivateApi extends SendGridSDK
{
    public static function postByTemplateIdAndVersionId(
        Activate $path,
        Post $headers = new Post(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): TransactionalTemplateVersionOutput {
        return self::call(
            method: Methods::POST,
            uri: '/v3/templates/{template_id}/versions/{version_id}/activate',
            path: $path,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => TransactionalTemplateVersionOutput::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
