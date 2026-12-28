<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Contactdb;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{ContactdbCustomFieldId2xx, LmcContactdbErrorResponse};
use \SendGridSDK\DTOs\V3\Contactdb\CustomFields\Post;
use \SendGridSDK\DTOs\V3\Contactdb\CustomFields\Get\Response200;
use \SendGridSDK\Headers\V3\Contactdb\CustomFields\{Get, Post as CustomFieldsPost};
use \SendGridSDK\Headers\V3\Contactdb\CustomFields\ByCustomFieldId\{Delete, Get as ByCustomFieldIdGet};

final class CustomFieldsApi extends SendGridSDK
{
    public static function get(
        Get $headers = new Get(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/contactdb/custom_fields',
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 401 => LmcContactdbErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
        CustomFieldsPost $headers = new CustomFieldsPost(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ContactdbCustomFieldId2xx {
        /** @var ContactdbCustomFieldId2xx $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/contactdb/custom_fields',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => ContactdbCustomFieldId2xx::class, 400 => LmcContactdbErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByCustomFieldId(
        int $custom_field_id,
        Delete $headers = new Delete(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): LmcContactdbErrorResponse {
        /** @var LmcContactdbErrorResponse $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v3/contactdb/custom_fields/{custom_field_id}',
            path: new UriParams(['custom_field_id' => $custom_field_id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [202 => LmcContactdbErrorResponse::class, 400 => LmcContactdbErrorResponse::class, 401 => LmcContactdbErrorResponse::class, 404 => LmcContactdbErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByCustomFieldId(
        int $custom_field_id,
        ByCustomFieldIdGet $headers = new ByCustomFieldIdGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ContactdbCustomFieldId2xx {
        /** @var ContactdbCustomFieldId2xx $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/contactdb/custom_fields/{custom_field_id}',
            path: new UriParams(['custom_field_id' => $custom_field_id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ContactdbCustomFieldId2xx::class, 400 => LmcContactdbErrorResponse::class, 401 => LmcContactdbErrorResponse::class, 404 => LmcContactdbErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
