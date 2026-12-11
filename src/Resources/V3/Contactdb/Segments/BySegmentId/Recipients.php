<?php

declare(strict_types=1);

namespace SendGridSDK\Resources\V3\Contactdb\Segments\BySegmentId;

final class Recipients extends \SendGridSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v3/contactdb/segments/{segment_id}/recipients',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\stdClass',
                'schemaNullable' => false,
            ],
            401 => [
                'type' => '\\SendGridSDK\\DTOs\\LmcContactdb\\Error\\Response',
                'schemaNullable' => false,
            ],
            404 => [
                'type' => '\\stdClass',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\SendGridSDK\\Responses\\V3\\Contactdb\\Segments\\BySegmentId\\Recipients\\Get',
    ];

    /**
     * Retrieve recipients on a segment
     *
     * **This endpoint allows you to retrieve all of the recipients in a segment with the given ID.**
     */
    public function get(int $segment_id, ?\SendGridSDK\Params\Query\V3\Contactdb\Segments\BySegmentId\Recipients\Get $query = null, ?\SendGridSDK\Headers\V3\Contactdb\Segments\BySegmentId\Recipients\Get $headers = null): \SendGridSDK\Responses\V3\Contactdb\Segments\BySegmentId\Recipients\Get
    {
        /** @var \SendGridSDK\Responses\V3\Contactdb\Segments\BySegmentId\Recipients\Get $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['segment_id' => $segment_id], query: $query, headers: $headers);
        return $result;
    }
}
