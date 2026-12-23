<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\ListDefaultAuthenticatedDomainResponse200;
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;
use \SendGridSDK\Query\ListDefaultAuthenticatedDomainQuery;

final class V3WhitelabelDomainsDefaultApi extends SendGridSDK
{
    public static function get(
        ?ListDefaultAuthenticatedDomainQuery $query = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListDefaultAuthenticatedDomainResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/whitelabel/domains/default',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListDefaultAuthenticatedDomainResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
