<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\V3\Teammates\ByTeammateName\SubuserAccess\Get\{
    Response200, Response400, Response401, Response403, Response500
};
use \SendGridSDK\Query\ListSubuserByTemplateQuery;

final class V3TeammatesSubuserAccessApi extends SendGridSDK
{
    public static function getByTeammateName(
        string $teammate_name,
        ?ListSubuserByTemplateQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/teammates/{teammate_name}/subuser_access',
            path: new UriParams(['teammate_name' => $teammate_name]),
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 400 => Response400::class, 401 => Response401::class, 403 => Response403::class, 500 => Response500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
