<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Suppression;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\SpamReportsResponse;
use \SendGridSDK\DTOs\V3\Suppression\SpamReports\Delete;
use \SendGridSDK\Headers\V3\Suppression\SpamReports\{Delete as SpamReportsDelete, Get as SpamReportsGet};
use \SendGridSDK\Headers\V3\Suppression\SpamReports\ByEmail\{Delete as ByEmailDelete, Get as ByEmailGet};
use \SendGridSDK\Query\V3\Suppression\SpamReports\Get;

final class SpamReportsApi extends SendGridSDK
{
    public static function delete(
        Delete|null $body = null,
        SpamReportsDelete $headers = new SpamReportsDelete(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/suppression/spam_reports',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null],
            connector: self::connection($connector, $server),
        );
    }

    public static function get(
        ?Get $query = null,
        SpamReportsGet $headers = new SpamReportsGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SpamReportsResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v3/suppression/spam_reports',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => SpamReportsResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByEmail(
        string $email,
        ByEmailDelete $headers = new ByEmailDelete(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/suppression/spam_reports/{email}',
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
        ByEmailGet $headers = new ByEmailGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SpamReportsResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v3/suppression/spam_reports/{email}',
            path: new UriParams(['email' => $email]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => SpamReportsResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
