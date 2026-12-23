<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\ListAllAuthenticatedDomainWithUserResponse200;
use \SendGridSDK\Query\ListAllAuthenticatedDomainWithUserQuery;

final class V3WhitelabelDomainsSubuserAllApi extends SendGridSDK
{
    public static function get(
        ListAllAuthenticatedDomainWithUserQuery $query,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListAllAuthenticatedDomainWithUserResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/whitelabel/domains/subuser/all',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListAllAuthenticatedDomainWithUserResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
