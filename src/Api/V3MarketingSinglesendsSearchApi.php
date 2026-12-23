<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{SearchSingleSendResponse200, SearchSingleSendResponse404, SinglesendSearch};
use \SendGridSDK\Query\PageSizePageTokenQuery;

final class V3MarketingSinglesendsSearchApi extends SendGridSDK
{
    public static function post(
        SinglesendSearch|null $body = null,
        ?PageSizePageTokenQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SearchSingleSendResponse200 {
        /** @var SearchSingleSendResponse200 $result */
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
            responses: [200 => SearchSingleSendResponse200::class, 404 => SearchSingleSendResponse404::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
