<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Subusers\BySubuserName;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{SubuserCredits, SubuserCreditsRequest, SubusersErrorResponse};

final class CreditsApi extends SendGridSDK
{
    public static function getBySubuserName(
        string $subuser_name,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SubuserCredits {
        /** @var SubuserCredits $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/subusers/{subuser_name}/credits',
            path: new UriParams(['subuser_name' => $subuser_name]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => SubuserCredits::class, 400 => SubusersErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putBySubuserName(
        string $subuser_name,
        SubuserCreditsRequest $body,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SubuserCredits {
        /** @var SubuserCredits $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/subusers/{subuser_name}/credits',
            path: new UriParams(['subuser_name' => $subuser_name]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => SubuserCredits::class, 400 => SubusersErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
