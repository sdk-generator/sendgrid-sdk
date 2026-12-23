<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSubuserEngagementQualityScoreResponse200Result;

final class ListSubuserEngagementQualityScoreResponse200 extends DTO
{
    public SeqMetadata $_metadata;

    #[Required]
    public ListSubuserEngagementQualityScoreResponse200Result $result;
}
