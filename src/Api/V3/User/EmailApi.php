<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\User;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\V3\User\Email\Put;
use \SendGridSDK\DTOs\V3\User\Email\Get\Response200;
use \SendGridSDK\DTOs\V3\User\Email\Put\Response200 as PutResponse200;
use \SendGridSDK\Headers\V3\User\Email\{Get, Put as EmailPut};

final class EmailApi extends SendGridSDK
{
    public static function get(
        Get $headers = new Get(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/user/email',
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

    public static function put(
        Put|null $body = null,
        EmailPut $headers = new EmailPut(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): PutResponse200 {
        return self::call(
            method: Methods::PUT,
            uri: '/v3/user/email',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => PutResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
