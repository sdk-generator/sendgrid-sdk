<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\User;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{UserErrorResponse, UserProfile};
use \SendGridSDK\DTOs\V3\User\Profile\Get\Response200;
use \SendGridSDK\Headers\V3\User\Profile\{Get, Patch};

final class ProfileApi extends SendGridSDK
{
    public static function get(
        Get $headers = new Get(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/user/profile',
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

    public static function patch(
        UserProfile|null $body = null,
        Patch $headers = new Patch(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): UserProfile {
        /** @var UserProfile $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/user/profile',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => UserProfile::class, 401 => UserErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
