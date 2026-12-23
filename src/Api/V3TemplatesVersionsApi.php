<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{TransactionalTemplateVersionCreate, TransactionalTemplateVersionOutput};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;
use \SendGridSDK\Path\TemplateIdVersionIdPathd775acee;

final class V3TemplatesVersionsApi extends SendGridSDK
{
    public static function postByTemplateId(
        string $template_id,
        TransactionalTemplateVersionCreate|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): TransactionalTemplateVersionOutput {
        return self::call(
            method: Methods::POST,
            uri: '/v3/templates/{template_id}/versions',
            path: new UriParams(['template_id' => $template_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => TransactionalTemplateVersionOutput::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByTemplateIdAndVersionId(
        TemplateIdVersionIdPathd775acee $path,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/templates/{template_id}/versions/{version_id}',
            path: $path,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null],
            connector: self::connection($connector, $server),
        );
    }

    public static function getByTemplateIdAndVersionId(
        TemplateIdVersionIdPathd775acee $path,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): TransactionalTemplateVersionOutput {
        return self::call(
            method: Methods::GET,
            uri: '/v3/templates/{template_id}/versions/{version_id}',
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

    public static function patchByTemplateIdAndVersionId(
        TemplateIdVersionIdPathd775acee $path,
        TransactionalTemplateVersionCreate|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): TransactionalTemplateVersionOutput {
        return self::call(
            method: Methods::PATCH,
            uri: '/v3/templates/{template_id}/versions/{version_id}',
            path: $path,
            headers: $headers,
            body: $body,
            contentType: 'application/json',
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
