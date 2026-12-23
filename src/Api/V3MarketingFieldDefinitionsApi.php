<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    CreateFieldDefinitionBody, CreateFieldDefinitionResponse200, CreateFieldDefinitionResponse400,
    DeleteFieldDefinitionResponse404, ListFieldDefinitionResponse200, UpdateFieldDefinitionBody,
    UpdateFieldDefinitionResponse200, UpdateFieldDefinitionResponse400, UpdateFieldDefinitionResponse404
};

final class V3MarketingFieldDefinitionsApi extends SendGridSDK
{
    public static function get(
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListFieldDefinitionResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/marketing/field_definitions',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListFieldDefinitionResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        CreateFieldDefinitionBody|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): CreateFieldDefinitionResponse200 {
        /** @var CreateFieldDefinitionResponse200 $result */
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
            responses: [200 => CreateFieldDefinitionResponse200::class, 400 => CreateFieldDefinitionResponse400::class],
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
            responses: [204 => null, 404 => DeleteFieldDefinitionResponse404::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function patchByCustomFieldId(
        string $custom_field_id,
        UpdateFieldDefinitionBody|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): UpdateFieldDefinitionResponse200 {
        /** @var UpdateFieldDefinitionResponse200 $result */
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
            responses: [200 => UpdateFieldDefinitionResponse200::class, 400 => UpdateFieldDefinitionResponse400::class, 404 => UpdateFieldDefinitionResponse404::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
