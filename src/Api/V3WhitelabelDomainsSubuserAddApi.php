<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{AssociateSubuserWithDomainMultipleBody, AuthenticatedDomainSpf};

final class V3WhitelabelDomainsSubuserAddApi extends SendGridSDK
{
    public static function postByDomainId(
        int $domain_id,
        AssociateSubuserWithDomainMultipleBody|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): AuthenticatedDomainSpf {
        return self::call(
            method: Methods::POST,
            uri: '/v3/whitelabel/domains/{domain_id}/subuser:add',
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
