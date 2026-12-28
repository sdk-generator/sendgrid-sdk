<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\TransactionalTemplate;
use \SendGridSDK\DTOs\V3\Templates\Post;
use \SendGridSDK\DTOs\V3\Templates\ByTemplateId\{Patch, Post as ByTemplateIdPost};
use \SendGridSDK\DTOs\V3\Templates\Get\{Response200, Response400};
use \SendGridSDK\Headers\V3\Templates\{Get as TemplatesGet, Post as TemplatesPost};
use \SendGridSDK\Headers\V3\Templates\ByTemplateId\{
    Delete, Get as ByTemplateIdGet, Patch as ByTemplateIdPatch, Post as TemplatesByTemplateIdPost
};
use \SendGridSDK\Query\V3\Templates\Get;

final class TemplatesApi extends SendGridSDK
{
    public static function get(
        Get $query,
        TemplatesGet $headers = new TemplatesGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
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
            responses: [200 => Response200::class, 400 => Response400::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
        TemplatesPost $headers = new TemplatesPost(),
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
        Delete $headers = new Delete(),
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
        ByTemplateIdGet $headers = new ByTemplateIdGet(),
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
        Patch|null $body = null,
        ByTemplateIdPatch $headers = new ByTemplateIdPatch(),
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
        ByTemplateIdPost|null $body = null,
        TemplatesByTemplateIdPost $headers = new TemplatesByTemplateIdPost(),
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
