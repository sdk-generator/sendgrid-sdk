<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\DTO\{AddSuppressionToAsmGroupResponse201, SuppressionsRequest};
use \SendGridSDK\Headers\OnBehalfOfHeaders650a29cd;
use \SendGridSDK\Path\EmailGroupIdPath;

final class V3AsmGroupsSuppressionsApi extends SendGridSDK
{
    public static function getByGroupId(
        string $group_id,
        OnBehalfOfHeaders650a29cd $headers = new OnBehalfOfHeaders650a29cd(),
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
        OnBehalfOfHeaders650a29cd $headers = new OnBehalfOfHeaders650a29cd(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): AddSuppressionToAsmGroupResponse201 {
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
            responses: [201 => AddSuppressionToAsmGroupResponse201::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByGroupIdAndEmail(
        EmailGroupIdPath $path,
        OnBehalfOfHeaders650a29cd $headers = new OnBehalfOfHeaders650a29cd(),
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
