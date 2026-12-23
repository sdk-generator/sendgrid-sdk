<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{ListScopeResponse200, ListScopeResponse401, ScopesErrorResponse};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;

final class V3ScopesApi extends SendGridSDK
{
    public static function get(
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListScopeResponse200 {
        /** @var ListScopeResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/scopes',
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListScopeResponse200::class, 401 => ListScopeResponse401::class, 403 => ScopesErrorResponse::class, 404 => ScopesErrorResponse::class, 500 => ScopesErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
