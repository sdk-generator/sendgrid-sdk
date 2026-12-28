<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\SendIps\Ips\ByIp;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\IpAddressManagementErrorResponse;
use \SendGridSDK\DTOs\V3\SendIps\Ips\ByIp\SubusersBatchDelete\Post;
use \SendGridSDK\DTOs\V3\SendIps\Ips\ByIp\SubusersBatchDelete\Post\Response401;

final class SubusersBatchDeleteApi extends SendGridSDK
{
    public static function postByIp(
        string $ip,
        Post|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = 'https://api.sendgrid.com',
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/v3/send_ips/ips/{ip}/subusers:batchDelete',
            path: new UriParams(['ip' => $ip]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => IpAddressManagementErrorResponse::class, 401 => ['application/json' => IpAddressManagementErrorResponse::class, 'application/xml' => Response401::class], 500 => IpAddressManagementErrorResponse::class],
            connector: self::connection($connector, $server),
        );
    }
}
