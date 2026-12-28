<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\TrackingSettings;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\SubscriptionTrackingSettings;
use \SendGridSDK\Headers\V3\TrackingSettings\Subscription\{Get, Patch};

final class SubscriptionApi extends SendGridSDK
{
    public static function get(
        Get $headers = new Get(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SubscriptionTrackingSettings {
        return self::call(
            method: Methods::GET,
            uri: '/v3/tracking_settings/subscription',
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => SubscriptionTrackingSettings::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function patch(
        SubscriptionTrackingSettings|null $body = null,
        Patch $headers = new Patch(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SubscriptionTrackingSettings {
        return self::call(
            method: Methods::PATCH,
            uri: '/v3/tracking_settings/subscription',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => SubscriptionTrackingSettings::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
