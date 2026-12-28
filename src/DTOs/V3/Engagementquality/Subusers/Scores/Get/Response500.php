<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Engagementquality\Subusers\Scores\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\SeqErrorArray;

final class Response500 extends DTO
{
    public SeqErrorArray $errors;
}
