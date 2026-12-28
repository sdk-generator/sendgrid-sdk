<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\TrackingSettings;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\ClickTracking;
use \SendGridSDK\DTOs\V3\TrackingSettings\Click\Patch;
use \SendGridSDK\Headers\V3\TrackingSettings\Click\{Get, Patch as ClickPatch};

final class ClickApi extends SendGridSDK
{
    public static function get(
        Get $headers = new Get(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ClickTracking {
        return self::call(
            method: Methods::GET,
            uri: '/v3/tracking_settings/click',
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ClickTracking::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function patch(
        Patch|null $body = null,
        ClickPatch $headers = new ClickPatch(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ClickTracking {
        return self::call(
            method: Methods::PATCH,
            uri: '/v3/tracking_settings/click',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ClickTracking::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
