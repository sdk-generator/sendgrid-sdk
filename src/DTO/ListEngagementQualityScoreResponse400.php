<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListEngagementQualityScoreResponse400Errors;

final class ListEngagementQualityScoreResponse400 extends DTO
{
    public ListEngagementQualityScoreResponse400Errors $errors;
}
