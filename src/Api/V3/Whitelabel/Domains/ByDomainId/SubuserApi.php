<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Whitelabel\Domains\ByDomainId;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\AuthenticatedDomainSpf;
use \SendGridSDK\DTOs\V3\Whitelabel\Domains\ByDomainId\Subuser\Post;
use \SendGridSDK\Query\V3\Whitelabel\Domains\ByDomainId\Subuser\Delete;

final class SubuserApi extends SendGridSDK
{
    public static function deleteByDomainId(
        int $domain_id,
        ?Delete $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/whitelabel/domains/{domain_id}/subuser',
            path: new UriParams(['domain_id' => $domain_id]),
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null],
            connector: self::connection($connector, $server),
        );
    }

    public static function postByDomainId(
        int $domain_id,
        Post|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): AuthenticatedDomainSpf {
        return self::call(
            method: Methods::POST,
            uri: '/v3/whitelabel/domains/{domain_id}/subuser',
            path: new UriParams(['domain_id' => $domain_id]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => AuthenticatedDomainSpf::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
