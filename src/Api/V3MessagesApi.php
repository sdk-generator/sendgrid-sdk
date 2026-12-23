<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    GetMessageResponse200, GetMessageResponse400, GetMessageResponse404, GetMessageResponse429, ListMessageResponse200,
    ListMessageResponse400, ListMessageResponse429
};
use \SendGridSDK\Query\ListMessageQuery;

final class V3MessagesApi extends SendGridSDK
{
    public static function get(
        ListMessageQuery $query,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListMessageResponse200 {
        /** @var ListMessageResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/messages',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListMessageResponse200::class, 400 => ListMessageResponse400::class, 429 => ListMessageResponse429::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByMsgId(
        string $msg_id,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetMessageResponse200 {
        /** @var GetMessageResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/messages/{msg_id}',
            path: new UriParams(['msg_id' => $msg_id]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => GetMessageResponse200::class, 400 => GetMessageResponse400::class, 404 => GetMessageResponse404::class, 429 => GetMessageResponse429::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
