<?php

declare(strict_types=1);

namespace SendGridSDK\V3;

final class Alerts extends \SendGridSDK\TwilioSendGridV3APISDK
{
    /** GET /v3/alerts [operationId: ListAlert] */
    /**
     * Retrieve all alerts
     *
     * **This endpoint allows you to retrieve all of your alerts.**
     */
    public static function get(?\SendGridSDK\Headers\V3\Alerts\Get $headers = null): \SendGridSDK\Collections\Responses\V3\Alerts\Get\AlertsResponseArray
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Alerts::class)->get($headers);
    }

    /** POST /v3/alerts [operationId: CreateAlert] */
    /**
     * Create a new Alert
     *
     * **This endpoint allows you to create a new alert.**
     */
    public static function post(\SendGridSDK\DTOs\V3\Alerts\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\SendGridSDK\Headers\V3\Alerts\Post $headers = null): \SendGridSDK\Responses\V3\Alerts\Post
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Alerts::class)->post($body, $headers);
    }

    /** DELETE /v3/alerts/{alert_id} [operationId: DeleteAlert] */
    /**
     * Delete an alert
     *
     * **This endpoint allows you to delete an alert.**
     */
    public static function deleteByAlertId(int $alert_id, ?\SendGridSDK\Headers\V3\Alerts\ByAlertId\Delete $headers = null): void
    {
        self::client()->resource(\SendGridSDK\Resources\V3\Alerts::class)->deleteByAlertId($alert_id, $headers);
    }

    /** GET /v3/alerts/{alert_id} [operationId: GetAlert] */
    /**
     * Retrieve a specific alert
     *
     * **This endpoint allows you to retrieve a specific alert.**
     */
    public static function getByAlertId(int $alert_id, ?\SendGridSDK\Headers\V3\Alerts\ByAlertId\Get $headers = null): \SendGridSDK\Responses\V3\Alerts\ByAlertId\Get
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Alerts::class)->getByAlertId($alert_id, $headers);
    }

    /** PATCH /v3/alerts/{alert_id} [operationId: UpdateAlert] */
    /**
     * Update an alert
     *
     * **This endpoint allows you to update an alert.**
     */
    public static function patchByAlertId(int $alert_id, \SendGridSDK\DTOs\V3\Alerts\ByAlertId\Patch|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\SendGridSDK\Headers\V3\Alerts\ByAlertId\Patch $headers = null): \SendGridSDK\Responses\V3\Alerts\ByAlertId\Patch
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Alerts::class)->patchByAlertId($alert_id, $body, $headers);
    }
}
