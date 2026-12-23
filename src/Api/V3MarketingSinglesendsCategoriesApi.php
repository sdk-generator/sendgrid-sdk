<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{ListCategoryResponse200, ListCategoryResponse500};

final class V3MarketingSinglesendsCategoriesApi extends SendGridSDK
{
    public static function get(
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListCategoryResponse200 {
        /** @var ListCategoryResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/singlesends/categories',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListCategoryResponse200::class, 500 => ListCategoryResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
