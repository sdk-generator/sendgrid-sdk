<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Sso;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\SsoErrorResponse;
use \SendGridSDK\DTOs\{
    PatchSsoTeammates200, PostSsoTeammates201, PostSsoTeammatesRequest, SsoTeammatesBaseRequestProps
};

final class TeammatesApi extends SendGridSDK
{
    public static function post(
        PostSsoTeammatesRequest|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): PostSsoTeammates201 {
        /** @var PostSsoTeammates201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/sso/teammates',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => PostSsoTeammates201::class, 400 => SsoErrorResponse::class, 401 => SsoErrorResponse::class, 403 => SsoErrorResponse::class, 429 => SsoErrorResponse::class, 500 => SsoErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByUsername(
        string $username,
        SsoTeammatesBaseRequestProps|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): PatchSsoTeammates200 {
        /** @var PatchSsoTeammates200 $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/sso/teammates/{username}',
            path: new UriParams(['username' => $username]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => PatchSsoTeammates200::class, 400 => SsoErrorResponse::class, 401 => SsoErrorResponse::class, 403 => SsoErrorResponse::class, 429 => SsoErrorResponse::class, 500 => SsoErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
