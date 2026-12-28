<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\SendIps\Ips\ByIp;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\IpAddressManagementErrorResponse;
use \SendGridSDK\DTOs\V3\SendIps\Ips\ByIp\SubusersBatchAdd\Post;
use \SendGridSDK\DTOs\V3\SendIps\Ips\ByIp\SubusersBatchAdd\Post\{Response200, Response401};

final class SubusersBatchAddApi extends SendGridSDK
{
    public static function postByIp(
        string $ip,
        Post|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = 'https://api.sendgrid.com',
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/send_ips/ips/{ip}/subusers:batchAdd',
            path: new UriParams(['ip' => $ip]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 400 => IpAddressManagementErrorResponse::class, 401 => ['application/json' => IpAddressManagementErrorResponse::class, 'application/xml' => Response401::class], 500 => IpAddressManagementErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
