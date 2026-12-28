<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Suppression;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\InvalidEmailArray;
use \SendGridSDK\DTOs\V3\Suppression\InvalidEmails\Delete;
use \SendGridSDK\Headers\V3\Suppression\InvalidEmails\{Delete as InvalidEmailsDelete, Get as InvalidEmailsGet};
use \SendGridSDK\Headers\V3\Suppression\InvalidEmails\ByEmail\{Delete as ByEmailDelete, Get as ByEmailGet};
use \SendGridSDK\Query\V3\Suppression\InvalidEmails\Get;

final class InvalidEmailsApi extends SendGridSDK
{
    public static function delete(
        Delete|null $body = null,
        InvalidEmailsDelete $headers = new InvalidEmailsDelete(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/suppression/invalid_emails',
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
        InvalidEmailsGet $headers = new InvalidEmailsGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): InvalidEmailArray {
        return self::call(
            method: Methods::GET,
            uri: '/v3/suppression/invalid_emails',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => InvalidEmailArray::class],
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
            uri: '/v3/suppression/invalid_emails/{email}',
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
    ): InvalidEmailArray {
        return self::call(
            method: Methods::GET,
            uri: '/v3/suppression/invalid_emails/{email}',
            path: new UriParams(['email' => $email]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => InvalidEmailArray::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
