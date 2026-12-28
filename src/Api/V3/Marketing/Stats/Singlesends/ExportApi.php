<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Marketing\Stats\Singlesends;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Query\V3\Marketing\Stats\Singlesends\Export\Get;

final class ExportApi extends SendGridSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): string {
        /** @var string $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/stats/singlesends/export',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => 'string', 400 => null],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
