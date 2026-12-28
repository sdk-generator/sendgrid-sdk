<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\TrackingSettings;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\V3\TrackingSettings\Open\Patch;
use \SendGridSDK\DTOs\V3\TrackingSettings\Open\Get\Response200;
use \SendGridSDK\DTOs\V3\TrackingSettings\Open\Patch\Response200 as PatchResponse200;
use \SendGridSDK\Headers\V3\TrackingSettings\Open\{Get, Patch as OpenPatch};

final class OpenApi extends SendGridSDK
{
    public static function get(
        Get $headers = new Get(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/tracking_settings/open',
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

    public static function patch(
        Patch|null $body = null,
        OpenPatch $headers = new OpenPatch(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): PatchResponse200 {
        return self::call(
            method: Methods::PATCH,
            uri: '/v3/tracking_settings/open',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => PatchResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
