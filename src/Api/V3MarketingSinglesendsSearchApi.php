<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\SinglesendSearch;
use \SendGridSDK\DTOs\V3\Marketing\Singlesends\Search\Post\{Response200, Response404};
use \SendGridSDK\Query\PageSizePageTokenQuery;

final class V3MarketingSinglesendsSearchApi extends SendGridSDK
{
    public static function post(
        SinglesendSearch|null $body = null,
        ?PageSizePageTokenQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/marketing/singlesends/search',
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 404 => Response404::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
