<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Engagementquality\Subusers\Scores\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSubuserEngagementQualityScoreResponse400Errors;

final class Response400 extends DTO
{
    public ListSubuserEngagementQualityScoreResponse400Errors $errors;
}
