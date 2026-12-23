<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\DTOs\SuppressionsRequest;
use \SendGridSDK\Headers\OnBehalfOfHeaders650a29cd;

final class V3AsmGroupsSuppressionsSearchApi extends SendGridSDK
{
    public static function postByGroupId(
        string $group_id,
        SuppressionsRequest|null $body = null,
        OnBehalfOfHeaders650a29cd $headers = new OnBehalfOfHeaders650a29cd(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Strings {
        return self::call(
            method: Methods::POST,
            uri: '/v3/asm/groups/{group_id}/suppressions/search',
            path: new UriParams(['group_id' => $group_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Strings::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
