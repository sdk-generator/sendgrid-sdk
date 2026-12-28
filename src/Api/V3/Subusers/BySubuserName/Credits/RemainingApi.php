<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Subusers\BySubuserName\Credits;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{SubuserCredits, SubusersErrorResponse};
use \SendGridSDK\DTOs\V3\Subusers\BySubuserName\Credits\Remaining\Patch;

final class RemainingApi extends SendGridSDK
{
    public static function patchBySubuserName(
        string $subuser_name,
        Patch $body,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SubuserCredits {
        /** @var SubuserCredits $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/subusers/{subuser_name}/credits/remaining',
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
