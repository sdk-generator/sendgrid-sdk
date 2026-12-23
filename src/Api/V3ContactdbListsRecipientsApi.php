<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\DTO\{ListRecipientsFromContactDbListResponse200, LmcContactdbErrorResponse};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;
use \SendGridSDK\Path\ListIdRecipientIdPath;
use \SendGridSDK\Query\ListRecipientsFromContactDbListQuery;

final class V3ContactdbListsRecipientsApi extends SendGridSDK
{
    public static function getByListId(
        int $list_id,
        ?ListRecipientsFromContactDbListQuery $query = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListRecipientsFromContactDbListResponse200 {
        /** @var ListRecipientsFromContactDbListResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/contactdb/lists/{list_id}/recipients',
            path: new UriParams(['list_id' => $list_id]),
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListRecipientsFromContactDbListResponse200::class, 400 => LmcContactdbErrorResponse::class, 404 => stdClass::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByListId(
        int $list_id,
        Strings|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): mixed {
        return self::call(
            method: Methods::POST,
            uri: '/v3/contactdb/lists/{list_id}/recipients',
            path: new UriParams(['list_id' => $list_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => 'mixed', 400 => LmcContactdbErrorResponse::class, 401 => LmcContactdbErrorResponse::class, 404 => LmcContactdbErrorResponse::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function deleteByListIdAndRecipientId(
        ListIdRecipientIdPath $path,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/contactdb/lists/{list_id}/recipients/{recipient_id}',
            path: $path,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => LmcContactdbErrorResponse::class, 401 => LmcContactdbErrorResponse::class, 404 => LmcContactdbErrorResponse::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function postByListIdAndRecipientId(
        ListIdRecipientIdPath $path,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): mixed {
        return self::call(
            method: Methods::POST,
            uri: '/v3/contactdb/lists/{list_id}/recipients/{recipient_id}',
            path: $path,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => 'mixed', 400 => LmcContactdbErrorResponse::class, 401 => LmcContactdbErrorResponse::class, 404 => LmcContactdbErrorResponse::class],
            connector: self::connection($connector, $server),
        );
    }
}
