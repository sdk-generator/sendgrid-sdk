<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    AddIpToIpPoolBody, AddIpToIpPoolResponse201, AddIpToIpPoolResponse404, DeleteIpFromIpPoolResponse404
};
use \SendGridSDK\Path\IpPoolNamePath;

final class V3IpsPoolsIpsApi extends SendGridSDK
{
    public static function postByPoolName(
        string $pool_name,
        AddIpToIpPoolBody|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): AddIpToIpPoolResponse201 {
        /** @var AddIpToIpPoolResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/ips/pools/{pool_name}/ips',
            path: new UriParams(['pool_name' => $pool_name]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => AddIpToIpPoolResponse201::class, 404 => AddIpToIpPoolResponse404::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByPoolNameAndIp(
        IpPoolNamePath $path,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/ips/pools/{pool_name}/ips/{ip}',
            path: $path,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 404 => DeleteIpFromIpPoolResponse404::class],
            connector: self::connection($connector, $server),
        );
    }
}
