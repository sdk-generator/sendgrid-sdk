<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\Integers;
use \SendGridSDK\DTOs\{ContactdbList2xx, LmcContactdbErrorResponse};
use \SendGridSDK\DTOs\V3\Contactdb\Lists\Post;
use \SendGridSDK\DTOs\V3\Contactdb\Lists\ByListId\Patch;
use \SendGridSDK\DTOs\V3\Contactdb\Lists\ByListId\Patch\Response200 as Response2002;
use \SendGridSDK\DTOs\V3\Contactdb\Lists\Get\Response200;
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;
use \SendGridSDK\Query\DeleteContactDbListQuery;

final class V3ContactdbListsApi extends SendGridSDK
{
    public static function delete(
        Integers|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/contactdb/lists',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => LmcContactdbErrorResponse::class, 401 => LmcContactdbErrorResponse::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function get(
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/contactdb/lists',
            headers: $headers,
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
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ContactdbList2xx {
        /** @var ContactdbList2xx $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/contactdb/lists',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => ContactdbList2xx::class, 400 => LmcContactdbErrorResponse::class, 401 => LmcContactdbErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByListId(
        int $list_id,
        ?DeleteContactDbListQuery $query = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): mixed {
        return self::call(
            method: Methods::DELETE,
            uri: '/v3/contactdb/lists/{list_id}',
            path: new UriParams(['list_id' => $list_id]),
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [202 => 'mixed', 400 => LmcContactdbErrorResponse::class, 401 => LmcContactdbErrorResponse::class, 404 => LmcContactdbErrorResponse::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function getByListId(
        int $list_id,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ContactdbList2xx {
        /** @var ContactdbList2xx $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/contactdb/lists/{list_id}',
            path: new UriParams(['list_id' => $list_id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ContactdbList2xx::class, 400 => LmcContactdbErrorResponse::class, 401 => LmcContactdbErrorResponse::class, 404 => LmcContactdbErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByListId(
        int $list_id,
        Patch|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response2002 {
        /** @var Response2002 $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/contactdb/lists/{list_id}',
            path: new UriParams(['list_id' => $list_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response2002::class, 400 => LmcContactdbErrorResponse::class, 404 => LmcContactdbErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
