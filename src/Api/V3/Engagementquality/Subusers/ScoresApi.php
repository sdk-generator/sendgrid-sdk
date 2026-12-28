<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Engagementquality\Subusers;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\V3\Engagementquality\Subusers\Scores\Get\{Response200, Response400, Response500};
use \SendGridSDK\Headers\V3\Engagementquality\Subusers\Scores\Get as ScoresGet;
use \SendGridSDK\Query\V3\Engagementquality\Subusers\Scores\Get;

final class ScoresApi extends SendGridSDK
{
    public static function get(
        Get $query,
        ScoresGet $headers = new ScoresGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200|null {
        /** @var Response200|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/engagementquality/subusers/scores',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 202 => null, 400 => Response400::class, 401 => 'mixed', 403 => null, 404 => null, 500 => Response500::class],
            connector: self::connection($connector, $server),
        );
        return $result;
    }
}
