<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListEngagementQualityScoreResponse500Errors;

final class ListEngagementQualityScoreResponse500 extends DTO
{
    public ListEngagementQualityScoreResponse500Errors $errors;
}
