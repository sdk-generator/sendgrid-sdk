<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Engagementquality\Subusers\Scores\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\SeqScoreArray;
use \SendGridSDK\DTOs\SeqMetadata;

final class Response200 extends DTO
{
    public SeqMetadata $_metadata;

    #[Required]
    public SeqScoreArray $result;
}
