<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\AccessSettings;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{IpAccessManagement2xx, IpAccessManagementErrorResponse};
use \SendGridSDK\DTOs\V3\AccessSettings\Whitelist\{Delete, Post};
use \SendGridSDK\DTOs\V3\AccessSettings\Whitelist\Delete\Response500;
use \SendGridSDK\DTOs\V3\AccessSettings\Whitelist\Get\Response500 as GetResponse500;
use \SendGridSDK\DTOs\V3\AccessSettings\Whitelist\Post\Response500 as PostResponse500;
use \SendGridSDK\Headers\V3\AccessSettings\Whitelist\{Delete as WhitelistDelete, Get, Post as WhitelistPost};
use \SendGridSDK\Headers\V3\AccessSettings\Whitelist\ByRuleId\{Delete as ByRuleIdDelete, Get as ByRuleIdGet};

final class WhitelistApi extends SendGridSDK
{
    public static function delete(
        Delete|null $body = null,
        WhitelistDelete $headers = new WhitelistDelete(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/access_settings/whitelist',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 401 => IpAccessManagementErrorResponse::class, 403 => IpAccessManagementErrorResponse::class, 404 => IpAccessManagementErrorResponse::class, 500 => Response500::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function get(
        Get $headers = new Get(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): IpAccessManagement2xx {
        /** @var IpAccessManagement2xx $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/access_settings/whitelist',
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => IpAccessManagement2xx::class, 401 => IpAccessManagementErrorResponse::class, 403 => IpAccessManagementErrorResponse::class, 404 => IpAccessManagementErrorResponse::class, 500 => GetResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
        WhitelistPost $headers = new WhitelistPost(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): IpAccessManagement2xx {
        /** @var IpAccessManagement2xx $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/access_settings/whitelist',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => IpAccessManagement2xx::class, 401 => IpAccessManagementErrorResponse::class, 403 => IpAccessManagementErrorResponse::class, 404 => IpAccessManagementErrorResponse::class, 500 => PostResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByRuleId(
        string $rule_id,
        ByRuleIdDelete $headers = new ByRuleIdDelete(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/access_settings/whitelist/{rule_id}',
            path: new UriParams(['rule_id' => $rule_id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null],
            connector: self::connection($connector, $server),
        );
    }

    public static function getByRuleId(
        string $rule_id,
        ByRuleIdGet $headers = new ByRuleIdGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): IpAccessManagement2xx {
        return self::call(
            method: Methods::GET,
            uri: '/v3/access_settings/whitelist/{rule_id}',
            path: new UriParams(['rule_id' => $rule_id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => IpAccessManagement2xx::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
