<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Segments\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ContactdbSegmentsArray;

final class Response200 extends DTO
{
    #[Required]
    public ContactdbSegmentsArray $segments;
}
