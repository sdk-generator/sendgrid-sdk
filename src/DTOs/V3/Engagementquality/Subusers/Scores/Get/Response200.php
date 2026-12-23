<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Engagementquality\Subusers\Scores\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSubuserEngagementQualityScoreResponse200Result;
use \SendGridSDK\DTOs\SeqMetadata;

final class Response200 extends DTO
{
    public SeqMetadata $_metadata;

    #[Required]
    public ListSubuserEngagementQualityScoreResponse200Result $result;
}
