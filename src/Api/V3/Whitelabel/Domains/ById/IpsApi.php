<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Whitelabel\Domains\ById;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\AuthenticatedDomainSpf;
use \SendGridSDK\DTOs\V3\Whitelabel\Domains\ById\Ips\Post;
use \SendGridSDK\Headers\V3\Whitelabel\Domains\ById\Ips\Post as IpsPost;
use \SendGridSDK\Headers\V3\Whitelabel\Domains\ById\Ips\ByIp\Delete;
use \SendGridSDK\Path\V3\Whitelabel\Domains\ById\Ips\ByIp;

final class IpsApi extends SendGridSDK
{
    public static function postById(
        int $id,
        Post|null $body = null,
        IpsPost $headers = new IpsPost(),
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
        ByIp $path,
        Delete $headers = new Delete(),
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
