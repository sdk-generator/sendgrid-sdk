<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\User\Webhooks\Event\Settings;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\V3\User\Webhooks\Event\Settings\Signed\ById\Patch;
use \SendGridSDK\DTOs\V3\User\Webhooks\Event\Settings\Signed\ById\Get\{Response200, Response404};
use \SendGridSDK\DTOs\V3\User\Webhooks\Event\Settings\Signed\ById\Patch\{
    Response200 as PatchResponse200, Response404 as PatchResponse404
};
use \SendGridSDK\Headers\V3\User\Webhooks\Event\Settings\Signed\ById\{Get, Patch as ByIdPatch};

final class SignedApi extends SendGridSDK
{
    public static function getById(
        string $id,
        Get $headers = new Get(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/user/webhooks/event/settings/signed/{id}',
            path: new UriParams(['id' => $id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 404 => Response404::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchById(
        string $id,
        Patch|null $body = null,
        ByIdPatch $headers = new ByIdPatch(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): PatchResponse200 {
        /** @var PatchResponse200 $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/user/webhooks/event/settings/signed/{id}',
            path: new UriParams(['id' => $id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => PatchResponse200::class, 404 => PatchResponse404::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
