<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Subusers\BySubuserName;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\DTOs\SubusersErrorResponse;
use \SendGridSDK\DTOs\V3\Subusers\BySubuserName\Ips\Put\Response200;

final class IpsApi extends SendGridSDK
{
    public static function putBySubuserName(
        string $subuser_name,
        Strings|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/subusers/{subuser_name}/ips',
            path: new UriParams(['subuser_name' => $subuser_name]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 401 => SubusersErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
