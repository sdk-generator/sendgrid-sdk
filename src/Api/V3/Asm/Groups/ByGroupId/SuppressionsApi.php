<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Asm\Groups\ByGroupId;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\DTOs\SuppressionsRequest;
use \SendGridSDK\DTOs\V3\Asm\Groups\ByGroupId\Suppressions\Post\Response201;
use \SendGridSDK\Headers\V3\Asm\Groups\ByGroupId\Suppressions\{Get, Post};
use \SendGridSDK\Headers\V3\Asm\Groups\ByGroupId\Suppressions\ByEmail\Delete;
use \SendGridSDK\Path\V3\Asm\Groups\ByGroupId\Suppressions\ByEmail;

final class SuppressionsApi extends SendGridSDK
{
    public static function getByGroupId(
        string $group_id,
        Get $headers = new Get(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Strings {
        return self::call(
            method: Methods::GET,
            uri: '/v3/asm/groups/{group_id}/suppressions',
            path: new UriParams(['group_id' => $group_id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Strings::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postByGroupId(
        string $group_id,
        SuppressionsRequest|null $body = null,
        Post $headers = new Post(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response201 {
        return self::call(
            method: Methods::POST,
            uri: '/v3/asm/groups/{group_id}/suppressions',
            path: new UriParams(['group_id' => $group_id]),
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

    public static function deleteByGroupIdAndEmail(
        ByEmail $path,
        Delete $headers = new Delete(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/asm/groups/{group_id}/suppressions/{email}',
            path: $path,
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
}
