<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    ListSubuserByTemplateResponse200, ListSubuserByTemplateResponse400, ListSubuserByTemplateResponse401,
    ListSubuserByTemplateResponse403, ListSubuserByTemplateResponse500
};
use \SendGridSDK\Query\ListSubuserByTemplateQuery;

final class V3TeammatesSubuserAccessApi extends SendGridSDK
{
    public static function getByTeammateName(
        string $teammate_name,
        ?ListSubuserByTemplateQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListSubuserByTemplateResponse200 {
        /** @var ListSubuserByTemplateResponse200 $result */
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
            responses: [200 => ListSubuserByTemplateResponse200::class, 400 => ListSubuserByTemplateResponse400::class, 401 => ListSubuserByTemplateResponse401::class, 403 => ListSubuserByTemplateResponse403::class, 500 => ListSubuserByTemplateResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
