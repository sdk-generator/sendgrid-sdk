<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\SuppressionsRequest;
use \SendGridSDK\DTOs\V3\Asm\Suppressions\GlobalModel\ByEmail\Get\Response200;
use \SendGridSDK\DTOs\V3\Asm\Suppressions\GlobalModel\Post\Response201;
use \SendGridSDK\Headers\OnBehalfOfHeaders650a29cd;

final class V3AsmSuppressionsGlobalApi extends SendGridSDK
{
    public static function post(
        SuppressionsRequest|null $body = null,
        OnBehalfOfHeaders650a29cd $headers = new OnBehalfOfHeaders650a29cd(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response201 {
        return self::call(
            method: Methods::POST,
            uri: '/v3/asm/suppressions/global',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => Response201::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByEmail(
        string $email,
        OnBehalfOfHeaders650a29cd $headers = new OnBehalfOfHeaders650a29cd(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/asm/suppressions/global/{email}',
            path: new UriParams(['email' => $email]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null],
            connector: self::connection($connector, $server),
        );
    }

    public static function getByEmail(
        string $email,
        OnBehalfOfHeaders650a29cd $headers = new OnBehalfOfHeaders650a29cd(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/asm/suppressions/global/{email}',
            path: new UriParams(['email' => $email]),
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
}
