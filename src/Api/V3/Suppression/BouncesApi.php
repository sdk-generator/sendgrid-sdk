<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Suppression;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\BounceResponseArray;
use \SendGridSDK\DTOs\SuppressionsErrorResponse;
use \SendGridSDK\DTOs\V3\Suppression\Bounces\Delete;
use \SendGridSDK\Headers\V3\Suppression\Bounces\{Delete as BouncesDelete, Get as BouncesGet};
use \SendGridSDK\Headers\V3\Suppression\Bounces\ByEmail\{Delete as ByEmailDelete, Get as ByEmailGet};
use \SendGridSDK\Query\V3\Suppression\Bounces\Get;

final class BouncesApi extends SendGridSDK
{
    public static function delete(
        Delete|null $body = null,
        BouncesDelete $headers = new BouncesDelete(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/suppression/bounces',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 401 => SuppressionsErrorResponse::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function get(
        ?Get $query = null,
        BouncesGet $headers = new BouncesGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): BounceResponseArray {
        /** @var BounceResponseArray $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/suppression/bounces',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => BounceResponseArray::class, 401 => SuppressionsErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByEmail(
        string $email,
        ByEmailDelete $headers = new ByEmailDelete(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/suppression/bounces/{email}',
            path: new UriParams(['email' => $email]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 401 => SuppressionsErrorResponse::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function getByEmail(
        string $email,
        ByEmailGet $headers = new ByEmailGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): BounceResponseArray {
        return self::call(
            method: Methods::GET,
            uri: '/v3/suppression/bounces/{email}',
            path: new UriParams(['email' => $email]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => BounceResponseArray::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
