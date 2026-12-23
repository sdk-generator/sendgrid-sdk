<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{ClickTracking, UpdateClickTrackingSettingBody};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;

final class V3TrackingSettingsClickApi extends SendGridSDK
{
    public static function get(
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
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
        UpdateClickTrackingSettingBody|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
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
