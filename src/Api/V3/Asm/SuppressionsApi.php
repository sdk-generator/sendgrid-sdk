<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Asm;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\V3\Asm\Suppressions\Get\Response200;
use \SendGridSDK\DTOs\V3\Asm\Suppressions\ByEmail\Get\Response200 as GetResponse200;
use \SendGridSDK\Headers\V3\Asm\Suppressions\Get;
use \SendGridSDK\Headers\V3\Asm\Suppressions\ByEmail\Get as ByEmailGet;

final class SuppressionsApi extends SendGridSDK
{
    public static function get(
        Get $headers = new Get(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/asm/suppressions',
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByEmail(
        string $email,
        ByEmailGet $headers = new ByEmailGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetResponse200 {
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
            responses: [200 => GetResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
