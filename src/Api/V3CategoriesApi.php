<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\ListCategoryStatsResponse200;
use \SendGridSDK\DTO\ListCategoryStatsResponse400;
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;
use \SendGridSDK\Query\ListCategoryStatsQuery;

final class V3CategoriesApi extends SendGridSDK
{
    public static function get(
        ?ListCategoryStatsQuery $query = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListCategoryStatsResponse200 {
        /** @var ListCategoryStatsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/categories',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListCategoryStatsResponse200::class, 400 => ListCategoryStatsResponse400::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
