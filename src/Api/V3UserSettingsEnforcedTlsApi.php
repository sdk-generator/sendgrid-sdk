<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{EnforcedTlsErrorResponse, EnforcedTlsRequestResponse};
use \SendGridSDK\DTOs\V3\User\Settings\EnforcedTls\Get\Response500;
use \SendGridSDK\DTOs\V3\User\Settings\EnforcedTls\Patch\Response500 as Response5002;
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;

final class V3UserSettingsEnforcedTlsApi extends SendGridSDK
{
    public static function get(
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): EnforcedTlsRequestResponse {
        /** @var EnforcedTlsRequestResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/user/settings/enforced_tls',
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => EnforcedTlsRequestResponse::class, 401 => EnforcedTlsErrorResponse::class, 403 => EnforcedTlsErrorResponse::class, 404 => EnforcedTlsErrorResponse::class, 500 => Response500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patch(
        EnforcedTlsRequestResponse|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): EnforcedTlsRequestResponse {
        /** @var EnforcedTlsRequestResponse $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/user/settings/enforced_tls',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => EnforcedTlsRequestResponse::class, 401 => EnforcedTlsErrorResponse::class, 403 => EnforcedTlsErrorResponse::class, 404 => EnforcedTlsErrorResponse::class, 500 => Response5002::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
