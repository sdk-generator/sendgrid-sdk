<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\V3\Alerts\Get\Response200;
use \SendGridSDK\DTOs\AlertsErrorResponse;
use \SendGridSDK\DTOs\V3\Alerts\Post;
use \SendGridSDK\DTOs\V3\Alerts\ByAlertId\Patch;
use \SendGridSDK\DTOs\V3\Alerts\ByAlertId\Get\Response200 as GetResponse200;
use \SendGridSDK\DTOs\V3\Alerts\ByAlertId\Patch\Response200 as PatchResponse200;
use \SendGridSDK\DTOs\V3\Alerts\Post\Response201;
use \SendGridSDK\Headers\V3\Alerts\{Get, Post as AlertsPost};
use \SendGridSDK\Headers\V3\Alerts\ByAlertId\{Delete, Get as ByAlertIdGet, Patch as ByAlertIdPatch};

final class AlertsApi extends SendGridSDK
{
    public static function get(
        Get $headers = new Get(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/alerts',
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

    public static function post(
        Post|null $body = null,
        AlertsPost $headers = new AlertsPost(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response201 {
        /** @var Response201 $result */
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
            responses: [201 => Response201::class, 400 => AlertsErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByAlertId(
        int $alert_id,
        Delete $headers = new Delete(),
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
        ByAlertIdGet $headers = new ByAlertIdGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetResponse200 {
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
            responses: [200 => GetResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function patchByAlertId(
        int $alert_id,
        Patch|null $body = null,
        ByAlertIdPatch $headers = new ByAlertIdPatch(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): PatchResponse200 {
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
            responses: [200 => PatchResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
