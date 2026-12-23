<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSubuserEngagementQualityScoreResponse400Errors;

final class ListSubuserEngagementQualityScoreResponse400 extends DTO
{
    public ListSubuserEngagementQualityScoreResponse400Errors $errors;
}
