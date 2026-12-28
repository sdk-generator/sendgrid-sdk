<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Contactdb\Lists\ByListId;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\DTOs\LmcContactdbErrorResponse;
use \SendGridSDK\DTOs\V3\Contactdb\Lists\ByListId\Recipients\Get\Response200;
use \SendGridSDK\Headers\V3\Contactdb\Lists\ByListId\Recipients\{Get as RecipientsGet, Post};
use \SendGridSDK\Headers\V3\Contactdb\Lists\ByListId\Recipients\ByRecipientId\{Delete, Post as ByRecipientIdPost};
use \SendGridSDK\Path\V3\Contactdb\Lists\ByListId\Recipients\ByRecipientId;
use \SendGridSDK\Query\V3\Contactdb\Lists\ByListId\Recipients\Get;

final class RecipientsApi extends SendGridSDK
{
    public static function getByListId(
        int $list_id,
        ?Get $query = null,
        RecipientsGet $headers = new RecipientsGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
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
            responses: [200 => Response200::class, 400 => LmcContactdbErrorResponse::class, 404 => stdClass::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByListId(
        int $list_id,
        Strings|null $body = null,
        Post $headers = new Post(),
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
        ByRecipientId $path,
        Delete $headers = new Delete(),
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
        ByRecipientId $path,
        ByRecipientIdPost $headers = new ByRecipientIdPost(),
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
