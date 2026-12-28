<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Marketing;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\V3\Marketing\FieldDefinitions\Post;
use \SendGridSDK\DTOs\V3\Marketing\FieldDefinitions\ByCustomFieldId\Patch;
use \SendGridSDK\DTOs\V3\Marketing\FieldDefinitions\ByCustomFieldId\Delete\Response404;
use \SendGridSDK\DTOs\V3\Marketing\FieldDefinitions\ByCustomFieldId\Patch\{
    Response200 as PatchResponse200, Response400 as PatchResponse400, Response404 as PatchResponse404
};
use \SendGridSDK\DTOs\V3\Marketing\FieldDefinitions\Get\Response200;
use \SendGridSDK\DTOs\V3\Marketing\FieldDefinitions\Post\{Response200 as PostResponse200, Response400};

final class FieldDefinitionsApi extends SendGridSDK
{
    public static function get(
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/marketing/field_definitions',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        Post|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): PostResponse200 {
        /** @var PostResponse200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/marketing/field_definitions',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => PostResponse200::class, 400 => Response400::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByCustomFieldId(
        string $custom_field_id,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/marketing/field_definitions/{custom_field_id}',
            path: new UriParams(['custom_field_id' => $custom_field_id]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 404 => Response404::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function patchByCustomFieldId(
        string $custom_field_id,
        Patch|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): PatchResponse200 {
        /** @var PatchResponse200 $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/marketing/field_definitions/{custom_field_id}',
            path: new UriParams(['custom_field_id' => $custom_field_id]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => PatchResponse200::class, 400 => PatchResponse400::class, 404 => PatchResponse404::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
