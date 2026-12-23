<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\ListAsmSuppressionResponse200;
use \SendGridSDK\DTO\GetAsmSuppressionResponse200;
use \SendGridSDK\Headers\OnBehalfOfHeaders650a29cd;

final class V3AsmSuppressionsApi extends SendGridSDK
{
    public static function get(
        OnBehalfOfHeaders650a29cd $headers = new OnBehalfOfHeaders650a29cd(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListAsmSuppressionResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/asm/suppressions',
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListAsmSuppressionResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByEmail(
        string $email,
        OnBehalfOfHeaders650a29cd $headers = new OnBehalfOfHeaders650a29cd(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetAsmSuppressionResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/asm/suppressions/{email}',
            path: new UriParams(['email' => $email]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => GetAsmSuppressionResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
