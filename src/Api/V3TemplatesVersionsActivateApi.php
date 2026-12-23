<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\TransactionalTemplateVersionOutput;
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;
use \SendGridSDK\Path\TemplateIdVersionIdPath7764c32c;

final class V3TemplatesVersionsActivateApi extends SendGridSDK
{
    public static function postByTemplateIdAndVersionId(
        TemplateIdVersionIdPath7764c32c $path,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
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
