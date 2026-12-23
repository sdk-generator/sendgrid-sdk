<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\{GetSuppressionBouncesResponse200, ListSuppressionBouncesResponse200};
use \SendGridSDK\DTOs\SuppressionsErrorResponse;
use \SendGridSDK\DTOs\V3\Suppression\Bounces\Delete;
use \SendGridSDK\Headers\{AcceptOnBehalfOfHeaders3586f442, OnBehalfOfHeaders650a29cd};
use \SendGridSDK\Query\ListSuppressionBouncesQuery;

final class V3SuppressionBouncesApi extends SendGridSDK
{
    public static function delete(
        Delete|null $body = null,
        OnBehalfOfHeaders650a29cd $headers = new OnBehalfOfHeaders650a29cd(),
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
        ?ListSuppressionBouncesQuery $query = null,
        AcceptOnBehalfOfHeaders3586f442 $headers = new AcceptOnBehalfOfHeaders3586f442(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListSuppressionBouncesResponse200 {
        /** @var ListSuppressionBouncesResponse200 $result */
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
            responses: [200 => ListSuppressionBouncesResponse200::class, 401 => SuppressionsErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByEmail(
        string $email,
        OnBehalfOfHeaders650a29cd $headers = new OnBehalfOfHeaders650a29cd(),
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
        OnBehalfOfHeaders650a29cd $headers = new OnBehalfOfHeaders650a29cd(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetSuppressionBouncesResponse200 {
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
            responses: [200 => GetSuppressionBouncesResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
