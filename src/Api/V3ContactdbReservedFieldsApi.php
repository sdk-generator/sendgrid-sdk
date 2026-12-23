<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{ListReservedFieldResponse200, LmcContactdbErrorResponse};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;

final class V3ContactdbReservedFieldsApi extends SendGridSDK
{
    public static function get(
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListReservedFieldResponse200 {
        /** @var ListReservedFieldResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/contactdb/reserved_fields',
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListReservedFieldResponse200::class, 401 => LmcContactdbErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
