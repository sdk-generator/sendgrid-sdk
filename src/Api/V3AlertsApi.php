<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\ListAlertResponse200;
use \SendGridSDK\DTO\{
    AlertsErrorResponse, CreateAlertBody, CreateAlertResponse201, GetAlertResponse200, UpdateAlertBody,
    UpdateAlertResponse200
};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;

final class V3AlertsApi extends SendGridSDK
{
    public static function get(
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListAlertResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/alerts',
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListAlertResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        CreateAlertBody|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): CreateAlertResponse201 {
        /** @var CreateAlertResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/alerts',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => CreateAlertResponse201::class, 400 => AlertsErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByAlertId(
        int $alert_id,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/alerts/{alert_id}',
            path: new UriParams(['alert_id' => $alert_id]),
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

    public static function getByAlertId(
        int $alert_id,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetAlertResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/alerts/{alert_id}',
            path: new UriParams(['alert_id' => $alert_id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => GetAlertResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function patchByAlertId(
        int $alert_id,
        UpdateAlertBody|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): UpdateAlertResponse200 {
        return self::call(
            method: Methods::PATCH,
            uri: '/v3/alerts/{alert_id}',
            path: new UriParams(['alert_id' => $alert_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => UpdateAlertResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
