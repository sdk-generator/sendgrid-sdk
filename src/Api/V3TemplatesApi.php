<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    CreateTemplateBody, DuplicateTemplateBody, ListTemplateTemplatesResponse200, ListTemplateTemplatesResponse400,
    TransactionalTemplate, UpdateTemplateTemplatesBody
};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;
use \SendGridSDK\Query\ListTemplateTemplatesQuery;

final class V3TemplatesApi extends SendGridSDK
{
    public static function get(
        ListTemplateTemplatesQuery $query,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListTemplateTemplatesResponse200 {
        /** @var ListTemplateTemplatesResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/templates',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListTemplateTemplatesResponse200::class, 400 => ListTemplateTemplatesResponse400::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        CreateTemplateBody|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): TransactionalTemplate {
        return self::call(
            method: Methods::POST,
            uri: '/v3/templates',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => TransactionalTemplate::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByTemplateId(
        string $template_id,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/templates/{template_id}',
            path: new UriParams(['template_id' => $template_id]),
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

    public static function getByTemplateId(
        string $template_id,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): TransactionalTemplate {
        return self::call(
            method: Methods::GET,
            uri: '/v3/templates/{template_id}',
            path: new UriParams(['template_id' => $template_id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => TransactionalTemplate::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function patchByTemplateId(
        string $template_id,
        UpdateTemplateTemplatesBody|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): TransactionalTemplate {
        return self::call(
            method: Methods::PATCH,
            uri: '/v3/templates/{template_id}',
            path: new UriParams(['template_id' => $template_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => TransactionalTemplate::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postByTemplateId(
        string $template_id,
        DuplicateTemplateBody|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): TransactionalTemplate {
        return self::call(
            method: Methods::POST,
            uri: '/v3/templates/{template_id}',
            path: new UriParams(['template_id' => $template_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => TransactionalTemplate::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
