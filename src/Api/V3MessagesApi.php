<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\V3\Messages\ByMsgId\Get\{
    Response200 as Response2002, Response400 as Response4002, Response404, Response429 as Response4292
};
use \SendGridSDK\DTOs\V3\Messages\Get\{Response200, Response400, Response429};
use \SendGridSDK\Query\ListMessageQuery;

final class V3MessagesApi extends SendGridSDK
{
    public static function get(
        ListMessageQuery $query,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/messages',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 400 => Response400::class, 429 => Response429::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByMsgId(
        string $msg_id,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response2002 {
        /** @var Response2002 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/messages/{msg_id}',
            path: new UriParams(['msg_id' => $msg_id]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response2002::class, 400 => Response4002::class, 404 => Response404::class, 429 => Response4292::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
