<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\User;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\V3\User\Password\Put;
use \SendGridSDK\Headers\V3\User\Password\Put as PasswordPut;

final class PasswordApi extends SendGridSDK
{
    public static function put(
        Put|null $body = null,
        PasswordPut $headers = new PasswordPut(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): stdClass {
        return self::call(
            method: Methods::PUT,
            uri: '/v3/user/password',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => stdClass::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
