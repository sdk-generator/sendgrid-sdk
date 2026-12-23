<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Engagementquality\Scores\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListEngagementQualityScoreResponse200Result;

final class Response200 extends DTO
{
    public ListEngagementQualityScoreResponse200Result $result;
}
