<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\AuthenticatedDomainSpf;
use \SendGridSDK\DTOs\V3\Whitelabel\Domains\ById\Ips\Post;
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;
use \SendGridSDK\Path\IdIpPath;

final class V3WhitelabelDomainsIpsApi extends SendGridSDK
{
    public static function postById(
        int $id,
        Post|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): AuthenticatedDomainSpf {
        return self::call(
            method: Methods::POST,
            uri: '/v3/whitelabel/domains/{id}/ips',
            path: new UriParams(['id' => $id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => AuthenticatedDomainSpf::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByIdAndIp(
        IdIpPath $path,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): AuthenticatedDomainSpf {
        return self::call(
            method: Methods::DELETE,
            uri: '/v3/whitelabel/domains/{id}/ips/{ip}',
            path: $path,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => AuthenticatedDomainSpf::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
