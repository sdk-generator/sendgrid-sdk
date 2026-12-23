<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{ValidateReverseDnsResponse200, ValidateReverseDnsResponse404, ValidateReverseDnsResponse500};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;

final class V3WhitelabelIpsValidateApi extends SendGridSDK
{
    public static function postById(
        string $id,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ValidateReverseDnsResponse200 {
        /** @var ValidateReverseDnsResponse200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/whitelabel/ips/{id}/validate',
            path: new UriParams(['id' => $id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ValidateReverseDnsResponse200::class, 404 => ValidateReverseDnsResponse404::class, 500 => ValidateReverseDnsResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
