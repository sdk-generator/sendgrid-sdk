<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{AssociateBrandedLinkWithSubuserBody, LinkBranding200};
use \SendGridSDK\Query\{DisassociateBrandedLinkFromSubuserQuery, ListSubuserBrandedLinkQuery};

final class V3WhitelabelLinksSubuserApi extends SendGridSDK
{
    public static function delete(
        DisassociateBrandedLinkFromSubuserQuery $query,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/whitelabel/links/subuser',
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
        ListSubuserBrandedLinkQuery $query,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): LinkBranding200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/whitelabel/links/subuser',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => LinkBranding200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postByLinkId(
        int $link_id,
        AssociateBrandedLinkWithSubuserBody|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): LinkBranding200 {
        return self::call(
            method: Methods::POST,
            uri: '/v3/whitelabel/links/{link_id}/subuser',
            path: new UriParams(['link_id' => $link_id]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => LinkBranding200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
