<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\ListAsmGroupResponse200;
use \SendGridSDK\DTOs\{SuppressionGroup, SuppressionGroupRequestBaseProps};
use \SendGridSDK\DTOs\V3\Asm\Groups\ByGroupId\Patch;
use \SendGridSDK\DTOs\V3\Asm\Groups\ByGroupId\Get\Response200;
use \SendGridSDK\DTOs\V3\Asm\Groups\Post\Response201;
use \SendGridSDK\Headers\OnBehalfOfHeaders650a29cd;
use \SendGridSDK\Query\ListAsmGroupQuery;

final class V3AsmGroupsApi extends SendGridSDK
{
    public static function get(
        ?ListAsmGroupQuery $query = null,
        OnBehalfOfHeaders650a29cd $headers = new OnBehalfOfHeaders650a29cd(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListAsmGroupResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/asm/groups',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListAsmGroupResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        SuppressionGroupRequestBaseProps|null $body = null,
        OnBehalfOfHeaders650a29cd $headers = new OnBehalfOfHeaders650a29cd(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response201 {
        return self::call(
            method: Methods::POST,
            uri: '/v3/asm/groups',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => Response201::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByGroupId(
        string $group_id,
        OnBehalfOfHeaders650a29cd $headers = new OnBehalfOfHeaders650a29cd(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/asm/groups/{group_id}',
            path: new UriParams(['group_id' => $group_id]),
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

    public static function getByGroupId(
        string $group_id,
        OnBehalfOfHeaders650a29cd $headers = new OnBehalfOfHeaders650a29cd(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/asm/groups/{group_id}',
            path: new UriParams(['group_id' => $group_id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function patchByGroupId(
        string $group_id,
        Patch|null $body = null,
        OnBehalfOfHeaders650a29cd $headers = new OnBehalfOfHeaders650a29cd(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SuppressionGroup {
        return self::call(
            method: Methods::PATCH,
            uri: '/v3/asm/groups/{group_id}',
            path: new UriParams(['group_id' => $group_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => SuppressionGroup::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
