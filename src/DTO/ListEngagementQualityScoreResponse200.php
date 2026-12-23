<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListEngagementQualityScoreResponse200Result;

final class ListEngagementQualityScoreResponse200 extends DTO
{
    public ListEngagementQualityScoreResponse200Result $result;
}
