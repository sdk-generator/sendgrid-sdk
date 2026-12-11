<?php

declare(strict_types=1);

namespace SendGridSDK\V3\Suppression\Bounces;

final class Classifications extends \SendGridSDK\TwilioSendGridV3APISDK
{
    /** GET /v3/suppression/bounces/classifications [operationId: ListSuppressionBouncesClassifications] */
    /**
     * Retrieve bounce classification totals
     *
     * This endpoint will return the total number of bounces by classification in descending order for each day. You can retrieve the bounce classification totals in CSV format by specifying `"text/csv"` in the Accept header.
     */
    public static function get(?\SendGridSDK\Params\Query\V3\Suppression\Bounces\Classifications\Get $query = null, ?\SendGridSDK\Headers\V3\Suppression\Bounces\Classifications\Get $headers = null): \SendGridSDK\Responses\V3\Suppression\Bounces\Classifications\Get
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Suppression\Bounces\Classifications::class)->get($query, $headers);
    }

    /** GET /v3/suppression/bounces/classifications/{classification} [operationId: GetSuppressionBouncesClassifications] */
    /**
     * Retrieve bounce classification over time by domain stats
     *
     * This endpoint will return the number of bounces for the classification specified in descending order for each day. You can retrieve the bounce classification totals in CSV format by specifying `"text/csv"` in the Accept header.
     */
    public static function getByClassification(\SendGridSDK\Enums\Classification\ClassificationEnum $classification, ?\SendGridSDK\Params\Query\V3\Suppression\Bounces\Classifications\ByClassification\Get $query = null, ?\SendGridSDK\Headers\V3\Suppression\Bounces\Classifications\ByClassification\Get $headers = null): \SendGridSDK\Responses\V3\Suppression\Bounces\Classifications\ByClassification\Get
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Suppression\Bounces\Classifications::class)->getByClassification($classification, $query, $headers);
    }
}
