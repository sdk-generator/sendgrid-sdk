<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{ResendTeammateInviteResponse200, ResendTeammateInviteResponse404};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;

final class V3TeammatesPendingResendApi extends SendGridSDK
{
    public static function postByToken(
        string $token,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ResendTeammateInviteResponse200 {
        /** @var ResendTeammateInviteResponse200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/teammates/pending/{token}/resend',
            path: new UriParams(['token' => $token]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ResendTeammateInviteResponse200::class, 404 => ResendTeammateInviteResponse404::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
