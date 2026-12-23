<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Engagementquality\Subusers\Scores\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSubuserEngagementQualityScoreResponse500Errors;

final class Response500 extends DTO
{
    public ListSubuserEngagementQualityScoreResponse500Errors $errors;
}
