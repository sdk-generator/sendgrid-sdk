<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\LmcContactdbErrorResponse;
use \SendGridSDK\DTOs\V3\Contactdb\Recipients\Search\Post;
use \SendGridSDK\DTOs\V3\Contactdb\Recipients\Search\Get\Response200;
use \SendGridSDK\DTOs\V3\Contactdb\Recipients\Search\Post\Response200 as Response2002;
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;
use \SendGridSDK\Query\ListSearchRecipientQuery;

final class V3ContactdbRecipientsSearchApi extends SendGridSDK
{
    public static function get(
        ?ListSearchRecipientQuery $query = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/contactdb/recipients/search',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 400 => LmcContactdbErrorResponse::class, 401 => LmcContactdbErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response2002 {
        /** @var Response2002 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/contactdb/recipients/search',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response2002::class, 400 => null],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
