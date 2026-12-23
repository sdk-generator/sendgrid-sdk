<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    ListOpenTrackingSettingResponse200, UpdateOpenTrackingSettingBody, UpdateOpenTrackingSettingResponse200
};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;

final class V3TrackingSettingsOpenApi extends SendGridSDK
{
    public static function get(
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListOpenTrackingSettingResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/tracking_settings/open',
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListOpenTrackingSettingResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function patch(
        UpdateOpenTrackingSettingBody|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): UpdateOpenTrackingSettingResponse200 {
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
            responses: [200 => UpdateOpenTrackingSettingResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
