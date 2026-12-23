<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Engagementquality\Scores\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListEngagementQualityScoreResponse500Errors;

final class Response500 extends DTO
{
    public ListEngagementQualityScoreResponse500Errors $errors;
}
