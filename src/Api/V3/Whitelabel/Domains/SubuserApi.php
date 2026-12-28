<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Whitelabel\Domains;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\AuthenticatedDomainSpf;
use \SendGridSDK\Query\V3\Whitelabel\Domains\Subuser\{Delete, Get};

final class SubuserApi extends SendGridSDK
{
    public static function delete(
        ?Delete $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/whitelabel/domains/subuser',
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

    public static function get(
        Get $query,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): AuthenticatedDomainSpf {
        return self::call(
            method: Methods::GET,
            uri: '/v3/whitelabel/domains/subuser',
            query: $query,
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
