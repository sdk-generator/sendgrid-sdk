<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Engagementquality\Scores\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListEngagementQualityScoreResponse400Errors;

final class Response400 extends DTO
{
    public ListEngagementQualityScoreResponse400Errors $errors;
}
