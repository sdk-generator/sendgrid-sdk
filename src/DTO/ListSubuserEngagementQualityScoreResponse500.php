<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSubuserEngagementQualityScoreResponse500Errors;

final class ListSubuserEngagementQualityScoreResponse500 extends DTO
{
    public ListSubuserEngagementQualityScoreResponse500Errors $errors;
}
